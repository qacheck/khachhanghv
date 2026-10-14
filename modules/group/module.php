<?php
/**
 * Module "Nhóm" - chuyển từ shortcode Unyson, logic dùng chung trong modules/_shared/families/knowledge/.
 * Trang: chọn page template "Nhóm" (group.php, template ảo do Registry khai báo).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once THEME_DIR . '/modules/_shared/families/knowledge/class-knowledge-family.php';

return new HV_Knowledge_Family_Module( 'group', [
	'title'         => 'Nhóm',
	'template_file' => 'group.php',
	'assets'        => [ // CSS/JS, xem View_Module::enqueue_assets()
		'version'      => '1.1',
		'css_template' => 'business-family.css',
		'js_template'  => 'knowledge-family.js',
	],
] );
