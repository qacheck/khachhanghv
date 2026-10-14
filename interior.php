<?php
/**
 * Template Name: HSNT
 * 
 */
get_header();

$caps = ['edit_interiors'=>'Chỉnh sửa', 'read_interiors'=>'Chỉ xem'];
\HomeViet\Template_Tags::edit_users_can($caps);

\HomeViet\Template_Tags::permission_note();

if(current_user_can( 'read_interiors' ) || current_user_can( 'edit_interiors' )) {
	global $current_iproject;

	while (have_posts()) {
		the_post();
		\HomeViet\Modules\Registry::page_content('interior', $current_iproject);
	}
} else {
	\HomeViet\Template_Tags::require_capability_message();
}

get_footer();