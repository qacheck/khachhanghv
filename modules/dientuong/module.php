<?php
/**
 * Module "Diện tường" - chuyển từ shortcode Unyson, logic nằm trong class-dientuong-module.php.
 * Trang: page template dientuong.php (file ở thư mục gốc theme).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/class-dientuong-module.php';

return new HV_Dientuong_Module( 'dientuong', [
	'title'         => 'Diện tường',
	'template_file' => 'dientuong.php',
] );
