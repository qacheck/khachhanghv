<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}
/**
 * Framework options
 *
 * @var array $options Fill this array with options to generate framework settings form in backend
 */

$options = array(
	'branding' => array(
		'context' => 'advanced',
		'title'   => 'Thông mặc định',
		'type'    => 'box',
        'options' => array(
        	'branding_phone' => array(
				'label' => 'Số điện thoại',
				'type' => 'text'
			),
			'branding_note' => array(
				'label' => 'Người kết nối',
				'type' => 'text'
			),
			'branding_zalo' => array(
				'label' => 'Link nhóm zalo',
				'type' => 'text'
			),
			'branding_url' => array(
				'label' => 'Link gốc',
				'type' => 'text'
			),
			'branding_pcpath' => array(
				'label' => 'Thư mục',
				'type' => 'text',
			),
		),
	),
	'branding_slides' => array(
		'context' => 'advanced',
		'title'   => 'Các ảnh Slice',
		'type'    => 'box',
        'options' => array(
        	'branding_slides' => array(
				'type' => 'multi-upload',
				'label' => '',
				'images_only' => true,
				'files_ext' => array( 'png', 'jpg', 'jpeg', 'webp' ),
			),
		),
	),
	'branding_files' => array(
		'context' => 'advanced',
		'title'   => 'Các file',
		'type'    => 'box',
        'options' => array(
			'branding_file1' => array(
				'label' => 'File 1',
				'type' => 'upload',
				'images_only' => false,
				//'files_ext' => array( 'pdf' ),
			),
			'branding_file2' => array(
				'label' => 'File 2',
				'type' => 'upload',
				'images_only' => false,
			),
			'branding_file3' => array(
				'label' => 'File 3',
				'type' => 'upload',
				'images_only' => false,
			),
			'branding_file4' => array(
				'label' => 'File 4',
				'type' => 'upload',
				'images_only' => false,
			),
			'branding_file5' => array(
				'label' => 'File 5',
				'type' => 'upload',
				'images_only' => false,
			),
		),
	),
	'branding_content' => array(
		'context' => 'advanced',
		'title'   => 'Đề bài',
		'type'    => 'box',
        'options' => array(
        	'branding_content' => array(
				'label' => '',
				'desc'  => '',
				'type'  => 'wp-editor',
				'value' => '',
				'size' => 'large',
				'editor_height' => '400',
				'media_buttons' => false
			),
			'branding_content_voice' => array(
				'label' => 'File voice',
				'type' => 'upload',
				'images_only' => false,
				'files_ext' => array( 'mp3', 'wav' ),
			),
		),
	),
);