<?php
/**
 * Module "Kiến thức nghề" - chuyển từ shortcode Unyson, logic nằm trong class-knowledge-module.php.
 * Trang: page template knowledge.php (file ở thư mục gốc theme).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/class-knowledge-module.php';

return new HV_Knowledge_Module( 'knowledge', [
	'title'         => 'Kiến thức nghề',
	'template_file' => 'knowledge.php',
	'assets'        => [ // CSS/JS, xem Shortcode_Module::enqueue_assets()
		'version'      => '1.1',
		'css_template' => 'business-family.css',
		'js_template'  => 'knowledge-family.js',
	],
] );
