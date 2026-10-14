<?php if (!defined('FW')) die('Forbidden');

/**
 * Shortcode [econstruction] của page builder => chuyển cho module modules/econstruction (xem inc/modules/class-shortcode-adapter.php).
 * Giữ lại để các trang đã dựng bằng page builder vẫn hiển thị và sửa được.
 */
require_once THEME_DIR . '/inc/modules/class-shortcode-adapter.php';

class FW_Shortcode_Econstruction extends HV_Shortcode_Adapter {}
