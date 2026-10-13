<?php
// $shortcodes_extension = module hiện tại (Shortcode_Module::enqueue_assets)

wp_enqueue_style(
	'fw-shortcode-bidopening',
	$shortcodes_extension->locate_URI( '/shortcodes/bidopening/static/css/styles.css' ),
	['jquery-ui-theme'],
	'0.1'
);

wp_enqueue_script(
	'fw-shortcode-bidopening',
	$shortcodes_extension->locate_URI('/shortcodes/bidopening/static/js/scripts.js'),
	['jquery','jquery-ui-sortable'],
	'0.2',
	true
);
