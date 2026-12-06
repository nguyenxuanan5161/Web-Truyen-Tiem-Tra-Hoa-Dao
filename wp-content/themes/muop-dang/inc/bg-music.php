<?php
/**
 * Nhạc nền toàn trang (đa bài hát, chế độ phát, nén dung lượng, thùng rác) & Khung chữ chạy trang chủ.
 */
if (!defined('ABSPATH')) {
    exit;
}

function muop_get_bg_music_allowed_modes() {
    return array(
        'sequential_loop',
        'shuffle_continuous_loop',
        'shuffle_single_loop',
        'single_loop',
    );
}

function muop_get_bg_music_play_mode() {
    $mode = (string) get_option('muop_site_bg_music_mode', 'sequential_loop');
    if (!in_array($mode, muop_get_bg_music_allowed_modes(), true)) {
        return 'sequential_loop';
    }
    return $mode;
}

function muop_sync_legacy_bg_music_options($tracks, $active_id = '') {
    $primary = null;
    if (!empty($tracks)) {
        if ($active_id !== '') {
            foreach ($tracks as $t) {
                if (isset($t['id']) && $t['id'] === $active_id) {
                    $primary = $t;
                    break;
                }
            }
        }
        if (!$primary) {
            $primary = $tracks[0];
        }
    }

    if ($primary) {
        update_option('muop_site_bg_music_url', $primary['url']);
        update_option('muop_site_bg_music_path', $primary['path']);
        update_option('muop_site_bg_music_name', $primary['name']);
        update_option('muop_site_bg_music_size', (int) $primary['size']);
        update_option('muop_site_bg_music_updated', $primary['uploaded_at']);
        if (!empty($primary['id'])) {
            update_option('muop_site_bg_music_active_id', $primary['id']);
        }
    } else {
        delete_option('muop_site_bg_music_url');
        delete_option('muop_site_bg_music_path');
        delete_option('muop_site_bg_music_name');
        delete_option('muop_site_bg_music_size');
        delete_option('muop_site_bg_music_updated');
        delete_option('muop_site_bg_music_active_id');
    }
}

/**
 * Lấy danh sách nhạc nền hiện có (tự đồng bộ bài hát cũ sang danh sách nếu cần).
 */
function muop_get_bg_music_tracks() {
    $tracks = get_option('muop_bg_music_tracks', null);
    if (!is_array($tracks)) {
        $tracks = array();
        $legacy_url  = (string) get_option('muop_site_bg_music_url', '');
        $legacy_path = (string) get_option('muop_site_bg_music_path', '');
        if ($legacy_url !== '' && ($legacy_path === '' || file_exists($legacy_path))) {
            $legacy_size = (int) get_option('muop_site_bg_music_size', 0);
            if ($legacy_size <= 0 && $legacy_path !== '' && file_exists($legacy_path)) {
                $legacy_size = (int) (@filesize($legacy_path) ?: 0);
            }
            $legacy_name    = (string) get_option('muop_site_bg_music_name', 'Nhạc nền website');
            $legacy_updated = (string) get_option('muop_site_bg_music_updated', '');
            if ($legacy_updated === '') {
                $legacy_updated = function_exists('muop_format_datetime') ? muop_format_datetime(current_time('mysql')) : current_time('mysql');
            }
            $tid = 'bgm_' . substr(md5($legacy_url . '|' . $legacy_path), 0, 12);
            $tracks[] = array(
                'id'             => $tid,
                'url'            => function_exists('muop_normalize_url') ? muop_normalize_url($legacy_url) : $legacy_url,
                'path'           => $legacy_path,
                'name'           => $legacy_name,
                'size'           => $legacy_size,
                'size_formatted' => $legacy_size > 0 ? size_format($legacy_size) : '',
                'uploaded_at'    => $legacy_updated,
                'uploaded_ts'    => current_time('timestamp'),
            );
            update_option('muop_bg_music_tracks', $tracks);
            update_option('muop_site_bg_music_active_id', $tid);
        }
    }

    $cleaned = array();
    $changed = false;
    foreach ($tracks as $idx => $t) {
        if (!is_array($t) || empty($t['url'])) {
            $changed = true;
            continue;
        }
        $path = isset($t['path']) ? (string) $t['path'] : '';
        if ($path !== '' && !file_exists($path)) {
            $changed = true;
            continue;
        }
        $size = isset($t['size']) ? (int) $t['size'] : 0;
        if ($size <= 0 && $path !== '' && file_exists($path)) {
            $size = (int) (@filesize($path) ?: 0);
        }
        $cleaned[] = array(
            'id'             => !empty($t['id']) ? (string) $t['id'] : ('bgm_' . $idx . '_' . substr(md5($t['url']), 0, 8)),
            'url'            => function_exists('muop_normalize_url') ? muop_normalize_url((string) $t['url']) : (string) $t['url'],
            'path'           => $path,
            'name'           => !empty($t['name']) ? (string) $t['name'] : 'Nhạc nền website',
            'size'           => $size,
            'size_formatted' => $size > 0 ? size_format($size) : '---',
            'uploaded_at'    => !empty($t['uploaded_at']) ? (string) $t['uploaded_at'] : '---',
            'uploaded_ts'    => isset($t['uploaded_ts']) ? (int) $t['uploaded_ts'] : 0,
        );
    }

    if ($changed) {
        update_option('muop_bg_music_tracks', $cleaned);
        $active_id = (string) get_option('muop_site_bg_music_active_id', '');
        muop_sync_legacy_bg_music_options($cleaned, $active_id);
    }

    return $cleaned;
}

function muop_get_bg_music_trash_items() {
    global $wpdb;
    $table = $wpdb->prefix . 'muop_trash';
    if ($wpdb->get_var("SHOW TABLES LIKE '$table'") !== $table) {
        return array();
    }
    if (function_exists('muop_trash_auto_purge')) {
        muop_trash_auto_purge();
    }

    $rows = $wpdb->get_results(
        $wpdb->prepare("SELECT * FROM $table WHERE item_type = %s AND status = 'trashed' ORDER BY deleted_at DESC", 'bg_music')
    );
    if (empty($rows)) {
        return array();
    }

    $now_ts = current_time('timestamp');
    $out    = array();
    foreach ($rows as $row) {
        $meta        = !empty($row->item_meta) ? json_decode($row->item_meta, true) : array();
        $expires_ts  = strtotime($row->expires_at);
        $diff_sec    = max(0, $expires_ts - $now_ts);
        $days_left   = max(0, (int) ceil($diff_sec / 86400));
        $uploaded_at = !empty($meta['uploaded_at']) ? (string) $meta['uploaded_at'] : '';
        $size        = (int) $row->item_size;

        $out[] = array(
            'id'             => (int) $row->id,
            'name'           => (string) $row->item_name,
            'size'           => $size,
            'size_formatted' => $size > 0 ? size_format($size) : '---',
            'uploaded_at'    => $uploaded_at,
            'deleted_at'     => function_exists('muop_format_datetime') ? muop_format_datetime($row->deleted_at) : date('H:i - d/m/Y', strtotime($row->deleted_at)),
            'days_left'      => $days_left,
        );
    }
    return $out;
}

/**
 * Chuyển 1 bài nhạc nền vào Thùng rác (lưu 15 ngày trong wp_muop_trash & uploads/trash/).
 */
function muop_move_bg_music_track_to_trash($track, $user_id = 0) {
    global $wpdb;
    if (function_exists('muop_init_trash_table')) {
        muop_init_trash_table();
    }
    if (!$user_id) {
        $user_id = get_current_user_id();
    }

    $orig_path  = isset($track['path']) ? (string) $track['path'] : '';
    $trash_dest = '';
    $size       = isset($track['size']) ? (int) $track['size'] : 0;

    if ($orig_path !== '' && file_exists($orig_path)) {
        $upload_dir = wp_upload_dir();
        $trash_dir  = $upload_dir['basedir'] . DIRECTORY_SEPARATOR . 'trash';
        if (!is_dir($trash_dir)) {
            wp_mkdir_p($trash_dir);
        }
        if ($size <= 0) {
            $size = (int) (@filesize($orig_path) ?: 0);
        }
        $basename       = basename($orig_path);
        $trash_filename = 'bgm_' . uniqid() . '_' . $basename;
        $trash_dest     = $trash_dir . DIRECTORY_SEPARATOR . $trash_filename;
        if (!@rename($orig_path, $trash_dest)) {
            if (@copy($orig_path, $trash_dest)) {
                @unlink($orig_path);
            } else {
                return false;
            }
        }
    }

    $now     = current_time('mysql');
    $expires = date('Y-m-d H:i:s', strtotime('+15 days', current_time('timestamp')));
    $meta    = array(
        'track_id'      => isset($track['id']) ? (string) $track['id'] : ('bgm_' . uniqid()),
        'name'          => isset($track['name']) ? (string) $track['name'] : 'Nhạc nền',
        'original_url'  => isset($track['url']) ? (string) $track['url'] : '',
        'original_path' => $orig_path,
        'trash_path'    => $trash_dest,
        'filesize'      => $size,
        'uploaded_at'   => isset($track['uploaded_at']) ? (string) $track['uploaded_at'] : '',
        'uploaded_ts'   => isset($track['uploaded_ts']) ? (int) $track['uploaded_ts'] : current_time('timestamp'),
    );

    $table = $wpdb->prefix . 'muop_trash';
    $wpdb->insert(
        $table,
        array(
            'item_type'  => 'bg_music',
            'item_id'    => 0,
            'item_name'  => $meta['name'],
            'item_path'  => $orig_path,
            'trash_path' => $trash_dest,
            'item_size'  => $size,
            'item_meta'  => wp_json_encode($meta),
            'deleted_by' => $user_id,
            'deleted_at' => $now,
            'expires_at' => $expires,
            'status'     => 'trashed',
        ),
        array('%s', '%d', '%s', '%s', '%s', '%d', '%s', '%d', '%s', '%s', '%s')
    );

    delete_transient('muop_storage_stats');
    return true;
}

/**
 * Khôi phục bài nhạc nền từ Thùng rác về lại danh sách phát (gọi từ muop_trash_restore_item).
 */
function muop_restore_bg_music_track_from_trash_meta($item, $meta) {
    $orig_path = !empty($item->item_path) ? (string) $item->item_path : (!empty($meta['original_path']) ? (string) $meta['original_path'] : '');
    $orig_url  = !empty($meta['original_url']) ? (string) $meta['original_url'] : '';
    if ($orig_url === '' && $orig_path !== '') {
        $upload_dir = wp_upload_dir();
        if (!empty($upload_dir['basedir']) && !empty($upload_dir['baseurl'])) {
            $norm_base = wp_normalize_path($upload_dir['basedir']);
            $norm_file = wp_normalize_path($orig_path);
            if (strpos($norm_file, $norm_base) === 0) {
                $orig_url = wp_make_link_relative($upload_dir['baseurl'] . substr($norm_file, strlen($norm_base)));
            }
        }
    }
    if ($orig_url === '' || ($orig_path !== '' && !file_exists($orig_path))) {
        return false;
    }

    $tracks = muop_get_bg_music_tracks();
    $tid    = !empty($meta['track_id']) ? (string) $meta['track_id'] : ('bgm_' . substr(md5($orig_url . time()), 0, 12));
    foreach ($tracks as $t) {
        if ($t['id'] === $tid) {
            $tid = 'bgm_' . uniqid();
            break;
        }
    }

    $size = $orig_path !== '' && file_exists($orig_path) ? (int) (@filesize($orig_path) ?: 0) : (int) $item->item_size;
    $tracks[] = array(
        'id'             => $tid,
        'url'            => function_exists('muop_normalize_url') ? muop_normalize_url($orig_url) : $orig_url,
        'path'           => $orig_path,
        'name'           => !empty($meta['name']) ? (string) $meta['name'] : (string) $item->item_name,
        'size'           => $size,
        'size_formatted' => $size > 0 ? size_format($size) : '---',
        'uploaded_at'    => !empty($meta['uploaded_at']) ? (string) $meta['uploaded_at'] : (function_exists('muop_format_datetime') ? muop_format_datetime(current_time('mysql')) : current_time('mysql')),
        'uploaded_ts'    => !empty($meta['uploaded_ts']) ? (int) $meta['uploaded_ts'] : current_time('timestamp'),
    );

    update_option('muop_bg_music_tracks', $tracks);
    $active_id = (string) get_option('muop_site_bg_music_active_id', '');
    if ($active_id === '') {
        $active_id = $tid;
        update_option('muop_site_bg_music_active_id', $active_id);
    }
    muop_sync_legacy_bg_music_options($tracks, $active_id);
    return true;
}

/**
 * Lấy thông tin nhạc nền tổng hợp (tương thích ngược + đa bài + chế độ phát + thùng rác).
 */
function muop_get_site_bg_music($include_trash = false) {
    $tracks     = muop_get_bg_music_tracks();
    $play_mode  = muop_get_bg_music_play_mode();
    $active_id  = (string) get_option('muop_site_bg_music_active_id', '');
    $volume_raw = get_option('muop_site_bg_music_volume', 60);
    $volume     = max(0, min(100, (int) $volume_raw));
    $volume_ver = max(1, (int) get_option('muop_site_bg_music_vol_ver', 1));

    $active_track = null;
    if (!empty($tracks)) {
        if ($active_id !== '') {
            foreach ($tracks as $t) {
                if ($t['id'] === $active_id) {
                    $active_track = $t;
                    break;
                }
            }
        }
        if (!$active_track) {
            $active_track = $tracks[0];
            $active_id    = $active_track['id'];
            update_option('muop_site_bg_music_active_id', $active_id);
        }
    } else {
        $active_id = '';
    }

    if (!$active_track && !$include_trash) {
        return null;
    }

    $result = array(
        'url'             => $active_track ? $active_track['url'] : '',
        'name'            => $active_track ? $active_track['name'] : '',
        'size'            => $active_track ? (int) $active_track['size'] : 0,
        'size_formatted'  => $active_track ? $active_track['size_formatted'] : '',
        'updated'         => $active_track ? $active_track['uploaded_at'] : '',
        'volume'          => $volume,
        'volume_ver'      => $volume_ver,
        'play_mode'       => $play_mode,
        'active_track_id' => $active_id,
        'tracks'          => $tracks,
    );

    if ($include_trash) {
        $result['trash_items'] = muop_get_bg_music_trash_items();
    }

    return $result;
}

function muop_get_bg_music_public_payload() {
    $data = muop_get_site_bg_music(false);
    if (!$data || empty($data['tracks'])) {
        return null;
    }
    $public_tracks = array();
    foreach ($data['tracks'] as $t) {
        $public_tracks[] = array(
            'id'   => $t['id'],
            'url'  => $t['url'],
            'name' => $t['name'],
        );
    }
    return array(
        'tracks'        => $public_tracks,
        'mode'          => $data['play_mode'],
        'activeTrackId' => $data['active_track_id'],
        'defaultVolume' => $data['volume'],
        'volumeVer'     => $data['volume_ver'],
    );
}

function muop_parse_ini_size_bytes($val) {
    $val = trim((string) $val);
    if ($val === '' || $val === '0' || $val === '-1') {
        return 0;
    }
    $last = strtolower(substr($val, -1));
    $num = (float) $val;
    switch ($last) {
        case 'g':
            $num *= 1024 * 1024 * 1024;
            break;
        case 'm':
            $num *= 1024 * 1024;
            break;
        case 'k':
            $num *= 1024;
            break;
    }
    return (int) max(0, $num);
}

function muop_get_effective_max_upload_bytes() {
    $u = muop_parse_ini_size_bytes(ini_get('upload_max_filesize'));
    $p = muop_parse_ini_size_bytes(ini_get('post_max_size'));
    if ($u > 0 && $p > 0) {
        return min($u, $p);
    }
    if ($u > 0) return $u;
    if ($p > 0) return $p;
    return 32 * 1024 * 1024;
}

function muop_bg_music_cleanup_stale_chunks($chunk_dir) {
    if (!is_dir($chunk_dir)) return;
    $now = time();
    $entries = @scandir($chunk_dir);
    if (!is_array($entries)) return;
    foreach ($entries as $f) {
        if ($f === '.' || $f === '..' || $f === 'index.php' || $f === '.htaccess') continue;
        $p = $chunk_dir . '/' . $f;
        if (is_file($p) && ($now - (int) @filemtime($p)) > 7200) {
            @unlink($p);
        }
    }
}

function muop_finalize_saved_bg_music_file($dest_path, $music_url, $orig_name, $opts = array()) {
    if (function_exists('set_time_limit')) {
        @set_time_limit(0);
    }
    if (function_exists('ignore_user_abort')) {
        @ignore_user_abort(true);
    }

    $orig_size            = !empty($opts['orig_size']) ? (int) $opts['orig_size'] : (int) (@filesize($dest_path) ?: 0);
    $is_client_compressed = !empty($opts['client_compressed']);
    $preserve_name        = !empty($opts['preserve_name']);
    $target_track_id      = isset($opts['target_track_id']) ? sanitize_text_field((string) $opts['target_track_id']) : '';
    $custom_title         = isset($opts['custom_title']) ? trim((string) $opts['custom_title']) : '';
    $server_compressed    = false;

    if (!$is_client_compressed && function_exists('muop_is_ffmpeg_available') && muop_is_ffmpeg_available() && function_exists('muop_compress_audio_file')) {
        $before_cmp      = (int) (@filesize($dest_path) ?: 0);
        $compressed_path = muop_compress_audio_file($dest_path, 48);
        if ($compressed_path && file_exists($compressed_path)) {
            $after_cmp = (int) (@filesize($compressed_path) ?: 0);
            if ($after_cmp > 0 && ($after_cmp < $before_cmp || wp_normalize_path($compressed_path) !== wp_normalize_path($dest_path))) {
                $server_compressed = true;
            }
            $dest_path = $compressed_path;
        }
    }

    $dest_url  = wp_make_link_relative(rtrim($music_url, '/') . '/' . basename($dest_path));
    $file_size = (int) (@filesize($dest_path) ?: $orig_size);
    $uploaded  = function_exists('muop_format_datetime') ? muop_format_datetime(current_time('mysql')) : current_time('mysql');

    $tracks = muop_get_bg_music_tracks();
    $active_id = (string) get_option('muop_site_bg_music_active_id', '');

    if ($preserve_name && $target_track_id !== '') {
        // Cập nhật file nén gọn cho bài nhạc đang tồn tại
        foreach ($tracks as &$t) {
            if ($t['id'] === $target_track_id) {
                $old_path = isset($t['path']) ? (string) $t['path'] : '';
                if ($old_path !== '' && wp_normalize_path($old_path) !== wp_normalize_path($dest_path) && file_exists($old_path)) {
                    @unlink($old_path);
                }
                $t['url']            = function_exists('muop_normalize_url') ? muop_normalize_url($dest_url) : $dest_url;
                $t['path']           = $dest_path;
                $t['size']           = $file_size;
                $t['size_formatted'] = $file_size > 0 ? size_format($file_size) : '---';
                if ($custom_title !== '') {
                    $t['name'] = $custom_title;
                }
                break;
            }
        }
        unset($t);
        $saved_track_id = $target_track_id;
    } else {
        $display_name = $custom_title !== '' ? $custom_title : pathinfo($orig_name, PATHINFO_FILENAME);
        if ($display_name === '') {
            $display_name = $orig_name;
        }
        $saved_track_id = 'bgm_' . time() . '_' . wp_generate_password(5, false, false);
        $tracks[] = array(
            'id'             => $saved_track_id,
            'url'            => function_exists('muop_normalize_url') ? muop_normalize_url($dest_url) : $dest_url,
            'path'           => $dest_path,
            'name'           => $display_name,
            'size'           => $file_size,
            'size_formatted' => $file_size > 0 ? size_format($file_size) : '---',
            'uploaded_at'    => $uploaded,
            'uploaded_ts'    => current_time('timestamp'),
        );
        if ($active_id === '') {
            $active_id = $saved_track_id;
            update_option('muop_site_bg_music_active_id', $active_id);
        }
    }

    update_option('muop_bg_music_tracks', $tracks);
    muop_sync_legacy_bg_music_options($tracks, $active_id);

    if (isset($opts['default_volume']) && $opts['default_volume'] !== '' && is_numeric($opts['default_volume'])) {
        $vol = max(0, min(100, (int) $opts['default_volume']));
        update_option('muop_site_bg_music_volume', $vol);
        update_option('muop_site_bg_music_vol_ver', (int) get_option('muop_site_bg_music_vol_ver', 1) + 1);
    }

    return array(
        'bgMusic'          => muop_get_site_bg_music(true),
        'trackId'          => $saved_track_id,
        'origSize'         => $orig_size,
        'finalSize'        => $file_size,
        'serverCompressed' => $server_compressed,
        'clientCompressed' => $is_client_compressed,
    );
}

add_action('wp_ajax_muop_admin_upload_bg_music', 'muop_ajax_admin_upload_bg_music_handler');
function muop_ajax_admin_upload_bg_music_handler() {
    if (!muop_verify_ajax_nonce('muop_ajax_nonce', 'nonce')) {
        wp_send_json_error(array('message' => 'Phiên làm việc đã hết hạn. Vui lòng tải lại trang và thử lại!'));
    }

    if (!is_user_logged_in() || !muop_is_admin()) {
        wp_send_json_error(array('message' => 'Chỉ Quản trị viên (Admin) mới có quyền thay đổi nhạc nền website!'));
    }

    if (empty($_FILES['bg_music_file']) || empty($_FILES['bg_music_file']['name'])) {
        wp_send_json_error(array('message' => 'Vui lòng chọn một file nhạc để tải lên!'));
    }

    $file = $_FILES['bg_music_file'];
    if (!empty($file['error']) && (int) $file['error'] !== UPLOAD_ERR_OK) {
        wp_send_json_error(array('message' => 'Lỗi tải file lên máy chủ (Mã lỗi: ' . (int) $file['error'] . ').'));
    }

    $orig_name = sanitize_file_name(wp_unslash($file['name']));
    $ext       = strtolower(pathinfo($orig_name, PATHINFO_EXTENSION));
    $allowed_exts = array('mp3', 'wav', 'ogg', 'm4a', 'aac', 'flac', 'webm');
    if (!in_array($ext, $allowed_exts, true)) {
        wp_send_json_error(array('message' => 'Định dạng nhạc không hợp lệ! Chỉ hỗ trợ MP3, WAV, OGG, M4A, AAC, FLAC, WEBM.'));
    }

    $upload_dir = wp_upload_dir();
    if (!empty($upload_dir['error'])) {
        wp_send_json_error(array('message' => 'Không thể truy cập thư mục uploads: ' . $upload_dir['error']));
    }

    $music_dir = $upload_dir['basedir'] . '/muop-bg-music';
    $music_url = $upload_dir['baseurl'] . '/muop-bg-music';
    if (!is_dir($music_dir) && !wp_mkdir_p($music_dir)) {
        wp_send_json_error(array('message' => 'Không thể tạo thư mục lưu nhạc nền trên máy chủ!'));
    }

    $new_filename = 'bg_music_' . time() . '_' . wp_generate_password(6, false, false) . '.' . $ext;
    $dest_path    = $music_dir . '/' . $new_filename;

    if (!function_exists('muop_store_uploaded_file') || !muop_store_uploaded_file($file['tmp_name'], $dest_path)) {
        wp_send_json_error(array('message' => 'Không thể lưu file nhạc lên máy chủ. Vui lòng kiểm tra quyền ghi!'));
    }

    $preserve_name = !empty($_POST['preserve_name']) && $_POST['preserve_name'] === '1';
    $result = muop_finalize_saved_bg_music_file($dest_path, $music_url, $orig_name, array(
        'orig_size'         => isset($_POST['orig_size']) ? (int) $_POST['orig_size'] : (int) $file['size'],
        'client_compressed' => !empty($_POST['client_compressed']) && $_POST['client_compressed'] === '1',
        'preserve_name'     => $preserve_name,
        'target_track_id'   => isset($_POST['target_track_id']) ? wp_unslash($_POST['target_track_id']) : '',
        'custom_title'      => isset($_POST['bg_music_title']) ? sanitize_text_field(wp_unslash(trim($_POST['bg_music_title']))) : '',
        'default_volume'    => isset($_POST['default_volume']) ? $_POST['default_volume'] : '',
    ));

    wp_send_json_success(array(
        'message'          => $preserve_name
            ? 'Đã nén gọn dung lượng bài nhạc thành công!'
            : 'Đã nén gọn và thêm bài nhạc mới vào danh sách!',
        'bgMusic'          => $result['bgMusic'],
        'trackId'          => $result['trackId'],
        'origSize'         => $result['origSize'],
        'finalSize'        => $result['finalSize'],
        'serverCompressed' => $result['serverCompressed'],
    ));
}

add_action('wp_ajax_muop_admin_upload_bg_music_chunk', 'muop_ajax_admin_upload_bg_music_chunk_handler');
function muop_ajax_admin_upload_bg_music_chunk_handler() {
    if (!muop_verify_ajax_nonce('muop_ajax_nonce', 'nonce')) {
        wp_send_json_error(array('message' => 'Phiên làm việc đã hết hạn. Vui lòng tải lại trang và thử lại!'));
    }
    if (!is_user_logged_in() || !muop_is_admin()) {
        wp_send_json_error(array('message' => 'Chỉ Quản trị viên (Admin) mới có quyền tải nhạc nền website!'));
    }

    $upload_id    = isset($_POST['upload_id']) ? preg_replace('/[^a-zA-Z0-9_-]/', '', wp_unslash($_POST['upload_id'])) : '';
    $chunk_index  = isset($_POST['chunk_index']) ? (int) $_POST['chunk_index'] : -1;
    $total_chunks = isset($_POST['total_chunks']) ? (int) $_POST['total_chunks'] : 0;

    if ($upload_id === '' || strlen($upload_id) > 64 || $chunk_index < 0 || $total_chunks <= 0 || $chunk_index >= $total_chunks) {
        wp_send_json_error(array('message' => 'Thông tin phân mảnh tải lên không hợp lệ!'));
    }
    if (empty($_FILES['chunk_file']) || !empty($_FILES['chunk_file']['error'])) {
        $err_code = isset($_FILES['chunk_file']['error']) ? (int) $_FILES['chunk_file']['error'] : -1;
        wp_send_json_error(array('message' => 'Lỗi nhận phân mảnh nhạc trên máy chủ (Mã lỗi: ' . $err_code . ').'));
    }

    $upload_dir = wp_upload_dir();
    if (!empty($upload_dir['error'])) {
        wp_send_json_error(array('message' => 'Không thể truy cập thư mục uploads!'));
    }

    $chunk_dir = $upload_dir['basedir'] . '/muop-bg-music/tmp_chunks';
    if (!is_dir($chunk_dir) && !wp_mkdir_p($chunk_dir)) {
        wp_send_json_error(array('message' => 'Không thể tạo thư mục tạm lưu phân mảnh nhạc!'));
    }

    if ($chunk_index === 0) {
        muop_bg_music_cleanup_stale_chunks($chunk_dir);
    }

    $part_path = $chunk_dir . '/' . $upload_id . '.part';
    $in_fp = @fopen($_FILES['chunk_file']['tmp_name'], 'rb');
    if (!$in_fp) {
        wp_send_json_error(array('message' => 'Không thể đọc dữ liệu phân mảnh tạm thời!'));
    }

    $mode = ($chunk_index === 0) ? 'wb' : 'ab';
    $out_fp = @fopen($part_path, $mode);
    if (!$out_fp) {
        @fclose($in_fp);
        wp_send_json_error(array('message' => 'Không thể ghi dữ liệu phân mảnh lên máy chủ!'));
    }

    while (!feof($in_fp)) {
        $buf = fread($in_fp, 1048576);
        if ($buf === false) break;
        fwrite($out_fp, $buf);
    }
    @fclose($in_fp);
    @fclose($out_fp);
    @unlink($_FILES['chunk_file']['tmp_name']);

    wp_send_json_success(array(
        'chunkIndex'    => $chunk_index,
        'receivedBytes' => (int) (@filesize($part_path) ?: 0),
    ));
}

add_action('wp_ajax_muop_admin_finalize_bg_music_chunk', 'muop_ajax_admin_finalize_bg_music_chunk_handler');
function muop_ajax_admin_finalize_bg_music_chunk_handler() {
    if (!muop_verify_ajax_nonce('muop_ajax_nonce', 'nonce')) {
        wp_send_json_error(array('message' => 'Phiên làm việc đã hết hạn. Vui lòng tải lại trang và thử lại!'));
    }
    if (!is_user_logged_in() || !muop_is_admin()) {
        wp_send_json_error(array('message' => 'Chỉ Quản trị viên (Admin) mới có quyền thay đổi nhạc nền website!'));
    }

    $upload_id = isset($_POST['upload_id']) ? preg_replace('/[^a-zA-Z0-9_-]/', '', wp_unslash($_POST['upload_id'])) : '';
    $orig_name = isset($_POST['orig_name']) ? sanitize_file_name(wp_unslash($_POST['orig_name'])) : 'bg_music.mp3';
    $ext       = strtolower(pathinfo($orig_name, PATHINFO_EXTENSION));
    $allowed_exts = array('mp3', 'wav', 'ogg', 'm4a', 'aac', 'flac', 'webm');
    if (!in_array($ext, $allowed_exts, true)) {
        $ext = 'mp3';
    }

    $upload_dir = wp_upload_dir();
    if (!empty($upload_dir['error'])) {
        wp_send_json_error(array('message' => 'Không thể truy cập thư mục uploads!'));
    }

    $music_dir = $upload_dir['basedir'] . '/muop-bg-music';
    $music_url = $upload_dir['baseurl'] . '/muop-bg-music';
    $part_path = $music_dir . '/tmp_chunks/' . $upload_id . '.part';

    if ($upload_id === '' || !file_exists($part_path) || filesize($part_path) <= 0) {
        wp_send_json_error(array('message' => 'Không tìm thấy dữ liệu file nhạc đã tải lên để hoàn tất!'));
    }

    $new_filename = 'bg_music_' . time() . '_' . wp_generate_password(6, false, false) . '.' . $ext;
    $dest_path    = $music_dir . '/' . $new_filename;
    if (!@rename($part_path, $dest_path)) {
        if (!@copy($part_path, $dest_path)) {
            @unlink($part_path);
            wp_send_json_error(array('message' => 'Không thể ghép và lưu file nhạc lên máy chủ!'));
        }
        @unlink($part_path);
    }

    $preserve_name = !empty($_POST['preserve_name']) && $_POST['preserve_name'] === '1';
    $result = muop_finalize_saved_bg_music_file($dest_path, $music_url, $orig_name, array(
        'orig_size'         => isset($_POST['orig_size']) ? (int) $_POST['orig_size'] : (int) (@filesize($dest_path) ?: 0),
        'client_compressed' => !empty($_POST['client_compressed']) && $_POST['client_compressed'] === '1',
        'preserve_name'     => $preserve_name,
        'target_track_id'   => isset($_POST['target_track_id']) ? wp_unslash($_POST['target_track_id']) : '',
        'custom_title'      => isset($_POST['bg_music_title']) ? sanitize_text_field(wp_unslash(trim($_POST['bg_music_title']))) : '',
        'default_volume'    => isset($_POST['default_volume']) ? $_POST['default_volume'] : '',
    ));

    wp_send_json_success(array(
        'message'          => $preserve_name
            ? 'Đã nén gọn dung lượng bài nhạc thành công!'
            : 'Đã tải lên, tối ưu dung lượng & thêm vào danh sách nhạc nền!',
        'bgMusic'          => $result['bgMusic'],
        'trackId'          => $result['trackId'],
        'origSize'         => $result['origSize'],
        'finalSize'        => $result['finalSize'],
        'serverCompressed' => $result['serverCompressed'],
    ));
}

add_action('wp_ajax_muop_admin_compress_existing_bg_music', 'muop_ajax_admin_compress_existing_bg_music_handler');
function muop_ajax_admin_compress_existing_bg_music_handler() {
    if (!muop_verify_ajax_nonce('muop_ajax_nonce', 'nonce')) {
        wp_send_json_error(array('message' => 'Phiên làm việc đã hết hạn. Vui lòng tải lại trang và thử lại!'));
    }
    if (!is_user_logged_in() || !muop_is_admin()) {
        wp_send_json_error(array('message' => 'Chỉ Quản trị viên (Admin) mới có quyền nén nhạc nền!'));
    }

    $track_id = isset($_POST['track_id']) ? sanitize_text_field(wp_unslash($_POST['track_id'])) : '';
    $tracks   = muop_get_bg_music_tracks();
    $target   = null;
    if ($track_id !== '') {
        foreach ($tracks as $t) {
            if ($t['id'] === $track_id) {
                $target = $t;
                break;
            }
        }
    } elseif (!empty($tracks)) {
        $target = $tracks[0];
    }

    $current_path = $target && !empty($target['path']) ? $target['path'] : (string) get_option('muop_site_bg_music_path', '');
    if ($current_path === '' || !file_exists($current_path)) {
        wp_send_json_error(array('message' => 'Không tìm thấy file bài nhạc trên máy chủ!'));
    }
    if (!function_exists('muop_is_ffmpeg_available') || !muop_is_ffmpeg_available()) {
        wp_send_json_error(array('message' => 'Máy chủ không có FFmpeg để nén trực tiếp!'));
    }

    $orig_size  = (int) (@filesize($current_path) ?: 0);
    $upload_dir = wp_upload_dir();
    $music_url  = $upload_dir['baseurl'] . '/muop-bg-music';
    $result     = muop_finalize_saved_bg_music_file($current_path, $music_url, basename($current_path), array(
        'orig_size'         => $orig_size,
        'client_compressed' => false,
        'preserve_name'     => true,
        'target_track_id'   => $target ? $target['id'] : '',
    ));

    wp_send_json_success(array(
        'message'          => $result['finalSize'] < $orig_size
            ? 'Đã nén gọn dung lượng bài nhạc trực tiếp trên máy chủ!'
            : 'Bài nhạc này đã ở mức dung lượng tối ưu sẵn rồi!',
        'bgMusic'          => $result['bgMusic'],
        'origSize'         => $orig_size,
        'finalSize'        => $result['finalSize'],
        'serverCompressed' => $result['serverCompressed'],
    ));
}

add_action('wp_ajax_muop_admin_set_bg_music_mode', 'muop_ajax_admin_set_bg_music_mode_handler');
function muop_ajax_admin_set_bg_music_mode_handler() {
    if (!muop_verify_ajax_nonce('muop_ajax_nonce', 'nonce')) {
        wp_send_json_error(array('message' => 'Phiên làm việc đã hết hạn. Vui lòng tải lại trang và thử lại!'));
    }
    if (!is_user_logged_in() || !muop_is_admin()) {
        wp_send_json_error(array('message' => 'Chỉ Quản trị viên (Admin) mới có quyền thay đổi chế độ phát nhạc!'));
    }

    $mode      = isset($_POST['play_mode']) ? sanitize_text_field(wp_unslash($_POST['play_mode'])) : '';
    $track_id  = isset($_POST['active_track_id']) ? sanitize_text_field(wp_unslash($_POST['active_track_id'])) : '';
    $tracks    = muop_get_bg_music_tracks();

    if ($mode !== '') {
        if (!in_array($mode, muop_get_bg_music_allowed_modes(), true)) {
            wp_send_json_error(array('message' => 'Chế độ phát nhạc không hợp lệ!'));
        }
        update_option('muop_site_bg_music_mode', $mode);
    }

    if ($track_id !== '') {
        $found = false;
        foreach ($tracks as $t) {
            if ($t['id'] === $track_id) {
                $found = true;
                break;
            }
        }
        if ($found) {
            update_option('muop_site_bg_music_active_id', $track_id);
            muop_sync_legacy_bg_music_options($tracks, $track_id);
        }
    }

    $mode_labels = array(
        'sequential_loop'         => 'Phát theo thứ tự tải lên & lặp vòng',
        'shuffle_continuous_loop' => 'Phát ngẫu nhiên nối tiếp không dừng',
        'shuffle_single_loop'     => 'Chọn ngẫu nhiên 1 bài & lặp lại',
        'single_loop'             => 'Phát cố định 1 bài duy nhất',
    );
    $cur_mode = muop_get_bg_music_play_mode();
    $msg = isset($mode_labels[$cur_mode]) ? ('Đã lưu chế độ phát: ' . $mode_labels[$cur_mode] . '!') : 'Đã cập nhật cấu hình phát nhạc!';

    wp_send_json_success(array(
        'message' => $msg,
        'bgMusic' => muop_get_site_bg_music(true),
    ));
}

add_action('wp_ajax_muop_admin_delete_bg_music', 'muop_ajax_admin_delete_bg_music_handler');
function muop_ajax_admin_delete_bg_music_handler() {
    if (!muop_verify_ajax_nonce('muop_ajax_nonce', 'nonce')) {
        wp_send_json_error(array('message' => 'Phiên làm việc đã hết hạn. Vui lòng tải lại trang và thử lại!'));
    }

    if (!is_user_logged_in() || !muop_is_admin()) {
        wp_send_json_error(array('message' => 'Chỉ Quản trị viên (Admin) mới có quyền xóa nhạc nền website!'));
    }

    $track_id = isset($_POST['track_id']) ? sanitize_text_field(wp_unslash($_POST['track_id'])) : '';
    $tracks   = muop_get_bg_music_tracks();
    if (empty($tracks)) {
        wp_send_json_error(array('message' => 'Danh sách nhạc nền hiện đang trống!'));
    }

    $active_id     = (string) get_option('muop_site_bg_music_active_id', '');
    $target_idx    = -1;
    $target_track  = null;

    if ($track_id !== '') {
        foreach ($tracks as $idx => $t) {
            if ($t['id'] === $track_id) {
                $target_idx   = $idx;
                $target_track = $t;
                break;
            }
        }
    } else {
        $target_idx   = 0;
        $target_track = $tracks[0];
    }

    if (!$target_track) {
        wp_send_json_error(array('message' => 'Không tìm thấy bài nhạc cần xóa!'));
    }

    muop_move_bg_music_track_to_trash($target_track, get_current_user_id());
    array_splice($tracks, $target_idx, 1);

    if ($active_id === $target_track['id']) {
        $active_id = !empty($tracks) ? $tracks[0]['id'] : '';
    }
    update_option('muop_bg_music_tracks', array_values($tracks));
    update_option('muop_site_bg_music_active_id', $active_id);
    muop_sync_legacy_bg_music_options($tracks, $active_id);

    wp_send_json_success(array(
        'message' => 'Đã chuyển "' . $target_track['name'] . '" vào Thùng rác (lưu giữ 15 ngày)!',
        'bgMusic' => muop_get_site_bg_music(true),
    ));
}

add_action('wp_ajax_muop_admin_restore_bg_music_trash', 'muop_ajax_admin_restore_bg_music_trash_handler');
function muop_ajax_admin_restore_bg_music_trash_handler() {
    if (!muop_verify_ajax_nonce('muop_ajax_nonce', 'nonce')) {
        wp_send_json_error(array('message' => 'Phiên làm việc đã hết hạn. Vui lòng tải lại trang và thử lại!'));
    }
    if (!is_user_logged_in() || !muop_is_admin()) {
        wp_send_json_error(array('message' => 'Chỉ Quản trị viên (Admin) mới có quyền khôi phục nhạc nền!'));
    }

    $trash_id = isset($_POST['trash_id']) ? (int) $_POST['trash_id'] : 0;
    if ($trash_id <= 0 || !function_exists('muop_trash_restore_item') || !muop_trash_restore_item($trash_id)) {
        wp_send_json_error(array('message' => 'Không thể khôi phục bài nhạc từ Thùng rác!'));
    }

    wp_send_json_success(array(
        'message' => 'Đã khôi phục bài nhạc trở lại danh sách phát!',
        'bgMusic' => muop_get_site_bg_music(true),
    ));
}

add_action('wp_ajax_muop_admin_purge_bg_music_trash', 'muop_ajax_admin_purge_bg_music_trash_handler');
function muop_ajax_admin_purge_bg_music_trash_handler() {
    if (!muop_verify_ajax_nonce('muop_ajax_nonce', 'nonce')) {
        wp_send_json_error(array('message' => 'Phiên làm việc đã hết hạn. Vui lòng tải lại trang và thử lại!'));
    }
    if (!is_user_logged_in() || !muop_is_admin()) {
        wp_send_json_error(array('message' => 'Chỉ Quản trị viên (Admin) mới có quyền xóa vĩnh viễn nhạc nền!'));
    }

    $trash_id = isset($_POST['trash_id']) ? sanitize_text_field(wp_unslash($_POST['trash_id'])) : '';
    if ($trash_id === 'all') {
        $items = muop_get_bg_music_trash_items();
        foreach ($items as $it) {
            if (function_exists('muop_trash_purge_item')) {
                muop_trash_purge_item($it['id']);
            }
        }
        $msg = 'Đã dọn sạch toàn bộ thùng rác nhạc nền!';
    } else {
        $tid = (int) $trash_id;
        if ($tid <= 0 || !function_exists('muop_trash_purge_item') || !muop_trash_purge_item($tid)) {
            wp_send_json_error(array('message' => 'Không thể xóa vĩnh viễn bài nhạc này!'));
        }
        $msg = 'Đã xóa vĩnh viễn bài nhạc khỏi thùng rác!';
    }

    wp_send_json_success(array(
        'message' => $msg,
        'bgMusic' => muop_get_site_bg_music(true),
    ));
}

add_action('wp_ajax_muop_admin_save_bg_music_volume', 'muop_ajax_admin_save_bg_music_volume_handler');
function muop_ajax_admin_save_bg_music_volume_handler() {
    if (!muop_verify_ajax_nonce('muop_ajax_nonce', 'nonce')) {
        wp_send_json_error(array('message' => 'Phiên làm việc đã hết hạn. Vui lòng tải lại trang và thử lại!'));
    }
    if (!is_user_logged_in() || !muop_is_admin()) {
        wp_send_json_error(array('message' => 'Chỉ Quản trị viên (Admin) mới có quyền chỉnh âm lượng nhạc nền website!'));
    }

    $vol = isset($_POST['volume']) ? max(0, min(100, (int) $_POST['volume'])) : 60;
    update_option('muop_site_bg_music_volume', $vol);
    update_option('muop_site_bg_music_vol_ver', (int) get_option('muop_site_bg_music_vol_ver', 1) + 1);

    wp_send_json_success(array(
        'message' => 'Đã cập nhật âm lượng phát trên web thành ' . $vol . '%!',
        'volume'  => $vol,
        'bgMusic' => muop_get_site_bg_music(true),
    ));
}

/**
 * Lấy cấu hình Chữ Chạy Trang Chủ (Admin có thể sửa bất cứ lúc nào).
 */
function muop_get_home_marquee_settings() {
    $enabled = get_option('muop_home_marquee_enabled', '1');
    $text    = (string) get_option('muop_home_marquee_text', 'Chúc các bạn có một mùa Giáng Sinh an lành và vui vẻ');
    $sep     = (string) get_option('muop_home_marquee_sep', '❄️ 🎄 ✨');
    $speed   = (int) get_option('muop_home_marquee_speed', 16);
    if ($speed < 6 || $speed > 40) {
        $speed = 16;
    }
    if (trim($text) === '' && get_option('muop_home_marquee_text', null) === null) {
        $text = 'Chúc các bạn có một mùa Giáng Sinh an lành và vui vẻ';
    }
    return array(
        'enabled' => ($enabled === '1' || $enabled === 1 || $enabled === true),
        'text'    => $text,
        'sep'     => $sep,
        'speed'   => $speed,
    );
}

/**
 * Trả về HTML icon hộp quà Giáng Sinh sắc nét dùng cho tiêu đề các mục truyện.
 */
function muop_christmas_gift_icon() {
    if (function_exists('muop_get_seasonal_section_icon')) {
        return muop_get_seasonal_section_icon();
    }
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
}

add_action('wp_ajax_muop_admin_save_home_marquee', 'muop_ajax_admin_save_home_marquee_handler');
function muop_ajax_admin_save_home_marquee_handler() {
    if (!muop_verify_ajax_nonce('muop_ajax_nonce', 'nonce')) {
        wp_send_json_error(array('message' => 'Phiên làm việc đã hết hạn. Vui lòng tải lại trang và thử lại!'));
    }
    if (!is_user_logged_in() || !muop_is_admin()) {
        wp_send_json_error(array('message' => 'Chỉ Quản trị viên (Admin) mới có quyền chỉnh sửa chữ chạy trang chủ!'));
    }

    $enabled = !empty($_POST['enabled']) && $_POST['enabled'] === '1' ? '1' : '0';
    $text    = isset($_POST['text']) ? sanitize_text_field(wp_unslash(trim($_POST['text']))) : '';
    $sep     = isset($_POST['sep']) ? sanitize_text_field(wp_unslash(trim($_POST['sep']))) : '❄️ 🎄 ✨';
    $speed   = isset($_POST['speed']) ? max(6, min(40, (int) $_POST['speed'])) : 16;

    if ($enabled === '1' && $text === '') {
        wp_send_json_error(array('message' => 'Vui lòng nhập nội dung chữ chạy muốn hiển thị!'));
    }

    update_option('muop_home_marquee_enabled', $enabled);
    update_option('muop_home_marquee_text', $text);
    update_option('muop_home_marquee_sep', $sep);
    update_option('muop_home_marquee_speed', $speed);

    wp_send_json_success(array(
        'message' => 'Đã lưu thay đổi khung chữ chạy trang chủ thành công!',
        'marquee' => muop_get_home_marquee_settings(),
    ));
}

function muop_render_admin_home_marquee_panel() {
    if (!is_user_logged_in() || !muop_is_admin()) {
        return;
    }
    $m = muop_get_home_marquee_settings();
    ?>
    <div class="muop-bg-music-panel" id="muopHomeMarqueeAdminPanel" style="width: 100%; max-width: 100%;">
        <div class="muop-bg-music-header">
            <div class="muop-bg-music-icon" style="background: linear-gradient(135deg, #dcfce7, #bbf7d0); color: #15803d;">
                <i class="fa-solid fa-bullhorn"></i>
            </div>
            <div>
                <h3 class="muop-bg-music-title">Khung Chữ Chạy Trang Chủ (Chỉ Quản Trị Viên)</h3>
                <p class="muop-bg-music-subtitle">
                    Chỉnh sửa nội dung chữ chạy, icon ngăn cách, tốc độ chạy hoặc bật/tắt khung thông báo đầu trang chủ bất cứ lúc nào.
                </p>
            </div>
        </div>

        <div id="muopMarqueeAdminAlert" class="muop-bg-music-alert" style="display: none;"></div>

        <!-- Xem trước trực tiếp -->
        <div class="welcome-banner welcome-christmas-marquee" id="muopMarqueeAdminPreview" style="margin-bottom: 18px; <?php echo $m['enabled'] ? '' : 'opacity:0.45;'; ?>">
            <span class="christmas-marquee-badge" aria-hidden="true">
                <i class="fa-regular fa-snowflake"></i>
            </span>
            <div class="christmas-marquee-viewport">
                <div class="christmas-marquee-track" id="muopMarqueePreviewTrack" style="animation-duration: <?php echo (int) $m['speed']; ?>s;">
                    <span class="christmas-marquee-text js-mq-prev-text"><?php echo esc_html($m['text']); ?></span>
                    <span class="christmas-marquee-sep js-mq-prev-sep" aria-hidden="true"><?php echo esc_html($m['sep']); ?></span>
                    <span class="christmas-marquee-text js-mq-prev-text" aria-hidden="true"><?php echo esc_html($m['text']); ?></span>
                    <span class="christmas-marquee-sep js-mq-prev-sep" aria-hidden="true"><?php echo esc_html($m['sep']); ?></span>
                </div>
            </div>
        </div>

        <form id="muopHomeMarqueeAdminForm">
            <div class="form-group" style="margin-bottom: 14px;">
                <label class="form-label" style="display: inline-flex; align-items: center; gap: 8px; cursor: pointer; font-weight: 700;">
                    <input type="checkbox" id="muopMarqueeEnabledInput" name="enabled" value="1" <?php checked($m['enabled']); ?> />
                    <span>Hiển thị khung chữ chạy ở đầu trang chủ</span>
                </label>
            </div>

            <div class="form-group" style="margin-bottom: 14px;">
                <label class="form-label" style="font-weight: 600;">Nội dung chữ chạy <span style="color: #dc2626;">*</span></label>
                <input type="text" id="muopMarqueeTextInput" name="text" class="form-input" value="<?php echo esc_attr($m['text']); ?>" placeholder="VD: Chúc các bạn có một mùa Giáng Sinh an lành và vui vẻ" style="width: 100%;" />
            </div>

            <div class="muop-bg-music-form-grid" style="margin-bottom: 16px;">
                <div class="form-group" style="margin-bottom: 0;">
                    <label class="form-label" style="font-weight: 600;">Icon / Emoji ngăn cách (tùy chọn)</label>
                    <input type="text" id="muopMarqueeSepInput" name="sep" class="form-input" value="<?php echo esc_attr($m['sep']); ?>" placeholder="VD: ❄️ 🎄 ✨" />
                </div>
                <div class="form-group" style="margin-bottom: 0;">
                    <label class="form-label" style="font-weight: 600;">Tốc độ chạy</label>
                    <select id="muopMarqueeSpeedInput" name="speed" class="form-input">
                        <option value="10" <?php selected($m['speed'], 10); ?>>Nhanh (10 giây)</option>
                        <option value="16" <?php selected($m['speed'], 16); ?>>Vừa phải (16 giây)</option>
                        <option value="24" <?php selected($m['speed'], 24); ?>>Chậm dịu (24 giây)</option>
                    </select>
                </div>
            </div>

            <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px;">
                <button type="button" class="btn btn-secondary" id="muopMarqueeResetBtn">
                    <i class="fa-solid fa-rotate-left"></i> Khôi phục lời chúc Giáng Sinh
                </button>
                <button type="submit" class="btn btn-primary" id="muopMarqueeSaveBtn">
                    <i class="fa-solid fa-floppy-disk"></i> Lưu Chữ Chạy Trang Chủ
                </button>
            </div>
        </form>
    </div>
    <?php
}

/**
 * Render nút nhạc nền nhỏ gọn nằm cạnh thanh tìm kiếm (Desktop & Mobile) — không hiện tên bài hát.
 */
function muop_render_header_bg_music_control($scope = 'desktop') {
    $bg_music = function_exists('muop_get_site_bg_music') ? muop_get_site_bg_music() : null;
    if (empty($bg_music['tracks'])) {
        return;
    }
    $vol = isset($bg_music['volume']) ? (int) $bg_music['volume'] : 60;
    $vol_icon = $vol === 0 ? 'fa-volume-xmark' : ($vol <= 50 ? 'fa-volume-low' : 'fa-volume-high');
    ?>
    <div class="muop-hm-widget" data-scope="<?php echo esc_attr($scope); ?>">
        <button type="button" class="muop-hm-popover-btn muop-hm-round-btn" title="Nhạc nền — Nhấn để chỉnh âm lượng hoặc tắt" aria-label="Nhạc nền: nhấn để chỉnh âm lượng hoặc tắt" aria-expanded="false">
            <span class="muop-hm-disc"><i class="fa-solid fa-music"></i></span>
        </button>
        <div class="muop-hm-popover" aria-hidden="true">
            <div class="muop-hm-popover-head">
                <span><i class="fa-solid fa-sliders"></i> Âm lượng</span>
                <strong class="muop-hm-popover-pct"><?php echo $vol; ?>%</strong>
            </div>
            <div class="muop-hm-popover-row">
                <button type="button" class="muop-hm-mute-btn" title="Tắt / Bật tiếng" aria-label="Tắt hoặc bật tiếng">
                    <i class="fa-solid <?php echo esc_attr($vol_icon); ?>"></i>
                </button>
                <input type="range" class="muop-hm-vol-slider" min="0" max="100" step="1" value="<?php echo $vol; ?>" style="--vol-pct: <?php echo $vol; ?>%;" aria-label="Âm lượng nhạc nền" />
            </div>
            <button type="button" class="muop-hm-power-btn" title="Bật / Tắt phát nhạc trên máy này">
                <i class="fa-solid fa-power-off"></i> <span>Tắt</span>
            </button>
        </div>
    </div>
    <?php
}

/**
 * Render giao diện quản lý Nhạc Nền Website đa bài hát (chỉ dành cho Admin).
 */
function muop_render_admin_bg_music_panel() {
    if (!is_user_logged_in() || !muop_is_admin()) {
        return;
    }
    $music_state  = muop_get_site_bg_music(true);
    $tracks       = $music_state && !empty($music_state['tracks']) ? $music_state['tracks'] : array();
    $trash_items  = $music_state && !empty($music_state['trash_items']) ? $music_state['trash_items'] : array();
    $play_mode    = $music_state ? $music_state['play_mode'] : muop_get_bg_music_play_mode();
    $active_id    = $music_state ? $music_state['active_track_id'] : '';
    $default_vol  = $music_state ? (int) $music_state['volume'] : max(0, min(100, (int) get_option('muop_site_bg_music_volume', 60)));
    $vol_icon     = $default_vol === 0 ? 'fa-volume-xmark' : ($default_vol <= 50 ? 'fa-volume-low' : 'fa-volume-high');
    $has_tracks   = !empty($tracks);
    ?>
    <div class="muop-bg-music-panel" data-initial-state="<?php echo esc_attr(wp_json_encode($music_state)); ?>">
        <div class="muop-bg-music-header">
            <div class="muop-bg-music-icon">
                <i class="fa-solid fa-music"></i>
            </div>
            <div>
                <h3 class="muop-bg-music-title">Nhạc Nền Website — Danh Sách Nhiều Bài (Chỉ Quản Trị Viên)</h3>
                <p class="muop-bg-music-subtitle">
                    Tải lên nhiều bài nhạc (tự động nén gọn dung lượng), chọn chế độ phát theo thứ tự / ngẫu nhiên / 1 bài cố định. Bài nhạc khi xóa sẽ được chuyển vào Thùng rác lưu 15 ngày.
                </p>
            </div>
        </div>

        <div class="muop-bg-music-alert" style="display: none;"></div>

        <div class="muop-bg-music-progress" style="display: none;">
            <div class="muop-bg-music-progress-top">
                <span class="muop-bg-music-progress-text">Đang xử lý...</span>
                <span class="muop-bg-music-progress-pct">0%</span>
            </div>
            <div class="muop-bg-music-progress-track">
                <div class="muop-bg-music-progress-fill" style="width: 0%;"></div>
            </div>
        </div>

        <!-- Khối Điều Khiển Âm Lượng & Nghe Thử -->
        <div class="muop-bg-music-current-box">
            <div class="muop-bg-music-admin-pill-row" style="margin-top: 0; justify-content: space-between;">
                <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                    <audio class="muop-bg-music-preview-audio" preload="metadata" loop src="<?php echo $has_tracks ? esc_url($music_state['url']) : ''; ?>" style="display:none;"></audio>
                    <div class="muop-bg-music-pill muop-bg-music-admin-pill <?php echo $has_tracks ? '' : 'is-idle'; ?>">
                        <button type="button" class="muop-bg-music-toggle-btn muop-bg-music-admin-play-btn" title="Phát / Tạm dừng nghe thử" <?php echo $has_tracks ? '' : 'disabled'; ?>>
                            <span class="muop-bg-music-disc"><i class="fa-solid fa-music"></i></span>
                            <span class="muop-bg-music-label"><?php echo $has_tracks ? esc_html($music_state['name']) : 'Âm lượng phát trên web'; ?></span>
                            <?php if ($has_tracks) : ?>
                                <span class="muop-bg-music-state-icon"><i class="fa-solid fa-play"></i></span>
                            <?php endif; ?>
                        </button>
                        <span class="muop-bg-music-divider" aria-hidden="true"></span>
                        <div class="muop-bg-music-vol-wrap">
                            <button type="button" class="muop-bg-music-mute-btn muop-bg-music-admin-vol-mute" title="Tắt / Bật tiếng" aria-label="Tắt hoặc bật tiếng">
                                <i class="fa-solid <?php echo esc_attr($vol_icon); ?>"></i>
                            </button>
                            <input type="range" class="muop-bg-music-vol-slider muop-bg-music-admin-vol-slider" min="0" max="100" step="1" value="<?php echo $default_vol; ?>" style="--vol-pct: <?php echo $default_vol; ?>%;" aria-label="Âm lượng phát nhạc nền trên web" />
                            <span class="muop-bg-music-vol-pct muop-bg-music-admin-vol-pct"><?php echo $default_vol; ?>%</span>
                        </div>
                    </div>
                    <button type="button" class="btn btn-primary btn-save-bg-music-volume">
                        <i class="fa-solid fa-check"></i> Lưu Âm Lượng Web
                    </button>
                </div>
                <span class="muop-bg-music-count-pill">
                    <i class="fa-solid fa-list-music"></i> <strong class="js-bgm-total-count"><?php echo count($tracks); ?></strong> bài nhạc đang có
                </span>
            </div>

            <!-- Bộ chọn 4 Chế Độ Phát Nhạc -->
            <div class="muop-bgm-modes-section">
                <div class="muop-bgm-section-label">
                    <i class="fa-solid fa-repeat"></i> Chế độ phát nhạc trên web chính
                </div>
                <div class="muop-bgm-modes-grid">
                    <button type="button" class="muop-bgm-mode-card <?php echo $play_mode === 'sequential_loop' ? 'is-active' : ''; ?>" data-mode="sequential_loop">
                        <span class="muop-bgm-mode-ico"><i class="fa-solid fa-list-ol"></i></span>
                        <span class="muop-bgm-mode-info">
                            <strong>Thứ tự &amp; Lặp vòng</strong>
                            <small>Phát lần lượt từ bài #1 đến hết rồi quay lại từ đầu</small>
                        </span>
                    </button>
                    <button type="button" class="muop-bgm-mode-card <?php echo $play_mode === 'shuffle_continuous_loop' ? 'is-active' : ''; ?>" data-mode="shuffle_continuous_loop">
                        <span class="muop-bgm-mode-ico"><i class="fa-solid fa-shuffle"></i></span>
                        <span class="muop-bgm-mode-info">
                            <strong>Ngẫu nhiên nối tiếp</strong>
                            <small>Phát ngẫu nhiên các bài liên tục không dừng</small>
                        </span>
                    </button>
                    <button type="button" class="muop-bgm-mode-card <?php echo $play_mode === 'shuffle_single_loop' ? 'is-active' : ''; ?>" data-mode="shuffle_single_loop">
                        <span class="muop-bgm-mode-ico"><i class="fa-solid fa-dice"></i></span>
                        <span class="muop-bgm-mode-info">
                            <strong>Ngẫu nhiên &amp; Lặp 1 bài</strong>
                            <small>Chọn ngẫu nhiên 1 bài và phát lặp đi lặp lại bài đó</small>
                        </span>
                    </button>
                    <button type="button" class="muop-bgm-mode-card <?php echo $play_mode === 'single_loop' ? 'is-active' : ''; ?>" data-mode="single_loop">
                        <span class="muop-bgm-mode-ico"><i class="fa-solid fa-1"></i></span>
                        <span class="muop-bgm-mode-info">
                            <strong>Chọn 1 bài duy nhất</strong>
                            <small>Chỉ phát lặp đi lặp lại bài nhạc đã chọn bên dưới</small>
                        </span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Form Tải Lên Nhiều Bài Nhạc -->
        <form class="muop-bg-music-upload-form" style="margin-bottom: 18px;">
            <div class="muop-bg-music-form-grid">
                <div class="form-group" style="margin-bottom: 0;">
                    <label class="form-label">Tên hiển thị (dùng khi chọn 1 file, tùy chọn)</label>
                    <input type="text" name="bg_music_title" class="form-input" placeholder="VD: Nhạc Giáng Sinh Nhẹ Nhàng..." />
                </div>
                <div class="form-group" style="margin-bottom: 0;">
                    <label class="form-label">Chọn 1 hoặc nhiều file nhạc (MP3, WAV, OGG, M4A...) <span style="color: #dc2626;">*</span></label>
                    <input type="file" name="bg_music_file" class="form-input muop-bg-music-file-input" accept=".mp3,.wav,.ogg,.m4a,.aac,.flac,.webm,audio/*" multiple required />
                </div>
            </div>
            <div class="muop-bg-music-form-actions">
                <span class="muop-bg-music-note">
                    <i class="fa-solid fa-bolt" style="color: #f59e0b;"></i> Mỗi bài tải lên đều được nén gọn dung lượng &amp; thêm vào danh sách phát (không xóa nhạc cũ).
                </span>
                <button type="submit" class="btn btn-primary btn-upload-bg-music">
                    <i class="fa-solid fa-cloud-arrow-up"></i> Nén Nhanh &amp; Thêm Vào Danh Sách
                </button>
            </div>
        </form>

        <!-- Danh Sách Bài Nhạc Đã Tải Lên -->
        <div class="muop-bgm-list-wrap">
            <div class="muop-bgm-list-head">
                <strong><i class="fa-solid fa-compact-disc"></i> Danh Sách Nhạc Nền (<span class="js-bgm-total-count"><?php echo count($tracks); ?></span>)</strong>
                <small>Xem dung lượng, ngày tải lên, chọn bài cố định, nén gọn hoặc xóa vào Thùng rác</small>
            </div>
            <div class="muop-bgm-track-list js-bgm-track-list">
                <?php if (empty($tracks)) : ?>
                    <div class="muop-bg-music-empty">
                        <i class="fa-solid fa-volume-xmark"></i>
                        <span>Chưa có bài nhạc nào trong danh sách. Hãy chọn file nhạc phía trên để tải lên!</span>
                    </div>
                <?php else : ?>
                    <?php foreach ($tracks as $idx => $t) :
                        $is_selected_single = ($t['id'] === $active_id);
                    ?>
                        <div class="muop-bgm-track-item <?php echo $is_selected_single ? 'is-selected-single' : ''; ?>" data-track-id="<?php echo esc_attr($t['id']); ?>" data-track-url="<?php echo esc_url($t['url']); ?>" data-track-name="<?php echo esc_attr($t['name']); ?>" data-track-size="<?php echo (int) $t['size']; ?>">
                            <div class="muop-bgm-track-main">
                                <span class="muop-bgm-track-num">#<?php echo ($idx + 1); ?></span>
                                <div class="muop-bgm-track-meta">
                                    <div class="muop-bgm-track-title-row">
                                        <strong><?php echo esc_html($t['name']); ?></strong>
                                        <?php if ($is_selected_single) : ?>
                                            <span class="muop-bgm-track-badge"><i class="fa-solid fa-check"></i> Bài đang chọn</span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="muop-bgm-track-sub">
                                        <span><i class="fa-solid fa-hard-drive"></i> <?php echo esc_html($t['size_formatted']); ?></span>
                                        <span><i class="fa-regular fa-clock"></i> Tải lên: <?php echo esc_html($t['uploaded_at']); ?></span>
                                    </div>
                                </div>
                            </div>
                            <div class="muop-bgm-track-actions">
                                <button type="button" class="btn btn-outline btn-xs js-bgm-preview-track" title="Nghe thử bài này">
                                    <i class="fa-solid fa-play"></i> <span>Nghe</span>
                                </button>
                                <button type="button" class="btn btn-outline btn-xs js-bgm-select-single" title="Chọn bài này làm bài phát duy nhất">
                                    <i class="fa-solid fa-circle-dot"></i> <?php echo $is_selected_single ? 'Đang chọn' : 'Chọn phát'; ?>
                                </button>
                                <button type="button" class="btn btn-secondary btn-xs js-bgm-compress-track" title="Nén gọn dung lượng bài này">
                                    <i class="fa-solid fa-file-zipper"></i> Nén
                                </button>
                                <button type="button" class="btn btn-danger btn-xs js-bgm-delete-track" title="Chuyển vào Thùng rác">
                                    <i class="fa-solid fa-trash-can"></i> Xóa
                                </button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

        <!-- Thùng Rác Nhạc Nền -->
        <div class="muop-bgm-trash-wrap">
            <div class="muop-bgm-list-head">
                <strong><i class="fa-solid fa-trash-arrow-up"></i> Thùng Rác Nhạc Nền (<span class="js-bgm-trash-count"><?php echo count($trash_items); ?></span>)</strong>
                <div style="display: flex; align-items: center; gap: 8px;">
                    <small>Tự xóa vĩnh viễn sau 15 ngày</small>
                    <?php if (!empty($trash_items)) : ?>
                        <button type="button" class="btn btn-danger btn-xs js-bgm-purge-all-trash">
                            <i class="fa-solid fa-broom"></i> Dọn sạch
                        </button>
                    <?php endif; ?>
                </div>
            </div>
            <div class="muop-bgm-trash-list js-bgm-trash-list">
                <?php if (empty($trash_items)) : ?>
                    <div class="muop-bgm-trash-empty">Thùng rác nhạc nền đang trống.</div>
                <?php else : ?>
                    <?php foreach ($trash_items as $tr) : ?>
                        <div class="muop-bgm-track-item is-trashed" data-trash-id="<?php echo (int) $tr['id']; ?>">
                            <div class="muop-bgm-track-main">
                                <span class="muop-bgm-track-num is-trash"><i class="fa-solid fa-trash-can"></i></span>
                                <div class="muop-bgm-track-meta">
                                    <div class="muop-bgm-track-title-row">
                                        <strong><?php echo esc_html($tr['name']); ?></strong>
                                    </div>
                                    <div class="muop-bgm-track-sub">
                                        <span><i class="fa-solid fa-hard-drive"></i> <?php echo esc_html($tr['size_formatted']); ?></span>
                                        <?php if (!empty($tr['uploaded_at'])) : ?>
                                            <span><i class="fa-regular fa-calendar"></i> Tải lên: <?php echo esc_html($tr['uploaded_at']); ?></span>
                                        <?php endif; ?>
                                        <span><i class="fa-regular fa-hourglass-half"></i> Còn <?php echo (int) $tr['days_left']; ?> ngày</span>
                                    </div>
                                </div>
                            </div>
                            <div class="muop-bgm-track-actions">
                                <button type="button" class="btn btn-primary btn-xs js-bgm-restore-trash">
                                    <i class="fa-solid fa-rotate-left"></i> Khôi phục
                                </button>
                                <button type="button" class="btn btn-danger btn-xs js-bgm-purge-trash">
                                    <i class="fa-solid fa-xmark"></i> Xóa hẳn
                                </button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <?php
}
