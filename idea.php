<?php
/**
 * Template Name: Concept
 * 
 */
get_header();

$caps = ['edit_ideas'=>'Chỉnh sửa', 'read_ideas'=>'Chỉ xem'];
\HomeViet\Template_Tags::edit_users_can($caps);

\HomeViet\Template_Tags::permission_note();

if(current_user_can( 'read_ideas' ) || current_user_can( 'edit_ideas' )) {
	while (have_posts()) {
		the_post();
		\HomeViet\Modules\Registry::page_content('idea');
	}
} else {
	\HomeViet\Template_Tags::require_capability_message();
}

get_footer();