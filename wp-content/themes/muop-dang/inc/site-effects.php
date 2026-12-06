<?php
/**
 * Cài đặt trang web — Quản lý hiệu ứng mùa lễ (bật/tắt, hẹn giờ, lặp lại hàng năm, nhiều chủ đề lễ hội).
 */
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Danh sách các chủ đề hiệu ứng mùa lễ được hỗ trợ.
 */
function muop_get_site_effect_themes() {
    return array(
        'christmas' => array(
            'label'       => 'Giáng Sinh & Mùa Đông (Tuyết rơi)',
            'short_label' => 'Giáng Sinh',
            'emoji'       => '❄️',
            'desc'        => 'Tuyết rơi mềm mại kết hợp bông tuyết tinh thể lung linh.',
            'color'       => '#0284c7',
            'bg'          => '#e0f2fe',
        ),
        'tet' => array(
            'label'       => 'Tết Nguyên Đán (Hoa mai, hoa đào & lì xì)',
            'short_label' => 'Tết Nguyên Đán',
            'emoji'       => '🧧',
            'desc'        => 'Cánh hoa mai vàng, hoa đào hồng và bao lì xì đỏ rơi rộn ràng.',
            'color'       => '#dc2626',
            'bg'          => '#fee2e2',
        ),
        'valentine' => array(
            'label'       => 'Lễ Tình Nhân 14/2 (Trái tim ngọt ngào)',
            'short_label' => 'Valentine',
            'emoji'       => '💖',
            'desc'        => 'Những trái tim hồng đỏ nhẹ nhàng lãng mạn khắp trang.',
            'color'       => '#db2777',
            'bg'          => '#fce7f3',
        ),
        'vn_holiday' => array(
            'label'       => 'Lễ Việt Nam — 30/4, 1/5, Quốc Khánh 2/9 (Sao vàng & pháo giấy)',
            'short_label' => 'Lễ Việt Nam',
            'emoji'       => '⭐',
            'desc'        => 'Ngôi sao vàng năm cánh và ruy-băng đỏ rực rỡ mừng đại lễ.',
            'color'       => '#b91c1c',
            'bg'          => '#fef2f2',
        ),
        'mid_autumn' => array(
            'label'       => 'Tết Trung Thu (Đèn lồng & sao vàng)',
            'short_label' => 'Trung Thu',
            'emoji'       => '🏮',
            'desc'        => 'Đèn lồng đỏ nhỏ và ánh sao vàng lung linh đêm rằm.',
            'color'       => '#d97706',
            'bg'          => '#fef3c7',
        ),
        'peach_blossom' => array(
            'label'       => 'Mùa Hoa Đào (Đặc trưng Tiệm Trà Hoa Đào)',
            'short_label' => 'Hoa Đào',
            'emoji'       => '🌸',
            'desc'        => 'Cánh hoa đào hồng phấn bay dịu nhẹ mang nét riêng của Tiệm.',
            'color'       => '#c85a7c',
            'bg'          => '#fdf0f4',
        ),
    );
}

/**
 * Danh sách lịch hẹn giờ mặc định theo các mùa lễ trong năm.
 */
function muop_get_default_site_effect_schedules() {
    $year = (int) current_time('Y');
    return array(
        array(
            'id'            => 'sch_christmas',
            'name'          => 'Giáng Sinh & Mùa Đông',
            'theme'         => 'christmas',
            'enabled'       => true,
            'start_date'    => $year . '-12-01',
            'end_date'      => $year . '-12-31',
            'repeat_yearly' => true,
        ),
        array(
            'id'            => 'sch_tet',
            'name'          => 'Tết Nguyên Đán',
            'theme'         => 'tet',
            'enabled'       => false,
            'start_date'    => $year . '-01-20',
            'end_date'      => $year . '-02-15',
            'repeat_yearly' => true,
        ),
        array(
            'id'            => 'sch_valentine',
            'name'          => 'Lễ Tình Nhân (Valentine 14/2)',
            'theme'         => 'valentine',
            'enabled'       => false,
            'start_date'    => $year . '-02-12',
            'end_date'      => $year . '-02-15',
            'repeat_yearly' => true,
        ),
        array(
            'id'            => 'sch_vn_30_4',
            'name'          => 'Lễ 30/4 - 1/5',
            'theme'         => 'vn_holiday',
            'enabled'       => false,
            'start_date'    => $year . '-04-28',
            'end_date'      => $year . '-05-02',
            'repeat_yearly' => true,
        ),
        array(
            'id'            => 'sch_vn_2_9',
            'name'          => 'Quốc Khánh 2/9',
            'theme'         => 'vn_holiday',
            'enabled'       => false,
            'start_date'    => $year . '-08-30',
            'end_date'      => $year . '-09-03',
            'repeat_yearly' => true,
        ),
        array(
            'id'            => 'sch_mid_autumn',
            'name'          => 'Tết Trung Thu',
            'theme'         => 'mid_autumn',
            'enabled'       => false,
            'start_date'    => $year . '-09-10',
            'end_date'      => $year . '-09-25',
            'repeat_yearly' => true,
        ),
    );
}

/**
 * Lấy cấu hình hiệu ứng trang web hiện tại.
 */
function muop_get_site_effects_settings() {
    $themes = muop_get_site_effect_themes();
    $saved  = get_option('muop_site_effects_settings', null);

    $defaults = array(
        'enabled'           => true,
        'mode'              => 'manual', // manual | schedule
        'active_theme'      => 'christmas',
        'density'           => 'medium', // light | medium | heavy
        'speed'             => 'normal', // slow | normal | fast
        'show_section_icon' => true,
        'schedules'         => muop_get_default_site_effect_schedules(),
    );

    if (!is_array($saved)) {
        return $defaults;
    }

    $mode = isset($saved['mode']) && in_array($saved['mode'], array('manual', 'schedule'), true)
        ? $saved['mode'] : 'manual';
    $active_theme = isset($saved['active_theme']) && isset($themes[$saved['active_theme']])
        ? $saved['active_theme'] : 'christmas';
    $density = isset($saved['density']) && in_array($saved['density'], array('light', 'medium', 'heavy'), true)
        ? $saved['density'] : 'medium';
    $speed = isset($saved['speed']) && in_array($saved['speed'], array('slow', 'normal', 'fast'), true)
        ? $saved['speed'] : 'normal';

    $schedules = array();
    if (isset($saved['schedules']) && is_array($saved['schedules'])) {
        foreach ($saved['schedules'] as $idx => $item) {
            if (!is_array($item)) {
                continue;
            }
            $s_theme = isset($item['theme']) && isset($themes[$item['theme']]) ? $item['theme'] : 'christmas';
            $start   = isset($item['start_date']) ? preg_replace('/[^0-9\-]/', '', (string) $item['start_date']) : '';
            $end     = isset($item['end_date']) ? preg_replace('/[^0-9\-]/', '', (string) $item['end_date']) : '';
            if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $start) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $end)) {
                continue;
            }
            $schedules[] = array(
                'id'            => !empty($item['id']) ? sanitize_key($item['id']) : ('sch_' . $idx),
                'name'          => !empty($item['name']) ? sanitize_text_field($item['name']) : $themes[$s_theme]['short_label'],
                'theme'         => $s_theme,
                'enabled'       => !empty($item['enabled']),
                'start_date'    => $start,
                'end_date'      => $end,
                'repeat_yearly' => !empty($item['repeat_yearly']),
            );
        }
    } else {
        $schedules = $defaults['schedules'];
    }

    return array(
        'enabled'           => !empty($saved['enabled']),
        'mode'              => $mode,
        'active_theme'      => $active_theme,
        'density'           => $density,
        'speed'             => $speed,
        'show_section_icon' => isset($saved['show_section_icon']) ? (bool) $saved['show_section_icon'] : true,
        'schedules'         => $schedules,
    );
}

/**
 * Kiểm tra xem một lịch hẹn giờ có khớp với ngày hiện tại (theo múi giờ WordPress) hay không.
 */
function muop_is_schedule_active_today($schedule, $today_ymd = null) {
    if (empty($schedule['enabled'])) {
        return false;
    }
    $start = isset($schedule['start_date']) ? (string) $schedule['start_date'] : '';
    $end   = isset($schedule['end_date']) ? (string) $schedule['end_date'] : '';
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $start) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $end)) {
        return false;
    }

    if ($today_ymd === null) {
        $today_ymd = current_time('Y-m-d');
    }

    if (!empty($schedule['repeat_yearly'])) {
        $today_md = substr($today_ymd, 5, 5); // MM-DD
        $start_md = substr($start, 5, 5);
        $end_md   = substr($end, 5, 5);

        if ($start_md <= $end_md) {
            return ($today_md >= $start_md && $today_md <= $end_md);
        }
        // Trường hợp vắt qua năm mới (VD: 12-20 đến 01-05)
        return ($today_md >= $start_md || $today_md <= $end_md);
    }

    return ($today_ymd >= $start && $today_ymd <= $end);
}

/**
 * Trả về trạng thái hiệu ứng đang thực sự chạy ngoài frontend ở thời điểm hiện tại.
 */
function muop_get_active_site_effect() {
    static $cached = null;
    if ($cached !== null) {
        return $cached;
    }

    $settings = muop_get_site_effects_settings();
    $themes   = muop_get_site_effect_themes();

    if (empty($settings['enabled'])) {
        $cached = array(
            'active'            => false,
            'theme'             => '',
            'theme_label'       => 'Đang tắt',
            'source'            => 'disabled',
            'density'           => $settings['density'],
            'speed'             => $settings['speed'],
            'show_section_icon' => false,
        );
        return $cached;
    }

    if ($settings['mode'] === 'manual') {
        $theme_key = $settings['active_theme'];
        $cached = array(
            'active'            => true,
            'theme'             => $theme_key,
            'theme_label'       => isset($themes[$theme_key]) ? $themes[$theme_key]['label'] : $theme_key,
            'source'            => 'manual',
            'density'           => $settings['density'],
            'speed'             => $settings['speed'],
            'show_section_icon' => !empty($settings['show_section_icon']),
        );
        return $cached;
    }

    // Chế độ hẹn giờ tự động (schedule)
    $today_ymd = current_time('Y-m-d');
    foreach ($settings['schedules'] as $sch) {
        if (muop_is_schedule_active_today($sch, $today_ymd)) {
            $theme_key = $sch['theme'];
            $cached = array(
                'active'            => true,
                'theme'             => $theme_key,
                'theme_label'       => $sch['name'] . ' (' . (isset($themes[$theme_key]) ? $themes[$theme_key]['short_label'] : $theme_key) . ')',
                'source'            => 'schedule',
                'schedule_id'       => $sch['id'],
                'schedule_name'     => $sch['name'],
                'density'           => $settings['density'],
                'speed'             => $settings['speed'],
                'show_section_icon' => !empty($settings['show_section_icon']),
            );
            return $cached;
        }
    }

    $cached = array(
        'active'            => false,
        'theme'             => '',
        'theme_label'       => 'Chưa đến lịch hẹn',
        'source'            => 'schedule_idle',
        'density'           => $settings['density'],
        'speed'             => $settings['speed'],
        'show_section_icon' => false,
    );
    return $cached;
}

/**
 * Trả về icon tiêu đề các mục truyện tùy biến theo mùa lễ đang chạy.
 */
function muop_get_seasonal_section_icon() {
    $active = muop_get_active_site_effect();
    if (empty($active['active']) || empty($active['show_section_icon'])) {
        return '<i class="fa-solid fa-sparkles" style="color: var(--primary-green); font-size: 0.9em; margin-right: 4px;" aria-hidden="true"></i>';
    }

    switch ($active['theme']) {
        case 'christmas':
            return '<span class="muop-christmas-gift-icon" aria-hidden="true">'
                . '<svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">'
                . '<path d="M12 6.8C10.8 4.4 7.8 3.2 6.3 4.6C4.9 5.9 6.3 7.8 9.2 7.8H12V6.8Z" fill="#facc15" stroke="#ca8a04" stroke-width="0.9" stroke-linejoin="round"/>'
                . '<path d="M12 6.8C13.2 4.4 16.2 3.2 17.7 4.6C19.1 5.9 17.7 7.8 14.8 7.8H12V6.8Z" fill="#fde047" stroke="#ca8a04" stroke-width="0.9" stroke-linejoin="round"/>'
                . '<rect x="3.5" y="10.8" width="17" height="10.2" rx="2" fill="#dc2626"/>'
                . '<rect x="2.5" y="7.5" width="19" height="4.2" rx="1.3" fill="#ef4444"/>'
                . '<rect x="10.3" y="7.5" width="3.4" height="13.5" fill="#facc15"/>'
                . '<rect x="3.5" y="14.5" width="17" height="2.6" fill="#facc15" fill-opacity="0.92"/>'
                . '<circle cx="12" cy="7.6" r="1.4" fill="#eab308"/>'
                . '<circle cx="6.2" cy="13" r="0.85" fill="#ffffff" fill-opacity="0.8"/>'
                . '<circle cx="17.8" cy="18.6" r="0.75" fill="#ffffff" fill-opacity="0.75"/>'
                . '</svg>'
                . '</span>';
        case 'tet':
            return '<span class="muop-seasonal-emoji-icon" aria-hidden="true">🧧</span>';
        case 'valentine':
            return '<span class="muop-seasonal-emoji-icon" aria-hidden="true">💖</span>';
        case 'vn_holiday':
            return '<span class="muop-seasonal-emoji-icon" aria-hidden="true">⭐</span>';
        case 'mid_autumn':
            return '<span class="muop-seasonal-emoji-icon" aria-hidden="true">🏮</span>';
        case 'peach_blossom':
            return '<span class="muop-seasonal-emoji-icon" aria-hidden="true">🌸</span>';
        default:
            return '<i class="fa-solid fa-sparkles" style="color: var(--primary-green); font-size: 0.9em; margin-right: 4px;" aria-hidden="true"></i>';
    }
}

/**
 * AJAX lưu cấu hình Cài đặt trang web (Hiệu ứng mùa lễ).
 */
add_action('wp_ajax_muop_admin_save_site_effects', 'muop_ajax_admin_save_site_effects_handler');
function muop_ajax_admin_save_site_effects_handler() {
    if (!muop_verify_ajax_nonce('muop_ajax_nonce', 'nonce')) {
        wp_send_json_error(array('message' => 'Phiên làm việc đã hết hạn. Vui lòng tải lại trang và thử lại!'));
    }
    if (!is_user_logged_in() || !muop_is_admin()) {
        wp_send_json_error(array('message' => 'Chỉ Quản trị viên (Admin) mới có quyền thay đổi cài đặt trang web!'));
    }

    $themes = muop_get_site_effect_themes();

    $enabled           = !empty($_POST['enabled']) && $_POST['enabled'] === '1';
    $mode              = isset($_POST['mode']) && in_array($_POST['mode'], array('manual', 'schedule'), true) ? $_POST['mode'] : 'manual';
    $active_theme      = isset($_POST['active_theme']) && isset($themes[$_POST['active_theme']]) ? $_POST['active_theme'] : 'christmas';
    $density           = isset($_POST['density']) && in_array($_POST['density'], array('light', 'medium', 'heavy'), true) ? $_POST['density'] : 'medium';
    $speed             = isset($_POST['speed']) && in_array($_POST['speed'], array('slow', 'normal', 'fast'), true) ? $_POST['speed'] : 'normal';
    $show_section_icon = !empty($_POST['show_section_icon']) && $_POST['show_section_icon'] === '1';

    $raw_schedules = isset($_POST['schedules_json']) ? wp_unslash($_POST['schedules_json']) : '[]';
    $decoded       = json_decode($raw_schedules, true);
    $schedules     = array();

    if (is_array($decoded)) {
        foreach ($decoded as $idx => $item) {
            if (!is_array($item)) {
                continue;
            }
            $s_theme = isset($item['theme']) && isset($themes[$item['theme']]) ? $item['theme'] : 'christmas';
            $start   = isset($item['start_date']) ? preg_replace('/[^0-9\-]/', '', (string) $item['start_date']) : '';
            $end     = isset($item['end_date']) ? preg_replace('/[^0-9\-]/', '', (string) $item['end_date']) : '';
            if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $start) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $end)) {
                continue;
            }
            $name = isset($item['name']) ? sanitize_text_field(trim((string) $item['name'])) : '';
            if ($name === '') {
                $name = $themes[$s_theme]['short_label'];
            }
            $schedules[] = array(
                'id'            => !empty($item['id']) ? sanitize_key($item['id']) : ('sch_' . time() . '_' . $idx),
                'name'          => $name,
                'theme'         => $s_theme,
                'enabled'       => !empty($item['enabled']),
                'start_date'    => $start,
                'end_date'      => $end,
                'repeat_yearly' => !empty($item['repeat_yearly']),
            );
        }
    }

    $new_settings = array(
        'enabled'           => $enabled,
        'mode'              => $mode,
        'active_theme'      => $active_theme,
        'density'           => $density,
        'speed'             => $speed,
        'show_section_icon' => $show_section_icon,
        'schedules'         => $schedules,
    );

    update_option('muop_site_effects_settings', $new_settings);

    // Tính lại trạng thái hiện tại sau khi lưu
    $today_ymd = current_time('Y-m-d');
    $status_label = 'Đang tắt';
    $is_running   = false;
    if ($enabled) {
        if ($mode === 'manual') {
            $is_running   = true;
            $status_label = 'Đang chạy: ' . $themes[$active_theme]['label'];
        } else {
            foreach ($schedules as $sch) {
                if (muop_is_schedule_active_today($sch, $today_ymd)) {
                    $is_running   = true;
                    $status_label = 'Đang chạy theo lịch: ' . $sch['name'] . ' (' . $themes[$sch['theme']]['short_label'] . ')';
                    break;
                }
            }
            if (!$is_running) {
                $status_label = 'Đang chờ đến lịch hẹn (hôm nay ' . current_time('d/m/Y') . ' chưa có lễ nào kích hoạt)';
            }
        }
    }

    wp_send_json_success(array(
        'message'      => 'Đã lưu cài đặt trang web thành công!',
        'settings'     => $new_settings,
        'is_running'   => $is_running,
        'status_label' => $status_label,
    ));
}

/**
 * Render giao diện tab "Cài đặt trang web" trong trang Quản Lý Admin.
 */
function muop_render_admin_site_settings_panel() {
    if (!is_user_logged_in() || !muop_is_admin()) {
        return;
    }

    $settings = muop_get_site_effects_settings();
    $themes   = muop_get_site_effect_themes();
    $active   = muop_get_active_site_effect();
    $today_vn = current_time('d/m/Y');
    $year_now = (int) current_time('Y');
    ?>
    <div class="muop-bg-music-panel" id="muopSiteSettingsPanel" style="width: 100%; max-width: 100%;">
        <div class="muop-bg-music-header">
            <div class="muop-bg-music-icon" style="background: linear-gradient(135deg, #fdf0f4, #fce4ec); color: var(--primary-green, #c85a7c);">
                <i class="fa-solid fa-sliders"></i>
            </div>
            <div style="flex: 1;">
                <h3 class="muop-bg-music-title">Cài Đặt Trang Web — Hiệu Ứng Sự Kiện & Trang Trí</h3>
                <p class="muop-bg-music-subtitle">
                    Bật/tắt hiệu ứng rơi toàn trang, chọn chủ đề theo dịp sự kiện (Giáng Sinh, Tết Nguyên Đán, Valentine, Lễ Việt Nam, Trung Thu, Hoa Đào...) hoặc hẹn lịch tự động lặp lại mỗi năm.
                </p>
            </div>
        </div>

        <!-- Trạng thái trực tiếp -->
        <div id="muopSiteEffectStatusBanner" style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px; padding: 12px 16px; border-radius: 12px; margin-bottom: 18px; border: 1px solid <?php echo $active['active'] ? '#bbf7d0' : 'var(--border-color)'; ?>; background: <?php echo $active['active'] ? '#f0fdf4' : 'var(--soft-green)'; ?>;">
            <div style="display: flex; align-items: center; gap: 10px; font-size: 13.5px;">
                <span style="display: inline-block; width: 10px; height: 10px; border-radius: 50%; background: <?php echo $active['active'] ? '#16a34a' : '#94a3b8'; ?>;"></span>
                <strong id="muopSiteEffectStatusText">
                    <?php
                    if ($active['active']) {
                        echo esc_html(($active['source'] === 'schedule' ? 'Đang chạy theo lịch: ' : 'Đang chạy: ') . $active['theme_label']);
                    } elseif (!$settings['enabled']) {
                        echo 'Đang tắt hiệu ứng toàn trang';
                    } else {
                        echo esc_html('Đang chờ đến lịch hẹn (hôm nay ' . $today_vn . ' chưa có dịp lễ nào kích hoạt)');
                    }
                    ?>
                </strong>
            </div>
            <span style="font-size: 12px; color: var(--text-muted);">
                <i class="fa-regular fa-calendar"></i> Ngày hệ thống: <strong><?php echo esc_html($today_vn); ?></strong>
            </span>
        </div>

        <div id="muopSiteEffectsAlert" class="muop-bg-music-alert" style="display: none;"></div>

        <form id="muopSiteEffectsAdminForm">
            <!-- 1. Công tắc tổng & Chế độ chạy -->
            <div style="background: var(--bg-body); border: 1px solid var(--border-color); border-radius: 12px; padding: 16px; margin-bottom: 18px;">
                <div style="display: flex; flex-wrap: wrap; gap: 18px; align-items: center; justify-content: space-between; margin-bottom: 14px; padding-bottom: 14px; border-bottom: 1px dashed var(--border-color);">
                    <label style="display: inline-flex; align-items: center; gap: 10px; cursor: pointer; font-weight: 700; font-size: 14.5px; color: var(--text-main);">
                        <input type="checkbox" id="seEnabledInput" <?php checked($settings['enabled']); ?> style="width: 18px; height: 18px; accent-color: var(--primary-green);" />
                        <span>Bật hiệu ứng sự kiện trên toàn trang web</span>
                    </label>

                    <label style="display: inline-flex; align-items: center; gap: 8px; cursor: pointer; font-weight: 600; font-size: 13.5px; color: var(--text-main);">
                        <input type="checkbox" id="seShowSectionIconInput" <?php checked($settings['show_section_icon']); ?> style="width: 16px; height: 16px; accent-color: var(--primary-green);" />
                        <span>Hiển thị icon theo sự kiện ở tiêu đề mục truyện</span>
                    </label>
                </div>

                <!-- Chọn chế độ -->
                <div style="margin-bottom: 14px;">
                    <label class="form-label" style="font-weight: 700; display: block; margin-bottom: 8px;">Chế độ hoạt động</label>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 10px;">
                        <label class="se-mode-card" style="display: flex; align-items: flex-start; gap: 10px; padding: 12px 14px; border-radius: 10px; border: 1.5px solid var(--border-color); background: var(--bg-card); cursor: pointer;">
                            <input type="radio" name="se_mode" value="manual" <?php checked($settings['mode'], 'manual'); ?> style="margin-top: 3px; accent-color: var(--primary-green);" />
                            <div>
                                <div style="font-weight: 700; font-size: 13.5px;">Bật thủ công theo sự kiện</div>
                                <div style="font-size: 12px; color: var(--text-muted);">Chạy ngay lập tức hiệu ứng bạn chọn bên dưới cho đến khi tắt.</div>
                            </div>
                        </label>
                        <label class="se-mode-card" style="display: flex; align-items: flex-start; gap: 10px; padding: 12px 14px; border-radius: 10px; border: 1.5px solid var(--border-color); background: var(--bg-card); cursor: pointer;">
                            <input type="radio" name="se_mode" value="schedule" <?php checked($settings['mode'], 'schedule'); ?> style="margin-top: 3px; accent-color: var(--primary-green);" />
                            <div>
                                <div style="font-weight: 700; font-size: 13.5px;">Tự động hẹn giờ theo lịch sự kiện</div>
                                <div style="font-size: 12px; color: var(--text-muted);">Tự bật đúng dịp lễ/sự kiện và tự tắt khi kết thúc, hỗ trợ lặp lại hàng năm.</div>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Tùy chỉnh chủ đề (khi bật thủ công) + Mật độ & Tốc độ -->
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 12px;">
                    <div id="seManualThemeWrap">
                        <label class="form-label" style="font-weight: 600;">Chủ đề sự kiện (Chế độ thủ công)</label>
                        <select id="seActiveThemeInput" class="form-input" style="width: 100%;">
                            <?php foreach ($themes as $key => $t) : ?>
                                <option value="<?php echo esc_attr($key); ?>" <?php selected($settings['active_theme'], $key); ?>>
                                    <?php echo esc_html($t['emoji'] . ' ' . $t['label']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div>
                        <label class="form-label" style="font-weight: 600;">Mật độ hiệu ứng</label>
                        <select id="seDensityInput" class="form-input" style="width: 100%;">
                            <option value="light" <?php selected($settings['density'], 'light'); ?>>Nhẹ nhàng (ít hạt, siêu mượt)</option>
                            <option value="medium" <?php selected($settings['density'], 'medium'); ?>>Vừa phải (khuyên dùng)</option>
                            <option value="heavy" <?php selected($settings['density'], 'heavy'); ?>>Rộn ràng (nhiều hạt hơn)</option>
                        </select>
                    </div>

                    <div>
                        <label class="form-label" style="font-weight: 600;">Tốc độ rơi</label>
                        <select id="seSpeedInput" class="form-input" style="width: 100%;">
                            <option value="slow" <?php selected($settings['speed'], 'slow'); ?>>Chậm dịu</option>
                            <option value="normal" <?php selected($settings['speed'], 'normal'); ?>>Bình thường</option>
                            <option value="fast" <?php selected($settings['speed'], 'fast'); ?>>Nhanh vui tươi</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- 2. Bảng Lịch Hẹn Giờ Các Mùa Lễ -->
            <div style="background: var(--bg-body); border: 1px solid var(--border-color); border-radius: 12px; padding: 16px; margin-bottom: 18px;">
                <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px; margin-bottom: 12px;">
                    <div>
                        <h4 style="margin: 0; font-size: 15px; font-weight: 700; color: var(--text-main);">
                            <i class="fa-regular fa-calendar-check" style="color: var(--primary-green);"></i> Lịch Hẹn Giờ Theo Sự Kiện
                        </h4>
                        <p style="margin: 3px 0 0; font-size: 12.5px; color: var(--text-muted);">
                            Dùng khi chọn <strong>Tự động hẹn giờ</strong>. Tích <em>"Lặp lại mỗi năm"</em> để sang năm sau tự động chạy lại đúng ngày/tháng.
                        </p>
                    </div>
                    <button type="button" class="btn btn-secondary" id="btnAddSiteEffectSchedule" style="padding: 7px 14px; font-size: 13px;">
                        <i class="fa-solid fa-plus"></i> Thêm lịch sự kiện
                    </button>
                </div>

                <div style="overflow-x: auto;">
                    <table style="width: 100%; border-collapse: collapse; font-size: 13px; min-width: 680px;">
                        <thead>
                            <tr style="border-bottom: 2px solid var(--border-color); text-align: left; color: var(--text-muted);">
                                <th style="padding: 8px 6px; width: 48px; text-align: center;">Bật</th>
                                <th style="padding: 8px 6px;">Tên dịp lễ</th>
                                <th style="padding: 8px 6px; width: 210px;">Hiệu ứng</th>
                                <th style="padding: 8px 6px; width: 138px;">Từ ngày</th>
                                <th style="padding: 8px 6px; width: 138px;">Đến ngày</th>
                                <th style="padding: 8px 6px; width: 92px; text-align: center;">Mỗi năm</th>
                                <th style="padding: 8px 6px; width: 46px; text-align: center;">Xóa</th>
                            </tr>
                        </thead>
                        <tbody id="seSchedulesBody">
                            <?php foreach ($settings['schedules'] as $sch) : ?>
                                <tr class="se-schedule-row" data-id="<?php echo esc_attr($sch['id']); ?>" style="border-bottom: 1px solid var(--border-light);">
                                    <td style="padding: 8px 6px; text-align: center;">
                                        <input type="checkbox" class="se-sch-enabled" <?php checked(!empty($sch['enabled'])); ?> style="width: 16px; height: 16px; accent-color: var(--primary-green);" />
                                    </td>
                                    <td style="padding: 8px 6px;">
                                        <input type="text" class="form-input se-sch-name" value="<?php echo esc_attr($sch['name']); ?>" placeholder="VD: Tết Nguyên Đán" style="width: 100%; padding: 6px 10px; font-size: 13px;" />
                                    </td>
                                    <td style="padding: 8px 6px;">
                                        <select class="form-input se-sch-theme" style="width: 100%; padding: 6px 8px; font-size: 12.5px;">
                                            <?php foreach ($themes as $t_key => $t_info) : ?>
                                                <option value="<?php echo esc_attr($t_key); ?>" <?php selected($sch['theme'], $t_key); ?>>
                                                    <?php echo esc_html($t_info['emoji'] . ' ' . $t_info['short_label']); ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </td>
                                    <td style="padding: 8px 6px;">
                                        <input type="date" class="form-input se-sch-start" value="<?php echo esc_attr($sch['start_date']); ?>" style="width: 100%; padding: 6px 8px; font-size: 12.5px;" />
                                    </td>
                                    <td style="padding: 8px 6px;">
                                        <input type="date" class="form-input se-sch-end" value="<?php echo esc_attr($sch['end_date']); ?>" style="width: 100%; padding: 6px 8px; font-size: 12.5px;" />
                                    </td>
                                    <td style="padding: 8px 6px; text-align: center;">
                                        <input type="checkbox" class="se-sch-repeat" <?php checked(!empty($sch['repeat_yearly'])); ?> title="Tự động lặp lại hàng năm theo ngày/tháng" style="width: 16px; height: 16px; accent-color: var(--primary-green);" />
                                    </td>
                                    <td style="padding: 8px 6px; text-align: center;">
                                        <button type="button" class="btn-remove-se-schedule" title="Xóa lịch này" style="background: none; border: none; color: #ef4444; cursor: pointer; font-size: 15px; padding: 4px 6px;">
                                            <i class="fa-solid fa-trash-can"></i>
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Nút lưu -->
            <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px;">
                <span style="font-size: 12.5px; color: var(--text-muted);">
                    <i class="fa-solid fa-circle-info"></i> Thay đổi sẽ có hiệu lực ngay trên toàn bộ trang đọc truyện (không hiện trong trang Admin).
                </span>
                <button type="submit" class="btn btn-primary" id="btnSaveSiteEffects">
                    <i class="fa-solid fa-floppy-disk"></i> Lưu Cài Đặt Trang Web
                </button>
            </div>
        </form>
    </div>

    <script>
    (function() {
        var form = document.getElementById('muopSiteEffectsAdminForm');
        if (!form) return;

        var themesOptionsHtml = <?php
            $opts = '';
            foreach ($themes as $t_key => $t_info) {
                $opts .= '<option value="' . esc_attr($t_key) . '">' . esc_html($t_info['emoji'] . ' ' . $t_info['short_label']) . '</option>';
            }
            echo wp_json_encode($opts);
        ?>;
        var defaultStartDate = <?php echo wp_json_encode($year_now . '-01-01'); ?>;
        var defaultEndDate   = <?php echo wp_json_encode($year_now . '-01-07'); ?>;

        var tbody = document.getElementById('seSchedulesBody');
        var btnAdd = document.getElementById('btnAddSiteEffectSchedule');
        var alertBox = document.getElementById('muopSiteEffectsAlert');
        var saveBtn = document.getElementById('btnSaveSiteEffects');
        var manualWrap = document.getElementById('seManualThemeWrap');
        var statusBanner = document.getElementById('muopSiteEffectStatusBanner');
        var statusText = document.getElementById('muopSiteEffectStatusText');

        function syncModeUI() {
            var checked = form.querySelector('input[name="se_mode"]:checked');
            var isManual = !checked || checked.value === 'manual';
            if (manualWrap) {
                manualWrap.style.opacity = isManual ? '1' : '0.55';
            }
        }
        form.querySelectorAll('input[name="se_mode"]').forEach(function(r) {
            r.addEventListener('change', syncModeUI);
        });
        syncModeUI();

        if (btnAdd && tbody) {
            btnAdd.addEventListener('click', function() {
                var tr = document.createElement('tr');
                tr.className = 'se-schedule-row';
                tr.setAttribute('data-id', 'sch_' + Date.now());
                tr.style.borderBottom = '1px solid var(--border-light)';
                tr.innerHTML =
                    '<td style="padding:8px 6px;text-align:center;"><input type="checkbox" class="se-sch-enabled" checked style="width:16px;height:16px;accent-color:var(--primary-green);" /></td>' +
                    '<td style="padding:8px 6px;"><input type="text" class="form-input se-sch-name" value="" placeholder="VD: Quốc tế Phụ nữ 8/3" style="width:100%;padding:6px 10px;font-size:13px;" /></td>' +
                    '<td style="padding:8px 6px;"><select class="form-input se-sch-theme" style="width:100%;padding:6px 8px;font-size:12.5px;">' + themesOptionsHtml + '</select></td>' +
                    '<td style="padding:8px 6px;"><input type="date" class="form-input se-sch-start" value="' + defaultStartDate + '" style="width:100%;padding:6px 8px;font-size:12.5px;" /></td>' +
                    '<td style="padding:8px 6px;"><input type="date" class="form-input se-sch-end" value="' + defaultEndDate + '" style="width:100%;padding:6px 8px;font-size:12.5px;" /></td>' +
                    '<td style="padding:8px 6px;text-align:center;"><input type="checkbox" class="se-sch-repeat" checked style="width:16px;height:16px;accent-color:var(--primary-green);" /></td>' +
                    '<td style="padding:8px 6px;text-align:center;"><button type="button" class="btn-remove-se-schedule" title="Xóa lịch này" style="background:none;border:none;color:#ef4444;cursor:pointer;font-size:15px;padding:4px 6px;"><i class="fa-solid fa-trash-can"></i></button></td>';
                tbody.appendChild(tr);
            });

            tbody.addEventListener('click', function(e) {
                var btn = e.target.closest('.btn-remove-se-schedule');
                if (!btn) return;
                var row = btn.closest('tr');
                if (row) row.remove();
            });
        }

        function showAlert(msg, isError) {
            if (!alertBox) return;
            alertBox.style.display = 'block';
            alertBox.className = 'muop-bg-music-alert ' + (isError ? 'is-error' : 'is-success');
            alertBox.textContent = msg;
        }

        var fallbackAjaxUrl  = <?php echo wp_json_encode(wp_make_link_relative(admin_url('admin-ajax.php'))); ?>;
        var fallbackNonce    = <?php echo wp_json_encode(wp_create_nonce('muop_ajax_nonce')); ?>;

        form.addEventListener('submit', function(e) {
            e.preventDefault();
            var ajaxUrl = (typeof window.getSafeAjaxUrl === 'function' && window.getSafeAjaxUrl())
                || (window.muopConfig && window.muopConfig.ajaxUrl)
                || fallbackAjaxUrl;
            var nonce = (window.muopConfig && window.muopConfig.nonce) || fallbackNonce;

            var schedules = [];
            tbody.querySelectorAll('.se-schedule-row').forEach(function(row, idx) {
                var startVal = (row.querySelector('.se-sch-start') || {}).value || '';
                var endVal   = (row.querySelector('.se-sch-end') || {}).value || '';
                if (!startVal || !endVal) return;
                schedules.push({
                    id: row.getAttribute('data-id') || ('sch_' + idx),
                    name: ((row.querySelector('.se-sch-name') || {}).value || '').trim(),
                    theme: (row.querySelector('.se-sch-theme') || {}).value || 'christmas',
                    enabled: !!(row.querySelector('.se-sch-enabled') || {}).checked,
                    start_date: startVal,
                    end_date: endVal,
                    repeat_yearly: !!(row.querySelector('.se-sch-repeat') || {}).checked
                });
            });

            var modeEl = form.querySelector('input[name="se_mode"]:checked');
            var fd = new FormData();
            fd.append('action', 'muop_admin_save_site_effects');
            fd.append('nonce', nonce);
            fd.append('enabled', document.getElementById('seEnabledInput').checked ? '1' : '0');
            fd.append('show_section_icon', document.getElementById('seShowSectionIconInput').checked ? '1' : '0');
            fd.append('mode', modeEl ? modeEl.value : 'manual');
            fd.append('active_theme', document.getElementById('seActiveThemeInput').value);
            fd.append('density', document.getElementById('seDensityInput').value);
            fd.append('speed', document.getElementById('seSpeedInput').value);
            fd.append('schedules_json', JSON.stringify(schedules));

            var origHtml = saveBtn.innerHTML;
            saveBtn.disabled = true;
            saveBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Đang lưu...';

            fetch(ajaxUrl, { method: 'POST', body: fd, credentials: 'same-origin' })
                .then(function(r) { return r.json(); })
                .then(function(res) {
                    if (res && res.success) {
                        showAlert(res.data.message || 'Đã lưu cài đặt thành công!', false);
                        if (statusText && res.data.status_label) {
                            statusText.textContent = res.data.status_label;
                        }
                        if (statusBanner) {
                            statusBanner.style.borderColor = res.data.is_running ? '#bbf7d0' : 'var(--border-color)';
                            statusBanner.style.background = res.data.is_running ? '#f0fdf4' : 'var(--soft-green)';
                            var dot = statusBanner.querySelector('span');
                            if (dot) dot.style.background = res.data.is_running ? '#16a34a' : '#94a3b8';
                        }
                    } else {
                        showAlert((res && res.data && res.data.message) ? res.data.message : 'Lưu thất bại, vui lòng thử lại!', true);
                    }
                })
                .catch(function() {
                    showAlert('Lỗi kết nối máy chủ, vui lòng thử lại!', true);
                })
                .finally(function() {
                    saveBtn.disabled = false;
                    saveBtn.innerHTML = origHtml;
                });
        });
    })();
    </script>
    <?php
}
