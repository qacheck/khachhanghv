<?php
/**
 * Module "Video" - chuyển từ shortcode Unyson, logic nằm trong class-video-module.php.
 * Trang: page template video.php (file ở thư mục gốc theme).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/class-video-module.php';

return new HV_Video_Module( 'video', [
	'title'         => 'Video',
	'template_file' => 'video.php',
	'assets'        => [ // CSS/JS, xem Shortcode_Module::enqueue_assets()
		'version'      => '1.0',
		'css_template' => 'branding-family.css',
	],
] );
