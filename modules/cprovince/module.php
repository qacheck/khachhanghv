<?php
/**
 * Module "BOQ thầu" - chuyển từ shortcode Unyson, logic nằm trong class-cprovince-module.php.
 * Trang: chọn page template "BOQ thầu" (cprovince.php, template ảo do Registry khai báo).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/class-cprovince-module.php';

return new HV_Cprovince_Module( 'cprovince', [
	'title'         => 'BOQ thầu',
	'template_file' => 'cprovince.php',
	// Dữ liệu sửa nhanh lưu theo chủ đầu tư ($current_client) nên link đỏ cũng vậy (inc/modules/class-custom-links.php).
	// Không dùng 'sub_term_global' vì khóa đó còn đổi tiêu đề trang.
	'links_context' => 'current_client',
	'assets'        => [ // CSS/JS, xem View_Module::enqueue_assets()
		'version'      => '1.3',
		'js_version'   => '1.7',
		'css_template' => 'cprovince-family.css',
	],
] );
