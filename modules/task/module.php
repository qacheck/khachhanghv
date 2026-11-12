<?php
/**
 * Module "Công việc" - chuyển từ shortcode Unyson, logic nằm trong class-task-module.php.
 * Trang: chọn page template "Công việc" (task.php, template ảo do Registry khai báo).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/class-task-module.php';

return new HV_Task_Module( 'task', [
	'title'         => 'Công việc',
	'applied_placement' => 'bottom', // hướng popover nút 1..5 khi "ÁP DỤNG" trống (giống "ÁP DỤNG"), xem class-applied-contents.php
	'template_file' => 'task.php',
	'assets'        => [ // CSS/JS, xem View_Module::enqueue_assets()
		'version'      => '1.6',
		'js_version'   => '2.0',
		'css_template' => 'cpricing-family.css',
	],
	'sub_term_global' => 'current_client', // mục con hiện trên tiêu đề trang
	'page_atts'       => [ 'per' => 64 ], // trước là tùy chọn "Số hiển thị" của shortcode page builder
] );
