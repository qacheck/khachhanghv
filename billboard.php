<?php
/**
 * Template Name: Biển bảng
 * 
 */
get_header();

$caps = [
	'read_billboards'=>'Chỉ xem',
	'edit_billboards'=>'Chỉnh sửa',
];
\HomeViet\Template_Tags::edit_users_can($caps);

\HomeViet\Template_Tags::permission_note();

if(current_user_can('read_billboards') || current_user_can('edit_billboards')) {
	global $current_construct;

	while (have_posts()) {
		the_post();
		\HomeViet\Modules\Registry::page_content('billboard', $current_construct);
	}
} else {
	\HomeViet\Template_Tags::require_capability_message();
}
get_footer();