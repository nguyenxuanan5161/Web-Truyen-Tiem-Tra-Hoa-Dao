<?php
/**
 * Template: Modal Cảnh Báo Mở Bằng Trình Duyệt Ngoài (In-App Browser Blocker)
 * Áp dụng khi người dùng truy cập từ Facebook, Messenger, TikTok, Instagram, Zalo...
 * Tông màu xanh lá theo thương hiệu Mướp Đắng.
 */
if (!defined('ABSPATH')) exit;

$logo_url = get_template_directory_uri() . '/assets/images/logo-icon.png';
$site_name = get_bloginfo('name');
?>

<!-- ========================================================================= -->
<!-- MODAL CẢNH BÁO MỞ BẰNG TRÌNH DUYỆT NGOÀI (IN-APP BROWSER PROMPT) -->
<!-- ========================================================================= -->
<div id="muopInAppBrowserModal" class="muop-inapp-overlay" style="display: none;" aria-hidden="true" role="dialog" aria-modal="true">
    <div class="muop-inapp-card">
        
        <!-- Header với Gradient Xanh Lá & Logo Thay Cho Icon Người Tuyết -->
        <div class="muop-inapp-header">
            <div class="muop-inapp-logo-wrap">
                <img src="<?php echo esc_url($logo_url); ?>" alt="<?php echo esc_attr($site_name); ?>" class="muop-inapp-logo-img" />
                <div class="muop-inapp-logo-pulse"></div>
            </div>
            <h2 class="muop-inapp-site-name"><?php echo esc_html($site_name); ?></h2>
        </div>

        <!-- Thân Modal -->
        <div class="muop-inapp-body">
            <p class="muop-inapp-desc" style="margin-top: 4px;">
                Trải nghiệm trên ứng dụng này bị hạn chế và không thể đọc truyện được. Vui lòng chuyển sang trình duyệt web (<strong>Chrome</strong>, <strong>Safari</strong>...) để tiếp tục đọc truyện nhé!
            </p>

            <!-- Hướng Dẫn Thao Tác Nhanh Theo Thiết Bị -->
            <div class="muop-inapp-guide-box" id="inAppGuideBox">
                <div class="muop-inapp-guide-icon">
                    <i class="fa-solid fa-circle-info"></i>
                </div>
                <div class="muop-inapp-guide-text" id="inAppGuideText">
                    Nhấn vào biểu tượng <strong>3 chấm (⋮ hoặc •••)</strong> ở góc màn hình và chọn <strong>“Mở bằng trình duyệt”</strong>, hoặc sao chép liên kết bên dưới nhé!
                </div>
            </div>

            <!-- Ô Hiển Thị Liên Kết Trang Hiện Tại -->
            <div class="muop-inapp-url-box">
                <i class="fa-solid fa-link muop-inapp-url-icon"></i>
                <input type="text" id="inAppCurrentUrlInput" class="muop-inapp-url-input" readonly spellcheck="false" value="" placeholder="Đang lấy liên kết..." />
                <button type="button" id="btnInAppQuickCopy" class="muop-inapp-url-copy-btn" title="Sao chép nhanh">
                    <i class="fa-regular fa-copy"></i>
                </button>
            </div>

            <!-- Nút Hành Động Xanh Lá -->
            <div class="muop-inapp-actions">
                <!-- Nút Mở Trình Duyệt Trực Tiếp (Android Chrome Intent hoặc Mở Ngoài) -->
                <button type="button" id="btnInAppOpenExternal" class="muop-inapp-btn muop-inapp-btn-open">
                    <i class="fa-solid fa-arrow-up-right-from-square"></i>
                    <span id="txtInAppOpenBtn">Mở Bằng Trình Duyệt</span>
                </button>

                <!-- Nút Sao Chép Liên Kết -->
                <button type="button" id="btnInAppCopyUrl" class="muop-inapp-btn muop-inapp-btn-copy">
                    <i class="fa-regular fa-copy"></i>
                    <span id="txtInAppCopyBtn">Sao chép liên kết</span>
                </button>
            </div>

            <!-- Thông Báo Nhỏ Toast Khi Đã Copy -->
            <div id="inAppCopyNotice" class="muop-inapp-notice" style="display: none;">
                <i class="fa-solid fa-circle-check"></i> Đã sao chép! Dán vào Chrome hoặc Safari để đọc tiếp nhé!
            </div>
        </div>

        <div class="muop-inapp-footer">
            <span><i class="fa-solid fa-shield-halved"></i> Môi trường duyệt web an toàn & tối ưu</span>
        </div>
    </div>
</div>

<style>
/* CSS CHO IN-APP BROWSER BLOCKER - TÔNG MÀU XANH LÁ MƯỚP ĐẮNG */
.muop-inapp-overlay {
    position: fixed !important;
    top: 0 !important;
    left: 0 !important;
    right: 0 !important;
    bottom: 0 !important;
    width: 100vw !important;
    height: 100vh !important;
    height: 100dvh !important;
    z-index: 2147483647 !important; /* Đè lên toàn bộ website */
    background: rgba(15, 23, 42, 0.88) !important;
    backdrop-filter: blur(8px) !important;
    -webkit-backdrop-filter: blur(8px) !important;
    display: none;
    align-items: center !important;
    justify-content: center !important;
    padding: 16px !important;
    box-sizing: border-box !important;
    overflow-y: auto !important;
    -webkit-overflow-scrolling: touch !important;
    overscroll-behavior: contain !important;
}

.muop-inapp-overlay.is-active {
    display: flex !important;
}

.muop-inapp-card {
    background: #ffffff;
    width: 100%;
    max-width: 410px;
    border-radius: 24px;
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.35), 0 0 0 1px rgba(22, 163, 74, 0.15);
    overflow: hidden;
    position: relative;
    text-align: center;
    animation: muopInAppZoomIn 0.28s cubic-bezier(0.16, 1, 0.3, 1);
}

@keyframes muopInAppZoomIn {
    from {
        opacity: 0;
        transform: scale(0.92) translateY(12px);
    }
    to {
        opacity: 1;
        transform: scale(1) translateY(0);
    }
}

.muop-inapp-header {
    background: linear-gradient(180deg, #ecfdf5 0%, #f0fdf4 60%, #ffffff 100%);
    padding: 26px 20px 14px;
    display: flex;
    flex-direction: column;
    align-items: center;
    border-bottom: 1px solid rgba(22, 163, 74, 0.1);
}

.muop-inapp-logo-wrap {
    position: relative;
    width: 74px;
    height: 74px;
    margin-bottom: 12px;
}

.muop-inapp-logo-img {
    width: 100%;
    height: 100%;
    border-radius: 50%;
    object-fit: cover;
    border: 3.5px solid #ffffff;
    box-shadow: 0 8px 20px rgba(22, 163, 74, 0.28);
    position: relative;
    z-index: 2;
    background: #ffffff;
}

.muop-inapp-logo-pulse {
    position: absolute;
    top: -4px;
    left: -4px;
    right: -4px;
    bottom: -4px;
    border-radius: 50%;
    background: rgba(34, 197, 94, 0.25);
    animation: muopLogoPulse 2s infinite ease-out;
    z-index: 1;
}

@keyframes muopLogoPulse {
    0% { transform: scale(0.95); opacity: 0.8; }
    50% { transform: scale(1.15); opacity: 0.3; }
    100% { transform: scale(0.95); opacity: 0.8; }
}

.muop-inapp-site-name {
    font-size: 18px;
    font-weight: 800;
    color: #15803d; /* Xanh lá đậm */
    margin: 0 0 5px;
    line-height: 1.3;
}

.muop-inapp-site-tag {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: #dcfce7;
    color: #15803d;
    font-size: 11.5px;
    font-weight: 700;
    padding: 3px 10px;
    border-radius: 20px;
}

.muop-inapp-body {
    padding: 18px 22px 20px;
}

.muop-inapp-title {
    font-size: 20px;
    font-weight: 800;
    color: #0f172a;
    margin: 0 0 10px;
    letter-spacing: -0.2px;
}

.muop-inapp-desc {
    font-size: 13.5px;
    color: #475569;
    line-height: 1.55;
    margin: 0 0 16px;
}

.muop-inapp-guide-box {
    background: #f0fdf4;
    border: 1.5px dashed #86efac;
    border-radius: 12px;
    padding: 12px 14px;
    margin-bottom: 16px;
    display: flex;
    align-items: flex-start;
    gap: 10px;
    text-align: left;
}

.muop-inapp-guide-icon {
    color: #16a34a;
    font-size: 16px;
    margin-top: 2px;
    flex-shrink: 0;
}

.muop-inapp-guide-text {
    font-size: 12.5px;
    color: #166534;
    line-height: 1.5;
}

.muop-inapp-url-box {
    display: flex;
    align-items: center;
    background: #f8fafc;
    border: 1.5px solid #e2e8f0;
    border-radius: 12px;
    padding: 6px 10px;
    margin-bottom: 16px;
    transition: all 0.2s;
}

.muop-inapp-url-box:focus-within {
    border-color: #16a34a;
    background: #ffffff;
    box-shadow: 0 0 0 3px rgba(22, 163, 74, 0.15);
}

.muop-inapp-url-icon {
    color: #94a3b8;
    font-size: 13px;
    margin-right: 8px;
    flex-shrink: 0;
}

.muop-inapp-url-input {
    flex: 1;
    border: none;
    background: transparent;
    font-size: 12.5px;
    color: #334155;
    outline: none;
    padding: 4px 0;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    font-family: inherit;
}

.muop-inapp-url-copy-btn {
    border: none;
    background: transparent;
    color: #16a34a;
    font-size: 14px;
    padding: 4px 6px;
    cursor: pointer;
    border-radius: 6px;
    transition: background 0.15s;
    flex-shrink: 0;
}

.muop-inapp-url-copy-btn:hover {
    background: #dcfce7;
}

.muop-inapp-actions {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.muop-inapp-btn {
    width: 100%;
    padding: 13px 18px;
    border-radius: 14px;
    font-size: 14.5px;
    font-weight: 700;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    cursor: pointer;
    border: none;
    text-decoration: none;
    transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
    font-family: inherit;
    box-sizing: border-box;
}

/* Nút Mở Trình Duyệt: Màu Xanh Lá Đậm Gradient */
.muop-inapp-btn-open {
    background: linear-gradient(135deg, #16a34a 0%, #15803d 100%);
    color: #ffffff !important;
    box-shadow: 0 4px 14px rgba(22, 163, 74, 0.35);
}

.muop-inapp-btn-open:hover,
.muop-inapp-btn-open:active {
    background: linear-gradient(135deg, #15803d 0%, #166534 100%);
    transform: translateY(-1px);
    box-shadow: 0 6px 18px rgba(22, 163, 74, 0.45);
}

/* Nút Sao Chép: Màu Xanh Lá Nhạt Sang Trọng */
.muop-inapp-btn-copy {
    background: #f0fdf4;
    color: #15803d !important;
    border: 1.5px solid #86efac;
}

.muop-inapp-btn-copy:hover,
.muop-inapp-btn-copy:active {
    background: #dcfce7;
    border-color: #4ade80;
}

.muop-inapp-notice {
    margin-top: 12px;
    padding: 9px 12px;
    background: #dcfce7;
    color: #15803d;
    font-size: 12.5px;
    font-weight: 700;
    border-radius: 10px;
    border: 1px solid #86efac;
    animation: muopFadeIn 0.2s ease-out;
}

@keyframes muopFadeIn {
    from { opacity: 0; transform: translateY(-4px); }
    to { opacity: 1; transform: translateY(0); }
}

.muop-inapp-footer {
    padding: 10px 20px 14px;
    background: #fafaf9;
    border-top: 1px solid #f1f5f9;
    font-size: 11.5px;
    color: #94a3b8;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
}
</style>

<script>
(function() {
    // 1. Kiểm tra môi trường Trình duyệt nhúng (In-App Browser / WebView)
    function detectInAppBrowser() {
        const ua = navigator.userAgent || navigator.vendor || window.opera || '';
        const search = window.location.search || '';
        const hash = window.location.hash || '';

        // Hỗ trợ kiểm tra/thử nghiệm bằng tham số url ?inapp=1 hoặc #test_inapp
        if (search.indexOf('inapp=1') !== -1 || search.indexOf('test_inapp=1') !== -1 || hash.indexOf('test_inapp') !== -1) {
            return true;
        }

        // Danh sách định danh In-App Browser phổ biến:
        // - Facebook / Messenger (FBAN, FBAV, FB_IAB, FB4A, FBIOS, FBSS, Facebook)
        // - Instagram
        // - TikTok / ByteDance (musical_ly, ByteLocale, TikTok, ByteDance)
        // - Zalo / ZaloTheme
        // - Line
        // - WeChat (MicroMessenger)
        // - Twitter / Threads / Snapchat / Viber / KakaoTalk
        // - Android WebView (wv, Version/... Chrome/)
        const inAppPatterns = [
            /FBAN/i,
            /FBAV/i,
            /FB_IAB/i,
            /FB4A/i,
            /FBIOS/i,
            /FBSS/i,
            /Facebook/i,
            /Instagram/i,
            /musical_ly/i,
            /ByteLocale/i,
            /TikTok/i,
            /ByteDance/i,
            /Zalo/i,
            /ZaloTheme/i,
            /Line\//i,
            /MicroMessenger/i,
            /Twitter/i,
            /Threads/i,
            /Snapchat/i,
            /KAKAOTALK/i,
            /Viber/i,
            /; wv\)/i,
            / Android.*Version\/[0-9.]+/i
        ];

        for (let i = 0; i < inAppPatterns.length; i++) {
            if (inAppPatterns[i].test(ua)) {
                return true;
            }
        }

        return false;
    }

    function isAndroidDevice() {
        return /Android/i.test(navigator.userAgent || '');
    }

    function isIOSDevice() {
        return /iPhone|iPad|iPod/i.test(navigator.userAgent || '');
    }

    // 2. Kích hoạt Modal và Khóa màn hình đọc truyện
    function initInAppPrompt() {
        if (!detectInAppBrowser()) {
            return; // Trình duyệt chuẩn (Chrome, Safari, Edge...), không chặn
        }

        const modal = document.getElementById('muopInAppBrowserModal');
        if (!modal) return;

        // Đảm bảo modal luôn nằm trực tiếp ở thẻ body, không bị nuốt bởi bất kỳ thẻ cha nào
        if (modal.parentElement !== document.body) {
            document.body.appendChild(modal);
        }

        // Khóa cuộn trang web để không cho đọc nếu chưa chuyển sang trình duyệt ngoài
        document.documentElement.style.overflow = 'hidden';
        document.body.style.overflow = 'hidden';
        document.body.style.height = '100vh';
        modal.classList.add('is-active');
        modal.style.setProperty('display', 'flex', 'important');
        modal.setAttribute('aria-hidden', 'false');

        const currentUrl = window.location.href;
        const cleanUrl = currentUrl.replace(/([?&])fbclid=[^&#]*/gi, '').replace(/[?&]$/, '');
        const urlInput = document.getElementById('inAppCurrentUrlInput');
        if (urlInput) {
            urlInput.value = cleanUrl;
            urlInput.addEventListener('click', function() {
                this.select();
            });
        }

        // Tùy biến hướng dẫn theo Android hoặc iOS
        const guideText = document.getElementById('inAppGuideText');
        const openBtnTxt = document.getElementById('txtInAppOpenBtn');
        const openBtn = document.getElementById('btnInAppOpenExternal');

        if (isAndroidDevice()) {
            if (guideText) {
                guideText.innerHTML = '👉 Nhấn vào biểu tượng <strong>3 chấm (⋮)</strong> ở góc trên bên phải màn hình ➔ Chọn <strong>“Mở bằng trình duyệt”</strong>.';
            }
            if (openBtnTxt) {
                openBtnTxt.textContent = 'Mở Bằng Trình Duyệt';
            }
        } else if (isIOSDevice()) {
            if (guideText) {
                guideText.innerHTML = '👉 Nhấn vào biểu tượng <strong>3 chấm (•••)</strong> hoặc nút <strong>Chia sẻ</strong> ở góc màn hình ➔ Chọn <strong>“Mở bằng trình duyệt”</strong>.';
            }
            if (openBtnTxt) {
                openBtnTxt.textContent = 'Mở Bằng Trình Duyệt';
            }
        }

        // Xử lý nút Mở Trình Duyệt Ngoài
        if (openBtn) {
            openBtn.addEventListener('click', function(e) {
                e.preventDefault();
                if (isAndroidDevice()) {
                    // Trên Android: Intent mở trực tiếp Google Chrome / trình duyệt ngoài
                    const urlNoProto = cleanUrl.replace(/^https?:\/\//i, '');
                    const intentUrl = 'intent://' + urlNoProto + '#Intent;scheme=https;package=com.android.chrome;end';
                    window.location.href = intentUrl;
                    setTimeout(function() {
                        window.location.href = cleanUrl;
                    }, 1200);
                } else if (isIOSDevice()) {
                    // Trên iOS: Tự động copy link và nhắc mở Safari
                    doCopyUrl(function() {
                        showCopyNotice('Đã sao chép liên kết! Bạn hãy mở Safari hoặc Chrome rồi dán vào để đọc nhé!');
                    });
                } else {
                    doCopyUrl();
                }
            });
        }

        // Xử lý Sao Chép Liên Kết
        const copyBtn = document.getElementById('btnInAppCopyUrl');
        const quickCopyBtn = document.getElementById('btnInAppQuickCopy');

        function doCopyUrl(callback) {
            const textToCopy = cleanUrl;
            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(textToCopy).then(function() {
                    handleCopySuccess(callback);
                }).catch(function() {
                    fallbackCopy(textToCopy, callback);
                });
            } else {
                fallbackCopy(textToCopy, callback);
            }
        }

        function fallbackCopy(text, callback) {
            try {
                if (urlInput) {
                    urlInput.focus();
                    urlInput.select();
                    urlInput.setSelectionRange(0, 99999); // Mobile
                    const successful = document.execCommand('copy');
                    if (successful) {
                        handleCopySuccess(callback);
                        return;
                    }
                }
            } catch (err) {}
            // Fallback qua prompt
            prompt('Sao chép liên kết dưới đây để dán vào trình duyệt:', text);
            if (typeof callback === 'function') callback();
        }

        function handleCopySuccess(callback) {
            showCopyNotice();
            const copyBtnSpan = document.getElementById('txtInAppCopyBtn');
            if (copyBtnSpan) {
                copyBtnSpan.textContent = 'Đã sao chép liên kết!';
                setTimeout(function() {
                    copyBtnSpan.textContent = 'Sao chép liên kết';
                }, 3000);
            }
            if (typeof callback === 'function') {
                callback();
            }
        }

        function showCopyNotice(customMsg) {
            const notice = document.getElementById('inAppCopyNotice');
            if (notice) {
                if (customMsg) {
                    notice.innerHTML = '<i class="fa-solid fa-circle-check"></i> ' + customMsg;
                }
                notice.style.display = 'block';
                setTimeout(function() {
                    notice.style.display = 'none';
                }, 4000);
            }
        }

        if (copyBtn) {
            copyBtn.addEventListener('click', function(e) {
                e.preventDefault();
                doCopyUrl();
            });
        }
        if (quickCopyBtn) {
            quickCopyBtn.addEventListener('click', function(e) {
                e.preventDefault();
                doCopyUrl();
            });
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initInAppPrompt);
    } else {
        initInAppPrompt();
    }
})();
</script>
