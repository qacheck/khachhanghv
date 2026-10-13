<?php
/**
 * Module "Hồ sơ thiết kế" - chuyển từ shortcode Unyson, logic nằm trong class-documents-module.php.
 * Trang: page template document.php (file ở thư mục gốc theme).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/class-documents-module.php';

return new HV_Documents_Module( 'documents', [
	'title'         => 'Hồ sơ thiết kế',
	'template_file' => 'document.php',
	'post_type'     => 'document',
	'cap_read'      => 'read_documents',
	'cap_edit'      => 'edit_documents',
	'assets'        => [ // CSS/JS, xem Shortcode_Module::enqueue_assets()
		'version'      => '1.2',
		'js_version'   => '1.3',
	],
] );
