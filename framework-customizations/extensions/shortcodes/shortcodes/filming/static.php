<?php
$shortcodes_extension = fw_ext( 'shortcodes' );

wp_enqueue_style(
	'fw-shortcode-filming',
	$shortcodes_extension->locate_URI( '/shortcodes/filming/static/css/styles.css' ),
	['jquery-ui-theme'],
	'1.1'
);

wp_enqueue_script(
	'fw-shortcode-filming',
	$shortcodes_extension->locate_URI('/shortcodes/filming/static/js/scripts.js'),
	['jquery','jquery-ui-sortable'],
	'1.1',
	true
);
