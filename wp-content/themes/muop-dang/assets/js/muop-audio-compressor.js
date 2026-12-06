/**
 * Muop Audio Compressor - Pure Client-Side Audio Optimization Engine
 * Nén âm thanh trực tiếp trên trình duyệt bằng Web Audio API & lamejs
 * Hoạt động 100% không phụ thuộc máy chủ, không cần FFmpeg trên hosting!
 */
(function(window) {
    'use strict';

    window.muopCompressAudioInBrowser = async function(audioSource, onProgress, options) {
        if (typeof lamejs === 'undefined' || typeof lamejs.Mp3Encoder === 'undefined') {
            throw new Error('Thư viện lamejs chưa được tải trên trang!');
        }

        const AudioContextClass = window.AudioContext || window.webkitAudioContext;
        if (!AudioContextClass) {
            throw new Error('Trình duyệt của bạn không hỗ trợ Web Audio API để xử lý âm thanh!');
        }

        const opts = options || {};
        const targetSampleRate = opts.sampleRate || 24000;
        const targetKbps = opts.kbps || 36;

        // 1. Lấy dữ liệu dạng ArrayBuffer
        let arrayBuffer;
        let origSizeBytes = 0;

        if (typeof audioSource === 'string') {
            if (onProgress) onProgress({ phase: 'downloading', percent: 8, text: 'Đang tải file audio về trình duyệt...' });
            const resp = await fetch(audioSource);
            if (!resp.ok) {
                throw new Error('Không thể tải file audio từ máy chủ (Mã lỗi HTTP ' + resp.status + ')');
            }
            arrayBuffer = await resp.arrayBuffer();
            origSizeBytes = arrayBuffer.byteLength;
        } else if (audioSource instanceof Blob || audioSource instanceof File) {
            origSizeBytes = audioSource.size;
            if (onProgress) onProgress({ phase: 'reading', percent: 12, text: 'Đang đọc file âm thanh...' });
            arrayBuffer = await audioSource.arrayBuffer();
        } else if (audioSource instanceof ArrayBuffer) {
            origSizeBytes = audioSource.byteLength;
            arrayBuffer = audioSource;
        } else {
            throw new Error('Định dạng nguồn audio không hợp lệ!');
        }

        if (onProgress) onProgress({ phase: 'decoding', percent: 25, text: 'Đang giải mã âm thanh...' });

        // Helper bóc bỏ header ID3v2 quá khổ / nhiễu đầu file MP3 nếu trình duyệt không decode thẳng được
        const stripLeadingId3AndJunk = (buf) => {
            const bytes = new Uint8Array(buf);
            let startOffset = 0;
            if (bytes.length > 10 && bytes[0] === 0x49 && bytes[1] === 0x44 && bytes[2] === 0x33) {
                const tagSize = ((bytes[6] & 0x7f) << 21) | ((bytes[7] & 0x7f) << 14) | ((bytes[8] & 0x7f) << 7) | (bytes[9] & 0x7f);
                startOffset = Math.min(bytes.length, 10 + tagSize);
            }
            const scanLimit = Math.min(bytes.length - 1, startOffset + 524288);
            for (let i = startOffset; i < scanLimit; i++) {
                if (bytes[i] === 0xff && (bytes[i + 1] & 0xe0) === 0xe0) {
                    return buf.slice(i);
                }
            }
            return startOffset > 0 ? buf.slice(startOffset) : null;
        };

        // 2. Giải mã bằng AudioContext (có timeout an toàn & retry khi MP3 chứa ID3 tag gây lỗi decode)
        const decodeTimeoutMs = typeof opts.decodeTimeoutMs === 'number' ? opts.decodeTimeoutMs : 20000;
        const decodeWithTimeout = (ctx, buf) => {
            return new Promise((resolve, reject) => {
                let settled = false;
                const timer = decodeTimeoutMs > 0 ? setTimeout(() => {
                    if (!settled) {
                        settled = true;
                        reject(new Error('Quá thời gian giải mã trên trình duyệt'));
                    }
                }, decodeTimeoutMs) : null;
                ctx.decodeAudioData(buf).then((decoded) => {
                    if (!settled) {
                        settled = true;
                        if (timer) clearTimeout(timer);
                        resolve(decoded);
                    }
                }).catch((err) => {
                    if (!settled) {
                        settled = true;
                        if (timer) clearTimeout(timer);
                        reject(err);
                    }
                });
            });
        };

        const audioCtx = new AudioContextClass();
        let audioBuffer;
        try {
            try {
                audioBuffer = await decodeWithTimeout(audioCtx, arrayBuffer.slice(0));
            } catch (firstDecodeErr) {
                if (firstDecodeErr && firstDecodeErr.message && firstDecodeErr.message.indexOf('Quá thời gian') !== -1) {
                    throw firstDecodeErr;
                }
                const cleaned = stripLeadingId3AndJunk(arrayBuffer);
                if (cleaned && cleaned.byteLength > 0) {
                    audioBuffer = await decodeWithTimeout(audioCtx, cleaned);
                } else {
                    throw firstDecodeErr;
                }
            }
        } catch (decodeErr) {
            throw new Error('Không thể giải mã dữ liệu âm thanh: ' + (decodeErr.message || decodeErr));
        } finally {
            if (audioCtx && typeof audioCtx.close === 'function') {
                audioCtx.close().catch(function() {});
            }
        }

        if (onProgress) onProgress({ phase: 'resampling', percent: 45, text: 'Đang tối ưu tần số lấy mẫu...' });

        // 3. Chuyển Mono & Resample nhanh bằng OfflineAudioContext (C++ native, nhanh hơn nhiều lần vòng lặp JS)
        let resampledFloat32 = null;
        const OfflineCtx = window.OfflineAudioContext || window.webkitOfflineAudioContext;
        if (OfflineCtx) {
            try {
                const targetLen = Math.max(1, Math.round(audioBuffer.duration * targetSampleRate));
                const offlineCtx = new OfflineCtx(1, targetLen, targetSampleRate);
                const src = offlineCtx.createBufferSource();
                src.buffer = audioBuffer;
                src.connect(offlineCtx.destination);
                src.start(0);
                const rendered = await offlineCtx.startRendering();
                resampledFloat32 = rendered.getChannelData(0);
            } catch (offlineErr) {
                resampledFloat32 = null;
            }
        }

        // Fallback Linear Interpolation nếu OfflineAudioContext không khả dụng
        if (!resampledFloat32) {
            const numChannels = audioBuffer.numberOfChannels;
            const origSampleRate = audioBuffer.sampleRate;
            const origLength = audioBuffer.length;
            let monoFloat32;
            if (numChannels === 1) {
                monoFloat32 = audioBuffer.getChannelData(0);
            } else {
                monoFloat32 = new Float32Array(origLength);
                const ch0 = audioBuffer.getChannelData(0);
                const ch1 = audioBuffer.getChannelData(1);
                for (let i = 0; i < origLength; i++) {
                    monoFloat32[i] = (ch0[i] + ch1[i]) * 0.5;
                }
            }
            if (origSampleRate === targetSampleRate) {
                resampledFloat32 = monoFloat32;
            } else {
                const ratio = origSampleRate / targetSampleRate;
                const newLength = Math.round(origLength / ratio);
                resampledFloat32 = new Float32Array(newLength);
                for (let i = 0; i < newLength; i++) {
                    const origIndex = i * ratio;
                    const indexFloor = Math.floor(origIndex);
                    const indexCeil = Math.min(indexFloor + 1, origLength - 1);
                    const fraction = origIndex - indexFloor;
                    resampledFloat32[i] = monoFloat32[indexFloor] * (1 - fraction) + monoFloat32[indexCeil] * fraction;
                }
            }
        }

        // 4. Chuyển đổi Float32 [-1.0, 1.0] sang Int16 [-32768, 32767]
        const numSamples = resampledFloat32.length;
        const samplesInt16 = new Int16Array(numSamples);
        for (let i = 0; i < numSamples; i++) {
            const s = resampledFloat32[i];
            samplesInt16[i] = s >= 1 ? 32767 : (s <= -1 ? -32768 : (s < 0 ? s * 32768 : s * 32767));
        }

        if (onProgress) onProgress({ phase: 'encoding', percent: 60, text: 'Đang nén nhanh sang MP3 ' + targetKbps + 'kbps...' });

        // 5. Nén sang MP3 theo lô lớn 1152*16 mẫu & nhả luồng định kỳ để giao diện luôn mượt
        const mp3encoder = new lamejs.Mp3Encoder(1, targetSampleRate, targetKbps);
        const mp3Data = [];
        const sampleBlockSize = 1152 * 16;
        let iter = 0;

        for (let i = 0; i < numSamples; i += sampleBlockSize) {
            const chunk = samplesInt16.subarray(i, Math.min(i + sampleBlockSize, numSamples));
            const mp3buf = mp3encoder.encodeBuffer(chunk);
            if (mp3buf.length > 0) {
                mp3Data.push(mp3buf);
            }
            iter++;
            if (iter % 10 === 0) {
                if (onProgress) {
                    const progressPct = 60 + Math.round((i / numSamples) * 35);
                    onProgress({ phase: 'encoding', percent: progressPct, text: 'Đang nén MP3 (' + progressPct + '%)...' });
                }
                await new Promise(function(resolve) { setTimeout(resolve, 0); });
            }
        }

        const endBuf = mp3encoder.flush();
        if (endBuf.length > 0) {
            mp3Data.push(endBuf);
        }

        const compressedBlob = new Blob(mp3Data, { type: 'audio/mp3' });
        const newSizeBytes = compressedBlob.size;
        const savedBytes = Math.max(0, origSizeBytes - newSizeBytes);
        const savedPercent = origSizeBytes > 0 ? Math.round((savedBytes / origSizeBytes) * 100) : 0;

        if (onProgress) onProgress({ phase: 'done', percent: 100, text: 'Hoàn tất nén âm thanh!' });

        return {
            blob: compressedBlob,
            origSizeBytes: origSizeBytes,
            newSizeBytes: newSizeBytes,
            savedBytes: savedBytes,
            savedPercent: savedPercent
        };
    };

})(window);
