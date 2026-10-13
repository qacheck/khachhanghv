<?php
/**
 * Module "BOQ thầu" - chuyển từ shortcode Unyson, logic nằm trong class-cprovince-module.php.
 * Trang: page template cprovince.php (file ở thư mục gốc theme).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/class-cprovince-module.php';

return new HV_Cprovince_Module( 'cprovince', [
	'title'         => 'BOQ thầu',
	'template_file' => 'cprovince.php',
] );
