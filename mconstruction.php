<?php
/**
 * Template Name: Ảnh thi công
 * 
 */
get_header();

$caps = ['edit_mconstructions'=>'Chỉnh sửa', 'read_mconstructions'=>'Chỉ xem'];
\HomeViet\Template_Tags::edit_users_can($caps);

\HomeViet\Template_Tags::permission_note();

if(current_user_can( 'read_mconstructions' ) || current_user_can( 'edit_mconstructions' )) {
	while (have_posts()) {
		the_post();
		\HomeViet\Modules\Registry::page_content('mconstruction');
	}
} else {
	\HomeViet\Template_Tags::require_capability_message();
}

get_footer();