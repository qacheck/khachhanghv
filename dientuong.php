<?php
/**
 * Template Name: Diện tường
 * 
 */

get_header();

$caps = ['edit_dientuongs'=>'Chỉnh sửa', 'read_dientuongs'=>'Chỉ xem'];
\HomeViet\Template_Tags::edit_users_can($caps);

\HomeViet\Template_Tags::permission_note();

if((current_user_can('read_dientuongs') || current_user_can('edit_dientuongs'))) {
	global $current_client;

	while (have_posts()) {
		the_post();
		\HomeViet\Template_Tags::manage_page_content($current_client);
	}
} else {
	\HomeViet\Template_Tags::require_capability_message();
}
get_footer();