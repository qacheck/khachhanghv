<?php
/**
 * Module "Concept" - chuyển từ shortcode Unyson, logic nằm trong class-idea-module.php.
 * Trang: page template idea.php (file ở thư mục gốc theme).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/class-idea-module.php';

return new HV_Idea_Module( 'idea', [
	'title'         => 'Concept',
	'template_file' => 'idea.php',
	'assets'        => [ // CSS/JS, xem Shortcode_Module::enqueue_assets()
		'version'      => '1.0',
		'css_template' => 'branding-family.css',
		'js_template'  => 'idea-family.js',
	],
] );
