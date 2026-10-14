<?php
/**
 * Module "BOQ Xây dựng" - chuyển từ shortcode Unyson, logic nằm trong class-econstruction-module.php.
 * Trang: chọn page template "BOQ Xây dựng" (econstruction.php, template ảo do Registry khai báo).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/class-econstruction-module.php';

return new HV_Econstruction_Module( 'econstruction', [
	'title'         => 'BOQ Xây dựng',
	'template_file' => 'econstruction.php',
	'assets'        => [ // CSS/JS, xem View_Module::enqueue_assets()
		'version'      => '1.3',
	],
	'sub_term_global' => 'current_client', // mục con hiện trên tiêu đề trang
	'cap_read'        => 'read_econstruction', // tên quyền đang dùng trong DB (template cũ)
] );
