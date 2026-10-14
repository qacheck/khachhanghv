<?php
/**
 * Template Name: Sự kiện
 * 
 */
get_header();

$caps = ['edit_events'=>'Chỉnh sửa', 'read_events'=>'Chỉ xem' ];
\HomeViet\Template_Tags::edit_users_can($caps);

\HomeViet\Template_Tags::permission_note();

if(current_user_can('read_events') || current_user_can('edit_events')) {
	global $current_customer;

	while (have_posts()) {
		the_post();
		\HomeViet\Modules\Registry::page_content('event', $current_customer);
	}
} else {
	\HomeViet\Template_Tags::require_capability_message();
}
get_footer();