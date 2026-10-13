<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}
/**
 * Framework options
 *
 * @var array $options Fill this array with options to generate framework settings form in backend
 */

$options = array(
	'exterior' => array(
		'context' => 'advanced',
		'title'   => 'Thông mặc định',
		'type'    => 'box',
        'options' => array(
        	'exterior_phone' => array(
				'label' => 'Số điện thoại',
				'type' => 'text',
			),
			'exterior_note' => array(
				'label' => 'Ghi chú',
				'type' => 'text',
			),
			'exterior_zalo' => array(
				'label' => 'Link nhóm zalo',
				'type' => 'text'
			),
			'exterior_url' => array(
				'label' => 'Link gốc',
				'type' => 'text'
			),
			'exterior_pcpath' => array(
				'label' => 'Thư mục',
				'type' => 'text',
			),
		),
	),
	'exterior_urls' => array(
		'context' => 'advanced',
		'title'   => 'Các link',
		'type'    => 'box',
        'options' => array(
			'exterior_url1' => array(
				'label' => 'Link 1',
				'type' => 'text'
			),
			'exterior_url2' => array(
				'label' => 'Link 2',
				'type' => 'text'
			),
			'exterior_url3' => array(
				'label' => 'Link 3',
				'type' => 'text'
			),
			'exterior_url4' => array(
				'label' => 'Link 4',
				'type' => 'text'
			),
			'exterior_url5' => array(
				'label' => 'Link 5',
				'type' => 'text'
			),
		),
	),
	'exterior_files' => array(
		'context' => 'advanced',
		'title'   => 'Các file',
		'type'    => 'box',
        'options' => array(
			'exterior_file1' => array(
				'label' => 'File 1',
				'type' => 'upload',
				'images_only' => false,
			),
			'exterior_file2' => array(
				'label' => 'File 2',
				'type' => 'upload',
				'images_only' => false,
			),
			'exterior_file3' => array(
				'label' => 'File 3',
				'type' => 'upload',
				'images_only' => false,
			),
			'exterior_file4' => array(
				'label' => 'File 4',
				'type' => 'upload',
				'images_only' => false,
			),
			'exterior_file5' => array(
				'label' => 'File 5',
				'type' => 'upload',
				'images_only' => false,
			),
		),
	),
	'exterior_content' => array(
		'context' => 'advanced',
		'title'   => 'Đề bài',
		'type'    => 'box',
        'options' => array(
        	'exterior_content' => array(
				'label' => '',
				'desc'  => '',
				'type'  => 'wp-editor',
				'value' => '',
				'size' => 'large',
				'editor_height' => '400',
				'media_buttons' => false
			),
			'exterior_content_voice' => array(
				'label' => 'File voice',
				'type' => 'upload',
				'images_only' => false,
				'files_ext' => array( 'mp3', 'wav' ),
			),
		),
	),
);