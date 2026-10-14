<?php
/**
 * Module "SPEC Ngoại thất" - chuyển từ shortcode Unyson, logic nằm trong class-espec-module.php.
 * Trang: chọn page template "SPEC Ngoại thất" (espec.php, template ảo do Registry khai báo).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/class-espec-module.php';

return new HV_Espec_Module( 'espec', [
	'title'         => 'SPEC Ngoại thất',
	'template_file' => 'espec.php',
	'assets'        => [ // CSS/JS, xem View_Module::enqueue_assets()
		'version'      => '0.1',
		'js_version'   => '0.11',
		'css_template' => 'abi-family.css',
	],
	'sub_term_global' => 'current_estyle', // mục con hiện trên tiêu đề trang
] );
