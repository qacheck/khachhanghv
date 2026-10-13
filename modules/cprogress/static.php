<?php
// $shortcodes_extension = module hiện tại (Shortcode_Module::enqueue_assets)

wp_enqueue_style(
	'fw-shortcode-cprogress',
	$shortcodes_extension->locate_URI( '/shortcodes/cprogress/static/css/styles.css' ),
	['jquery-ui-theme'],
	'1.5'
);

wp_enqueue_script(
	'fw-shortcode-cprogress',
	$shortcodes_extension->locate_URI('/shortcodes/cprogress/static/js/scripts.js'),
	['jquery','jquery-ui-sortable'],
	'2.0',
	true
);
