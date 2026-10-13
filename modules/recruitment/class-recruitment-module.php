<?php
/**
 * Module "recruitment" (chuyển từ shortcode Unyson [recruitment]). Khai báo trong modules/recruitment/module.php.
 * Hook, nạp view/asset, in modal: xem inc/modules/class-shortcode-module.php
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class HV_Recruitment_Module extends \HomeViet\Modules\Shortcode_Module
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
	];


	public function rest_api_init() {
		register_rest_route('theme-api/v1', '/recruitment/edit-form', [
			'methods' => WP_REST_Server::READABLE,
			'callback' => [$this, 'get_edit_form'],
			'permission_callback' => [$this, 'check_permission'],
			'args' => [ // làm sạch tham số
				'recruitment' => [
					'required'          => true,
					'validate_callback' => function($param) {
						return is_numeric($param);
					},
					'sanitize_callback' => 'absint',
				]
			]
		]);

		register_rest_route('theme-api/v1', '/recruitment/get-info', [
			'methods' => WP_REST_Server::READABLE,
			'callback' => [$this, 'get_info'],
			'permission_callback' => [$this, 'check_permission'],
			'args' => [ // làm sạch tham số
				'recruitment' => [
					'required'          => true,
					'validate_callback' => function($param) {
						return is_numeric($param);
					},
					'sanitize_callback' => 'absint',
				]
			]
		]);

		register_rest_route('theme-api/v1', '/recruitment/update', [
			'methods' => WP_REST_Server::CREATABLE,
			'callback' => [$this, 'update_recruitment'],
			'permission_callback' => [$this, 'check_permission'],
		]);

		register_rest_route('theme-api/v1', '/recruitment/toggle-hide', [
			'methods' => WP_REST_Server::CREATABLE,
			'callback' => [$this, 'recruitment_toggle_hide'],
			'permission_callback' => [$this, 'check_permission'],
			'args' => [ // làm sạch tham số
				'recruitment' => [
					'required'          => true,
					'validate_callback' => function($param) {
						return is_numeric($param);
					},
					'sanitize_callback' => 'absint',
				]
			]
		]);

		register_rest_route('theme-api/v1', '/recruitment/toggle', [
			'methods' => WP_REST_Server::CREATABLE,
			'callback' => [$this, 'recruitment_toggle'],
			'permission_callback' => [$this, 'check_permission'],
			'args' => [ // làm sạch tham số
				'recruitment' => [
					'required'          => true,
					'validate_callback' => function($param) {
						return is_numeric($param);
					},
					'sanitize_callback' => 'absint',
				]
			]
		]);

		register_rest_route('theme-api/v1', '/recruitment/sort', [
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

		register_rest_route('theme-api/v1', '/recruitment/arrange-item', [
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

		$recruitment = get_post( $id );

		if(!($recruitment instanceof \WP_Post)) {
			return new WP_Error(
				'rest_recruitment_incorrect',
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

	public function recruitment_toggle(\WP_REST_Request $request) {
		$recruitment = $request->has_param('recruitment')?absint($request->get_param('recruitment')):0;

		$recruitment_post = get_post($recruitment);

		if (!$recruitment_post || $recruitment_post->post_type !== 'recruitment') {
			return new WP_Error(
				'rest_recruitment_not_found',
				'Phần tử không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		$response = 0;

		$recruitment_removed = get_post_meta( $recruitment, '_recruitment_removed', true );

		if($recruitment_removed=='yes') {
			$recruitment_removed = 'no';
			$response = -1;
		} else {
			$recruitment_removed = 'yes';
			$response = 1;
		}

		update_post_meta($recruitment, '_recruitment_removed', $recruitment_removed);
		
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

	public function recruitment_toggle_hide(\WP_REST_Request $request) {
		$recruitment = $request->has_param('recruitment')?absint($request->get_param('recruitment')):0;

		$recruitment_post = get_post($recruitment);

		if (!$recruitment_post || $recruitment_post->post_type !== 'recruitment') {
			return new WP_Error(
				'rest_recruitment_not_found',
				'Phần tử không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		$response = 0;
		
		$recruitment_hide = get_post_meta( $recruitment, '_recruitment_hide', true );

		if($recruitment_hide=='no') {
			$recruitment_hide = 'yes';
			$response = 1;
		} else {
			$recruitment_hide = 'no';
			$response = -1;
		}

		update_post_meta($recruitment, '_recruitment_hide', $recruitment_hide);
		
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

	public function update_recruitment(\WP_REST_Request $request) {
		$recruitment = $request->has_param('recruitment')?absint($request->get_param('recruitment')):0;

		$recruitment_post = get_post($recruitment);

		if (!$recruitment_post || $recruitment_post->post_type !== 'recruitment') {
			return new WP_Error(
				'rest_recruitment_not_found',
				'Phần tử không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		$recruitment_content = $request->has_param('recruitment_content')?wp_kses_post($request->get_param('recruitment_content')):'';
		$recruitment_proc1_label = $request->has_param('recruitment_proc1_label')?sanitize_text_field($request->get_param('recruitment_proc1_label')):'';
		$recruitment_proc1 = $request->has_param('recruitment_proc1')?sanitize_text_field($request->get_param('recruitment_proc1')):'';
		$recruitment_proc2_label = $request->has_param('recruitment_proc2_label')?sanitize_text_field($request->get_param('recruitment_proc2_label')):'';
		$recruitment_proc2 = $request->has_param('recruitment_proc2')?sanitize_text_field($request->get_param('recruitment_proc2')):'';
		$recruitment_proc3_label = $request->has_param('recruitment_proc3_label')?sanitize_text_field($request->get_param('recruitment_proc3_label')):'';
		$recruitment_proc3 = $request->has_param('recruitment_proc3')?sanitize_text_field($request->get_param('recruitment_proc3')):'';
		$recruitment_proc4_label = $request->has_param('recruitment_proc4_label')?sanitize_text_field($request->get_param('recruitment_proc4_label')):'';
		$recruitment_proc4 = $request->has_param('recruitment_proc4')?sanitize_text_field($request->get_param('recruitment_proc4')):'';
		$recruitment_zalo = $request->has_param('recruitment_zalo')?sanitize_text_field($request->get_param('recruitment_zalo')):'';
		$recruitment_phone = $request->has_param('recruitment_phone')?sanitize_text_field($request->get_param('recruitment_phone')):'';
		$recruitment_url = $request->has_param('recruitment_url')?sanitize_text_field($request->get_param('recruitment_url')):'';

		$new_recruitment_data = [
			'content' => $recruitment_content,
			'proc1_label' => $recruitment_proc1_label,
			'proc1' => $recruitment_proc1,
			'proc2_label' => $recruitment_proc2_label,
			'proc2' => $recruitment_proc2,
			'proc3_label' => $recruitment_proc3_label,
			'proc3' => $recruitment_proc3,
			'proc4_label' => $recruitment_proc4_label,
			'proc4' => $recruitment_proc4,
			'phone' => $recruitment_phone,
			'zalo' => $recruitment_zalo,
			'url' => $recruitment_url,
		];

		$this->set_data($recruitment, $new_recruitment_data);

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
		$recruitment = $request->get_param('recruitment');

		$recruitment_post = get_post($recruitment);

		if (!$recruitment_post || $recruitment_post->post_type !== 'recruitment') {
			return new WP_Error(
				'rest_recruitment_not_found',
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
		
		$default = $this->get_default_data($recruitment);

		$recruitment_data = $this->get_data($recruitment);

		$response['zalo'] = ($recruitment_data['zalo'])?'<a class="btn btn-sm btn-danger btn-shadow fw-bold ms-1" href="'.esc_url($recruitment_data['zalo']).'" target="_blank">Zalo</a>':'';
		$response['zalo'] .= ($default['zalo'])?'<a class="btn btn-sm btn-primary btn-shadow fw-bold ms-1" href="'.esc_url($default['zalo']).'" target="_blank">Zalo</a>':'';
		
		$response['proc1'] = (isset($recruitment_data['proc1']) && $recruitment_data['proc1']!='')?'<div class="bg-danger" title="'.esc_attr($recruitment_data['proc1_label']).'">'.esc_html(date('d/m', strtotime($recruitment_data['proc1']))).'</div>':'';
		$response['proc2'] = (isset($recruitment_data['proc2']) && $recruitment_data['proc2']!='')?'<div class="bg-danger" title="'.esc_attr($recruitment_data['proc2_label']).'">'.esc_html(date('d/m', strtotime($recruitment_data['proc2']))).'</div>':'';
		$response['proc3'] = (isset($recruitment_data['proc3']) && $recruitment_data['proc3']!='')?'<div class="bg-danger" title="'.esc_attr($recruitment_data['proc3_label']).'">'.esc_html(date('d/m', strtotime($recruitment_data['proc3']))).'</div>':'';
		$response['proc4'] = (isset($recruitment_data['proc4']) && $recruitment_data['proc4']!='')?'<div class="bg-danger" title="'.esc_attr($recruitment_data['proc4_label']).'">'.esc_html(date('d/m', strtotime($recruitment_data['proc4']))).'</div>':'';

		ob_start();
		
		if($recruitment_data['content']!='') {
			$content = '<div class="copy-text">'.wp_format_content($recruitment_data['content']).'</div><div class="text-end mb-3"><a class="zalo-copy btn btn-sm btn-primary" href="#">Copy</a></div>';
			?>
			<button type="button" class="btn-shadow btn btn-sm btn-danger fw-bold me-1" data-bs-toggle="popover" data-bs-title="Nội dung áp dụng" data-bs-content="<?=esc_attr($content)?>" data-bs-html="true" data-bs-sanitize="false">ÁP DỤNG</button>
			<?php
		}

		$response['content'] = ob_get_clean();

		ob_start();
		?>
		<div class="recruitment-title pt-3 mb-2 fs-5 text-green text-uppercase">
			<?php echo esc_html(get_the_title( $recruitment )); ?>
		</div>
		
		<?php
		if($default['note']) {
		?>
		<div class="recruitment-note mt-2 d-flex justify-content-center">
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
		if($recruitment_data['phone']) {
		?>
		<div class="recruitment-phone mt-2 d-flex justify-content-center">
		<?php
			$phone_number = sanitize_phone_number($recruitment_data['phone']);
			if($phone_number!='') { ?>
			<div class="btn-group btn-group-sm m-1">
				<span class="btn btn-danger user-select active"><?php echo esc_html($recruitment_data['phone']); ?></span>
				<a class="btn btn-warning d-flex align-items-center" href="<?=esc_url(zalo_chat_url($phone_number))?>" target="_blank">Zalo</a>
			</div>
			<?php } ?>
		</div>
		<?php
		}
		?>

		<div class="d-flex flex-wrap justify-content-center recruitment-urls mt-2">
			<?php
			if($recruitment_data['url']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($recruitment_data['url'])?>" target="_blank">Link dữ liệu</a>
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

		$recruitment = $request->get_param('recruitment');

		$recruitment_post = get_post($recruitment);

		if (!$recruitment_post || $recruitment_post->post_type !== 'recruitment') {
			return new WP_Error(
				'rest_recruitment_not_found',
				'Phần tử không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		$recruitment_data = $this->get_data($recruitment);
		
		ob_start();
		?>
		<form id="frm-edit-recruitment" method="POST" action="">
			<input type="hidden" id="recruitment" name="recruitment" value="<?=$recruitment?>">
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
								wp_editor( $recruitment_data['content'], 'recruitment_content', $settings);
								?>
								<input type="hidden" id="recruitment_content_settings" value="<?=esc_attr(json_encode($settings))?>">
							</div>
						</div>
					</div>
				</div>
				<div class="col-lg-5">
					<div class="h-100">
						<div class="sticky-top">
							<div class="mb-3">
								<input class="form-control mb-2" type="text" value="<?php echo ($recruitment_data['proc1_label']!='')?esc_html($recruitment_data['proc1_label']):''; ?>" name="recruitment_proc1_label" id="recruitment_proc1_label" placeholder="Ghi chú ngày 1">
								<input class="form-control" type="date" value="<?php echo ($recruitment_data['proc1']!='')?esc_html(date('Y-m-d', strtotime($recruitment_data['proc1']))):''; ?>" name="recruitment_proc1" id="recruitment_proc1">
							</div>
							<div class="mb-3">
								<input class="form-control mb-2" type="text" value="<?php echo ($recruitment_data['proc2_label']!='')?esc_html($recruitment_data['proc2_label']):''; ?>" name="recruitment_proc2_label" id="recruitment_proc2_label" placeholder="Ghi chú ngày 2">
								<input class="form-control" type="date" value="<?php echo ($recruitment_data['proc2']!='')?esc_html(date('Y-m-d', strtotime($recruitment_data['proc2']))):''; ?>" name="recruitment_proc2" id="recruitment_proc2">
							</div>
							<div class="mb-3">
								<input class="form-control mb-2" type="text" value="<?php echo ($recruitment_data['proc3_label']!='')?esc_html($recruitment_data['proc3_label']):''; ?>" name="recruitment_proc3_label" id="recruitment_proc3_label" placeholder="Ghi chú ngày 3">
								<input class="form-control" type="date" value="<?php echo ($recruitment_data['proc3']!='')?esc_html(date('Y-m-d', strtotime($recruitment_data['proc3']))):''; ?>" name="recruitment_proc3" id="recruitment_proc3">
							</div>
							<div class="mb-3">
								<input class="form-control mb-2" type="text" value="<?php echo ($recruitment_data['proc4_label']!='')?esc_html($recruitment_data['proc4_label']):''; ?>" name="recruitment_proc4_label" id="recruitment_proc4_label" placeholder="Ghi chú ngày 4">
								<input class="form-control" type="date" value="<?php echo ($recruitment_data['proc4']!='')?esc_html(date('Y-m-d', strtotime($recruitment_data['proc4']))):''; ?>" name="recruitment_proc4" id="recruitment_proc4">
							</div>
							<div class="mb-3">
								Số điện thoại
								<input type="text" id="recruitment_phone" name="recruitment_phone" class="form-control" value="<?php echo esc_attr($recruitment_data['phone']); ?>">
							</div>
							<div class="mb-3">
								Link nhóm zalo
								<input type="text" id="recruitment_zalo" name="recruitment_zalo" class="form-control" value="<?php echo esc_attr($recruitment_data['zalo']); ?>">
							</div>
							<div class="mb-3">
								Link dữ liệu
								<input type="text" id="recruitment_url" name="recruitment_url" class="form-control" value="<?php echo esc_attr($recruitment_data['url']); ?>">
							</div>
						</div>
					</div>
				</div>
			</div>
			<div id="edit-recruitment-response" class="text-center"></div>
			<div class="mb-3">
				<button type="submit" class="btn btn-lg btn-danger text-uppercase fw-bold text-yellow text-nowrap d-block w-100" id="edit-recruitment-submit">Lưu lại</button>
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

	public function check_permission(\WP_REST_Request $request) {
		// 1. Kiểm tra đăng nhập trước
		if (!is_user_logged_in()) {
			return new WP_Error('rest_forbidden', 'Bạn phải đăng nhập trước.', array('status' => 401));
		}

		// 4. Quyền đặc cách: Nếu là Admin thì cho qua luôn
		if (current_user_can('manage_options') || current_user_can('edit_recruitments')) {
			return true;
		}

		// 6. Trả về mã lỗi 403 chuẩn RESTful
		return new WP_Error('rest_cannot_edit', 'Không có quyền!', array('status' => 403));
	}

	public function get_default_data($recruitment) {
		return [
			'content' => fw_get_db_post_option($recruitment, 'recruitment_content', ''),
			'content_voice' => fw_get_db_post_option($recruitment, 'recruitment_content_voice', ''),
			'note' => fw_get_db_post_option($recruitment, 'recruitment_note', ''),
			'zalo' => fw_get_db_post_option($recruitment, 'recruitment_zalo', ''),
			'url' => fw_get_db_post_option($recruitment, 'recruitment_url', ''),
			'pcpath' => fw_get_db_post_option($recruitment, 'recruitment_pcpath', ''),
		];
	}

	public function set_data($recruitment, $data) {
		return update_post_meta($recruitment, '_data', $data);
	}

	public function get_data($recruitment) {
		$recruitment_data = get_post_meta($recruitment, '_data', true);
		if(empty($recruitment_data)) $recruitment_data = [];
		$recruitment_data += $this->default;
		return $recruitment_data;
	}

	public function edit_modal() {
		?>
		<div class="modal fade" id="edit-recruitments" data-bs-backdrop="static" data-bs-focus="false" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="edit-recruitments-label">
			<div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title" id="edit-recruitments-label"></h5>
						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
					</div>
					<div class="modal-body"></div>
				</div>
			</div>
		</div>
		<?php
	}
}
