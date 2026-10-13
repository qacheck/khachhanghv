<?php
/**
 * Template Name: Công việc
 * 
 */
get_header();

$caps = ['edit_tasks'=>'Chỉnh sửa','read_tasks'=>'Chỉ xem'];
\HomeViet\Template_Tags::edit_users_can($caps);

\HomeViet\Template_Tags::permission_note();

if(current_user_can('read_tasks')||current_user_can('edit_tasks')) {
	global $current_client;

	while (have_posts()) {
		the_post();
		\HomeViet\Modules\Registry::page_content('task', $current_client);
	}
} else {
	\HomeViet\Template_Tags::require_capability_message();
}

get_footer();