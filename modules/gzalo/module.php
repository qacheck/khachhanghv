<?php
/**
 * Module "Văn phòng" - chuyển từ shortcode Unyson, logic nằm trong class-gzalo-module.php.
 * Trang: page template gzalo.php (file ở thư mục gốc theme).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/class-gzalo-module.php';

return new HV_Gzalo_Module( 'gzalo', [
	'title'         => 'Văn phòng',
	'template_file' => 'gzalo.php',
] );
