<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}
/**
 * Framework options
 *
 * @var array $options Fill this array with options to generate framework settings form in backend
 */

$options = array(
	'address' => array(
		'label' => 'Địa chỉ',
		'desc'  => '',
		'type'  => 'text',
	),
	'province' => array(
		'label' => 'Tỉnh thành',
		'desc'  => '',
		'type'  => 'multi-select',
		'population' => 'taxonomy',
		'source' => 'province',
		'limit' => 1,
		'fw-storage' => array(
			'type' => 'term-meta',
			'term-meta' => 'province',
		),
	),
	// 'info' => array(
	// 	'label' => 'Thôn tin thêm',
	// 	'desc'  => '',
	// 	'type'  => 'wp-editor',
	// 	'value' => '',
	// 	'size' => 'large',
	// 	'editor_height' => '400',
	// 	'media_buttons' => false
	// ),
);
