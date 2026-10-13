<?php
// $shortcodes_extension = module hiện tại (Shortcode_Module::enqueue_assets)

wp_enqueue_style(
	'fw-shortcode-dconstruction',
	$shortcodes_extension->locate_URI( '/shortcodes/dconstruction/static/css/styles.css' ),
	['jquery-ui-theme'],
	'1.2'
);

wp_enqueue_script(
	'fw-shortcode-dconstruction',
	$shortcodes_extension->locate_URI('/shortcodes/dconstruction/static/js/scripts.js'),
	['jquery','jquery-ui-sortable'],
	'1.3',
	true
);
