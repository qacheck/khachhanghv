<?php
/**
 * Template Name: BOQ đồ gỗ
 * 
 */
get_header();

$caps = ['edit_efurnitures'=>'Chỉnh sửa', 'read_efurnitures'=>'Chỉ xem' ];
\HomeViet\Template_Tags::edit_users_can($caps);

\HomeViet\Template_Tags::permission_note();

if(current_user_can( 'read_efurnitures' ) || current_user_can( 'edit_efurnitures' )) {
	global $current_client;

	while (have_posts()) {
		the_post();
		\HomeViet\Modules\Registry::page_content('efurniture', $current_client);
	}
} else {
	\HomeViet\Template_Tags::require_capability_message();
}

get_footer();