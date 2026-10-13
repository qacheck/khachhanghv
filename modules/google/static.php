<?php
// $shortcodes_extension = module hiện tại (Shortcode_Module::enqueue_assets)

wp_enqueue_style(
	'fw-shortcode-google',
	$shortcodes_extension->locate_URI( '/shortcodes/google/static/css/styles.css' ),
	['jquery-ui-theme'],
	'1.0'
);

wp_enqueue_script(
	'fw-shortcode-google',
	$shortcodes_extension->locate_URI('/shortcodes/google/static/js/scripts.js'),
	['jquery','jquery-ui-sortable'],
	'1.1',
	true
);
