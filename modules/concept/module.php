<?php
/**
 * Module "Ý tưởng" - chuyển từ shortcode Unyson, logic nằm trong class-concept-module.php.
 * Trang: page template concept.php (file ở thư mục gốc theme).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/class-concept-module.php';

return new HV_Concept_Module( 'concept', [
	'title'         => 'Ý tưởng',
	'template_file' => 'concept.php',
] );
