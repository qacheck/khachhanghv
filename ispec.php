<?php
/**
 * Template Name: SPEC Nội thất
 * 
 */
get_header();

$caps = ['edit_ispecs'=>'Chỉnh sửa', 'read_ispecs'=>'Chỉ xem'];
\HomeViet\Template_Tags::edit_users_can($caps);

\HomeViet\Template_Tags::permission_note();

if(current_user_can('read_ispecs') || current_user_can('edit_ispecs')) {
	global $current_istyle;

	while (have_posts()) {
		the_post();
		\HomeViet\Template_Tags::manage_page_content($current_istyle);
	}
} else {
	\HomeViet\Template_Tags::require_capability_message();
}
get_footer();