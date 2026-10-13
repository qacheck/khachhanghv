<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}
/**
 * Framework options
 *
 * @var array $options Fill this array with options to generate framework settings form in backend
 */

$options = array(
	'cprogress' => array(
		'context' => 'advanced',
		'title'   => 'Thông tin mặc định',
		'type'    => 'box',
        'options' => array(
        	'cprogress_value' => array(
				'label' => 'Tên - Số điện thoại',
				'type' => 'text',
				'value' => ''
			),
			'cprogress_unit' => array(
				'label' => 'Người giới thiệu',
				'type' => 'text'
			),
			'cprogress_zalo' => array(
				'label' => 'Link nhóm zalo',
				'type' => 'text'
			),
			'cprogress_default_link' => array(
				'label' => 'Link dự toán gốc',
				'type' => 'text'
			),
			'cprogress_media_link' => array(
				'label' => 'Link thư mục media',
				'type' => 'text'
			),
			'cprogress_media_issue_link' => array(
				'label' => 'Link thư mục media lỗi',
				'type' => 'text'
			),
			// 'cprogress_drive' => array(
			// 	'label' => 'Link thư mục drive',
			// 	'type' => 'text'
			// ),
			'cprogress_attachment' => array(
				'label' => 'File dự toán',
				'desc' => 'File dự toán chung mặc định',
				'type' => 'upload',
				'images_only' => false,
				'files_ext' => array( 'pdf', 'doc', 'docx', 'rar', 'zip', 'xls', 'xlsx' ),
			),
			'cprogress_pcpath' => array(
				'label' => 'Thư mục',
				'type' => 'text',
			),
		),
	),
	'cprogress_content' => array(
		'context' => 'advanced',
		'title'   => 'Đề bài yêu cầu',
		'type'    => 'box',
        'options' => array(
        	'cprogress_content' => array(
				'label' => '',
				'desc'  => '',
				'type'  => 'wp-editor',
				'value' => '',
				'size' => 'large',
				'editor_height' => '400',
				'media_buttons' => false
			),
			'cprogress_content_voice' => array(
				'label' => 'File voice',
				'type' => 'upload',
				'images_only' => false,
				'files_ext' => array( 'mp3', 'wav' ),
			),
		),
	),
);
