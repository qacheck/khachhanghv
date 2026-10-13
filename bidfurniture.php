<?php
/**
 * Template Name: Mở thầu đồ gỗ
 * 
 */
get_header();

$caps = [
	'read_bidfurnitures'=>'Chỉ xem',
	'edit_bidfurnitures'=>'Chỉnh sửa',
];
\HomeViet\Template_Tags::edit_users_can($caps);

\HomeViet\Template_Tags::permission_note();

if(current_user_can( 'read_bidfurnitures' ) || current_user_can( 'edit_bidfurnitures' )) {
	global $current_client;

	while (have_posts()) {
		the_post();
		\HomeViet\Modules\Registry::page_content('bidfurniture', $current_client);
	}
} else {
	\HomeViet\Template_Tags::require_capability_message();
}

get_footer();