<?php
/**
 * Module "Sự kiện" - chuyển từ shortcode Unyson, logic nằm trong class-event-module.php.
 * Trang: page template event.php (file ở thư mục gốc theme).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/class-event-module.php';

return new HV_Event_Module( 'event', [
	'title'         => 'Sự kiện',
	'template_file' => 'event.php',
	'assets'        => [ // CSS/JS, xem Shortcode_Module::enqueue_assets()
		'version'      => '0.1',
		'css_template' => 'billboard-family.css',
	],
] );
