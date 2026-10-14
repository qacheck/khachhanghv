<?php
/**
 * Module "Hồ sơ thiết kế" - chuyển từ shortcode Unyson, logic nằm trong class-documents-module.php.
 * Trang: chọn page template "Hồ sơ thiết kế" (document.php, template ảo do Registry khai báo).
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
	'assets'        => [ // CSS/JS, xem View_Module::enqueue_assets()
		'version'      => '1.2',
		'js_version'   => '1.3',
	],
	'sub_term_global' => 'current_client', // mục con hiện trên tiêu đề trang
	'cap_read'        => 'read_documents', // tên quyền đang dùng trong DB (template cũ)
] );
