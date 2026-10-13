<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}
/**
 * Frameispec options
 *
 * @var array $options Fill this array with options to generate frameispec settings form in backend
 */

$options = array(
	'ispec' => array(
		'context' => 'advanced',
		'title'   => 'Thông mặc định',
		'type'    => 'box',
        'options' => array(
			'ispec_note' => array(
				'label' => 'Ghi chú',
				'type' => 'text'
			),
			'ispec_zalo' => array(
				'label' => 'Link nhóm zalo',
				'type' => 'text'
			),
			'ispec_url' => array(
				'label' => 'Link media gốc',
				'type' => 'text'
			),
			'ispec_pcpath' => array(
				'label' => 'Thư mục',
				'type' => 'text',
			),
			'ispec_url1' => array(
				'label' => 'Link 1',
				'type' => 'text'
			),
			'ispec_url2' => array(
				'label' => 'Link 2',
				'type' => 'text'
			),
			'ispec_url3' => array(
				'label' => 'Link 3',
				'type' => 'text'
			),
			'ispec_url4' => array(
				'label' => 'Link 4',
				'type' => 'text'
			),
			'ispec_url5' => array(
				'label' => 'Link 5',
				'type' => 'text'
			),
			'ispec_url6' => array(
				'label' => 'Link 6',
				'type' => 'text'
			),
			'ispec_url7' => array(
				'label' => 'Link 7',
				'type' => 'text'
			),
			'ispec_url8' => array(
				'label' => 'Link 8',
				'type' => 'text'
			),
			'ispec_url9' => array(
				'label' => 'Link 9',
				'type' => 'text'
			),
			'ispec_url10' => array(
				'label' => 'Link 10',
				'type' => 'text'
			),
		),
	),
	'ispec_content' => array(
		'context' => 'advanced',
		'title'   => 'Đề bài',
		'type'    => 'box',
        'options' => array(
        	'ispec_content' => array(
				'label' => '',
				'desc'  => '',
				'type'  => 'wp-editor',
				'value' => '',
				'size' => 'large',
				'editor_height' => '400',
				'media_buttons' => false
			),
			'ispec_content_voice' => array(
				'label' => 'File voice',
				'type' => 'upload',
				'images_only' => false,
				'files_ext' => array( 'mp3', 'wav' ),
			),
		),
	),
);