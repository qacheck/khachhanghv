<?php
/**
 * Module "group" (chuyển từ shortcode Unyson [group]). Khai báo trong modules/group/module.php.
 * Hook, nạp view/asset, in modal: xem inc/modules/class-shortcode-module.php
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class HV_Group_Module extends \HomeViet\Modules\Shortcode_Module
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
		register_rest_route('theme-api/v1', '/group/edit-form', [
			'methods' => WP_REST_Server::READABLE,
			'callback' => [$this, 'get_edit_form'],
			'permission_callback' => [$this, 'check_permission'],
			'args' => [ // làm sạch tham số
				'group' => [
					'required'          => true,
					'validate_callback' => function($param) {
						return is_numeric($param);
					},
					'sanitize_callback' => 'absint',
				]
			]
		]);

		register_rest_route('theme-api/v1', '/group/get-info', [
			'methods' => WP_REST_Server::READABLE,
			'callback' => [$this, 'get_info'],
			'permission_callback' => [$this, 'check_permission'],
			'args' => [ // làm sạch tham số
				'group' => [
					'required'          => true,
					'validate_callback' => function($param) {
						return is_numeric($param);
					},
					'sanitize_callback' => 'absint',
				]
			]
		]);

		register_rest_route('theme-api/v1', '/group/update', [
			'methods' => WP_REST_Server::CREATABLE,
			'callback' => [$this, 'update_group'],
			'permission_callback' => [$this, 'check_permission'],
		]);

		register_rest_route('theme-api/v1', '/group/toggle-hide', [
			'methods' => WP_REST_Server::CREATABLE,
			'callback' => [$this, 'group_toggle_hide'],
			'permission_callback' => [$this, 'check_permission'],
			'args' => [ // làm sạch tham số
				'group' => [
					'required'          => true,
					'validate_callback' => function($param) {
						return is_numeric($param);
					},
					'sanitize_callback' => 'absint',
				]
			]
		]);

		register_rest_route('theme-api/v1', '/group/toggle', [
			'methods' => WP_REST_Server::CREATABLE,
			'callback' => [$this, 'group_toggle'],
			'permission_callback' => [$this, 'check_permission'],
			'args' => [ // làm sạch tham số
				'group' => [
					'required'          => true,
					'validate_callback' => function($param) {
						return is_numeric($param);
					},
					'sanitize_callback' => 'absint',
				]
			]
		]);

		register_rest_route('theme-api/v1', '/group/sort', [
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

		register_rest_route('theme-api/v1', '/group/arrange-item', [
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

		$group = get_post( $id );

		if(!($group instanceof \WP_Post)) {
			return new WP_Error(
				'rest_group_incorrect',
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

	public function group_toggle(\WP_REST_Request $request) {
		$group = $request->has_param('group')?absint($request->get_param('group')):0;

		$group_post = get_post($group);

		if (!$group_post || $group_post->post_type !== 'group') {
			return new WP_Error(
				'rest_group_not_found',
				'Phần tử không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		$response = 0;
		
		$group_removed = get_post_meta( $group, '_group_removed', true );

		if($group_removed=='yes') {
			$group_removed = 'no';
			$response = -1;
		} else {
			$group_removed = 'yes';
			$response = 1;
		}

		update_post_meta($group, '_group_removed', $group_removed);
		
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

	public function group_toggle_hide(\WP_REST_Request $request) {
		$group = $request->has_param('group')?absint($request->get_param('group')):0;

		$group_post = get_post($group);

		if (!$group_post || $group_post->post_type !== 'group') {
			return new WP_Error(
				'rest_group_not_found',
				'Phần tử không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		$response = 0;
		
		$group_hide = get_post_meta( $group, '_group_hide', true );

		if($group_hide=='no') {
			$group_hide = 'yes';
			$response = 1;
		} else {
			$group_hide = 'no';
			$response = -1;
		}

		update_post_meta($group, '_group_hide', $group_hide);
		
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

	public function update_group(\WP_REST_Request $request) {
		$group = $request->has_param('group')?absint($request->get_param('group')):0;

		$group_post = get_post($group);

		if (!$group_post || $group_post->post_type !== 'group') {
			return new WP_Error(
				'rest_group_not_found',
				'Phần tử không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		$group_content = $request->has_param('group_content') ? wp_kses_post($request->get_param('group_content')) : '';
		$group_proc1_label = $request->has_param('group_proc1_label') ? sanitize_text_field($request->get_param('group_proc1_label')) : '';
		$group_proc1 = $request->has_param('group_proc1') ? sanitize_text_field($request->get_param('group_proc1')) : '';
		$group_proc2_label = $request->has_param('group_proc2_label') ? sanitize_text_field($request->get_param('group_proc2_label')) : '';
		$group_proc2 = $request->has_param('group_proc2') ? sanitize_text_field($request->get_param('group_proc2')) : '';
		$group_proc3_label = $request->has_param('group_proc3_label') ? sanitize_text_field($request->get_param('group_proc3_label')) : '';
		$group_proc3 = $request->has_param('group_proc3') ? sanitize_text_field($request->get_param('group_proc3')) : '';
		$group_proc4_label = $request->has_param('group_proc4_label') ? sanitize_text_field($request->get_param('group_proc4_label')) : '';
		$group_proc4 = $request->has_param('group_proc4') ? sanitize_text_field($request->get_param('group_proc4')) : '';
		$group_zalo = $request->has_param('group_zalo') ? sanitize_text_field($request->get_param('group_zalo')) : '';
		$group_phone = $request->has_param('group_phone') ? sanitize_text_field($request->get_param('group_phone')) : '';
		$group_url = $request->has_param('group_url') ? sanitize_text_field($request->get_param('group_url')) : '';

		$new_group_data = [
			'content' => $group_content,
			'proc1_label' => $group_proc1_label,
			'proc1' => $group_proc1,
			'proc2_label' => $group_proc2_label,
			'proc2' => $group_proc2,
			'proc3_label' => $group_proc3_label,
			'proc3' => $group_proc3,
			'proc4_label' => $group_proc4_label,
			'proc4' => $group_proc4,
			'phone' => $group_phone,
			'zalo' => $group_zalo,
			'url' => $group_url,
		];

		$this->set_data($group, $new_group_data);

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
		$group = $request->get_param('group');

		$group_post = get_post($group);

		if (!$group_post || $group_post->post_type !== 'group') {
			return new WP_Error(
				'rest_group_not_found',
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
		
		
		$default = $this->get_default_data($group);

		$group_data = $this->get_data($group);

		$response['zalo'] = ($group_data['zalo'])?'<a class="btn btn-sm btn-danger btn-shadow fw-bold ms-1" href="'.esc_url($group_data['zalo']).'" target="_blank">Zalo</a>':'';
		$response['zalo'] .= ($default['zalo'])?'<a class="btn btn-sm btn-primary btn-shadow fw-bold ms-1" href="'.esc_url($default['zalo']).'" target="_blank">Zalo</a>':'';
		
		$response['proc1'] = (isset($group_data['proc1']) && $group_data['proc1']!='')?'<div class="bg-danger" title="'.esc_attr($group_data['proc1_label']).'">'.esc_html(date('d/m', strtotime($group_data['proc1']))).'</div>':'';
		$response['proc2'] = (isset($group_data['proc2']) && $group_data['proc2']!='')?'<div class="bg-danger" title="'.esc_attr($group_data['proc2_label']).'">'.esc_html(date('d/m', strtotime($group_data['proc2']))).'</div>':'';
		$response['proc3'] = (isset($group_data['proc3']) && $group_data['proc3']!='')?'<div class="bg-danger" title="'.esc_attr($group_data['proc3_label']).'">'.esc_html(date('d/m', strtotime($group_data['proc3']))).'</div>':'';
		$response['proc4'] = (isset($group_data['proc4']) && $group_data['proc4']!='')?'<div class="bg-danger" title="'.esc_attr($group_data['proc4_label']).'">'.esc_html(date('d/m', strtotime($group_data['proc4']))).'</div>':'';

		ob_start();
		
		if($group_data['content']!='') {
			$content = '<div class="copy-text">'.wp_format_content($group_data['content']).'</div><div class="text-end mb-3"><a class="zalo-copy btn btn-sm btn-primary" href="#">Copy</a></div>';
			?>
			<button type="button" class="btn-shadow btn btn-sm btn-danger fw-bold me-1" data-bs-toggle="popover" data-bs-title="Nội dung áp dụng" data-bs-content="<?=esc_attr($content)?>" data-bs-html="true" data-bs-sanitize="false">ÁP DỤNG</button>
			<?php
		}

		$response['content'] = ob_get_clean();

		ob_start();
		?>
		<div class="group-title pt-3 mb-2 fs-5 text-green text-uppercase">
			<?php echo esc_html(get_the_title( $group )); ?>
		</div>
		
		<?php
		if($default['note']) {
		?>
		<div class="group-note mt-2 d-flex justify-content-center">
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
		if($group_data['phone']) {
		?>
		<div class="group-phone mt-2 d-flex justify-content-center">
		<?php
			$phone_number = sanitize_phone_number($group_data['phone']);
			if($phone_number!='') { ?>
			<div class="btn-group btn-group-sm m-1">
				<span class="btn btn-danger user-select active"><?php echo esc_html($group_data['phone']); ?></span>
				<a class="btn btn-warning d-flex align-items-center" href="<?=esc_url(zalo_chat_url($phone_number))?>" target="_blank">Zalo</a>
			</div>
			<?php } ?>
		</div>
		<?php
		}
		?>

		<div class="d-flex flex-wrap justify-content-center group-urls mt-2">
			<?php
			if($group_data['url']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($group_data['url'])?>" target="_blank">Link dữ liệu</a>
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
		$group = $request->get_param('group');

		$group_post = get_post($group);

		if (!$group_post || $group_post->post_type !== 'group') {
			return new WP_Error(
				'rest_group_not_found',
				'Phần tử không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		$group_data = $this->get_data($group);
		
		ob_start();
		?>
		<form id="frm-edit-group" method="POST" action="">
			<input type="hidden" id="group" name="group" value="<?=$group?>">
			<div class="row">
				<div class="col-lg-7">
					<div class="h-100">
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
							wp_editor( $group_data['content'], 'group_content', $settings);
							?>
							<input type="hidden" id="group_content_settings" value="<?=esc_attr(json_encode($settings))?>">
						</div>
					</div>
				</div>
				<div class="col-lg-5">
					<div class="h-100">
						<div class="sticky-top">
							<div class="mb-3">
								<input class="form-control mb-2" type="text" value="<?php echo ($group_data['proc1_label']!='')?esc_html($group_data['proc1_label']):''; ?>" name="group_proc1_label" id="group_proc1_label" placeholder="Ghi chú ngày 1">
								<input class="form-control" type="date" value="<?php echo ($group_data['proc1']!='')?esc_html(date('Y-m-d', strtotime($group_data['proc1']))):''; ?>" name="group_proc1" id="group_proc1">
							</div>
							<div class="mb-3">
								<input class="form-control mb-2" type="text" value="<?php echo ($group_data['proc2_label']!='')?esc_html($group_data['proc2_label']):''; ?>" name="group_proc2_label" id="group_proc2_label" placeholder="Ghi chú ngày 2">
								<input class="form-control" type="date" value="<?php echo ($group_data['proc2']!='')?esc_html(date('Y-m-d', strtotime($group_data['proc2']))):''; ?>" name="group_proc2" id="group_proc2">
							</div>
							<div class="mb-3">
								<input class="form-control mb-2" type="text" value="<?php echo ($group_data['proc3_label']!='')?esc_html($group_data['proc3_label']):''; ?>" name="group_proc3_label" id="group_proc3_label" placeholder="Ghi chú ngày 3">
								<input class="form-control" type="date" value="<?php echo ($group_data['proc3']!='')?esc_html(date('Y-m-d', strtotime($group_data['proc3']))):''; ?>" name="group_proc3" id="group_proc3">
							</div>
							<div class="mb-3">
								<input class="form-control mb-2" type="text" value="<?php echo ($group_data['proc4_label']!='')?esc_html($group_data['proc4_label']):''; ?>" name="group_proc4_label" id="group_proc4_label" placeholder="Ghi chú ngày 4">
								<input class="form-control" type="date" value="<?php echo ($group_data['proc4']!='')?esc_html(date('Y-m-d', strtotime($group_data['proc4']))):''; ?>" name="group_proc4" id="group_proc4">
							</div>
							<div class="mb-3">
								Số điện thoại
								<input type="text" id="group_phone" name="group_phone" class="form-control" value="<?php echo esc_attr($group_data['phone']); ?>">
							</div>
							<div class="mb-3">
								Link nhóm zalo
								<input type="text" id="group_zalo" name="group_zalo" class="form-control" value="<?php echo esc_attr($group_data['zalo']); ?>">
							</div>
							<div class="mb-3">
								Link dữ liệu
								<input type="text" id="group_url" name="group_url" class="form-control" value="<?php echo esc_attr($group_data['url']); ?>">
							</div>
						</div>
					</div>
				</div>
			</div>
			<div id="edit-group-response" class="text-center"></div>
			<div class="mb-3">
				<button type="submit" class="btn btn-lg btn-danger text-uppercase fw-bold text-yellow text-nowrap d-block w-100" id="edit-group-submit">Lưu lại</button>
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
		if (current_user_can('manage_options') || current_user_can('edit_groups')) {
			return true;
		}

		// 6. Trả về mã lỗi 403 chuẩn RESTful
		return new WP_Error('rest_cannot_edit', 'Không có quyền!', array('status' => 403));
	}

	public function get_default_data($group) {
		return [
			'content' => fw_get_db_post_option($group, 'group_content'),
			'content_voice' => fw_get_db_post_option($group, 'group_content_voice'),
			'url' => fw_get_db_post_option($group, 'group_url'),
			'zalo' => fw_get_db_post_option($group, 'group_zalo'),
			'note' => fw_get_db_post_option($group,'group_note'),
			'pcpath' => fw_get_db_post_option($group,'group_pcpath'),
		];
	}

	public function set_data($group, $data) {
		return update_post_meta($group, '_data', $data);
	}

	public function get_data($group) {
		$group_data = get_post_meta($group, '_data', true);
		if(empty($group_data)) $group_data = [];
		$group_data += $this->default;
		return $group_data;
	}

	public function edit_modal() {
		?>
		<div class="modal fade" id="edit-groups" data-bs-backdrop="static" data-bs-focus="false" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="edit-groups-label">
			<div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title" id="edit-groups-label"></h5>
						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
					</div>
					<div class="modal-body"></div>
				</div>
			</div>
		</div>
		<?php
	}
}
