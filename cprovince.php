<?php
/**
 * Template Name: BOQ thầu
 * 
 */
get_header();

$caps = ['edit_cprovinces'=>'Chỉnh sửa','read_cprovinces'=>'Chỉ xem'];
\HomeViet\Template_Tags::edit_users_can($caps);

\HomeViet\Template_Tags::permission_note();

if(current_user_can( 'read_cprovinces' ) || current_user_can( 'edit_cprovinces' )) {
	global $current_client;

	while (have_posts()) {
		the_post();
		\HomeViet\Modules\Registry::page_content('cprovince');
	}
} else {
	\HomeViet\Template_Tags::require_capability_message();
}

get_footer();