<?php
/**
 * Module "BOQ thầu" - chuyển từ shortcode Unyson, logic nằm trong class-cprovince-module.php.
 * Trang: chọn page template "BOQ thầu" (cprovince.php, template ảo do Registry khai báo).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/class-cprovince-module.php';

return new HV_Cprovince_Module( 'cprovince', [
	'title'         => 'BOQ thầu',
	'template_file' => 'cprovince.php',
	'assets'        => [ // CSS/JS, xem View_Module::enqueue_assets()
		'version'      => '1.3',
		'js_version'   => '1.7',
		'css_template' => 'cprovince-family.css',
	],
] );
