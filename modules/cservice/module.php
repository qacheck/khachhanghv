<?php
/**
 * Module "CSKH" - chuyển từ shortcode Unyson, logic nằm trong class-cservice-module.php.
 * Trang: page template cservice.php (file ở thư mục gốc theme).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/class-cservice-module.php';

return new HV_Cservice_Module( 'cservice', [
	'title'         => 'CSKH',
	'template_file' => 'cservice.php',
] );
