<?php
// $shortcodes_extension = module hiện tại (Shortcode_Module::enqueue_assets)

wp_enqueue_style(
	'fw-shortcode-bidfurniture',
	$shortcodes_extension->locate_URI( '/shortcodes/bidfurniture/static/css/styles.css' ),
	['editor-buttons','jquery-ui-theme'],
	'1.2'
);

wp_enqueue_script(
	'fw-shortcode-bidfurniture',
	$shortcodes_extension->locate_URI('/shortcodes/bidfurniture/static/js/scripts.js'),
	['jquery','jquery-ui-sortable'],
	'1.4',
	true
);
