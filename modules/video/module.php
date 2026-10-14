<?php
/**
 * Module "Video" - chuyển từ shortcode Unyson, logic nằm trong class-video-module.php.
 * Trang: chọn page template "Video" (video.php, template ảo do Registry khai báo).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/class-video-module.php';

return new HV_Video_Module( 'video', [
	'title'         => 'Video',
	'template_file' => 'video.php',
	'assets'        => [ // CSS/JS, xem View_Module::enqueue_assets()
		'version'      => '1.0',
		'css_template' => 'branding-family.css',
	],
] );
