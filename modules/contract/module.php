<?php
/**
 * Module "Hợp đồng" - chuyển từ shortcode Unyson, logic nằm trong class-contract-module.php.
 * Trang: chọn page template "Hợp đồng" (contract.php, template ảo do Registry khai báo).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/class-contract-module.php';

return new HV_Contract_Module( 'contract', [
	'title'         => 'Hợp đồng',
	'template_file' => 'contract.php',
	'assets'        => [ // CSS/JS, xem View_Module::enqueue_assets()
		'version'      => '1.3',
		'css_template' => 'dconstruction-family.css',
	],
	'sub_term_global' => 'current_client', // mục con hiện trên tiêu đề trang
] );
