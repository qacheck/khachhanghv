<?php
/**
 * Template Name: Nhân sự
 * 
 */
get_header();

$queried = get_queried_object();

$caps = ['edit_works'=>'Chỉnh sửa', 'read_works'=>'Chỉ xem'];
\HomeViet\Template_Tags::edit_users_can($caps);

\HomeViet\Template_Tags::permission_note();

if(current_user_can('read_works') || current_user_can('edit_works')) {
	global $current_employee;

	while (have_posts()) {
		the_post();
		\HomeViet\Modules\Registry::page_content('work', $current_employee);
	}
} else {
	\HomeViet\Template_Tags::require_capability_message();
}
get_footer();