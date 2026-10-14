<?php
/**
 * Module "Thi công đồ gỗ" - chuyển từ shortcode Unyson, logic nằm trong class-pprogress-module.php.
 * Trang: chọn page template "Thi công đồ gỗ" (pprogress.php, template ảo do Registry khai báo).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/class-pprogress-module.php';

return new HV_Pprogress_Module( 'pprogress', [
	'title'         => 'Thi công đồ gỗ',
	'template_file' => 'pprogress.php',
	'assets'        => [ // CSS/JS, xem View_Module::enqueue_assets()
		'version'      => '0.2',
		'css_template' => 'concept-family.css',
	],
	'sub_term_global' => 'current_ppcustomer', // mục con hiện trên tiêu đề trang
] );
