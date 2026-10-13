<?php
/**
 * Template Name: Tiến độ thiết kế
 * 
 */
get_header();

$caps = ['edit_dprogresss'=>'Chỉnh sửa', 'read_dprogresss'=>'Chỉ xem'];
\HomeViet\Template_Tags::edit_users_can($caps);

\HomeViet\Template_Tags::permission_note();

if(current_user_can( 'read_dprogresss' ) || current_user_can( 'edit_dprogresss' )) {
	global $current_client;

	while (have_posts()) {
		the_post();
		\HomeViet\Modules\Registry::page_content('dprogress', $current_client);
	}
} else {
	\HomeViet\Template_Tags::require_capability_message();
}

get_footer();