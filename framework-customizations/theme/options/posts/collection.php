<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}
/**
 * Framework options
 *
 * @var array $options Fill this array with options to generate framework settings form in backend
 */

$options = array(
	'collection' => array(
		'context' => 'advanced',
		'title'   => 'Thông mặc định',
		'type'    => 'box',
        'options' => array(
        	'collection_phone' => array(
				'label' => 'Số điện thoại',
				'type' => 'text'
			),
			'collection_note' => array(
				'label' => 'Ghi chú',
				'type' => 'text'
			),
			'collection_zalo' => array(
				'label' => 'Link nhóm zalo',
				'type' => 'text'
			),
			'collection_url' => array(
				'label' => 'Link gốc',
				'type' => 'text'
			),
			'collection_pcpath' => array(
				'label' => 'Thư mục',
				'type' => 'text',
			),
		),
	),
	'collection_files' => array(
		'context' => 'advanced',
		'title'   => 'Các file',
		'type'    => 'box',
        'options' => array(
			'collection_file1' => array(
				'label' => 'File 1',
				'type' => 'upload',
				'images_only' => false,
			),
			'collection_file2' => array(
				'label' => 'File 2',
				'type' => 'upload',
				'images_only' => false,
			),
			'collection_file3' => array(
				'label' => 'File 3',
				'type' => 'upload',
				'images_only' => false,
			),
			'collection_file4' => array(
				'label' => 'File 4',
				'type' => 'upload',
				'images_only' => false,
			),
			'collection_file5' => array(
				'label' => 'File 5',
				'type' => 'upload',
				'images_only' => false,
			),
		),
	),
	'collection_content' => array(
		'context' => 'advanced',
		'title'   => 'Đề bài',
		'type'    => 'box',
        'options' => array(
        	'collection_content' => array(
				'label' => '',
				'desc'  => '',
				'type'  => 'wp-editor',
				'value' => '',
				'size' => 'large',
				'editor_height' => '400',
				'media_buttons' => false
			),
			'collection_content_voice' => array(
				'label' => 'File voice',
				'type' => 'upload',
				'images_only' => false,
				'files_ext' => array( 'mp3', 'wav' ),
			),
		),
	),
);