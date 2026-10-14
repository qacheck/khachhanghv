<?php
/**
 * Module "Dữ liệu" - chuyển từ shortcode Unyson, logic nằm trong class-data-module.php.
 * Trang: chọn page template "Dữ liệu" (data.php, template ảo do Registry khai báo).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/class-data-module.php';

return new HV_Data_Module( 'data', [
	'title'         => 'Dữ liệu',
	'template_file' => 'data.php',
	'assets'        => [ // CSS/JS, xem View_Module::enqueue_assets()
		'version'      => '1.0',
		'css_template' => 'branding-family.css',
	],
] );
