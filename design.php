<?php
/**
 * Template Name: Quy cách hồ sơ
 * 
 */
get_header();

$caps = ['edit_designs'=>'Chỉnh sửa', 'read_designs'=>'Chỉ xem'];
\HomeViet\Template_Tags::edit_users_can($caps);

\HomeViet\Template_Tags::permission_note();

if(current_user_can('read_designs') || current_user_can('edit_designs')) {
	while (have_posts()) {
		the_post();
		\HomeViet\Modules\Registry::page_content('design');
	}
} else {
	\HomeViet\Template_Tags::require_capability_message();
}

get_footer();