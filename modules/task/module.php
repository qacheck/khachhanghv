<?php
/**
 * Module "Công việc" - chuyển từ shortcode Unyson, logic nằm trong class-task-module.php.
 * Trang: page template task.php (file ở thư mục gốc theme).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/class-task-module.php';

return new HV_Task_Module( 'task', [
	'title'         => 'Công việc',
	'template_file' => 'task.php',
] );
