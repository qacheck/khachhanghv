<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}
/**
 * Frameadvisory options
 *
 * @var array $options Fill this array with options to generate frameadvisory settings form in backend
 */

$options = array(
	'advisory' => array(
		'context' => 'advanced',
		'title'   => 'Thông mặc định',
		'type'    => 'box',
        'options' => array(
			'advisory_note' => array(
				'label' => 'Ghi chú',
				'type' => 'text'
			),
			'advisory_zalo' => array(
				'label' => 'Link nhóm zalo',
				'type' => 'text'
			),
			'advisory_url' => array(
				'label' => 'Link media gốc',
				'type' => 'text'
			),
			'advisory_url1' => array(
				'label' => 'Link 1',
				'type' => 'text'
			),
			'advisory_url2' => array(
				'label' => 'Link 2',
				'type' => 'text'
			),
			'advisory_url3' => array(
				'label' => 'Link 3',
				'type' => 'text'
			),
			'advisory_url4' => array(
				'label' => 'Link 4',
				'type' => 'text'
			),
			'advisory_url5' => array(
				'label' => 'Link 5',
				'type' => 'text'
			),
			'advisory_url6' => array(
				'label' => 'Link 6',
				'type' => 'text'
			),
			'advisory_url7' => array(
				'label' => 'Link 7',
				'type' => 'text'
			),
			'advisory_url8' => array(
				'label' => 'Link 8',
				'type' => 'text'
			),
			'advisory_url9' => array(
				'label' => 'Link 9',
				'type' => 'text'
			),
			'advisory_url10' => array(
				'label' => 'Link 10',
				'type' => 'text'
			),
			'advisory_pcpath' => array(
				'label' => 'Thư mục',
				'type' => 'text',
			),
		),
	),
	'advisory_content' => array(
		'context' => 'advanced',
		'title'   => 'Đề bài',
		'type'    => 'box',
        'options' => array(
        	'advisory_content' => array(
				'label' => '',
				'desc'  => '',
				'type'  => 'wp-editor',
				'value' => '',
				'size' => 'large',
				'editor_height' => '400',
				'media_buttons' => false
			),
			'advisory_content_voice' => array(
				'label' => 'File voice',
				'type' => 'upload',
				'images_only' => false,
				'files_ext' => array( 'mp3', 'wav' ),
			),
		),
	),
);