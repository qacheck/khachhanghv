<?php
/**
 * Template Name: ME
 * 
 */

get_header();

$caps = ['edit_mandes'=>'Chỉnh sửa', 'read_mandes'=>'Chỉ xem'];
\HomeViet\Template_Tags::edit_users_can($caps);

\HomeViet\Template_Tags::permission_note();

if((current_user_can('read_mandes') || current_user_can('edit_mandes'))) {
	global $current_client;

	while (have_posts()) {
		the_post();
		\HomeViet\Modules\Registry::page_content('mande', $current_client);
	}
} else {
	\HomeViet\Template_Tags::require_capability_message();
}
get_footer();