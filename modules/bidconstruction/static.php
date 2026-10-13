<?php
// $shortcodes_extension = module hiện tại (Shortcode_Module::enqueue_assets)

wp_enqueue_style(
	'fw-shortcode-bidconstruction',
	$shortcodes_extension->locate_URI( '/shortcodes/bidconstruction/static/css/styles.css' ),
	['jquery-ui-theme'],
	'1.2'
);

wp_enqueue_script(
	'fw-shortcode-bidconstruction',
	$shortcodes_extension->locate_URI('/shortcodes/bidconstruction/static/js/scripts.js'),
	['jquery','jquery-ui-sortable'],
	'1.4',
	true
);
