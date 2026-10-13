<?php
/**
 * Module "Diện tường" - chuyển từ shortcode Unyson, logic dùng chung trong modules/_shared/families/dconstruction/.
 * Trang: page template dientuong.php (file ở thư mục gốc theme).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once THEME_DIR . '/modules/_shared/families/dconstruction/class-dconstruction-family.php';

return new HV_Dconstruction_Family_Module( 'dientuong', [
	'title'         => 'Diện tường',
	'template_file' => 'dientuong.php',
	'assets'        => [ // CSS/JS, xem Shortcode_Module::enqueue_assets()
		'version'      => '1.2',
		'js_version'   => '1.3',
		'css_template' => 'dconstruction-family.css',
		'js_template'  => 'dconstruction-family.js',
	],
] );
