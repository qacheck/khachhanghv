<?php
$shortcodes_extension = fw_ext( 'shortcodes' );

wp_enqueue_style(
	'fw-shortcode-documents',
	$shortcodes_extension->locate_URI( '/shortcodes/documents/static/css/styles.css' ),
	['jquery-ui-theme'],
	'1.2'
);

wp_enqueue_script(
	'fw-shortcode-documents',
	$shortcodes_extension->locate_URI('/shortcodes/documents/static/js/scripts.js'),
	['jquery','jquery-ui-sortable'],
	'1.3',
	true
);
