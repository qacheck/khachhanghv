<?php
/**
 * Module "Văn phòng" - chuyển từ shortcode Unyson, logic nằm trong class-gzalo-module.php.
 * Trang: chọn page template "Văn phòng" (gzalo.php, template ảo do Registry khai báo).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/class-gzalo-module.php';

return new HV_Gzalo_Module( 'gzalo', [
	'title'         => 'Văn phòng',
	'template_file' => 'gzalo.php',
	'assets'        => [ // CSS/JS, xem View_Module::enqueue_assets()
		'version'      => '1.1',
		'css_template' => 'contact-family.css',
	],
] );
