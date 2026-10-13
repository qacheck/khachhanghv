<?php
/**
 * Module "Kinh doanh" - chuyển từ shortcode Unyson, logic nằm trong class-advert-module.php.
 * Trang: page template advert.php (file ở thư mục gốc theme).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/class-advert-module.php';

return new HV_Advert_Module( 'advert', [
	'title'         => 'Kinh doanh',
	'template_file' => 'advert.php',
	'assets'        => [ // CSS/JS, xem Shortcode_Module::enqueue_assets()
		'version'      => '0.1',
		'css_template' => 'advert-family.css',
	],
] );
