<?php
/**
 * Module "Ý tưởng" - chuyển từ shortcode Unyson, logic nằm trong class-concept-module.php.
 * Trang: page template concept.php (file ở thư mục gốc theme).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/class-concept-module.php';

return new HV_Concept_Module( 'concept', [
	'title'         => 'Ý tưởng',
	'template_file' => 'concept.php',
	'assets'        => [ // CSS/JS, xem Shortcode_Module::enqueue_assets()
		'version'      => '0.10',
		'js_version'   => '0.12',
		'css_template' => 'concept-family.css',
	],
] );
