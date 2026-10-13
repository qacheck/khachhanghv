<?php
/**
 * Module "mconstruction" (chuyển từ shortcode Unyson [mconstruction]). Khai báo trong modules/mconstruction/module.php.
 * Hook, nạp view/asset, in modal: xem inc/modules/class-shortcode-module.php
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class HV_Mconstruction_Module extends \HomeViet\Modules\Shortcode_Module
{
	

	public function rest_api_init() {
		register_rest_route('theme-api/v1', '/mconstruction/edit-form', [
			'methods' => WP_REST_Server::READABLE,
			'callback' => [$this, 'get_edit_form'],
			'permission_callback' => [$this, 'check_permission'],
			'args' => [ // làm sạch tham số
				'mconstruction' => [
					'required'          => true,
					'validate_callback' => function($param) {
						return is_numeric($param);
					},
					'sanitize_callback' => 'absint',
				]
			]
		]);

		register_rest_route('theme-api/v1', '/mconstruction/get-info', [
			'methods' => WP_REST_Server::READABLE,
			'callback' => [$this, 'get_info'],
			'permission_callback' => [$this, 'check_permission'],
			'args' => [ // làm sạch tham số
				'mconstruction' => [
					'required'          => true,
					'validate_callback' => function($param) {
						return is_numeric($param);
					},
					'sanitize_callback' => 'absint',
				]
			]
		]);

		register_rest_route('theme-api/v1', '/mconstruction/update', [
			'methods' => WP_REST_Server::CREATABLE,
			'callback' => [$this, 'update_mconstruction'],
			'permission_callback' => [$this, 'check_permission'],
		]);

		register_rest_route('theme-api/v1', '/mconstruction/sort', [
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

		register_rest_route('theme-api/v1', '/mconstruction/arrange-item', [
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

		$mconstruction = get_post( $id );

		if(!($mconstruction instanceof \WP_Post)) {
			return new WP_Error(
				'rest_mconstruction_incorrect',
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

	public function update_mconstruction(\WP_REST_Request $request) {
		$mconstruction = $request->get_param('mconstruction');

		$mconstruction_post = get_post($mconstruction);

		if (!$mconstruction_post || $mconstruction_post->post_type !== 'mconstruction') {
			return new WP_Error(
				'rest_mconstruction_not_found',
				'Phần tử không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		$mconstruction_web = $request->has_param('mconstruction_web')?sanitize_url($request->get_param('mconstruction_web')):'';
		$mconstruction_fb = $request->has_param('mconstruction_fb')?sanitize_url($request->get_param('mconstruction_fb')):'';
		$mconstruction_yt = $request->has_param('mconstruction_yt')?sanitize_url($request->get_param('mconstruction_yt')):'';
		$mconstruction_tt = $request->has_param('mconstruction_tt')?sanitize_url($request->get_param('mconstruction_tt')):'';
		$mconstruction_last_date = $request->has_param('mconstruction_last_date')?sanitize_text_field($request->get_param('mconstruction_last_date')):'';
		$mconstruction_end_date = $request->has_param('mconstruction_end_date')?sanitize_text_field($request->get_param('mconstruction_end_date')):'';

		fw_set_db_post_option($mconstruction, 'web', $mconstruction_web);
		fw_set_db_post_option($mconstruction, 'fb', $mconstruction_fb);
		fw_set_db_post_option($mconstruction, 'yt', $mconstruction_yt);
		fw_set_db_post_option($mconstruction, 'tt', $mconstruction_tt);
		fw_set_db_post_option($mconstruction, 'last_date', $mconstruction_last_date);
		fw_set_db_post_option($mconstruction, 'end_date', $mconstruction_end_date);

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
		$mconstruction = $request->get_param('mconstruction');

		$mconstruction_post = get_post($mconstruction);

		if (!$mconstruction_post || $mconstruction_post->post_type !== 'mconstruction') {
			return new WP_Error(
				'rest_mconstruction_not_found',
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

		$mconstruction_data = $this->get_data($mconstruction);

		$response['web'] = ($mconstruction_data['web'])?'<a href="'.esc_url($mconstruction_data['web']).'" class="w-100 d-flex justify-content-center align-items-center text-yellow" target="_blank">Web</a>':'';
		$response['fb'] = ($mconstruction_data['fb'])?'<a href="'.esc_url($mconstruction_data['fb']).'" class="w-100 d-flex justify-content-center align-items-center text-yellow" target="_blank">Face</a>':'';
		
		$response['last_date'] = ($mconstruction_data['last_date']!='')?'<span class="w-100 d-flex justify-content-center align-items-center text-yellow">'.esc_html(date('d/m/y', strtotime($mconstruction_data['last_date']))).'</span>':'';
		$response['end_date'] = ($mconstruction_data['end_date']!='')?'<span class="w-100 d-flex justify-content-center align-items-center bg-yellow text-red fw-bold">'.esc_html(date('d/m/y', strtotime($mconstruction_data['end_date']))).'</span>':'';

		$response['links'] .= ($mconstruction_data['yt'])?'<a href="'.esc_url($mconstruction_data['yt']).'" class="btn btn-sm btn-primary fw-bold me-1" target="_blank">Youtube</a>':'';
		$response['links'] .= ($mconstruction_data['tt'])?'<a href="'.esc_url($mconstruction_data['tt']).'" class="btn btn-sm btn-primary fw-bold me-1" target="_blank">Tiktok</a>':'';
			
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
		$mconstruction = $request->get_param('mconstruction');

		$mconstruction_post = get_post($mconstruction);

		if (!$mconstruction_post || $mconstruction_post->post_type !== 'mconstruction') {
			return new WP_Error(
				'rest_mconstruction_not_found',
				'Phần tử không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		$mconstruction_data = $this->get_data($mconstruction);
		
		ob_start();
		?>
		<form id="frm-edit-mconstruction" method="POST" action="" enctype="multipart/form-data">
			<input type="hidden" id="mconstruction" name="mconstruction" value="<?=$mconstruction?>">
			<div class="mb-3">
				URL Web
				<input type="text" id="mconstruction_web" name="mconstruction_web" class="form-control" value="<?php echo esc_url($mconstruction_data['web']); ?>">
			</div>
			<div class="mb-3">
				URL facebook
				<input type="text" id="mconstruction_fb" name="mconstruction_fb" class="form-control" value="<?php echo esc_url($mconstruction_data['fb']); ?>">
			</div>
			<div class="mb-3">
				URL youtube
				<input type="text" id="mconstruction_yt" name="mconstruction_yt" class="form-control" value="<?php echo esc_url($mconstruction_data['yt']); ?>">
			</div>
			<div class="mb-3">
				URL tiktok
				<input type="text" id="mconstruction_tt" name="mconstruction_tt" class="form-control" value="<?php echo esc_url($mconstruction_data['tt']); ?>">
			</div>
			<div class="mb-3">
				Ngày save cũ nhất
				<input class="form-control" type="date" value="<?php echo ($mconstruction_data['last_date']!='')?esc_html(date('Y-m-d', strtotime($mconstruction_data['last_date']))):''; ?>" name="mconstruction_last_date" id="mconstruction_last_date">
			</div>
			<div class="mb-3">
				Ngày save mới nhất
				<input class="form-control" type="date" value="<?php echo ($mconstruction_data['end_date']!='')?esc_html(date('Y-m-d', strtotime($mconstruction_data['end_date']))):''; ?>" name="mconstruction_end_date" id="mconstruction_end_date">
			</div>
			<div id="edit-mconstruction-response" class="text-center"></div>
			<div class="mb-3">
				<button type="submit" class="btn btn-lg btn-danger text-uppercase fw-bold text-yellow text-nowrap d-block w-100" id="edit-mconstruction-submit">Lưu lại</button>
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

	public function get_data($mconstruction) {
		return [
			'web' => fw_get_db_post_option($mconstruction, 'web', ''),
			'fb' => fw_get_db_post_option($mconstruction, 'fb', ''),
			'yt' => fw_get_db_post_option($mconstruction, 'yt', ''),
			'tt' => fw_get_db_post_option($mconstruction, 'tt', ''),
			'last_date' => fw_get_db_post_option($mconstruction, 'last_date', ''),
			'end_date' => fw_get_db_post_option($mconstruction, 'end_date', ''),
			'pcpath' => fw_get_db_post_option($mconstruction, 'pcpath', ''),
		];
	}

	public function check_permission( \WP_REST_Request $request ) {
		// 1. Kiểm tra đăng nhập trước
		if (!is_user_logged_in()) {
			return new WP_Error('rest_forbidden', 'Bạn phải đăng nhập trước.', array('status' => 401));
		}

		// 4. Quyền đặc cách: Nếu là Admin thì cho qua luôn
		if (current_user_can('manage_options') || current_user_can('edit_mconstructions')) {
			return true;
		}

		// 6. Trả về mã lỗi 403 chuẩn RESTful
		return new WP_Error('rest_cannot_edit', 'Không có quyền!', array('status' => 403));
	}

	public function edit_modal() {
		?>
		<div class="modal fade" id="edit-mconstructions" data-bs-backdrop="static" data-bs-focus="false" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="edit-mconstructions-label">
			<div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title" id="edit-mconstructions-label"></h5>
						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
					</div>
					<div class="modal-body"></div>
				</div>
			</div>
		</div>
		<?php
	}
}
