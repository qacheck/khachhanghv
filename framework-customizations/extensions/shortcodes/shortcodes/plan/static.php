<?php
$shortcodes_extension = fw_ext( 'shortcodes' );

wp_enqueue_style(
	'fw-shortcode-plan',
	$shortcodes_extension->locate_URI( '/shortcodes/plan/static/css/styles.css' ),
	['jquery-ui-theme'],
	'1.1'
);

wp_enqueue_script(
	'fw-shortcode-plan',
	$shortcodes_extension->locate_URI('/shortcodes/plan/static/js/scripts.js'),
	['jquery','jquery-ui-sortable'],
	'1.1',
	true
);
