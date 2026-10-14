<?php
/**
 * Module "Kế hoạch" - chuyển từ shortcode Unyson, logic dùng chung trong modules/_shared/families/business/.
 * Trang: chọn page template "Kế hoạch" (plan.php, template ảo do Registry khai báo).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once THEME_DIR . '/modules/_shared/families/business/class-business-family.php';

return new HV_Business_Family_Module( 'plan', [
	'title'         => 'Kế hoạch',
	'template_file' => 'plan.php',
	'assets'        => [ // CSS/JS, xem View_Module::enqueue_assets()
		'version'      => '1.1',
		'css_template' => 'business-family.css',
		'js_template'  => 'business-family.js',
	],
] );
