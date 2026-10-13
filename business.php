<?php
/**
 * Template Name: Hợp tác kinh doanh
 * 
 */
get_header();

$caps = ['edit_businesss'=>'Chỉnh sửa', 'read_businesss'=>'Chỉ xem'];
\HomeViet\Template_Tags::edit_users_can($caps);

\HomeViet\Template_Tags::permission_note();

if(current_user_can( 'read_businesss' ) || current_user_can( 'edit_businesss' )) {
	while (have_posts()) {
		the_post();
		\HomeViet\Modules\Registry::page_content('business');
	}
} else {
	\HomeViet\Template_Tags::require_capability_message();
}

get_footer();