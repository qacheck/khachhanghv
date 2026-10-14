<?php if (!defined('FW')) die('Forbidden');

/**
 * Shortcode [design] của page builder => chuyển cho module modules/design (xem inc/modules/class-shortcode-adapter.php).
 * Giữ lại để các trang đã dựng bằng page builder vẫn hiển thị và sửa được.
 */
require_once THEME_DIR . '/inc/modules/class-shortcode-adapter.php';

class FW_Shortcode_Design extends HV_Shortcode_Adapter {}
