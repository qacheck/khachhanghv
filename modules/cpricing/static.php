<?php
// $shortcodes_extension = module hiện tại (Shortcode_Module::enqueue_assets)

wp_enqueue_style(
	'fw-shortcode-cpricing',
	$shortcodes_extension->locate_URI( '/shortcodes/cpricing/static/css/styles.css' ),
	['jquery-ui-theme'],
	'1.6'
);

wp_enqueue_script(
	'fw-shortcode-cpricing',
	$shortcodes_extension->locate_URI('/shortcodes/cpricing/static/js/scripts.js'),
	array('jquery','jquery-ui-sortable'),
	'2.0',
	true
);
