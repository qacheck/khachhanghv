<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}
/**
 * Framework options
 *
 * @var array $options Fill this array with options to generate framework settings form in backend
 */

$options = array(
	'contract' => array(
		'context' => 'advanced',
		'title'   => 'Dữ liệu mặc định',
		'type'    => 'box',
        'options' => array(
        	'contract_value' => array(
				'label' => 'Giá trị',
				'type' => 'text'
			),
			'contract_unit' => array(
				'label' => 'Đơn vị',
				'type' => 'text'
			),
			'contract_zalo' => array(
				'label' => 'Link nhóm zalo',
				'type' => 'text'
			),
			'contract_url' => array(
				'label' => 'Link hợp đồng',
				'type' => 'text'
			),
			'contract_pcpath' => array(
				'label' => 'Thư mục',
				'type' => 'text',
			),
		),
	),
	'contract_files' => array(
		'context' => 'advanced',
		'title'   => 'Các file',
		'type'    => 'box',
        'options' => array(
			'contract_file1' => array(
				'label' => 'File 1',
				'type' => 'upload',
				'images_only' => false,
			),
			'contract_file2' => array(
				'label' => 'File 2',
				'type' => 'upload',
				'images_only' => false,
			),
			'contract_file3' => array(
				'label' => 'File 3',
				'type' => 'upload',
				'images_only' => false,
			),
			'contract_file4' => array(
				'label' => 'File 4',
				'type' => 'upload',
				'images_only' => false,
			),
			'contract_file5' => array(
				'label' => 'File 5',
				'type' => 'upload',
				'images_only' => false,
			),
			'contract_file6' => array(
				'label' => 'File 6',
				'type' => 'upload',
				'images_only' => false,
			),
			'contract_file7' => array(
				'label' => 'File 7',
				'type' => 'upload',
				'images_only' => false,
			),
			'contract_file8' => array(
				'label' => 'File 8',
				'type' => 'upload',
				'images_only' => false,
			),
			'contract_file9' => array(
				'label' => 'File 9',
				'type' => 'upload',
				'images_only' => false,
			),
			'contract_file10' => array(
				'label' => 'File 10',
				'type' => 'upload',
				'images_only' => false,
			),
		),
	),
	'contract_content' => array(
		'context' => 'advanced',
		'title'   => 'Nội dung yêu cầu',
		'type'    => 'box',
        'options' => array(
        	'contract_content' => array(
				'label' => '',
				'desc'  => '',
				'type'  => 'wp-editor',
				'value' => '',
				'size' => 'large',
				'editor_height' => '400',
				'media_buttons' => false
			),
			'contract_content_voice' => array(
				'label' => 'File voice',
				'type' => 'upload',
				'images_only' => false,
				'files_ext' => array( 'mp3', 'wav' ),
			),
		),
	),
);