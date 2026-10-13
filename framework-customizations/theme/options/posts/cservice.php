<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}
/**
 * Framework options
 *
 * @var array $options Fill this array with options to generate framework settings form in backend
 */

$options = array(
	'cservice' => array(
		'context' => 'advanced',
		'title'   => 'Thông mặc định',
		'type'    => 'box',
        'options' => array(
        	'cservice_phone' => array(
				'label' => 'Số điện thoại',
				'type' => 'text'
			),
			'cservice_note' => array(
				'label' => 'Người kết nối',
				'type' => 'text'
			),
			'cservice_zalo' => array(
				'label' => 'Link nhóm zalo',
				'type' => 'text'
			),
			'cservice_url' => array(
				'label' => 'Link gốc',
				'type' => 'text'
			),
			'cservice_pcpath' => array(
				'label' => 'Thư mục',
				'type' => 'text',
			),
		),
	),
	'cservice_slides' => array(
		'context' => 'advanced',
		'title'   => 'Các ảnh Slice',
		'type'    => 'box',
        'options' => array(
        	'cservice_slides' => array(
				'type' => 'multi-upload',
				'label' => '',
				'images_only' => true,
				'files_ext' => array( 'png', 'jpg', 'jpeg', 'webp' ),
			),
		),
	),
	'cservice_files' => array(
		'context' => 'advanced',
		'title'   => 'Các file',
		'type'    => 'box',
        'options' => array(
			'cservice_file1' => array(
				'label' => 'File 1',
				'type' => 'upload',
				'images_only' => false,
				//'files_ext' => array( 'pdf' ),
			),
			'cservice_file2' => array(
				'label' => 'File 2',
				'type' => 'upload',
				'images_only' => false,
			),
			'cservice_file3' => array(
				'label' => 'File 3',
				'type' => 'upload',
				'images_only' => false,
			),
			'cservice_file4' => array(
				'label' => 'File 4',
				'type' => 'upload',
				'images_only' => false,
			),
			'cservice_file5' => array(
				'label' => 'File 5',
				'type' => 'upload',
				'images_only' => false,
			),
		),
	),
	'cservice_content' => array(
		'context' => 'advanced',
		'title'   => 'Đề bài',
		'type'    => 'box',
        'options' => array(
        	'cservice_content' => array(
				'label' => '',
				'desc'  => '',
				'type'  => 'wp-editor',
				'value' => '',
				'size' => 'large',
				'editor_height' => '400',
				'media_buttons' => false
			),
			'cservice_content_voice' => array(
				'label' => 'File voice',
				'type' => 'upload',
				'images_only' => false,
				'files_ext' => array( 'mp3', 'wav' ),
			),
		),
	),
);