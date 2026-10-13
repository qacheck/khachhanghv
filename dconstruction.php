<?php
/**
 * Template Name: Kỹ thuật
 * 
 */

get_header();

$caps = ['edit_dconstructions'=>'Chỉnh sửa', 'read_dconstructions'=>'Chỉ xem'];
\HomeViet\Template_Tags::edit_users_can($caps);

\HomeViet\Template_Tags::permission_note();

if((current_user_can('read_dconstructions') || current_user_can('edit_dconstructions'))) {
	global $current_client;

	while (have_posts()) {
		the_post();
		\HomeViet\Modules\Registry::page_content('dconstruction', $current_client);
	}
} else {
	\HomeViet\Template_Tags::require_capability_message();
}
get_footer();