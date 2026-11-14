<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}
/**
 * Framework options
 *
 * @var array $options Fill this array with options to generate framework settings form in backend
 */

$options = array(
	'isointerior' => array(
		'context' => 'advanced',
		'title'   => 'Dữ liệu mặc định',
		'type'    => 'box',
        'options' => array(
        	'isointerior_stage_options' => [
				'type' => 'addable-popup',
				'value' => [],
				'label' => 'Các giai đoạn',
				'desc'  => '',
				'template' => '{{=name}}',
				'popup-title' => 'Thêm hình ảnh',
				'size' => 'small', // small, medium, large
				'limit' => 0, // limit the number of popup`s that can be added
				'add-button-text' => 'Thêm',
				'sortable' => true,
				'popup-options' => array(
					'name' => array(
						'label' => 'Giai đoạn',
						'type' => 'text',
						'value' => '',
					),
					'images' => [
						'type' => 'multi-upload',
						'label' => 'Hình ảnh',
						'images_only' => true,
						'files_ext' => ['png', 'jpg', 'jpeg'],
					],
				),
			],
			'isointerior_zalo' => array(
				'label' => 'Link nhóm zalo',
				'type' => 'text'
			),
			'isointerior_default_url' => array(
				'label' => 'Link dữ liệu gốc',
				'type' => 'text'
			),
			'isointerior_pcpath' => array(
				'label' => 'Thư mục',
				'type' => 'text',
			),
		),
	),
	'isointerior_content' => array(
		'context' => 'advanced',
		'title'   => 'Nội dung yêu cầu',
		'type'    => 'box',
        'options' => array(
        	'isointerior_content' => array(
				'label' => '',
				'desc'  => '',
				'type'  => 'wp-editor',
				'value' => '',
				'size' => 'large',
				'editor_height' => '400',
				'media_buttons' => false
			),
			'isointerior_content_voice' => array(
				'label' => 'File voice',
				'type' => 'upload',
				'images_only' => false,
				'files_ext' => array( 'mp3', 'wav' ),
			),
		),
	),
);