<?php
/**
 * Module "CSKH" - chuyển từ shortcode Unyson, logic nằm trong class-cservice-module.php.
 * Trang: chọn page template "CSKH" (cservice.php, template ảo do Registry khai báo).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/class-cservice-module.php';

return new HV_Cservice_Module( 'cservice', [
	'title'         => 'CSKH',
	'template_file' => 'cservice.php',
	'assets'        => [ // CSS/JS, xem View_Module::enqueue_assets()
		'version'      => '1.0',
		'style_deps'   => [ 'photoswipe', 'jquery-ui-theme' ],
		'script_deps'  => [ 'jquery', 'photoswipe-lightbox', 'jquery-ui-sortable' ],
		'css_template' => 'branding-family.css',
	],
] );
