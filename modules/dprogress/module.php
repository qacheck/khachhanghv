<?php
/**
 * Module "Tiến độ thiết kế" - chuyển từ shortcode Unyson, logic nằm trong class-dprogress-module.php.
 * Trang: chọn page template "Tiến độ thiết kế" (dprogress.php, template ảo do Registry khai báo).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/class-dprogress-module.php';

return new HV_Dprogress_Module( 'dprogress', [
	'title'         => 'Tiến độ thiết kế',
	'template_file' => 'dprogress.php',
	'assets'        => [ // CSS/JS, xem View_Module::enqueue_assets()
		'version'      => '1.3',
		'js_version'   => '1.6',
		'css_template' => 'cprovince-family.css',
	],
	'sub_term_global' => 'current_client', // mục con hiện trên tiêu đề trang
] );
