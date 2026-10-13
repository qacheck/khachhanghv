<?php
/**
 * Template Name: Zalo
 * 
 */
get_header();

$caps = ['edit_zalos'=>'Chỉnh sửa', 'read_zalos'=>'Chỉ xem'];
\HomeViet\Template_Tags::edit_users_can($caps);

\HomeViet\Template_Tags::permission_note();

if(current_user_can( 'read_zalos' ) || current_user_can( 'edit_zalos' )) {
	while (have_posts()) {
		the_post();
		\HomeViet\Modules\Registry::page_content('zalo');
	}
} else {
	\HomeViet\Template_Tags::require_capability_message();
}

get_footer();