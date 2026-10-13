<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}
/**
 * Framework options
 *
 * @var array $options Fill this array with options to generate framework settings form in backend
 */

$options = array(
	'task' => array(
		'context' => 'advanced',
		'title'   => 'Thông mặc định',
		'type'    => 'box',
        'options' => array(
        	'task_value' => array(
				'label' => 'Tên - Số điện thoại',
				'type' => 'text'
			),
			'task_unit' => array(
				'label' => 'Người đảm nhiệm',
				'type' => 'text'
			),
			'task_zalo' => array(
				'label' => 'Link nhóm zalo',
				'type' => 'text'
			),
			'task_url' => array(
				'label' => 'Link công việc gốc',
				'type' => 'text'
			),
			'task_file' => array(
				'label' => 'File công việc',
				'type' => 'upload',
				'images_only' => false,
				//'files_ext' => array( 'pdf' ),
			),
			'task_media_link' => array(
				'label' => 'Link thư mục media',
				'type' => 'text'
			),
			'task_drive' => array(
				'label' => 'Link thư mục drive',
				'type' => 'text'
			),
			// 'task_profile' => array(
			// 	'label' => 'File hồ sơ năng lực',
			// 	'type' => 'upload',
			// 	'images_only' => false,
			// 	'files_ext' => array( 'pdf', 'doc', 'docx', 'rar', 'zip', 'xls', 'xlsx' ),
			// ),
			// 'task_sample' => array(
			// 	'label' => 'File nhà mẫu',
			// 	'type' => 'upload',
			// 	'images_only' => false,
			// 	'files_ext' => array( 'pdf', 'doc', 'docx', 'rar', 'zip', 'xls', 'xlsx' ),
			// ),
			// 'task_contract' => array(
			// 	'label' => 'File hợp đồng',
			// 	'type' => 'upload',
			// 	'images_only' => false,
			// 	'files_ext' => array( 'pdf', 'doc', 'docx', 'rar', 'zip', 'xls', 'xlsx' ),
			// ),
			'task_pcpath' => array(
				'label' => 'Thư mục',
				'type' => 'text',
			),
		),
	),
	'task_content' => array(
		'context' => 'advanced',
		'title'   => 'Đề bài yêu cầu',
		'type'    => 'box',
        'options' => array(
        	'task_content' => array(
				'label' => 'Văn bản',
				'desc'  => '',
				'type'  => 'wp-editor',
				'value' => '',
				'size' => 'large',
				'editor_height' => '400',
				'media_buttons' => false
			),
			'task_content_voice' => array(
				'label' => 'File voice',
				'type' => 'upload',
				'images_only' => false,
				'files_ext' => array( 'mp3', 'wav' ),
			),
		),
	),
);