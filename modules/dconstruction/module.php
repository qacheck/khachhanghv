<?php
/**
 * Module "Kỹ thuật" - chuyển từ shortcode Unyson, logic nằm trong class-dconstruction-module.php.
 * Trang: page template dconstruction.php (file ở thư mục gốc theme).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/class-dconstruction-module.php';

return new HV_Dconstruction_Module( 'dconstruction', [
	'title'         => 'Kỹ thuật',
	'template_file' => 'dconstruction.php',
] );
