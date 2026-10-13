<?php
$shortcodes_extension = fw_ext( 'shortcodes' );

wp_enqueue_style(
	'fw-shortcode-econstruction',
	$shortcodes_extension->locate_URI( '/shortcodes/econstruction/static/css/styles.css' ),
	['jquery-ui-theme'],
	'1.3'
);

wp_enqueue_script(
	'fw-shortcode-econstruction',
	$shortcodes_extension->locate_URI('/shortcodes/econstruction/static/js/scripts.js'),
	['jquery','jquery-ui-sortable'],
	'1.3',
	true
);
