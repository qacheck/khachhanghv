<?php
/**
 * Template Name: Dữ liệu
 * 
 */
get_header();

$caps = ['edit_datas'=>'Chỉnh sửa', 'read_datas'=>'Chỉ xem'];
\HomeViet\Template_Tags::edit_users_can($caps);

\HomeViet\Template_Tags::permission_note();

if(current_user_can( 'read_datas' ) || current_user_can( 'edit_datas' )) {
	while (have_posts()) {
		the_post();
		\HomeViet\Modules\Registry::page_content('data');
	}
} else {
	\HomeViet\Template_Tags::require_capability_message();
}

get_footer();