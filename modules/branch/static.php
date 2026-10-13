<?php
// $shortcodes_extension = module hiện tại (Shortcode_Module::enqueue_assets)

wp_enqueue_style(
	'fw-shortcode-branch',
	$shortcodes_extension->locate_URI( '/shortcodes/branch/static/css/styles.css' ),
	['jquery-ui-theme'],
	'0.1'
);

wp_enqueue_script(
	'fw-shortcode-branch',
	$shortcodes_extension->locate_URI('/shortcodes/branch/static/js/scripts.js'),
	['jquery','jquery-ui-sortable'],
	'0.1',
	true
);
