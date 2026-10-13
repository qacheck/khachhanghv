<?php
/**
 * Module "Tiến độ thiết kế" - chuyển từ shortcode Unyson, logic nằm trong class-dprogress-module.php.
 * Trang: page template dprogress.php (file ở thư mục gốc theme).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/class-dprogress-module.php';

return new HV_Dprogress_Module( 'dprogress', [
	'title'         => 'Tiến độ thiết kế',
	'template_file' => 'dprogress.php',
] );
