<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}
/**
 * Framework options
 *
 * @var array $options Fill this array with options to generate framework settings form in backend
 */

$options = array(
	'cpricing' => array(
		'context' => 'advanced',
		'title'   => 'Thông mặc định',
		'type'    => 'box',
        'options' => array(
        	'cpricing_value' => array(
				'label' => 'Tên - Số điện thoại',
				'type' => 'text'
			),
			'cpricing_unit' => array(
				'label' => 'Người giới thiệu',
				'type' => 'text'
			),
			'cpricing_zalo' => array(
				'label' => 'Link nhóm zalo',
				'type' => 'text'
			),
			'cpricing_zalo1' => array(
				'label' => 'Link nhóm zalo tư vấn',
				'type' => 'text'
			),
			'cpricing_url' => array(
				'label' => 'Link dự toán gốc',
				'type' => 'text'
			),
			'cpricing_file' => array(
				'label' => 'File pdf dự toán',
				'type' => 'upload',
				'images_only' => false,
				'files_ext' => array( 'pdf' ),
			),
			'cpricing_media_link' => array(
				'label' => 'Link thư mục media',
				'type' => 'text'
			),
			'cpricing_drive' => array(
				'label' => 'Link thư mục drive',
				'type' => 'text'
			),
			'cpricing_profile' => array(
				'label' => 'File hồ sơ năng lực',
				'type' => 'upload',
				'images_only' => false,
				'files_ext' => array( 'pdf', 'doc', 'docx', 'rar', 'zip', 'xls', 'xlsx' ),
			),
			'cpricing_sample' => array(
				'label' => 'File nhà mẫu',
				'type' => 'upload',
				'images_only' => false,
				'files_ext' => array( 'pdf', 'doc', 'docx', 'rar', 'zip', 'xls', 'xlsx' ),
			),
			'cpricing_contract' => array(
				'label' => 'File hợp đồng',
				'type' => 'upload',
				'images_only' => false,
				'files_ext' => array( 'pdf', 'doc', 'docx', 'rar', 'zip', 'xls', 'xlsx' ),
			),
			'cpricing_pcpath' => array(
				'label' => 'Thư mục',
				'type' => 'text',
			),
		),
	),
	'cpricing_content' => array(
		'context' => 'advanced',
		'title'   => 'Đề bài yêu cầu',
		'type'    => 'box',
        'options' => array(
        	'cpricing_content' => array(
				'label' => 'Văn bản',
				'desc'  => '',
				'type'  => 'wp-editor',
				'value' => '',
				'size' => 'large',
				'editor_height' => '400',
				'media_buttons' => false
			),
			'cpricing_content_voice' => array(
				'label' => 'File voice',
				'type' => 'upload',
				'images_only' => false,
				'files_ext' => array( 'mp3', 'wav' ),
			),
		),
	),
);