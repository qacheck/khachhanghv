<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}
/**
 * Framework options
 *
 * @var array $options Fill this array with options to generate framework settings form in backend
 */

$options = array(
	'contact' => array(
		'context' => 'advanced',
		'title'   => 'Dữ liệu',
		'type'    => 'box',
        'options' => array(
        	'contact_value' => array(
				'label' => 'Số điện thoại',
				'type' => 'text'
			),
			'contact_note' => array(
				'label' => 'Người kết nối',
				'type' => 'text'
			),
			'contact_zalo' => array(
				'label' => 'Link nhóm zalo',
				'type' => 'text'
			),
			'contact_url' => array(
				'label' => 'Link chi tiết',
				'type' => 'text'
			),
			'contact_pcpath' => array(
				'label' => 'Thư mục',
				'type' => 'text',
			),
		),
	),
	'contact_content' => array(
		'context' => 'advanced',
		'title'   => 'Nội dung đề bài',
		'type'    => 'box',
		'options' => array(
			'contact_content' => array(
				'label' => '',
				'desc'  => '',
				'type'  => 'wp-editor',
				'value' => '',
				'size' => 'large',
				'editor_height' => '400',
				'media_buttons' => false
			),
			'contact_content_voice' => array(
				'label' => 'File voice',
				'type' => 'upload',
				'images_only' => false,
				'files_ext' => array( 'mp3', 'wav' ),
			),
		),
	),
	
);