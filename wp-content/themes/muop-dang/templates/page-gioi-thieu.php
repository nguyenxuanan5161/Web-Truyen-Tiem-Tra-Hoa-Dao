<?php
/**
 * Template Name: Trang Giới Thiệu
 */
if (!defined('ABSPATH')) exit;

get_header();
?>

<div class="container">
    <div class="story-detail-wrapper" style="max-width: 900px; margin: 0 auto;">
        <nav class="breadcrumbs">
            <a href="<?php echo esc_url(home_url('/')); ?>"><i class="fa-solid fa-house"></i> Trang chủ</a>
            <i class="fa-solid fa-angle-right" style="font-size: 11px;"></i>
            <span style="color: var(--primary-green); font-weight: 600;">Giới Thiệu</span>
        </nav>

        <div style="text-align: center; margin-bottom: 32px;">
            <div class="about-hero-logo">
                <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/logo-icon.png?v=' . (defined('MUOP_THEME_VERSION') ? MUOP_THEME_VERSION : '2.7.0')); ?>" 
                     alt="Logo Tiệm Trà Hoa Đào" 
                     class="about-logo-icon" />
            </div>
            <div class="about-hero-title">
                <h1 style="margin: 0; line-height: 1;">
                    <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/logo-text.png?v=' . (defined('MUOP_THEME_VERSION') ? MUOP_THEME_VERSION : '2.7.0')); ?>" 
                         alt="Tiệm Trà Hoa Đào" 
                         class="about-logo-text" />
                    <span class="sr-only">Tiệm Trà Hoa Đào</span>
                </h1>
            </div>
            <?php 
            $about_slogan = get_option('muop_page_about_slogan', 'Đọc truyện là yêu thương — nơi những câu chuyện ngọt ngào được cất giữ bên tách trà hoa đào ấm áp.');
            $custom_about = get_option('muop_page_about', '');
            ?>
            <p style="font-size: 16px; color: var(--text-muted); font-style: italic;">
                "<?php echo esc_html($about_slogan); ?>"
            </p>
        </div>

        <div class="story-summary-box" style="font-size: 15px; line-height: 1.8;">
            <?php if (!empty(trim($custom_about))) : ?>
                <?php echo wp_kses_post(wpautop($custom_about)); ?>
            <?php else : ?>
                <p style="margin-bottom: 16px; font-size: 15.5px;">
                    Xin chào mọi người, chào mừng mọi người đã ghé thăm <strong>Tiệm Trà Hoa Đào</strong> — ngôi nhà nhỏ dịu dàng dành cho những tâm hồn yêu truyện! ♡
                </p>

                <p style="margin-bottom: 16px;">
                    Tiệm là nơi tập hợp những người cực kỳ mê đọc truyện, đặc biệt là những câu chuyện Zhihu, tổng tài, tình yêu, ngược tâm, ngược thân, rồi cả những bộ truyện ngọt ngào khiến người ta phải đỏ mặt, ôm gối cười một mình nữa. Đôi khi là một câu chuyện dịu êm khiến lòng vui vẻ cả ngày, đôi khi lại là một bộ truyện ngược đến đau lòng, đọc xong chỉ biết thở dài và tự nhủ: “Thôi, đọc thêm một chương nữa rồi ngủ…” Nhưng rồi chẳng biết bằng cách nào, một chương lại thành mười chương. 🥹💗
                </p>

                <p style="margin-bottom: 24px;">
                    Vì yêu thích những câu chuyện ấy, chúng mình luôn mong muốn có một góc nhỏ ấm áp, nơi có thể thưởng trà và lưu giữ những bộ truyện yêu thích, những câu chuyện đã từng khiến chúng mình rung động, bật cười, tức giận hay rơi nước mắt. Và thế là <strong>Tiệm Trà Hoa Đào</strong> ra đời!
                </p>

                <h3 style="color: var(--primary-green); font-size: 18px; margin: 24px 0 12px; display: flex; align-items: center; gap: 8px;">
                    🌸 Một chút về ngôi nhà nhỏ này
                </h3>

                <p style="margin-bottom: 16px;">
                    Trang web được đội ngũ Tiệm Trà Hoa Đào chăm chút từng chi tiết nhỏ nhất để mang đến không gian đọc truyện dịu mắt, nhẹ nhàng và thoải mái nhất. Chúng mình không tạo ra nơi này để làm điều gì quá lớn lao, chỉ đơn giản là muốn có một góc bình yên để đọc truyện, lưu giữ những câu chuyện yêu thích và chia sẻ những bản dịch tâm huyết với mọi người.
                </p>

                <p style="margin-bottom: 16px;">
                    Những bộ truyện được dịch và đăng tải tại đây đều xuất phát từ niềm yêu thích chân thành. Tiệm hy vọng rằng khi ghé thăm nơi này, mọi người sẽ tìm được một câu chuyện hợp gu, gặp được một nhân vật khiến mình rung động, hoặc đơn giản là có thêm một chút niềm vui sau những giờ học tập và làm việc mệt mỏi.
                </p>

                <p style="margin-bottom: 24px;">
                    Như một tách trà hoa đào thơm dịu, Tiệm tin rằng trong mỗi câu chuyện đều có một dư vị ngọt ngào riêng. Có thể là sự dịu dàng của những lần gặp gỡ, niềm hạnh phúc sau bao sóng gió, hoặc đôi khi là cảm giác thỏa mãn khi nhân vật phản diện cuối cùng cũng phải trả giá. Hihi! 🍵🌸
                </p>

                <h3 style="color: var(--primary-green); font-size: 18px; margin: 24px 0 12px; display: flex; align-items: center; gap: 8px;">
                    💌 Một vài lời nhắn gửi đến các bạn độc giả
                </h3>

                <p style="margin-bottom: 14px;">
                    Tiệm rất vui khi mọi người cùng đọc truyện, chia sẻ cảm nhận và trò chuyện với nhau. Tuy nhiên, để ngôi nhà nhỏ này luôn là một nơi dễ chịu, Tiệm mong mọi người hãy cùng nhau giữ gìn một chút văn minh và sự tử tế nhé!
                </p>

                <div style="background: var(--pastel-green, #FFF6F8); border: 1px solid var(--border-color, #F0D6DF); border-radius: var(--radius-md, 8px); padding: 16px 20px; margin-bottom: 20px;">
                    <ul style="list-style: none; padding-left: 0; margin: 0; display: flex; flex-direction: column; gap: 10px;">
                        <li style="display: flex; align-items: flex-start; gap: 8px;">
                            <span style="font-size: 16px; flex-shrink: 0;">🌸</span>
                            <div><strong>Bình luận văn minh:</strong> Hãy sử dụng ngôn từ lịch sự, tránh những lời lẽ khiếm nhã, xúc phạm hoặc công kích người khác.</div>
                        </li>
                        <li style="display: flex; align-items: flex-start; gap: 8px;">
                            <span style="font-size: 16px; flex-shrink: 0;">🌸</span>
                            <div><strong>Tôn trọng sự khác biệt:</strong> Mỗi người có một gu đọc truyện và cách cảm nhận riêng. Nếu không đồng tình, chúng mình có thể trao đổi nhẹ nhàng thay vì tranh cãi gay gắt.</div>
                        </li>
                        <li style="display: flex; align-items: flex-start; gap: 8px;">
                            <span style="font-size: 16px; flex-shrink: 0;">🌸</span>
                            <div><strong>Không gây tranh cãi không phù hợp:</strong> Hãy để phần bình luận là nơi chia sẻ niềm vui đọc truyện, không phải nơi để công kích, gây hấn hay tạo ra những cuộc tranh cãi không đáng có.</div>
                        </li>
                        <li style="display: flex; align-items: flex-start; gap: 8px;">
                            <span style="font-size: 16px; flex-shrink: 0;">🌸</span>
                            <div><strong>Cùng nhau giữ gìn góc nhỏ:</strong> Một lời khen, một chiếc bình luận dễ thương hay một chút cảm nhận chân thành cũng đủ khiến dịch giả và những độc giả khác vui vẻ hơn rất nhiều rồi đó!</div>
                        </li>
                    </ul>
                </div>

                <p style="margin-bottom: 24px;">
                    Tiệm hy vọng mọi người sẽ cùng nhau tạo nên một cộng đồng đọc truyện thân thiện, thoải mái và đáng yêu. Chúng mình có thể cùng khóc vì một nam chính tồi tệ, cùng tức giận vì một nữ phụ đáng ghét, cùng hú hét vì một màn phát đường ngọt lịm, nhưng đừng vì thế mà làm tổn thương nhau nhé! 🫶🏻
                </p>

                <h3 style="color: var(--primary-green); font-size: 18px; margin: 24px 0 12px; display: flex; align-items: center; gap: 8px;">
                    📮 Liên hệ với Tiệm Trà Hoa Đào
                </h3>

                <p style="margin-bottom: 12px;">
                    Nếu mọi người có thắc mắc về trang web, muốn góp ý, báo lỗi hoặc đơn giản là muốn trò chuyện cùng Tiệm, mọi người có thể ghé thăm trang Liên hệ hoặc kết nối qua Facebook:
                </p>

                <div style="margin-bottom: 20px;">
                    <p style="margin-bottom: 0;">
                        <strong>Facebook:</strong> 
                        <a href="<?php echo esc_url(get_option('muop_contact_facebook', 'https://tiemtrahoadao.io.vn/lien-he/')); ?>" target="_blank" rel="noopener noreferrer" style="color: var(--primary-green); font-weight: 600; text-decoration: underline; margin-left: 4px;">
                            <i class="fa-brands fa-facebook"></i> Tiệm Trà Hoa Đào
                        </a>
                    </p>
                </div>

                <p style="margin-bottom: 16px;">
                    Tiệm luôn trân trọng những góp ý chân thành và sự ủng hộ của mọi người. Mỗi sự động viên của các bạn đều là nguồn động lực rất lớn để Tiệm tiếp tục hoàn thiện ngôi nhà nhỏ này.
                </p>

                <p style="margin-bottom: 16px;">
                    Cuối cùng, cảm ơn mọi người đã ghé thăm <strong>Tiệm Trà Hoa Đào</strong>. Cảm ơn vì đã dành một chút thời gian cho những câu chuyện mà Tiệm yêu thích, và hy vọng rằng từ đây, chúng ta sẽ có thêm thật nhiều kỷ niệm đẹp cùng những trang truyện.
                </p>

                <p style="margin-bottom: 24px;">
                    Chúc mọi người đọc truyện thật vui, gặp được thật nhiều bộ truyện hợp gu và luôn tìm thấy một chút ngọt ngào giữa những ngày bình thường. ♡
                </p>

                <div style="margin: 24px 0 20px; font-style: italic;">
                    <p style="margin-bottom: 4px;">Thân thương,</p>
                    <p style="font-weight: 700; color: var(--primary-green); font-size: 16px; margin: 0;">— Tiệm Trà Hoa Đào 🌸🍵</p>
                </div>

                <div style="background: rgba(200, 90, 124, 0.08); border-left: 4px solid var(--primary-green); padding: 14px 18px; border-radius: 0 var(--radius-md, 8px) var(--radius-md, 8px) 0; font-style: italic; color: var(--text-main); margin-top: 24px; font-size: 15px;">
                    “Mỗi câu chuyện là một thế giới nhỏ, còn Tiệm Trà Hoa Đào chỉ muốn gom góp những thế giới yêu thương ấy vào một góc bình yên.”
                </div>
            <?php endif; ?>
        </div>

        <div style="text-align: center; margin-top: 24px;">
            <a href="<?php echo esc_url(home_url('/')); ?>" class="btn btn-primary" style="padding: 10px 24px;">
                <i class="fa-solid fa-book-open"></i> Bắt Đầu Đọc Truyện Ngay
            </a>
        </div>
    </div>
</div>

<?php
get_footer();
