<?php
/**
 * Template Name: Khách kết nối
 * 
 */
get_header();

$caps = ['edit_connections'=>'Chỉnh sửa', 'read_connections'=>'Chỉ xem'];
\HomeViet\Template_Tags::edit_users_can($caps);

\HomeViet\Template_Tags::permission_note();

if(current_user_can('read_connections') || current_user_can('edit_connections')) {
	global $current_ocontractor;

	while (have_posts()) {
		the_post();
		\HomeViet\Modules\Registry::page_content('connection', $current_ocontractor);
	}
} else {
	\HomeViet\Template_Tags::require_capability_message();
}

get_footer();