<?php
/**
 * Module "taxation" (chuyển từ shortcode Unyson [taxation]). Khai báo trong modules/taxation/module.php.
 * Hook, nạp view/asset, in modal: xem inc/modules/class-shortcode-module.php
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class HV_Taxation_Module extends \HomeViet\Modules\Shortcode_Module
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
		'zalo'=>'',
		'url'=>'',
		'url1'=>'',
		'url2'=>'',
		'url3'=>'',
		'url4'=>'',
		'url5'=>'',
		'url6'=>'',
		'url7'=>'',
		'url8'=>'',
		'url9'=>'',
		'url10'=>'',
	];


	public function rest_api_init() {
		register_rest_route('theme-api/v1', '/taxation/edit-form', [
			'methods' => WP_REST_Server::READABLE,
			'callback' => [$this, 'get_edit_form'],
			'permission_callback' => [$this, 'check_permission'],
			'args' => [ // làm sạch tham số
				'taxation' => [
					'required'          => true,
					'validate_callback' => function($param) {
						return is_numeric($param);
					},
					'sanitize_callback' => 'absint',
				]
			]
		]);

		register_rest_route('theme-api/v1', '/taxation/get-info', [
			'methods' => WP_REST_Server::READABLE,
			'callback' => [$this, 'get_info'],
			'permission_callback' => [$this, 'check_permission'],
			'args' => [ // làm sạch tham số
				'taxation' => [
					'required'          => true,
					'validate_callback' => function($param) {
						return is_numeric($param);
					},
					'sanitize_callback' => 'absint',
				]
			]
		]);

		register_rest_route('theme-api/v1', '/taxation/update', [
			'methods' => WP_REST_Server::CREATABLE,
			'callback' => [$this, 'update_taxation'],
			'permission_callback' => [$this, 'check_permission'],
		]);

		register_rest_route('theme-api/v1', '/taxation/toggle-hide', [
			'methods' => WP_REST_Server::CREATABLE,
			'callback' => [$this, 'taxation_toggle_hide'],
			'permission_callback' => [$this, 'check_permission'],
			'args' => [ // làm sạch tham số
				'taxation' => [
					'required'          => true,
					'validate_callback' => function($param) {
						return is_numeric($param);
					},
					'sanitize_callback' => 'absint',
				]
			]
		]);

		register_rest_route('theme-api/v1', '/taxation/toggle', [
			'methods' => WP_REST_Server::CREATABLE,
			'callback' => [$this, 'taxation_toggle'],
			'permission_callback' => [$this, 'check_permission'],
			'args' => [ // làm sạch tham số
				'taxation' => [
					'required'          => true,
					'validate_callback' => function($param) {
						return is_numeric($param);
					},
					'sanitize_callback' => 'absint',
				]
			]
		]);

		register_rest_route('theme-api/v1', '/taxation/sort', [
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

		register_rest_route('theme-api/v1', '/taxation/arrange-item', [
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

		$taxation = get_post( $id );

		if(!($taxation instanceof \WP_Post)) {
			return new WP_Error(
				'rest_taxation_incorrect',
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

	public function taxation_toggle(\WP_REST_Request $request) {
		$taxation = $request->has_param('taxation')?absint($request->get_param('taxation')):0;

		$taxation_post = get_post($taxation);

		if (!$taxation_post || $taxation_post->post_type !== 'taxation') {
			return new WP_Error(
				'rest_taxation_not_found',
				'Phần tử không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		$response = 0;
		
		$taxation_removed = get_post_meta( $taxation, '_taxation_removed', true );

		if($taxation_removed=='yes') {
			$taxation_removed = 'no';
			$response = -1;
		} else {
			$taxation_removed = 'yes';
			$response = 1;
		}

		update_post_meta($taxation, '_taxation_removed', $taxation_removed);
		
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

	public function taxation_toggle_hide(\WP_REST_Request $request) {
		$taxation = $request->has_param('taxation')?absint($request->get_param('taxation')):0;

		$taxation_post = get_post($taxation);

		if (!$taxation_post || $taxation_post->post_type !== 'taxation') {
			return new WP_Error(
				'rest_taxation_not_found',
				'Phần tử không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		$response = 0;
		
		$taxation_hide = get_post_meta( $taxation, '_taxation_hide', true );

		if($taxation_hide=='no') {
			$taxation_hide = 'yes';
			$response = 1;
		} else {
			$taxation_hide = 'no';
			$response = -1;
		}

		update_post_meta($taxation, '_taxation_hide', $taxation_hide);
		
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

	public function update_taxation(\WP_REST_Request $request) {
		$taxation = $request->has_param('taxation')?absint($request->get_param('taxation')):0;

		$taxation_post = get_post($taxation);

		if (!$taxation_post || $taxation_post->post_type !== 'taxation') {
			return new WP_Error(
				'rest_taxation_not_found',
				'Phần tử không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		$taxation_content = $request->has_param('taxation_content') ? wp_kses_post($request->get_param('taxation_content')) : '';
		$taxation_proc1_label = $request->has_param('taxation_proc1_label') ? sanitize_text_field($request->get_param('taxation_proc1_label')) : '';
		$taxation_proc1 = $request->has_param('taxation_proc1') ? sanitize_text_field($request->get_param('taxation_proc1')) : '';
		$taxation_proc2_label = $request->has_param('taxation_proc2_label') ? sanitize_text_field($request->get_param('taxation_proc2_label')) : '';
		$taxation_proc2 = $request->has_param('taxation_proc2') ? sanitize_text_field($request->get_param('taxation_proc2')) : '';
		$taxation_proc3_label = $request->has_param('taxation_proc3_label') ? sanitize_text_field($request->get_param('taxation_proc3_label')) : '';
		$taxation_proc3 = $request->has_param('taxation_proc3') ? sanitize_text_field($request->get_param('taxation_proc3')) : '';
		$taxation_proc4_label = $request->has_param('taxation_proc4_label') ? sanitize_text_field($request->get_param('taxation_proc4_label')) : '';
		$taxation_proc4 = $request->has_param('taxation_proc4') ? sanitize_text_field($request->get_param('taxation_proc4')) : '';
		$taxation_zalo = $request->has_param('taxation_zalo') ? sanitize_text_field($request->get_param('taxation_zalo')) : '';
		$taxation_phone = $request->has_param('taxation_phone') ? sanitize_text_field($request->get_param('taxation_phone')) : '';
		$taxation_url = $request->has_param('taxation_url') ? sanitize_url($request->get_param('taxation_url')) : '';
		$taxation_url1 = $request->has_param('taxation_url1') ? sanitize_url($request->get_param('taxation_url1')) : '';
		$taxation_url2 = $request->has_param('taxation_url2') ? sanitize_url($request->get_param('taxation_url2')) : '';
		$taxation_url3 = $request->has_param('taxation_url3') ? sanitize_url($request->get_param('taxation_url3')) : '';
		$taxation_url4 = $request->has_param('taxation_url4') ? sanitize_url($request->get_param('taxation_url4')) : '';
		$taxation_url5 = $request->has_param('taxation_url5') ? sanitize_url($request->get_param('taxation_url5')) : '';
		$taxation_url6 = $request->has_param('taxation_url6') ? sanitize_url($request->get_param('taxation_url6')) : '';
		$taxation_url7 = $request->has_param('taxation_url7') ? sanitize_url($request->get_param('taxation_url7')) : '';
		$taxation_url8 = $request->has_param('taxation_url8') ? sanitize_url($request->get_param('taxation_url8')) : '';
		$taxation_url9 = $request->has_param('taxation_url9') ? sanitize_url($request->get_param('taxation_url9')) : '';

		$new_taxation_data = [
			'content' => $taxation_content,
			'proc1_label' => $taxation_proc1_label,
			'proc1' => $taxation_proc1,
			'proc2_label' => $taxation_proc2_label,
			'proc2' => $taxation_proc2,
			'proc3_label' => $taxation_proc3_label,
			'proc3' => $taxation_proc3,
			'proc4_label' => $taxation_proc4_label,
			'proc4' => $taxation_proc4,
			'phone' => $taxation_phone,
			'zalo' => $taxation_zalo,
			'url' => $taxation_url,
			'url1' => $taxation_url1,
			'url2' => $taxation_url2,
			'url3' => $taxation_url3,
			'url4' => $taxation_url4,
			'url5' => $taxation_url5,
			'url6' => $taxation_url6,
			'url7' => $taxation_url7,
			'url8' => $taxation_url8,
			'url9' => $taxation_url9
		];

		$this->set_data($taxation, $new_taxation_data);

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
		$taxation = $request->get_param('taxation');

		$taxation_post = get_post($taxation);

		if (!$taxation_post || $taxation_post->post_type !== 'taxation') {
			return new WP_Error(
				'rest_taxation_not_found',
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
			'url' => '',
		];
		
		
		$default = $this->get_default_data($taxation);

		$taxation_data = $this->get_data($taxation);

		$response['zalo'] = ($taxation_data['zalo'])?'<a class="btn btn-sm btn-danger btn-shadow fw-bold ms-1" href="'.esc_url($taxation_data['zalo']).'" target="_blank">Zalo</a>':'';
		$response['zalo'] .= ($default['zalo'])?'<a class="btn btn-sm btn-primary btn-shadow fw-bold ms-1" href="'.esc_url($default['zalo']).'" target="_blank">Zalo</a>':'';
		
		$response['proc1'] = (isset($taxation_data['proc1']) && $taxation_data['proc1']!='')?'<div class="bg-danger" title="'.esc_attr($taxation_data['proc1_label']).'">'.esc_html(date('d/m', strtotime($taxation_data['proc1']))).'</div>':'';
		$response['proc2'] = (isset($taxation_data['proc2']) && $taxation_data['proc2']!='')?'<div class="bg-danger" title="'.esc_attr($taxation_data['proc2_label']).'">'.esc_html(date('d/m', strtotime($taxation_data['proc2']))).'</div>':'';
		$response['proc3'] = (isset($taxation_data['proc3']) && $taxation_data['proc3']!='')?'<div class="bg-danger" title="'.esc_attr($taxation_data['proc3_label']).'">'.esc_html(date('d/m', strtotime($taxation_data['proc3']))).'</div>':'';
		$response['proc4'] = (isset($taxation_data['proc4']) && $taxation_data['proc4']!='')?'<div class="bg-danger" title="'.esc_attr($taxation_data['proc4_label']).'">'.esc_html(date('d/m', strtotime($taxation_data['proc4']))).'</div>':'';

		ob_start();
		
		if($taxation_data['content']!='') {
			$content = '<div class="copy-text">'.wp_format_content($taxation_data['content']).'</div><div class="text-end mb-3"><a class="zalo-copy btn btn-sm btn-primary" href="#">Copy</a></div>';
			?>
			<button type="button" class="btn-shadow btn btn-sm btn-danger fw-bold me-1" data-bs-toggle="popover" data-bs-title="Nội dung áp dụng" data-bs-content="<?=esc_attr($content)?>" data-bs-html="true" data-bs-sanitize="false">ÁP DỤNG</button>
			<?php
		}

		$response['content'] = ob_get_clean();

		ob_start();
		?>
		<div class="taxation-title pt-3 mb-2 fs-5 text-green text-uppercase">
			<?php echo esc_html(get_the_title( $taxation )); ?>
		</div>
		
		<?php
		if($default['note']) {
		?>
		<div class="taxation-note mt-2 d-flex justify-content-center">
		<?php
			$phone_number = sanitize_phone_number($default['note']);
			if($phone_number!='') { ?>
			<div class="btn-group btn-group-sm m-1">
				<span class="btn btn-primary user-select active"><?php echo esc_html($default['note']); ?></span>
				<a class="btn btn-warning d-flex align-items-center" href="<?=esc_url(zalo_chat_url($phone_number))?>" target="_blank">Zalo</a>
			</div>
			<?php } ?>
		</div>
		<?php } ?>

		<?php
		if($taxation_data['phone']) {
		?>
		<div class="taxation-phone mt-2 d-flex justify-content-center">
		<?php
			$phone_number = sanitize_phone_number($taxation_data['phone']);
			if($phone_number!='') { ?>
			<div class="btn-group btn-group-sm m-1">
				<span class="btn btn-danger user-select active"><?php echo esc_html($taxation_data['phone']); ?></span>
				<a class="btn btn-warning d-flex align-items-center" href="<?=esc_url(zalo_chat_url($phone_number))?>" target="_blank">Zalo</a>
			</div>
			<?php } ?>
		</div>
		<?php
		}
		?>

		<div class="d-flex flex-wrap justify-content-center taxation-urls mt-2">
			<?php
			if($taxation_data['url']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($taxation_data['url'])?>" target="_blank">Link 1</a>
				<?php
			}
			if($taxation_data['url1']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($taxation_data['url1'])?>" target="_blank">Link 2</a>
				<?php
			}
			if($taxation_data['url2']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($taxation_data['url2'])?>" target="_blank">Link 3</a>
				<?php
			}
			if($taxation_data['url3']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($taxation_data['url3'])?>" target="_blank">Link 4</a>
				<?php
			}
			if($taxation_data['url4']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($taxation_data['url4'])?>" target="_blank">Link 5</a>
				<?php
			}
			if($taxation_data['url5']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($taxation_data['url5'])?>" target="_blank">Link 6</a>
				<?php
			}
			if($taxation_data['url6']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($taxation_data['url6'])?>" target="_blank">Link 7</a>
				<?php
			}
			if($taxation_data['url7']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($taxation_data['url7'])?>" target="_blank">Link 8</a>
				<?php
			}
			if($taxation_data['url8']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($taxation_data['url8'])?>" target="_blank">Link 9</a>
				<?php
			}
			if($taxation_data['url9']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($taxation_data['url9'])?>" target="_blank">Link 10</a>
				<?php
			}
			?>
		</div>
		<?php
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
		$taxation = $request->get_param('taxation');

		$taxation_post = get_post($taxation);

		if (!$taxation_post || $taxation_post->post_type !== 'taxation') {
			return new WP_Error(
				'rest_taxation_not_found',
				'Phần tử không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		$taxation_data = $this->get_data($taxation);
		
		ob_start();
		?>
		<form id="frm-edit-taxation" method="POST" action="">
			<input type="hidden" id="taxation" name="taxation" value="<?=$taxation?>">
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
								wp_editor( $taxation_data['content'], 'taxation_content', $settings);
								?>
								<input type="hidden" id="taxation_content_settings" value="<?=esc_attr(json_encode($settings))?>">
							</div>
						</div>
					</div>
				</div>
				<div class="col-lg-5">
					<div class="h-100">
						<div class="sticky-top">
							<div class="mb-3">
								<input class="form-control mb-2" type="text" value="<?php echo ($taxation_data['proc1_label']!='')?esc_html($taxation_data['proc1_label']):''; ?>" name="taxation_proc1_label" id="taxation_proc1_label" placeholder="Ghi chú ngày 1">
								<input class="form-control" type="date" value="<?php echo ($taxation_data['proc1']!='')?esc_html(date('Y-m-d', strtotime($taxation_data['proc1']))):''; ?>" name="taxation_proc1" id="taxation_proc1">
							</div>
							<div class="mb-3">
								<input class="form-control mb-2" type="text" value="<?php echo ($taxation_data['proc2_label']!='')?esc_html($taxation_data['proc2_label']):''; ?>" name="taxation_proc2_label" id="taxation_proc2_label" placeholder="Ghi chú ngày 2">
								<input class="form-control" type="date" value="<?php echo ($taxation_data['proc2']!='')?esc_html(date('Y-m-d', strtotime($taxation_data['proc2']))):''; ?>" name="taxation_proc2" id="taxation_proc2">
							</div>
							<div class="mb-3">
								<input class="form-control mb-2" type="text" value="<?php echo ($taxation_data['proc3_label']!='')?esc_html($taxation_data['proc3_label']):''; ?>" name="taxation_proc3_label" id="taxation_proc3_label" placeholder="Ghi chú ngày 3">
								<input class="form-control" type="date" value="<?php echo ($taxation_data['proc3']!='')?esc_html(date('Y-m-d', strtotime($taxation_data['proc3']))):''; ?>" name="taxation_proc3" id="taxation_proc3">
							</div>
							<div class="mb-3">
								<input class="form-control mb-2" type="text" value="<?php echo ($taxation_data['proc4_label']!='')?esc_html($taxation_data['proc4_label']):''; ?>" name="taxation_proc4_label" id="taxation_proc4_label" placeholder="Ghi chú ngày 4">
								<input class="form-control" type="date" value="<?php echo ($taxation_data['proc4']!='')?esc_html(date('Y-m-d', strtotime($taxation_data['proc4']))):''; ?>" name="taxation_proc4" id="taxation_proc4">
							</div>
							<div class="mb-3">
								Số điện thoại
								<input type="text" id="taxation_phone" name="taxation_phone" class="form-control" value="<?php echo esc_attr($taxation_data['phone']); ?>">
							</div>
							<div class="mb-3">
								Link nhóm zalo
								<input type="text" id="taxation_zalo" name="taxation_zalo" class="form-control" value="<?php echo esc_attr($taxation_data['zalo']); ?>">
							</div>
							<div class="mb-3">
								Link 1
								<input type="text" id="taxation_url" name="taxation_url" class="form-control" value="<?php echo esc_attr($taxation_data['url']); ?>">
							</div>
							<div class="mb-3">
								Link 2
								<input type="text" id="taxation_url1" name="taxation_url1" class="form-control" value="<?php echo esc_attr($taxation_data['url1']); ?>">
							</div>
							<div class="mb-3">
								Link 3
								<input type="text" id="taxation_url2" name="taxation_url2" class="form-control" value="<?php echo esc_attr($taxation_data['url2']); ?>">
							</div>
							<div class="mb-3">
								Link 4
								<input type="text" id="taxation_url3" name="taxation_url3" class="form-control" value="<?php echo esc_attr($taxation_data['url3']); ?>">
							</div>
							<div class="mb-3">
								Link 5
								<input type="text" id="taxation_url4" name="taxation_url4" class="form-control" value="<?php echo esc_attr($taxation_data['url4']); ?>">
							</div>
							<div class="mb-3">
								Link 6
								<input type="text" id="taxation_url5" name="taxation_url5" class="form-control" value="<?php echo esc_attr($taxation_data['url5']); ?>">
							</div>
							<div class="mb-3">
								Link 7
								<input type="text" id="taxation_url6" name="taxation_url6" class="form-control" value="<?php echo esc_attr($taxation_data['url6']); ?>">
							</div>
							<div class="mb-3">
								Link 8
								<input type="text" id="taxation_url7" name="taxation_url7" class="form-control" value="<?php echo esc_attr($taxation_data['url7']); ?>">
							</div>
							<div class="mb-3">
								Link 9
								<input type="text" id="taxation_url8" name="taxation_url8" class="form-control" value="<?php echo esc_attr($taxation_data['url8']); ?>">
							</div>
							<div class="mb-3">
								Link 10
								<input type="text" id="taxation_url9" name="taxation_url9" class="form-control" value="<?php echo esc_attr($taxation_data['url9']); ?>">
							</div>
						</div>
					</div>
				</div>
			</div>
			<div id="edit-taxation-response" class="text-center"></div>
			<div class="mb-3">
				<button type="submit" class="btn btn-lg btn-danger text-uppercase fw-bold text-yellow text-nowrap d-block w-100" id="edit-taxation-submit">Lưu lại</button>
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
		if (current_user_can('manage_options') || current_user_can('edit_taxations')) {
			return true;
		}

		// 6. Trả về mã lỗi 403 chuẩn RESTful
		return new WP_Error('rest_cannot_edit', 'Không có quyền!', array('status' => 403));
	}

	public function get_default_data($taxation) {
		return [
			'content' => fw_get_db_post_option($taxation, 'taxation_content'),
			'content_voice' => fw_get_db_post_option($taxation, 'taxation_content_voice'),
			'url' => fw_get_db_post_option($taxation, 'taxation_url'),
			'zalo' => fw_get_db_post_option($taxation, 'taxation_zalo'),
			'note' => fw_get_db_post_option($taxation,'taxation_note'),
			'pcpath' => fw_get_db_post_option($taxation,'taxation_pcpath'),
		];
	}

	public function set_data($taxation, $data) {
		return update_post_meta($taxation, '_data', $data);
	}

	public function get_data($taxation) {
		$taxation_data = get_post_meta($taxation, '_data', true);
		if(empty($taxation_data)) $taxation_data = [];
		$taxation_data += $this->default;
		return $taxation_data;
	}

	public function edit_modal() {
		?>
		<div class="modal fade" id="edit-taxations" data-bs-backdrop="static" data-bs-focus="false" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="edit-taxations-label">
			<div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title" id="edit-taxations-label"></h5>
						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
					</div>
					<div class="modal-body"></div>
				</div>
			</div>
		</div>
		<?php
	}
}
