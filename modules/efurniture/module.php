<?php
/**
 * Module "BOQ đồ gỗ" - chuyển từ shortcode Unyson, logic dùng chung trong modules/_shared/families/bidfurniture/.
 * Trang: chọn page template "BOQ đồ gỗ" (efurniture.php, template ảo do Registry khai báo).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once THEME_DIR . '/modules/_shared/families/bidfurniture/class-bidfurniture-family.php';

return new HV_Bidfurniture_Family_Module( 'efurniture', [
	'title'         => 'BOQ đồ gỗ',
	'template_file' => 'efurniture.php',
	'assets'        => [ // CSS/JS, xem View_Module::enqueue_assets()
		'version'      => '1.2',
		'js_version'   => '1.4',
		'css_template' => 'bidfurniture-family.css',
		'js_template'  => 'bidfurniture-family.js',
	],
	'sub_term_global' => 'current_client', // mục con hiện trên tiêu đề trang
] );
