<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}
/**
 * Framework options
 *
 * @var array $options Fill this array with options to generate framework settings form in backend
 */

$options = array(
	array(
		'context' => 'advanced',
		'title'   => 'Cài đặt nâng cao',
		'type'    => 'box',
        'options' => array(
        	'user_can' => array(
				'label' => 'Người dùng',
				'desc'  => '',
				'type'  => 'multi-select',
				'population' => 'users',
				'source' => ['subscriber'],
				'limit' => 100
			),
		),
    ),

);
