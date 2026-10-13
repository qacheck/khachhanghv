<?php
/**
 * Module "Sự kiện" - chuyển từ shortcode Unyson, logic nằm trong class-event-module.php.
 * Trang: page template event.php (file ở thư mục gốc theme).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/class-event-module.php';

return new HV_Event_Module( 'event', [
	'title'         => 'Sự kiện',
	'template_file' => 'event.php',
] );
