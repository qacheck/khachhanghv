<?php
/**
 * Template Name: Đã kết nối
 * 
 */
get_header();

$caps = [
	'read_bidopenings'=>'Chỉ xem',
	'edit_bidopenings'=>'Chỉnh sửa',
];
\HomeViet\Template_Tags::edit_users_can($caps);

\HomeViet\Template_Tags::permission_note();

if(current_user_can('read_bidopenings') || current_user_can('edit_bidopenings')) {
	
	while (have_posts()) {
		the_post();
		\HomeViet\Modules\Registry::page_content('bidopening');
	}
} else {
	\HomeViet\Template_Tags::require_capability_message();
}
get_footer();