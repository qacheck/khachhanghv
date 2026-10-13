<?php
/**
 * Template Name: Tiktok
 * 
 */
get_header();

$caps = ['edit_tiktoks'=>'Chỉnh sửa', 'read_tiktoks'=>'Chỉ xem'];
\HomeViet\Template_Tags::edit_users_can($caps);

\HomeViet\Template_Tags::permission_note();

if(current_user_can( 'read_tiktoks' ) || current_user_can( 'edit_tiktoks' )) {
	while (have_posts()) {
		the_post();
		\HomeViet\Modules\Registry::page_content('tiktok');
	}
} else {
	\HomeViet\Template_Tags::require_capability_message();
}

get_footer();