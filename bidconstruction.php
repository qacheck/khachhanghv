<?php
/**
 * Template Name: Mở thầu XD
 * 
 */
get_header();

$caps = [
	'read_bidconstructions'=>'Chỉ xem',
	'edit_bidconstructions'=>'Chỉnh sửa',
];
\HomeViet\Template_Tags::edit_users_can($caps);

\HomeViet\Template_Tags::permission_note();

if(current_user_can( 'read_bidconstructions' ) || current_user_can( 'edit_bidconstructions' )) {
	global $current_client;

	while (have_posts()) {
		the_post();
		\HomeViet\Modules\Registry::page_content('bidconstruction', $current_client);
	}
} else {
	\HomeViet\Template_Tags::require_capability_message();
}

get_footer();