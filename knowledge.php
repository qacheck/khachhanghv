<?php
/**
 * Template Name: Kiến thức nghề
 * 
 */
get_header();

$caps = ['edit_knowledges'=>'Chỉnh sửa', 'read_knowledges'=>'Chỉ xem'];
\HomeViet\Template_Tags::edit_users_can($caps);

\HomeViet\Template_Tags::permission_note();

if(current_user_can( 'read_knowledges' ) || current_user_can( 'edit_knowledges' )) {
	while (have_posts()) {
		the_post();
		\HomeViet\Template_Tags::manage_page_content();
	}
} else {
	\HomeViet\Template_Tags::require_capability_message();
}

get_footer();