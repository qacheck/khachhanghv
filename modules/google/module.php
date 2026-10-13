<?php
/**
 * Module "Google" - chuyển từ shortcode Unyson, logic nằm trong class-google-module.php.
 * Trang: page template google.php (file ở thư mục gốc theme).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/class-google-module.php';

return new HV_Google_Module( 'google', [
	'title'         => 'Google',
	'template_file' => 'google.php',
] );
