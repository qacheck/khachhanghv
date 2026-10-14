<?php
/**
 * Module "Tuyển dụng" - chuyển từ shortcode Unyson, logic nằm trong class-recruitment-module.php.
 * Trang: chọn page template "Tuyển dụng" (recruitment.php, template ảo do Registry khai báo).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/class-recruitment-module.php';

return new HV_Recruitment_Module( 'recruitment', [
	'title'         => 'Tuyển dụng',
	'template_file' => 'recruitment.php',
	'assets'        => [ // CSS/JS, xem View_Module::enqueue_assets()
		'version'      => '1.1',
		'css_template' => 'business-family.css',
		'js_template'  => 'business-family.js',
	],
] );
