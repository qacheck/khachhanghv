<?php
if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}


$options = array(
	'contractor' => array(
		'type' => 'tab',
		'title' => 'Nhà thầu',
		'options' => array(
			'contractor_display_provinces' => array(
				'label' => 'Tỉnh hiển thị',
				'desc'  => '',
				'type'  => 'multi-select',
				'population' => 'taxonomy',
				'source' => 'province',
				'limit' => 36
			),
			'contractor_rating_top' => [
				'type'  => 'multi-select',
				'population' => 'taxonomy',
				'source' => 'contractor_rating',
				'limit' => 1,
				'label' => 'Nhóm HỆ THỐNG NHÀ THẦU',
				'fw-storage' => array(
					'type' => 'wp-option',
					'wp-option' => 'contractor_rating_top',
				),
			],
			'contractor_rating_customer' => [
				'type'  => 'multi-select',
				'population' => 'taxonomy',
				'source' => 'contractor_rating',
				'limit' => 1,
				'label' => 'Nhóm CHỌN THẦU',
				'fw-storage' => array(
					'type' => 'wp-option',
					'wp-option' => 'contractor_rating_customer',
				),
			],
			// 'contractor_rating_provicial' => [
			// 	'type'  => 'multi-select',
			// 	'population' => 'taxonomy',
			// 	'source' => 'contractor_rating',
			// 	'limit' => 1,
			// 	'label' => 'Nhóm TIẾN ĐỘ THI CÔNG',
			// 	'fw-storage' => array(
			// 		'type' => 'wp-option',
			// 		'wp-option' => 'contractor_rating_provicial',
			// 	),
			// ],
			'contractor_rating_progress' => [
				'type'  => 'multi-select',
				'population' => 'taxonomy',
				'source' => 'contractor_rating',
				'limit' => 1,
				'label' => 'Nhóm TIẾN ĐỘ THIẾT KẾ',
				'fw-storage' => array(
					'type' => 'wp-option',
					'wp-option' => 'contractor_rating_progress',
				),
			],
			// 'contractor_rating_adviser' => [
			// 	'type'  => 'multi-select',
			// 	'population' => 'taxonomy',
			// 	'source' => 'contractor_rating',
			// 	'limit' => 1,
			// 	'label' => 'Nhóm CỐ VẤN',
			// 	'fw-storage' => array(
			// 		'type' => 'wp-option',
			// 		'wp-option' => 'contractor_rating_adviser',
			// 	),
			// ],
			
		),
	),
);
