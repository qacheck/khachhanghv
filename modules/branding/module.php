<?php
/**
 * Module "Bộ thương hiệu" - chuyển từ shortcode Unyson, logic nằm trong class-branding-module.php.
 * Trang: chọn page template "Bộ thương hiệu" (branding.php, template ảo do Registry khai báo).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/class-branding-module.php';

return new HV_Branding_Module( 'branding', [
	'title'         => 'Bộ thương hiệu',
	'template_file' => 'branding.php',
	'assets'        => [ // CSS/JS, xem View_Module::enqueue_assets()
		'version'      => '1.0',
		'style_deps'   => [ 'photoswipe', 'jquery-ui-theme' ],
		'script_deps'  => [ 'jquery', 'photoswipe-lightbox', 'jquery-ui-sortable' ],
		'css_template' => 'branding-family.css',
	],
] );
