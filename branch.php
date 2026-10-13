<?php
/**
 * Template Name: Cộng sự
 * 
 */
get_header();

$caps = [
	'read_branchs'=>'Chỉ xem',
	'edit_branchs'=>'Chỉnh sửa',
];
\HomeViet\Template_Tags::edit_users_can($caps);

\HomeViet\Template_Tags::permission_note();

if(current_user_can('read_branchs') || current_user_can('edit_branchs')) {
	global $current_company;

	while (have_posts()) {
		the_post();
		\HomeViet\Modules\Registry::page_content('branch', $current_company);
	}
} else {
	\HomeViet\Template_Tags::require_capability_message();
}
get_footer();