<?php
/**
 * Module "Nhóm" - chuyển từ shortcode Unyson, logic nằm trong class-group-module.php.
 * Trang: page template group.php (file ở thư mục gốc theme).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/class-group-module.php';

return new HV_Group_Module( 'group', [
	'title'         => 'Nhóm',
	'template_file' => 'group.php',
] );
