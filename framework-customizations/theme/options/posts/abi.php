<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}
/**
 * Frameabi options
 *
 * @var array $options Fill this array with options to generate frameabi settings form in backend
 */

$options = array(
	'abi' => array(
		'context' => 'advanced',
		'title'   => 'Thông mặc định',
		'type'    => 'box',
        'options' => array(
			'abi_note' => array(
				'label' => 'Ghi chú',
				'type' => 'text'
			),
			'abi_zalo' => array(
				'label' => 'Link nhóm zalo',
				'type' => 'text'
			),
			'abi_url' => array(
				'label' => 'Link media gốc',
				'type' => 'text'
			),
			'abi_pcpath' => array(
				'label' => 'Thư mục',
				'type' => 'text',
			),
			'abi_url1' => array(
				'label' => 'Link 1',
				'type' => 'text'
			),
			'abi_url2' => array(
				'label' => 'Link 2',
				'type' => 'text'
			),
			'abi_url3' => array(
				'label' => 'Link 3',
				'type' => 'text'
			),
			'abi_url4' => array(
				'label' => 'Link 4',
				'type' => 'text'
			),
			'abi_url5' => array(
				'label' => 'Link 5',
				'type' => 'text'
			),
			'abi_url6' => array(
				'label' => 'Link 6',
				'type' => 'text'
			),
			'abi_url7' => array(
				'label' => 'Link 7',
				'type' => 'text'
			),
			'abi_url8' => array(
				'label' => 'Link 8',
				'type' => 'text'
			),
			'abi_url9' => array(
				'label' => 'Link 9',
				'type' => 'text'
			),
			'abi_url10' => array(
				'label' => 'Link 10',
				'type' => 'text'
			),
		),
	),
	'abi_content' => array(
		'context' => 'advanced',
		'title'   => 'Đề bài',
		'type'    => 'box',
        'options' => array(
        	'abi_content' => array(
				'label' => '',
				'desc'  => '',
				'type'  => 'wp-editor',
				'value' => '',
				'size' => 'large',
				'editor_height' => '400',
				'media_buttons' => false
			),
			'abi_content_voice' => array(
				'label' => 'File voice',
				'type' => 'upload',
				'images_only' => false,
				'files_ext' => array( 'mp3', 'wav' ),
			),
		),
	),
);