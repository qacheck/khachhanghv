<?php
/**
 * Template Name: Hợp đồng
 * 
 */
get_header();

$caps = ['edit_contracts'=>'Chỉnh sửa', 'read_contracts'=>'Chỉ xem'];
\HomeViet\Template_Tags::edit_users_can($caps);

\HomeViet\Template_Tags::permission_note();

if(current_user_can( 'read_contracts' ) || current_user_can( 'edit_contracts' )) {

	global $current_client;

	while (have_posts()) {
		the_post();
		\HomeViet\Modules\Registry::page_content('contract', $current_client);
	}
} else {
	\HomeViet\Template_Tags::require_capability_message();
}

get_footer();