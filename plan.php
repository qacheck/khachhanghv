<?php
/**
 * Template Name: Kế hoạch
 * 
 */
get_header();

$caps = ['edit_plans'=>'Chỉnh sửa', 'read_plans'=>'Chỉ xem'];
\HomeViet\Template_Tags::edit_users_can($caps);

\HomeViet\Template_Tags::permission_note();

if(current_user_can( 'read_plans' ) || current_user_can( 'edit_plans' )) {
	while (have_posts()) {
		the_post();
		\HomeViet\Modules\Registry::page_content('plan');
	}
} else {
	\HomeViet\Template_Tags::require_capability_message();
}

get_footer();