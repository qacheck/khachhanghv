<?php
/**
 * Template Name: Ý tưởng
 * 
 */
get_header();

$caps = ['edit_concepts'=>'Chỉnh sửa', 'read_concepts'=>'Chỉ xem'];
\HomeViet\Template_Tags::edit_users_can($caps);

\HomeViet\Template_Tags::permission_note();

if(current_user_can('read_concepts') || current_user_can('edit_concepts')) {
	global $current_cstyle;

	while (have_posts()) {
		the_post();
		\HomeViet\Modules\Registry::page_content('concept', $current_cstyle);
	}
} else {
	\HomeViet\Template_Tags::require_capability_message();
}
get_footer();