<?php
/**
 * Module "Ý tưởng" - chuyển từ shortcode Unyson, logic nằm trong class-concept-module.php.
 * Trang: chọn page template "Ý tưởng" (concept.php, template ảo do Registry khai báo).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/class-concept-module.php';

return new HV_Concept_Module( 'concept', [
	'title'         => 'Ý tưởng',
	'template_file' => 'concept.php',
	'assets'        => [ // CSS/JS, xem View_Module::enqueue_assets()
		'version'      => '0.10',
		'js_version'   => '0.12',
		'css_template' => 'concept-family.css',
	],
	'sub_term_global' => 'current_cstyle', // mục con hiện trên tiêu đề trang
] );
