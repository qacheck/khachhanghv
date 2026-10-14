<?php
/**
 * Module "Tiến độ thi công" - chuyển từ shortcode Unyson, logic nằm trong class-cprogress-module.php.
 * Trang: chọn page template "Tiến độ thi công" (cprogress.php, template ảo do Registry khai báo).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/class-cprogress-module.php';

return new HV_Cprogress_Module( 'cprogress', [
	'title'         => 'Tiến độ thi công',
	'template_file' => 'cprogress.php',
	'assets'        => [ // CSS/JS, xem View_Module::enqueue_assets()
		'version'      => '1.5',
		'js_version'   => '2.0',
	],
	'sub_term_global' => 'current_client', // mục con hiện trên tiêu đề trang
] );
