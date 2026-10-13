<?php
/**
 * Template Name: HSKT
 * 
 */
get_header();

$caps = [
	'read_architectures'=>'Chỉ xem',
	'edit_architectures'=>'Chỉnh sửa',
];
\HomeViet\Template_Tags::edit_users_can($caps);

\HomeViet\Template_Tags::permission_note();

if(current_user_can( 'read_architectures' ) || current_user_can( 'edit_architectures' )) {
	global $current_aproject;
	while (have_posts()) {
		the_post();
		\HomeViet\Modules\Registry::page_content('architecture', $current_aproject);
	}
} else {
	\HomeViet\Template_Tags::require_capability_message();
}

get_footer();