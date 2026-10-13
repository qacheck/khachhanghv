<?php
/**
 * Template Name: Website
 * 
 */
get_header();

$caps = ['edit_websites'=>'Chỉnh sửa', 'read_websites'=>'Chỉ xem'];
\HomeViet\Template_Tags::edit_users_can($caps);

\HomeViet\Template_Tags::permission_note();

if(current_user_can( 'read_websites' ) || current_user_can( 'edit_websites' )) {
	while (have_posts()) {
		the_post();
		\HomeViet\Modules\Registry::page_content('website');
	}
} else {
	\HomeViet\Template_Tags::require_capability_message();
}

get_footer();