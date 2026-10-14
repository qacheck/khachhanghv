<?php
/**
 * Template Name: Ảnh nội thất
 * 
 */
get_header();

$caps = ['edit_medias'=>'Chỉnh sửa', 'read_medias'=>'Chỉ xem'];
\HomeViet\Template_Tags::edit_users_can($caps);

\HomeViet\Template_Tags::permission_note();

if(current_user_can( 'read_medias' ) || current_user_can( 'edit_medias' )) {
	while (have_posts()) {
		the_post();
		\HomeViet\Modules\Registry::page_content('media');
	}
} else {
	\HomeViet\Template_Tags::require_capability_message();
}

get_footer();