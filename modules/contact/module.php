<?php
/**
 * Module "Danh bạ" - chuyển từ shortcode Unyson, logic nằm trong class-contact-module.php.
 * Trang: chọn page template "Danh bạ" (contact.php, template ảo do Registry khai báo).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/class-contact-module.php';

return new HV_Contact_Module( 'contact', [
	'title'         => 'Danh bạ',
	'template_file' => 'contact.php',
	'assets'        => [ // CSS/JS, xem View_Module::enqueue_assets()
		'version'      => '1.0',
		'js_version'   => '1.1',
		'css_template' => 'contact-family.css',
	],
] );
