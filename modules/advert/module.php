<?php
/**
 * Module "Kinh doanh" - chuyển từ shortcode Unyson, logic nằm trong class-advert-module.php.
 * Trang: chọn page template "Kinh doanh" (advert.php, template ảo do Registry khai báo).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/class-advert-module.php';

return new HV_Advert_Module( 'advert', [
	'title'         => 'Kinh doanh',
	'template_file' => 'advert.php',
	'assets'        => [ // CSS/JS, xem View_Module::enqueue_assets()
		'version'      => '0.1',
		'css_template' => 'advert-family.css',
	],
	'caps_read_first' => true, // ô "Chỉ xem" đứng trước (như template cũ)
	'sub_term_global' => 'current_version', // mục con hiện trên tiêu đề trang
] );
