<?php
/**
 * Template Name: Trần sàn + ĐN
 * 
 */

get_header();

$caps = ['edit_transandns'=>'Chỉnh sửa', 'read_transandns'=>'Chỉ xem'];
\HomeViet\Template_Tags::edit_users_can($caps);

\HomeViet\Template_Tags::permission_note();

if((current_user_can('read_transandns') || current_user_can('edit_transandns'))) {
	global $current_client;

	while (have_posts()) {
		the_post();
		\HomeViet\Modules\Registry::page_content('transandn', $current_client);
	}
} else {
	\HomeViet\Template_Tags::require_capability_message();
}
get_footer();