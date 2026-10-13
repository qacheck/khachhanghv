<?php
/**
 * Module "Website" - chuyển từ shortcode Unyson, logic nằm trong class-website-module.php.
 * Trang: page template website.php (file ở thư mục gốc theme).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/class-website-module.php';

return new HV_Website_Module( 'website', [
	'title'         => 'Website',
	'template_file' => 'website.php',
] );
