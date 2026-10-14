<?php
/**
 * Module "Thuế" - chuyển từ shortcode Unyson, logic nằm trong class-taxation-module.php.
 * Trang: chọn page template "Thuế" (taxation.php, template ảo do Registry khai báo).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/class-taxation-module.php';

return new HV_Taxation_Module( 'taxation', [
	'title'         => 'Thuế',
	'template_file' => 'taxation.php',
	'assets'        => [ // CSS/JS, xem View_Module::enqueue_assets()
		'version'      => '1.1',
		'css_template' => 'business-family.css',
		'js_template'  => 'knowledge-family.js',
	],
] );
