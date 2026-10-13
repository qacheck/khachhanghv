<?php
/**
 * Template Name: Giám sát
 * 
 */
get_header();

$caps = ['edit_supervisions'=>'Chỉnh sửa', 'read_supervisions'=>'Chỉ xem'];
\HomeViet\Template_Tags::edit_users_can($caps);

\HomeViet\Template_Tags::permission_note();

if(current_user_can( 'read_supervisions' ) || current_user_can( 'edit_supervisions' )) {
	while (have_posts()) {
		the_post();
		\HomeViet\Modules\Registry::page_content('supervision');
	}
} else {
	\HomeViet\Template_Tags::require_capability_message();
}

get_footer();