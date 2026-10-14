<?php
/**
 * Module "Sự kiện" - chuyển từ shortcode Unyson, logic nằm trong class-event-module.php.
 * Trang: chọn page template "Sự kiện" (event.php, template ảo do Registry khai báo).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/class-event-module.php';

return new HV_Event_Module( 'event', [
	'title'         => 'Sự kiện',
	'template_file' => 'event.php',
	'assets'        => [ // CSS/JS, xem View_Module::enqueue_assets()
		'version'      => '0.1',
		'css_template' => 'billboard-family.css',
	],
	'sub_term_global' => 'current_customer', // mục con hiện trên tiêu đề trang
] );
