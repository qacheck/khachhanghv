<?php
// $shortcodes_extension = module hiện tại (Shortcode_Module::enqueue_assets)

wp_enqueue_style(
	'fw-shortcode-cservice',
	$shortcodes_extension->locate_URI( '/shortcodes/cservice/static/css/styles.css' ),
	['photoswipe','jquery-ui-theme'],
	'1.0'
);

wp_enqueue_script(
	'fw-shortcode-cservice',
	$shortcodes_extension->locate_URI('/shortcodes/cservice/static/js/scripts.js'),
	['jquery','photoswipe-lightbox','jquery-ui-sortable'],
	'1.0',
	true
);
