<?php
/**
 * Module "Nhân sự" - chuyển từ shortcode Unyson, logic nằm trong class-work-module.php.
 * Trang: page template work.php (file ở thư mục gốc theme).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/class-work-module.php';

return new HV_Work_Module( 'work', [
	'title'         => 'Nhân sự',
	'template_file' => 'work.php',
	'assets'        => [ // CSS/JS, xem Shortcode_Module::enqueue_assets()
		'version'      => '0.2',
		'css_template' => 'billboard-family.css',
	],
] );
