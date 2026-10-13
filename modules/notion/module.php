<?php
/**
 * Module "Dự án" - chuyển từ shortcode Unyson, logic nằm trong class-notion-module.php.
 * Trang: page template notion.php (file ở thư mục gốc theme).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/class-notion-module.php';

return new HV_Notion_Module( 'notion', [
	'title'         => 'Dự án',
	'template_file' => 'notion.php',
	'assets'        => [ // CSS/JS, xem Shortcode_Module::enqueue_assets()
		'version'      => '1.0',
		'css_template' => 'branding-family.css',
		'js_template'  => 'idea-family.js',
	],
] );
