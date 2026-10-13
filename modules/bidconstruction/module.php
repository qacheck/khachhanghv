<?php
/**
 * Module "Mở thầu XD" - chuyển từ shortcode Unyson, logic nằm trong class-bidconstruction-module.php.
 * Trang: page template bidconstruction.php (file ở thư mục gốc theme).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/class-bidconstruction-module.php';

return new HV_Bidconstruction_Module( 'bidconstruction', [
	'title'         => 'Mở thầu XD',
	'template_file' => 'bidconstruction.php',
] );
