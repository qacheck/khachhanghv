<?php
/**
 * Module "Facebook" - chuyển từ shortcode Unyson, logic nằm trong class-facebook-module.php.
 * Trang: page template facebook.php (file ở thư mục gốc theme).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/class-facebook-module.php';

return new HV_Facebook_Module( 'facebook', [
	'title'         => 'Facebook',
	'template_file' => 'facebook.php',
] );
