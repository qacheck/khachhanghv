<?php
/**
 * Module "Hợp đồng" - chuyển từ shortcode Unyson, logic nằm trong class-contract-module.php.
 * Trang: page template contract.php (file ở thư mục gốc theme).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/class-contract-module.php';

return new HV_Contract_Module( 'contract', [
	'title'         => 'Hợp đồng',
	'template_file' => 'contract.php',
	'assets'        => [ // CSS/JS, xem Shortcode_Module::enqueue_assets()
		'version'      => '1.3',
		'css_template' => 'dconstruction-family.css',
	],
] );
