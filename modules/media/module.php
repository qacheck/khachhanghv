<?php
/**
 * Module "Ảnh nội thất" - chuyển từ shortcode Unyson, logic dùng chung trong modules/_shared/families/mconstruction/.
 * Trang: page template media.php (file ở thư mục gốc theme).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once THEME_DIR . '/modules/_shared/families/mconstruction/class-mconstruction-family.php';

return new HV_Mconstruction_Family_Module( 'media', [
	'title'         => 'Ảnh nội thất',
	'template_file' => 'media.php',
	'assets'        => [ // CSS/JS, xem Shortcode_Module::enqueue_assets()
		'version'      => '1.1',
		'css_template' => 'mconstruction-family.css',
		'js_template'  => 'mconstruction-family.js',
	],
] );
