<?php
$shortcodes_extension = fw_ext( 'shortcodes' );

wp_enqueue_style(
	'fw-shortcode-notion',
	$shortcodes_extension->locate_URI( '/shortcodes/notion/static/css/styles.css' ),
	['jquery-ui-theme'],
	'1.0'
);

wp_enqueue_script(
	'fw-shortcode-notion',
	$shortcodes_extension->locate_URI('/shortcodes/notion/static/js/scripts.js'),
	['jquery','jquery-ui-sortable'],
	'1.0',
	true
);
