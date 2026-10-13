<?php
/**
 * Module "Kết cấu" - chuyển từ shortcode Unyson, logic nằm trong class-structure-module.php.
 * Trang: page template structure.php (file ở thư mục gốc theme).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/class-structure-module.php';

return new HV_Structure_Module( 'structure', [
	'title'         => 'Kết cấu',
	'template_file' => 'structure.php',
] );
