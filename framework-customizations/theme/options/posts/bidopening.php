<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}
/**
 * Framebidopening options
 *
 * @var array $options Fill this array with options to generate framebidopening settings form in backend
 */

$options = array(
	'bidopening' => array(
		'context' => 'advanced',
		'title'   => 'Thông mặc định',
		'type'    => 'box',
        'options' => array(
			'bidopening_note' => array(
				'label' => 'Ghi chú',
				'type' => 'text'
			),
			'bidopening_zalo' => array(
				'label' => 'Link nhóm zalo',
				'type' => 'text'
			),
			'bidopening_url' => array(
				'label' => 'Link media gốc',
				'type' => 'text'
			),
			'bidopening_pcpath' => array(
				'label' => 'Thư mục',
				'type' => 'text',
			),
			'bidopening_url1' => array(
				'label' => 'Link 1',
				'type' => 'text'
			),
			'bidopening_url2' => array(
				'label' => 'Link 2',
				'type' => 'text'
			),
			'bidopening_url3' => array(
				'label' => 'Link 3',
				'type' => 'text'
			),
			'bidopening_url4' => array(
				'label' => 'Link 4',
				'type' => 'text'
			),
			'bidopening_url5' => array(
				'label' => 'Link 5',
				'type' => 'text'
			),
			'bidopening_url6' => array(
				'label' => 'Link 6',
				'type' => 'text'
			),
			'bidopening_url7' => array(
				'label' => 'Link 7',
				'type' => 'text'
			),
			'bidopening_url8' => array(
				'label' => 'Link 8',
				'type' => 'text'
			),
			'bidopening_url9' => array(
				'label' => 'Link 9',
				'type' => 'text'
			),
			'bidopening_url10' => array(
				'label' => 'Link 10',
				'type' => 'text'
			),
		),
	),
	'bidopening_content' => array(
		'context' => 'advanced',
		'title'   => 'Đề bài',
		'type'    => 'box',
        'options' => array(
        	'bidopening_content' => array(
				'label' => '',
				'desc'  => '',
				'type'  => 'wp-editor',
				'value' => '',
				'size' => 'large',
				'editor_height' => '400',
				'media_buttons' => false
			),
			'bidopening_content_voice' => array(
				'label' => 'File voice',
				'type' => 'upload',
				'images_only' => false,
				'files_ext' => array( 'mp3', 'wav' ),
			),
		),
	),
);