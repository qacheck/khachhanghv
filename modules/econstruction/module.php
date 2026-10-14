<?php
/**
 * Module "BOQ Xây dựng" - chuyển từ shortcode Unyson, logic nằm trong class-econstruction-module.php.
 * Trang: page template econstruction.php (file ở thư mục gốc theme).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/class-econstruction-module.php';

return new HV_Econstruction_Module( 'econstruction', [
	'title'         => 'BOQ Xây dựng',
	'template_file' => 'econstruction.php',
	'assets'        => [ // CSS/JS, xem Shortcode_Module::enqueue_assets()
		'version'      => '1.3',
	],
] );
