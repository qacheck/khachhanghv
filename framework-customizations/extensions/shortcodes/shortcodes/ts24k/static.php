<?php
$shortcodes_extension = fw_ext( 'shortcodes' );

wp_enqueue_style(
	'fw-shortcode-ts24k',
	$shortcodes_extension->locate_URI( '/shortcodes/ts24k/static/css/styles.css' ),
	['jquery-ui-theme'],
	'1.0'
);

wp_enqueue_script(
	'fw-shortcode-ts24k',
	$shortcodes_extension->locate_URI('/shortcodes/ts24k/static/js/scripts.js'),
	['jquery','jquery-ui-sortable'],
	'1.0',
	true
);
