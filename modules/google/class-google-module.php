<?php
/**
 * Module "google" (chuyển từ shortcode Unyson [google]). Khai báo trong modules/google/module.php.
 * Hook, nạp view/asset, in modal: xem inc/modules/class-shortcode-module.php
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class HV_Google_Module extends \HomeViet\Modules\Shortcode_Module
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
		'url'=>'',
		'file1'=>'',
		'file2'=>'',
		'file3'=>'',
		'file4'=>'',
		'file5'=>'',
	];


	public function rest_api_init() {
		register_rest_route('theme-api/v1', '/google/edit-form', [
			'methods' => WP_REST_Server::READABLE,
			'callback' => [$this, 'get_edit_form'],
			'permission_callback' => [$this, 'check_permission'],
			'args' => [ // làm sạch tham số
				'google' => [
					'required'          => true,
					'validate_callback' => function($param) {
						return is_numeric($param);
					},
					'sanitize_callback' => 'absint',
				]
			]
		]);

		register_rest_route('theme-api/v1', '/google/get-info', [
			'methods' => WP_REST_Server::READABLE,
			'callback' => [$this, 'get_info'],
			'permission_callback' => [$this, 'check_permission'],
			'args' => [ // làm sạch tham số
				'google' => [
					'required'          => true,
					'validate_callback' => function($param) {
						return is_numeric($param);
					},
					'sanitize_callback' => 'absint',
				]
			]
		]);

		register_rest_route('theme-api/v1', '/google/update', [
			'methods' => WP_REST_Server::CREATABLE,
			'callback' => [$this, 'update_google'],
			'permission_callback' => [$this, 'check_permission'],
		]);

		register_rest_route('theme-api/v1', '/google/toggle-hide', [
			'methods' => WP_REST_Server::CREATABLE,
			'callback' => [$this, 'google_toggle_hide'],
			'permission_callback' => [$this, 'check_permission'],
			'args' => [ // làm sạch tham số
				'google' => [
					'required'          => true,
					'validate_callback' => function($param) {
						return is_numeric($param);
					},
					'sanitize_callback' => 'absint',
				]
			]
		]);

		register_rest_route('theme-api/v1', '/google/toggle', [
			'methods' => WP_REST_Server::CREATABLE,
			'callback' => [$this, 'google_toggle'],
			'permission_callback' => [$this, 'check_permission'],
			'args' => [ // làm sạch tham số
				'google' => [
					'required'          => true,
					'validate_callback' => function($param) {
						return is_numeric($param);
					},
					'sanitize_callback' => 'absint',
				]
			]
		]);

		register_rest_route('theme-api/v1', '/google/sort', [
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

		register_rest_route('theme-api/v1', '/google/arrange-item', [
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

		$google = get_post( $id );

		if(!($google instanceof \WP_Post)) {
			return new WP_Error(
				'rest_google_incorrect',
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

	public function google_toggle(\WP_REST_Request $request) {
		$google = $request->get_param('google');

		$google_post = get_post($google);

		if (!$google_post || $google_post->post_type !== 'google') {
			return new WP_Error(
				'rest_google_not_found',
				'Phần tử không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		$response = 0;
		
		$google_removed = get_post_meta( $google, '_google_removed', true );

		if($google_removed=='yes') {
			$google_removed = 'no';
			$response = -1;
		} else {
			$google_removed = 'yes';
			$response = 1;
		}

		update_post_meta( $google, '_google_removed', $google_removed );
		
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

	public function google_toggle_hide(\WP_REST_Request $request) {
		$google = $request->get_param('google');

		$google_post = get_post($google);

		if (!$google_post || $google_post->post_type !== 'google') {
			return new WP_Error(
				'rest_google_not_found',
				'Phần tử không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		$response = 0;
		
		$google_hide = get_post_meta( $google, '_google_hide', true );

		if($google_hide=='no') {
			$google_hide = 'yes';
			$response = 1;
		} else {
			$google_hide = 'no';
			$response = -1;
		}

		update_post_meta( $google, '_google_hide', $google_hide );
		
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

	public function update_google(\WP_REST_Request $request) {
		$google = $request->get_param('google');

		$google_post = get_post($google);

		if (!$google_post || $google_post->post_type !== 'google') {
			return new WP_Error(
				'rest_google_not_found',
				'Phần tử không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		$google_content = $request->has_param('google_content') ? wp_kses_post($request->get_param('google_content')) : '';
		$google_proc1_label = $request->has_param('google_proc1_label') ? sanitize_text_field($request->get_param('google_proc1_label')) : '';
		$google_proc1 = $request->has_param('google_proc1') ? sanitize_text_field($request->get_param('google_proc1')) : '';
		$google_proc2_label = $request->has_param('google_proc2_label') ? sanitize_text_field($request->get_param('google_proc2_label')) : '';
		$google_proc2 = $request->has_param('google_proc2') ? sanitize_text_field($request->get_param('google_proc2')) : '';
		$google_proc3_label = $request->has_param('google_proc3_label') ? sanitize_text_field($request->get_param('google_proc3_label')) : '';
		$google_proc3 = $request->has_param('google_proc3') ? sanitize_text_field($request->get_param('google_proc3')) : '';
		$google_proc4_label = $request->has_param('google_proc4_label') ? sanitize_text_field($request->get_param('google_proc4_label')) : '';
		$google_proc4 = $request->has_param('google_proc4') ? sanitize_text_field($request->get_param('google_proc4')) : '';
		$google_phone = $request->has_param('google_phone') ? sanitize_text_field($request->get_param('google_phone')) : '';
		$google_note = $request->has_param('google_note') ? sanitize_text_field($request->get_param('google_note')) : '';
		$google_zalo = $request->has_param('google_zalo') ? sanitize_text_field($request->get_param('google_zalo')) : '';
		$google_url = $request->has_param('google_url') ? sanitize_text_field($request->get_param('google_url')) : '';
		$google_file1 = $request->has_param('google_file1') ? absint($request->get_param('google_file1')) : '';
		$google_file2 = $request->has_param('google_file2') ? absint($request->get_param('google_file2')) : '';
		$google_file3 = $request->has_param('google_file3') ? absint($request->get_param('google_file3')) : '';
		$google_file4 = $request->has_param('google_file4') ? absint($request->get_param('google_file4')) : '';
		$google_file5 = $request->has_param('google_file5') ? absint($request->get_param('google_file5')) : '';

		$new_google_data = [
			'content' => $google_content,
			'proc1_label' => $google_proc1_label,
			'proc1' => $google_proc1,
			'proc2_label' => $google_proc2_label,
			'proc2' => $google_proc2,
			'proc3_label' => $google_proc3_label,
			'proc3' => $google_proc3,
			'proc4_label' => $google_proc4_label,
			'proc4' => $google_proc4,
			'phone' => $google_phone,
			'note' => $google_note,
			'zalo' => $google_zalo,
			'url' => $google_url,
			'file1' => $google_file1,
			'file2' => $google_file2,
			'file3' => $google_file3,
			'file4' => $google_file4,
			'file5' => $google_file5,
		];

		$this->set_data($google, $new_google_data);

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

		$google = $request->get_param('google');

		$google_post = get_post($google);

		if (!$google_post || $google_post->post_type !== 'google') {
			return new WP_Error(
				'rest_google_not_found',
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
		
		$default = $this->get_default_data($google);

		$default_files = [];

		if($default['file1']) $default_files['file1'] = $default['file1'];
		if($default['file2']) $default_files['file2'] = $default['file2'];
		if($default['file3']) $default_files['file3'] = $default['file3'];
		if($default['file4']) $default_files['file4'] = $default['file4'];
		if($default['file5']) $default_files['file5'] = $default['file5'];

		$google_data = $this->get_data($google);

		$response['zalo'] = ($google_data['zalo'])?'<a class="btn btn-sm btn-danger btn-shadow fw-bold ms-1" href="'.esc_url($google_data['zalo']).'" target="_blank">Zalo</a>':'';
		$response['zalo'] .= ($default['zalo'])?'<a class="btn btn-sm btn-primary btn-shadow fw-bold ms-1" href="'.esc_url($default['zalo']).'" target="_blank">Zalo</a>':'';
		
		$response['proc1'] = (isset($google_data['proc1']) && $google_data['proc1']!='')?'<div class="bg-danger" title="'.esc_attr($google_data['proc1_label']).'">'.esc_html(date('d/m', strtotime($google_data['proc1']))).'</div>':'';
		$response['proc2'] = (isset($google_data['proc2']) && $google_data['proc2']!='')?'<div class="bg-danger" title="'.esc_attr($google_data['proc2_label']).'">'.esc_html(date('d/m', strtotime($google_data['proc2']))).'</div>':'';
		$response['proc3'] = (isset($google_data['proc3']) && $google_data['proc3']!='')?'<div class="bg-danger" title="'.esc_attr($google_data['proc3_label']).'">'.esc_html(date('d/m', strtotime($google_data['proc3']))).'</div>':'';
		$response['proc4'] = (isset($google_data['proc4']) && $google_data['proc4']!='')?'<div class="bg-danger" title="'.esc_attr($google_data['proc4_label']).'">'.esc_html(date('d/m', strtotime($google_data['proc4']))).'</div>':'';

		ob_start();
		
		if($google_data['content']!='') {
			$content = '<div class="copy-text">'.wp_format_content($google_data['content']).'</div><div class="text-end mb-3"><a class="google-copy btn btn-sm btn-primary" href="#">Copy</a></div>';
			?>
			<button type="button" class="btn-shadow btn btn-sm btn-danger fw-bold me-1" data-bs-toggle="popover" data-bs-title="Nội dung áp dụng" data-bs-content="<?=esc_attr($content)?>" data-bs-html="true" data-bs-sanitize="false">ÁP DỤNG</button>
			<?php
		}

		$response['content'] = ob_get_clean();

		ob_start();
		?>
		<div class="google-title pt-3 mb-2 fs-5 text-green text-uppercase">
			<?php echo esc_html(get_the_title( $google )); ?>
		</div>

		<?php
		if($default['phone']) {
			$phone_number_2 = sanitize_phone_number($default['phone']);
			?>
			<div class="google-phone mb-1 d-flex justify-content-center align-items-center flex-wrap">
				<span class="text-yellow fw-bold"><?php echo esc_html($default['phone']); ?></span>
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
		?>

		<?php
		if($google_data['phone']) {
			$phone_number_2 = sanitize_phone_number($google_data['phone']);
			?>
			<div class="google-phone mb-1 d-flex justify-content-center align-items-center flex-wrap">
				<span class="text-red fw-bold"><?php echo esc_html($google_data['phone']); ?></span>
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
		?>

		<?php
		if($default['note']) {
		?>
		<div class="google-note mt-2">
			<div class="text-yellow fw-bold"><?php echo esc_html($default['note']); ?></div>
		</div>
		<?php
		}
		?>

		<?php
		if($google_data['note']) {
		?>
		<div class="google-note mt-2">
			<div class="text-red fw-bold"><?php echo esc_html($google_data['note']); ?></div>
		</div>
		<?php
		}
		?>

		<?php if($default_files) { ?>
		<div class="d-flex flex-wrap justify-content-center google-files mt-2">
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

		<?php if($google_data['file1'] || $google_data['file2'] || $google_data['file3'] || $google_data['file4'] || $google_data['file5']) { ?>
		<div class="d-flex flex-wrap justify-content-center google-files mt-2">
			<?php
			if($google_data['file1']) {
				$file_url = wp_get_attachment_url($google_data['file1']);
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($file_url)?>" target="_blank">File 1</a>
				<?php
			}
			if($google_data['file2']) {
				$file_url = wp_get_attachment_url($google_data['file2']);
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($file_url)?>" target="_blank">File 2</a>
				<?php
			}
			if($google_data['file3']) {
				$file_url = wp_get_attachment_url($google_data['file3']);
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($file_url)?>" target="_blank">File 3</a>
				<?php
			}
			if($google_data['file4']) {
				$file_url = wp_get_attachment_url($google_data['file4']);
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($file_url)?>" target="_blank">File 4</a>
				<?php
			}
			if($google_data['file5']) {
				$file_url = wp_get_attachment_url($google_data['file5']);
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($file_url)?>" target="_blank">File 5</a>
				<?php
			}
			?>
		</div>
		<?php } ?>

		<div class="d-flex flex-wrap justify-content-center google-urls mb-2">
			<?php
			if($google_data['url']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($google_data['url'])?>" target="_blank">Link dữ liệu</a>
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
		$google = $request->get_param('google');

		$google_post = get_post($google);

		if (!$google_post || $google_post->post_type !== 'google') {
			return new WP_Error(
				'rest_google_not_found',
				'Phần tử không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		$google_data = $this->get_data($google);
			
		ob_start();
		?>
		<form id="frm-edit-google" method="POST" action="">
			<input type="hidden" id="google" name="google" value="<?=$google?>">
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
							wp_editor( $google_data['content'], 'google_content', $settings);
							?>
							<input type="hidden" id="google_content_settings" value="<?=esc_attr(json_encode($settings))?>">
						</div>
					</div>
				</div>
				<div class="col-lg-5 pb-3">
					<div class="h-100">
						<div class="sticky-top">
							<div class="mb-3">
								<input class="form-control mb-2" type="text" value="<?php echo ($google_data['proc1_label']!='')?esc_html($google_data['proc1_label']):''; ?>" name="google_proc1_label" id="google_proc1_label" placeholder="Ghi chú ngày 1">
								<input class="form-control" type="date" value="<?php echo ($google_data['proc1']!='')?esc_html(date('Y-m-d', strtotime($google_data['proc1']))):''; ?>" name="google_proc1" id="google_proc1">
							</div>
							<div class="mb-3">
								<input class="form-control mb-2" type="text" value="<?php echo ($google_data['proc2_label']!='')?esc_html($google_data['proc2_label']):''; ?>" name="google_proc2_label" id="google_proc2_label" placeholder="Ghi chú ngày 2">
								<input class="form-control" type="date" value="<?php echo ($google_data['proc2']!='')?esc_html(date('Y-m-d', strtotime($google_data['proc2']))):''; ?>" name="google_proc2" id="google_proc2">
							</div>
							<div class="mb-3">
								<input class="form-control mb-2" type="text" value="<?php echo ($google_data['proc3_label']!='')?esc_html($google_data['proc3_label']):''; ?>" name="google_proc3_label" id="google_proc3_label" placeholder="Ghi chú ngày 3">
								<input class="form-control" type="date" value="<?php echo ($google_data['proc3']!='')?esc_html(date('Y-m-d', strtotime($google_data['proc3']))):''; ?>" name="google_proc3" id="google_proc3">
							</div>
							<div class="mb-3">
								<input class="form-control mb-2" type="text" value="<?php echo ($google_data['proc4_label']!='')?esc_html($google_data['proc4_label']):''; ?>" name="google_proc4_label" id="google_proc4_label" placeholder="Ghi chú ngày 4">
								<input class="form-control" type="date" value="<?php echo ($google_data['proc4']!='')?esc_html(date('Y-m-d', strtotime($google_data['proc4']))):''; ?>" name="google_proc4" id="google_proc4">
							</div>
							<div class="mb-3">
								Số điện thoại
								<input type="text" id="google_phone" name="google_phone" class="form-control" value="<?php echo esc_attr($google_data['phone']); ?>">
							</div>
							<div class="mb-3">
								Ghi chú
								<input type="text" id="google_note" name="google_note" class="form-control" value="<?php echo esc_attr($google_data['note']); ?>">
							</div>
							<div class="mb-3">
								Link nhóm zalo
								<input type="text" id="google_zalo" name="google_zalo" class="form-control" value="<?php echo esc_attr($google_data['zalo']); ?>">
							</div>
							<div class="mb-3">
								Link dữ liệu
								<input type="text" id="google_url" name="google_url" class="form-control" value="<?php echo esc_attr($google_data['url']); ?>">
							</div>
							<div class="mb-3">
								File 1
								<div class="google-file-upload-wrap d-flex border p-1">
									<input type="hidden" class="google_file" name="google_file1" value="<?php echo ($google_data['file1'])?absint($google_data['file1']):''; ?>">
									<div class="flex-grow-1 file_preview">
										<div class="d-flex align-items-start flex-wrap">
											<span class="filename">
											<?php
											if($google_data['file1']) {
												echo esc_html(basename(wp_get_attachment_url($google_data['file1'])));
											}
											?>
											</span>
											<a href="#" class="fileremove text-red ms-2<?php echo ($google_data['file1'])?'':' hide'; ?>"><span class="dashicons dashicons-dismiss"></span></a>
										</div>
									</div>
									<div class=""><button type="button" class="btn btn-sm btn-danger google_file_upload_button text-nowrap">Tải lên</button></div>
								</div>
								
							</div>
							<div class="mb-3">
								File 2
								<div class="google-file-upload-wrap d-flex border p-1">
									<input type="hidden" class="google_file" name="google_file2" value="<?php echo ($google_data['file2'])?absint($google_data['file2']):''; ?>">
									<div class="flex-grow-1 file_preview">
										<div class="d-flex align-items-start flex-wrap">
											<span class="filename">
											<?php
											if($google_data['file2']) {
												echo esc_html(basename(wp_get_attachment_url($google_data['file2'])));
											}
											?>
											</span>
											<a href="#" class="fileremove text-red ms-2<?php echo ($google_data['file2'])?'':' hide'; ?>"><span class="dashicons dashicons-dismiss"></span></a>
										</div>
									</div>
									<div class=""><button type="button" class="btn btn-sm btn-danger google_file_upload_button text-nowrap">Tải lên</button></div>
								</div>
								
							</div>
							<div class="mb-3">
								File 3
								<div class="google-file-upload-wrap d-flex border p-1">
									<input type="hidden" class="google_file" name="google_file3" value="<?php echo ($google_data['file3'])?absint($google_data['file3']):''; ?>">
									<div class="flex-grow-1 file_preview">
										<div class="d-flex align-items-start flex-wrap">
											<span class="filename">
											<?php
											if($google_data['file3']) {
												echo esc_html(basename(wp_get_attachment_url($google_data['file3'])));
											}
											?>
											</span>
											<a href="#" class="fileremove text-red ms-2<?php echo ($google_data['file3'])?'':' hide'; ?>"><span class="dashicons dashicons-dismiss"></span></a>
										</div>
									</div>
									<div class=""><button type="button" class="btn btn-sm btn-danger google_file_upload_button text-nowrap">Tải lên</button></div>
								</div>
								
							</div>
							<div class="mb-3">
								File 4
								<div class="google-file-upload-wrap d-flex border p-1">
									<input type="hidden" class="google_file" name="google_file4" value="<?php echo ($google_data['file4'])?absint($google_data['file4']):''; ?>">
									<div class="flex-grow-1 file_preview">
										<div class="d-flex align-items-start flex-wrap">
											<span class="filename">
											<?php
											if($google_data['file4']) {
												echo esc_html(basename(wp_get_attachment_url($google_data['file4'])));
											}
											?>
											</span>
											<a href="#" class="fileremove text-red ms-2<?php echo ($google_data['file4'])?'':' hide'; ?>"><span class="dashicons dashicons-dismiss"></span></a>
										</div>
									</div>
									<div class=""><button type="button" class="btn btn-sm btn-danger google_file_upload_button text-nowrap">Tải lên</button></div>
								</div>
								
							</div>
							<div class="mb-3">
								File 5
								<div class="google-file-upload-wrap d-flex border p-1">
									<input type="hidden" class="google_file" name="google_file5" value="<?php echo ($google_data['file5'])?absint($google_data['file5']):''; ?>">
									<div class="flex-grow-1 file_preview">
										<div class="d-flex align-items-start flex-wrap">
											<span class="filename">
											<?php
											if($google_data['file5']) {
												echo esc_html(basename(wp_get_attachment_url($google_data['file5'])));
											}
											?>
											</span>
											<a href="#" class="fileremove text-red ms-2<?php echo ($google_data['file5'])?'':' hide'; ?>"><span class="dashicons dashicons-dismiss"></span></a>
										</div>
									</div>
									<div class=""><button type="button" class="btn btn-sm btn-danger google_file_upload_button text-nowrap">Tải lên</button></div>
								</div>
								
							</div>
						</div>
					</div>
				</div>
			</div>
			<div id="edit-google-response" class="text-center"></div>
			<div class="mb-3">
				<button type="submit" class="btn btn-lg btn-danger text-uppercase fw-bold text-yellow text-nowrap d-block w-100" id="edit-google-submit">Lưu lại</button>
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
		if (current_user_can('manage_options') || current_user_can('edit_googles')) {
			return true;
		}

		// 6. Trả về mã lỗi 403 chuẩn RESTful
		return new WP_Error('rest_cannot_edit', 'Không có quyền!', array('status' => 403));
	}

	public function get_default_data($google) {
		return [
			'content' => fw_get_db_post_option($google,'google_content'),
			'content_voice' => fw_get_db_post_option($google,'google_content_voice'),
			'phone' => fw_get_db_post_option($google,'google_phone'),
			'zalo' => fw_get_db_post_option($google,'google_zalo'),
			'note' => fw_get_db_post_option($google,'google_note'),
			'url' => fw_get_db_post_option($google,'google_url'),
			'pcpath' => fw_get_db_post_option($google,'google_pcpath'),
			'file1' => fw_get_db_post_option($google,'google_file1'),
			'file2' => fw_get_db_post_option($google,'google_file2'),
			'file3' => fw_get_db_post_option($google,'google_file3'),
			'file4' => fw_get_db_post_option($google,'google_file4'),
			'file5' => fw_get_db_post_option($google,'google_file5'),
		];
	}

	public function set_data($google, $data) {
		return update_post_meta($google, '_data', $data);
	}

	public function get_data($google) {
		$google_data = get_post_meta($google, '_data', true);
		if(empty($google_data)) $google_data = [];
		$google_data += $this->default;
		return $google_data;
	}

	public function edit_modal() {
		?>
		<div class="modal fade" id="edit-googles" data-bs-backdrop="static" data-bs-focus="false" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="edit-googles-label">
			<div class="modal-dialog modal-xl modal-dialog-scrollable">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title" id="edit-googles-label"></h5>
						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
					</div>
					<div class="modal-body"></div>
				</div>
			</div>
		</div>
		<?php
	}
}
