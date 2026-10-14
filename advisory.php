<?php
/**
 * Template Name: QLDA
 * 
 */
get_header();

$caps = [
	'read_advisorys'=>'Chỉ xem',
	'edit_advisorys'=>'Chỉnh sửa',
];
\HomeViet\Template_Tags::edit_users_can($caps);

\HomeViet\Template_Tags::permission_note();

if(current_user_can('read_advisorys') || current_user_can('edit_advisorys')) {
	global $current_avproject;

	while (have_posts()) {
		the_post();
		\HomeViet\Modules\Registry::page_content('advisory', $current_avproject);
	}
} else {
	\HomeViet\Template_Tags::require_capability_message();
}
get_footer();