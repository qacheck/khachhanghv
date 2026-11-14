<?php
/**
 * Module "ISO Kiến trúc" - cấu trúc giống "Kết cấu" (structure), logic dùng chung trong modules/_shared/families/dconstruction/.
 * Trang: chọn page template "ISO Kiến trúc" (isoarchitecture.php, template ảo do Registry khai báo).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once THEME_DIR . '/modules/_shared/families/dconstruction/class-dconstruction-family.php';

return new HV_Dconstruction_Family_Module( 'isoarchitecture', [
	'title'         => 'ISO Kiến trúc',
	'template_file' => 'isoarchitecture.php',
	'assets'        => [ // CSS/JS, xem View_Module::enqueue_assets()
		'version'      => '1.2',
		'js_version'   => '1.3',
		'css_template' => 'dconstruction-family.css',
		'js_template'  => 'dconstruction-family.js',
	],
	'sub_term_global' => 'current_client', // mục con hiện trên tiêu đề trang
] );
