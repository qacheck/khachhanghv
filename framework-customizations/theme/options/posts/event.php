<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}
/**
 * Frameevent options
 *
 * @var array $options Fill this array with options to generate frameevent settings form in backend
 */

$options = array(
	'event' => array(
		'context' => 'advanced',
		'title'   => 'Thông mặc định',
		'type'    => 'box',
        'options' => array(
			'event_note' => array(
				'label' => 'Ghi chú',
				'type' => 'text'
			),
			'event_zalo' => array(
				'label' => 'Link nhóm zalo',
				'type' => 'text'
			),
			'event_url' => array(
				'label' => 'Link gốc',
				'type' => 'text'
			),
			'event_pcpath' => array(
				'label' => 'Thư mục',
				'type' => 'text',
			),
		),
	),
	'event_content' => array(
		'context' => 'advanced',
		'title'   => 'Đề bài',
		'type'    => 'box',
        'options' => array(
        	'event_content' => array(
				'label' => '',
				'desc'  => '',
				'type'  => 'wp-editor',
				'value' => '',
				'size' => 'large',
				'editor_height' => '400',
				'media_buttons' => false
			),
			'event_content_voice' => array(
				'label' => 'File voice',
				'type' => 'upload',
				'images_only' => false,
				'files_ext' => array( 'mp3', 'wav' ),
			),
		),
	),
);