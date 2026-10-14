<?php
/**
 * Module "Đầu tư" - chuyển từ shortcode Unyson, logic nằm trong class-investment-module.php.
 * Trang: chọn page template "Đầu tư" (investment.php, template ảo do Registry khai báo).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/class-investment-module.php';

return new HV_Investment_Module( 'investment', [
	'title'         => 'Đầu tư',
	'template_file' => 'investment.php',
	'assets'        => [ // CSS/JS, xem View_Module::enqueue_assets()
		'version'      => '0.1',
		'css_template' => 'advert-family.css',
	],
	'sub_term_global' => 'current_investor', // mục con hiện trên tiêu đề trang
] );
