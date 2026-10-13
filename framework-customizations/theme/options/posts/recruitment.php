<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}
/**
 * Framework options
 *
 * @var array $options Fill this array with options to generate framework settings form in backend
 */

$options = array(
	'recruitment' => array(
		'context' => 'advanced',
		'title'   => 'Thông mặc định',
		'type'    => 'box',
        'options' => array(
			'recruitment_note' => array(
				'label' => 'Số điện thoại',
				'type' => 'text',
				'fw-storage' => array(
					'type' => 'post-meta',
					'post-meta' => '_recruitment_phone',
				),
			),
			'recruitment_zalo' => array(
				'label' => 'Link nhóm zalo',
				'type' => 'text'
			),
			'recruitment_url' => array(
				'label' => 'Link gốc',
				'type' => 'text'
			),
			'recruitment_pcpath' => array(
				'label' => 'Thư mục',
				'type' => 'text',
			),
		),
	),
	'recruitment_content' => array(
		'context' => 'advanced',
		'title'   => 'Đề bài',
		'type'    => 'box',
        'options' => array(
        	'recruitment_content' => array(
				'label' => '',
				'desc'  => '',
				'type'  => 'wp-editor',
				'value' => '',
				'size' => 'large',
				'editor_height' => '400',
				'media_buttons' => false
			),
			'recruitment_content_voice' => array(
				'label' => 'File voice',
				'type' => 'upload',
				'images_only' => false,
				'files_ext' => array( 'mp3', 'wav' ),
			),
		),
	),
);