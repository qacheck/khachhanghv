<?php if (!defined('FW')) die('Forbidden');

class FW_Shortcode_Exterior extends FW_Shortcode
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
		register_rest_route('theme-api/v1', '/exterior/edit-form', [
			'methods' => WP_REST_Server::READABLE,
			'callback' => [$this, 'get_edit_form'],
			'permission_callback' => [$this, 'check_permission'],
			'args' => [ // làm sạch tham số
				'exterior' => [
					'required'          => true,
					'validate_callback' => function($param) {
						return is_numeric($param);
					},
					'sanitize_callback' => 'absint',
				]
			]
		]);

		register_rest_route('theme-api/v1', '/exterior/get-info', [
			'methods' => WP_REST_Server::READABLE,
			'callback' => [$this, 'get_info'],
			'permission_callback' => [$this, 'check_permission'],
			'args' => [ // làm sạch tham số
				'exterior' => [
					'required'          => true,
					'validate_callback' => function($param) {
						return is_numeric($param);
					},
					'sanitize_callback' => 'absint',
				]
			]
		]);

		register_rest_route('theme-api/v1', '/exterior/update', [
			'methods' => WP_REST_Server::CREATABLE,
			'callback' => [$this, 'update_exterior'],
			'permission_callback' => [$this, 'check_permission'],
		]);

		register_rest_route('theme-api/v1', '/exterior/toggle-hide', [
			'methods' => WP_REST_Server::CREATABLE,
			'callback' => [$this, 'exterior_toggle_hide'],
			'permission_callback' => [$this, 'check_permission'],
			'args' => [ // làm sạch tham số
				'exterior' => [
					'required'          => true,
					'validate_callback' => function($param) {
						return is_numeric($param);
					},
					'sanitize_callback' => 'absint',
				]
			]
		]);

		register_rest_route('theme-api/v1', '/exterior/toggle', [
			'methods' => WP_REST_Server::CREATABLE,
			'callback' => [$this, 'exterior_toggle'],
			'permission_callback' => [$this, 'check_permission'],
			'args' => [ // làm sạch tham số
				'exterior' => [
					'required'          => true,
					'validate_callback' => function($param) {
						return is_numeric($param);
					},
					'sanitize_callback' => 'absint',
				]
			]
		]);

		register_rest_route('theme-api/v1', '/exterior/sort', [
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

		register_rest_route('theme-api/v1', '/exterior/arrange-item', [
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

		$exterior = get_post( $id );

		if(!($exterior instanceof \WP_Post)) {
			return new WP_Error(
				'rest_exterior_incorrect',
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

	public function exterior_toggle(\WP_REST_Request $request) {
		$exterior = $request->has_param('exterior')?absint($request->get_param('exterior')):0;

		$exterior_post = get_post($exterior);

		if (!$exterior_post || $exterior_post->post_type !== 'exterior') {
			return new WP_Error(
				'rest_exterior_not_found',
				'Phần tử không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		$response = 0;
		
		$exterior_removed = get_post_meta( $exterior, '_exterior_removed', true );

		if($exterior_removed=='yes') {
			$exterior_removed = 'no';
			$response = -1;
		} else {
			$exterior_removed = 'yes';
			$response = 1;
		}

		update_post_meta($exterior, '_exterior_removed', $exterior_removed);
		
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

	public function exterior_toggle_hide(\WP_REST_Request $request) {
		$exterior = $request->has_param('exterior')?absint($request->get_param('exterior')):0;

		$exterior_post = get_post($exterior);

		if (!$exterior_post || $exterior_post->post_type !== 'exterior') {
			return new WP_Error(
				'rest_exterior_not_found',
				'Phần tử không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		$response = 0;
		
		$exterior_hide = get_post_meta( $exterior, '_exterior_hide', true );

		if($exterior_hide=='no') {
			$exterior_hide = 'yes';
			$response = 1;
		} else {
			$exterior_hide = 'no';
			$response = -1;
		}

		update_post_meta($exterior, '_exterior_hide', $exterior_hide);
		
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

	public function update_exterior(\WP_REST_Request $request) {
		$exterior = $request->has_param('exterior')?absint($request->get_param('exterior')):0;

		$exterior_post = get_post($exterior);

		if (!$exterior_post || $exterior_post->post_type !== 'exterior') {
			return new WP_Error(
				'rest_exterior_not_found',
				'Phần tử không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		$exterior_content = $request->has_param('exterior_content') ? wp_kses_post($request->get_param('exterior_content')) : '';
		$exterior_proc1_label = $request->has_param('exterior_proc1_label') ? sanitize_text_field($request->get_param('exterior_proc1_label')) : '';
		$exterior_proc1 = $request->has_param('exterior_proc1') ? sanitize_text_field($request->get_param('exterior_proc1')) : '';
		$exterior_proc2_label = $request->has_param('exterior_proc2_label') ? sanitize_text_field($request->get_param('exterior_proc2_label')) : '';
		$exterior_proc2 = $request->has_param('exterior_proc2') ? sanitize_text_field($request->get_param('exterior_proc2')) : '';
		$exterior_proc3_label = $request->has_param('exterior_proc3_label') ? sanitize_text_field($request->get_param('exterior_proc3_label')) : '';
		$exterior_proc3 = $request->has_param('exterior_proc3') ? sanitize_text_field($request->get_param('exterior_proc3')) : '';
		$exterior_proc4_label = $request->has_param('exterior_proc4_label') ? sanitize_text_field($request->get_param('exterior_proc4_label')) : '';
		$exterior_proc4 = $request->has_param('exterior_proc4') ? sanitize_text_field($request->get_param('exterior_proc4')) : '';
		$exterior_zalo = $request->has_param('exterior_zalo') ? sanitize_text_field($request->get_param('exterior_zalo')) : '';
		$exterior_phone = $request->has_param('exterior_phone') ? sanitize_text_field($request->get_param('exterior_phone')) : '';
		$exterior_note = $request->has_param('exterior_note') ? sanitize_text_field($request->get_param('exterior_note')) : '';

		$exterior_url1 = $request->has_param('exterior_url1') ? sanitize_url($request->get_param('exterior_url1')) : '';
		$exterior_url2 = $request->has_param('exterior_url2') ? sanitize_url($request->get_param('exterior_url2')) : '';
		$exterior_url3 = $request->has_param('exterior_url3') ? sanitize_url($request->get_param('exterior_url3')) : '';
		$exterior_url4 = $request->has_param('exterior_url4') ? sanitize_url($request->get_param('exterior_url4')) : '';
		$exterior_url5 = $request->has_param('exterior_url5') ? sanitize_url($request->get_param('exterior_url5')) : '';

		$exterior_file1 = $request->has_param('exterior_file1')?absint($request->get_param('exterior_file1')):'';
		$exterior_file2 = $request->has_param('exterior_file2')?absint($request->get_param('exterior_file2')):'';
		$exterior_file3 = $request->has_param('exterior_file3')?absint($request->get_param('exterior_file3')):'';
		$exterior_file4 = $request->has_param('exterior_file4')?absint($request->get_param('exterior_file4')):'';
		$exterior_file5 = $request->has_param('exterior_file5')?absint($request->get_param('exterior_file5')):'';

		$new_exterior_data = [
			'content' => $exterior_content,
			'proc1_label' => $exterior_proc1_label,
			'proc1' => $exterior_proc1,
			'proc2_label' => $exterior_proc2_label,
			'proc2' => $exterior_proc2,
			'proc3_label' => $exterior_proc3_label,
			'proc3' => $exterior_proc3,
			'proc4_label' => $exterior_proc4_label,
			'proc4' => $exterior_proc4,
			'phone' => $exterior_phone,
			'note' => $exterior_note,
			'zalo' => $exterior_zalo,
			'url1' => $exterior_url1,
			'url2' => $exterior_url2,
			'url3' => $exterior_url3,
			'url4' => $exterior_url4,
			'url5' => $exterior_url5,
			'file1' => $exterior_file1,
			'file2' => $exterior_file2,
			'file3' => $exterior_file3,
			'file4' => $exterior_file4,
			'file5' => $exterior_file5,
		];

		$this->set_data($exterior, $new_exterior_data);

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
		$exterior = $request->get_param('exterior');

		$exterior_post = get_post($exterior);

		if (!$exterior_post || $exterior_post->post_type !== 'exterior') {
			return new WP_Error(
				'rest_exterior_not_found',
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
		
		
		$default = $this->get_default_data($exterior);

		$default_files = [];

		if($default['file1']) $default_files['file1'] = $default['file1'];
		if($default['file2']) $default_files['file2'] = $default['file2'];
		if($default['file3']) $default_files['file3'] = $default['file3'];
		if($default['file4']) $default_files['file4'] = $default['file4'];
		if($default['file5']) $default_files['file5'] = $default['file5'];

		$exterior_data = $this->get_data($exterior);

		$files = [];

		if($exterior_data['file1']) $files['file1'] = $exterior_data['file1'];
		if($exterior_data['file2']) $files['file2'] = $exterior_data['file2'];
		if($exterior_data['file3']) $files['file3'] = $exterior_data['file3'];
		if($exterior_data['file4']) $files['file4'] = $exterior_data['file4'];
		if($exterior_data['file5']) $files['file5'] = $exterior_data['file5'];

		$response['zalo'] = ($exterior_data['zalo'])?'<a class="btn btn-sm btn-danger btn-shadow fw-bold ms-1" href="'.esc_url($exterior_data['zalo']).'" target="_blank">Zalo</a>':'';
		$response['zalo'] .= ($default['zalo'])?'<a class="btn btn-sm btn-primary btn-shadow fw-bold ms-1" href="'.esc_url($default['zalo']).'" target="_blank">Zalo</a>':'';
		
		$response['proc1'] = (isset($exterior_data['proc1']) && $exterior_data['proc1']!='')?'<div class="bg-danger" title="'.esc_attr($exterior_data['proc1_label']).'">'.esc_html(date('d/m', strtotime($exterior_data['proc1']))).'</div>':'';
		$response['proc2'] = (isset($exterior_data['proc2']) && $exterior_data['proc2']!='')?'<div class="bg-danger" title="'.esc_attr($exterior_data['proc2_label']).'">'.esc_html(date('d/m', strtotime($exterior_data['proc2']))).'</div>':'';
		$response['proc3'] = (isset($exterior_data['proc3']) && $exterior_data['proc3']!='')?'<div class="bg-danger" title="'.esc_attr($exterior_data['proc3_label']).'">'.esc_html(date('d/m', strtotime($exterior_data['proc3']))).'</div>':'';
		$response['proc4'] = (isset($exterior_data['proc4']) && $exterior_data['proc4']!='')?'<div class="bg-danger" title="'.esc_attr($exterior_data['proc4_label']).'">'.esc_html(date('d/m', strtotime($exterior_data['proc4']))).'</div>':'';

		ob_start();
		
		if($exterior_data['content']!='') {
			$content = '<div class="copy-text">'.wp_format_content($exterior_data['content']).'</div><div class="text-end mb-3"><a class="zalo-copy btn btn-sm btn-primary" href="#">Copy</a></div>';
			?>
			<button type="button" class="btn-shadow btn btn-sm btn-danger fw-bold me-1" data-bs-toggle="popover" data-bs-title="Nội dung áp dụng" data-bs-content="<?=esc_attr($content)?>" data-bs-html="true" data-bs-sanitize="false">ÁP DỤNG</button>
			<?php
		}

		$response['content'] = ob_get_clean();

		ob_start();
		?>
		<div class="exterior-title pt-3 mb-2 fs-5 text-green text-uppercase">
			<?php echo esc_html(get_the_title( $exterior )); ?>
		</div>
		
		<?php
		if($default['phone']) {
		?>
		<div class="exterior-phone mt-2 d-flex justify-content-center">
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
		if($exterior_data['phone']) {
		?>
		<div class="exterior-phone mt-2 d-flex justify-content-center">
		<?php
			$phone_number = sanitize_phone_number($exterior_data['phone']);
			if($phone_number!='') { ?>
			<div class="btn-group btn-group-sm m-1">
				<span class="btn btn-danger user-select active"><?php echo esc_html($exterior_data['phone']); ?></span>
				<a class="btn btn-warning d-flex align-items-center" href="<?=esc_url(zalo_chat_url($phone_number))?>" target="_blank">Zalo</a>
			</div>
			<?php } ?>
		</div>
		<?php } ?>

		<?php
		if($default['note']) {
		?>
		<div class="exterior-note mt-2 d-flex justify-content-center">
			<div class="text-yellow">
				<?php echo esc_html($default['note']); ?></span>
			</div>
		</div>
		<?php } ?>
		
		<?php
		if($exterior_data['note']) {
		?>
		<div class="exterior-note mt-2 d-flex justify-content-center">
			<div class="text-red">
				<?php echo esc_html($exterior_data['note']); ?></span>
			</div>
		</div>
		<?php } ?>

		<?php if($default['url1'] || $default['url2'] || $default['url3'] || $default['url4'] || $default['url5']) { ?>
		<div class="d-flex flex-wrap justify-content-center exterior-urls mt-2">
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

		<?php if($exterior_data['url1'] || $exterior_data['url2'] || $exterior_data['url3'] || $exterior_data['url4'] || $exterior_data['url5']) { ?>
		<div class="d-flex flex-wrap justify-content-center exterior-urls mt-2">
			<?php
			if($exterior_data['url1']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($exterior_data['url1'])?>" target="_blank">Link 1</a>
				<?php
			}
			if($exterior_data['url2']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($exterior_data['url2'])?>" target="_blank">Link 2</a>
				<?php
			}
			if($exterior_data['url3']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($exterior_data['url3'])?>" target="_blank">Link 3</a>
				<?php
			}
			if($exterior_data['url4']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($exterior_data['url4'])?>" target="_blank">Link 4</a>
				<?php
			}
			if($exterior_data['url5']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($exterior_data['url5'])?>" target="_blank">Link 5</a>
				<?php
			}
			
			?>
		</div>
		<?php } ?>

		<?php if($default_files) { ?>
		<div class="d-flex flex-wrap justify-content-center exterior-files mt-2">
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
		<div class="d-flex flex-wrap justify-content-center exterior-files mt-2">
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
		$exterior = $request->get_param('exterior');

		$exterior_post = get_post($exterior);

		if (!$exterior_post || $exterior_post->post_type !== 'exterior') {
			return new WP_Error(
				'rest_exterior_not_found',
				'Phần tử không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		$exterior_data = $this->get_data($exterior);
		
		ob_start();
		?>
		<form id="frm-edit-exterior" method="POST" action="">
			<input type="hidden" id="exterior" name="exterior" value="<?=$exterior?>">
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
								wp_editor( $exterior_data['content'], 'exterior_content', $settings);
								?>
								<input type="hidden" id="exterior_content_settings" value="<?=esc_attr(json_encode($settings))?>">
							</div>
						</div>
					</div>
				</div>
				<div class="col-lg-5">
					<div class="h-100">
						<div class="sticky-top">
							<div class="mb-3">
								<input class="form-control mb-2" type="text" value="<?php echo ($exterior_data['proc1_label']!='')?esc_html($exterior_data['proc1_label']):''; ?>" name="exterior_proc1_label" id="exterior_proc1_label" placeholder="Ghi chú ngày 1">
								<input class="form-control" type="date" value="<?php echo ($exterior_data['proc1']!='')?esc_html(date('Y-m-d', strtotime($exterior_data['proc1']))):''; ?>" name="exterior_proc1" id="exterior_proc1">
							</div>
							<div class="mb-3">
								<input class="form-control mb-2" type="text" value="<?php echo ($exterior_data['proc2_label']!='')?esc_html($exterior_data['proc2_label']):''; ?>" name="exterior_proc2_label" id="exterior_proc2_label" placeholder="Ghi chú ngày 2">
								<input class="form-control" type="date" value="<?php echo ($exterior_data['proc2']!='')?esc_html(date('Y-m-d', strtotime($exterior_data['proc2']))):''; ?>" name="exterior_proc2" id="exterior_proc2">
							</div>
							<div class="mb-3">
								<input class="form-control mb-2" type="text" value="<?php echo ($exterior_data['proc3_label']!='')?esc_html($exterior_data['proc3_label']):''; ?>" name="exterior_proc3_label" id="exterior_proc3_label" placeholder="Ghi chú ngày 3">
								<input class="form-control" type="date" value="<?php echo ($exterior_data['proc3']!='')?esc_html(date('Y-m-d', strtotime($exterior_data['proc3']))):''; ?>" name="exterior_proc3" id="exterior_proc3">
							</div>
							<div class="mb-3">
								<input class="form-control mb-2" type="text" value="<?php echo ($exterior_data['proc4_label']!='')?esc_html($exterior_data['proc4_label']):''; ?>" name="exterior_proc4_label" id="exterior_proc4_label" placeholder="Ghi chú ngày 4">
								<input class="form-control" type="date" value="<?php echo ($exterior_data['proc4']!='')?esc_html(date('Y-m-d', strtotime($exterior_data['proc4']))):''; ?>" name="exterior_proc4" id="exterior_proc4">
							</div>
							<div class="mb-3">
								Số điện thoại
								<input type="text" id="exterior_phone" name="exterior_phone" class="form-control" value="<?php echo esc_attr($exterior_data['phone']); ?>">
							</div>
							<div class="mb-3">
								Ghi chú
								<input type="text" id="exterior_note" name="exterior_note" class="form-control" value="<?php echo esc_attr($exterior_data['note']); ?>">
							</div>
							<div class="mb-3">
								Link nhóm zalo
								<input type="text" id="exterior_zalo" name="exterior_zalo" class="form-control" value="<?php echo esc_attr($exterior_data['zalo']); ?>">
							</div>
							<div class="mb-3">
								Link 1
								<input type="text" id="exterior_url1" name="exterior_url1" class="form-control" value="<?php echo esc_attr($exterior_data['url1']); ?>">
							</div>
							<div class="mb-3">
								Link 2
								<input type="text" id="exterior_url2" name="exterior_url2" class="form-control" value="<?php echo esc_attr($exterior_data['url2']); ?>">
							</div>
							<div class="mb-3">
								Link 3
								<input type="text" id="exterior_url3" name="exterior_url3" class="form-control" value="<?php echo esc_attr($exterior_data['url3']); ?>">
							</div>
							<div class="mb-3">
								Link 4
								<input type="text" id="exterior_url4" name="exterior_url4" class="form-control" value="<?php echo esc_attr($exterior_data['url4']); ?>">
							</div>
							<div class="mb-3">
								Link 5
								<input type="text" id="exterior_url5" name="exterior_url5" class="form-control" value="<?php echo esc_attr($exterior_data['url5']); ?>">
							</div>
							<div class="mb-3">
								File 1
								<div class="exterior-file-upload-wrap d-flex border p-1">
									<input type="hidden" class="exterior_file" name="exterior_file1" value="<?php echo ($exterior_data['file1'])?absint($exterior_data['file1']):''; ?>">
									<div class="flex-grow-1 file_preview">
										<div class="d-flex align-items-start flex-wrap">
											<span class="filename">
											<?php
											if($exterior_data['file1']) {
												echo esc_html(basename(wp_get_attachment_url($exterior_data['file1'])));
											}
											?>
											</span>
											<a href="#" class="fileremove text-red ms-2<?php echo ($exterior_data['file1'])?'':' hide'; ?>"><span class="dashicons dashicons-dismiss"></span></a>
										</div>
									</div>
									<div class=""><button type="button" class="btn btn-sm btn-danger exterior_file_upload_button text-nowrap">Tải lên</button></div>
								</div>
							</div>
							<div class="mb-3">
								File 2
								<div class="exterior-file-upload-wrap d-flex border p-1">
									<input type="hidden" class="exterior_file" name="exterior_file2" value="<?php echo ($exterior_data['file2'])?absint($exterior_data['file2']):''; ?>">
									<div class="flex-grow-1 file_preview">
										<div class="d-flex align-items-start flex-wrap">
											<span class="filename">
											<?php
											if($exterior_data['file2']) {
												echo esc_html(basename(wp_get_attachment_url($exterior_data['file2'])));
											}
											?>
											</span>
											<a href="#" class="fileremove text-red ms-2<?php echo ($exterior_data['file2'])?'':' hide'; ?>"><span class="dashicons dashicons-dismiss"></span></a>
										</div>
									</div>
									<div class=""><button type="button" class="btn btn-sm btn-danger exterior_file_upload_button text-nowrap">Tải lên</button></div>
								</div>
							</div>
							<div class="mb-3">
								File 3
								<div class="exterior-file-upload-wrap d-flex border p-1">
									<input type="hidden" class="exterior_file" name="exterior_file3" value="<?php echo ($exterior_data['file3'])?absint($exterior_data['file3']):''; ?>">
									<div class="flex-grow-1 file_preview">
										<div class="d-flex align-items-start flex-wrap">
											<span class="filename">
											<?php
											if($exterior_data['file3']) {
												echo esc_html(basename(wp_get_attachment_url($exterior_data['file3'])));
											}
											?>
											</span>
											<a href="#" class="fileremove text-red ms-2<?php echo ($exterior_data['file3'])?'':' hide'; ?>"><span class="dashicons dashicons-dismiss"></span></a>
										</div>
									</div>
									<div class=""><button type="button" class="btn btn-sm btn-danger exterior_file_upload_button text-nowrap">Tải lên</button></div>
								</div>	
							</div>
							<div class="mb-3">
								File 4
								<div class="exterior-file-upload-wrap d-flex border p-1">
									<input type="hidden" class="exterior_file" name="exterior_file4" value="<?php echo ($exterior_data['file4'])?absint($exterior_data['file4']):''; ?>">
									<div class="flex-grow-1 file_preview">
										<div class="d-flex align-items-start flex-wrap">
											<span class="filename">
											<?php
											if($exterior_data['file4']) {
												echo esc_html(basename(wp_get_attachment_url($exterior_data['file4'])));
											}
											?>
											</span>
											<a href="#" class="fileremove text-red ms-2<?php echo ($exterior_data['file4'])?'':' hide'; ?>"><span class="dashicons dashicons-dismiss"></span></a>
										</div>
									</div>
									<div class=""><button type="button" class="btn btn-sm btn-danger exterior_file_upload_button text-nowrap">Tải lên</button></div>
								</div>
							</div>
							<div class="mb-3">
								File 5
								<div class="exterior-file-upload-wrap d-flex border p-1">
									<input type="hidden" class="exterior_file" name="exterior_file5" value="<?php echo ($exterior_data['file5'])?absint($exterior_data['file5']):''; ?>">
									<div class="flex-grow-1 file_preview">
										<div class="d-flex align-items-start flex-wrap">
											<span class="filename">
											<?php
											if($exterior_data['file5']) {
												echo esc_html(basename(wp_get_attachment_url($exterior_data['file5'])));
											}
											?>
											</span>
											<a href="#" class="fileremove text-red ms-2<?php echo ($exterior_data['file5'])?'':' hide'; ?>"><span class="dashicons dashicons-dismiss"></span></a>
										</div>
									</div>
									<div class=""><button type="button" class="btn btn-sm btn-danger exterior_file_upload_button text-nowrap">Tải lên</button></div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div id="edit-exterior-response" class="text-center"></div>
			<div class="mb-3">
				<button type="submit" class="btn btn-lg btn-danger text-uppercase fw-bold text-yellow text-nowrap d-block w-100" id="edit-exterior-submit">Lưu lại</button>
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
		if (current_user_can('manage_options') || current_user_can('edit_exteriors')) {
			return true;
		}

		// 6. Trả về mã lỗi 403 chuẩn RESTful
		return new WP_Error('rest_cannot_edit', 'Không có quyền!', array('status' => 403));
	}

	public function get_default_data($exterior) {
		return [
			'content' => fw_get_db_post_option($exterior, 'exterior_content'),
			'content_voice' => fw_get_db_post_option($exterior, 'exterior_content_voice'),
			'url' => fw_get_db_post_option($exterior, 'exterior_url'),
			'zalo' => fw_get_db_post_option($exterior, 'exterior_zalo'),
			'phone' => fw_get_db_post_option($exterior,'exterior_phone'),
			'note' => fw_get_db_post_option($exterior,'exterior_note'),
			'pcpath' => fw_get_db_post_option($exterior,'exterior_pcpath'),
			'url1' => fw_get_db_post_option($exterior, 'exterior_url1'),
			'url2' => fw_get_db_post_option($exterior, 'exterior_url2'),
			'url3' => fw_get_db_post_option($exterior, 'exterior_url3'),
			'url4' => fw_get_db_post_option($exterior, 'exterior_url4'),
			'url5' => fw_get_db_post_option($exterior, 'exterior_url5'),
			'file1' => fw_get_db_post_option($exterior, 'exterior_file1'),
			'file2' => fw_get_db_post_option($exterior, 'exterior_file2'),
			'file3' => fw_get_db_post_option($exterior, 'exterior_file3'),
			'file4' => fw_get_db_post_option($exterior, 'exterior_file4'),
			'file5' => fw_get_db_post_option($exterior, 'exterior_file5'),
		];
	}

	public function set_data($exterior, $data) {
		return update_post_meta($exterior, '_data', $data);
	}

	public function get_data($exterior) {
		$exterior_data = get_post_meta($exterior, '_data', true);
		if(empty($exterior_data)) $exterior_data = [];
		$exterior_data += $this->default;
		return $exterior_data;
	}

	public function edit_modal() {
		?>
		<div class="modal fade" id="edit-exteriors" data-bs-backdrop="static" data-bs-focus="false" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="edit-exteriors-label">
			<div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title" id="edit-exteriors-label"></h5>
						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
					</div>
					<div class="modal-body"></div>
				</div>
			</div>
		</div>
		<?php
	}
}
