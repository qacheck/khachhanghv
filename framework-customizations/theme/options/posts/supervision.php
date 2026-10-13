<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}
/**
 * Framework options
 *
 * @var array $options Fill this array with options to generate framework settings form in backend
 */

$options = array(
	'supervision' => array(
		'context' => 'advanced',
		'title'   => 'Thông mặc định',
		'type'    => 'box',
        'options' => array(
        	'supervision_phone' => array(
				'label' => 'Số điện thoại',
				'type' => 'text'
			),
			'supervision_note' => array(
				'label' => 'Ghi chú',
				'type' => 'text'
			),
			'supervision_zalo' => array(
				'label' => 'Link nhóm zalo',
				'type' => 'text'
			),
			'supervision_url' => array(
				'label' => 'Link gốc',
				'type' => 'text'
			),
			'supervision_pcpath' => array(
				'label' => 'Thư mục',
				'type' => 'text',
			),
		),
	),
	'supervision_files' => array(
		'context' => 'advanced',
		'title'   => 'Các file',
		'type'    => 'box',
        'options' => array(
			'supervision_file1' => array(
				'label' => 'File 1',
				'type' => 'upload',
				'images_only' => false,
			),
			'supervision_file2' => array(
				'label' => 'File 2',
				'type' => 'upload',
				'images_only' => false,
			),
			'supervision_file3' => array(
				'label' => 'File 3',
				'type' => 'upload',
				'images_only' => false,
			),
			'supervision_file4' => array(
				'label' => 'File 4',
				'type' => 'upload',
				'images_only' => false,
			),
			'supervision_file5' => array(
				'label' => 'File 5',
				'type' => 'upload',
				'images_only' => false,
			),
		),
	),
	'supervision_content' => array(
		'context' => 'advanced',
		'title'   => 'Đề bài',
		'type'    => 'box',
        'options' => array(
        	'supervision_content' => array(
				'label' => '',
				'desc'  => '',
				'type'  => 'wp-editor',
				'value' => '',
				'size' => 'large',
				'editor_height' => '400',
				'media_buttons' => false
			),
			'supervision_content_voice' => array(
				'label' => 'File voice',
				'type' => 'upload',
				'images_only' => false,
				'files_ext' => array( 'mp3', 'wav' ),
			),
		),
	),
);