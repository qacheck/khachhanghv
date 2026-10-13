<?php
/**
 * Template Name: Kinh doanh
 * 
 */
get_header();

$caps = [
	'read_adverts'=>'Chỉ xem',
	'edit_adverts'=>'Chỉnh sửa'
];
\HomeViet\Template_Tags::edit_users_can($caps);

\HomeViet\Template_Tags::permission_note();

if(current_user_can('read_adverts') || current_user_can('edit_adverts')) {
	global $current_version;

	while (have_posts()) {
		the_post();
		\HomeViet\Modules\Registry::page_content('advert', $current_version);
	}
} else {
	\HomeViet\Template_Tags::require_capability_message();
}
get_footer();