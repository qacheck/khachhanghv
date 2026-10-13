<?php
/**
 * Template Name: Kiến trúc
 * 
 */
get_header();

$caps = ['edit_exteriors'=>'Chỉnh sửa', 'read_exteriors'=>'Chỉ xem'];
\HomeViet\Template_Tags::edit_users_can($caps);

\HomeViet\Template_Tags::permission_note();

if(current_user_can( 'read_exteriors' ) || current_user_can( 'edit_exteriors' )) {
	while (have_posts()) {
		the_post();
		\HomeViet\Template_Tags::manage_page_content();
	}
} else {
	\HomeViet\Template_Tags::require_capability_message();
}

get_footer();