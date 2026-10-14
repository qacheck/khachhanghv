<?php
/**
 * Module "Tiến độ thi công" - chuyển từ shortcode Unyson, logic nằm trong class-cprogress-module.php.
 * Trang: page template cprogress.php (file ở thư mục gốc theme).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/class-cprogress-module.php';

return new HV_Cprogress_Module( 'cprogress', [
	'title'         => 'Tiến độ thi công',
	'template_file' => 'cprogress.php',
	'assets'        => [ // CSS/JS, xem Shortcode_Module::enqueue_assets()
		'version'      => '1.5',
		'js_version'   => '2.0',
	],
] );
