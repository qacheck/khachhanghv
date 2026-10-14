<?php
/**
 * Module "Khách Sạn" - chuyển từ shortcode Unyson, logic nằm trong class-hotel-module.php.
 * Trang: page template hotel.php (file ở thư mục gốc theme).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/class-hotel-module.php';

return new HV_Hotel_Module( 'hotel', [
	'title'         => 'Khách Sạn',
	'template_file' => 'hotel.php',
	'assets'        => [ // CSS/JS, xem Shortcode_Module::enqueue_assets()
		'version'      => '0.1',
		'css_template' => 'advisory-family.css',
	],
] );
