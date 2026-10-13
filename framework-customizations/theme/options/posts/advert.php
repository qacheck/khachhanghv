<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}
/**
 * Frameadvert options
 *
 * @var array $options Fill this array with options to generate frameadvert settings form in backend
 */

$options = array(
	'advert' => array(
		'context' => 'advanced',
		'title'   => 'Thông mặc định',
		'type'    => 'box',
        'options' => array(
			'advert_note' => array(
				'label' => 'Ghi chú',
				'type' => 'text'
			),
			'advert_zalo' => array(
				'label' => 'Link nhóm zalo',
				'type' => 'text'
			),
			'advert_url' => array(
				'label' => 'Link gốc',
				'type' => 'text'
			),
			'advert_pcpath' => array(
				'label' => 'Thư mục',
				'type' => 'text',
			),
		),
	),
	'advert_content' => array(
		'context' => 'advanced',
		'title'   => 'Đề bài',
		'type'    => 'box',
        'options' => array(
        	'advert_content' => array(
				'label' => '',
				'desc'  => '',
				'type'  => 'wp-editor',
				'value' => '',
				'size' => 'large',
				'editor_height' => '400',
				'media_buttons' => false
			),
			'advert_content_voice' => array(
				'label' => 'File voice',
				'type' => 'upload',
				'images_only' => false,
				'files_ext' => array( 'mp3', 'wav' ),
			),
		),
	),
);