<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}
/**
 * Framebillboard options
 *
 * @var array $options Fill this array with options to generate framebillboard settings form in backend
 */

$options = array(
	'billboard' => array(
		'context' => 'advanced',
		'title'   => 'Thông mặc định',
		'type'    => 'box',
        'options' => array(
			'billboard_note' => array(
				'label' => 'Ghi chú',
				'type' => 'text'
			),
			'billboard_zalo' => array(
				'label' => 'Link nhóm zalo',
				'type' => 'text'
			),
			'billboard_url' => array(
				'label' => 'Link gốc',
				'type' => 'text'
			),
			'phone_number_label' => array(
				'label' => 'Nhãn trước số điện thoại',
				'type' => 'text',
			),
			'phone_number' => array(
				'label' => 'Số điện thoại',
				'type' => 'text',
			),
			'billboard_pcpath' => array(
				'label' => 'Thư mục',
				'type' => 'text',
			),
		),
	),
	'billboard_content' => array(
		'context' => 'advanced',
		'title'   => 'Đề bài',
		'type'    => 'box',
        'options' => array(
        	'billboard_content' => array(
				'label' => '',
				'desc'  => '',
				'type'  => 'wp-editor',
				'value' => '',
				'size' => 'large',
				'editor_height' => '400',
				'media_buttons' => false
			),
			'billboard_content_voice' => array(
				'label' => 'File voice',
				'type' => 'upload',
				'images_only' => false,
				'files_ext' => array( 'mp3', 'wav' ),
			),
		),
	),
);