<?php
/**
 * Template Name: BOQ Xây dựng
 * 
 */
get_header();

$caps = [
	'edit_econstructions'=>'Chỉnh sửa',
	'read_econstruction'=>'Chỉ xem'
];

\HomeViet\Template_Tags::edit_users_can($caps);

\HomeViet\Template_Tags::permission_note();

if(current_user_can( 'read_econstruction' ) || current_user_can( 'edit_econstructions' )) {
	global $current_client;

	while (have_posts()) {
		the_post();
		\HomeViet\Modules\Registry::page_content('econstruction', $current_client);
	}
} else {
	\HomeViet\Template_Tags::require_capability_message();
}

get_footer();