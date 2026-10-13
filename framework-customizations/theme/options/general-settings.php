<?php
if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}


$options = array(
	'general' => array(
		'type' => 'tab',
		'title' => 'Cài đặt chung',
		'options' => array(
			'contact' => array(
				'type' => 'tab',
				'title' => 'Nút liên hệ',
				'options' => array(
					'hotline' => array(
						'label' => 'Số hotline',
						'desc'  => '',
						'type'  => 'text',
						'value' => ''
					),
					'hotline_label' => array(
						'label' => 'Nhãn hotline',
						'desc'  => '',
						'type'  => 'text',
						'value' => ''
					),
					'zalo' => array(
						'label' => 'Số zalo',
						'desc'  => '',
						'type'  => 'text',
						'value' => ''
					),
					'zalo_label' => array(
						'label' => 'Nhãn zalo',
						'desc'  => '',
						'type'  => 'text',
						'value' => ''
					),
					'footer_links' => array(
						'type' => 'addable-popup',
						'value' => array(),
						'label' => 'Nút link',
						'desc'  => 'Các nút link cố định cuối trang, bên trên nút gọi.',
						'template' => '{{=name}}',
						'popup-title' => 'Thêm link',
						'size' => 'small', // small, medium, large
						'limit' => 0, // limit the number of popup`s that can be added
						'add-button-text' => 'Thêm',
						'sortable' => true,
						'popup-options' => array(
							'name' => array(
								'label' => 'Nhãn nút',
								'type' => 'text',
								'value' => '',
							),
							'url' => array(
								'label' => 'URL',
								'type' => 'text',
								'desc' => 'Đường dẫn chuyển đến khi click vào nút.',
								'value' => '',
							),
						),
					),
				),
			),
			'emails' => array(
				'type' => 'tab',
				'title' => 'Các email',
				'options' => array(
					'admin2_email' => array(
						'label' => 'Admin2 email address',
						'desc'  => '',
						'type'  => 'text',
						'value' => ''
					),
					
				),
			),
			'custom_script' => array(
				'type' => 'tab',
				'title' => 'Custom Script',
				'options' => array(
					'head_code' => array(
						'label' => __( 'Head Code' ),
						'desc'  => '',
						'type'  => 'code-editor',
						'value' => ''
					),
					'body_code' => array(
						'label' => __( 'Open Body Code' ),
						'desc'  => '',
						'type'  => 'code-editor',
						'value' => ''
					),
					'footer_code' => array(
						'label' => __( 'Footer Code' ),
						'desc'  => '',
						'type'  => 'code-editor',
						'value' => ''
					),
				),
			),
		),
	),
);