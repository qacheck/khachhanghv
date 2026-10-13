<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}
/**
 * Framework options
 *
 * @var array $options Fill this array with options to generate framework settings form in backend
 */

$options = array(
	'dprogress' => array(
		'context' => 'advanced',
		'title'   => 'Thông tin mặc định',
		'type'    => 'box',
        'options' => array(
        	'dprogress_value' => array( //1
				'label' => 'Tên - Số điện thoại',
				'type' => 'text',
				'value' => ''
			),
			'dprogress_unit' => array( //1
				'label' => 'Người giới thiệu',
				'type' => 'text'
			),
			'dprogress_zalo' => array( //1
				'label' => 'Link nhóm zalo',
				'type' => 'text'
			),
			'dprogress_url' => array( //1
				'label' => 'Link dự toán gốc',
				'type' => 'text'
			),
			'dprogress_drive' => array( //1
				'label' => 'Link thư mục drive',
				'type' => 'text'
			),
			'dprogress_attachment' => array( //1
				'label' => 'File dự toán',
				'desc' => 'File dự toán chung mặc định',
				'type' => 'upload',
				'images_only' => false,
				'files_ext' => array( 'pdf', 'doc', 'docx', 'rar', 'zip', 'xls', 'xlsx' ),
			),
			'dprogress_pcpath' => array(
				'label' => 'Thư mục',
				'type' => 'text',
			),
			'dprogress_profile' => array( //1
				'label' => 'File hồ sơ năng lực',
				'type' => 'upload',
				'images_only' => false,
				'files_ext' => array( 'pdf', 'doc', 'docx', 'rar', 'zip', 'xls', 'xlsx' ),
			),
			'dprogress_sample' => array( //1
				'label' => 'File nhà mẫu',
				'type' => 'upload',
				'images_only' => false,
				'files_ext' => array( 'pdf', 'doc', 'docx', 'rar', 'zip', 'xls', 'xlsx' ),
			),
			'dprogress_contract' => array( //1
				'label' => 'File hợp đồng',
				'type' => 'upload',
				'images_only' => false,
				'files_ext' => array( 'pdf', 'doc', 'docx', 'rar', 'zip', 'xls', 'xlsx' ),
			),
		),
	),
	'dprogress_content' => array(
		'context' => 'advanced',
		'title'   => 'Đề bài yêu cầu',
		'type'    => 'box',
        'options' => array(
        	'dprogress_content' => array( //1
				'label' => '',
				'desc'  => '',
				'type'  => 'wp-editor',
				'value' => '',
				'size' => 'large',
				'editor_height' => '400',
				'media_buttons' => false
			),
			'dprogress_content_voice' => array(
				'label' => 'File voice',
				'type' => 'upload',
				'images_only' => false,
				'files_ext' => array( 'mp3', 'wav' ),
			),
		),
	),
	
);
