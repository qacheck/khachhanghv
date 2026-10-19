<?php
/**
 * Module "Quy cách hồ sơ" - logic dùng chung trong modules/_shared/families/design/ (cùng nhóm với expert).
 * Trang: chọn page template "Quy cách hồ sơ" (design.php, template ảo do Registry khai báo).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once THEME_DIR . '/modules/_shared/families/design/class-design-family.php';

return new HV_Design_Family_Module( 'design', [
	'title'         => 'Quy cách hồ sơ',
	'template_file' => 'design.php',
	'assets'        => [ // CSS/JS, xem View_Module::enqueue_assets()
		'version'      => '1.2',
		'css_template' => 'business-family.css',
		'js_template'  => 'design-family.js',
	],
] );
