<?php
/**
 * Module "Ảnh thi công" - chuyển từ shortcode Unyson, logic nằm trong class-mconstruction-module.php.
 * Trang: page template mconstruction.php (file ở thư mục gốc theme).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/class-mconstruction-module.php';

return new HV_Mconstruction_Module( 'mconstruction', [
	'title'         => 'Ảnh thi công',
	'template_file' => 'mconstruction.php',
] );
