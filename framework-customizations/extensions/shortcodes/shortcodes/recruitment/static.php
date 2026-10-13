<?php
$shortcodes_extension = fw_ext( 'shortcodes' );

wp_enqueue_style(
	'fw-shortcode-recruitment',
	$shortcodes_extension->locate_URI( '/shortcodes/recruitment/static/css/styles.css' ),
	['jquery-ui-theme'],
	'1.1'
);

wp_enqueue_script(
	'fw-shortcode-recruitment',
	$shortcodes_extension->locate_URI('/shortcodes/recruitment/static/js/scripts.js'),
	['jquery','jquery-ui-sortable'],
	'1.1',
	true
);
