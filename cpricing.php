<?php
/**
 * Template Name: Nhà thầu
 * 
 */
get_header();

$caps = ['edit_cpricings'=>'Chỉnh sửa','read_cpricings'=>'Chỉ xem'];
\HomeViet\Template_Tags::edit_users_can($caps);

\HomeViet\Template_Tags::permission_note();

if(current_user_can('read_cpricings')||current_user_can('edit_cpricings')) {
	global $current_client;

	while (have_posts()) {
		the_post();
		\HomeViet\Modules\Registry::page_content('cpricing', $current_client);
	}
} else {
	\HomeViet\Template_Tags::require_capability_message();
}

get_footer();