<?php
/**
 * Module "SPEC Ngoại thất" - chuyển từ shortcode Unyson, logic nằm trong class-espec-module.php.
 * Trang: page template espec.php (file ở thư mục gốc theme).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/class-espec-module.php';

return new HV_Espec_Module( 'espec', [
	'title'         => 'SPEC Ngoại thất',
	'template_file' => 'espec.php',
] );
