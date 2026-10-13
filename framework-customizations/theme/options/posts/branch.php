<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}
/**
 * Framebranch options
 *
 * @var array $options Fill this array with options to generate framebranch settings form in backend
 */

$options = array(
	'branch' => array(
		'context' => 'advanced',
		'title'   => 'Thông mặc định',
		'type'    => 'box',
        'options' => array(
			'branch_note' => array(
				'label' => 'Ghi chú',
				'type' => 'text'
			),
			'branch_zalo' => array(
				'label' => 'Link nhóm zalo',
				'type' => 'text'
			),
			'branch_url' => array(
				'label' => 'Link media gốc',
				'type' => 'text'
			),
			'branch_pcpath' => array(
				'label' => 'Thư mục',
				'type' => 'text',
			),
			'branch_url1' => array(
				'label' => 'Link 1',
				'type' => 'text'
			),
			'branch_url2' => array(
				'label' => 'Link 2',
				'type' => 'text'
			),
			'branch_url3' => array(
				'label' => 'Link 3',
				'type' => 'text'
			),
			'branch_url4' => array(
				'label' => 'Link 4',
				'type' => 'text'
			),
			'branch_url5' => array(
				'label' => 'Link 5',
				'type' => 'text'
			),
			'branch_url6' => array(
				'label' => 'Link 6',
				'type' => 'text'
			),
			'branch_url7' => array(
				'label' => 'Link 7',
				'type' => 'text'
			),
			'branch_url8' => array(
				'label' => 'Link 8',
				'type' => 'text'
			),
			'branch_url9' => array(
				'label' => 'Link 9',
				'type' => 'text'
			),
			'branch_url10' => array(
				'label' => 'Link 10',
				'type' => 'text'
			),
		),
	),
	'branch_content' => array(
		'context' => 'advanced',
		'title'   => 'Đề bài',
		'type'    => 'box',
        'options' => array(
        	'branch_content' => array(
				'label' => '',
				'desc'  => '',
				'type'  => 'wp-editor',
				'value' => '',
				'size' => 'large',
				'editor_height' => '400',
				'media_buttons' => false
			),
			'branch_content_voice' => array(
				'label' => 'File voice',
				'type' => 'upload',
				'images_only' => false,
				'files_ext' => array( 'mp3', 'wav' ),
			),
		),
	),
);