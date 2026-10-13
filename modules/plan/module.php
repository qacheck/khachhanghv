<?php
/**
 * Module "Kế hoạch" - chuyển từ shortcode Unyson, logic nằm trong class-plan-module.php.
 * Trang: page template plan.php (file ở thư mục gốc theme).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/class-plan-module.php';

return new HV_Plan_Module( 'plan', [
	'title'         => 'Kế hoạch',
	'template_file' => 'plan.php',
	'assets'        => [ // CSS/JS, xem Shortcode_Module::enqueue_assets()
		'version'      => '1.1',
		'css_template' => 'business-family.css',
		'js_template'  => 'business-family.js',
	],
] );
