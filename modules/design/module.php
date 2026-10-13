<?php
/**
 * Module "Quy cách hồ sơ" - chuyển từ shortcode Unyson, logic nằm trong class-design-module.php.
 * Trang: page template design.php (file ở thư mục gốc theme).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/class-design-module.php';

return new HV_Design_Module( 'design', [
	'title'         => 'Quy cách hồ sơ',
	'template_file' => 'design.php',
	'assets'        => [ // CSS/JS, xem Shortcode_Module::enqueue_assets()
		'version'      => '1.1',
		'css_template' => 'business-family.css',
	],
] );
