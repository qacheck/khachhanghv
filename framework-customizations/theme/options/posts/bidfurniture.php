<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}
/**
 * Framework options
 *
 * @var array $options Fill this array with options to generate framework settings form in backend
 */

$options = array(
	'bidfurniture' => array(
		'context' => 'advanced',
		'title'   => 'Thông mặc định',
		'type'    => 'box',
        'options' => array(
        	'bidfurniture_value' => array(
				'label' => 'Tên - Số điện thoại',
				'type' => 'text'
			),
			'bidfurniture_unit' => array(
				'label' => 'Ghi chú',
				'type' => 'text'
			),
			'bidfurniture_zalo' => array(
				'label' => 'Link nhóm zalo',
				'type' => 'text'
			),
			'bidfurniture_url' => array(
				'label' => 'Link dự toán gốc',
				'type' => 'text'
			),
			'bidfurniture_pcpath' => array(
				'label' => 'Thư mục',
				'type' => 'text',
			),
			'bidfurniture_file' => array(
				'label' => 'File pdf dự toán',
				'type' => 'upload',
				'images_only' => false,
				'files_ext' => array( 'pdf', 'doc', 'docx', 'rar', 'zip', 'xls', 'xlsx' ),
			),
			'bidfurniture_profile' => array(
				'label' => 'File hồ sơ năng lực',
				'type' => 'upload',
				'images_only' => false,
				'files_ext' => array( 'pdf', 'doc', 'docx', 'rar', 'zip', 'xls', 'xlsx' ),
			),
			'bidfurniture_sample' => array(
				'label' => 'File nhà mẫu',
				'type' => 'upload',
				'images_only' => false,
				'files_ext' => array( 'pdf', 'doc', 'docx', 'rar', 'zip', 'xls', 'xlsx' ),
			),
			'bidfurniture_contract' => array(
				'label' => 'File hợp đồng',
				'type' => 'upload',
				'images_only' => false,
				'files_ext' => array( 'pdf', 'doc', 'docx', 'rar', 'zip', 'xls', 'xlsx' ),
			),
		),
	),
	'bidfurniture_content' => array(
		'context' => 'advanced',
		'title'   => 'Đề bài yêu cầu',
		'type'    => 'box',
        'options' => array(
        	'bidfurniture_content' => array(
				'label' => '',
				'desc'  => '',
				'type'  => 'wp-editor',
				'value' => '',
				'size' => 'large',
				'editor_height' => '400',
				'media_buttons' => false
			),
			'bidfurniture_content_voice' => array(
				'label' => 'File voice',
				'type' => 'upload',
				'images_only' => false,
				'files_ext' => array( 'mp3', 'wav' ),
			),
		),
	),
);