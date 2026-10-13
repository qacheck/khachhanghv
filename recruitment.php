<?php
/**
 * Template Name: Tuyển dụng
 * 
 */
get_header();

$caps = ['edit_recruitments'=>'Chỉnh sửa', 'read_recruitments'=>'Chỉ xem'];
\HomeViet\Template_Tags::edit_users_can($caps);

\HomeViet\Template_Tags::permission_note();

if(current_user_can( 'read_recruitments' ) || current_user_can( 'edit_recruitments' )) {
	while (have_posts()) {
		the_post();
		\HomeViet\Template_Tags::manage_page_content();
	}
} else {
	\HomeViet\Template_Tags::require_capability_message();
}

get_footer();