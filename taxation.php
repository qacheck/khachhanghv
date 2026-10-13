<?php
/**
 * Template Name: Thuế
 * 
 */
get_header();

$caps = ['edit_taxations'=>'Chỉnh sửa', 'read_taxations'=>'Chỉ xem'];
\HomeViet\Template_Tags::edit_users_can($caps);

\HomeViet\Template_Tags::permission_note();

if(current_user_can( 'read_taxations' ) || current_user_can( 'edit_taxations' )) {
	while (have_posts()) {
		the_post();
		\HomeViet\Modules\Registry::page_content('taxation');
	}
} else {
	\HomeViet\Template_Tags::require_capability_message();
}

get_footer();