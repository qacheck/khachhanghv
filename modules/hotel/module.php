<?php
/**
 * Module "Khách Sạn" - chuyển từ shortcode Unyson, logic nằm trong class-hotel-module.php.
 * Trang: chọn page template "Khách Sạn" (hotel.php, template ảo do Registry khai báo).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/class-hotel-module.php';

return new HV_Hotel_Module( 'hotel', [
	'title'         => 'Khách Sạn',
	'template_file' => 'hotel.php',
	'assets'        => [ // CSS/JS, xem View_Module::enqueue_assets()
		'version'      => '0.1',
		'css_template' => 'advisory-family.css',
	],
	'sub_term_global' => 'current_hotel_project', // mục con hiện trên tiêu đề trang
] );
