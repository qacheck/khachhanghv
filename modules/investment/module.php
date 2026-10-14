<?php
/**
 * Module "Đầu tư" - chuyển từ shortcode Unyson, logic nằm trong class-investment-module.php.
 * Trang: page template investment.php (file ở thư mục gốc theme).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/class-investment-module.php';

return new HV_Investment_Module( 'investment', [
	'title'         => 'Đầu tư',
	'template_file' => 'investment.php',
	'assets'        => [ // CSS/JS, xem Shortcode_Module::enqueue_assets()
		'version'      => '0.1',
		'css_template' => 'advert-family.css',
	],
] );
