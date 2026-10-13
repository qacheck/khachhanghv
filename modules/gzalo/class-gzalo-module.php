<?php
/**
 * Module "gzalo" (chuyển từ shortcode Unyson [gzalo]). Khai báo trong modules/gzalo/module.php.
 * Hook, nạp view/asset, in modal: xem inc/modules/class-shortcode-module.php
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class HV_Gzalo_Module extends \HomeViet\Modules\Shortcode_Module
{
	public $default = [
		'required_content' => '',
		'zalo' => '',
	];


	public function rest_api_init() {
		register_rest_route('theme-api/v1', '/gzalo/edit-form', [
			'methods' => WP_REST_Server::READABLE,
			'callback' => [$this, 'get_edit_form'],
			'permission_callback' => [$this, 'check_permission'],
			'args' => [ // làm sạch tham số
				'gzalo' => [
					'required'          => true,
					'validate_callback' => function($param) {
						return is_numeric($param);
					},
					'sanitize_callback' => 'absint',
				]
			]
		]);

		register_rest_route('theme-api/v1', '/gzalo/get-info', [
			'methods' => WP_REST_Server::READABLE,
			'callback' => [$this, 'get_info'],
			'permission_callback' => [$this, 'check_permission'],
			'args' => [ // làm sạch tham số
				'gzalo' => [
					'required'          => true,
					'validate_callback' => function($param) {
						return is_numeric($param);
					},
					'sanitize_callback' => 'absint',
				]
			]
		]);

		register_rest_route('theme-api/v1', '/gzalo/update', [
			'methods' => WP_REST_Server::CREATABLE,
			'callback' => [$this, 'update_gzalo'],
			'permission_callback' => [$this, 'check_permission'],
		]);

		register_rest_route('theme-api/v1', '/gzalo/sort', [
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

		register_rest_route('theme-api/v1', '/gzalo/arrange-item', [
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

		$gzalo = get_post( $id );

		if(!($gzalo instanceof \WP_Post)) {
			return new WP_Error(
				'rest_gzalo_incorrect',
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

	public function update_gzalo(\WP_REST_Request $request) {
		$gzalo = $request->get_param('gzalo');

		$gzalo_post = get_post($gzalo);

		if (!$gzalo_post || $gzalo_post->post_type !== 'gzalo') {
			return new WP_Error(
				'rest_gzalo_not_found',
				'Phần tử không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		$required_content = $request->has_param('required_content')?wp_kses_post($request->get_param('required_content')):'';
		$gzalo_zalo = $request->has_param('gzalo_zalo')?sanitize_text_field($request->get_param('gzalo_zalo')):'';

		$gzalo_data = $this->get_data($gzalo);

		$new_gzalo_data = [
			'required_content' => $required_content,
			'zalo' => $gzalo_zalo,
		];

		$this->set_data( $gzalo, $new_gzalo_data );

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
		$gzalo = $request->get_param('gzalo');

		$gzalo_post = get_post($gzalo);

		if (!$gzalo_post || $gzalo_post->post_type !== 'gzalo') {
			return new WP_Error(
				'rest_gzalo_not_found',
				'Phần tử không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		$response = [
			'required_content' => '',
			'zalo' => ''
		];
		
		
		$default_data = $this->get_default_data($gzalo);

		$gzalo_data = $this->get_data($gzalo);

		$response['zalo'] = ($gzalo_data['zalo'])?'<a class="btn btn-sm btn-danger btn-shadow fw-bold ms-1" href="'.esc_url($gzalo_data['zalo']).'" target="_blank">Zalo</a>':'';
		$response['zalo'] .= ($default_data['zalo'])?'<a class="btn btn-sm btn-primary btn-shadow fw-bold ms-1" href="'.esc_url($default_data['zalo']).'" target="_blank">Zalo</a>':'';

		ob_start();
		
		if($gzalo_data['required_content']!='') {
			$required_content = '<div class="copy-text">'.wp_format_content($gzalo_data['required_content']).'</div><div class="text-end mb-3"><a class="zalo-copy btn btn-sm btn-primary" href="#">Copy</a></div>';
			?>
			<button type="button" class="btn-shadow btn btn-sm btn-danger fw-bold me-1" data-bs-toggle="popover" data-bs-title="Nội dung áp dụng" data-bs-content="<?=esc_attr($required_content)?>" data-bs-html="true" data-bs-sanitize="false">ÁP DỤNG</button>
			<?php
		}

		$response['required_content'] = ob_get_clean();
		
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
		$gzalo = $request->get_param('gzalo');

		$gzalo_post = get_post($gzalo);

		if (!$gzalo_post || $gzalo_post->post_type !== 'gzalo') {
			return new WP_Error(
				'rest_gzalo_not_found',
				'Phần tử không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		$gzalo_data = $this->get_data($gzalo);

		ob_start();
		?>
		<form id="frm-edit-gzalo" method="POST" action="" enctype="multipart/form-data">
			<input type="hidden" id="gzalo" name="gzalo" value="<?=$gzalo?>">
			<div class="mb-3">
				Nội dung áp dụng
				<?php
				$settings = [
					'media_buttons' => false,
					'teeny'         => false,
					'quicktags'     => false,
					'editor_height' => '560',
					'tinymce'       => [
						'toolbar1' => 'bold,italic,underline,alignleft,aligncenter,alignright,alignjustify,link,unlink,bullist,numlist,fullscreen',
						'toolbar2' => 'fontsizeselect,forecolor,pastetext,removeformat,charmap',
						'content_style' => 'body { font-family: Arial, Helvetica, sans-serif; font-size: 16px; }',
						'fontsize_formats' => "8px 10px 12px 14px 16px 18px 20px 22px 24px 26px 28px 30px 32px 34px 36px 38px 40px 48px"
					]
				];
				wp_editor( $gzalo_data['required_content'], 'required_content', $settings);
				?>
				<input type="hidden" id="required_content_settings" value="<?=esc_attr(json_encode($settings))?>">
			</div>
			
			<div class="mb-3">
				Nhóm zalo riêng
				<input type="text" id="gzalo_zalo" name="gzalo_zalo" class="form-control" value="<?php echo esc_attr($gzalo_data['zalo']); ?>">
			</div>
			<div id="edit-gzalo-response" class="text-center"></div>
			<div class="mb-3">
				<button type="submit" class="btn btn-lg btn-danger text-uppercase fw-bold text-yellow text-nowrap d-block w-100" id="edit-gzalo-submit">Lưu lại</button>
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
		if (current_user_can('manage_options') || current_user_can('edit_gzalos')) {
			return true;
		}

		// 6. Trả về mã lỗi 403 chuẩn RESTful
		return new WP_Error('rest_cannot_edit', 'Không có quyền!', array('status' => 403));
	}

	public function get_default_data($gzalo) {
		return [
			'content' => fw_get_db_post_option($gzalo, 'gzalo_content'),
			'content_voice' => fw_get_db_post_option($gzalo, 'gzalo_content_voice'),
			'phone_number' => fw_get_db_post_option($gzalo, 'gzalo_phone_number'),
			'zalo' => fw_get_db_post_option($gzalo, 'gzalo_zalo'),
			'url' => fw_get_db_post_option($gzalo, 'gzalo_url'),
			'pcpath' => fw_get_db_post_option($gzalo, 'gzalo_pcpath'),
		];
	}

	public function set_data($gzalo, $data) {
		return update_post_meta($gzalo, '_data', $data);
	}

	public function get_data($gzalo) {
		$gzalo_data = get_post_meta($gzalo, '_data', true);
		if(empty($gzalo_data)) $gzalo_data = [];
		$gzalo_data += $this->default;
		return $gzalo_data;
	}

	public function edit_modal() {
		?>
		<div class="modal fade" id="edit-gzalo" data-bs-backdrop="static" data-bs-focus="false" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="edit-gzalo-label">
			<div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title" id="edit-gzalo-label"></h5>
						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
					</div>
					<div class="modal-body"></div>
				</div>
			</div>
		</div>
		<?php
	}

}
