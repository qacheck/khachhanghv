<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}
/**
 * Framework options
 *
 * @var array $options Fill this array with options to generate framework settings form in backend
 */

$options = array(
	'knowledge' => array(
		'context' => 'advanced',
		'title'   => 'Thông mặc định',
		'type'    => 'box',
        'options' => array(
			'knowledge_note' => array(
				'label' => 'Số điện thoại',
				'type' => 'text',
			),
			'knowledge_zalo' => array(
				'label' => 'Link nhóm zalo',
				'type' => 'text'
			),
			'knowledge_url' => array(
				'label' => 'Link gốc',
				'type' => 'text'
			),
			'knowledge_pcpath' => array(
				'label' => 'Thư mục',
				'type' => 'text',
			),
		),
	),
	// Link tùy ý (nhãn + url), hiện thành nút xanh cuối phần mô tả của phần tử
	'knowledge_links_box' => array(
		'context' => 'advanced',
		'title'   => 'Link',
		'type'    => 'box',
		'options' => array(
			'knowledge_links' => array(
				'label'           => false,
				'type'            => 'addable-box',
				'value'           => array(),
				'desc'            => 'Mỗi dòng 1 nút link. Dòng không có URL sẽ không hiện.',
				'box-options'     => array(
					'label' => array(
						'label' => 'Nhãn',
						'type'  => 'text',
					),
					'url'   => array(
						'label' => 'URL',
						'type'  => 'text',
					),
				),
				'template'        => '{{- label || url }}',
				'add-button-text' => 'Thêm link',
				'sortable'        => true,
				'limit'           => 30,
			),
		),
	),
	'knowledge_content' => array(
		'context' => 'advanced',
		'title'   => 'Đề bài',
		'type'    => 'box',
        'options' => array(
        	'knowledge_content' => array(
				'label' => '',
				'desc'  => '',
				'type'  => 'wp-editor',
				'value' => '',
				'size' => 'large',
				'editor_height' => '400',
				'media_buttons' => false
			),
			'knowledge_content_voice' => array(
				'label' => 'File voice',
				'type' => 'upload',
				'images_only' => false,
				'files_ext' => array( 'mp3', 'wav' ),
			),
		),
	),
);