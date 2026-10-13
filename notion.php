<?php
/**
 * Template Name: Dự án
 * 
 */
get_header();

$caps = ['edit_notions'=>'Chỉnh sửa', 'read_notions'=>'Chỉ xem'];
\HomeViet\Template_Tags::edit_users_can($caps);

\HomeViet\Template_Tags::permission_note();

if(current_user_can( 'read_notions' ) || current_user_can( 'edit_notions' )) {
	while (have_posts()) {
		the_post();
		\HomeViet\Modules\Registry::page_content('notion');
	}
} else {
	\HomeViet\Template_Tags::require_capability_message();
}

get_footer();