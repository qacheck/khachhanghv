<?php
/**
 * Module "Chuyên gia" - giống "Quy cách hồ sơ", logic dùng chung trong modules/_shared/families/design/.
 * Trang: chọn page template "Chuyên gia" (expert.php, template ảo do Registry khai báo).
 * Dữ liệu: post type expert, taxonomy expert_cat; quyền read_experts / edit_experts.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once THEME_DIR . '/modules/_shared/families/design/class-design-family.php';

return new HV_Design_Family_Module( 'expert', [
	'title'         => 'Chuyên gia',
	'template_file' => 'expert.php',
	'assets'        => [ // CSS/JS, xem View_Module::enqueue_assets()
		'version'      => '1.0',
		'css_template' => 'business-family.css',
		'js_template'  => 'design-family.js',
	],
] );
