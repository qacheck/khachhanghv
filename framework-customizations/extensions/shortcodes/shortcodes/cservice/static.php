<?php
$shortcodes_extension = fw_ext( 'shortcodes' );

wp_enqueue_style(
	'fw-shortcode-cservice',
	$shortcodes_extension->locate_URI( '/shortcodes/cservice/static/css/styles.css' ),
	['photoswipe','jquery-ui-theme'],
	'1.0'
);

wp_enqueue_script(
	'fw-shortcode-cservice',
	$shortcodes_extension->locate_URI('/shortcodes/cservice/static/js/scripts.js'),
	['jquery','photoswipe-lightbox','jquery-ui-sortable'],
	'1.0',
	true
);
