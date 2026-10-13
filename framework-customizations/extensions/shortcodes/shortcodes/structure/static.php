<?php
$shortcodes_extension = fw_ext( 'shortcodes' );

wp_enqueue_style(
	'fw-shortcode-structure',
	$shortcodes_extension->locate_URI( '/shortcodes/structure/static/css/styles.css' ),
	['jquery-ui-theme'],
	'1.2'
);

wp_enqueue_script(
	'fw-shortcode-structure',
	$shortcodes_extension->locate_URI('/shortcodes/structure/static/js/scripts.js'),
	['jquery','jquery-ui-sortable'],
	'1.3',
	true
);
