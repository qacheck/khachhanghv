<?php
/**
 * Module "Bộ thương hiệu" - chuyển từ shortcode Unyson, logic nằm trong class-branding-module.php.
 * Trang: page template branding.php (file ở thư mục gốc theme).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/class-branding-module.php';

return new HV_Branding_Module( 'branding', [
	'title'         => 'Bộ thương hiệu',
	'template_file' => 'branding.php',
] );
