<?php if (!defined('FW')) die('Forbidden');

/**
 * Shortcode [mconstruction] của page builder => chuyển cho module modules/mconstruction (xem inc/modules/class-shortcode-adapter.php).
 * Giữ lại để các trang đã dựng bằng page builder vẫn hiển thị và sửa được.
 */
require_once THEME_DIR . '/inc/modules/class-shortcode-adapter.php';

class FW_Shortcode_Mconstruction extends HV_Shortcode_Adapter {}
