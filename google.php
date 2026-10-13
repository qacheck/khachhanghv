<?php
/**
 * Template Name: Google
 * 
 */
get_header();

$caps = ['edit_googles'=>'Chỉnh sửa', 'read_googles'=>'Chỉ xem'];
\HomeViet\Template_Tags::edit_users_can($caps);

\HomeViet\Template_Tags::permission_note();

if(current_user_can( 'read_googles' ) || current_user_can( 'edit_googles' )) {
	while (have_posts()) {
		the_post();
		\HomeViet\Template_Tags::manage_page_content();
	}
} else {
	\HomeViet\Template_Tags::require_capability_message();
}

get_footer();