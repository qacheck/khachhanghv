<?php
// $shortcodes_extension = module hiện tại (Shortcode_Module::enqueue_assets)

wp_enqueue_style(
	'fw-shortcode-concept',
	$shortcodes_extension->locate_URI( '/shortcodes/concept/static/css/styles.css' ),
	['jquery-ui-theme'],
	'0.10'
);

wp_enqueue_script(
	'fw-shortcode-concept',
	$shortcodes_extension->locate_URI('/shortcodes/concept/static/js/scripts.js'),
	['jquery','jquery-ui-sortable'],
	'0.12',
	true
);
