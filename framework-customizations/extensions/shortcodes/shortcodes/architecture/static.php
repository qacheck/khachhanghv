<?php
$shortcodes_extension = fw_ext( 'shortcodes' );

wp_enqueue_style(
	'fw-shortcode-architecture',
	$shortcodes_extension->locate_URI( '/shortcodes/architecture/static/css/style.css' ),
	['jquery-ui-theme'],
	'1.0'
);

wp_enqueue_script(
	'fw-shortcode-architecture',
	$shortcodes_extension->locate_URI('/shortcodes/architecture/static/js/script.js'),
	['jquery','jquery-ui-sortable'],
	'1.3',
	true
);
