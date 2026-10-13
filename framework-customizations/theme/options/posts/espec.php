<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}
/**
 * Frameespec options
 *
 * @var array $options Fill this array with options to generate frameespec settings form in backend
 */

$options = array(
	'espec' => array(
		'context' => 'advanced',
		'title'   => 'Thông mặc định',
		'type'    => 'box',
        'options' => array(
			'espec_note' => array(
				'label' => 'Ghi chú',
				'type' => 'text'
			),
			'espec_zalo' => array(
				'label' => 'Link nhóm zalo',
				'type' => 'text'
			),
			'espec_url' => array(
				'label' => 'Link media gốc',
				'type' => 'text'
			),
			'espec_pcpath' => array(
				'label' => 'Thư mục',
				'type' => 'text',
			),
			'espec_url1' => array(
				'label' => 'Link 1',
				'type' => 'text'
			),
			'espec_url2' => array(
				'label' => 'Link 2',
				'type' => 'text'
			),
			'espec_url3' => array(
				'label' => 'Link 3',
				'type' => 'text'
			),
			'espec_url4' => array(
				'label' => 'Link 4',
				'type' => 'text'
			),
			'espec_url5' => array(
				'label' => 'Link 5',
				'type' => 'text'
			),
			'espec_url6' => array(
				'label' => 'Link 6',
				'type' => 'text'
			),
			'espec_url7' => array(
				'label' => 'Link 7',
				'type' => 'text'
			),
			'espec_url8' => array(
				'label' => 'Link 8',
				'type' => 'text'
			),
			'espec_url9' => array(
				'label' => 'Link 9',
				'type' => 'text'
			),
			'espec_url10' => array(
				'label' => 'Link 10',
				'type' => 'text'
			),
		),
	),
	'espec_content' => array(
		'context' => 'advanced',
		'title'   => 'Đề bài',
		'type'    => 'box',
        'options' => array(
        	'espec_content' => array(
				'label' => '',
				'desc'  => '',
				'type'  => 'wp-editor',
				'value' => '',
				'size' => 'large',
				'editor_height' => '400',
				'media_buttons' => false
			),
			'espec_content_voice' => array(
				'label' => 'File voice',
				'type' => 'upload',
				'images_only' => false,
				'files_ext' => array( 'mp3', 'wav' ),
			),
		),
	),
);