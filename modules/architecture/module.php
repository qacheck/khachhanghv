<?php
/**
 * Module "HSKT" - chuyển từ shortcode Unyson, logic nằm trong class-architecture-module.php.
 * Trang: page template architecture.php (file ở thư mục gốc theme).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/class-architecture-module.php';

return new HV_Architecture_Module( 'architecture', [
	'title'         => 'HSKT',
	'template_file' => 'architecture.php',
] );
