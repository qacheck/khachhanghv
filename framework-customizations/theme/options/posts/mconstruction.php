<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}
/**
 * Framework options
 *
 * @var array $options Fill this array with options to generate framework settings form in backend
 */

$options = array(
	'mconstruction' => array(
		'context' => 'advanced',
		'title'   => 'Thông tin',
		'type'    => 'box',
        'options' => array(
			'web' => array(
				'label' => 'URL web',
				'type' => 'text'
			),
			'fb' => array(
				'label' => 'URL facebook',
				'type' => 'text'
			),
			'yt' => array(
				'label' => 'URL youtube',
				'type' => 'text'
			),
			'tt' => array(
				'label' => 'URL tiktok',
				'type' => 'text'
			),
			'last_date' => array(
				'type'  => 'date-picker',
				'label' => 'Ngày save cũ nhất',
				'monday-first' => true,
				'min-date' => date('d-m-Y', mktime(0, 0, 0, 1, 1, 2022)),
				//'max-date' => null,
			),
			'end_date' => array(
				'type'  => 'date-picker',
				'label' => 'Ngày save mới nhất',
				'monday-first' => true,
				'min-date' => date('d-m-Y', mktime(0, 0, 0, 1, 1, 2022)),
				//'max-date' => null,
			),
			'pcpath' => array(
				'label' => 'Thư mục',
				'type' => 'text',
			),
		),
	),
);