<?php
/**
 * Module "Quy cách hồ sơ" - chuyển từ shortcode Unyson, logic nằm trong class-design-module.php.
 * Trang: chọn page template "Quy cách hồ sơ" (design.php, template ảo do Registry khai báo).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/class-design-module.php';

return new HV_Design_Module( 'design', [
	'title'         => 'Quy cách hồ sơ',
	'template_file' => 'design.php',
	'assets'        => [ // CSS/JS, xem View_Module::enqueue_assets()
		'version'      => '1.1',
		'css_template' => 'business-family.css',
	],
] );
