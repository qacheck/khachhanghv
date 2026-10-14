<?php
/**
 * Template Name: Thi công đồ gỗ
 * 
 */
get_header();

$caps = ['edit_pprogresss'=>'Chỉnh sửa', 'read_pprogresss'=>'Chỉ xem'];
\HomeViet\Template_Tags::edit_users_can($caps);

\HomeViet\Template_Tags::permission_note();

if(current_user_can('read_pprogresss') || current_user_can('edit_pprogresss')) {
	global $current_ppcustomer;

	while (have_posts()) {
		the_post();
		\HomeViet\Modules\Registry::page_content('pprogress', $current_ppcustomer);
	}
} else {
	\HomeViet\Template_Tags::require_capability_message();
}
get_footer();