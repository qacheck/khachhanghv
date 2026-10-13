<?php
/**
 * Module "Thuế" - chuyển từ shortcode Unyson, logic nằm trong class-taxation-module.php.
 * Trang: page template taxation.php (file ở thư mục gốc theme).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/class-taxation-module.php';

return new HV_Taxation_Module( 'taxation', [
	'title'         => 'Thuế',
	'template_file' => 'taxation.php',
] );
