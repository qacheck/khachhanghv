<?php
/**
 * Template Name: Quy cách
 * 
 */
get_header();

$caps = [
	'read_abis'=>'Chỉ xem',
	'edit_abis'=>'Chỉnh sửa'
];
\HomeViet\Template_Tags::edit_users_can($caps);

\HomeViet\Template_Tags::permission_note();

if(current_user_can('read_abis') || current_user_can('edit_abis')) {
	global $current_abi_type;

	while (have_posts()) {
		the_post();
		\HomeViet\Modules\Registry::page_content('abi', $current_abi_type);
	}
} else {
	\HomeViet\Template_Tags::require_capability_message();
}
get_footer();