<?php
/**
 * Module "Cộng sự" - chuyển từ shortcode Unyson, logic nằm trong class-branch-module.php.
 * Trang: page template branch.php (file ở thư mục gốc theme).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/class-branch-module.php';

return new HV_Branch_Module( 'branch', [
	'title'         => 'Cộng sự',
	'template_file' => 'branch.php',
	'assets'        => [ // CSS/JS, xem Shortcode_Module::enqueue_assets()
		'version'      => '0.1',
		'css_template' => 'abi-family.css',
	],
] );
