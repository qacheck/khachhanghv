<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}
/**
 * Framework options
 *
 * @var array $options Fill this array with options to generate framework settings form in backend
 */

$options = array(
	'architecture' => array(
		'context' => 'advanced',
		'title'   => 'Thông mặc định',
		'type'    => 'box',
        'options' => array(
        	'architecture_phone' => array(
				'label' => 'Số điện thoại',
				'type' => 'text'
			),
			'architecture_note' => array(
				'label' => 'Người kết nối',
				'type' => 'text'
			),
			'architecture_zalo' => array(
				'label' => 'Link nhóm zalo',
				'type' => 'text'
			),
			'architecture_url' => array(
				'label' => 'Link media gốc',
				'type' => 'text'
			),
			'architecture_pcpath' => array(
				'label' => 'Thư mục',
				'type' => 'text',
			),
		),
	),
	'architecture_slides' => array(
		'context' => 'advanced',
		'title'   => 'Các ảnh Slice',
		'type'    => 'box',
        'options' => array(
        	'architecture_slides' => array(
				'type' => 'multi-upload',
				'label' => '',
				'images_only' => true,
				'files_ext' => array( 'png', 'jpg', 'jpeg', 'webp' ),
			),
		),
	),
	'architecture_files' => array(
		'context' => 'advanced',
		'title'   => 'Các file',
		'type'    => 'box',
        'options' => array(
			'architecture_file1' => array(
				'label' => 'File 1',
				'type' => 'upload',
				'images_only' => false,
			),
			'architecture_file2' => array(
				'label' => 'File 2',
				'type' => 'upload',
				'images_only' => false,
			),
			'architecture_file3' => array(
				'label' => 'File 3',
				'type' => 'upload',
				'images_only' => false,
			),
			'architecture_file4' => array(
				'label' => 'File 4',
				'type' => 'upload',
				'images_only' => false,
			),
			'architecture_file5' => array(
				'label' => 'File 5',
				'type' => 'upload',
				'images_only' => false,
			),
			'architecture_file6' => array(
				'label' => 'File 6',
				'type' => 'upload',
				'images_only' => false,
			),
			'architecture_file7' => array(
				'label' => 'File 7',
				'type' => 'upload',
				'images_only' => false,
			),
			'architecture_file8' => array(
				'label' => 'File 8',
				'type' => 'upload',
				'images_only' => false,
			),
			'architecture_file9' => array(
				'label' => 'File 9',
				'type' => 'upload',
				'images_only' => false,
			),
			'architecture_file10' => array(
				'label' => 'File 10',
				'type' => 'upload',
				'images_only' => false,
			),
		),
	),
	'architecture_content' => array(
		'context' => 'advanced',
		'title'   => 'Đề bài',
		'type'    => 'box',
        'options' => array(
        	'architecture_content' => array(
				'label' => '',
				'desc'  => '',
				'type'  => 'wp-editor',
				'value' => '',
				'size' => 'large',
				'editor_height' => '400',
				'media_buttons' => false
			),
			'architecture_content_voice' => array(
				'label' => 'File voice',
				'type' => 'upload',
				'images_only' => false,
				'files_ext' => array( 'mp3', 'wav' ),
			),
		),
	),
);