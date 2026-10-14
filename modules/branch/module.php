<?php
/**
 * Module "Cộng sự" - chuyển từ shortcode Unyson, logic nằm trong class-branch-module.php.
 * Trang: chọn page template "Cộng sự" (branch.php, template ảo do Registry khai báo).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/class-branch-module.php';

return new HV_Branch_Module( 'branch', [
	'title'         => 'Cộng sự',
	'template_file' => 'branch.php',
	'assets'        => [ // CSS/JS, xem View_Module::enqueue_assets()
		'version'      => '0.1',
		'css_template' => 'abi-family.css',
	],
	'caps_read_first' => true, // ô "Chỉ xem" đứng trước (như template cũ)
	'sub_term_global' => 'current_company', // mục con hiện trên tiêu đề trang
] );
