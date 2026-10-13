<?php
// $shortcodes_extension = module hiện tại (Shortcode_Module::enqueue_assets)

wp_enqueue_style(
	'fw-shortcode-pprogress',
	$shortcodes_extension->locate_URI( '/shortcodes/pprogress/static/css/styles.css' ),
	['jquery-ui-theme'],
	'0.2'
);

wp_enqueue_script(
	'fw-shortcode-pprogress',
	$shortcodes_extension->locate_URI('/shortcodes/pprogress/static/js/scripts.js'),
	['jquery','jquery-ui-sortable'],
	'0.2',
	true
);
