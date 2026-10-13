<?php
/**
 * Template Name: Văn phòng
 * 
 */
get_header();

$caps = ['edit_gzalos'=>'Chỉnh sửa', 'read_gzalos'=>'Chỉ xem'];
\HomeViet\Template_Tags::edit_users_can($caps);

\HomeViet\Template_Tags::permission_note();

if(current_user_can( 'read_gzalos' ) || current_user_can( 'edit_gzalos' )) {

	while (have_posts()) {
		the_post();
		\HomeViet\Modules\Registry::page_content('gzalo');
	}
} else {
	\HomeViet\Template_Tags::require_capability_message();
}

get_footer();