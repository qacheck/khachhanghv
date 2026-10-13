<?php
/**
 * Module "Tiktok" - chuyển từ shortcode Unyson, logic nằm trong class-tiktok-module.php.
 * Trang: page template tiktok.php (file ở thư mục gốc theme).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/class-tiktok-module.php';

return new HV_Tiktok_Module( 'tiktok', [
	'title'         => 'Tiktok',
	'template_file' => 'tiktok.php',
] );
