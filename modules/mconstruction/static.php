<?php
// $shortcodes_extension = module hiện tại (Shortcode_Module::enqueue_assets)

wp_enqueue_style(
	'fw-shortcode-mconstruction',
	$shortcodes_extension->locate_URI( '/shortcodes/mconstruction/static/css/styles.css' ),
	['jquery-ui-theme'],
	'1.1'
);

wp_enqueue_script(
	'fw-shortcode-mconstruction',
	$shortcodes_extension->locate_URI('/shortcodes/mconstruction/static/js/scripts.js'),
	['jquery','jquery-ui-sortable'],
	'1.1',
	true
);
