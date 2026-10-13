<?php
/**
 * Module "cservice" (chuyển từ shortcode Unyson [cservice]). Khai báo trong modules/cservice/module.php.
 * Hook, nạp view/asset, in modal: xem inc/modules/class-shortcode-module.php
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class HV_Cservice_Module extends \HomeViet\Modules\Shortcode_Module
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
		'phone2'=>'',
		'phone3'=>'',
		'phone4'=>'',
		'phone5'=>'',
		'note'=>'',
		'zalo'=>'',
		'url'=>'',
		'file1'=>'',
		'file2'=>'',
		'file3'=>'',
		'file4'=>'',
		'file5'=>'',
	];


	public function rest_api_init() {

		register_rest_route('theme-api/v1', '/cservice/edit-form', [
			'methods' => WP_REST_Server::READABLE,
			'callback' => [$this, 'get_edit_form'],
			'permission_callback' => [$this, 'check_permission'],
			'args' => [ // làm sạch tham số
				'cservice' => [
					'required'          => true,
					'validate_callback' => function($param) {
						return is_numeric($param);
					},
					'sanitize_callback' => 'absint',
				]
			]
		]);

		register_rest_route('theme-api/v1', '/cservice/get-info', [
			'methods' => WP_REST_Server::READABLE,
			'callback' => [$this, 'get_info'],
			'permission_callback' => [$this, 'check_permission'],
			'args' => [ // làm sạch tham số
				'cservice' => [
					'required'          => true,
					'validate_callback' => function($param) {
						return is_numeric($param);
					},
					'sanitize_callback' => 'absint',
				]
			]
		]);

		register_rest_route('theme-api/v1', '/cservice/update', [
			'methods' => WP_REST_Server::CREATABLE,
			'callback' => [$this, 'update_cservice'],
			'permission_callback' => [$this, 'check_permission'],
		]);

		register_rest_route('theme-api/v1', '/cservice/toggle-hide', [
			'methods' => WP_REST_Server::CREATABLE,
			'callback' => [$this, 'cservice_toggle_hide'],
			'permission_callback' => [$this, 'check_permission'],
			'args' => [ // làm sạch tham số
				'cservice' => [
					'required'          => true,
					'validate_callback' => function($param) {
						return is_numeric($param);
					},
					'sanitize_callback' => 'absint',
				]
			]
		]);

		register_rest_route('theme-api/v1', '/cservice/toggle', [
			'methods' => WP_REST_Server::CREATABLE,
			'callback' => [$this, 'cservice_toggle'],
			'permission_callback' => [$this, 'check_permission'],
			'args' => [ // làm sạch tham số
				'cservice' => [
					'required'          => true,
					'validate_callback' => function($param) {
						return is_numeric($param);
					},
					'sanitize_callback' => 'absint',
				]
			]
		]);

		register_rest_route('theme-api/v1', '/cservice/sort', [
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

		register_rest_route('theme-api/v1', '/cservice/arrange-item', [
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

		$cservice = get_post( $id );

		if(!($cservice instanceof \WP_Post)) {
			return new WP_Error(
				'rest_cservice_incorrect',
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

	public function cservice_toggle(\WP_REST_Request $request) {
		$cservice = $request->get_param('cservice');

		$cservice_post = get_post($cservice);

		if (!$cservice_post || $cservice_post->post_type !== 'cservice') {
			return new WP_Error(
				'rest_cservice_not_found',
				'Phần tử không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		$response = 0;
	
		$cservice_removed = get_post_meta( $cservice, '_cservice_removed', true );

		if($cservice_removed=='yes') {
			$cservice_removed = 'no';
			$response = -1;
		} else {
			$cservice_removed = 'yes';
			$response = 1;
		}

		update_post_meta( $cservice, '_cservice_removed', $cservice_removed );
		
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

	public function cservice_toggle_hide(\WP_REST_Request $request) {
		$cservice = $request->get_param('cservice');

		$cservice_post = get_post($cservice);

		if (!$cservice_post || $cservice_post->post_type !== 'cservice') {
			return new WP_Error(
				'rest_cservice_not_found',
				'Phần tử không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		$response = 0;
		
		$cservice_hide = get_post_meta( $cservice, '_cservice_hide', true );

		if($cservice_hide=='no') {
			$cservice_hide = 'yes';
			$response = 1;
		} else {
			$cservice_hide = 'no';
			$response = -1;
		}

		update_post_meta( $cservice, '_cservice_hide', $cservice_hide );
		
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

	public function update_cservice(\WP_REST_Request $request) {
		$cservice = $request->get_param('cservice');

		$cservice_post = get_post($cservice);

		if (!$cservice_post || $cservice_post->post_type !== 'cservice') {
			return new WP_Error(
				'rest_cservice_not_found',
				'Phần tử không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		$cservice_content = $request->has_param('cservice_content') ? wp_kses_post($request->get_param('cservice_content')) : '';
		$cservice_proc1_label = $request->has_param('cservice_proc1_label') ? sanitize_text_field($request->get_param('cservice_proc1_label')) : '';
		$cservice_proc1 = $request->has_param('cservice_proc1') ? sanitize_text_field($request->get_param('cservice_proc1')) : '';
		$cservice_proc2_label = $request->has_param('cservice_proc2_label') ? sanitize_text_field($request->get_param('cservice_proc2_label')) : '';
		$cservice_proc2 = $request->has_param('cservice_proc2') ? sanitize_text_field($request->get_param('cservice_proc2')) : '';
		$cservice_proc3_label = $request->has_param('cservice_proc3_label') ? sanitize_text_field($request->get_param('cservice_proc3_label')) : '';
		$cservice_proc3 = $request->has_param('cservice_proc3') ? sanitize_text_field($request->get_param('cservice_proc3')) : '';
		$cservice_proc4_label = $request->has_param('cservice_proc4_label') ? sanitize_text_field($request->get_param('cservice_proc4_label')) : '';
		$cservice_proc4 = $request->has_param('cservice_proc4') ? sanitize_text_field($request->get_param('cservice_proc4')) : '';
		$cservice_phone = $request->has_param('cservice_phone') ? sanitize_text_field($request->get_param('cservice_phone')) : '';
		$cservice_phone2 = $request->has_param('cservice_phone2') ? sanitize_text_field($request->get_param('cservice_phone2')) : '';
		$cservice_phone3 = $request->has_param('cservice_phone3') ? sanitize_text_field($request->get_param('cservice_phone3')) : '';
		$cservice_phone4 = $request->has_param('cservice_phone4') ? sanitize_text_field($request->get_param('cservice_phone4')) : '';
		$cservice_phone5 = $request->has_param('cservice_phone5') ? sanitize_text_field($request->get_param('cservice_phone5')) : '';
		$cservice_note = $request->has_param('cservice_note') ? sanitize_text_field($request->get_param('cservice_note')) : '';
		$cservice_zalo = $request->has_param('cservice_zalo') ? sanitize_text_field($request->get_param('cservice_zalo')) : '';
		$cservice_url = $request->has_param('cservice_url') ? sanitize_text_field($request->get_param('cservice_url')) : '';
		$cservice_file1 = $request->has_param('cservice_file1') ? absint($request->get_param('cservice_file1')) : '';
		$cservice_file2 = $request->has_param('cservice_file2') ? absint($request->get_param('cservice_file2')) : '';
		$cservice_file3 = $request->has_param('cservice_file3') ? absint($request->get_param('cservice_file3')) : '';
		$cservice_file4 = $request->has_param('cservice_file4') ? absint($request->get_param('cservice_file4')) : '';
		$cservice_file5 = $request->has_param('cservice_file5') ? absint($request->get_param('cservice_file5')) : '';

		$new_cservice_data = [
			'content' => $cservice_content,
			'proc1_label' => $cservice_proc1_label,
			'proc1' => $cservice_proc1,
			'proc2_label' => $cservice_proc2_label,
			'proc2' => $cservice_proc2,
			'proc3_label' => $cservice_proc3_label,
			'proc3' => $cservice_proc3,
			'proc4_label' => $cservice_proc4_label,
			'proc4' => $cservice_proc4,
			'phone' => $cservice_phone,
			'phone2' => $cservice_phone2,
			'phone3' => $cservice_phone3,
			'phone4' => $cservice_phone4,
			'phone5' => $cservice_phone5,
			'note' => $cservice_note,
			'zalo' => $cservice_zalo,
			'url' => $cservice_url,
			'file1' => $cservice_file1,
			'file2' => $cservice_file2,
			'file3' => $cservice_file3,
			'file4' => $cservice_file4,
			'file5' => $cservice_file5,
		];

		$this->set_data($cservice, $new_cservice_data);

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
		$cservice = $request->get_param('cservice');

		$cservice_post = get_post($cservice);

		if (!$cservice_post || $cservice_post->post_type !== 'cservice') {
			return new WP_Error(
				'rest_cservice_not_found',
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
		

		$default_data = $this->get_default_data($cservice);

		$cservice_data = $this->get_data($cservice);

		$response['zalo'] = ($cservice_data['zalo'])?'<a class="btn btn-sm btn-danger btn-shadow fw-bold ms-1" href="'.esc_url($cservice_data['zalo']).'" target="_blank">Zalo</a>':'';
		$response['zalo'] .= ($default_data['zalo'])?'<a class="btn btn-sm btn-primary btn-shadow fw-bold ms-1" href="'.esc_url($default_data['zalo']).'" target="_blank">Zalo</a>':'';
		
		$response['proc1'] = ($cservice_data['proc1']!='')?'<div class="bg-danger" title="'.esc_attr($cservice_data['proc1_label']).'">'.esc_html(date('d/m', strtotime($cservice_data['proc1']))).'</div>':'';
		$response['proc2'] = ($cservice_data['proc2']!='')?'<div class="bg-danger" title="'.esc_attr($cservice_data['proc2_label']).'">'.esc_html(date('d/m', strtotime($cservice_data['proc2']))).'</div>':'';
		$response['proc3'] = ($cservice_data['proc3']!='')?'<div class="bg-danger" title="'.esc_attr($cservice_data['proc3_label']).'">'.esc_html(date('d/m', strtotime($cservice_data['proc3']))).'</div>':'';
		$response['proc4'] = ($cservice_data['proc4']!='')?'<div class="bg-danger" title="'.esc_attr($cservice_data['proc4_label']).'">'.esc_html(date('d/m', strtotime($cservice_data['proc4']))).'</div>':'';

		ob_start();
		
		if($cservice_data['content']!='') {
			$content = '<div class="copy-text">'.wp_format_content($cservice_data['content']).'</div><div class="text-end mb-3"><a class="zalo-copy btn btn-sm btn-primary" href="#">Copy</a></div>';
			?>
			<button type="button" class="btn-shadow btn btn-sm btn-danger fw-bold me-1" data-bs-toggle="popover" data-bs-title="Nội dung áp dụng" data-bs-content="<?=esc_attr($content)?>" data-bs-html="true" data-bs-sanitize="false">ÁP DỤNG</button>
			<?php
		}

		$response['content'] = ob_get_clean();

		ob_start();
		?>
		<div class="cservice-title pt-3 mb-2 fs-5 text-green text-uppercase">
			<?php echo esc_html(get_the_title( $cservice )); ?>
		</div>

		<?php
		
		if($default_data['phone']) {
			$phone_number_2 = sanitize_phone_number($default_data['phone']);
			?>
			<div class="cservice-phone mb-1 d-flex justify-content-center align-items-center flex-wrap">
				<span class="text-yellow fw-bold"><?php echo esc_html($default_data['phone']); ?></span>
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

		if($cservice_data['phone']) {
			$phone_number_2 = sanitize_phone_number($cservice_data['phone']);
			?>
			<div class="cservice-phone mb-1 d-flex justify-content-center align-items-center flex-wrap">
				<span class="text-red fw-bold"><?php echo esc_html($cservice_data['phone']); ?></span>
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

		if($cservice_data['phone2']) {
			$phone_number_2 = sanitize_phone_number($cservice_data['phone2']);
			?>
			<div class="cservice-phone mb-1 d-flex justify-content-center align-items-center flex-wrap">
				<span class="text-red fw-bold"><?php echo esc_html($cservice_data['phone2']); ?></span>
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

		if($cservice_data['phone3']) {
			$phone_number_2 = sanitize_phone_number($cservice_data['phone3']);
			?>
			<div class="cservice-phone mb-1 d-flex justify-content-center align-items-center flex-wrap">
				<span class="text-red fw-bold"><?php echo esc_html($cservice_data['phone3']); ?></span>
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

		if($cservice_data['phone4']) {
			$phone_number_2 = sanitize_phone_number($cservice_data['phone4']);
			?>
			<div class="cservice-phone mb-1 d-flex justify-content-center align-items-center flex-wrap">
				<span class="text-red fw-bold"><?php echo esc_html($cservice_data['phone4']); ?></span>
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

		if($cservice_data['phone5']) {
			$phone_number_2 = sanitize_phone_number($cservice_data['phone5']);
			?>
			<div class="cservice-phone mb-1 d-flex justify-content-center align-items-center flex-wrap">
				<span class="text-red fw-bold"><?php echo esc_html($cservice_data['phone5']); ?></span>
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
		
		if($default_data['note']) {
		?>
		<div class="cservice-note mt-2">
			<div class="text-yellow fw-bold"><?php echo esc_html($default_data['note']); ?></div>
		</div>
		<?php
		}

		if($cservice_data['note']) {
		?>
		<div class="cservice-note mt-2">
			<div class="text-red fw-bold"><?php echo esc_html($cservice_data['note']); ?></div>
		</div>
		<?php
		}

		if($default_files) { ?>
		<div class="d-flex flex-wrap justify-content-center cservice-files mt-2">
			<?php
			if(isset($default_files['file1'])) {
				$file_url = wp_get_attachment_url($default_files['file1']['attachment_id']);
				?>
				<a class="btn btn-sm btn-primary my-1 mx-1" href="<?=esc_url($file_url)?>" target="_blank">File 1</a>
				<?php
			}
			if(isset($default_files['file2'])) {
				$file_url = wp_get_attachment_url($default_files['file2']['attachment_id']);
				?>
				<a class="btn btn-sm btn-primary my-1 mx-1" href="<?=esc_url($file_url)?>" target="_blank">File 2</a>
				<?php
			}
			if(isset($default_files['file3'])) {
				$file_url = wp_get_attachment_url($default_files['file3']['attachment_id']);
				?>
				<a class="btn btn-sm btn-primary my-1 mx-1" href="<?=esc_url($file_url)?>" target="_blank">File 3</a>
				<?php
			}
			if(isset($default_files['file4'])) {
				$file_url = wp_get_attachment_url($default_files['file4']['attachment_id']);
				?>
				<a class="btn btn-sm btn-primary my-1 mx-1" href="<?=esc_url($file_url)?>" target="_blank">File 4</a>
				<?php
			}
			if(isset($default_files['file5'])) {
				$file_url = wp_get_attachment_url($default_files['file5']['attachment_id']);
				?>
				<a class="btn btn-sm btn-primary my-1 mx-1" href="<?=esc_url($file_url)?>" target="_blank">File 5</a>
				<?php
			}
			?>
		</div>
		<?php } ?>

		<?php if($cservice_data['file1'] || $cservice_data['file2'] || $cservice_data['file3'] || $cservice_data['file4'] || $cservice_data['file5']) { ?>
		<div class="d-flex flex-wrap justify-content-center cservice-files mt-2">
			<?php
			if($cservice_data['file1']) {
				$file_url = wp_get_attachment_url($cservice_data['file1']);
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($file_url)?>" target="_blank">File 1</a>
				<?php
			}
			if($cservice_data['file2']) {
				$file_url = wp_get_attachment_url($cservice_data['file2']);
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($file_url)?>" target="_blank">File 2</a>
				<?php
			}
			if($cservice_data['file3']) {
				$file_url = wp_get_attachment_url($cservice_data['file3']);
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($file_url)?>" target="_blank">File 3</a>
				<?php
			}
			if($cservice_data['file4']) {
				$file_url = wp_get_attachment_url($cservice_data['file4']);
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($file_url)?>" target="_blank">File 4</a>
				<?php
			}
			if($cservice_data['file5']) {
				$file_url = wp_get_attachment_url($cservice_data['file5']);
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($file_url)?>" target="_blank">File 5</a>
				<?php
			}
			?>
		</div>
		<?php } ?>

		<div class="d-flex flex-wrap justify-content-center cservice-urls mb-2">
			<?php
			if($cservice_data['url']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($cservice_data['url'])?>" target="_blank">Link dữ liệu</a>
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
		$cservice = $request->get_param('cservice');

		$cservice_post = get_post($cservice);

		if (!$cservice_post || $cservice_post->post_type !== 'cservice') {
			return new WP_Error(
				'rest_cservice_not_found',
				'Phần tử không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		$cservice_data = $this->get_data($cservice);
		
		ob_start();
		?>
		<form id="frm-edit-cservice" method="POST" action="">
			<input type="hidden" id="cservice" name="cservice" value="<?=$cservice?>">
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
								'editor_height' => '600',
								'tinymce'       => [
									'toolbar1' => 'bold,italic,underline,alignleft,aligncenter,alignright,alignjustify,link,unlink,bullist,numlist,undo,redo,fullscreen',
									'toolbar2' => 'fontsizeselect,forecolor,pastetext,removeformat,charmap',
									'content_style' => 'body { font-family: Arial, Helvetica, sans-serif; font-size: 16px; }',
									'fontsize_formats' => "8px 10px 12px 14px 16px 18px 20px 22px 24px 26px 28px 30px 32px 34px 36px 38px 40px 48px"
								]
							];
							wp_editor( $cservice_data['content'], 'cservice_content', $settings);
							?>
							<input type="hidden" id="cservice_content_settings" value="<?=esc_attr(json_encode($settings))?>">
						</div>
					</div>
				</div>
				<div class="col-lg-5 pb-3">
					<div class="h-100">
						<div class="sticky-top">
							<div class="mb-3">
								<input class="form-control mb-2" type="text" value="<?php echo ($cservice_data['proc1_label']!='')?esc_html($cservice_data['proc1_label']):''; ?>" name="cservice_proc1_label" id="cservice_proc1_label" placeholder="Ghi chú ngày 1">
								<input class="form-control" type="date" value="<?php echo ($cservice_data['proc1']!='')?esc_html(date('Y-m-d', strtotime($cservice_data['proc1']))):''; ?>" name="cservice_proc1" id="cservice_proc1">
							</div>
							<div class="mb-3">
								<input class="form-control mb-2" type="text" value="<?php echo ($cservice_data['proc2_label']!='')?esc_html($cservice_data['proc2_label']):''; ?>" name="cservice_proc2_label" id="cservice_proc2_label" placeholder="Ghi chú ngày 2">
								<input class="form-control" type="date" value="<?php echo ($cservice_data['proc2']!='')?esc_html(date('Y-m-d', strtotime($cservice_data['proc2']))):''; ?>" name="cservice_proc2" id="cservice_proc2">
							</div>
							<div class="mb-3">
								<input class="form-control mb-2" type="text" value="<?php echo ($cservice_data['proc3_label']!='')?esc_html($cservice_data['proc3_label']):''; ?>" name="cservice_proc3_label" id="cservice_proc3_label" placeholder="Ghi chú ngày 3">
								<input class="form-control" type="date" value="<?php echo ($cservice_data['proc3']!='')?esc_html(date('Y-m-d', strtotime($cservice_data['proc3']))):''; ?>" name="cservice_proc3" id="cservice_proc3">
							</div>
							<div class="mb-3">
								<input class="form-control mb-2" type="text" value="<?php echo ($cservice_data['proc4_label']!='')?esc_html($cservice_data['proc4_label']):''; ?>" name="cservice_proc4_label" id="cservice_proc4_label" placeholder="Ghi chú ngày 4">
								<input class="form-control" type="date" value="<?php echo ($cservice_data['proc4']!='')?esc_html(date('Y-m-d', strtotime($cservice_data['proc4']))):''; ?>" name="cservice_proc4" id="cservice_proc4">
							</div>
							<div class="mb-3">
								Tên - Số điện thoại 1
								<input type="text" id="cservice_phone" name="cservice_phone" class="form-control" value="<?php echo esc_attr($cservice_data['phone']); ?>">
							</div>
							<div class="mb-3">
								Tên - Số điện thoại 2
								<input type="text" id="cservice_phone2" name="cservice_phone2" class="form-control" value="<?php echo esc_attr($cservice_data['phone2']); ?>">
							</div>
							<div class="mb-3">
								Tên - Số điện thoại 3
								<input type="text" id="cservice_phone3" name="cservice_phone3" class="form-control" value="<?php echo esc_attr($cservice_data['phone3']); ?>">
							</div>
							<div class="mb-3">
								Tên - Số điện thoại 4
								<input type="text" id="cservice_phone4" name="cservice_phone4" class="form-control" value="<?php echo esc_attr($cservice_data['phone4']); ?>">
							</div>
							<div class="mb-3">
								Tên - Số điện thoại 5
								<input type="text" id="cservice_phone5" name="cservice_phone5" class="form-control" value="<?php echo esc_attr($cservice_data['phone5']); ?>">
							</div>
							<div class="mb-3">
								Người kết nối
								<input type="text" id="cservice_note" name="cservice_note" class="form-control" value="<?php echo esc_attr($cservice_data['note']); ?>">
							</div>
							<div class="mb-3">
								Link nhóm zalo
								<input type="text" id="cservice_zalo" name="cservice_zalo" class="form-control" value="<?php echo esc_attr($cservice_data['zalo']); ?>">
							</div>
							<div class="mb-3">
								Link dữ liệu
								<input type="text" id="cservice_url" name="cservice_url" class="form-control" value="<?php echo esc_attr($cservice_data['url']); ?>">
							</div>
			
							<div class="mb-3">
								File 1
								<div class="cservice-file-upload-wrap d-flex border p-1">
									<input type="hidden" class="cservice_file" name="cservice_file1" value="<?php echo ($cservice_data['file1'])?absint($cservice_data['file1']):''; ?>">
									<div class="flex-grow-1 file_preview">
										<div class="d-flex align-items-start flex-wrap">
											<span class="filename">
											<?php
											if($cservice_data['file1']) {
												echo esc_html(basename(wp_get_attachment_url($cservice_data['file1'])));
											}
											?>
											</span>
											<a href="#" class="fileremove text-red ms-2<?php echo ($cservice_data['file1'])?'':' hide'; ?>"><span class="dashicons dashicons-dismiss"></span></a>
										</div>
									</div>
									<div class=""><button type="button" class="btn btn-sm btn-danger cservice_file_upload_button text-nowrap">Tải lên</button></div>
								</div>
								
							</div>
							<div class="mb-3">
								File 2
								<div class="cservice-file-upload-wrap d-flex border p-1">
									<input type="hidden" class="cservice_file" name="cservice_file2" value="<?php echo ($cservice_data['file2'])?absint($cservice_data['file2']):''; ?>">
									<div class="flex-grow-1 file_preview">
										<div class="d-flex align-items-start flex-wrap">
											<span class="filename">
											<?php
											if($cservice_data['file2']) {
												echo esc_html(basename(wp_get_attachment_url($cservice_data['file2'])));
											}
											?>
											</span>
											<a href="#" class="fileremove text-red ms-2<?php echo ($cservice_data['file2'])?'':' hide'; ?>"><span class="dashicons dashicons-dismiss"></span></a>
										</div>
									</div>
									<div class=""><button type="button" class="btn btn-sm btn-danger cservice_file_upload_button text-nowrap">Tải lên</button></div>
								</div>
								
							</div>
							<div class="mb-3">
								File 3
								<div class="cservice-file-upload-wrap d-flex border p-1">
									<input type="hidden" class="cservice_file" name="cservice_file3" value="<?php echo ($cservice_data['file3'])?absint($cservice_data['file3']):''; ?>">
									<div class="flex-grow-1 file_preview">
										<div class="d-flex align-items-start flex-wrap">
											<span class="filename">
											<?php
											if($cservice_data['file3']) {
												echo esc_html(basename(wp_get_attachment_url($cservice_data['file3'])));
											}
											?>
											</span>
											<a href="#" class="fileremove text-red ms-2<?php echo ($cservice_data['file3'])?'':' hide'; ?>"><span class="dashicons dashicons-dismiss"></span></a>
										</div>
									</div>
									<div class=""><button type="button" class="btn btn-sm btn-danger cservice_file_upload_button text-nowrap">Tải lên</button></div>
								</div>
								
							</div>
							<div class="mb-3">
								File 4
								<div class="cservice-file-upload-wrap d-flex border p-1">
									<input type="hidden" class="cservice_file" name="cservice_file4" value="<?php echo ($cservice_data['file4'])?absint($cservice_data['file4']):''; ?>">
									<div class="flex-grow-1 file_preview">
										<div class="d-flex align-items-start flex-wrap">
											<span class="filename">
											<?php
											if($cservice_data['file4']) {
												echo esc_html(basename(wp_get_attachment_url($cservice_data['file4'])));
											}
											?>
											</span>
											<a href="#" class="fileremove text-red ms-2<?php echo ($cservice_data['file4'])?'':' hide'; ?>"><span class="dashicons dashicons-dismiss"></span></a>
										</div>
									</div>
									<div class=""><button type="button" class="btn btn-sm btn-danger cservice_file_upload_button text-nowrap">Tải lên</button></div>
								</div>
								
							</div>
							<div class="mb-3">
								File 5
								<div class="cservice-file-upload-wrap d-flex border p-1">
									<input type="hidden" class="cservice_file" name="cservice_file5" value="<?php echo ($cservice_data['file5'])?absint($cservice_data['file5']):''; ?>">
									<div class="flex-grow-1 file_preview">
										<div class="d-flex align-items-start flex-wrap">
											<span class="filename">
											<?php
											if($cservice_data['file5']) {
												echo esc_html(basename(wp_get_attachment_url($cservice_data['file5'])));
											}
											?>
											</span>
											<a href="#" class="fileremove text-red ms-2<?php echo ($cservice_data['file5'])?'':' hide'; ?>"><span class="dashicons dashicons-dismiss"></span></a>
										</div>
									</div>
									<div class=""><button type="button" class="btn btn-sm btn-danger cservice_file_upload_button text-nowrap">Tải lên</button></div>
								</div>
								
							</div>
						</div>
					</div>
				</div>
			</div>
			<div id="edit-cservice-response" class="text-center"></div>
			<div class="mb-3">
				<button type="submit" class="btn btn-lg btn-danger text-uppercase fw-bold text-yellow text-nowrap d-block w-100" id="edit-cservice-submit">Lưu lại</button>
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
		if (current_user_can('manage_options') || current_user_can('edit_cservices')) {
			return true;
		}

		// 6. Trả về mã lỗi 403 chuẩn RESTful
		return new WP_Error('rest_cannot_edit', 'Không có quyền!', array('status' => 403));
	}

	public function get_default_data($cservice) {
		return [
			'content' => fw_get_db_post_option($cservice, 'cservice_content'),
			'content_voice' => fw_get_db_post_option($cservice, 'cservice_content_voice'),
			'phone' => fw_get_db_post_option($cservice, 'cservice_phone'),
			'zalo' => fw_get_db_post_option($cservice, 'cservice_zalo'),
			'note' => fw_get_db_post_option($cservice,'cservice_note'),
			'url' => fw_get_db_post_option($cservice,'cservice_url'),
			'pcpath' => fw_get_db_post_option($cservice,'cservice_pcpath'),
			'slides' => fw_get_db_post_option($cservice,'cservice_slides'),
			'file1' => fw_get_db_post_option($cservice,'cservice_file1'),
			'file2' => fw_get_db_post_option($cservice,'cservice_file2'),
			'file3' => fw_get_db_post_option($cservice,'cservice_file3'),
			'file4' => fw_get_db_post_option($cservice,'cservice_file4'),
			'file5' => fw_get_db_post_option($cservice,'cservice_file5'),
		];
	}

	public function set_data($cservice, $data) {
		return update_post_meta($cservice, '_data', $data);
	}

	public function get_data($cservice) {
		$cservice_data = get_post_meta($cservice, '_data', true);
		if(empty($cservice_data)) $cservice_data = [];
		$cservice_data += $this->default;
		return $cservice_data;
	}

	public function edit_modal() {
		?>
		<div class="modal fade" id="edit-cservices" data-bs-backdrop="static" data-bs-focus="false" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="edit-cservices-label">
			<div class="modal-dialog modal-xl modal-dialog-scrollable">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title" id="edit-cservices-label"></h5>
						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
					</div>
					<div class="modal-body"></div>
				</div>
			</div>
		</div>
		<?php
	}
}
