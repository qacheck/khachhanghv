<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}
/**
 * Framework options
 *
 * @var array $options Fill this array with options to generate framework settings form in backend
 */

$options = array(
	'bidconstruction' => array(
		'context' => 'advanced',
		'title'   => 'Thông mặc định',
		'type'    => 'box',
        'options' => array(
        	'bidconstruction_value' => array(
				'label' => 'Tên - số điện thoại',
				'type' => 'text'
			),
			'bidconstruction_unit' => array(
				'label' => 'Ghi chú',
				'type' => 'text'
			),
			'bidconstruction_zalo' => array(
				'label' => 'Link nhóm zalo',
				'type' => 'text'
			),
			'bidconstruction_url' => array(
				'label' => 'Link dự toán gốc',
				'type' => 'text'
			),
			'bidconstruction_file' => array(
				'label' => 'File pdf dự toán',
				'type' => 'upload',
				'images_only' => false,
				'files_ext' => array( 'pdf', 'doc', 'docx', 'rar', 'zip', 'xls', 'xlsx' ),
			),
			'bidconstruction_profile' => array(
				'label' => 'File hồ sơ năng lực',
				'type' => 'upload',
				'images_only' => false,
				'files_ext' => array( 'pdf', 'doc', 'docx', 'rar', 'zip', 'xls', 'xlsx' ),
			),
			'bidconstruction_sample' => array(
				'label' => 'File nhà mẫu',
				'type' => 'upload',
				'images_only' => false,
				'files_ext' => array( 'pdf', 'doc', 'docx', 'rar', 'zip', 'xls', 'xlsx' ),
			),
			'bidconstruction_contract' => array(
				'label' => 'File hợp đồng',
				'type' => 'upload',
				'images_only' => false,
				'files_ext' => array( 'pdf', 'doc', 'docx', 'rar', 'zip', 'xls', 'xlsx' ),
			),
			'bidconstruction_pcpath' => array(
				'label' => 'Thư mục',
				'type' => 'text',
			),
		),
	),
	'bidconstruction_content' => array(
		'context' => 'advanced',
		'title'   => 'Đề bài yêu cầu',
		'type'    => 'box',
        'options' => array(
        	'bidconstruction_content' => array(
				'label' => '',
				'desc'  => '',
				'type'  => 'wp-editor',
				'value' => '',
				'size' => 'large',
				'editor_height' => '400',
				'media_buttons' => false
			),
			'bidconstruction_content_voice' => array(
				'label' => 'File voice',
				'type' => 'upload',
				'images_only' => false,
				'files_ext' => array( 'mp3', 'wav' ),
			),
		),
	),
);