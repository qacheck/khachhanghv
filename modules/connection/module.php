<?php
/**
 * Module "Khách kết nối" - chuyển từ shortcode Unyson, logic nằm trong class-connection-module.php.
 * Trang: chọn page template "Khách kết nối" (connection.php, template ảo do Registry khai báo).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/class-connection-module.php';

return new HV_Connection_Module( 'connection', [
	'title'         => 'Khách kết nối',
	'template_file' => 'connection.php',
	'assets'        => [ // CSS/JS, xem View_Module::enqueue_assets()
		'version'      => '0.10',
		'js_version'   => '0.14',
		'css_template' => 'abi-family.css',
	],
	'sub_term_global' => 'current_ocontractor', // mục con hiện trên tiêu đề trang
] );
