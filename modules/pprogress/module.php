<?php
/**
 * Module "Thi công đồ gỗ" - chuyển từ shortcode Unyson, logic nằm trong class-pprogress-module.php.
 * Trang: page template pprogress.php (file ở thư mục gốc theme).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/class-pprogress-module.php';

return new HV_Pprogress_Module( 'pprogress', [
	'title'         => 'Thi công đồ gỗ',
	'template_file' => 'pprogress.php',
	'assets'        => [ // CSS/JS, xem Shortcode_Module::enqueue_assets()
		'version'      => '0.2',
		'css_template' => 'concept-family.css',
	],
] );
