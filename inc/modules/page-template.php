<?php
/**
 * Khung trang chung cho mọi module (thay cho các file <slug>.php ở thư mục gốc theme).
 * Được chọn bởi Registry::template_include().
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$hv_module = get_query_var( 'hv_module' );

if ( $hv_module instanceof \HomeViet\Modules\Module ) {
	$hv_module->render_page();
}
