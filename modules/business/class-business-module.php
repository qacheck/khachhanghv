<?php
/**
 * Module "business" (chuyển từ shortcode Unyson [business]). Khai báo trong modules/business/module.php.
 * Hook, nạp view/asset, in modal: xem inc/modules/class-shortcode-module.php
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class HV_Business_Module extends \HomeViet\Modules\Shortcode_Module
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
		'zalo'=>'',
		'url'=>'',
	];


	public function rest_api_init() {
		register_rest_route('theme-api/v1', '/business/edit-form', [
			'methods' => WP_REST_Server::READABLE,
			'callback' => [$this, 'get_edit_form'],
			'permission_callback' => [$this, 'check_permission'],
			'args' => [ // làm sạch tham số
				'business' => [
					'required'          => true,
					'validate_callback' => function($param) {
						return is_numeric($param);
					},
					'sanitize_callback' => 'absint',
				]
			]
		]);

		register_rest_route('theme-api/v1', '/business/get-info', [
			'methods' => WP_REST_Server::READABLE,
			'callback' => [$this, 'get_info'],
			'permission_callback' => [$this, 'check_permission'],
			'args' => [ // làm sạch tham số
				'business' => [
					'required'          => true,
					'validate_callback' => function($param) {
						return is_numeric($param);
					},
					'sanitize_callback' => 'absint',
				]
			]
		]);

		register_rest_route('theme-api/v1', '/business/update', [
			'methods' => WP_REST_Server::CREATABLE,
			'callback' => [$this, 'update_business'],
			'permission_callback' => [$this, 'check_permission'],
		]);

		register_rest_route('theme-api/v1', '/business/toggle-hide', [
			'methods' => WP_REST_Server::CREATABLE,
			'callback' => [$this, 'business_toggle_hide'],
			'permission_callback' => [$this, 'check_permission'],
			'args' => [ // làm sạch tham số
				'business' => [
					'required'          => true,
					'validate_callback' => function($param) {
						return is_numeric($param);
					},
					'sanitize_callback' => 'absint',
				]
			]
		]);

		register_rest_route('theme-api/v1', '/business/toggle', [
			'methods' => WP_REST_Server::CREATABLE,
			'callback' => [$this, 'business_toggle'],
			'permission_callback' => [$this, 'check_permission'],
			'args' => [ // làm sạch tham số
				'business' => [
					'required'          => true,
					'validate_callback' => function($param) {
						return is_numeric($param);
					},
					'sanitize_callback' => 'absint',
				]
			]
		]);

		register_rest_route('theme-api/v1', '/business/sort', [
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

		register_rest_route('theme-api/v1', '/business/arrange-item', [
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

		$business = get_post( $id );

		if(!($business instanceof \WP_Post)) {
			return new WP_Error(
				'rest_business_incorrect',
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
	
	public function business_toggle(\WP_REST_Request $request) {
		$business = $request->get_param('business');

		$business_post = get_post($business);

		if (!$business_post || $business_post->post_type !== 'business') {
			return new WP_Error(
				'rest_business_not_found',
				'Phần tử không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		$response = 0;
		
		$business_removed = get_post_meta($business, '_business_removed', true);

		if($business_removed=='yes') {
			$business_removed = 'no';
			$response = -1;
		} else {
			$business_removed = 'yes';
			$response = 1;
		}

		update_post_meta($business, '_business_removed', $business_removed);
		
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

	public function business_toggle_hide(\WP_REST_Request $request) {
		$business = $request->get_param('business');

		$business_post = get_post($business);

		if (!$business_post || $business_post->post_type !== 'business') {
			return new WP_Error(
				'rest_business_not_found',
				'Phần tử không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		$response = 0;
		
		$business_hide = get_post_meta($business, '_business_hide', true);

		if($business_hide=='no') {
			$business_hide = 'yes';
			$response = 1;
		} else {
			$business_hide = 'no';
			$response = -1;
		}

		update_post_meta($business, '_business_hide', $business_hide);
		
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

	public function get_info(\WP_REST_Request $request) {
		$business = $request->get_param('business');

		$business_post = get_post($business);

		if (!$business_post || $business_post->post_type !== 'business') {
			return new WP_Error(
				'rest_business_not_found',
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
		
		$default = $this->get_default_data($business);

		$business_data = $this->get_data($business);

		$response['zalo'] = ($business_data['zalo'])?'<a class="btn btn-sm btn-danger btn-shadow fw-bold ms-1" href="'.esc_url($business_data['zalo']).'" target="_blank">Zalo</a>':'';
		$response['zalo'] .= ($default['zalo'])?'<a class="btn btn-sm btn-primary btn-shadow fw-bold ms-1" href="'.esc_url($default['zalo']).'" target="_blank">Zalo</a>':'';
		
		$response['proc1'] = (isset($business_data['proc1']) && $business_data['proc1']!='')?'<div class="bg-danger" title="'.esc_attr($business_data['proc1_label']).'">'.esc_html(date('d/m', strtotime($business_data['proc1']))).'</div>':'';
		$response['proc2'] = (isset($business_data['proc2']) && $business_data['proc2']!='')?'<div class="bg-danger" title="'.esc_attr($business_data['proc2_label']).'">'.esc_html(date('d/m', strtotime($business_data['proc2']))).'</div>':'';
		$response['proc3'] = (isset($business_data['proc3']) && $business_data['proc3']!='')?'<div class="bg-danger" title="'.esc_attr($business_data['proc3_label']).'">'.esc_html(date('d/m', strtotime($business_data['proc3']))).'</div>':'';
		$response['proc4'] = (isset($business_data['proc4']) && $business_data['proc4']!='')?'<div class="bg-danger" title="'.esc_attr($business_data['proc4_label']).'">'.esc_html(date('d/m', strtotime($business_data['proc4']))).'</div>':'';

		ob_start();
		
		if($business_data['content']!='') {
			$content = '<div class="copy-text">'.wp_format_content($business_data['content']).'</div><div class="text-end mb-3"><a class="zalo-copy btn btn-sm btn-primary" href="#">Copy</a></div>';
			?>
			<button type="button" class="btn-shadow btn btn-sm btn-danger fw-bold me-1" data-bs-toggle="popover" data-bs-title="Nội dung áp dụng" data-bs-content="<?=esc_attr($content)?>" data-bs-html="true" data-bs-sanitize="false">ÁP DỤNG</button>
			<?php
		}

		$response['content'] = ob_get_clean();

		ob_start();
		?>
		<div class="business-title pt-3 mb-2 fs-5 text-green text-uppercase">
			<?php echo esc_html(get_the_title( $business )); ?>
		</div>
		<?php if($default['note']) { ?>
		<div class="business-note mb-2">
			<div class="text-yellow fw-bold"><?php echo esc_html($default['note']); ?></div>
		</div>
		<?php } ?>
		<div class="d-flex flex-wrap justify-content-center business-urls mb-2">
			<?php
			if($business_data['url']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($business_data['url'])?>" target="_blank">Link dữ liệu</a>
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

	public function update_business(\WP_REST_Request $request) {
		$business = $request->get_param('business');

		$business_post = get_post($business);

		if (!$business_post || $business_post->post_type !== 'business') {
			return new WP_Error(
				'rest_business_not_found',
				'Phần tử không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		$business_content = $request->has_param('business_content')?wp_kses_post($request->get_param('business_content')):'';
		
		$business_proc1_label = $request->has_param('business_proc1_label')?sanitize_text_field($request->get_param('business_proc1_label')):'';
		$business_proc1 = $request->has_param('business_proc1')?sanitize_text_field($request->get_param('business_proc1')):'';
		$business_proc2_label = $request->has_param('business_proc2_label')?sanitize_text_field($request->get_param('business_proc2_label')):'';
		$business_proc2 = $request->has_param('business_proc2')?sanitize_text_field($request->get_param('business_proc2')):'';
		$business_proc3_label = $request->has_param('business_proc3_label')?sanitize_text_field($request->get_param('business_proc3_label')):'';
		$business_proc3 = $request->has_param('business_proc3')?sanitize_text_field($request->get_param('business_proc3')):'';
		$business_proc4_label = $request->has_param('business_proc4_label')?sanitize_text_field($request->get_param('business_proc4_label')):'';
		$business_proc4 = $request->has_param('business_proc4')?sanitize_text_field($request->get_param('business_proc4')):'';
		$business_zalo = $request->has_param('business_zalo')?sanitize_text_field($request->get_param('business_zalo')):'';
		$business_url = $request->has_param('business_url')?sanitize_text_field($request->get_param('business_url')):'';

		$new_business_data = [
			'content' => $business_content,
			'proc1_label' => $business_proc1_label,
			'proc1' => $business_proc1,
			'proc2_label' => $business_proc2_label,
			'proc2' => $business_proc2,
			'proc3_label' => $business_proc3_label,
			'proc3' => $business_proc3,
			'proc4_label' => $business_proc4_label,
			'proc4' => $business_proc4,
			'zalo' => $business_zalo,
			'url' => $business_url,
		];

		$this->set_data($business, $new_business_data);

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

	public function get_edit_form(\WP_REST_Request $request) {
		$business = $request->get_param('business');

		$business_post = get_post($business);

		if (!$business_post || $business_post->post_type !== 'business') {
			return new WP_Error(
				'rest_business_not_found',
				'Phần tử không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		$business_data = $this->get_data($business);
		
		ob_start();
		?>
		<form id="frm-edit-business" method="POST" action="">
			<input type="hidden" id="business" name="business" value="<?=$business?>">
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
								wp_editor( $business_data['content'], 'business_content', $settings);
								?>
								<input type="hidden" id="business_content_settings" value="<?=esc_attr(json_encode($settings))?>">
							</div>
						</div>
					</div>
				</div>
				<div class="col-lg-5">
					<div class="h-100">
						<div class="sticky-top">
							<div class="mb-3">
								<input class="form-control mb-2" type="text" value="<?php echo ($business_data['proc1_label']!='')?esc_html($business_data['proc1_label']):''; ?>" name="business_proc1_label" id="business_proc1_label" placeholder="Ghi chú ngày 1">
								<input class="form-control" type="date" value="<?php echo ($business_data['proc1']!='')?esc_html(date('Y-m-d', strtotime($business_data['proc1']))):''; ?>" name="business_proc1" id="business_proc1">
							</div>
							<div class="mb-3">
								<input class="form-control mb-2" type="text" value="<?php echo ($business_data['proc2_label']!='')?esc_html($business_data['proc2_label']):''; ?>" name="business_proc2_label" id="business_proc2_label" placeholder="Ghi chú ngày 2">
								<input class="form-control" type="date" value="<?php echo ($business_data['proc2']!='')?esc_html(date('Y-m-d', strtotime($business_data['proc2']))):''; ?>" name="business_proc2" id="business_proc2">
							</div>
							<div class="mb-3">
								<input class="form-control mb-2" type="text" value="<?php echo ($business_data['proc3_label']!='')?esc_html($business_data['proc3_label']):''; ?>" name="business_proc3_label" id="business_proc3_label" placeholder="Ghi chú ngày 3">
								<input class="form-control" type="date" value="<?php echo ($business_data['proc3']!='')?esc_html(date('Y-m-d', strtotime($business_data['proc3']))):''; ?>" name="business_proc3" id="business_proc3">
							</div>
							<div class="mb-3">
								<input class="form-control mb-2" type="text" value="<?php echo ($business_data['proc4_label']!='')?esc_html($business_data['proc4_label']):''; ?>" name="business_proc4_label" id="business_proc4_label" placeholder="Ghi chú ngày 4">
								<input class="form-control" type="date" value="<?php echo ($business_data['proc4']!='')?esc_html(date('Y-m-d', strtotime($business_data['proc4']))):''; ?>" name="business_proc4" id="business_proc4">
							</div>
							<div class="mb-3">
								Link nhóm zalo
								<input type="text" id="business_zalo" name="business_zalo" class="form-control" value="<?php echo esc_attr($business_data['zalo']); ?>">
							</div>
							<div class="mb-3">
								Link dữ liệu
								<input type="text" id="business_url" name="business_url" class="form-control" value="<?php echo esc_attr($business_data['url']); ?>">
							</div>
						</div>
					</div>
				</div>
			</div>
			<div id="edit-business-response" class="text-center"></div>
			<div class="mb-3">
				<button type="submit" class="btn btn-lg btn-danger text-uppercase fw-bold text-yellow text-nowrap d-block w-100" id="edit-business-submit">Lưu lại</button>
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
		if (current_user_can('manage_options') || current_user_can('edit_businesss')) {
			return true;
		}

		// 6. Trả về mã lỗi 403 chuẩn RESTful
		return new WP_Error('rest_cannot_edit', 'Không có quyền!', array('status' => 403));
	}

	public function get_default_data($business) {
		return [
			'content' => fw_get_db_post_option($business, 'business_content'),
			'content_voice' => fw_get_db_post_option($business, 'business_content_voice'),
			'note' => fw_get_db_post_option($business,'business_note'),
			'zalo' => fw_get_db_post_option($business, 'business_zalo'),
			'url' => fw_get_db_post_option($business,'business_url'),
			'pcpath' => fw_get_db_post_option($business,'business_pcpath'),
		];
	}

	public function set_data($business, $data) {
		return update_post_meta($business, '_data', $data);
	}

	public function get_data($business) {
		$business_data = get_post_meta($business, '_data', true);
		if(empty($business_data)) $business_data = [];
		$business_data += $this->default;
		return $business_data;
	}

	public function edit_modal() {
		?>
		<div class="modal fade" id="edit-businesss" data-bs-backdrop="static" data-bs-focus="false" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="edit-businesss-label">
			<div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title" id="edit-businesss-label"></h5>
						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
					</div>
					<div class="modal-body"></div>
				</div>
			</div>
		</div>
		<?php
	}
}
