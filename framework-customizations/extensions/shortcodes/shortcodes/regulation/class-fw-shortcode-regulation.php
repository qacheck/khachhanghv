<?php if (!defined('FW')) die('Forbidden');

class FW_Shortcode_Regulation extends FW_Shortcode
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
		register_rest_route('theme-api/v1', '/regulation/edit-form', [
			'methods' => WP_REST_Server::READABLE,
			'callback' => [$this, 'get_edit_form'],
			'permission_callback' => [$this, 'check_permission'],
			'args' => [ // làm sạch tham số
				'regulation' => [
					'required'          => true,
					'validate_callback' => function($param) {
						return is_numeric($param);
					},
					'sanitize_callback' => 'absint',
				]
			]
		]);

		register_rest_route('theme-api/v1', '/regulation/get-info', [
			'methods' => WP_REST_Server::READABLE,
			'callback' => [$this, 'get_info'],
			'permission_callback' => [$this, 'check_permission'],
			'args' => [ // làm sạch tham số
				'regulation' => [
					'required'          => true,
					'validate_callback' => function($param) {
						return is_numeric($param);
					},
					'sanitize_callback' => 'absint',
				]
			]
		]);

		register_rest_route('theme-api/v1', '/regulation/update', [
			'methods' => WP_REST_Server::CREATABLE,
			'callback' => [$this, 'update_regulation'],
			'permission_callback' => [$this, 'check_permission'],
		]);

		register_rest_route('theme-api/v1', '/regulation/toggle-hide', [
			'methods' => WP_REST_Server::CREATABLE,
			'callback' => [$this, 'regulation_toggle_hide'],
			'permission_callback' => [$this, 'check_permission'],
			'args' => [ // làm sạch tham số
				'regulation' => [
					'required'          => true,
					'validate_callback' => function($param) {
						return is_numeric($param);
					},
					'sanitize_callback' => 'absint',
				]
			]
		]);

		register_rest_route('theme-api/v1', '/regulation/toggle', [
			'methods' => WP_REST_Server::CREATABLE,
			'callback' => [$this, 'regulation_toggle'],
			'permission_callback' => [$this, 'check_permission'],
			'args' => [ // làm sạch tham số
				'regulation' => [
					'required'          => true,
					'validate_callback' => function($param) {
						return is_numeric($param);
					},
					'sanitize_callback' => 'absint',
				]
			]
		]);

		register_rest_route('theme-api/v1', '/regulation/sort', [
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

		register_rest_route('theme-api/v1', '/regulation/arrange-item', [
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

		$regulation = get_post( $id );

		if(!($regulation instanceof \WP_Post)) {
			return new WP_Error(
				'rest_regulation_incorrect',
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

	public function regulation_toggle(\WP_REST_Request $request) {
		$regulation = $request->has_param('regulation')?absint($request->get_param('regulation')):0;

		$regulation_post = get_post($regulation);

		if (!$regulation_post || $regulation_post->post_type !== 'regulation') {
			return new WP_Error(
				'rest_regulation_not_found',
				'Phần tử không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		$response = 0;
		
		$regulation_removed = get_post_meta( $regulation, '_regulation_removed', true );

		if($regulation_removed=='yes') {
			$regulation_removed = 'no';
			$response = -1;
		} else {
			$regulation_removed = 'yes';
			$response = 1;
		}

		update_post_meta($regulation, '_regulation_removed', $regulation_removed);
		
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

	public function regulation_toggle_hide(\WP_REST_Request $request) {
		$regulation = $request->has_param('regulation')?absint($request->get_param('regulation')):0;

		$regulation_post = get_post($regulation);

		if (!$regulation_post || $regulation_post->post_type !== 'regulation') {
			return new WP_Error(
				'rest_regulation_not_found',
				'Phần tử không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		$response = 0;
		
		$regulation_hide = get_post_meta( $regulation, '_regulation_hide', true );

		if($regulation_hide=='no') {
			$regulation_hide = 'yes';
			$response = 1;
		} else {
			$regulation_hide = 'no';
			$response = -1;
		}

		update_post_meta($regulation, '_regulation_hide', $regulation_hide);
		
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

	public function update_regulation(\WP_REST_Request $request) {
		$regulation = $request->has_param('regulation')?absint($request->get_param('regulation')):0;

		$regulation_post = get_post($regulation);

		if (!$regulation_post || $regulation_post->post_type !== 'regulation') {
			return new WP_Error(
				'rest_regulation_not_found',
				'Phần tử không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		$regulation_content = $request->has_param('regulation_content') ? wp_kses_post($request->get_param('regulation_content')) : '';
		$regulation_proc1_label = $request->has_param('regulation_proc1_label') ? sanitize_text_field($request->get_param('regulation_proc1_label')) : '';
		$regulation_proc1 = $request->has_param('regulation_proc1') ? sanitize_text_field($request->get_param('regulation_proc1')) : '';
		$regulation_proc2_label = $request->has_param('regulation_proc2_label') ? sanitize_text_field($request->get_param('regulation_proc2_label')) : '';
		$regulation_proc2 = $request->has_param('regulation_proc2') ? sanitize_text_field($request->get_param('regulation_proc2')) : '';
		$regulation_proc3_label = $request->has_param('regulation_proc3_label') ? sanitize_text_field($request->get_param('regulation_proc3_label')) : '';
		$regulation_proc3 = $request->has_param('regulation_proc3') ? sanitize_text_field($request->get_param('regulation_proc3')) : '';
		$regulation_proc4_label = $request->has_param('regulation_proc4_label') ? sanitize_text_field($request->get_param('regulation_proc4_label')) : '';
		$regulation_proc4 = $request->has_param('regulation_proc4') ? sanitize_text_field($request->get_param('regulation_proc4')) : '';
		$regulation_zalo = $request->has_param('regulation_zalo') ? sanitize_text_field($request->get_param('regulation_zalo')) : '';
		$regulation_phone = $request->has_param('regulation_phone') ? sanitize_text_field($request->get_param('regulation_phone')) : '';
		$regulation_note = $request->has_param('regulation_note') ? sanitize_text_field($request->get_param('regulation_note')) : '';

		$regulation_url1 = $request->has_param('regulation_url1') ? sanitize_url($request->get_param('regulation_url1')) : '';
		$regulation_url2 = $request->has_param('regulation_url2') ? sanitize_url($request->get_param('regulation_url2')) : '';
		$regulation_url3 = $request->has_param('regulation_url3') ? sanitize_url($request->get_param('regulation_url3')) : '';
		$regulation_url4 = $request->has_param('regulation_url4') ? sanitize_url($request->get_param('regulation_url4')) : '';
		$regulation_url5 = $request->has_param('regulation_url5') ? sanitize_url($request->get_param('regulation_url5')) : '';

		$regulation_file1 = $request->has_param('regulation_file1')?absint($request->get_param('regulation_file1')):'';
		$regulation_file2 = $request->has_param('regulation_file2')?absint($request->get_param('regulation_file2')):'';
		$regulation_file3 = $request->has_param('regulation_file3')?absint($request->get_param('regulation_file3')):'';
		$regulation_file4 = $request->has_param('regulation_file4')?absint($request->get_param('regulation_file4')):'';
		$regulation_file5 = $request->has_param('regulation_file5')?absint($request->get_param('regulation_file5')):'';

		$new_regulation_data = [
			'content' => $regulation_content,
			'proc1_label' => $regulation_proc1_label,
			'proc1' => $regulation_proc1,
			'proc2_label' => $regulation_proc2_label,
			'proc2' => $regulation_proc2,
			'proc3_label' => $regulation_proc3_label,
			'proc3' => $regulation_proc3,
			'proc4_label' => $regulation_proc4_label,
			'proc4' => $regulation_proc4,
			'phone' => $regulation_phone,
			'note' => $regulation_note,
			'zalo' => $regulation_zalo,
			'url1' => $regulation_url1,
			'url2' => $regulation_url2,
			'url3' => $regulation_url3,
			'url4' => $regulation_url4,
			'url5' => $regulation_url5,
			'file1' => $regulation_file1,
			'file2' => $regulation_file2,
			'file3' => $regulation_file3,
			'file4' => $regulation_file4,
			'file5' => $regulation_file5,
		];

		$this->set_data($regulation, $new_regulation_data);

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
		$regulation = $request->get_param('regulation');

		$regulation_post = get_post($regulation);

		if (!$regulation_post || $regulation_post->post_type !== 'regulation') {
			return new WP_Error(
				'rest_regulation_not_found',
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
		
		
		$default = $this->get_default_data($regulation);

		$default_files = [];

		if($default['file1']) $default_files['file1'] = $default['file1'];
		if($default['file2']) $default_files['file2'] = $default['file2'];
		if($default['file3']) $default_files['file3'] = $default['file3'];
		if($default['file4']) $default_files['file4'] = $default['file4'];
		if($default['file5']) $default_files['file5'] = $default['file5'];

		$regulation_data = $this->get_data($regulation);

		$files = [];

		if($regulation_data['file1']) $files['file1'] = $regulation_data['file1'];
		if($regulation_data['file2']) $files['file2'] = $regulation_data['file2'];
		if($regulation_data['file3']) $files['file3'] = $regulation_data['file3'];
		if($regulation_data['file4']) $files['file4'] = $regulation_data['file4'];
		if($regulation_data['file5']) $files['file5'] = $regulation_data['file5'];

		$response['zalo'] = ($regulation_data['zalo'])?'<a class="btn btn-sm btn-danger btn-shadow fw-bold ms-1" href="'.esc_url($regulation_data['zalo']).'" target="_blank">Zalo</a>':'';
		$response['zalo'] .= ($default['zalo'])?'<a class="btn btn-sm btn-primary btn-shadow fw-bold ms-1" href="'.esc_url($default['zalo']).'" target="_blank">Zalo</a>':'';
		
		$response['proc1'] = (isset($regulation_data['proc1']) && $regulation_data['proc1']!='')?'<div class="bg-danger" title="'.esc_attr($regulation_data['proc1_label']).'">'.esc_html(date('d/m', strtotime($regulation_data['proc1']))).'</div>':'';
		$response['proc2'] = (isset($regulation_data['proc2']) && $regulation_data['proc2']!='')?'<div class="bg-danger" title="'.esc_attr($regulation_data['proc2_label']).'">'.esc_html(date('d/m', strtotime($regulation_data['proc2']))).'</div>':'';
		$response['proc3'] = (isset($regulation_data['proc3']) && $regulation_data['proc3']!='')?'<div class="bg-danger" title="'.esc_attr($regulation_data['proc3_label']).'">'.esc_html(date('d/m', strtotime($regulation_data['proc3']))).'</div>':'';
		$response['proc4'] = (isset($regulation_data['proc4']) && $regulation_data['proc4']!='')?'<div class="bg-danger" title="'.esc_attr($regulation_data['proc4_label']).'">'.esc_html(date('d/m', strtotime($regulation_data['proc4']))).'</div>':'';

		ob_start();
		
		if($regulation_data['content']!='') {
			$content = '<div class="copy-text">'.wp_format_content($regulation_data['content']).'</div><div class="text-end mb-3"><a class="zalo-copy btn btn-sm btn-primary" href="#">Copy</a></div>';
			?>
			<button type="button" class="btn-shadow btn btn-sm btn-danger fw-bold me-1" data-bs-toggle="popover" data-bs-title="Nội dung áp dụng" data-bs-content="<?=esc_attr($content)?>" data-bs-html="true" data-bs-sanitize="false">ÁP DỤNG</button>
			<?php
		}

		$response['content'] = ob_get_clean();

		ob_start();
		?>
		<div class="regulation-title pt-3 mb-2 fs-5 text-green text-uppercase">
			<?php echo esc_html(get_the_title( $regulation )); ?>
		</div>
		
		<?php
		if($default['phone']) {
		?>
		<div class="regulation-phone mt-2 d-flex justify-content-center">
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
		if($regulation_data['phone']) {
		?>
		<div class="regulation-phone mt-2 d-flex justify-content-center">
		<?php
			$phone_number = sanitize_phone_number($regulation_data['phone']);
			if($phone_number!='') { ?>
			<div class="btn-group btn-group-sm m-1">
				<span class="btn btn-danger user-select active"><?php echo esc_html($regulation_data['phone']); ?></span>
				<a class="btn btn-warning d-flex align-items-center" href="<?=esc_url(zalo_chat_url($phone_number))?>" target="_blank">Zalo</a>
			</div>
			<?php } ?>
		</div>
		<?php } ?>

		<?php
		if($default['note']) {
		?>
		<div class="regulation-note mt-2 d-flex justify-content-center">
			<div class="text-yellow">
				<?php echo esc_html($default['note']); ?></span>
			</div>
		</div>
		<?php } ?>
		
		<?php
		if($regulation_data['note']) {
		?>
		<div class="regulation-note mt-2 d-flex justify-content-center">
			<div class="text-red">
				<?php echo esc_html($regulation_data['note']); ?></span>
			</div>
		</div>
		<?php } ?>

		<?php if($default['url1'] || $default['url2'] || $default['url3'] || $default['url4'] || $default['url5']) { ?>
		<div class="d-flex flex-wrap justify-content-center regulation-urls mt-2">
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

		<?php if($regulation_data['url1'] || $regulation_data['url2'] || $regulation_data['url3'] || $regulation_data['url4'] || $regulation_data['url5']) { ?>
		<div class="d-flex flex-wrap justify-content-center regulation-urls mt-2">
			<?php
			if($regulation_data['url1']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($regulation_data['url1'])?>" target="_blank">Link 1</a>
				<?php
			}
			if($regulation_data['url2']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($regulation_data['url2'])?>" target="_blank">Link 2</a>
				<?php
			}
			if($regulation_data['url3']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($regulation_data['url3'])?>" target="_blank">Link 3</a>
				<?php
			}
			if($regulation_data['url4']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($regulation_data['url4'])?>" target="_blank">Link 4</a>
				<?php
			}
			if($regulation_data['url5']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($regulation_data['url5'])?>" target="_blank">Link 5</a>
				<?php
			}
			
			?>
		</div>
		<?php } ?>

		<?php if($default_files) { ?>
		<div class="d-flex flex-wrap justify-content-center regulation-files mt-2">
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
		<div class="d-flex flex-wrap justify-content-center regulation-files mt-2">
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
		$regulation = $request->get_param('regulation');

		$regulation_post = get_post($regulation);

		if (!$regulation_post || $regulation_post->post_type !== 'regulation') {
			return new WP_Error(
				'rest_regulation_not_found',
				'Phần tử không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		$regulation_data = $this->get_data($regulation);
		
		ob_start();
		?>
		<form id="frm-edit-regulation" method="POST" action="">
			<input type="hidden" id="regulation" name="regulation" value="<?=$regulation?>">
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
								wp_editor( $regulation_data['content'], 'regulation_content', $settings);
								?>
								<input type="hidden" id="regulation_content_settings" value="<?=esc_attr(json_encode($settings))?>">
							</div>
						</div>
					</div>
				</div>
				<div class="col-lg-5">
					<div class="h-100">
						<div class="sticky-top">
							<div class="mb-3">
								<input class="form-control mb-2" type="text" value="<?php echo ($regulation_data['proc1_label']!='')?esc_html($regulation_data['proc1_label']):''; ?>" name="regulation_proc1_label" id="regulation_proc1_label" placeholder="Ghi chú ngày 1">
								<input class="form-control" type="date" value="<?php echo ($regulation_data['proc1']!='')?esc_html(date('Y-m-d', strtotime($regulation_data['proc1']))):''; ?>" name="regulation_proc1" id="regulation_proc1">
							</div>
							<div class="mb-3">
								<input class="form-control mb-2" type="text" value="<?php echo ($regulation_data['proc2_label']!='')?esc_html($regulation_data['proc2_label']):''; ?>" name="regulation_proc2_label" id="regulation_proc2_label" placeholder="Ghi chú ngày 2">
								<input class="form-control" type="date" value="<?php echo ($regulation_data['proc2']!='')?esc_html(date('Y-m-d', strtotime($regulation_data['proc2']))):''; ?>" name="regulation_proc2" id="regulation_proc2">
							</div>
							<div class="mb-3">
								<input class="form-control mb-2" type="text" value="<?php echo ($regulation_data['proc3_label']!='')?esc_html($regulation_data['proc3_label']):''; ?>" name="regulation_proc3_label" id="regulation_proc3_label" placeholder="Ghi chú ngày 3">
								<input class="form-control" type="date" value="<?php echo ($regulation_data['proc3']!='')?esc_html(date('Y-m-d', strtotime($regulation_data['proc3']))):''; ?>" name="regulation_proc3" id="regulation_proc3">
							</div>
							<div class="mb-3">
								<input class="form-control mb-2" type="text" value="<?php echo ($regulation_data['proc4_label']!='')?esc_html($regulation_data['proc4_label']):''; ?>" name="regulation_proc4_label" id="regulation_proc4_label" placeholder="Ghi chú ngày 4">
								<input class="form-control" type="date" value="<?php echo ($regulation_data['proc4']!='')?esc_html(date('Y-m-d', strtotime($regulation_data['proc4']))):''; ?>" name="regulation_proc4" id="regulation_proc4">
							</div>
							<div class="mb-3">
								Số điện thoại
								<input type="text" id="regulation_phone" name="regulation_phone" class="form-control" value="<?php echo esc_attr($regulation_data['phone']); ?>">
							</div>
							<div class="mb-3">
								Ghi chú
								<input type="text" id="regulation_note" name="regulation_note" class="form-control" value="<?php echo esc_attr($regulation_data['note']); ?>">
							</div>
							<div class="mb-3">
								Link nhóm zalo
								<input type="text" id="regulation_zalo" name="regulation_zalo" class="form-control" value="<?php echo esc_attr($regulation_data['zalo']); ?>">
							</div>
							<div class="mb-3">
								Link 1
								<input type="text" id="regulation_url1" name="regulation_url1" class="form-control" value="<?php echo esc_attr($regulation_data['url1']); ?>">
							</div>
							<div class="mb-3">
								Link 2
								<input type="text" id="regulation_url2" name="regulation_url2" class="form-control" value="<?php echo esc_attr($regulation_data['url2']); ?>">
							</div>
							<div class="mb-3">
								Link 3
								<input type="text" id="regulation_url3" name="regulation_url3" class="form-control" value="<?php echo esc_attr($regulation_data['url3']); ?>">
							</div>
							<div class="mb-3">
								Link 4
								<input type="text" id="regulation_url4" name="regulation_url4" class="form-control" value="<?php echo esc_attr($regulation_data['url4']); ?>">
							</div>
							<div class="mb-3">
								Link 5
								<input type="text" id="regulation_url5" name="regulation_url5" class="form-control" value="<?php echo esc_attr($regulation_data['url5']); ?>">
							</div>
							<div class="mb-3">
								File 1
								<div class="regulation-file-upload-wrap d-flex border p-1">
									<input type="hidden" class="regulation_file" name="regulation_file1" value="<?php echo ($regulation_data['file1'])?absint($regulation_data['file1']):''; ?>">
									<div class="flex-grow-1 file_preview">
										<div class="d-flex align-items-start flex-wrap">
											<span class="filename">
											<?php
											if($regulation_data['file1']) {
												echo esc_html(basename(wp_get_attachment_url($regulation_data['file1'])));
											}
											?>
											</span>
											<a href="#" class="fileremove text-red ms-2<?php echo ($regulation_data['file1'])?'':' hide'; ?>"><span class="dashicons dashicons-dismiss"></span></a>
										</div>
									</div>
									<div class=""><button type="button" class="btn btn-sm btn-danger regulation_file_upload_button text-nowrap">Tải lên</button></div>
								</div>
							</div>
							<div class="mb-3">
								File 2
								<div class="regulation-file-upload-wrap d-flex border p-1">
									<input type="hidden" class="regulation_file" name="regulation_file2" value="<?php echo ($regulation_data['file2'])?absint($regulation_data['file2']):''; ?>">
									<div class="flex-grow-1 file_preview">
										<div class="d-flex align-items-start flex-wrap">
											<span class="filename">
											<?php
											if($regulation_data['file2']) {
												echo esc_html(basename(wp_get_attachment_url($regulation_data['file2'])));
											}
											?>
											</span>
											<a href="#" class="fileremove text-red ms-2<?php echo ($regulation_data['file2'])?'':' hide'; ?>"><span class="dashicons dashicons-dismiss"></span></a>
										</div>
									</div>
									<div class=""><button type="button" class="btn btn-sm btn-danger regulation_file_upload_button text-nowrap">Tải lên</button></div>
								</div>
							</div>
							<div class="mb-3">
								File 3
								<div class="regulation-file-upload-wrap d-flex border p-1">
									<input type="hidden" class="regulation_file" name="regulation_file3" value="<?php echo ($regulation_data['file3'])?absint($regulation_data['file3']):''; ?>">
									<div class="flex-grow-1 file_preview">
										<div class="d-flex align-items-start flex-wrap">
											<span class="filename">
											<?php
											if($regulation_data['file3']) {
												echo esc_html(basename(wp_get_attachment_url($regulation_data['file3'])));
											}
											?>
											</span>
											<a href="#" class="fileremove text-red ms-2<?php echo ($regulation_data['file3'])?'':' hide'; ?>"><span class="dashicons dashicons-dismiss"></span></a>
										</div>
									</div>
									<div class=""><button type="button" class="btn btn-sm btn-danger regulation_file_upload_button text-nowrap">Tải lên</button></div>
								</div>	
							</div>
							<div class="mb-3">
								File 4
								<div class="regulation-file-upload-wrap d-flex border p-1">
									<input type="hidden" class="regulation_file" name="regulation_file4" value="<?php echo ($regulation_data['file4'])?absint($regulation_data['file4']):''; ?>">
									<div class="flex-grow-1 file_preview">
										<div class="d-flex align-items-start flex-wrap">
											<span class="filename">
											<?php
											if($regulation_data['file4']) {
												echo esc_html(basename(wp_get_attachment_url($regulation_data['file4'])));
											}
											?>
											</span>
											<a href="#" class="fileremove text-red ms-2<?php echo ($regulation_data['file4'])?'':' hide'; ?>"><span class="dashicons dashicons-dismiss"></span></a>
										</div>
									</div>
									<div class=""><button type="button" class="btn btn-sm btn-danger regulation_file_upload_button text-nowrap">Tải lên</button></div>
								</div>
							</div>
							<div class="mb-3">
								File 5
								<div class="regulation-file-upload-wrap d-flex border p-1">
									<input type="hidden" class="regulation_file" name="regulation_file5" value="<?php echo ($regulation_data['file5'])?absint($regulation_data['file5']):''; ?>">
									<div class="flex-grow-1 file_preview">
										<div class="d-flex align-items-start flex-wrap">
											<span class="filename">
											<?php
											if($regulation_data['file5']) {
												echo esc_html(basename(wp_get_attachment_url($regulation_data['file5'])));
											}
											?>
											</span>
											<a href="#" class="fileremove text-red ms-2<?php echo ($regulation_data['file5'])?'':' hide'; ?>"><span class="dashicons dashicons-dismiss"></span></a>
										</div>
									</div>
									<div class=""><button type="button" class="btn btn-sm btn-danger regulation_file_upload_button text-nowrap">Tải lên</button></div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div id="edit-regulation-response" class="text-center"></div>
			<div class="mb-3">
				<button type="submit" class="btn btn-lg btn-danger text-uppercase fw-bold text-yellow text-nowrap d-block w-100" id="edit-regulation-submit">Lưu lại</button>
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
		if (current_user_can('manage_options') || current_user_can('edit_regulations')) {
			return true;
		}

		// 6. Trả về mã lỗi 403 chuẩn RESTful
		return new WP_Error('rest_cannot_edit', 'Không có quyền!', array('status' => 403));
	}

	public function get_default_data($regulation) {
		return [
			'content' => fw_get_db_post_option($regulation, 'regulation_content'),
			'content_voice' => fw_get_db_post_option($regulation, 'regulation_content_voice'),
			'url' => fw_get_db_post_option($regulation, 'regulation_url'),
			'zalo' => fw_get_db_post_option($regulation, 'regulation_zalo'),
			'phone' => fw_get_db_post_option($regulation,'regulation_phone'),
			'note' => fw_get_db_post_option($regulation,'regulation_note'),
			'pcpath' => fw_get_db_post_option($regulation,'regulation_pcpath'),
			'url1' => fw_get_db_post_option($regulation, 'regulation_url1'),
			'url2' => fw_get_db_post_option($regulation, 'regulation_url2'),
			'url3' => fw_get_db_post_option($regulation, 'regulation_url3'),
			'url4' => fw_get_db_post_option($regulation, 'regulation_url4'),
			'url5' => fw_get_db_post_option($regulation, 'regulation_url5'),
			'file1' => fw_get_db_post_option($regulation, 'regulation_file1'),
			'file2' => fw_get_db_post_option($regulation, 'regulation_file2'),
			'file3' => fw_get_db_post_option($regulation, 'regulation_file3'),
			'file4' => fw_get_db_post_option($regulation, 'regulation_file4'),
			'file5' => fw_get_db_post_option($regulation, 'regulation_file5'),
		];
	}

	public function set_data($regulation, $data) {
		return update_post_meta($regulation, '_data', $data);
	}

	public function get_data($regulation) {
		$regulation_data = get_post_meta($regulation, '_data', true);
		if(empty($regulation_data)) $regulation_data = [];
		$regulation_data += $this->default;
		return $regulation_data;
	}

	public function edit_modal() {
		?>
		<div class="modal fade" id="edit-regulations" data-bs-backdrop="static" data-bs-focus="false" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="edit-regulations-label">
			<div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title" id="edit-regulations-label"></h5>
						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
					</div>
					<div class="modal-body"></div>
				</div>
			</div>
		</div>
		<?php
	}
}
