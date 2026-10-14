<?php if (!defined('FW')) die('Forbidden');

/**
 * Shortcode [documents] của page builder => chuyển cho module modules/documents (xem inc/modules/class-shortcode-adapter.php).
 * Giữ lại để các trang đã dựng bằng page builder vẫn hiển thị và sửa được.
 */
require_once THEME_DIR . '/inc/modules/class-shortcode-adapter.php';

class FW_Shortcode_Documents extends HV_Shortcode_Adapter {}
