<?php
/**
 * Module "Nhân sự" - chuyển từ shortcode Unyson, logic nằm trong class-work-module.php.
 * Trang: chọn page template "Nhân sự" (work.php, template ảo do Registry khai báo).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/class-work-module.php';

return new HV_Work_Module( 'work', [
	'title'         => 'Nhân sự',
	'template_file' => 'work.php',
	'assets'        => [ // CSS/JS, xem View_Module::enqueue_assets()
		'version'      => '0.2',
		'css_template' => 'billboard-family.css',
	],
	'sub_term_global' => 'current_employee', // mục con hiện trên tiêu đề trang
] );
