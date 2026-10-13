<?php
/**
 * Module "media" (chuyển từ shortcode Unyson [media]). Khai báo trong modules/media/module.php.
 * Hook, nạp view/asset, in modal: xem inc/modules/class-shortcode-module.php
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class HV_Media_Module extends \HomeViet\Modules\Shortcode_Module
{
	

	public function rest_api_init() {
		register_rest_route('theme-api/v1', '/media/edit-form', [
			'methods' => WP_REST_Server::READABLE,
			'callback' => [$this, 'get_edit_form'],
			'permission_callback' => [$this, 'check_permission'],
			'args' => [ // làm sạch tham số
				'media' => [
					'required'          => true,
					'validate_callback' => function($param) {
						return is_numeric($param);
					},
					'sanitize_callback' => 'absint',
				]
			]
		]);

		register_rest_route('theme-api/v1', '/media/get-info', [
			'methods' => WP_REST_Server::READABLE,
			'callback' => [$this, 'get_info'],
			'permission_callback' => [$this, 'check_permission'],
			'args' => [ // làm sạch tham số
				'media' => [
					'required'          => true,
					'validate_callback' => function($param) {
						return is_numeric($param);
					},
					'sanitize_callback' => 'absint',
				]
			]
		]);

		register_rest_route('theme-api/v1', '/media/update', [
			'methods' => WP_REST_Server::CREATABLE,
			'callback' => [$this, 'update_media'],
			'permission_callback' => [$this, 'check_permission'],
		]);

		register_rest_route('theme-api/v1', '/media/sort', [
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

		register_rest_route('theme-api/v1', '/media/arrange-item', [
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

		$media = get_post( $id );

		if(!($media instanceof \WP_Post)) {
			return new WP_Error(
				'rest_media_incorrect',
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

	public function update_media(\WP_REST_Request $request) {
		$media = $request->get_param('media');

		$media_post = get_post($media);

		if (!$media_post || $media_post->post_type !== 'media') {
			return new WP_Error(
				'rest_media_not_found',
				'Phần tử không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		$media_web = $request->has_param('media_web')?sanitize_url($request->get_param('media_web')):'';
		$media_fb = $request->has_param('media_fb')?sanitize_url($request->get_param('media_fb')):'';
		$media_yt = $request->has_param('media_yt')?sanitize_url($request->get_param('media_yt')):'';
		$media_tt = $request->has_param('media_tt')?sanitize_url($request->get_param('media_tt')):'';
		$media_last_date = $request->has_param('media_last_date')?sanitize_text_field($request->get_param('media_last_date')):'';
		$media_end_date = $request->has_param('media_end_date')?sanitize_text_field($request->get_param('media_end_date')):'';

		fw_set_db_post_option($media, 'web', $media_web);
		fw_set_db_post_option($media, 'fb', $media_fb);
		fw_set_db_post_option($media, 'yt', $media_yt);
		fw_set_db_post_option($media, 'tt', $media_tt);
		fw_set_db_post_option($media, 'last_date', $media_last_date);
		fw_set_db_post_option($media, 'end_date', $media_end_date);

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
		$media = $request->get_param('media');

		$media_post = get_post($media);

		if (!$media_post || $media_post->post_type !== 'media') {
			return new WP_Error(
				'rest_media_not_found',
				'Phần tử không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		$response = [
			'web' => '',
			'fb' => '',
			'links' => '',
			'last_date' => '',
			'end_date' => '',
		];

		$media_data = $this->get_data($media);

		$response['web'] = ($media_data['web'])?'<a href="'.esc_url($media_data['web']).'" class="w-100 d-flex justify-content-center align-items-center text-yellow" target="_blank">Web</a>':'';
		$response['fb'] = ($media_data['fb'])?'<a href="'.esc_url($media_data['fb']).'" class="w-100 d-flex justify-content-center align-items-center text-yellow" target="_blank">Face</a>':'';
		
		$response['last_date'] = ($media_data['last_date']!='')?'<span class="w-100 d-flex justify-content-center align-items-center text-yellow">'.esc_html(date('d/m/y', strtotime($media_data['last_date']))).'</span>':'';
		$response['end_date'] = ($media_data['end_date']!='')?'<span class="w-100 d-flex justify-content-center align-items-center bg-yellow text-red fw-bold">'.esc_html(date('d/m/y', strtotime($media_data['end_date']))).'</span>':'';

		$response['links'] .= ($media_data['yt'])?'<a href="'.esc_url($media_data['yt']).'" class="btn btn-sm btn-primary fw-bold me-1" target="_blank">Youtube</a>':'';
		$response['links'] .= ($media_data['tt'])?'<a href="'.esc_url($media_data['tt']).'" class="btn btn-sm btn-primary fw-bold me-1" target="_blank">Tiktok</a>':'';
			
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
		$media = $request->get_param('media');

		$media_post = get_post($media);

		if (!$media_post || $media_post->post_type !== 'media') {
			return new WP_Error(
				'rest_media_not_found',
				'Phần tử không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		$media_data = $this->get_data($media);
		
		ob_start();
		?>
		<form id="frm-edit-media" method="POST" action="" enctype="multipart/form-data">
			<input type="hidden" id="media" name="media" value="<?=$media?>">
			<div class="mb-3">
				URL Web
				<input type="text" id="media_web" name="media_web" class="form-control" value="<?php echo esc_url($media_data['web']); ?>">
			</div>
			<div class="mb-3">
				URL facebook
				<input type="text" id="media_fb" name="media_fb" class="form-control" value="<?php echo esc_url($media_data['fb']); ?>">
			</div>
			<div class="mb-3">
				URL youtube
				<input type="text" id="media_yt" name="media_yt" class="form-control" value="<?php echo esc_url($media_data['yt']); ?>">
			</div>
			<div class="mb-3">
				URL tiktok
				<input type="text" id="media_tt" name="media_tt" class="form-control" value="<?php echo esc_url($media_data['tt']); ?>">
			</div>
			<div class="mb-3">
				Ngày save cũ nhất
				<input class="form-control" type="date" value="<?php echo ($media_data['last_date']!='')?esc_html(date('Y-m-d', strtotime($media_data['last_date']))):''; ?>" name="media_last_date" id="media_last_date">
			</div>
			<div class="mb-3">
				Ngày save mới nhất
				<input class="form-control" type="date" value="<?php echo ($media_data['end_date']!='')?esc_html(date('Y-m-d', strtotime($media_data['end_date']))):''; ?>" name="media_end_date" id="media_end_date">
			</div>
			<div id="edit-media-response" class="text-center"></div>
			<div class="mb-3">
				<button type="submit" class="btn btn-lg btn-danger text-uppercase fw-bold text-yellow text-nowrap d-block w-100" id="edit-media-submit">Lưu lại</button>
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

	public function get_data($media) {
		return [
			'web' => fw_get_db_post_option($media, 'web', ''),
			'fb' => fw_get_db_post_option($media, 'fb', ''),
			'yt' => fw_get_db_post_option($media, 'yt', ''),
			'tt' => fw_get_db_post_option($media, 'tt', ''),
			'last_date' => fw_get_db_post_option($media, 'last_date', ''),
			'end_date' => fw_get_db_post_option($media, 'end_date', ''),
			'pcpath' => fw_get_db_post_option($media, 'pcpath', ''),
		];
	}

	public function check_permission( \WP_REST_Request $request ) {
		// 1. Kiểm tra đăng nhập trước
		if (!is_user_logged_in()) {
			return new WP_Error('rest_forbidden', 'Bạn phải đăng nhập trước.', array('status' => 401));
		}

		// 4. Quyền đặc cách: Nếu là Admin thì cho qua luôn
		if (current_user_can('manage_options') || current_user_can('edit_medias')) {
			return true;
		}

		// 6. Trả về mã lỗi 403 chuẩn RESTful
		return new WP_Error('rest_cannot_edit', 'Không có quyền!', array('status' => 403));
	}

	public function edit_modal() {
		?>
		<div class="modal fade" id="edit-medias" data-bs-backdrop="static" data-bs-focus="false" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="edit-medias-label">
			<div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title" id="edit-medias-label"></h5>
						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
					</div>
					<div class="modal-body"></div>
				</div>
			</div>
		</div>
		<?php
	}
}
