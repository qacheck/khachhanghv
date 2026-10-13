<?php
/**
 * Template Name: Ngọc
 * 
 */
get_header();

$caps = ['edit_ngocs'=>'Chỉnh sửa', 'read_ngocs'=>'Chỉ xem'];
\HomeViet\Template_Tags::edit_users_can($caps);

\HomeViet\Template_Tags::permission_note();

if(current_user_can( 'read_ngocs' ) || current_user_can( 'edit_ngocs' )) {
	while (have_posts()) {
		the_post();
		\HomeViet\Template_Tags::manage_page_content();
	}
} else {
	\HomeViet\Template_Tags::require_capability_message();
}

get_footer();