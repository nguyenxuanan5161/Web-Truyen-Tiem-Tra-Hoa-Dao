<?php
/**
 * Template Part: Modal Trình Phát Audio Truyện & Modal Quản Lý Audio Từng Chương
 * Dành cho độc giả nghe truyện và dịch giả/admin thêm audio
 */
if (!defined('ABSPATH')) exit;
if (defined('MUOP_MODAL_STORY_AUDIO_LOADED')) return;
define('MUOP_MODAL_STORY_AUDIO_LOADED', true);
?>

<!-- CSS Responsive Cho Modal Quản Lý Audio & Trình Phát Hình 3 -->
<style>
/* =========================================================================
   FORM QUẢN LÝ & THÊM AUDIO CHO CHƯƠNG (CÂN ĐỐI, ĐẸP, KHÔNG LỆCH, CHUẨN MOBILE)
   ========================================================================= */
.audio-source-choice-grid {
    display: flex;
    flex-direction: column;
    gap: 12px;
    width: 100%;
    box-sizing: border-box;
}
.audio-source-card {
    background: #ffffff;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    padding: 12px 14px;
    box-sizing: border-box;
    display: flex;
    flex-direction: column;
    gap: 8px;
    min-width: 0;
    width: 100%;
    transition: border-color 0.15s ease, box-shadow 0.15s ease;
}
.audio-source-card:hover,
.audio-source-card:focus-within {
    border-color: #16a34a;
    box-shadow: 0 2px 6px rgba(22, 163, 74, 0.08);
}
.audio-source-title {
    font-size: 12px;
    font-weight: 700;
    color: #334155;
    display: flex;
    align-items: center;
    gap: 6px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

/* Custom Chapter Selector */
.custom-audio-chap-select-wrap {
    position: relative;
    width: 100%;
    font-family: inherit;
    box-sizing: border-box;
}
.custom-audio-chap-trigger {
    width: 100%;
    height: 40px;
    background: #ffffff;
    border: 1.5px solid #cbd5e1;
    border-radius: 8px;
    padding: 0 12px;
    display: flex;
    align-items: center;
    gap: 8px;
    cursor: pointer;
    box-sizing: border-box;
    transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
    user-select: none;
    box-shadow: 0 1px 2px rgba(0,0,0,0.03);
}
.custom-audio-chap-trigger:hover {
    border-color: #16a34a;
    background: #fbfdfb;
    box-shadow: 0 2px 6px rgba(22, 163, 74, 0.12);
}
.custom-audio-chap-select-wrap.open .custom-audio-chap-trigger {
    border-color: #16a34a;
    box-shadow: 0 0 0 3px rgba(34, 197, 94, 0.16);
    background: #ffffff;
}
.custom-audio-chap-trigger .chap-trig-icon {
    color: #16a34a;
    font-size: 13.5px;
    flex-shrink: 0;
}
.custom-audio-chap-trigger .chap-trig-text {
    flex: 1 1 auto;
    font-size: 13px;
    font-weight: 600;
    color: #1e293b;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    text-align: left;
    min-width: 0;
}
.custom-audio-chap-trigger .chap-trig-badge {
    flex-shrink: 0;
    font-size: 10.5px;
    font-weight: 700;
    padding: 2px 7px;
    border-radius: 4px;
}
.custom-audio-chap-trigger .chap-trig-badge.has-audio {
    background: #e0f2fe;
    color: #0284c7;
}
.custom-audio-chap-trigger .chap-trig-badge.no-audio {
    background: #f1f5f9;
    color: #94a3b8;
}
.custom-audio-chap-trigger .chap-trig-arrow {
    color: #94a3b8;
    font-size: 11px;
    flex-shrink: 0;
    transition: transform 0.25s ease;
}
.custom-audio-chap-select-wrap.open .chap-trig-arrow {
    transform: rotate(180deg);
    color: #16a34a;
}

/* Dropdown Popup */
.custom-audio-chap-dropdown {
    position: absolute;
    top: calc(100% + 6px);
    left: 0;
    right: 0;
    width: 100%;
    min-width: 280px;
    background: #ffffff;
    border: 1.5px solid #cbd5e1;
    border-radius: 12px;
    box-shadow: 0 16px 36px rgba(15, 23, 42, 0.16), 0 4px 10px rgba(15, 23, 42, 0.06);
    z-index: 999999;
    display: none;
    flex-direction: column;
    overflow: hidden;
    animation: customAudioFadeIn 0.2s cubic-bezier(0.16, 1, 0.3, 1);
    box-sizing: border-box;
}
@keyframes customAudioFadeIn {
    from { opacity: 0; transform: translateY(-6px); }
    to { opacity: 1; transform: translateY(0); }
}
.custom-audio-chap-select-wrap.open .custom-audio-chap-dropdown {
    display: flex;
}
.custom-audio-chap-search-box {
    position: relative;
    padding: 8px 10px;
    background: #f8fafc;
    border-bottom: 1px solid #e2e8f0;
    display: flex;
    align-items: center;
    box-sizing: border-box;
}
.custom-audio-chap-search-box i {
    position: absolute;
    left: 20px;
    font-size: 12px;
    color: #94a3b8;
    pointer-events: none;
}
.custom-audio-chap-search-box input {
    width: 100%;
    height: 32px;
    background: #ffffff;
    border: 1px solid #cbd5e1;
    border-radius: 6px;
    padding: 0 10px 0 28px;
    font-size: 12px;
    color: #1e293b;
    outline: none;
    box-sizing: border-box;
}
.custom-audio-chap-search-box input:focus {
    border-color: #16a34a;
    box-shadow: 0 0 0 2px rgba(34, 197, 94, 0.15);
}
.custom-audio-chap-list {
    max-height: 240px;
    overflow-y: auto;
    padding: 4px;
    display: flex;
    flex-direction: column;
    gap: 2px;
    box-sizing: border-box;
    scrollbar-width: thin;
    scrollbar-color: #cbd5e1 transparent;
}
.custom-audio-chap-item {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 8px 10px;
    border-radius: 6px;
    cursor: pointer;
    transition: all 0.15s ease;
    user-select: none;
    box-sizing: border-box;
}
.custom-audio-chap-item:hover {
    background: #f0fdf4;
}
.custom-audio-chap-item.active {
    background: #dcfce7;
}
.chap-item-num {
    background: #f1f5f9;
    color: #475569;
    font-size: 11px;
    font-weight: 700;
    padding: 2px 6px;
    border-radius: 4px;
    flex-shrink: 0;
}
.custom-audio-chap-item.active .chap-item-num {
    background: #16a34a;
    color: #ffffff;
}
.chap-item-title {
    flex: 1 1 auto;
    font-size: 12.5px;
    font-weight: 600;
    color: #1e293b;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    min-width: 0;
}
.chap-item-status {
    font-size: 10.5px;
    font-weight: 600;
    padding: 2px 6px;
    border-radius: 4px;
    flex-shrink: 0;
}
.chap-item-status.has {
    background: #e0f2fe;
    color: #0284c7;
}
.chap-item-status.none {
    background: #f8fafc;
    color: #94a3b8;
}
.chap-item-check {
    font-size: 11px;
    color: transparent;
    flex-shrink: 0;
}
.custom-audio-chap-item.active .chap-item-check {
    color: #16a34a;
}
.custom-audio-chap-empty {
    padding: 16px;
    text-align: center;
    color: #94a3b8;
    font-size: 12px;
}

/* Custom File Upload Box */
.custom-audio-file-box {
    width: 100%;
    height: 38px;
    background: #f8fafc;
    border: 1.5px dashed #86efac;
    border-radius: 6px;
    padding: 0 8px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 6px;
    cursor: pointer;
    box-sizing: border-box;
    transition: all 0.2s ease;
    min-width: 0;
}
.custom-audio-file-box:hover {
    background: #f0fdf4;
    border-color: #16a34a;
}
.custom-audio-file-box.has-file {
    background: #ecfdf5;
    border-style: solid;
    border-color: #16a34a;
}
.file-box-left {
    display: flex;
    align-items: center;
    gap: 6px;
    min-width: 0;
    flex: 1 1 auto;
    overflow: hidden;
}
.file-box-left i {
    color: #16a34a;
    font-size: 14px;
    flex-shrink: 0;
}
.file-box-text {
    font-size: 12px;
    font-weight: 600;
    color: #1e293b;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    min-width: 0;
}
.file-box-btn {
    background: #16a34a;
    color: #ffffff;
    font-size: 11px;
    font-weight: 700;
    padding: 4px 8px;
    border-radius: 5px;
    flex-shrink: 0;
    display: inline-flex;
    align-items: center;
    gap: 4px;
    box-shadow: 0 1px 2px rgba(22, 163, 74, 0.2);
}
.file-box-clear {
    color: #ef4444;
    background: #fee2e2;
    width: 20px;
    height: 20px;
    border-radius: 50%;
    display: none;
    align-items: center;
    justify-content: center;
    font-size: 11px;
    cursor: pointer;
    flex-shrink: 0;
}
.file-box-clear:hover {
    background: #fca5a5;
    color: #b91c1c;
}

/* Audio URL Field */
.audio-link-input-wrap {
    position: relative;
    width: 100%;
    box-sizing: border-box;
}
.audio-link-icon {
    position: absolute;
    left: 10px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 12px;
    color: #94a3b8;
    pointer-events: none;
}
.audio-url-field {
    width: 100%;
    height: 38px;
    background: #f8fafc;
    border: 1px solid #cbd5e1;
    border-radius: 6px;
    padding: 0 10px 0 28px;
    font-size: 12px;
    color: #1e293b;
    outline: none;
    box-sizing: border-box;
    transition: border-color 0.15s ease, box-shadow 0.15s ease;
}
.audio-url-field:focus {
    background: #ffffff;
    border-color: #0284c7;
    box-shadow: 0 0 0 2px rgba(2, 132, 199, 0.15);
}

/* Bottom Action Bar */
.audio-form-bottom-bar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 10px;
    box-sizing: border-box;
    padding-top: 4px;
}
.auto-compress-box {
    display: flex;
    align-items: center;
    gap: 7px;
    background: #f0fdf4;
    border: 1px solid #bbf7d0;
    border-radius: 6px;
    padding: 6px 10px;
    cursor: pointer;
    user-select: none;
    margin: 0;
    box-sizing: border-box;
}
.auto-compress-box input[type="checkbox"] {
    accent-color: #16a34a;
    width: 15px;
    height: 15px;
    cursor: pointer;
    flex-shrink: 0;
}
.compress-text {
    font-size: 11.5px;
    color: #15803d;
    line-height: 1.3;
}
.compress-icon {
    color: #f59e0b;
}
.btn-save-audio {
    padding: 8px 20px;
    font-size: 13px;
    font-weight: 700;
    background: linear-gradient(135deg, #16a34a, #15803d);
    color: #ffffff;
    border: none;
    border-radius: 8px;
    box-shadow: 0 2px 6px rgba(22, 163, 74, 0.25);
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    transition: all 0.15s ease;
}
.btn-save-audio:hover {
    background: linear-gradient(135deg, #15803d, #14532d);
    box-shadow: 0 4px 10px rgba(22, 163, 74, 0.35);
    transform: translateY(-1px);
}
.btn-save-audio:active {
    transform: translateY(0);
}

.muop-fig3-popup-card {
    background: #ffffff;
    border: 1px solid #e5e7eb;
    border-radius: 18px;
    padding: 18px 20px;
    margin-bottom: 18px;
    box-shadow: 0 4px 18px rgba(0,0,0,0.05);
}

/* =========================================================================
   RESPONSIVE CHO MOBILE (MAX-WIDTH: 768px)
   ========================================================================= */
@media (max-width: 768px) {
    #modalManageStoryAudio .custom-modal-content,
    #modalStoryAudioPlayer .custom-modal-content {
        margin: 6px !important;
        max-height: 96vh !important;
        width: calc(100% - 12px) !important;
        max-width: 100% !important;
        border-radius: 14px !important;
    }
    .modal-audio-body {
        padding: 12px 10px !important;
    }
    .audio-source-choice-grid {
        display: flex !important;
        flex-direction: column !important;
        gap: 10px !important;
    }
    .audio-source-card {
        padding: 10px !important;
    }
    .custom-audio-file-box,
    .audio-url-field,
    .custom-audio-chap-trigger {
        height: 40px !important;
    }
    .audio-form-bottom-bar {
        flex-direction: column !important;
        align-items: stretch !important;
        gap: 10px !important;
    }
    .auto-compress-box {
        width: 100% !important;
        box-sizing: border-box !important;
    }
    .btn-save-audio {
        width: 100% !important;
        height: 42px !important;
        justify-content: center !important;
        font-size: 13.5px !important;
    }
    .manage-audio-table-wrap {
        overflow-x: auto !important;
        -webkit-overflow-scrolling: touch !important;
        border-radius: 8px !important;
    }
    .manage-audio-table {
        min-width: 480px !important;
    }
    .muop-fig3-popup-card {
        padding: 14px 12px !important;
    }
}
</style>
<!-- 1. MODAL TRÌNH PHÁT AUDIO TRUYỆN (CHUẨN HÌNH 3: POPUP APP NGHE NHẠC ĐĨA THAN XOAY TRÒN) -->
<div id="modalStoryAudioPlayer" class="custom-modal-backdrop" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.78); z-index: 999998; align-items: center; justify-content: center; padding: 14px; backdrop-filter: blur(4px);">
    <div class="custom-modal-content" style="background: #ffffff; width: 100%; max-width: 480px; border-radius: 20px; box-shadow: 0 20px 40px rgba(0,0,0,0.3); border: 1.5px solid #16a34a; overflow: hidden; display: flex; flex-direction: column; max-height: 92vh; animation: slideUp 0.25s ease;">
        
        <!-- Header: Tên truyện - Tên chương, Team dịch và nút thoát (X) -->
        <div style="background: #ffffff; border-bottom: 1px solid #f1f5f9; padding: 14px 18px; display: flex; align-items: flex-start; justify-content: space-between; gap: 12px;">
            <div style="flex: 1; min-width: 0;">
                <div style="display: flex; align-items: center; gap: 6px; margin-bottom: 3px;">
                    <span style="display: inline-block; width: 8px; height: 8px; border-radius: 50%; background: #16a34a; box-shadow: 0 0 6px rgba(22,163,74,0.6);"></span>
                    <span style="font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px; color: #16a34a; font-weight: 700;">Đang phát Audio</span>
                </div>
                <h3 id="playerModalStoryTitle" style="font-size: 16px; font-weight: 800; margin: 0 0 4px; color: #111827; line-height: 1.3; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                    ...
                </h3>
                <div style="display: flex; align-items: center; gap: 8px;">
                    <span id="playerCurrentChapterTitle" style="font-size: 13.5px; font-weight: 700; color: #15803d; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; max-width: 320px;">
                        Chưa chọn chương
                    </span>
                </div>
            </div>
            <button type="button" onclick="window.muopCloseAudioPlayerModal && window.muopCloseAudioPlayerModal()" style="background: #f1f5f9; border: none; color: #475569; width: 34px; height: 34px; border-radius: 50%; cursor: pointer; display: flex; align-items: center; justify-content: center; font-size: 15px; flex-shrink: 0; transition: all 0.2s ease;" title="Thoát trình phát">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <!-- Body: Đĩa than xoay tròn & Điều khiển -->
        <div class="modal-audio-body" style="padding: 12px 20px 16px; overflow-y: auto; flex: 1;">
            
            <!-- Thẻ audio HTML5 ẩn để điều khiển -->
            <audio id="mainStoryHtmlAudio" preload="metadata" style="display: none;"></audio>

            <!-- Ở GIỮA: ĐĨA THAN VINYL XOAY TRÒN VỚI ẢNH BÌA TRUYỆN -->
            <div class="music-player-vinyl-wrap">
                <div class="music-player-vinyl-disc" id="musicPlayerVinylDisc" title="Đĩa than xoay tròn khi phát audio">
                    <div class="music-player-vinyl-center">
                        <img id="musicPlayerCoverImg" src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/default-cover.jpg'); ?>" alt="Ảnh bìa truyện" />
                        <div class="music-player-center-hole"></div>
                    </div>
                </div>
            </div>

            <!-- BÊN DƯỚI: THANH TUA TIẾN TRÌNH THỜI GIAN (SEEKBAR) -->
            <div style="display: flex; align-items: center; gap: 10px; margin: 6px 0 12px;">
                <span id="audioPlayerCurrentTime" style="font-size: 12px; font-weight: 700; color: #64748b; min-width: 38px;">00:00</span>
                <div style="flex: 1; position: relative; display: flex; align-items: center;">
                    <input type="range" id="audioPlayerSeekBar" min="0" max="100" value="0" style="width: 100%; accent-color: #16a34a; cursor: pointer; height: 5px; border-radius: 3px;" />
                </div>
                <span id="audioPlayerDuration" style="font-size: 12px; font-weight: 700; color: #64748b; min-width: 38px; text-align: right;">00:00</span>
            </div>

            <!-- BÊN DƯỚI: HÀNG NÚT ĐIỀU KHIỂN (TỐC ĐỘ, CHƯƠNG TRƯỚC, PHÁT/TẠM DỪNG, CHƯƠNG TIẾP, PLAYLIST) -->
            <div style="display: flex; align-items: center; justify-content: space-between; padding: 4px 6px;">
                
                <!-- 1. Tốc độ phát Popup đẹp mắt (Hình 1) -->
                <div class="custom-speed-dropdown" id="dropdownPlayerSpeed">
                    <button type="button" class="btn-custom-speed-toggle" id="btnPlayerSpeedToggle" title="Tốc độ phát">
                        <span class="current-speed-text" id="playerCurrentSpeedText">1.0x</span>
                        <i class="fa-solid fa-chevron-up" style="font-size: 8px; opacity: 0.6;"></i>
                    </button>
                    <div class="custom-speed-menu" id="menuPlayerSpeed">
                        <div class="speed-menu-header">
                            <i class="fa-solid fa-gauge-high" style="color: #16a34a;"></i> Tốc độ phát
                        </div>
                        <div class="speed-grid-options">
                            <button type="button" class="speed-opt-btn" data-speed="0.75">0.75x</button>
                            <button type="button" class="speed-opt-btn is-active" data-speed="1.0">1.0x <i class="fa-solid fa-check"></i></button>
                            <button type="button" class="speed-opt-btn" data-speed="1.25">1.25x</button>
                            <button type="button" class="speed-opt-btn" data-speed="1.5">1.5x</button>
                            <button type="button" class="speed-opt-btn" data-speed="1.75">1.75x</button>
                            <button type="button" class="speed-opt-btn" data-speed="2.0">2.0x</button>
                            <button type="button" class="speed-opt-btn" data-speed="2.25">2.25x</button>
                            <button type="button" class="speed-opt-btn" data-speed="2.5">2.5x</button>
                            <button type="button" class="speed-opt-btn" data-speed="3.0" style="grid-column: span 2;">3.0x</button>
                        </div>
                    </div>
                </div>

                <!-- 2. Chương trước -->
                <button type="button" id="btnAudioPlayerPrev" style="width: 42px; height: 42px; border-radius: 50%; border: 1.5px solid #e2e8f0; background: #ffffff; color: #1e293b; font-size: 15px; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: all 0.2s ease;" title="Chương audio trước">
                    <i class="fa-solid fa-backward-step"></i>
                </button>

                <!-- 3. NÚT PHÁT / TẠM DỪNG TO TRÒN Ở GIỮA -->
                <button type="button" id="btnAudioPlayerPlayPause" style="width: 58px; height: 58px; border-radius: 50%; background: #16a34a; color: #ffffff; font-size: 20px; border: none; cursor: pointer; display: flex; align-items: center; justify-content: center; box-shadow: 0 6px 18px rgba(22, 163, 74, 0.42); transition: all 0.2s ease;" title="Phát / Tạm dừng">
                    <i class="fa-solid fa-play" id="playerMainIcon" style="margin-left: 2px;"></i>
                </button>

                <!-- 4. Chương tiếp theo -->
                <button type="button" id="btnAudioPlayerNext" style="width: 42px; height: 42px; border-radius: 50%; border: 1.5px solid #e2e8f0; background: #ffffff; color: #1e293b; font-size: 15px; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: all 0.2s ease;" title="Chương audio tiếp theo">
                    <i class="fa-solid fa-forward-step"></i>
                </button>

                <!-- 5. Nút mở danh sách chương (Playlist) -->
                <button type="button" id="btnToggleAudioPlaylist" style="width: 40px; height: 40px; border-radius: 10px; border: 1.5px solid #e2e8f0; background: #ffffff; color: #16a34a; font-size: 14px; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: all 0.2s ease;" title="Danh sách chương có audio">
                    <i class="fa-solid fa-list-ul"></i>
                </button>
            </div>

            <!-- Giữ select ẩn để không gãy logic cũ nếu có script khác gọi -->
            <select id="playerSpeedSelect" style="display: none;">
                <option value="0.75">0.75x</option>
                <option value="1.0" selected>1.0x</option>
                <option value="1.25">1.25x</option>
                <option value="1.5">1.5x</option>
                <option value="1.75">1.75x</option>
                <option value="2.0">2.0x</option>
                <option value="2.25">2.25x</option>
                <option value="2.5">2.5x</option>
                <option value="3.0">3x</option>
            </select>
            <span id="audioPlayerStatusText" style="display: none;"></span>

            <!-- DANH SÁCH CHƯƠNG AUDIO (PLAYLIST CÓ THỂ MỞ RỘNG / THU GỌN) -->
            <div id="playerPlaylistWrapper" style="margin-top: 14px; border-top: 1px solid #f1f5f9; padding-top: 10px;">
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 8px;">
                    <h4 style="font-size: 12.5px; font-weight: 700; color: #334155; margin: 0; display: flex; align-items: center; gap: 6px;">
                        <i class="fa-solid fa-headphones" style="color: #16a34a;"></i> Danh Sách Audio:
                    </h4>
                    <span id="playerAudioCountBadge" class="badge" style="background: #dcfce7; color: #15803d; font-size: 11px; padding: 2px 8px; border-radius: 12px; font-weight: 700;">
                        0 chương
                    </span>
                </div>

                <div id="playerPlaylistContainer" style="display: flex; flex-direction: column; gap: 6px; max-height: 180px; overflow-y: auto; padding-right: 4px;">
                    <!-- Danh sách chương audio được nạp bằng JavaScript -->
                    <div style="text-align: center; padding: 16px; color: var(--text-muted); font-size: 12.5px;">
                        <i class="fa-solid fa-spinner fa-spin" style="margin-right: 6px; color: #16a34a;"></i> Đang tải danh sách audio...
                    </div>
                </div>
            </div>
        </div>


    </div>
</div>

<!-- 2. MODAL QUẢN LÝ & THÊM AUDIO CHO TRUYỆN (DÀNH CHO DỊCH GIẢ & ADMIN - TỐI ƯU MOBILE) -->
<div id="modalManageStoryAudio" class="custom-modal-backdrop" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.72); z-index: 999999; align-items: center; justify-content: center; padding: 16px;">
    <div class="custom-modal-content" style="background: var(--bg-card); width: 100%; max-width: 680px; border-radius: var(--radius-md); box-shadow: var(--shadow-lg); border: 1.5px solid #16a34a; overflow: hidden; display: flex; flex-direction: column; max-height: 92vh;">
        
        <!-- Header -->
        <div style="background: linear-gradient(135deg, #16a34a, #15803d); color: #fff; padding: 16px 20px; display: flex; align-items: center; justify-content: space-between;">
            <div style="display: flex; align-items: center; gap: 10px;">
                <div style="width: 36px; height: 36px; border-radius: 50%; background: rgba(255,255,255,0.2); display: flex; align-items: center; justify-content: center; font-size: 18px;">
                    <i class="fa-solid fa-file-audio"></i>
                </div>
                <div>
                    <span style="font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px; opacity: 0.9; font-weight: 700; display: block;">
                        Kênh Dịch Giả & Quản Trị
                    </span>
                    <h3 id="manageAudioModalStoryTitle" style="font-size: 16px; font-weight: 700; margin: 2px 0 0 0; color: #fff; line-height: 1.3;">
                        Thêm & Quản Lý Audio Truyện
                    </h3>
                </div>
            </div>
            <button type="button" onclick="window.muopCloseManageAudioModal && window.muopCloseManageAudioModal()" style="background: rgba(255,255,255,0.15); border: none; color: #fff; width: 30px; height: 30px; border-radius: 50%; cursor: pointer; display: flex; align-items: center; justify-content: center; font-size: 15px;" title="Đóng">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <!-- Body -->
        <div class="modal-audio-body" style="padding: 20px; overflow-y: auto; flex: 1;">
            <div id="manageAudioAlert" class="alert-box" style="display: none; margin-bottom: 16px;"></div>

            <!-- Khung Thêm / Cập Nhật Audio Nhanh Theo Chương (Tự động 1 cột trên Mobile) -->
            <div style="background: var(--pastel-green, #f0fdf4); border: 1.5px solid var(--border-color, #bbf7d0); border-radius: var(--radius-md); padding: 16px 18px; margin-bottom: 20px;">
                <h4 style="font-size: 14px; font-weight: 700; color: var(--primary-green, #166534); margin: 0 0 10px 0; display: flex; align-items: center; gap: 6px;">
                    <i class="fa-solid fa-cloud-arrow-up"></i> Tải Lên / Cập Nhật Audio Cho Chương:
                </h4>

                <form id="formQuickUploadChapterAudio" enctype="multipart/form-data">
                    <input type="hidden" id="manageAudioStoryId" value="" />
                    
                    <!-- 1. BƯỚC 1: CHỌN CHƯƠNG CẦN GẮN AUDIO (RỘNG RÃI 100%, KHÔNG BỊ CO ÉP) -->
                    <div style="margin-bottom: 14px;">
                        <label class="form-label" style="font-size: 13px; font-weight: 700; color: #166534; display: flex; align-items: center; justify-content: space-between; margin-bottom: 6px;">
                            <span><i class="fa-solid fa-list-check" style="color: #16a34a;"></i> 1. Chọn Chương Cần Gắn Audio (*):</span>
                            <span style="font-size: 11px; font-weight: 600; color: #15803d; background: #dcfce7; padding: 2px 8px; border-radius: 4px;">Bước 1</span>
                        </label>
                        
                        <!-- Hidden native select for standard form & AJAX compatibility -->
                        <select id="manageAudioSelectChapter" style="display: none;" required>
                            <option value="">-- Chọn chương --</option>
                        </select>

                        <!-- CUSTOM CHAPTER SELECTOR -->
                        <div class="custom-audio-chap-select-wrap" id="customAudioChapSelectWrap">
                            <button type="button" class="custom-audio-chap-trigger" id="btnAudioChapTrigger" title="Nhấp để chọn chương">
                                <span class="chap-trig-icon"><i class="fa-solid fa-headphones"></i></span>
                                <span class="chap-trig-text" id="audioChapTriggerText">-- Chọn chương cần thêm/sửa audio --</span>
                                <span class="chap-trig-badge" id="audioChapTriggerBadge" style="display: none;"></span>
                                <span class="chap-trig-arrow"><i class="fa-solid fa-chevron-down"></i></span>
                            </button>

                            <div class="custom-audio-chap-dropdown" id="audioChapDropdown">
                                <div class="custom-audio-chap-search-box">
                                    <i class="fa-solid fa-magnifying-glass"></i>
                                    <input type="text" id="inputSearchAudioChapter" placeholder="Tìm số chương hoặc tên chương..." autocomplete="off" />
                                </div>
                                <div class="custom-audio-chap-list" id="audioChapList">
                                    <div class="custom-audio-chap-empty">Đang tải danh sách chương...</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 2. BƯỚC 2: CHỌN NGUỒN AUDIO (2 CỘT CÂN XỨNG TUYỆT ĐỐI, KHÔNG TRÀN, KHÔNG LỆCH) -->
                    <div style="margin-bottom: 14px;">
                        <label class="form-label" style="font-size: 13px; font-weight: 700; color: #166534; display: flex; align-items: center; justify-content: space-between; margin-bottom: 8px;">
                            <span><i class="fa-solid fa-music" style="color: #16a34a;"></i> 2. Chọn Nguồn Audio (Tải file lên HOẶC dán link trực tiếp):</span>
                            <span style="font-size: 11px; font-weight: 600; color: #15803d; background: #dcfce7; padding: 2px 8px; border-radius: 4px;">Bước 2</span>
                        </label>

                        <div class="audio-source-choice-grid">
                            <!-- Cách 1: Tải tệp từ máy / điện thoại -->
                            <div class="audio-source-card">
                                <div class="audio-source-title">
                                    <i class="fa-solid fa-cloud-arrow-up" style="color: #16a34a;"></i>
                                    <span>Cách 1: Tải file (.mp3, .m4a, .wav)</span>
                                </div>

                                <!-- Hidden file input -->
                                <input type="file" id="manageAudioFileInput" name="audio_file" accept="audio/*,.mp3,.m4a,.wav,.ogg,.aac" style="display: none;" />

                                <!-- Custom Upload Trigger Box -->
                                <div class="custom-audio-file-box" id="audioFileCustomBox">
                                    <div class="file-box-left" id="audioFileClickArea">
                                        <i class="fa-solid fa-file-audio" id="audioFileIcon"></i>
                                        <span class="file-box-text" id="audioFileNameDisplay">Chọn file âm thanh...</span>
                                    </div>
                                    <span class="file-box-clear" id="btnAudioFileClear" title="Hủy file này"><i class="fa-solid fa-xmark"></i></span>
                                    <span class="file-box-btn" id="btnBrowseAudioFile"><i class="fa-solid fa-cloud-arrow-up"></i> Tải lên</span>
                                </div>
                            </div>

                            <!-- Cách 2: Dán đường dẫn trực tiếp -->
                            <div class="audio-source-card">
                                <div class="audio-source-title">
                                    <i class="fa-solid fa-link" style="color: #0284c7;"></i>
                                    <span>Cách 2: Hoặc dán link trực tiếp</span>
                                </div>

                                <div class="audio-link-input-wrap">
                                    <i class="fa-solid fa-globe audio-link-icon"></i>
                                    <input type="url" id="manageAudioUrlInput" class="form-input audio-url-field" placeholder="https://example.com/audio/chuong-1.mp3" />
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 3. BƯỚC 3: TÙY CHỌN NÉN & NÚT LƯU AUDIO (CÂN ĐỐI 2 BÊN) -->
                    <div class="audio-form-bottom-bar">
                        <!-- Tự động tối ưu dung lượng -->
                        <label class="auto-compress-box" for="manageAutoCompressBeforeUpload">
                            <input type="checkbox" id="manageAutoCompressBeforeUpload" checked>
                            <span class="compress-text">
                                <i class="fa-solid fa-bolt compress-icon"></i>
                                <strong>Tự động tối ưu dung lượng</strong> (nén nhẹ 70-80%, tải siêu nhanh)
                            </span>
                        </label>

                        <!-- Nút Lưu Audio -->
                        <button type="submit" id="btnSubmitSaveChapterAudio" class="btn btn-save-audio">
                            <i class="fa-solid fa-floppy-disk"></i> Lưu Audio Chương Này
                        </button>
                    </div>
                </form>
            </div>

            <!-- Bảng Danh Sách Toàn Bộ Chương & Trạng Thái Audio (Cuộn ngang êm ái trên Mobile) -->
            <div>
                <h4 style="font-size: 13.5px; font-weight: 700; color: var(--text-color); margin: 0 0 10px 0; display: flex; align-items: center; justify-content: space-between;">
                    <span><i class="fa-solid fa-table-list" style="color: #16a34a;"></i> Trạng Thái Audio Từng Chương:</span>
                    <span id="manageAudioStatsSummary" style="font-size: 12px; color: var(--text-muted); font-weight: normal;">Đang nạp...</span>
                </h4>

                <div class="table-responsive manage-audio-table-wrap" style="max-height: 280px; overflow-y: auto; overflow-x: auto; border: 1px solid var(--border-color); border-radius: var(--radius-sm);">
                    <table class="data-table manage-audio-table" style="width: 100%; margin: 0; font-size: 12.5px;">
                        <thead style="position: sticky; top: 0; background: var(--bg-body); z-index: 2;">
                            <tr>
                                <th style="width: 70px; text-align: center;">Chương</th>
                                <th>Tên Chương</th>
                                <th style="width: 130px; text-align: center;">Audio</th>
                                <th style="width: 75px; text-align: center;">Lượt nghe</th>
                                <th style="width: 140px; text-align: center;">Thao Tác</th>
                            </tr>
                        </thead>
                        <tbody id="manageAudioTableBody">
                            <tr>
                                <td colspan="5" style="text-align: center; padding: 25px; color: var(--text-muted);">
                                    <i class="fa-solid fa-spinner fa-spin" style="color: #16a34a;"></i> Đang nạp danh sách chương...
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div style="border-top: 1px solid var(--border-color); padding: 12px 20px; background: var(--bg-body); display: flex; justify-content: flex-end; align-items: center;">
            <button type="button" class="btn btn-secondary" onclick="window.muopCloseManageAudioModal && window.muopCloseManageAudioModal()" style="padding: 7px 18px; font-size: 13px;">
                Đóng
            </button>
        </div>
    </div>
</div>

<script>
(function() {
    var currentAudioList = [];
    var currentPlayingIndex = -1;
    var currentStoryId = 0;
    var currentStoryTitle = '';
    var speeds = [1.0, 1.25, 1.5, 2.0, 0.75];
    var currentSpeedIndex = 0;

    var playerModal = document.getElementById('modalStoryAudioPlayer');
    var manageModal = document.getElementById('modalManageStoryAudio');
    var audioElement = document.getElementById('mainStoryHtmlAudio');
    var seekBar = document.getElementById('audioPlayerSeekBar');
    var curTimeEl = document.getElementById('audioPlayerCurrentTime');
    var durTimeEl = document.getElementById('audioPlayerDuration');
    var btnPlayPause = document.getElementById('btnAudioPlayerPlayPause');
    var btnSpeed = document.getElementById('btnAudioPlayerSpeed');
    var btnPrev = document.getElementById('btnAudioPlayerPrev');
    var btnNext = document.getElementById('btnAudioPlayerNext');

    var ajaxUrl = (window.muopConfig && window.muopConfig.ajaxUrl) ? window.muopConfig.ajaxUrl : '<?php echo esc_js(admin_url("admin-ajax.php")); ?>';
    var nonceVal = (window.muopConfig && window.muopConfig.nonce) ? window.muopConfig.nonce : '';

    function formatTime(seconds) {
        if (isNaN(seconds) || seconds < 0) return '00:00';
        var mins = Math.floor(seconds / 60);
        var secs = Math.floor(seconds % 60);
        return String(mins).padStart(2, '0') + ':' + String(secs).padStart(2, '0');
    }

    // Ghi nhận lượt nghe vào CSDL
    function logAudioListen(storyId, chapterId, chapterNum) {
        if (!storyId || !chapterId) return;
        var fd = new FormData();
        fd.append('action', 'muop_record_audio_listen');
        fd.append('story_id', storyId);
        fd.append('chapter_id', chapterId);
        fd.append('chapter_num', chapterNum || 1);
        fetch(ajaxUrl, { method: 'POST', body: fd }).catch(function(){});
    }

    // =========================================================================
    // 1. TRÌNH PHÁT AUDIO PLAYER (HÌNH 3 MÀU XANH LÁ)
    // =========================================================================
    var speedSelectEl = document.getElementById('playerSpeedSelect');
    var statusTextEl = document.getElementById('audioPlayerStatusText');
    var mainIconEl = document.getElementById('playerMainIcon');

    function playTrackIndex(idx) {
        if (!currentAudioList || !currentAudioList[idx]) return;
        currentPlayingIndex = idx;
        var track = currentAudioList[idx];

        var titleEl = document.getElementById('playerCurrentChapterTitle');
        if (titleEl) {
            var rawT = track.title || '';
            var cNum = track.chapter_num ? String(track.chapter_num) : '';
            var regPref = new RegExp('^\\s*chương\\s*' + cNum + '\\s*[:\\-\\.]\\s*', 'i');
            if (regPref.test(rawT)) {
                rawT = rawT.replace(regPref, '').trim();
            } else if (/^\\s*chương\\s*\\d+\\s*[:\\-\\.]\\s*/i.test(rawT)) {
                rawT = rawT.replace(/^\\s*chương\\s*\\d+\\s*[:\\-\\.]\\s*/i, '').trim();
            }
            if (!rawT) rawT = 'Chương ' + cNum;
            titleEl.textContent = rawT;
        }
        if (statusTextEl) statusTextEl.textContent = 'Đang phát...';

        if (audioElement) {
            audioElement.src = track.audio_url;
            var curRate = speedSelectEl ? parseFloat(speedSelectEl.value) : 1.0;
            audioElement.playbackRate = curRate || 1.0;
            audioElement.play().then(function() {
                if (mainIconEl) mainIconEl.className = 'fa-solid fa-pause';
                if (btnPlayPause) btnPlayPause.style.background = '#15803d';
                var vinyl = document.getElementById('musicPlayerVinylDisc');
                if (vinyl) vinyl.classList.add('is-playing');
                logAudioListen(currentStoryId, track.id, track.chapter_num);
            }).catch(function(e) {
                if (mainIconEl) mainIconEl.className = 'fa-solid fa-play';
                if (btnPlayPause) btnPlayPause.style.background = '#16a34a';
                var vinyl = document.getElementById('musicPlayerVinylDisc');
                if (vinyl) vinyl.classList.remove('is-playing');
            });
        }

        updateNavButtons();
        renderPlayerPlaylist();
    }

    function updateNavButtons() {
        if (btnPrev) {
            btnPrev.disabled = (currentPlayingIndex <= 0);
            btnPrev.style.opacity = (currentPlayingIndex <= 0) ? '0.5' : '1';
        }
        if (btnNext) {
            btnNext.disabled = (currentPlayingIndex + 1 >= currentAudioList.length);
            btnNext.style.opacity = (currentPlayingIndex + 1 >= currentAudioList.length) ? '0.5' : '1';
        }
    }

    function renderPlayerPlaylist() {
        var container = document.getElementById('playerPlaylistContainer');
        if (!container) return;

        if (!currentAudioList || !currentAudioList.length) {
            container.innerHTML = '<div style="text-align: center; padding: 20px; color: var(--text-muted); font-size: 13px;"><i class="fa-solid fa-circle-info"></i> Bộ truyện này hiện chưa có chương nào được tải audio. Dịch giả sẽ sớm cập nhật!</div>';
            return;
        }

        var html = '';
        currentAudioList.forEach(function(item, idx) {
            var isCurrent = (idx === currentPlayingIndex);
            var itemBg = isCurrent ? '#dcfce7' : 'var(--bg-card)';
            var itemBorder = isCurrent ? '1.5px solid #16a34a' : '1px solid var(--border-color)';
            var titleColor = isCurrent ? '#15803d' : 'var(--text-color)';
            var icon = isCurrent ? '<i class="fa-solid fa-volume-high" style="color: #16a34a;"></i>' : '<i class="fa-regular fa-circle-play" style="color: var(--text-muted);"></i>';

            html += '<div onclick="window.muopPlayAudioIndex(' + idx + ')" style="display: flex; align-items: center; justify-content: space-between; padding: 10px 14px; background: ' + itemBg + '; border: ' + itemBorder + '; border-radius: var(--radius-sm); cursor: pointer; transition: all 0.15s ease;">' +
                '<div style="display: flex; align-items: center; gap: 10px; overflow: hidden;">' +
                    '<span style="font-size: 15px;">' + icon + '</span>' +
                    '<div style="overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">' +
                        '<strong style="color: ' + titleColor + '; font-size: 13px;">Chương ' + item.chapter_num + ':</strong> ' +
                        '<span style="color: var(--text-muted); font-size: 12.5px;">' + (item.title || '') + '</span>' +
                    '</div>' +
                '</div>' +
                '<div style="display: flex; align-items: center; gap: 8px;">' +
                    (item.audio_views > 0 ? '<span style="font-size: 11px; color: var(--text-muted); white-space: nowrap;"><i class="fa-solid fa-headphones" style="color: #16a34a;"></i> ' + Number(item.audio_views).toLocaleString() + '</span>' : '') +
                    (isCurrent ? '<span class="badge" style="background: #16a34a; color: #fff; font-size: 10.5px; padding: 2px 7px; border-radius: 4px; font-weight: 700;">Đang phát</span>' : '<span style="font-size: 11.5px; color: #16a34a; font-weight: 600;">Phát <i class="fa-solid fa-play" style="font-size: 10px;"></i></span>') +
                '</div>' +
            '</div>';
        });

        container.innerHTML = html;
    }

    window.muopPlayAudioIndex = function(idx) {
        playTrackIndex(idx);
    };

    // Trình phát audio thực tế sau khi đã mở khóa hoặc người dùng đã xác nhận
    window.muopLaunchStoryAudioPlayer = function(storyId, storyTitle, autoPlayChapterId) {
        currentStoryId = storyId || currentStoryId;
        currentStoryTitle = storyTitle || currentStoryTitle;
        currentPlayingIndex = -1;

        if (!playerModal) playerModal = document.getElementById('modalStoryAudioPlayer');
        if (playerModal) {
            var stEl = document.getElementById('playerModalStoryTitle');
            if (stEl) stEl.textContent = currentStoryTitle || 'Bộ truyện';
            playerModal.style.setProperty('display', 'flex', 'important');
        }

        var fd = new FormData();
        fd.append('action', 'muop_get_story_audio_list');
        fd.append('story_id', currentStoryId);

        fetch(ajaxUrl, { method: 'POST', body: fd })
            .then(function(r) { return r.json(); })
            .then(function(res) {
                if (res.success && res.data) {
                    currentAudioList = res.data.audio_chapters || [];
                    currentStoryTitle = res.data.story_title || currentStoryTitle;
                    
                    var stEl = document.getElementById('playerModalStoryTitle');
                    if (stEl) stEl.textContent = currentStoryTitle || 'Bộ truyện';

                    var coverImg = document.getElementById('musicPlayerCoverImg');
                    if (coverImg && res.data.story_cover) {
                        coverImg.src = res.data.story_cover;
                    }

// Đã bỏ hiển thị Team dịch ở header theo yêu cầu Hình 4

                    var countBadge = document.getElementById('playerAudioCountBadge');
                    if (countBadge) countBadge.textContent = currentAudioList.length + ' chương';

                    if (currentAudioList.length > 0) {
                        var targetIdx = 0;
                        if (autoPlayChapterId) {
                            var found = currentAudioList.findIndex(function(it) { return it.id == autoPlayChapterId; });
                            if (found !== -1) targetIdx = found;
                        }
                        playTrackIndex(targetIdx);
                    } else {
                        var curTitle = document.getElementById('playerCurrentChapterTitle');
                        if (curTitle) curTitle.textContent = 'Chưa có chương nào có audio';
                        renderPlayerPlaylist();
                    }
                } else {
                    currentAudioList = [];
                    renderPlayerPlaylist();
                }
            })
            .catch(function() {
                currentAudioList = [];
                renderPlayerPlaylist();
            });
    };

    // Mở Modal Trình Phát Audio (Có kiểm tra Popup Shopee cho độc giả)
    window.muopOpenStoryAudioPlayer = function(storyId, storyTitle, autoPlayChapterId) {
        storyId = storyId || currentStoryId;
        storyTitle = storyTitle || currentStoryTitle;

        // 1. Kiểm tra trạng thái đã mở khóa audio trong session / local
        var isUnlocked = false;
        if (window.AffiliateManager && typeof window.AffiliateManager.isAudioUnlocked === 'function') {
            isUnlocked = window.AffiliateManager.isAudioUnlocked(storyId);
        } else {
            try {
                if (sessionStorage.getItem('muop_unlocked_audio_' + storyId) === 'true' ||
                    localStorage.getItem('muop_unlocked_audio_' + storyId) === 'true') {
                    isUnlocked = true;
                }
            } catch(e) {}
        }

        // 2. Nếu đã mở khóa -> Mở thẳng trình phát audio
        if (isUnlocked) {
            window.muopLaunchStoryAudioPlayer(storyId, storyTitle, autoPlayChapterId);
            return;
        }

        // 3. Nếu chưa mở khóa -> Hiển thị Popup Shopee để người độc giả nhấn ủng hộ
        if (window.AffiliateManager && typeof window.AffiliateManager.showAudioShopeePopup === 'function') {
            window.AffiliateManager.showAudioShopeePopup(storyId, storyTitle, function() {
                window.muopLaunchStoryAudioPlayer(storyId, storyTitle, autoPlayChapterId);
            });
            return;
        }

        // Dự phòng mở thẳng nếu chưa load AffiliateManager
        window.muopLaunchStoryAudioPlayer(storyId, storyTitle, autoPlayChapterId);
    };

    window.muopCloseAudioPlayerModal = function() {
        if (playerModal) playerModal.style.display = 'none';
        if (audioElement) audioElement.pause();
    };

    // Sự kiện Audio Element
    if (audioElement) {
        audioElement.addEventListener('timeupdate', function() {
            if (audioElement.duration) {
                var progress = (audioElement.currentTime / audioElement.duration) * 100;
                if (seekBar) seekBar.value = progress;
                if (curTimeEl) curTimeEl.textContent = formatTime(audioElement.currentTime);
                if (durTimeEl) durTimeEl.textContent = formatTime(audioElement.duration);
            }
        });

        audioElement.addEventListener('ended', function() {
            var vinyl = document.getElementById('musicPlayerVinylDisc');
            if (vinyl) vinyl.classList.remove('is-playing');

            // Tự động chuyển tiếp sang chương kế tiếp (Chương 2, 3, 4...)
            if (currentPlayingIndex + 1 < currentAudioList.length) {
                if (statusTextEl) statusTextEl.textContent = 'Đang chuyển tiếp sang chương kế tiếp...';
                setTimeout(function() {
                    playTrackIndex(currentPlayingIndex + 1);
                }, 800);
            } else {
                if (mainIconEl) mainIconEl.className = 'fa-solid fa-rotate-right';
                if (statusTextEl) statusTextEl.textContent = 'Đã nghe hết tất cả chương!';
                if (btnPlayPause) btnPlayPause.style.background = '#16a34a';
            }
        });

        audioElement.addEventListener('play', function() {
            if (mainIconEl) mainIconEl.className = 'fa-solid fa-pause';
            if (statusTextEl) statusTextEl.textContent = 'Đang phát...';
            if (btnPlayPause) btnPlayPause.style.background = '#15803d';
            var vinyl = document.getElementById('musicPlayerVinylDisc');
            if (vinyl) vinyl.classList.add('is-playing');
        });

        audioElement.addEventListener('pause', function() {
            if (mainIconEl) mainIconEl.className = 'fa-solid fa-play';
            if (statusTextEl) statusTextEl.textContent = 'Đã tạm dừng';
            if (btnPlayPause) btnPlayPause.style.background = '#16a34a';
            var vinyl = document.getElementById('musicPlayerVinylDisc');
            if (vinyl) vinyl.classList.remove('is-playing');
        });
    }

    if (seekBar && audioElement) {
        seekBar.addEventListener('input', function() {
            if (audioElement.duration) {
                audioElement.currentTime = (seekBar.value / 100) * audioElement.duration;
            }
        });
    }

    if (btnPlayPause && audioElement) {
        btnPlayPause.addEventListener('click', function() {
            if (audioElement.paused) {
                if (!audioElement.src && currentAudioList.length > 0) {
                    playTrackIndex(0);
                } else {
                    audioElement.play();
                }
            } else {
                audioElement.pause();
            }
        });
    }

    if (btnPrev) {
        btnPrev.addEventListener('click', function() {
            if (currentPlayingIndex > 0) {
                playTrackIndex(currentPlayingIndex - 1);
            }
        });
    }

    if (btnNext) {
        btnNext.addEventListener('click', function() {
            if (currentPlayingIndex + 1 < currentAudioList.length) {
                playTrackIndex(currentPlayingIndex + 1);
            }
        });
    }

    if (speedSelectEl && audioElement) {
        speedSelectEl.addEventListener('change', function() {
            var sp = parseFloat(this.value) || 1.0;
            audioElement.playbackRate = sp;
        });
    }

    // =========================================================================
        // Custom Speed Popup cho Player Modal (Hình 1 & 3)
    var pSpeedToggle = document.getElementById('btnPlayerSpeedToggle');
    var pSpeedMenu = document.getElementById('menuPlayerSpeed');
    var pSpeedLabel = document.getElementById('playerCurrentSpeedText');
    var pSpeedButtons = pSpeedMenu ? pSpeedMenu.querySelectorAll('.speed-opt-btn') : [];

    if (pSpeedToggle && pSpeedMenu) {
        pSpeedToggle.addEventListener('click', function(e) {
            e.stopPropagation();
            pSpeedMenu.classList.toggle('show');
        });

        document.addEventListener('click', function(e) {
            if (!pSpeedToggle.contains(e.target) && !pSpeedMenu.contains(e.target)) {
                pSpeedMenu.classList.remove('show');
            }
        });

        pSpeedButtons.forEach(function(b) {
            b.addEventListener('click', function(e) {
                e.stopPropagation();
                var val = parseFloat(this.getAttribute('data-speed')) || 1.0;
                if (audioElement) audioElement.playbackRate = val;
                if (pSpeedLabel) pSpeedLabel.textContent = val + (val === 3 ? '.0x' : 'x');
                if (speedSelectEl) speedSelectEl.value = (val === 3 ? '3.0' : String(val));
                pSpeedButtons.forEach(function(x) {
                    x.classList.remove('is-active');
                    var ch = x.querySelector('.fa-check');
                    if (ch) ch.remove();
                });
                this.classList.add('is-active');
                this.innerHTML = (val === 3 ? '3.0x' : val + 'x') + ' <i class="fa-solid fa-check"></i>';
                pSpeedMenu.classList.remove('show');
            });
        });
    }

    // Toggle danh sách phát chương (Playlist)
    var btnTogglePlaylist = document.getElementById('btnToggleAudioPlaylist');
    var playlistWrapper = document.getElementById('playerPlaylistWrapper');
    if (btnTogglePlaylist && playlistWrapper) {
        btnTogglePlaylist.addEventListener('click', function() {
            if (playlistWrapper.style.display === 'none') {
                playlistWrapper.style.display = 'block';
                btnTogglePlaylist.style.color = '#16a34a';
                btnTogglePlaylist.style.borderColor = '#16a34a';
            } else {
                playlistWrapper.style.display = 'none';
                btnTogglePlaylist.style.color = '#64748b';
                btnTogglePlaylist.style.borderColor = '#e2e8f0';
            }
        });
    }

    // 2. MODAL QUẢN LÝ AUDIO CHO DỊCH GIẢ & ADMIN
    // =========================================================================
    window.muopOpenManageAudioModal = function(storyId, storyTitle) {
        currentStoryId = storyId || currentStoryId;
        var modal = document.getElementById('modalManageStoryAudio');
        if (!modal) return;

        var sidEl = document.getElementById('manageAudioStoryId');
        if (sidEl) sidEl.value = currentStoryId;
        var stEl = document.getElementById('manageAudioModalStoryTitle');
        if (stEl) stEl.textContent = storyTitle ? ('Quản Lý Audio: ' + storyTitle) : 'Thêm & Quản Lý Audio';
        var alertEl = document.getElementById('manageAudioAlert');
        if (alertEl) alertEl.style.display = 'none';

        loadManageAudioChapters(currentStoryId);
        modal.style.display = 'flex';
    };

    window.muopCloseManageAudioModal = function() {
        if (manageModal) manageModal.style.display = 'none';
    };

        // =========================================================================
    // CUSTOM CHAPTER SELECTOR & AUDIO FILE PICKER LOGIC (PURE VANILLA JS - NO JQUERY)
    // =========================================================================
    var customAudioChaptersData = [];

    var audioChapWrap = document.getElementById('customAudioChapSelectWrap');
    var audioChapTrigger = document.getElementById('btnAudioChapTrigger');
    var audioChapText = document.getElementById('audioChapTriggerText');
    var audioChapBadge = document.getElementById('audioChapTriggerBadge');
    var audioChapDropdown = document.getElementById('audioChapDropdown');
    var audioChapSearch = document.getElementById('inputSearchAudioChapter');
    var audioChapList = document.getElementById('audioChapList');
    var nativeChapSelect = document.getElementById('manageAudioSelectChapter');

    function openAudioChapDropdown() {
        if (!audioChapWrap) return;
        audioChapWrap.classList.add('open');
        if (audioChapSearch) {
            audioChapSearch.value = '';
            filterAudioChapterItems('');
            setTimeout(function() { audioChapSearch.focus(); }, 60);
        }
    }

    function closeAudioChapDropdown() {
        if (!audioChapWrap) return;
        audioChapWrap.classList.remove('open');
    }

    if (audioChapTrigger) {
        audioChapTrigger.addEventListener('click', function(e) {
            e.stopPropagation();
            if (audioChapWrap && audioChapWrap.classList.contains('open')) {
                closeAudioChapDropdown();
            } else {
                openAudioChapDropdown();
            }
        });
    }

    document.addEventListener('click', function(e) {
        if (audioChapWrap && !audioChapWrap.contains(e.target)) {
            closeAudioChapDropdown();
        }
    });

    if (audioChapDropdown) {
        audioChapDropdown.addEventListener('click', function(e) {
            e.stopPropagation();
        });
    }

    function filterAudioChapterItems(q) {
        if (!audioChapList) return;
        q = (q || '').trim().toLowerCase();
        var items = audioChapList.querySelectorAll('.custom-audio-chap-item');
        var visibleCount = 0;
        items.forEach(function(item) {
            var text = (item.getAttribute('data-search-text') || '').toLowerCase();
            if (!q || text.indexOf(q) !== -1) {
                item.style.display = 'flex';
                visibleCount++;
            } else {
                item.style.display = 'none';
            }
        });
        var empty = audioChapList.querySelector('.custom-audio-chap-empty');
        if (empty) {
            if (visibleCount === 0) {
                empty.style.display = 'block';
                empty.textContent = 'Không tìm thấy chương nào khớp';
            } else {
                empty.style.display = 'none';
            }
        }
    }

    if (audioChapSearch) {
        audioChapSearch.addEventListener('input', function() {
            filterAudioChapterItems(this.value);
        });
    }

    function renderCustomChapterList(allChaps) {
        customAudioChaptersData = allChaps || [];
        if (!audioChapList) return;
        if (!customAudioChaptersData.length) {
            audioChapList.innerHTML = '<div class="custom-audio-chap-empty">Truyện này chưa có chương nào.</div>';
            return;
        }

        var html = '<div class="custom-audio-chap-item active" data-chapter-id="" data-search-text="chon chuong tat ca">' +
                   '  <span class="chap-item-num"><i class="fa-solid fa-list"></i></span>' +
                   '  <span class="chap-item-title">-- Chọn chương cần thêm/sửa audio --</span>' +
                   '  <span class="chap-item-check"><i class="fa-solid fa-check"></i></span>' +
                   '</div>';

        customAudioChaptersData.forEach(function(ch) {
            var statusClass = ch.has_audio ? 'has' : 'none';
            var statusText = ch.has_audio ? '🎧 Đã có audio' : 'Chưa có';
            var searchTxt = ('chương ' + ch.chapter_num + ' ' + (ch.title || '') + (ch.has_audio ? ' da co audio' : ' chua co')).toLowerCase();

            html += '<div class="custom-audio-chap-item" data-chapter-id="' + ch.id + '" data-search-text="' + searchTxt + '">' +
                    '  <span class="chap-item-num">Ch. ' + ch.chapter_num + '</span>' +
                    '  <span class="chap-item-title">' + (ch.title ? ch.title : 'Chương ' + ch.chapter_num) + '</span>' +
                    '  <span class="chap-item-status ' + statusClass + '">' + statusText + '</span>' +
                    '  <span class="chap-item-check"><i class="fa-solid fa-check"></i></span>' +
                    '</div>';
        });

        html += '<div class="custom-audio-chap-empty" style="display:none;"></div>';
        audioChapList.innerHTML = html;

        // Bind click events on items
        var items = audioChapList.querySelectorAll('.custom-audio-chap-item');
        items.forEach(function(item) {
            item.addEventListener('click', function() {
                var chId = this.getAttribute('data-chapter-id') || '';
                setCustomChapterSelected(chId);
                closeAudioChapDropdown();
            });
        });
    }

    function setCustomChapterSelected(chId) {
        if (!audioChapList) return;
        var items = audioChapList.querySelectorAll('.custom-audio-chap-item');
        items.forEach(function(it) { it.classList.remove('active'); });

        var targetCh = null;
        if (chId) {
            targetCh = customAudioChaptersData.find(function(c) { return c.id == chId; });
        }

        if (targetCh) {
            var targetItem = audioChapList.querySelector('.custom-audio-chap-item[data-chapter-id="' + chId + '"]');
            if (targetItem) targetItem.classList.add('active');
            if (audioChapText) audioChapText.textContent = 'Chương ' + targetCh.chapter_num + ': ' + (targetCh.title || '');
            if (audioChapBadge) {
                audioChapBadge.style.display = 'inline-block';
                if (targetCh.has_audio) {
                    audioChapBadge.className = 'chap-trig-badge has-audio';
                    audioChapBadge.innerHTML = '<i class="fa-solid fa-headphones"></i> Đã có audio';
                } else {
                    audioChapBadge.className = 'chap-trig-badge no-audio';
                    audioChapBadge.innerHTML = 'Chưa có audio';
                }
            }
            if (nativeChapSelect) nativeChapSelect.value = chId;
        } else {
            var firstItem = audioChapList.querySelector('.custom-audio-chap-item');
            if (firstItem) firstItem.classList.add('active');
            if (audioChapText) audioChapText.textContent = '-- Chọn chương cần thêm/sửa audio --';
            if (audioChapBadge) audioChapBadge.style.display = 'none';
            if (nativeChapSelect) nativeChapSelect.value = '';
        }
    }

    // Custom File Box Click & Change
    var fileInput = document.getElementById('manageAudioFileInput');
    var fileCustomBox = document.getElementById('audioFileCustomBox');
    var fileNameDisplay = document.getElementById('audioFileNameDisplay');
    var fileClearBtn = document.getElementById('btnAudioFileClear');
    var audioFileClickArea = document.getElementById('audioFileClickArea');
    var btnBrowseAudioFile = document.getElementById('btnBrowseAudioFile');
    var audioFileIcon = document.getElementById('audioFileIcon');

    function triggerFileBrowse(e) {
        e.stopPropagation();
        if (fileInput) fileInput.click();
    }

    if (audioFileClickArea) audioFileClickArea.addEventListener('click', triggerFileBrowse);
    if (btnBrowseAudioFile) btnBrowseAudioFile.addEventListener('click', triggerFileBrowse);

    if (fileClearBtn) {
        fileClearBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            if (fileInput) fileInput.value = '';
            resetAudioFileInputUI();
        });
    }

    if (fileInput) {
        fileInput.addEventListener('change', function() {
            if (this.files && this.files[0]) {
                var f = this.files[0];
                var sizeMb = (f.size / (1024 * 1024)).toFixed(1);
                if (fileNameDisplay) fileNameDisplay.textContent = f.name + ' (' + sizeMb + ' MB)';
                if (fileCustomBox) fileCustomBox.classList.add('has-file');
                if (fileClearBtn) fileClearBtn.style.display = 'inline-flex';
                if (audioFileIcon) {
                    audioFileIcon.classList.remove('fa-file-audio');
                    audioFileIcon.classList.add('fa-file-circle-check');
                }
            } else {
                resetAudioFileInputUI();
            }
        });
    }

    function resetAudioFileInputUI() {
        if (fileNameDisplay) fileNameDisplay.textContent = 'Chọn file âm thanh từ máy tính/điện thoại...';
        if (fileCustomBox) fileCustomBox.classList.remove('has-file');
        if (fileClearBtn) fileClearBtn.style.display = 'none';
        if (audioFileIcon) {
            audioFileIcon.classList.remove('fa-file-circle-check');
            audioFileIcon.classList.add('fa-file-audio');
        }
    }

    // Sync when muopSelectChapterForAudio is called externally
    var origMuopSelectChapter = window.muopSelectChapterForAudio;
    window.muopSelectChapterForAudio = function(chapterId) {
        setCustomChapterSelected(chapterId);
        if (typeof origMuopSelectChapter === 'function') {
            origMuopSelectChapter(chapterId);
        }
    };

    function loadManageAudioChapters(storyId) {
        var tbody = document.getElementById('manageAudioTableBody');
        var select = document.getElementById('manageAudioSelectChapter');
        if (tbody) tbody.innerHTML = '<tr><td colspan="5" style="text-align: center; padding: 25px; color: var(--text-muted);"><i class="fa-solid fa-spinner fa-spin"></i> Đang nạp danh sách chương...</td></tr>';
        if (select) select.innerHTML = '<option value="">-- Chọn chương --</option>';

        var fd = new FormData();
        fd.append('action', 'muop_get_story_audio_list');
        fd.append('story_id', storyId);

        fetch(ajaxUrl, { method: 'POST', body: fd })
            .then(function(r) { return r.json(); })
            .then(function(res) {
                if (res.success && res.data) {
                    var allChaps = res.data.all_chapters || [];
                    var audioCount = res.data.audio_count || 0;
                    var summaryEl = document.getElementById('manageAudioStatsSummary');
                    if (summaryEl) summaryEl.textContent = audioCount + ' / ' + allChaps.length + ' chương đã có audio';

                    if (!allChaps.length) {
                        tbody.innerHTML = '<tr><td colspan="5" style="text-align: center; padding: 20px; color: var(--text-muted);">Bộ truyện này hiện chưa có chương nào. Vui lòng thêm chương trước!</td></tr>';
                        return;
                    }

                    var rows = '';
                    var opts = '<option value="">-- Chọn chương cần thêm/sửa audio --</option>';

                    allChaps.forEach(function(ch) {
                        opts += '<option value="' + ch.id + '">Chương ' + ch.chapter_num + ': ' + ch.title + (ch.has_audio ? ' (Đã có audio)' : '') + '</option>';

                        var badge = ch.has_audio 
                            ? '<span class="badge" style="background:#e0f2fe; color:#0284c7; font-weight:700;"><i class="fa-solid fa-circle-check"></i> Đã có audio</span>' 
                            : '<span class="badge" style="background:#f1f5f9; color:#64748b;"><i class="fa-solid fa-circle-xmark"></i> Chưa có</span>';

                        var playBtn = ch.has_audio 
                            ? '<button type="button" class="btn btn-outline btn-xs" onclick="window.muopOpenStoryAudioPlayer(' + storyId + ', \'' + (currentStoryTitle || '').replace(/'/g, "\\'") + '\', ' + ch.id + ')" style="padding: 2px 7px; color:#0284c7; border-color:#bae6fd;" title="Nghe thử"><i class="fa-solid fa-play"></i> Nghe</button>' 
                            : '';

                        var delBtn = ch.has_audio 
                            ? '<button type="button" class="btn btn-outline btn-xs" onclick="window.muopDeleteChapterAudio(' + storyId + ', ' + ch.id + ')" style="padding: 2px 7px; color:#dc2626; border-color:#fecaca;" title="Xóa audio"><i class="fa-solid fa-trash-can"></i> Xóa</button>' 
                            : '';

                        var selectBtn = '<button type="button" class="btn btn-outline btn-xs" onclick="window.muopSelectChapterForAudio(' + ch.id + ')" style="padding: 2px 7px;" title="Chọn chương này để thêm/đổi audio"><i class="fa-solid fa-upload"></i> Nạp</button>';

                        rows += '<tr>' +
                            '<td style="text-align: center; font-weight: 700;">' + ch.chapter_num + '</td>' +
                            '<td>' +
                                '<div style="font-weight: 600; color: var(--text-color);">' + ch.title + '</div>' +
                                (ch.audio_url ? '<div style="font-size: 11px; color: var(--text-muted); font-family: monospace; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; max-width: 250px;">' + ch.audio_url + '</div>' : '') +
                            '</td>' +
                            '<td style="text-align: center;">' + badge + '</td>' +
                            '<td style="text-align: center; font-weight: 600; color: #0284c7;">' + Number(ch.audio_views || 0).toLocaleString() + '</td>' +
                            '<td style="text-align: center;"><div style="display: inline-flex; gap: 4px;">' + playBtn + selectBtn + delBtn + '</div></td>' +
                        '</tr>';
                    });

                    tbody.innerHTML = rows;
                    select.innerHTML = opts;
                    renderCustomChapterList(allChaps);
                    setCustomChapterSelected('');
                }
            });
    }

    window.muopSelectChapterForAudio = function(chapterId) {
        var select = document.getElementById('manageAudioSelectChapter');
        if (select) {
            select.value = chapterId;
            select.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            select.focus();
        }
    };

    window.muopDeleteChapterAudio = function(storyId, chapterId) {
        if (!confirm('Bạn có chắc chắn muốn xóa file audio của chương này không?')) return;
        var fd = new FormData();
        fd.append('action', 'muop_save_chapter_audio');
        fd.append('action_type', 'delete');
        fd.append('story_id', storyId);
        fd.append('chapter_id', chapterId);
        fd.append('nonce', nonceVal);

        fetch(ajaxUrl, { method: 'POST', body: fd })
            .then(function(r) { return r.json(); })
            .then(function(res) {
                if (res.success) {
                    resetAudioFileInputUI();
                            loadManageAudioChapters(storyId);
                } else {
                    alert(res.data && res.data.message ? res.data.message : 'Có lỗi khi xóa audio!');
                }
            });
    };

    // Submit form thêm/sửa audio chương
    var formAudio = document.getElementById('formQuickUploadChapterAudio');
    if (formAudio) {
        formAudio.addEventListener('submit', function(e) {
            e.preventDefault();
            var storyId = document.getElementById('manageAudioStoryId').value;
            var chapterId = document.getElementById('manageAudioSelectChapter').value;
            var fileInput = document.getElementById('manageAudioFileInput');
            var urlInput = document.getElementById('manageAudioUrlInput');
            var btn = document.getElementById('btnSubmitSaveChapterAudio');

            if (!chapterId) {
                alert('Vui lòng chọn chương cần thêm/sửa audio!');
                return;
            }
            if ((!fileInput.files || !fileInput.files[0]) && (!urlInput.value || !urlInput.value.trim())) {
                alert('Vui lòng chọn file audio từ máy hoặc dán link audio!');
                return;
            }

            var origHtml = btn.innerHTML;
            var rawFile = fileInput.files && fileInput.files[0] ? fileInput.files[0] : null;
            var autoCompress = document.getElementById('manageAutoCompressBeforeUpload');
            var shouldCompress = autoCompress && autoCompress.checked && rawFile && (typeof window.muopCompressAudioInBrowser === 'function');

            var executeUpload = function(fileToSend) {
                btn.disabled = true;
                btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Đang tải lên máy chủ...';

                var fd = new FormData();
                fd.append('action', 'muop_save_chapter_audio');
                fd.append('story_id', storyId);
                fd.append('chapter_id', chapterId);
                fd.append('nonce', nonceVal);
                if (fileToSend) {
                    fd.append('audio_file', fileToSend, rawFile ? rawFile.name : 'audio.mp3');
                }
                if (urlInput.value) {
                    fd.append('audio_url', urlInput.value.trim());
                }

                fetch(ajaxUrl, { method: 'POST', body: fd })
                    .then(function(r) { return r.json(); })
                    .then(function(res) {
                        btn.disabled = false;
                        btn.innerHTML = origHtml;
                        if (res.success) {
                            fileInput.value = '';
                            urlInput.value = '';
                            loadManageAudioChapters(storyId);
                            var alertEl = document.getElementById('manageAudioAlert');
                            if (alertEl) {
                                alertEl.style.display = 'block';
                                alertEl.className = 'alert-box alert-success';
                                alertEl.style.background = '#f0fdf4';
                                alertEl.style.color = '#166534';
                                alertEl.style.border = '1px solid #bbf7d0';
                                alertEl.style.padding = '10px 14px';
                                alertEl.style.borderRadius = '6px';
                                alertEl.innerHTML = '<i class="fa-solid fa-circle-check"></i> ' + (res.data && res.data.message ? res.data.message : 'Đã cập nhật audio thành công!');
                            }
                        } else {
                            if (typeof muopAlert === 'function') {
                                muopAlert(res.data && res.data.message ? res.data.message : 'Có lỗi khi lưu audio!', 'error');
                            } else {
                                alert(res.data && res.data.message ? res.data.message : 'Có lỗi khi lưu audio!');
                            }
                        }
                    })
                    .catch(function(err) {
                        btn.disabled = false;
                        btn.innerHTML = origHtml;
                        var userMsg = 'Không thể tải lên file audio này! Vui lòng kiểm tra dung lượng file hoặc thử lại sau.';
                        if (typeof muopAlert === 'function') {
                            muopAlert(userMsg, 'error');
                        } else {
                            alert(userMsg);
                        }
                    });
            };

            if (shouldCompress && rawFile.size > 200000) {
                btn.disabled = true;
                btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Đang nén âm thanh (0%)...';
                window.muopCompressAudioInBrowser(rawFile, function(p) {
                    btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> ' + p.text;
                }).then(function(compResult) {
                    if (compResult && compResult.blob && compResult.savedBytes > 0) {
                        executeUpload(compResult.blob);
                    } else {
                        executeUpload(rawFile);
                    }
                }).catch(function(err) {
                    console.warn('Lỗi nén audio trên trình duyệt, tải file gốc:', err);
                    executeUpload(rawFile);
                });
            } else {
                executeUpload(rawFile);
            }
        });
    }

    // Backdrop click đóng modal
    [playerModal, manageModal].forEach(function(m) {
        if (m) {
            m.addEventListener('click', function(e) {
                if (e.target === this) {
                    if (this === playerModal) window.muopCloseAudioPlayerModal();
                    if (this === manageModal) window.muopCloseManageAudioModal();
                }
            });
        }
    });

    // Delegated click listener cho các nút mở Audio
    document.addEventListener('click', function(e) {
        var btnPlay = e.target.closest ? e.target.closest('#btnListenStoryAudio, .btn-listen-story-audio') : null;
        if (btnPlay) {
            e.preventDefault();
            var sid = btnPlay.getAttribute('data-story-id') || currentStoryId;
            var stitle = btnPlay.getAttribute('data-story-title') || document.title;
            window.muopOpenStoryAudioPlayer(sid, stitle);
            return;
        }

        var btnManage = e.target.closest ? e.target.closest('#btnManageStoryAudio, .btn-manage-story-audio') : null;
        if (btnManage) {
            e.preventDefault();
            var msid = btnManage.getAttribute('data-story-id') || currentStoryId;
            var mstitle = btnManage.getAttribute('data-story-title') || document.title;
            window.muopOpenManageAudioModal(msid, mstitle);
            return;
        }
    });
})();
</script>
