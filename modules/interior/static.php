<?php
// $shortcodes_extension = module hiện tại (Shortcode_Module::enqueue_assets)

wp_enqueue_style(
	'fw-shortcode-interior',
	$shortcodes_extension->locate_URI( '/shortcodes/interior/static/css/style.css' ),
	['jquery-ui-theme'],
	'1.0'
);

wp_enqueue_script(
	'fw-shortcode-interior',
	$shortcodes_extension->locate_URI('/shortcodes/interior/static/js/script.js'),
	['jquery','jquery-ui-sortable'],
	'1.1',
	true
);
