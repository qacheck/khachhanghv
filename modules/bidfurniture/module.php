<?php
/**
 * Module "Mở thầu đồ gỗ" - chuyển từ shortcode Unyson, logic dùng chung trong modules/_shared/families/bidfurniture/.
 * Trang: page template bidfurniture.php (file ở thư mục gốc theme).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once THEME_DIR . '/modules/_shared/families/bidfurniture/class-bidfurniture-family.php';

return new HV_Bidfurniture_Family_Module( 'bidfurniture', [
	'title'         => 'Mở thầu đồ gỗ',
	'template_file' => 'bidfurniture.php',
	'assets'        => [ // CSS/JS, xem Shortcode_Module::enqueue_assets()
		'version'      => '1.2',
		'js_version'   => '1.4',
		'style_deps'   => [ 'editor-buttons', 'jquery-ui-theme' ],
		'css_template' => 'bidfurniture-family.css',
		'js_template'  => 'bidfurniture-family.js',
	],
] );
