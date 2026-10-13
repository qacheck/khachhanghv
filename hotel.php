<?php
/**
 * Template Name: Khách Sạn
 * 
 */
get_header();

$caps = [
	'edit_hotels'=>'Chỉnh sửa',
	'read_hotels'=>'Chỉ xem',
];
\HomeViet\Template_Tags::edit_users_can($caps);

\HomeViet\Template_Tags::permission_note();

if(current_user_can('read_hotels') || current_user_can('edit_hotels')) {
	global $current_hotel_project;

	while (have_posts()) {
		the_post();
		\HomeViet\Modules\Registry::page_content('hotel', $current_hotel_project);
	}
} else {
	\HomeViet\Template_Tags::require_capability_message();
}
get_footer();