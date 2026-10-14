<?php
/**
 * Module "SPEC Nội thất" - chuyển từ shortcode Unyson, logic nằm trong class-ispec-module.php.
 * Trang: chọn page template "SPEC Nội thất" (ispec.php, template ảo do Registry khai báo).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/class-ispec-module.php';

return new HV_Ispec_Module( 'ispec', [
	'title'         => 'SPEC Nội thất',
	'template_file' => 'ispec.php',
	'assets'        => [ // CSS/JS, xem View_Module::enqueue_assets()
		'version'      => '0.10',
		'js_version'   => '0.11',
		'css_template' => 'abi-family.css',
	],
	'sub_term_global' => 'current_istyle', // mục con hiện trên tiêu đề trang
] );
