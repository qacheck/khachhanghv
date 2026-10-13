<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}
/**
 * Framework options
 *
 * @var array $options Fill this array with options to generate framework settings form in backend
 */

$options = array(
	'video' => array(
		'context' => 'advanced',
		'title'   => 'Thông mặc định',
		'type'    => 'box',
        'options' => array(
        	'video_phone' => array(
				'label' => 'Số điện thoại',
				'type' => 'text'
			),
			'video_note' => array(
				'label' => 'Ghi chú',
				'type' => 'text'
			),
			'video_zalo' => array(
				'label' => 'Link nhóm zalo',
				'type' => 'text'
			),
			'video_facebook' => array(
				'label' => 'Link video facebook',
				'type' => 'text'
			),
			'video_youtube' => array(
				'label' => 'Link video youtube',
				'type' => 'text'
			),
			'video_tiktok' => array(
				'label' => 'Link video tiktok',
				'type' => 'text'
			),
			'video_web_url' => array(
				'label' => 'Link web',
				'type' => 'text'
			),
			'video_pcpath' => array(
				'label' => 'Thư mục',
				'type' => 'text',
			),
		),
	),
	'video_files' => array(
		'context' => 'advanced',
		'title'   => 'Các file',
		'type'    => 'box',
        'options' => array(
			'video_file1' => array(
				'label' => 'File 1',
				'type' => 'upload',
				'images_only' => false,
			),
			'video_file2' => array(
				'label' => 'File 2',
				'type' => 'upload',
				'images_only' => false,
			),
			'video_file3' => array(
				'label' => 'File 3',
				'type' => 'upload',
				'images_only' => false,
			),
			'video_file4' => array(
				'label' => 'File 4',
				'type' => 'upload',
				'images_only' => false,
			),
			'video_file5' => array(
				'label' => 'File 5',
				'type' => 'upload',
				'images_only' => false,
			),
		),
	),
	'video_content' => array(
		'context' => 'advanced',
		'title'   => 'Đề bài',
		'type'    => 'box',
        'options' => array(
        	'video_content' => array(
				'label' => '',
				'desc'  => '',
				'type'  => 'wp-editor',
				'value' => '',
				'size' => 'large',
				'editor_height' => '400',
				'media_buttons' => false
			),
			'video_content_voice' => array(
				'label' => 'File voice',
				'type' => 'upload',
				'images_only' => false,
				'files_ext' => array( 'mp3', 'wav' ),
			),
		),
	),
);