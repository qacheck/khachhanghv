<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}
/**
 * Framehotel options
 *
 * @var array $options Fill this array with options to generate framehotel settings form in backend
 */

$options = array(
	'hotel' => array(
		'context' => 'advanced',
		'title'   => 'Thông mặc định',
		'type'    => 'box',
        'options' => array(
			'hotel_note' => array(
				'label' => 'Ghi chú',
				'type' => 'text'
			),
			'hotel_zalo' => array(
				'label' => 'Link nhóm zalo',
				'type' => 'text'
			),
			'hotel_url' => array(
				'label' => 'Link media gốc',
				'type' => 'text'
			),
			'hotel_url1' => array(
				'label' => 'Link 1',
				'type' => 'text'
			),
			'hotel_url2' => array(
				'label' => 'Link 2',
				'type' => 'text'
			),
			'hotel_url3' => array(
				'label' => 'Link 3',
				'type' => 'text'
			),
			'hotel_url4' => array(
				'label' => 'Link 4',
				'type' => 'text'
			),
			'hotel_url5' => array(
				'label' => 'Link 5',
				'type' => 'text'
			),
			'hotel_url6' => array(
				'label' => 'Link 6',
				'type' => 'text'
			),
			'hotel_url7' => array(
				'label' => 'Link 7',
				'type' => 'text'
			),
			'hotel_url8' => array(
				'label' => 'Link 8',
				'type' => 'text'
			),
			'hotel_url9' => array(
				'label' => 'Link 9',
				'type' => 'text'
			),
			'hotel_url10' => array(
				'label' => 'Link 10',
				'type' => 'text'
			),
			'hotel_pcpath' => array(
				'label' => 'Thư mục',
				'type' => 'text',
			),
		),
	),
	'hotel_content' => array(
		'context' => 'advanced',
		'title'   => 'Đề bài',
		'type'    => 'box',
        'options' => array(
        	'hotel_content' => array(
				'label' => '',
				'desc'  => '',
				'type'  => 'wp-editor',
				'value' => '',
				'size' => 'large',
				'editor_height' => '400',
				'media_buttons' => false
			),
			'hotel_content_voice' => array(
				'label' => 'File voice',
				'type' => 'upload',
				'images_only' => false,
				'files_ext' => array( 'mp3', 'wav' ),
			),
		),
	),
);