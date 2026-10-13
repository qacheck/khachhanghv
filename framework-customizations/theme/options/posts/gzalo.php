<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}
/**
 * Framework options
 *
 * @var array $options Fill this array with options to generate framework settings form in backend
 */

$options = array(
	'gzalo' => array(
		'context' => 'advanced',
		'title'   => 'Dữ liệu mặc định',
		'type'    => 'box',
        'options' => array(
        	'gzalo_phone_number' => array(
				'label' => 'Điện thoại liên hệ',
				'type' => 'text'
			),
			'gzalo_zalo' => array(
				'label' => 'Link nhóm zalo',
				'type' => 'text'
			),
			'gzalo_url' => array(
				'label' => 'Link gốc',
				'type' => 'text'
			),
			'gzalo_pcpath' => array(
				'label' => 'Thư mục',
				'type' => 'text',
			),
		),
	),
	'gzalo_content' => array(
		'context' => 'advanced',
		'title'   => 'Nội dung yêu cầu',
		'type'    => 'box',
        'options' => array(
        	'gzalo_content' => array(
				'label' => '',
				'desc'  => '',
				'type'  => 'wp-editor',
				'value' => '',
				'size' => 'large',
				'editor_height' => '400',
				'media_buttons' => false
			),
			'gzalo_content_voice' => array(
				'label' => 'File voice',
				'type' => 'upload',
				'images_only' => false,
				'files_ext' => array( 'mp3', 'wav' ),
			),
		),
	),
);