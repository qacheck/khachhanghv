<?php
/**
 * Module "Mở thầu đồ gỗ" - chuyển từ shortcode Unyson, logic dùng chung trong modules/_shared/families/bidfurniture/.
 * Trang: chọn page template "Mở thầu đồ gỗ" (bidfurniture.php, template ảo do Registry khai báo).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once THEME_DIR . '/modules/_shared/families/bidfurniture/class-bidfurniture-family.php';

return new HV_Bidfurniture_Family_Module( 'bidfurniture', [
	'title'         => 'Mở thầu đồ gỗ',
	'template_file' => 'bidfurniture.php',
	'assets'        => [ // CSS/JS, xem View_Module::enqueue_assets()
		'version'      => '1.2',
		'js_version'   => '1.4',
		'style_deps'   => [ 'editor-buttons', 'jquery-ui-theme' ],
		'css_template' => 'bidfurniture-family.css',
		'js_template'  => 'bidfurniture-family.js',
	],
	'caps_read_first' => true, // ô "Chỉ xem" đứng trước (như template cũ)
	'sub_term_global' => 'current_client', // mục con hiện trên tiêu đề trang
] );
