<?php
/**
 * Module "Kỹ thuật" - chuyển từ shortcode Unyson, logic dùng chung trong modules/_shared/families/dconstruction/.
 * Trang: page template dconstruction.php (file ở thư mục gốc theme).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once THEME_DIR . '/modules/_shared/families/dconstruction/class-dconstruction-family.php';

return new HV_Dconstruction_Family_Module( 'dconstruction', [
	'title'         => 'Kỹ thuật',
	'template_file' => 'dconstruction.php',
	'assets'        => [ // CSS/JS, xem Shortcode_Module::enqueue_assets()
		'version'      => '1.2',
		'js_version'   => '1.3',
		'css_template' => 'dconstruction-family.css',
		'js_template'  => 'dconstruction-family.js',
	],
] );
