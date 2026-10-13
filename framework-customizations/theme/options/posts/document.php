<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}
/**
 * Framework options
 *
 * @var array $options Fill this array with options to generate framework settings form in backend
 */

$options = array(
	'document' => array(
		'context' => 'advanced',
		'title'   => 'Dữ liệu mặc định',
		'type'    => 'box',
        'options' => array(
			'document_zalo' => array(
				'label' => 'Link nhóm zalo',
				'type' => 'text'
			),
			'document_default_url' => array(
				'label' => 'Link dữ liệu gốc',
				'type' => 'text'
			),
			'document_pcpath' => array(
				'label' => 'Thư mục',
				'type' => 'text',
			),
		),
	),
	'document_files' => array(
		'context' => 'advanced',
		'title'   => 'Các file',
		'type'    => 'box',
        'options' => array(
			'document_file1' => array(
				'label' => 'File 1',
				'type' => 'upload',
				'images_only' => false,
			),
			'document_file2' => array(
				'label' => 'File 2',
				'type' => 'upload',
				'images_only' => false,
			),
			'document_file3' => array(
				'label' => 'File 3',
				'type' => 'upload',
				'images_only' => false,
			),
			'document_file4' => array(
				'label' => 'File 4',
				'type' => 'upload',
				'images_only' => false,
			),
			'document_file5' => array(
				'label' => 'File 5',
				'type' => 'upload',
				'images_only' => false,
			),
			'document_file6' => array(
				'label' => 'File 6',
				'type' => 'upload',
				'images_only' => false,
			),
			'document_file7' => array(
				'label' => 'File 7',
				'type' => 'upload',
				'images_only' => false,
			),
			'document_file8' => array(
				'label' => 'File 8',
				'type' => 'upload',
				'images_only' => false,
			),
			'document_file9' => array(
				'label' => 'File 9',
				'type' => 'upload',
				'images_only' => false,
			),
			'document_file10' => array(
				'label' => 'File 10',
				'type' => 'upload',
				'images_only' => false,
			),
		),
	),
	'document_content' => array(
		'context' => 'advanced',
		'title'   => 'Nội dung yêu cầu',
		'type'    => 'box',
        'options' => array(
        	'document_content' => array(
				'label' => '',
				'desc'  => '',
				'type'  => 'wp-editor',
				'value' => '',
				'size' => 'large',
				'editor_height' => '400',
				'media_buttons' => false
			),
			'document_content_voice' => array(
				'label' => 'File voice',
				'type' => 'upload',
				'images_only' => false,
				'files_ext' => array( 'mp3', 'wav' ),
			),
		),
	),
);