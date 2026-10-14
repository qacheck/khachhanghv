<?php
/**
 * Template Name: Đầu tư
 * 
 */
get_header();

$caps = ['edit_investments'=>'Chỉnh sửa', 'read_investments'=>'Chỉ xem'];
\HomeViet\Template_Tags::edit_users_can($caps);

\HomeViet\Template_Tags::permission_note();

if(current_user_can('read_investments') || current_user_can('edit_investments')) {
	global $current_investor;

	while (have_posts()) {
		the_post();
		\HomeViet\Modules\Registry::page_content('investment', $current_investor);
	}
} else {
	\HomeViet\Template_Tags::require_capability_message();
}
get_footer();