<?php
/**
 * Module "Kiến thức nghề" - chuyển từ shortcode Unyson, logic dùng chung trong modules/_shared/families/knowledge/.
 * Trang: chọn page template "Kiến thức nghề" (knowledge.php, template ảo do Registry khai báo).
 * Có mục "Link" tùy ý (nhãn + url) ở admin và form sửa nhanh: 'custom_links' => true (group không bật).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once THEME_DIR . '/modules/_shared/families/knowledge/class-knowledge-family.php';

return new HV_Knowledge_Family_Module( 'knowledge', [
	'title'         => 'Kiến thức nghề',
	'template_file' => 'knowledge.php',
	'custom_links'  => true, // link tùy ý: admin (xanh) + sửa nhanh (đỏ), xem HV_Knowledge_Family_Module::links_html()
	'assets'        => [ // CSS/JS, xem View_Module::enqueue_assets()
		'version'      => '1.2',
		'css_template' => 'business-family.css',
		'js_template'  => 'knowledge-family.js',
	],
] );
