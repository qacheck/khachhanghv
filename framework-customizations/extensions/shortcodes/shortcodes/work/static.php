<?php
$shortcodes_extension = fw_ext( 'shortcodes' );

wp_enqueue_style(
	'fw-shortcode-work',
	$shortcodes_extension->locate_URI( '/shortcodes/work/static/css/styles.css' ),
	['jquery-ui-theme'],
	'0.2'
);

wp_enqueue_script(
	'fw-shortcode-work',
	$shortcodes_extension->locate_URI('/shortcodes/work/static/js/scripts.js'),
	['jquery','jquery-ui-sortable'],
	'0.2',
	true
);
