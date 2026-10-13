<?php
/**
 * Template Name: Kết cấu
 * 
 */

get_header();

$caps = ['edit_structures'=>'Chỉnh sửa', 'read_structures'=>'Chỉ xem'];
\HomeViet\Template_Tags::edit_users_can($caps);

\HomeViet\Template_Tags::permission_note();

if((current_user_can('read_structures') || current_user_can('edit_structures'))) {
	global $current_client;

	while (have_posts()) {
		the_post();
		\HomeViet\Modules\Registry::page_content('structure', $current_client);
	}
} else {
	\HomeViet\Template_Tags::require_capability_message();
}
get_footer();