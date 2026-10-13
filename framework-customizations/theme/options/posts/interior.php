<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}
/**
 * Framework options
 *
 * @var array $options Fill this array with options to generate framework settings form in backend
 */

$options = array(
	'interior' => array(
		'context' => 'advanced',
		'title'   => 'Thông mặc định',
		'type'    => 'box',
        'options' => array(
        	'interior_phone' => array(
				'label' => 'Số điện thoại',
				'type' => 'text'
			),
			'interior_note' => array(
				'label' => 'Người kết nối',
				'type' => 'text'
			),
			'interior_zalo' => array(
				'label' => 'Link nhóm zalo',
				'type' => 'text'
			),
			'interior_url' => array(
				'label' => 'Link media gốc',
				'type' => 'text'
			),
			'interior_pcpath' => array(
				'label' => 'Thư mục',
				'type' => 'text',
			),
		),
	),
	'interior_slides' => array(
		'context' => 'advanced',
		'title'   => 'Các ảnh Slice',
		'type'    => 'box',
        'options' => array(
        	'interior_slides' => array(
				'type' => 'multi-upload',
				'label' => '',
				'images_only' => true,
				'files_ext' => array( 'png', 'jpg', 'jpeg', 'webp' ),
			),
		),
	),
	'interior_files' => array(
		'context' => 'advanced',
		'title'   => 'Các file',
		'type'    => 'box',
        'options' => array(
			'interior_file1' => array(
				'label' => 'File 1',
				'type' => 'upload',
				'images_only' => false,
			),
			'interior_file2' => array(
				'label' => 'File 2',
				'type' => 'upload',
				'images_only' => false,
			),
			'interior_file3' => array(
				'label' => 'File 3',
				'type' => 'upload',
				'images_only' => false,
			),
			'interior_file4' => array(
				'label' => 'File 4',
				'type' => 'upload',
				'images_only' => false,
			),
			'interior_file5' => array(
				'label' => 'File 5',
				'type' => 'upload',
				'images_only' => false,
			),
			'interior_file6' => array(
				'label' => 'File 6',
				'type' => 'upload',
				'images_only' => false,
			),
			'interior_file7' => array(
				'label' => 'File 7',
				'type' => 'upload',
				'images_only' => false,
			),
			'interior_file8' => array(
				'label' => 'File 8',
				'type' => 'upload',
				'images_only' => false,
			),
			'interior_file9' => array(
				'label' => 'File 9',
				'type' => 'upload',
				'images_only' => false,
			),
			'interior_file10' => array(
				'label' => 'File 10',
				'type' => 'upload',
				'images_only' => false,
			),
		),
	),
	'interior_content' => array(
		'context' => 'advanced',
		'title'   => 'Đề bài',
		'type'    => 'box',
        'options' => array(
        	'interior_content' => array(
				'label' => '',
				'desc'  => '',
				'type'  => 'wp-editor',
				'value' => '',
				'size' => 'large',
				'editor_height' => '400',
				'media_buttons' => false
			),
			'interior_content_voice' => array(
				'label' => 'File voice',
				'type' => 'upload',
				'images_only' => false,
				'files_ext' => array( 'mp3', 'wav' ),
			),
		),
	),
);