<?php
/**
 * Template Name: Nhóm
 * 
 */
get_header();

$caps = ['edit_groups'=>'Chỉnh sửa', 'read_groups'=>'Chỉ xem'];
\HomeViet\Template_Tags::edit_users_can($caps);

\HomeViet\Template_Tags::permission_note();

if(current_user_can( 'read_groups' ) || current_user_can( 'edit_groups' )) {
	while (have_posts()) {
		the_post();
		\HomeViet\Modules\Registry::page_content('group');
	}
} else {
	\HomeViet\Template_Tags::require_capability_message();
}

get_footer();