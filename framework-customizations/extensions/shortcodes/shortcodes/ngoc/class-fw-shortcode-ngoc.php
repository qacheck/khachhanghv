<?php if (!defined('FW')) die('Forbidden');

class FW_Shortcode_Ngoc extends FW_Shortcode
{
	public $default = [
		'content'=>'',
		'proc1_label'=>'',
		'proc1'=>'',
		'proc2_label'=>'',
		'proc2'=>'',
		'proc3_label'=>'',
		'proc3'=>'',
		'proc4_label'=>'',
		'proc4'=>'',
		'phone'=>'',
		'note'=>'',
		'zalo'=>'',
		'url1'=>'',
		'url2'=>'',
		'url3'=>'',
		'url4'=>'',
		'url5'=>'',
		'file1'=>'',
		'file2'=>'',
		'file3'=>'',
		'file4'=>'',
		'file5'=>'',
	];

	public function _init()
	{
		add_action( 'wp_footer', [$this, 'edit_modal'] );

		add_action( 'rest_api_init', [$this, 'rest_api_init'] );
	}

	public function rest_api_init() {
		register_rest_route('theme-api/v1', '/ngoc/edit-form', [
			'methods' => WP_REST_Server::READABLE,
			'callback' => [$this, 'get_edit_form'],
			'permission_callback' => [$this, 'check_permission'],
			'args' => [ // làm sạch tham số
				'ngoc' => [
					'required'          => true,
					'validate_callback' => function($param) {
						return is_numeric($param);
					},
					'sanitize_callback' => 'absint',
				]
			]
		]);

		register_rest_route('theme-api/v1', '/ngoc/get-info', [
			'methods' => WP_REST_Server::READABLE,
			'callback' => [$this, 'get_info'],
			'permission_callback' => [$this, 'check_permission'],
			'args' => [ // làm sạch tham số
				'ngoc' => [
					'required'          => true,
					'validate_callback' => function($param) {
						return is_numeric($param);
					},
					'sanitize_callback' => 'absint',
				]
			]
		]);

		register_rest_route('theme-api/v1', '/ngoc/update', [
			'methods' => WP_REST_Server::CREATABLE,
			'callback' => [$this, 'update_ngoc'],
			'permission_callback' => [$this, 'check_permission'],
		]);

		register_rest_route('theme-api/v1', '/ngoc/toggle-hide', [
			'methods' => WP_REST_Server::CREATABLE,
			'callback' => [$this, 'ngoc_toggle_hide'],
			'permission_callback' => [$this, 'check_permission'],
			'args' => [ // làm sạch tham số
				'ngoc' => [
					'required'          => true,
					'validate_callback' => function($param) {
						return is_numeric($param);
					},
					'sanitize_callback' => 'absint',
				]
			]
		]);

		register_rest_route('theme-api/v1', '/ngoc/toggle', [
			'methods' => WP_REST_Server::CREATABLE,
			'callback' => [$this, 'ngoc_toggle'],
			'permission_callback' => [$this, 'check_permission'],
			'args' => [ // làm sạch tham số
				'ngoc' => [
					'required'          => true,
					'validate_callback' => function($param) {
						return is_numeric($param);
					},
					'sanitize_callback' => 'absint',
				]
			]
		]);

		register_rest_route('theme-api/v1', '/ngoc/sort', [
			'methods' => WP_REST_Server::CREATABLE,
			'callback' => [$this, 'sort'],
			'permission_callback' => [$this, 'check_permission'],
			'args' => [ // làm sạch tham số
				'ids' => [
					'required'          => true,
					'validate_callback' => function($param) {
						return is_array($param); // Bắt buộc phải là số
					},
					'sanitize_callback' => [$this, 'sanitize_ids'], //
				]
			]
		]);

		register_rest_route('theme-api/v1', '/ngoc/arrange-item', [
			'methods' => 'POST',
			'callback' => [$this, 'arrange_item'],
			'permission_callback' => [$this, 'check_permission'],
			'args' => [ // làm sạch tham số
				'id' => [
					'required'          => true,
					'validate_callback' => function($param) {
						return is_numeric($param);
					},
					'sanitize_callback' => 'absint',
				],
				'ids' => [
					'required'          => true,
					'validate_callback' => function($param) {
						return is_array($param);
					},
					'sanitize_callback' => [$this, 'sanitize_ids'],
				],
				'direction' => [
					'required'          => true,
					'validate_callback' => function($param) {
						return in_array($param, ['start', 'end']);
					},
					'sanitize_callback' => 'sanitize_key',
				]
			]
		]);
	}

	public function arrange_item( \WP_REST_Request $request ) {
		$id = $request->get_param('id');
		$ids = $request->get_param('ids');
		$direction = $request->get_param('direction');

		$ngoc = get_post( $id );

		if(!($ngoc instanceof \WP_Post)) {
			return new WP_Error(
				'rest_ngoc_incorrect',
				'Phần tử không hợp lệ.',
				array('status' => 404)
			);
		}

		unset($ids[array_search($id, $ids)]);

		if($direction=='start') {
			array_unshift($ids, $id);
		} elseif ($direction=='end') {
			array_push($ids, $id);
		}

		//debug_log($ids);

		foreach($ids as $i => $ID) {
			if ( current_user_can( 'edit_post', $ID ) ) wp_update_post( ['ID' => $ID, 'menu_order' => $i] );
		} 

		$response = [
			'success' => true,
			'message' => 'Đã sắp xếp',
			'data'    => [
				'ids' => $ids
			],
		];

		// 4. Trả về kết quả thành công chuẩn RESTful JSON
		return new WP_REST_Response(
			$response,
			200
		);
	}
	
	public function sort( \WP_REST_Request $request ) {
		$ids = ($request->has_param('ids'))?$request->get_param('ids'):[];

		if (empty($ids)) {
			return new WP_Error(
				'rest_items_is_empty',
				'Không có danh sách cần sắp xếp.',
				array('status' => 404)
			);
		}

		foreach ($ids as $index => $id) {
			if ( current_user_can( 'edit_post', $id ) ) wp_update_post( ['ID' => $id, 'menu_order' => $index] );
		}

		// 4. Trả về kết quả thành công chuẩn RESTful JSON
		return new WP_REST_Response(
			[
				'success' => true,
				'message' => 'Kết quả đã sẵn sàng',
				'data'    => [],
			],
			200
		);
	}

	public function sanitize_ids($ids) {
		return array_map('absint', $ids);
	}

	public function ngoc_toggle(\WP_REST_Request $request) {
		$ngoc = $request->has_param('ngoc')?absint($request->get_param('ngoc')):0;

		$ngoc_post = get_post($ngoc);

		if (!$ngoc_post || $ngoc_post->post_type !== 'ngoc') {
			return new WP_Error(
				'rest_ngoc_not_found',
				'Phần tử không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		$response = 0;
		
		$ngoc_removed = get_post_meta( $ngoc, '_ngoc_removed', true );

		if($ngoc_removed=='yes') {
			$ngoc_removed = 'no';
			$response = -1;
		} else {
			$ngoc_removed = 'yes';
			$response = 1;
		}

		update_post_meta($ngoc, '_ngoc_removed', $ngoc_removed);
		
		return new \WP_REST_Response(
			[
				'success' => true,
				'message' => 'Kết quả đã sẵn sàng',
				'data'    => [
					'status' => $response
				],
			],
			200
		);
	}

	public function ngoc_toggle_hide(\WP_REST_Request $request) {
		$ngoc = $request->has_param('ngoc')?absint($request->get_param('ngoc')):0;

		$ngoc_post = get_post($ngoc);

		if (!$ngoc_post || $ngoc_post->post_type !== 'ngoc') {
			return new WP_Error(
				'rest_ngoc_not_found',
				'Phần tử không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		$response = 0;
		
		$ngoc_hide = get_post_meta( $ngoc, '_ngoc_hide', true );

		if($ngoc_hide=='no') {
			$ngoc_hide = 'yes';
			$response = 1;
		} else {
			$ngoc_hide = 'no';
			$response = -1;
		}

		update_post_meta($ngoc, '_ngoc_hide', $ngoc_hide);
		
		return new \WP_REST_Response(
			[
				'success' => true,
				'message' => 'Kết quả đã sẵn sàng',
				'data'    => [
					'status' => $response
				],
			],
			200
		);
	}

	public function update_ngoc(\WP_REST_Request $request) {
		$ngoc = $request->has_param('ngoc')?absint($request->get_param('ngoc')):0;

		$ngoc_post = get_post($ngoc);

		if (!$ngoc_post || $ngoc_post->post_type !== 'ngoc') {
			return new WP_Error(
				'rest_ngoc_not_found',
				'Phần tử không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		$ngoc_content = $request->has_param('ngoc_content') ? wp_kses_post($request->get_param('ngoc_content')) : '';
		$ngoc_proc1_label = $request->has_param('ngoc_proc1_label') ? sanitize_text_field($request->get_param('ngoc_proc1_label')) : '';
		$ngoc_proc1 = $request->has_param('ngoc_proc1') ? sanitize_text_field($request->get_param('ngoc_proc1')) : '';
		$ngoc_proc2_label = $request->has_param('ngoc_proc2_label') ? sanitize_text_field($request->get_param('ngoc_proc2_label')) : '';
		$ngoc_proc2 = $request->has_param('ngoc_proc2') ? sanitize_text_field($request->get_param('ngoc_proc2')) : '';
		$ngoc_proc3_label = $request->has_param('ngoc_proc3_label') ? sanitize_text_field($request->get_param('ngoc_proc3_label')) : '';
		$ngoc_proc3 = $request->has_param('ngoc_proc3') ? sanitize_text_field($request->get_param('ngoc_proc3')) : '';
		$ngoc_proc4_label = $request->has_param('ngoc_proc4_label') ? sanitize_text_field($request->get_param('ngoc_proc4_label')) : '';
		$ngoc_proc4 = $request->has_param('ngoc_proc4') ? sanitize_text_field($request->get_param('ngoc_proc4')) : '';
		$ngoc_zalo = $request->has_param('ngoc_zalo') ? sanitize_text_field($request->get_param('ngoc_zalo')) : '';
		$ngoc_phone = $request->has_param('ngoc_phone') ? sanitize_text_field($request->get_param('ngoc_phone')) : '';
		$ngoc_note = $request->has_param('ngoc_note') ? sanitize_text_field($request->get_param('ngoc_note')) : '';

		$ngoc_url1 = $request->has_param('ngoc_url1') ? sanitize_url($request->get_param('ngoc_url1')) : '';
		$ngoc_url2 = $request->has_param('ngoc_url2') ? sanitize_url($request->get_param('ngoc_url2')) : '';
		$ngoc_url3 = $request->has_param('ngoc_url3') ? sanitize_url($request->get_param('ngoc_url3')) : '';
		$ngoc_url4 = $request->has_param('ngoc_url4') ? sanitize_url($request->get_param('ngoc_url4')) : '';
		$ngoc_url5 = $request->has_param('ngoc_url5') ? sanitize_url($request->get_param('ngoc_url5')) : '';

		$ngoc_file1 = $request->has_param('ngoc_file1')?absint($request->get_param('ngoc_file1')):'';
		$ngoc_file2 = $request->has_param('ngoc_file2')?absint($request->get_param('ngoc_file2')):'';
		$ngoc_file3 = $request->has_param('ngoc_file3')?absint($request->get_param('ngoc_file3')):'';
		$ngoc_file4 = $request->has_param('ngoc_file4')?absint($request->get_param('ngoc_file4')):'';
		$ngoc_file5 = $request->has_param('ngoc_file5')?absint($request->get_param('ngoc_file5')):'';

		$new_ngoc_data = [
			'content' => $ngoc_content,
			'proc1_label' => $ngoc_proc1_label,
			'proc1' => $ngoc_proc1,
			'proc2_label' => $ngoc_proc2_label,
			'proc2' => $ngoc_proc2,
			'proc3_label' => $ngoc_proc3_label,
			'proc3' => $ngoc_proc3,
			'proc4_label' => $ngoc_proc4_label,
			'proc4' => $ngoc_proc4,
			'phone' => $ngoc_phone,
			'note' => $ngoc_note,
			'zalo' => $ngoc_zalo,
			'url1' => $ngoc_url1,
			'url2' => $ngoc_url2,
			'url3' => $ngoc_url3,
			'url4' => $ngoc_url4,
			'url5' => $ngoc_url5,
			'file1' => $ngoc_file1,
			'file2' => $ngoc_file2,
			'file3' => $ngoc_file3,
			'file4' => $ngoc_file4,
			'file5' => $ngoc_file5,
		];

		$this->set_data($ngoc, $new_ngoc_data);

		return new WP_REST_Response(
			[
				'success' => true,
				'message' => 'Kết quả đã sẵn sàng',
				'data'    => [
					'msg' => '<p class="text-success">Đã lưu</p>'
				],
			],
			200
		);
	}

	public function get_info(\WP_REST_Request $request) {
		$ngoc = $request->get_param('ngoc');

		$ngoc_post = get_post($ngoc);

		if (!$ngoc_post || $ngoc_post->post_type !== 'ngoc') {
			return new WP_Error(
				'rest_ngoc_not_found',
				'Phần tử không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		$response = [
			'content' => '',
			'info' => '',
			'zalo' => '',
			'proc1' => '',
			'proc2' => '',
			'proc3' => '',
			'proc4' => '',
		];
		
		
		$default = $this->get_default_data($ngoc);

		$default_files = [];

		if($default['file1']) $default_files['file1'] = $default['file1'];
		if($default['file2']) $default_files['file2'] = $default['file2'];
		if($default['file3']) $default_files['file3'] = $default['file3'];
		if($default['file4']) $default_files['file4'] = $default['file4'];
		if($default['file5']) $default_files['file5'] = $default['file5'];

		$ngoc_data = $this->get_data($ngoc);

		$files = [];

		if($ngoc_data['file1']) $files['file1'] = $ngoc_data['file1'];
		if($ngoc_data['file2']) $files['file2'] = $ngoc_data['file2'];
		if($ngoc_data['file3']) $files['file3'] = $ngoc_data['file3'];
		if($ngoc_data['file4']) $files['file4'] = $ngoc_data['file4'];
		if($ngoc_data['file5']) $files['file5'] = $ngoc_data['file5'];

		$response['zalo'] = ($ngoc_data['zalo'])?'<a class="btn btn-sm btn-danger btn-shadow fw-bold ms-1" href="'.esc_url($ngoc_data['zalo']).'" target="_blank">Zalo</a>':'';
		$response['zalo'] .= ($default['zalo'])?'<a class="btn btn-sm btn-primary btn-shadow fw-bold ms-1" href="'.esc_url($default['zalo']).'" target="_blank">Zalo</a>':'';
		
		$response['proc1'] = (isset($ngoc_data['proc1']) && $ngoc_data['proc1']!='')?'<div class="bg-danger" title="'.esc_attr($ngoc_data['proc1_label']).'">'.esc_html(date('d/m', strtotime($ngoc_data['proc1']))).'</div>':'';
		$response['proc2'] = (isset($ngoc_data['proc2']) && $ngoc_data['proc2']!='')?'<div class="bg-danger" title="'.esc_attr($ngoc_data['proc2_label']).'">'.esc_html(date('d/m', strtotime($ngoc_data['proc2']))).'</div>':'';
		$response['proc3'] = (isset($ngoc_data['proc3']) && $ngoc_data['proc3']!='')?'<div class="bg-danger" title="'.esc_attr($ngoc_data['proc3_label']).'">'.esc_html(date('d/m', strtotime($ngoc_data['proc3']))).'</div>':'';
		$response['proc4'] = (isset($ngoc_data['proc4']) && $ngoc_data['proc4']!='')?'<div class="bg-danger" title="'.esc_attr($ngoc_data['proc4_label']).'">'.esc_html(date('d/m', strtotime($ngoc_data['proc4']))).'</div>':'';

		ob_start();
		
		if($ngoc_data['content']!='') {
			$content = '<div class="copy-text">'.wp_format_content($ngoc_data['content']).'</div><div class="text-end mb-3"><a class="zalo-copy btn btn-sm btn-primary" href="#">Copy</a></div>';
			?>
			<button type="button" class="btn-shadow btn btn-sm btn-danger fw-bold me-1" data-bs-toggle="popover" data-bs-title="Nội dung áp dụng" data-bs-content="<?=esc_attr($content)?>" data-bs-html="true" data-bs-sanitize="false">ÁP DỤNG</button>
			<?php
		}

		$response['content'] = ob_get_clean();

		ob_start();
		?>
		<div class="ngoc-title pt-3 mb-2 fs-5 text-green text-uppercase">
			<?php echo esc_html(get_the_title( $ngoc )); ?>
		</div>
		
		<?php
		if($default['phone']) {
		?>
		<div class="ngoc-phone mt-2 d-flex justify-content-center">
		<?php
			$phone_number = sanitize_phone_number($default['phone']);
			if($phone_number!='') { ?>
			<div class="btn-group btn-group-sm m-1">
				<span class="btn btn-primary user-select active"><?php echo esc_html($default['phone']); ?></span>
				<a class="btn btn-warning d-flex align-items-center" href="<?=esc_url(zalo_chat_url($phone_number))?>" target="_blank">Zalo</a>
			</div>
			<?php } ?>
		</div>
		<?php } ?>

		<?php
		if($ngoc_data['phone']) {
		?>
		<div class="ngoc-phone mt-2 d-flex justify-content-center">
		<?php
			$phone_number = sanitize_phone_number($ngoc_data['phone']);
			if($phone_number!='') { ?>
			<div class="btn-group btn-group-sm m-1">
				<span class="btn btn-danger user-select active"><?php echo esc_html($ngoc_data['phone']); ?></span>
				<a class="btn btn-warning d-flex align-items-center" href="<?=esc_url(zalo_chat_url($phone_number))?>" target="_blank">Zalo</a>
			</div>
			<?php } ?>
		</div>
		<?php } ?>

		<?php
		if($default['note']) {
		?>
		<div class="ngoc-note mt-2 d-flex justify-content-center">
			<div class="text-yellow">
				<?php echo esc_html($default['note']); ?></span>
			</div>
		</div>
		<?php } ?>
		
		<?php
		if($ngoc_data['note']) {
		?>
		<div class="ngoc-note mt-2 d-flex justify-content-center">
			<div class="text-red">
				<?php echo esc_html($ngoc_data['note']); ?></span>
			</div>
		</div>
		<?php } ?>

		<?php if($default['url1'] || $default['url2'] || $default['url3'] || $default['url4'] || $default['url5']) { ?>
		<div class="d-flex flex-wrap justify-content-center ngoc-urls mt-2">
			<?php
			if($default['url1']) {
				?>
				<a class="btn btn-sm btn-primary my-1 mx-1" href="<?=esc_url($default['url1'])?>" target="_blank">Link 1</a>
				<?php
			}
			if($default['url2']) {
				?>
				<a class="btn btn-sm btn-primary my-1 mx-1" href="<?=esc_url($default['url2'])?>" target="_blank">Link 2</a>
				<?php
			}
			if($default['url3']) {
				?>
				<a class="btn btn-sm btn-primary my-1 mx-1" href="<?=esc_url($default['url3'])?>" target="_blank">Link 3</a>
				<?php
			}
			if($default['url4']) {
				?>
				<a class="btn btn-sm btn-primary my-1 mx-1" href="<?=esc_url($default['url4'])?>" target="_blank">Link 4</a>
				<?php
			}
			if($default['url5']) {
				?>
				<a class="btn btn-sm btn-primary my-1 mx-1" href="<?=esc_url($default['url5'])?>" target="_blank">Link 5</a>
				<?php
			}
			
			?>
		</div>
		<?php } ?>

		<?php if($ngoc_data['url1'] || $ngoc_data['url2'] || $ngoc_data['url3'] || $ngoc_data['url4'] || $ngoc_data['url5']) { ?>
		<div class="d-flex flex-wrap justify-content-center ngoc-urls mt-2">
			<?php
			if($ngoc_data['url1']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($ngoc_data['url1'])?>" target="_blank">Link 1</a>
				<?php
			}
			if($ngoc_data['url2']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($ngoc_data['url2'])?>" target="_blank">Link 2</a>
				<?php
			}
			if($ngoc_data['url3']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($ngoc_data['url3'])?>" target="_blank">Link 3</a>
				<?php
			}
			if($ngoc_data['url4']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($ngoc_data['url4'])?>" target="_blank">Link 4</a>
				<?php
			}
			if($ngoc_data['url5']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($ngoc_data['url5'])?>" target="_blank">Link 5</a>
				<?php
			}
			
			?>
		</div>
		<?php } ?>

		<?php if($default_files) { ?>
		<div class="d-flex flex-wrap justify-content-center ngoc-files mt-2">
			<?php
			foreach ($default_files as $file_key => $file_value) {
				$file_url = wp_get_attachment_url($file_value['attachment_id']);
				?>
				<a class="btn btn-sm btn-primary my-1 mx-1" href="<?=esc_url($file_url)?>" target="_blank">File <?=esc_html(substr($file_key, 4))?></a>
				<?php
			}
			?>
		</div>
		<?php } ?>

		<?php if($files) { ?>
		<div class="d-flex flex-wrap justify-content-center ngoc-files mt-2">
			<?php
			foreach ($files as $file_key => $file_value) {
				$file_url = wp_get_attachment_url($file_value['attachment_id']);
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($file_url)?>" target="_blank">File <?=esc_html(substr($file_key, 4))?></a>
				<?php
			}
			?>
		</div>
		<?php }

		$response['info'] = ob_get_clean();
		
		return new \WP_REST_Response(
			[
				'success' => true,
				'message' => 'Kết quả đã sẵn sàng',
				'data'    => $response,
			],
			200
		);
	}

	public function get_edit_form(\WP_REST_Request $request) {
		$ngoc = $request->get_param('ngoc');

		$ngoc_post = get_post($ngoc);

		if (!$ngoc_post || $ngoc_post->post_type !== 'ngoc') {
			return new WP_Error(
				'rest_ngoc_not_found',
				'Phần tử không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		$ngoc_data = $this->get_data($ngoc);
		
		ob_start();
		?>
		<form id="frm-edit-ngoc" method="POST" action="">
			<input type="hidden" id="ngoc" name="ngoc" value="<?=$ngoc?>">
			<div class="row mb-3">
				<div class="col-lg-7">
					<div class="h-100">
						<div class="sticky-top">
							<div class="mb-3">
								Nội dung áp dụng
								<?php
								$settings = [
									'media_buttons' => false,
									'teeny'         => false,
									'quicktags'     => false,
									'editor_height' => '560',
									'tinymce'       => [
										'toolbar1' => 'bold,italic,underline,alignleft,aligncenter,alignright,alignjustify,link,unlink,bullist,numlist,undo,redo,fullscreen',
										'toolbar2' => 'fontsizeselect,forecolor,pastetext,removeformat,charmap',
										'content_style' => 'body { font-family: Arial, Helvetica, sans-serif; font-size: 16px; }',
										'fontsize_formats' => "8px 10px 12px 14px 16px 18px 20px 22px 24px 26px 28px 30px 32px 34px 36px 38px 40px 48px"
									]
								];
								wp_editor( $ngoc_data['content'], 'ngoc_content', $settings);
								?>
								<input type="hidden" id="ngoc_content_settings" value="<?=esc_attr(json_encode($settings))?>">
							</div>
						</div>
					</div>
				</div>
				<div class="col-lg-5">
					<div class="h-100">
						<div class="sticky-top">
							<div class="mb-3">
								<input class="form-control mb-2" type="text" value="<?php echo ($ngoc_data['proc1_label']!='')?esc_html($ngoc_data['proc1_label']):''; ?>" name="ngoc_proc1_label" id="ngoc_proc1_label" placeholder="Ghi chú ngày 1">
								<input class="form-control" type="date" value="<?php echo ($ngoc_data['proc1']!='')?esc_html(date('Y-m-d', strtotime($ngoc_data['proc1']))):''; ?>" name="ngoc_proc1" id="ngoc_proc1">
							</div>
							<div class="mb-3">
								<input class="form-control mb-2" type="text" value="<?php echo ($ngoc_data['proc2_label']!='')?esc_html($ngoc_data['proc2_label']):''; ?>" name="ngoc_proc2_label" id="ngoc_proc2_label" placeholder="Ghi chú ngày 2">
								<input class="form-control" type="date" value="<?php echo ($ngoc_data['proc2']!='')?esc_html(date('Y-m-d', strtotime($ngoc_data['proc2']))):''; ?>" name="ngoc_proc2" id="ngoc_proc2">
							</div>
							<div class="mb-3">
								<input class="form-control mb-2" type="text" value="<?php echo ($ngoc_data['proc3_label']!='')?esc_html($ngoc_data['proc3_label']):''; ?>" name="ngoc_proc3_label" id="ngoc_proc3_label" placeholder="Ghi chú ngày 3">
								<input class="form-control" type="date" value="<?php echo ($ngoc_data['proc3']!='')?esc_html(date('Y-m-d', strtotime($ngoc_data['proc3']))):''; ?>" name="ngoc_proc3" id="ngoc_proc3">
							</div>
							<div class="mb-3">
								<input class="form-control mb-2" type="text" value="<?php echo ($ngoc_data['proc4_label']!='')?esc_html($ngoc_data['proc4_label']):''; ?>" name="ngoc_proc4_label" id="ngoc_proc4_label" placeholder="Ghi chú ngày 4">
								<input class="form-control" type="date" value="<?php echo ($ngoc_data['proc4']!='')?esc_html(date('Y-m-d', strtotime($ngoc_data['proc4']))):''; ?>" name="ngoc_proc4" id="ngoc_proc4">
							</div>
							<div class="mb-3">
								Số điện thoại
								<input type="text" id="ngoc_phone" name="ngoc_phone" class="form-control" value="<?php echo esc_attr($ngoc_data['phone']); ?>">
							</div>
							<div class="mb-3">
								Ghi chú
								<input type="text" id="ngoc_note" name="ngoc_note" class="form-control" value="<?php echo esc_attr($ngoc_data['note']); ?>">
							</div>
							<div class="mb-3">
								Link nhóm zalo
								<input type="text" id="ngoc_zalo" name="ngoc_zalo" class="form-control" value="<?php echo esc_attr($ngoc_data['zalo']); ?>">
							</div>
							<div class="mb-3">
								Link 1
								<input type="text" id="ngoc_url1" name="ngoc_url1" class="form-control" value="<?php echo esc_attr($ngoc_data['url1']); ?>">
							</div>
							<div class="mb-3">
								Link 2
								<input type="text" id="ngoc_url2" name="ngoc_url2" class="form-control" value="<?php echo esc_attr($ngoc_data['url2']); ?>">
							</div>
							<div class="mb-3">
								Link 3
								<input type="text" id="ngoc_url3" name="ngoc_url3" class="form-control" value="<?php echo esc_attr($ngoc_data['url3']); ?>">
							</div>
							<div class="mb-3">
								Link 4
								<input type="text" id="ngoc_url4" name="ngoc_url4" class="form-control" value="<?php echo esc_attr($ngoc_data['url4']); ?>">
							</div>
							<div class="mb-3">
								Link 5
								<input type="text" id="ngoc_url5" name="ngoc_url5" class="form-control" value="<?php echo esc_attr($ngoc_data['url5']); ?>">
							</div>
							<div class="mb-3">
								File 1
								<div class="ngoc-file-upload-wrap d-flex border p-1">
									<input type="hidden" class="ngoc_file" name="ngoc_file1" value="<?php echo ($ngoc_data['file1'])?absint($ngoc_data['file1']):''; ?>">
									<div class="flex-grow-1 file_preview">
										<div class="d-flex align-items-start flex-wrap">
											<span class="filename">
											<?php
											if($ngoc_data['file1']) {
												echo esc_html(basename(wp_get_attachment_url($ngoc_data['file1'])));
											}
											?>
											</span>
											<a href="#" class="fileremove text-red ms-2<?php echo ($ngoc_data['file1'])?'':' hide'; ?>"><span class="dashicons dashicons-dismiss"></span></a>
										</div>
									</div>
									<div class=""><button type="button" class="btn btn-sm btn-danger ngoc_file_upload_button text-nowrap">Tải lên</button></div>
								</div>
							</div>
							<div class="mb-3">
								File 2
								<div class="ngoc-file-upload-wrap d-flex border p-1">
									<input type="hidden" class="ngoc_file" name="ngoc_file2" value="<?php echo ($ngoc_data['file2'])?absint($ngoc_data['file2']):''; ?>">
									<div class="flex-grow-1 file_preview">
										<div class="d-flex align-items-start flex-wrap">
											<span class="filename">
											<?php
											if($ngoc_data['file2']) {
												echo esc_html(basename(wp_get_attachment_url($ngoc_data['file2'])));
											}
											?>
											</span>
											<a href="#" class="fileremove text-red ms-2<?php echo ($ngoc_data['file2'])?'':' hide'; ?>"><span class="dashicons dashicons-dismiss"></span></a>
										</div>
									</div>
									<div class=""><button type="button" class="btn btn-sm btn-danger ngoc_file_upload_button text-nowrap">Tải lên</button></div>
								</div>
							</div>
							<div class="mb-3">
								File 3
								<div class="ngoc-file-upload-wrap d-flex border p-1">
									<input type="hidden" class="ngoc_file" name="ngoc_file3" value="<?php echo ($ngoc_data['file3'])?absint($ngoc_data['file3']):''; ?>">
									<div class="flex-grow-1 file_preview">
										<div class="d-flex align-items-start flex-wrap">
											<span class="filename">
											<?php
											if($ngoc_data['file3']) {
												echo esc_html(basename(wp_get_attachment_url($ngoc_data['file3'])));
											}
											?>
											</span>
											<a href="#" class="fileremove text-red ms-2<?php echo ($ngoc_data['file3'])?'':' hide'; ?>"><span class="dashicons dashicons-dismiss"></span></a>
										</div>
									</div>
									<div class=""><button type="button" class="btn btn-sm btn-danger ngoc_file_upload_button text-nowrap">Tải lên</button></div>
								</div>	
							</div>
							<div class="mb-3">
								File 4
								<div class="ngoc-file-upload-wrap d-flex border p-1">
									<input type="hidden" class="ngoc_file" name="ngoc_file4" value="<?php echo ($ngoc_data['file4'])?absint($ngoc_data['file4']):''; ?>">
									<div class="flex-grow-1 file_preview">
										<div class="d-flex align-items-start flex-wrap">
											<span class="filename">
											<?php
											if($ngoc_data['file4']) {
												echo esc_html(basename(wp_get_attachment_url($ngoc_data['file4'])));
											}
											?>
											</span>
											<a href="#" class="fileremove text-red ms-2<?php echo ($ngoc_data['file4'])?'':' hide'; ?>"><span class="dashicons dashicons-dismiss"></span></a>
										</div>
									</div>
									<div class=""><button type="button" class="btn btn-sm btn-danger ngoc_file_upload_button text-nowrap">Tải lên</button></div>
								</div>
							</div>
							<div class="mb-3">
								File 5
								<div class="ngoc-file-upload-wrap d-flex border p-1">
									<input type="hidden" class="ngoc_file" name="ngoc_file5" value="<?php echo ($ngoc_data['file5'])?absint($ngoc_data['file5']):''; ?>">
									<div class="flex-grow-1 file_preview">
										<div class="d-flex align-items-start flex-wrap">
											<span class="filename">
											<?php
											if($ngoc_data['file5']) {
												echo esc_html(basename(wp_get_attachment_url($ngoc_data['file5'])));
											}
											?>
											</span>
											<a href="#" class="fileremove text-red ms-2<?php echo ($ngoc_data['file5'])?'':' hide'; ?>"><span class="dashicons dashicons-dismiss"></span></a>
										</div>
									</div>
									<div class=""><button type="button" class="btn btn-sm btn-danger ngoc_file_upload_button text-nowrap">Tải lên</button></div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div id="edit-ngoc-response" class="text-center"></div>
			<div class="mb-3">
				<button type="submit" class="btn btn-lg btn-danger text-uppercase fw-bold text-yellow text-nowrap d-block w-100" id="edit-ngoc-submit">Lưu lại</button>
			</div>
		</form>
		<?php
		$form = ob_get_clean();

		return new \WP_REST_Response(
			[
				'success' => true,
				'message' => 'Kết quả đã sẵn sàng',
				'data'    => [
					'form' => $form
				],
			],
			200
		);
	}

	public function check_permission( \WP_REST_Request $request ) {
		// 1. Kiểm tra đăng nhập trước
		if (!is_user_logged_in()) {
			return new WP_Error('rest_forbidden', 'Bạn phải đăng nhập trước.', array('status' => 401));
		}

		// 4. Quyền đặc cách: Nếu là Admin thì cho qua luôn
		if (current_user_can('manage_options') || current_user_can('edit_ngocs')) {
			return true;
		}

		// 6. Trả về mã lỗi 403 chuẩn RESTful
		return new WP_Error('rest_cannot_edit', 'Không có quyền!', array('status' => 403));
	}

	public function get_default_data($ngoc) {
		return [
			'content' => fw_get_db_post_option($ngoc, 'ngoc_content'),
			'content_voice' => fw_get_db_post_option($ngoc, 'ngoc_content_voice'),
			'url' => fw_get_db_post_option($ngoc, 'ngoc_url'),
			'zalo' => fw_get_db_post_option($ngoc, 'ngoc_zalo'),
			'phone' => fw_get_db_post_option($ngoc,'ngoc_phone'),
			'note' => fw_get_db_post_option($ngoc,'ngoc_note'),
			'pcpath' => fw_get_db_post_option($ngoc,'ngoc_pcpath'),
			'url1' => fw_get_db_post_option($ngoc, 'ngoc_url1'),
			'url2' => fw_get_db_post_option($ngoc, 'ngoc_url2'),
			'url3' => fw_get_db_post_option($ngoc, 'ngoc_url3'),
			'url4' => fw_get_db_post_option($ngoc, 'ngoc_url4'),
			'url5' => fw_get_db_post_option($ngoc, 'ngoc_url5'),
			'file1' => fw_get_db_post_option($ngoc, 'ngoc_file1'),
			'file2' => fw_get_db_post_option($ngoc, 'ngoc_file2'),
			'file3' => fw_get_db_post_option($ngoc, 'ngoc_file3'),
			'file4' => fw_get_db_post_option($ngoc, 'ngoc_file4'),
			'file5' => fw_get_db_post_option($ngoc, 'ngoc_file5'),
		];
	}

	public function set_data($ngoc, $data) {
		return update_post_meta($ngoc, '_data', $data);
	}

	public function get_data($ngoc) {
		$ngoc_data = get_post_meta($ngoc, '_data', true);
		if(empty($ngoc_data)) $ngoc_data = [];
		$ngoc_data += $this->default;
		return $ngoc_data;
	}

	public function edit_modal() {
		?>
		<div class="modal fade" id="edit-ngocs" data-bs-backdrop="static" data-bs-focus="false" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="edit-ngocs-label">
			<div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title" id="edit-ngocs-label"></h5>
						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
					</div>
					<div class="modal-body"></div>
				</div>
			</div>
		</div>
		<?php
	}
}
