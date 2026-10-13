<?php if (!defined('FW')) die('Forbidden');

class FW_Shortcode_Contact extends FW_Shortcode
{
	public $default = [
		'required_content' => '',
		'zalo' => '',
	];

	public function _init()
	{
		add_action( 'wp_footer', [$this, 'edit_modal'] );

		//add_action( 'wp_ajax_contact_hide', [$this, 'ajax_contact_hide']);

		add_action( 'rest_api_init', [$this, 'rest_api_init'] );
	}

	public function rest_api_init() {
		register_rest_route('theme-api/v1', '/contact/edit-form', [
			'methods' => WP_REST_Server::READABLE,
			'callback' => [$this, 'get_edit_form'],
			'permission_callback' => [$this, 'check_permission'],
			'args' => [ // làm sạch tham số
				'contact' => [
					'required'          => true,
					'validate_callback' => function($param) {
						return is_numeric($param);
					},
					'sanitize_callback' => 'absint',
				]
			]
		]);

		register_rest_route('theme-api/v1', '/contact/get-info', [
			'methods' => WP_REST_Server::READABLE,
			'callback' => [$this, 'get_info'],
			'permission_callback' => [$this, 'check_permission'],
			'args' => [ // làm sạch tham số
				'contact' => [
					'required'          => true,
					'validate_callback' => function($param) {
						return is_numeric($param);
					},
					'sanitize_callback' => 'absint',
				]
			]
		]);

		register_rest_route('theme-api/v1', '/contact/update', [
			'methods' => WP_REST_Server::CREATABLE,
			'callback' => [$this, 'update_contact'],
			'permission_callback' => [$this, 'check_permission'],
		]);

		register_rest_route('theme-api/v1', '/contact/sort', [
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

		register_rest_route('theme-api/v1', '/contact/arrange-item', [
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

		$contact = get_post( $id );

		if(!($contact instanceof \WP_Post)) {
			return new WP_Error(
				'rest_contact_incorrect',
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

	public function update_contact(\WP_REST_Request $request) {
		$contact = $request->get_param('contact');

		$contact_post = get_post($contact);

		if (!$contact_post || $contact_post->post_type !== 'contact') {
			return new WP_Error(
				'rest_contact_not_found',
				'Phần tử không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}


		$required_content = $request->has_param('required_content')?wp_kses_post($request->get_param('required_content')):'';
		$contact_value = $request->has_param('contact_value')?sanitize_text_field($request->get_param('contact_value')):'';
		$contact_note = $request->has_param('contact_note')?sanitize_text_field($request->get_param('contact_note')):'';
		$contact_zalo = $request->has_param('contact_zalo')?sanitize_url($request->get_param('contact_zalo')):'';
		$contact_url = $request->has_param('contact_url')?sanitize_url($request->get_param('contact_url')):'';

		fw_set_db_post_option($contact, 'contact_value', $contact_value);
		fw_set_db_post_option($contact, 'contact_note', $contact_note);
		fw_set_db_post_option($contact, 'contact_url', $contact_url);

		$new_contact_data = [
			'required_content' => $required_content,
			'zalo' => $contact_zalo,
		];

		$this->set_data( $contact, $new_contact_data );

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
		$contact = $request->get_param('contact');

		$contact_post = get_post($contact);

		if (!$contact_post || $contact_post->post_type !== 'contact') {
			return new WP_Error(
				'rest_contact_not_found',
				'Phần tử không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		$response = [
			'required_content' => '',
			'info' => '',
			'zalo' => '',
			'url' => '',
		];
		
		$default_data = $this->get_default_data($contact);
		
		$contact_data = $this->get_data($contact);

		$response['zalo'] = ($contact_data['zalo']!='')?'<a class="btn btn-sm btn-danger btn-shadow fw-bold ms-1" href="'.esc_url($contact_data['zalo']).'" target="_blank">Zalo</a>':'';
		$response['zalo'] .= ($default_data['zalo']!='')?'<a class="btn btn-sm btn-primary btn-shadow fw-bold ms-1" href="'.esc_url($default_data['zalo']).'" target="_blank">Zalo</a>':'';

		$response['url'] = ($default_data['url']) ? '<a class="btn btn-sm btn-primary btn-shadow fw-bold me-1" href="'.esc_url($default_data['url']).'" target="_blank">Chi tiết</a>' : '';

		ob_start();
		
		if($contact_data['required_content']!='') {
			$required_content = '<div class="copy-text">'.wp_format_content($contact_data['required_content']).'</div><div class="text-end mb-3"><a class="zalo-copy btn btn-sm btn-primary" href="#">Copy</a></div>';
			?>
			<button type="button" class="btn-shadow btn btn-sm btn-danger fw-bold me-1" data-bs-toggle="popover" data-bs-title="Nội dung áp dụng" data-bs-content="<?=esc_attr($required_content)?>" data-bs-html="true" data-bs-sanitize="false">ÁP DỤNG</button>
			<?php
		}

		$response['required_content'] = ob_get_clean();

		ob_start();
		?>
		<div class="contact-title pt-3 mb-1 fs-5 text-green text-uppercase">
			<?php echo esc_html(get_the_title($contact)); ?>
		</div>
		<?php
		if($default_data['value']!='') {
			$phone_number_2 = sanitize_phone_number($default_data['value']);
			?>
			<div class="contact-value mb-1 d-flex justify-content-center align-items-center flex-wrap">
				<span class="text-red fw-bold"><?php echo esc_html($default_data['value']); ?></span>
				<?php
				if($phone_number_2!='') {
					?>
					<a href="<?=esc_url(zalo_chat_url($phone_number_2))?>" class="btn btn-sm btn-warning ms-2" target="_blank">Zalo</a>
					<?php
				}
				?>
			</div>
		<?php
		}

		if($default_data['note']!='') { ?>
		<div class="contact-note mb-1">
			<span class="text-red fw-bold"><?php echo esc_html($default_data['note']); ?></span>
		</div>
		<?php
		}
		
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
		$contact = $request->get_param('contact');

		$contact_post = get_post($contact);

		if (!$contact_post || $contact_post->post_type !== 'contact') {
			return new WP_Error(
				'rest_contact_not_found',
				'Phần tử không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		$default_data = $this->get_default_data($contact);
		$contact_data = $this->get_data($contact);

		ob_start();
		?>
		<form id="frm-edit-contact" method="POST" action="">
			<input type="hidden" id="contact" name="contact" value="<?=$contact?>">
			<div class="row">
				<div class="col-lg-7">
					<div class="h-100">
						<div class="mb-3 sticky-top">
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
							wp_editor( $contact_data['required_content'], 'required_content', $settings);
							?>
							<input type="hidden" id="required_content_settings" value="<?=esc_attr(json_encode($settings))?>">
						</div>
					</div>
				</div>
				<div class="col-lg-5">
					<div class="h-100">
						<div class="sticky-top">
							<div class="mb-3">
								Số điện thoại
								<input type="text" id="contact_value" name="contact_value" class="form-control" value="<?php echo esc_attr($default_data['value']); ?>">
							</div>
							<div class="mb-3">
								Người kết nối
								<input type="text" id="contact_note" name="contact_note" class="form-control" value="<?php echo esc_attr($default_data['note']); ?>">
							</div>
							<div class="mb-3">
								Nhóm zalo riêng
								<input type="text" id="contact_zalo" name="contact_zalo" class="form-control" value="<?php echo esc_attr($contact_data['zalo']); ?>">
							</div>
							<div class="mb-3">
								Link chi tiết
								<input type="text" id="contact_url" name="contact_url" class="form-control" value="<?php echo ($default_data['url'])?esc_url($default_data['url']):''; ?>">
							</div>
						</div>
					</div>
				</div>
			</div>
			<div id="edit-contact-response" class="text-center"></div>
			<div class="mb-3">
				<button type="submit" class="btn btn-lg btn-danger text-uppercase fw-bold text-yellow text-nowrap d-block w-100" id="edit-contact-submit">Lưu lại</button>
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

	public function ajax_contact_hide() {
		global $current_contact_type;
		$contact_id = isset($_POST['contact']) ? absint($_POST['contact']) : 0;
		$response = 0;
		if(current_user_can('edit_contacts') && $current_contact_type && $contact_id && check_ajax_referer( 'global', 'nonce', false )) {
			
			$contact_hide = get_term_meta($current_contact_type->term_id, 'contact_hide', true);
			if(empty($contact_hide)) $contact_hide = [];

			if(in_array($contact_id, $contact_hide)) {
				unset($contact_hide[array_search($contact_id, $contact_hide)]);
				$response = -1;
			} else {
				$contact_hide[] = $contact_id;
				$response = 1;
			}

			update_term_meta($current_contact_type->term_id, 'contact_hide', $contact_hide);
		}
		wp_send_json($response);
	}

	public function check_permission( \WP_REST_Request $request ) {
		// 1. Kiểm tra đăng nhập trước
		if (!is_user_logged_in()) {
			return new WP_Error('rest_forbidden', 'Bạn phải đăng nhập trước.', array('status' => 401));
		}

		// 4. Quyền đặc cách: Nếu là Admin thì cho qua luôn
		if (current_user_can('manage_options') || current_user_can('edit_contacts')) {
			return true;
		}

		// 6. Trả về mã lỗi 403 chuẩn RESTful
		return new WP_Error('rest_cannot_edit', 'Không có quyền!', array('status' => 403));
	}

	public function get_default_data($contact) {
		return [
			'content' => fw_get_db_post_option($contact, 'contact_content'),
			'content_voice' => fw_get_db_post_option($contact, 'contact_content_voice'),
			'value' => fw_get_db_post_option($contact, 'contact_value'),
			'note' => fw_get_db_post_option($contact,'contact_note'),
			'zalo' => fw_get_db_post_option($contact, 'contact_zalo'),
			'url' => fw_get_db_post_option($contact,'contact_url'),
			'pcpath' => fw_get_db_post_option($contact,'contact_pcpath'),
		];
	}

	public function set_data($contact, $data) {
		return update_post_meta($contact, '_data', $data);
	}

	public function get_data($contact) {
		$contact_data = get_post_meta($contact, '_data', true);
		if(empty($contact_data)) $contact_data = [];
		$contact_data += $this->default;
		return $contact_data;
	}

	public function edit_modal() {
		?>
		<div class="modal fade" id="edit-contact" data-bs-backdrop="static" data-bs-focus="false" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="edit-contact-label">
			<div class="modal-dialog modal-xl modal-dialog-scrollable">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title" id="edit-contact-label"></h5>
						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
					</div>
					<div class="modal-body"></div>
				</div>
			</div>
		</div>
		<?php
	}
}
