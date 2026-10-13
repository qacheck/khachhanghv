<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}
/**
 * Framework options
 *
 * @var array $options Fill this array with options to generate framework settings form in backend
 */

$options = array(
	'cprovince' => array(
		'context' => 'advanced',
		'title'   => 'Thông mặc định',
		'type'    => 'box',
        'options' => array(
        	'cprovince_value' => array(
				'label' => 'Giá trị',
				'type' => 'text'
			),
			'cprovince_unit' => array(
				'label' => 'Ghi chú',
				'type' => 'text'
			),
			'cprovince_zalo' => array(
				'label' => 'Link nhóm zalo',
				'type' => 'text'
			),
			'cprovince_url' => array(
				'label' => 'Link dự toán gốc',
				'type' => 'text'
			),
			'cprovince_file' => array(
				'label' => 'File pdf dự toán',
				'type' => 'upload',
				'images_only' => false,
				'files_ext' => array( 'pdf', 'doc', 'docx', 'rar', 'zip', 'xls', 'xlsx' ),
			),
			'cprovince_profile' => array(
				'label' => 'File hồ sơ năng lực',
				'type' => 'upload',
				'images_only' => false,
				'files_ext' => array( 'pdf', 'doc', 'docx', 'rar', 'zip', 'xls', 'xlsx' ),
			),
			'cprovince_sample' => array(
				'label' => 'File nhà mẫu',
				'type' => 'upload',
				'images_only' => false,
				'files_ext' => array( 'pdf', 'doc', 'docx', 'rar', 'zip', 'xls', 'xlsx' ),
			),
			'cprovince_contract' => array(
				'label' => 'File hợp đồng',
				'type' => 'upload',
				'images_only' => false,
				'files_ext' => array( 'pdf', 'doc', 'docx', 'rar', 'zip', 'xls', 'xlsx' ),
			),
			'cprovince_pcpath' => array(
				'label' => 'Thư mục',
				'type' => 'text',
			),
		),
	),
	'cprovince_content' => array(
		'context' => 'advanced',
		'title'   => 'Đề bài yêu cầu',
		'type'    => 'box',
        'options' => array(
        	'cprovince_content' => array(
				'label' => '',
				'desc'  => '',
				'type'  => 'wp-editor',
				'value' => '',
				'size' => 'large',
				'editor_height' => '400',
				'media_buttons' => false
			),
			'cprovince_content_voice' => array(
				'label' => 'File voice',
				'type' => 'upload',
				'images_only' => false,
				'files_ext' => array( 'mp3', 'wav' ),
			),
		),
	),
);