<?php
// $shortcodes_extension = module hiện tại (Shortcode_Module::enqueue_assets)

wp_enqueue_style(
	'fw-shortcode-dientuong',
	$shortcodes_extension->locate_URI( '/shortcodes/dientuong/static/css/styles.css' ),
	['jquery-ui-theme'],
	'1.2'
);

wp_enqueue_script(
	'fw-shortcode-dientuong',
	$shortcodes_extension->locate_URI('/shortcodes/dientuong/static/js/scripts.js'),
	['jquery','jquery-ui-sortable'],
	'1.3',
	true
);
