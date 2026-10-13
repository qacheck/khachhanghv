<?php
// $shortcodes_extension = module hiện tại (Shortcode_Module::enqueue_assets)

wp_enqueue_style(
	'fw-shortcode-connection',
	$shortcodes_extension->locate_URI( '/shortcodes/connection/static/css/styles.css' ),
	['jquery-ui-theme'],
	'0.10'
);

wp_enqueue_script(
	'fw-shortcode-connection',
	$shortcodes_extension->locate_URI('/shortcodes/connection/static/js/scripts.js'),
	['jquery','jquery-ui-sortable'],
	'0.14',
	true
);
