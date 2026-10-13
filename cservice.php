<?php
/**
 * Template Name: CSKH
 * 
 */
get_header();

$caps = ['edit_cservices'=>'Chỉnh sửa', 'read_cservices'=>'Chỉ xem'];
\HomeViet\Template_Tags::edit_users_can($caps);

\HomeViet\Template_Tags::permission_note();

if(current_user_can( 'read_cservices' ) || current_user_can( 'edit_cservices' )) {
	while (have_posts()) {
		the_post();
		\HomeViet\Modules\Registry::page_content('cservice');
	}
} else {
	\HomeViet\Template_Tags::require_capability_message();
}

get_footer();