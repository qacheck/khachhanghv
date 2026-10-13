<?php
/**
 * Template Name: Bộ thương hiệu
 * 
 */
get_header();

$caps = ['edit_brandings'=>'Chỉnh sửa', 'read_brandings'=>'Chỉ xem'];
\HomeViet\Template_Tags::edit_users_can($caps);

\HomeViet\Template_Tags::permission_note();

if(current_user_can( 'read_brandings' ) || current_user_can( 'edit_brandings' )) {
	while (have_posts()) {
		the_post();
		\HomeViet\Modules\Registry::page_content('branding');
	}
} else {
	\HomeViet\Template_Tags::require_capability_message();
}

get_footer();