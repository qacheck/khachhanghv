<?php
/**
 * Template Name: Tiến độ thi công
 * 
 */
get_header();

$caps = ['edit_cprogresss'=>'Chỉnh sửa', 'read_cprogresss'=>'Chỉ xem'];
\HomeViet\Template_Tags::edit_users_can($caps);

\HomeViet\Template_Tags::permission_note();

if(current_user_can( 'read_cprogresss' ) || current_user_can( 'edit_cprogresss' )) {
	global $current_client;

	while (have_posts()) {
		the_post();
		\HomeViet\Modules\Registry::page_content('cprogress', $current_client);
	}
} else {
	\HomeViet\Template_Tags::require_capability_message();
}

get_footer();