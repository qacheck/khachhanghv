<?php
/**
 * Template Name: Hồ sơ thiết kế
 * 
 */

get_header();

$caps = ['edit_documents'=>'Chỉnh sửa', 'read_documents'=>'Chỉ xem'];
\HomeViet\Template_Tags::edit_users_can($caps);

\HomeViet\Template_Tags::permission_note();

if((current_user_can('read_documents') || current_user_can('edit_documents'))) {
	global $current_client;

	while (have_posts()) {
		the_post();
		\HomeViet\Modules\Registry::page_content('documents', $current_client);
	}
} else {
	\HomeViet\Template_Tags::require_capability_message();
}
get_footer();