<?php
if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

$options = array(
	'album_api' => array(
    	'type' => 'tab',
		'title' => 'Cài đặt API',
		'options' => array(
			'album686_api' => array(
				'type' => 'tab',
				'title' => 'ALBUM 686',
				'options' => array(
					'album686_appurl' => array(
						'label' => 'API url gốc',
						'type'  => 'text',
					),
					'album686_appname' => array(
						'label' => 'Người dùng',
						'type'  => 'text',
					),
					'album686_apppass' => array(
						'label' => 'Mật khẩu',
						'type'  => 'text',
					),
				),
			),
			'album68_api' => array(
				'type' => 'tab',
				'title' => 'ALBUM 68',
				'options' => array(
					'album68_appurl' => array(
						'label' => 'API url gốc',
						'type'  => 'text',
					),
					'album68_appname' => array(
						'label' => 'Người dùng',
						'type'  => 'text',
					),
					'album68_apppass' => array(
						'label' => 'Mật khẩu',
						'type'  => 'text',
					),
				),
			),
			'album86_api' => array(
				'type' => 'tab',
				'title' => 'ALBUM 86',
				'options' => array(
					'album86_appurl' => array(
						'label' => 'API url gốc',
						'type'  => 'text',
					),
					'album86_appname' => array(
						'label' => 'Người dùng',
						'type'  => 'text',
					),
					'album86_apppass' => array(
						'label' => 'Mật khẩu',
						'type'  => 'text',
					),
				),
			),
			'album_api' => array(
				'type' => 'tab',
				'title' => 'ALBUM DEV',
				'options' => array(
					'album_appurl' => array(
						'label' => 'API url gốc',
						'type'  => 'text',
					),
					'album_appname' => array(
						'label' => 'Người dùng',
						'type'  => 'text',
					),
					'album_apppass' => array(
						'label' => 'Mật khẩu',
						'type'  => 'text',
					),
				),
			),
			'google_api' => array(
				'type' => 'tab',
				'title' => 'Google API',
				'options' => array(
					'map_api_key' => array(
						'label' => __( 'Google map api key' ),
						'type'  => 'text',
					),

					'recaptcha_key' => array(
						'label' => __( 'Recaptcha key' ),
						'type'  => 'text',
					),
					'recaptcha_secret' => array(
						'label' => __( 'Recaptcha secret' ),
						'type'  => 'text',
					),
				),
			),
			'facebook_api' => array(
		    	'type' => 'tab',
				'title' => 'Facebook API',
				'options' => array(
					'fbapp_id' => array(
						'label' => __( 'Facebook app id' ),
						'type'  => 'text',
					),
					'fbapp_secret' => array(
						'label' => __( 'Facebook app secret' ),
						'type'  => 'password',
					),
					'fbapp_auth_uri' => array(
						'label' => __( 'Facebook Authorized redirect URIs' ),
						'type'  => 'text',
					),
				),
			),
			'cloudflare_api' => array(
		    	'type' => 'tab',
				'title' => 'Cloudflare API',
				'options' => array(
					'cf_turnstile_key' => array(
						'label' => __( 'Turnstile key' ),
						'type'  => 'text',
					),
					'cf_turnstile_secret' => array(
						'label' => __( 'Turnstile secret' ),
						'type'  => 'text',
					),
				),
			),
		),
	),
);