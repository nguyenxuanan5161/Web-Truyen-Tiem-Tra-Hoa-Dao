<?php
/**
 * Helper lưu file tải lên an toàn vào thư mục đích của theme.
 */
if (!defined('ABSPATH')) {
    exit;
}

if (!function_exists('muop_store_uploaded_file')) {
    function muop_store_uploaded_file($tmp_path, $dest_path) {
        if (empty($tmp_path) || empty($dest_path)) {
            return false;
        }
        if (function_exists('is_uploaded_file') && @is_uploaded_file($tmp_path)) {
            if (@move_uploaded_file($tmp_path, $dest_path)) {
                return true;
            }
        }
        if (@file_exists($tmp_path) && @copy($tmp_path, $dest_path)) {
            @unlink($tmp_path);
            return true;
        }
        return false;
    }
}
