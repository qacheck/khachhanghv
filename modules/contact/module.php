<?php
/**
 * Module "Danh bạ" - chuyển từ shortcode Unyson, logic nằm trong class-contact-module.php.
 * Trang: page template contact.php (file ở thư mục gốc theme).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/class-contact-module.php';

return new HV_Contact_Module( 'contact', [
	'title'         => 'Danh bạ',
	'template_file' => 'contact.php',
] );
