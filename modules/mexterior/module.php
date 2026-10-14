<?php
/**
 * Module "Ảnh kiến trúc" - chuyển từ shortcode Unyson, logic dùng chung trong modules/_shared/families/mconstruction/.
 * Trang: chọn page template "Ảnh kiến trúc" (mexterior.php, template ảo do Registry khai báo).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once THEME_DIR . '/modules/_shared/families/mconstruction/class-mconstruction-family.php';

return new HV_Mconstruction_Family_Module( 'mexterior', [
	'title'         => 'Ảnh kiến trúc',
	'template_file' => 'mexterior.php',
	'assets'        => [ // CSS/JS, xem View_Module::enqueue_assets()
		'version'      => '1.1',
		'css_template' => 'mconstruction-family.css',
		'js_template'  => 'mconstruction-family.js',
	],
] );
