<?php
/**
 * Template Name: Danh bạ
 * 
 */
get_header();

$caps = ['edit_contacts'=>'Chỉnh sửa', 'read_contacts'=>'Chỉ xem'];
\HomeViet\Template_Tags::edit_users_can($caps);

\HomeViet\Template_Tags::permission_note();

if(current_user_can( 'read_contacts' ) || current_user_can( 'edit_contacts' )) {
	while (have_posts()) {
		the_post();
		\HomeViet\Modules\Registry::page_content('contact');
	}
} else {
	\HomeViet\Template_Tags::require_capability_message();
}

get_footer();