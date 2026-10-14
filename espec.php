<?php
/**
 * Template Name: SPEC Ngoại thất
 * 
 */
get_header();

$caps = ['edit_especs'=>'Chỉnh sửa', 'read_especs'=>'Chỉ xem'];
\HomeViet\Template_Tags::edit_users_can($caps);

\HomeViet\Template_Tags::permission_note();

if(current_user_can('read_especs') || current_user_can('edit_especs')) {
	global $current_estyle;

	while (have_posts()) {
		the_post();
		\HomeViet\Modules\Registry::page_content('espec', $current_estyle);
	}
} else {
	\HomeViet\Template_Tags::require_capability_message();
}
get_footer();