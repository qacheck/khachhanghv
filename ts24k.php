<?php
/**
 * Template Name: 24K
 * 
 */
get_header();

$caps = ['edit_ts24ks'=>'Chỉnh sửa', 'read_ts24ks'=>'Chỉ xem'];
\HomeViet\Template_Tags::edit_users_can($caps);

\HomeViet\Template_Tags::permission_note();

if(current_user_can( 'read_ts24ks' ) || current_user_can( 'edit_ts24ks' )) {
	while (have_posts()) {
		the_post();
		\HomeViet\Modules\Registry::page_content('ts24k');
	}
} else {
	\HomeViet\Template_Tags::require_capability_message();
}

get_footer();