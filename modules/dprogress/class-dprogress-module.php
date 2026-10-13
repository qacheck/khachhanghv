<?php
/**
 * Module "dprogress" (chuyển từ shortcode Unyson [dprogress]). Khai báo trong modules/dprogress/module.php.
 * Hook, nạp view/asset, in modal: xem inc/modules/class-shortcode-module.php
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class HV_Dprogress_Module extends \HomeViet\Modules\Shortcode_Module
{
	public $default = [
		'required_content'=>'',
		'required_label'=>'',
		'required'=>'',
		'received_label'=>'',
		'received'=>'',
		'completed_label'=>'',
		'completed'=>'',
		'sent_label'=>'',
		'sent'=>'',
		'value'=>'',
		'unit'=>'',
		'zalo'=>'',
		'url'=>'',
		'file1'=>'',
		'file2'=>'',
		'file3'=>'',
		'file4'=>'',
		'file5'=>'',
		'file6'=>'',
		'file7'=>'',
		'file8'=>'',
		'file9'=>'',
		'file10'=>'',
		'file_id'=>'',
	];


	public function rest_api_init() {
		register_rest_route('theme-api/v1', '/dprogress/sort', [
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

		register_rest_route('theme-api/v1', '/dprogress/data', [
			'methods' => WP_REST_Server::READABLE,
			'callback' => [$this, 'fetch_dprogress_data'],
			'permission_callback' => [$this, 'check_permission'],
			'args' => [ // làm sạch tham số
				'id' => [
					'required'          => true,
					'validate_callback' => function($param) {
						return is_numeric($param); // Bắt buộc phải là số
					},
					'sanitize_callback' => 'absint', // Ép kiểu về số nguyên dương
				]
			]
		]);

		register_rest_route('theme-api/v1', '/dprogress/attachment-delete', [
			'methods' => WP_REST_Server::DELETABLE,
			'callback' => [$this, 'attachment_delete'],
			'permission_callback' => [$this, 'check_permission'],
			'args' => [ // làm sạch tham số
				'attachment' => [
					'required'          => true,
					'validate_callback' => function($param) {
						return is_numeric($param); // Bắt buộc phải là số
					},
					'sanitize_callback' => 'absint', // Ép kiểu về số nguyên dương
				]
			]
		]);

		register_rest_route('theme-api/v1', '/dprogress/get_edit_form', [
			'methods' => WP_REST_Server::READABLE,
			'callback' => [$this, 'get_edit_form'],
			'permission_callback' => [$this, 'check_permission'],
			'args' => [ // làm sạch tham số
				'client' => [
					'required'          => true,
					'validate_callback' => function($param) {
						return is_numeric($param); // Bắt buộc phải là số
					},
					'sanitize_callback' => 'absint', // Ép kiểu về số nguyên dương
				],
				'dprogress' => [
					'required'          => true,
					'validate_callback' => function($param) {
						return is_numeric($param); // Bắt buộc phải là số
					},
					'sanitize_callback' => 'absint', // Ép kiểu về số nguyên dương
				]
			]
		]);

		register_rest_route('theme-api/v1', '/dprogress/info', [
			'methods' => WP_REST_Server::CREATABLE,
			'callback' => [$this, 'get_dprogress_info'],
			'permission_callback' => [$this, 'check_permission'],
		]);

		register_rest_route('theme-api/v1', '/dprogress/update', [
			'methods' => WP_REST_Server::CREATABLE,
			'callback' => [$this, 'update_dprogress'],
			'permission_callback' => [$this, 'check_permission'],
		]);

		register_rest_route('theme-api/v1', '/dprogress/check_uploaded_chunks', [
			'methods' => WP_REST_Server::CREATABLE,
			'callback' => [$this, 'check_uploaded_chunks'],
			'permission_callback' => [$this, 'check_permission'],
		]);

		register_rest_route('theme-api/v1', '/dprogress/chunk_upload', [
			'methods' => WP_REST_Server::CREATABLE,
			'callback' => [$this, 'chunk_upload'],
			'permission_callback' => [$this, 'check_permission'],
		]);

		register_rest_route('theme-api/v1', '/dprogress/toggle-hide', [
			'methods' => WP_REST_Server::CREATABLE,
			'callback' => [$this, 'dprogress_toggle_hide'],
			'permission_callback' => [$this, 'check_permission'],
			'args' => [ // làm sạch tham số
				'client' => [
					'required'          => true,
					'validate_callback' => function($param) {
						return is_numeric($param);
					},
					'sanitize_callback' => 'absint',
				],
				'dprogress' => [
					'required'          => true,
					'validate_callback' => function($param) {
						return is_numeric($param);
					},
					'sanitize_callback' => 'absint',
				]
			]
		]);

		register_rest_route('theme-api/v1', '/dprogress/toggle', [
			'methods' => WP_REST_Server::CREATABLE,
			'callback' => [$this, 'dprogress_toggle'],
			'permission_callback' => [$this, 'check_permission'],
			'args' => [ // làm sạch tham số
				'client' => [
					'required'          => true,
					'validate_callback' => function($param) {
						return is_numeric($param);
					},
					'sanitize_callback' => 'absint',
				],
				'dprogress' => [
					'required'          => true,
					'validate_callback' => function($param) {
						return is_numeric($param);
					},
					'sanitize_callback' => 'absint',
				]
			]
		]);

		register_rest_route('theme-api/v1', '/dprogress/arrange-item', [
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

		$dprogress = get_post( $id );

		if(!($dprogress instanceof \WP_Post)) {
			return new WP_Error(
				'rest_dprogress_incorrect',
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
	
	public function dprogress_toggle(\WP_REST_Request $request) {
		$client = $request->get_param('client');
		$dprogress = $request->get_param('dprogress');

		$client_term = get_term_by( 'term_id', $client, 'passwords' );
		$dprogress_post = get_post($dprogress);

		if ($client_term === false) {
			return new WP_Error(
				'rest_client_not_found',
				'Chủ đầu tư không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		if (!$dprogress_post || $dprogress_post->post_type !== 'dprogress') {
			return new WP_Error(
				'rest_dprogress_not_found',
				'Phần tử không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		$response = 0;
		
		$dprogress_removed = get_term_meta($client, 'dprogress_removed', true);
		if(empty($dprogress_removed)) $dprogress_removed = [];

		if(in_array($dprogress, $dprogress_removed)) {
			unset($dprogress_removed[array_search($dprogress, $dprogress_removed)]);
			$response = -1;
		} else {
			$dprogress_removed[] = $dprogress;
			$response = 1;
		}

		update_term_meta($client, 'dprogress_removed', $dprogress_removed);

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

	public function dprogress_toggle_hide(\WP_REST_Request $request) {
		$client = $request->get_param('client');
		$dprogress = $request->get_param('dprogress');

		$client_term = get_term_by( 'term_id', $client, 'passwords' );
		$dprogress_post = get_post($dprogress);

		if ($client_term === false) {
			return new WP_Error(
				'rest_client_not_found',
				'Chủ đầu tư không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		if (!$dprogress_post || $dprogress_post->post_type !== 'dprogress') {
			return new WP_Error(
				'rest_dprogress_not_found',
				'Phần tử không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		$response = 0;
		
		$dprogress_hide = get_term_meta($client, 'dprogress_hide', true);
		if(empty($dprogress_hide)) $dprogress_hide = [];

		if(in_array($dprogress, $dprogress_hide)) {
			unset($dprogress_hide[array_search($dprogress, $dprogress_hide)]);
			$response = -1;
		} else {
			$dprogress_hide[] = $dprogress;
			$response = 1;
		}

		update_term_meta($client, 'dprogress_hide', $dprogress_hide);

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

	public function chunk_upload(\WP_REST_Request $request) {
		$response = [
			'completed' => false,
			'file_id' => '',
			'url' => '',
			'filename' => '',
			'msg' => ''
		];

		$client = $request->has_param('client')?absint($request->get_param('client')):0;
		$dprogress = $request->has_param('dprogress')?absint($request->get_param('dprogress')):0;

		$client_term = get_term_by( 'term_id', $client, 'passwords' );
		$dprogress_post = get_post($dprogress);

		if ($client_term === false) {
			return new WP_Error(
				'rest_client_not_found',
				'Chủ đầu tư không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		if (!$dprogress_post || $dprogress_post->post_type !== 'dprogress') {
			return new WP_Error(
				'rest_dprogress_not_found',
				'Phần tử không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		$uploadId = preg_replace('/[^a-zA-Z0-9_]/', '', $request->get_param('uploadId'));
		$chunkIndex = intval($request->get_param('chunkIndex'));
		$totalChunks = intval($request->get_param('totalChunks'));
		$fileName = sanitize_file_name($request->get_param('fileName'));
		// BẢO MẬT: kiểm tra đuôi file TRƯỚC khi ghép. File ghép nằm trong uploads/combine/ (public),
		// nếu nhận cả .php thì có thể bị thực thi. wp_check_filetype dùng danh sách MIME WordPress cho phép.
		$hv_filetype = wp_check_filetype( $fileName );
		if ( empty( $hv_filetype['ext'] ) ) {
			return new \WP_Error( 'rest_invalid_file_type', 'Định dạng tệp không được phép tải lên.', array( 'status' => 415 ) );
		}

		$target = CHUNK_TEMP_DIR.$uploadId.'.part'.$chunkIndex;
		@move_uploaded_file($request->get_file_params()['file']['tmp_name'], $target);

		// Ghép nếu là chunk cuối
		if ($chunkIndex + 1 == $totalChunks) {
			$final_path = COMBINE_DIR.$fileName;
			$out = fopen($final_path, 'wb');
			for ($i = 0; $i < $totalChunks; $i++) {
				$chunk_path = CHUNK_TEMP_DIR.$uploadId.'.part'.$i;
				fwrite($out, file_get_contents($chunk_path));
				unlink($chunk_path);
			}
			fclose($out);

			// ĐĂNG KÝ FILE VÀO MEDIA LIBRARY
			require_once ABSPATH . 'wp-admin/includes/file.php';
			require_once ABSPATH . 'wp-admin/includes/image.php';
			require_once ABSPATH . 'wp-admin/includes/media.php';

			$filetype = wp_check_filetype($fileName, null);

			$file = [
				'name'     => $fileName, // ex: wp-header-logo.png
				'type'     => $filetype['type'],
				'tmp_name' => $final_path,
				'error'    => 0,
				'size'     => filesize( $final_path ),
			];

			// Move the temporary file into the uploads directory.
			$attach_id = media_handle_sideload( $file, 0 );
			if ( is_wp_error( $attach_id ) && isset( $final_path ) && file_exists( $final_path ) ) {
				@unlink( $final_path ); // không để file rác/nguy hiểm nằm lại trong combine/
			}

			if(!($attach_id instanceof \WP_Error)) {
				$data = $this->get_data($client);
				$dprogress_data = $this->get_dprogress_data_from_data($dprogress, $data);

				if($dprogress_data['file_id']) wp_delete_attachment($dprogress_data['file_id'], true);

				$dprogress_data['file_id'] = $attach_id;

				$data[$dprogress] = $dprogress_data;

				$this->set_data($client, $data);

				// Trả về ID hoặc URL nếu bạn cần xử lý tiếp
				$file_url = wp_get_attachment_url($attach_id);
				$response['completed'] = true;
				$response['file_id'] = $attach_id;
				$response['url'] = $file_url;
				$response['filename'] = $fileName;
			} else {
				$response['msg'] = $attach_id->get_error_message();
			}
		}

		return new WP_REST_Response(
			[
				'success' => true,
				'message' => 'Kết quả đã sẵn sàng',
				'data'    => $response,
			],
			200
		);
	}

	public function check_uploaded_chunks(\WP_REST_Request $request) {
		$uploadId = preg_replace('/[^a-zA-Z0-9_]/', '', $request->get_param('uploadId'));
		$pattern = CHUNK_TEMP_DIR . $uploadId . '.part*';
		$chunks = [];
		foreach (glob($pattern) as $file) {
			if (preg_match('/\.part(\d+)$/', $file, $m)) {
				$chunks[] = intval($m[1]);
			}
		}

		return new WP_REST_Response(
			[
				'success' => true,
				'message' => 'Kết quả đã sẵn sàng',
				'data'    => [
					'chunks' => $chunks
				],
			],
			200
		);
	}

	public function update_dprogress(\WP_REST_Request $request) {
		$client = $request->has_param('client')?absint($request->get_param('client')):0;
		$dprogress = $request->has_param('dprogress')?absint($request->get_param('dprogress')):0;

		$client_term = get_term_by( 'term_id', $client, 'passwords' );
		$dprogress_post = get_post($dprogress);

		if ($client_term === false) {
			return new WP_Error(
				'rest_client_not_found',
				'Chủ đầu tư không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		if (!$dprogress_post || $dprogress_post->post_type !== 'dprogress') {
			return new WP_Error(
				'rest_dprogress_not_found',
				'Nhà thầu không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		$required_content = $request->has_param('required_content')?wp_kses_post($request->get_param('required_content')):'';
		$dprogress_value = $request->has_param('dprogress_value')?sanitize_text_field($request->get_param('dprogress_value')):'';
		$dprogress_unit = $request->has_param('dprogress_unit')?sanitize_text_field($request->get_param('dprogress_unit')):'';
		$dprogress_zalo = $request->has_param('dprogress_zalo')?sanitize_text_field($request->get_param('dprogress_zalo')):'';
		$dprogress_url = $request->has_param('dprogress_url')?sanitize_url($request->get_param('dprogress_url')):'';
		
		$dprogress_file_id = $request->has_param('dprogress_file_id')?absint($request->get_param('dprogress_file_id')):'';
		
		$dprogress_required_label = $request->has_param('dprogress_required_label')?sanitize_text_field($request->get_param('dprogress_required_label')):'';
		$dprogress_required = $request->has_param('dprogress_required')?sanitize_text_field($request->get_param('dprogress_required')):'';
		$dprogress_received_label = $request->has_param('dprogress_received_label')?sanitize_text_field($request->get_param('dprogress_received_label')):'';
		$dprogress_received = $request->has_param('dprogress_received')?sanitize_text_field($request->get_param('dprogress_received')):'';
		$dprogress_completed_label = $request->has_param('dprogress_completed_label')?sanitize_text_field($request->get_param('dprogress_completed_label')):'';
		$dprogress_completed = $request->has_param('dprogress_completed')?sanitize_text_field($request->get_param('dprogress_completed')):'';
		$dprogress_sent_label = $request->has_param('dprogress_sent_label')?sanitize_text_field($request->get_param('dprogress_sent_label')):'';
		$dprogress_sent = $request->has_param('dprogress_sent')?sanitize_text_field($request->get_param('dprogress_sent')):'';

		$dprogress_file1 = $request->has_param('dprogress_file1')?absint($request->get_param('dprogress_file1')):'';
		$dprogress_file2 = $request->has_param('dprogress_file2')?absint($request->get_param('dprogress_file2')):'';
		$dprogress_file3 = $request->has_param('dprogress_file3')?absint($request->get_param('dprogress_file3')):'';
		$dprogress_file4 = $request->has_param('dprogress_file4')?absint($request->get_param('dprogress_file4')):'';
		$dprogress_file5 = $request->has_param('dprogress_file5')?absint($request->get_param('dprogress_file5')):'';
		$dprogress_file6 = $request->has_param('dprogress_file6')?absint($request->get_param('dprogress_file6')):'';
		$dprogress_file7 = $request->has_param('dprogress_file7')?absint($request->get_param('dprogress_file7')):'';
		$dprogress_file8 = $request->has_param('dprogress_file8')?absint($request->get_param('dprogress_file8')):'';
		$dprogress_file9 = $request->has_param('dprogress_file9')?absint($request->get_param('dprogress_file9')):'';
		$dprogress_file10 = $request->has_param('dprogress_file10')?absint($request->get_param('dprogress_file10')):'';
		
		$data = $this->get_data($client);
		$dprogress_data = $this->get_dprogress_data_from_data($dprogress, $data);

		$new_dprogress_data = [
			'required_content' => $required_content,
			'required_label' => $dprogress_required_label,
			'required' => $dprogress_required,
			'received_label' => $dprogress_received_label,
			'received' => $dprogress_received,
			'completed_label' => $dprogress_completed_label,
			'completed' => $dprogress_completed,
			'sent_label' => $dprogress_sent_label,
			'sent' => $dprogress_sent,
			'value' => $dprogress_value,
			'unit' => $dprogress_unit,
			'zalo' => $dprogress_zalo,
			'file1' => $dprogress_file1,
			'file2' => $dprogress_file2,
			'file3' => $dprogress_file3,
			'file4' => $dprogress_file4,
			'file5' => $dprogress_file5,
			'file6' => $dprogress_file6,
			'file7' => $dprogress_file7,
			'file8' => $dprogress_file8,
			'file9' => $dprogress_file9,
			'file10' => $dprogress_file10,
			'url' => $dprogress_url,
			'file_id' => ($dprogress_file_id!=0)?$dprogress_file_id:'',
		];

		if($new_dprogress_data['file_id']=='' || $new_dprogress_data['file_id']==0) {
			if(isset($dprogress_data['file_id']) && $dprogress_data['file_id']) wp_delete_attachment($dprogress_data['file_id'], true);
		}

		$data[$dprogress] = $new_dprogress_data;

		$this->set_data($client, $data);
		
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

	public function get_dprogress_info(\WP_REST_Request $request) {
		$client = $request->get_param('client');
		$dprogress = $request->get_param('dprogress');

		$client_term = get_term_by( 'term_id', $client, 'passwords' );
		$dprogress_post = get_post($dprogress);

		if ($client_term === false) {
			return new WP_Error(
				'rest_client_not_found',
				'Chủ đầu tư không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		if (!$dprogress_post || $dprogress_post->post_type !== 'dprogress') {
			return new WP_Error(
				'rest_dprogress_not_found',
				'Phần tử không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		$response = [
			'required_content' => '',
			'info' => '',
			'zalo' => '',
			'required' => '',
			'received' => '',
			'completed' => '',
			'sent' => '',
			'file' => '',
		];
		
		$default_data = $this->get_default_data($dprogress);

		$dprogress_data = $this->get_dprogress_data($dprogress, $client);

		$response['zalo'] = ($dprogress_data['zalo'])?'<a class="btn btn-sm btn-danger btn-shadow fw-bold ms-1" href="'.esc_url($dprogress_data['zalo']).'" target="_blank">Zalo</a>':'';
		$response['zalo'] .= ($default_data['zalo'])?'<a class="btn btn-sm btn-primary btn-shadow fw-bold ms-1" href="'.esc_url($default_data['zalo']).'" target="_blank">Zalo</a>':'';

		if($dprogress_data['file_id']) {
			$attachment_url = wp_get_attachment_url($dprogress_data['file_id']);
			if($attachment_url) {
				$response['file'] = '<a class="btn-shadow btn btn-sm btn-danger fw-bold me-1" href="'.esc_url(wp_get_attachment_url($dprogress_data['file_id'])).'" target="_blank">DỰ TOÁN</a>';
			}
		} elseif(isset($default_data['attachment']['attachment_id'])) {
			$attachment_url = wp_get_attachment_url($default_data['attachment']['attachment_id']);
			if($attachment_url) {
				$response['file'] = '<a class="btn-shadow btn btn-sm btn-primary fw-bold me-1" href="'.esc_url($attachment_url).'" target="_blank">DỰ TOÁN</a>';
			}
		}
		
		$response['required'] = (isset($dprogress_data['required']) && $dprogress_data['required']!='')?'<div class="bg-danger" title="'.esc_attr($dprogress_data['required_label']).'">'.esc_html(date('d/m', strtotime($dprogress_data['required']))).'</div>':'';
		$response['received'] = (isset($dprogress_data['received']) && $dprogress_data['received']!='')?'<div class="bg-danger" title="'.esc_attr($dprogress_data['received_label']).'">'.esc_html(date('d/m', strtotime($dprogress_data['received']))).'</div>':'';
		$response['completed'] = (isset($dprogress_data['completed']) && $dprogress_data['completed']!='')?'<div class="bg-danger" title="'.esc_attr($dprogress_data['completed_label']).'">'.esc_html(date('d/m', strtotime($dprogress_data['completed']))).'</div>':'';
		$response['sent'] = (isset($dprogress_data['sent']) && $dprogress_data['sent']!='')?'<div class="bg-danger" title="'.esc_attr($dprogress_data['sent_label']).'">'.esc_html(date('d/m', strtotime($dprogress_data['sent']))).'</div>':'';

		ob_start();
		
		if($dprogress_data['required_content']!='') {
			$required_content = '<div class="copy-text">'.wp_format_content($dprogress_data['required_content']).'</div><div class="text-end mb-3"><a class="zalo-copy btn btn-sm btn-primary" href="#">Copy</a></div>';
			?>
			<button type="button" class="btn-shadow btn btn-sm btn-danger fw-bold me-1" data-bs-toggle="popover" data-bs-title="Nội dung áp dụng" data-bs-content="<?=esc_attr($required_content)?>" data-bs-html="true" data-bs-sanitize="false">ÁP DỤNG</button>
			<?php
		}

		$response['required_content'] = ob_get_clean();

		ob_start();
		?>
		<div class="dprogress-title pt-3 mb-1 fs-5 text-green text-uppercase">
			<?php echo esc_html(get_the_title( $dprogress )); ?>
		</div>
		
		<?php
		
		if($default_data['value']!='') {
			$phone_number_2 = sanitize_phone_number($default_data['value']);
			?>
			<div class="dprogress-value mb-1 d-flex justify-content-center align-items-center flex-wrap">
				<span class="text-yellow fw-bold"><?php echo esc_html($default_data['value']); ?></span>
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

		if($dprogress_data['value']!='') {
			$phone_number_2 = sanitize_phone_number($dprogress_data['value']);
			?>
			<div class="dprogress-value mb-1 d-flex justify-content-center align-items-center flex-wrap">
				<span class="text-red fw-bold"><?php echo esc_html($dprogress_data['value']); ?></span>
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
		
		if($default_data['unit']) {
		?>
		<div class="dprogress-unit mb-1">
			<div class="text-yellow fw-bold"><?php echo esc_html($default_data['unit']); ?></div>
		</div>
		<?php
		}

		if($dprogress_data['unit']) {
		?>
		<div class="dprogress-unit mb-1">
			<div class="text-red fw-bold"><?php echo esc_html($dprogress_data['unit']); ?></div>
		</div>
		<?php
		}
		?>

		<div class="d-flex flex-wrap justify-content-center dprogress-url mb-3">
			<?php
			if($dprogress_data['file1']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1 text-yellow" href="<?=esc_url(wp_get_attachment_url($dprogress_data['file1']))?>" target="_blank">File 1</a>
				<?php
			}
			if($dprogress_data['file2']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1 text-yellow" href="<?=esc_url(wp_get_attachment_url($dprogress_data['file2']))?>" target="_blank">File 2</a>
				<?php
			}
			if($dprogress_data['file3']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1 text-yellow" href="<?=esc_url(wp_get_attachment_url($dprogress_data['file3']))?>" target="_blank">File 3</a>
				<?php
			}
			if($dprogress_data['file4']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1 text-yellow" href="<?=esc_url(wp_get_attachment_url($dprogress_data['file4']))?>" target="_blank">File 4</a>
				<?php
			}
			if($dprogress_data['file5']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1 text-yellow" href="<?=esc_url(wp_get_attachment_url($dprogress_data['file5']))?>" target="_blank">File 5</a>
				<?php
			}
			if($dprogress_data['file6']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1 text-yellow" href="<?=esc_url(wp_get_attachment_url($dprogress_data['file6']))?>" target="_blank">File 6</a>
				<?php
			}
			if($dprogress_data['file7']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1 text-yellow" href="<?=esc_url(wp_get_attachment_url($dprogress_data['file7']))?>" target="_blank">File 7</a>
				<?php
			}
			if($dprogress_data['file8']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1 text-yellow" href="<?=esc_url(wp_get_attachment_url($dprogress_data['file8']))?>" target="_blank">File 8</a>
				<?php
			}
			if($dprogress_data['file9']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1 text-yellow" href="<?=esc_url(wp_get_attachment_url($dprogress_data['file9']))?>" target="_blank">File 9</a>
				<?php
			}
			if($dprogress_data['file10']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1 text-yellow" href="<?=esc_url(wp_get_attachment_url($dprogress_data['file10']))?>" target="_blank">File 10</a>
				<?php
			}
			?>
		</div>
		
		<?php
		if(isset($dprogress_data['url']) && $dprogress_data['url']) {
			?>
			<div class="d-flex flex-wrap justify-content-center dprogress-url mb-3">
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($dprogress_data['url'])?>" target="_blank">Xem chi tiết</a>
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
		$client = ($request->has_param('client'))?$request->get_param('client'):0;
		$dprogress = ($request->has_param('dprogress'))?$request->get_param('dprogress'):0;

		$client_term = get_term_by( 'term_id', $client, 'passwords' );
		$dprogress_post = get_post($dprogress);

		if ($client_term === false) {
			return new WP_Error(
				'rest_client_not_found',
				'Chủ đầu tư không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		if (!$dprogress_post || $dprogress_post->post_type !== 'dprogress') {
			return new WP_Error(
				'rest_dprogress_not_found',
				'Nhà thầu không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}
	
		$dprogress_data = $this->get_dprogress_data($dprogress, $client);

		$file_url = (isset($dprogress_data['file_id']) && $dprogress_data['file_id']!='')?wp_get_attachment_url($dprogress_data['file_id']):'';

		ob_start();
		?>
		<form id="frm-edit-dprogress" method="POST" action="" enctype="multipart/form-data">
			<input type="hidden" id="client" name="client" value="<?=$client?>">
			<input type="hidden" id="dprogress" name="dprogress" value="<?=$dprogress?>">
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
								],

							];
							wp_editor( $dprogress_data['required_content'], 'required_content', $settings);
							?>
							<input type="hidden" id="required_content_settings" value="<?=esc_attr(json_encode($settings))?>">
						</div>
					</div>
				</div>
				<div class="col-lg-5">
					<div class="h-100">
						<div class="sticky-top">
							<div class="mb-3">
								<input class="form-control mb-2" type="text" value="<?php echo ($dprogress_data['required_label']!='')?esc_html($dprogress_data['required_label']):''; ?>" name="dprogress_required_label" id="dprogress_required_label" placeholder="Ghi chú ngày 1">
								<input class="form-control" type="date" value="<?php echo ($dprogress_data['required']!='')?esc_html(date('Y-m-d', strtotime($dprogress_data['required']))):''; ?>" name="dprogress_required" id="dprogress_required">
							</div>
							<div class="mb-3">
								<input class="form-control mb-2" type="text" value="<?php echo ($dprogress_data['received_label']!='')?esc_html($dprogress_data['received_label']):''; ?>" name="dprogress_received_label" id="dprogress_received_label" placeholder="Ghi chú ngày 2">
								<input class="form-control" type="date" value="<?php echo ($dprogress_data['received']!='')?esc_html(date('Y-m-d', strtotime($dprogress_data['received']))):''; ?>" name="dprogress_received" id="dprogress_received">
							</div>
							<div class="mb-3">
								<input class="form-control mb-2" type="text" value="<?php echo ($dprogress_data['completed_label']!='')?esc_html($dprogress_data['completed_label']):''; ?>" name="dprogress_completed_label" id="dprogress_completed_label" placeholder="Ghi chú ngày 3">
								<input class="form-control" type="date" value="<?php echo ($dprogress_data['completed']!='')?esc_html(date('Y-m-d', strtotime($dprogress_data['completed']))):''; ?>" name="dprogress_completed" id="dprogress_completed">
							</div>
							<div class="mb-3">
								<input class="form-control mb-2" type="text" value="<?php echo ($dprogress_data['sent_label']!='')?esc_html($dprogress_data['sent_label']):''; ?>" name="dprogress_sent_label" id="dprogress_sent_label" placeholder="Ghi chú ngày 4">
								<input class="form-control" type="date" value="<?php echo ($dprogress_data['sent']!='')?esc_html(date('Y-m-d', strtotime($dprogress_data['sent']))):''; ?>" name="dprogress_sent" id="dprogress_sent">
							</div>
							<div class="mb-3">
								Tên - Số điện thoại
								<input type="text" id="dprogress_value" name="dprogress_value" class="form-control" value="<?php echo esc_attr($dprogress_data['value']); ?>">
							</div>
							<div class="mb-3">
								Người kết nối
								<input type="text" id="dprogress_unit" name="dprogress_unit" class="form-control" value="<?php echo esc_attr($dprogress_data['unit']); ?>">
							</div>
							<div class="mb-3">
								Link nhóm zalo
								<input type="text" id="dprogress_zalo" name="dprogress_zalo" class="form-control" value="<?php echo esc_attr($dprogress_data['zalo']); ?>">
							</div>
							<div class="mb-3">
								Link dự toán
								<input type="text" id="dprogress_url" name="dprogress_url" class="form-control" value="<?php echo ($dprogress_data['url'])?esc_url($dprogress_data['url']):''; ?>">
							</div>
							<div class="mb-3">
								File 1
								<div class="dprogress-file-upload-wrap d-flex border p-1">
									<input type="hidden" class="dprogress_file" name="dprogress_file1" value="<?php echo ($dprogress_data['file1'])?absint($dprogress_data['file1']):''; ?>">
									<div class="flex-grow-1 file_preview">
										<div class="d-flex align-items-start flex-wrap">
											<span class="filename">
											<?php
											if($dprogress_data['file1']) {
												echo esc_html(basename(wp_get_attachment_url($dprogress_data['file1'])));
											}
											?>
											</span>
											<a href="javascript:;" class="fileremove text-red ms-2<?php echo ($dprogress_data['file1'])?'':' hide'; ?>"><span class="dashicons dashicons-dismiss"></span></a>
										</div>
									</div>
									<div class=""><button type="button" class="btn btn-sm btn-danger dprogress_file_upload_button text-nowrap">Tải lên</button></div>
								</div>
							</div>
							<div class="mb-3">
								File 2
								<div class="dprogress-file-upload-wrap d-flex border p-1">
									<input type="hidden" class="dprogress_file" name="dprogress_file2" value="<?php echo ($dprogress_data['file2'])?absint($dprogress_data['file2']):''; ?>">
									<div class="flex-grow-1 file_preview">
										<div class="d-flex align-items-start flex-wrap">
											<span class="filename">
											<?php
											if($dprogress_data['file2']) {
												echo esc_html(basename(wp_get_attachment_url($dprogress_data['file2'])));
											}
											?>
											</span>
											<a href="javascript:;" class="fileremove text-red ms-2<?php echo ($dprogress_data['file2'])?'':' hide'; ?>"><span class="dashicons dashicons-dismiss"></span></a>
										</div>
									</div>
									<div class=""><button type="button" class="btn btn-sm btn-danger dprogress_file_upload_button text-nowrap">Tải lên</button></div>
								</div>
							</div>
							<div class="mb-3">
								File 3
								<div class="dprogress-file-upload-wrap d-flex border p-1">
									<input type="hidden" class="dprogress_file" name="dprogress_file3" value="<?php echo ($dprogress_data['file3'])?absint($dprogress_data['file3']):''; ?>">
									<div class="flex-grow-1 file_preview">
										<div class="d-flex align-items-start flex-wrap">
											<span class="filename">
											<?php
											if($dprogress_data['file3']) {
												echo esc_html(basename(wp_get_attachment_url($dprogress_data['file3'])));
											}
											?>
											</span>
											<a href="javascript:;" class="fileremove text-red ms-2<?php echo ($dprogress_data['file3'])?'':' hide'; ?>"><span class="dashicons dashicons-dismiss"></span></a>
										</div>
									</div>
									<div class=""><button type="button" class="btn btn-sm btn-danger dprogress_file_upload_button text-nowrap">Tải lên</button></div>
								</div>
							</div>
							<div class="mb-3">
								File 4
								<div class="dprogress-file-upload-wrap d-flex border p-1">
									<input type="hidden" class="dprogress_file" name="dprogress_file4" value="<?php echo ($dprogress_data['file4'])?absint($dprogress_data['file4']):''; ?>">
									<div class="flex-grow-1 file_preview">
										<div class="d-flex align-items-start flex-wrap">
											<span class="filename">
											<?php
											if($dprogress_data['file4']) {
												echo esc_html(basename(wp_get_attachment_url($dprogress_data['file4'])));
											}
											?>
											</span>
											<a href="javascript:;" class="fileremove text-red ms-2<?php echo ($dprogress_data['file4'])?'':' hide'; ?>"><span class="dashicons dashicons-dismiss"></span></a>
										</div>
									</div>
									<div class=""><button type="button" class="btn btn-sm btn-danger dprogress_file_upload_button text-nowrap">Tải lên</button></div>
								</div>
							</div>
							<div class="mb-3">
								File 5
								<div class="dprogress-file-upload-wrap d-flex border p-1">
									<input type="hidden" class="dprogress_file" name="dprogress_file5" value="<?php echo ($dprogress_data['file5'])?absint($dprogress_data['file5']):''; ?>">
									<div class="flex-grow-1 file_preview">
										<div class="d-flex align-items-start flex-wrap">
											<span class="filename">
											<?php
											if($dprogress_data['file5']) {
												echo esc_html(basename(wp_get_attachment_url($dprogress_data['file5'])));
											}
											?>
											</span>
											<a href="javascript:;" class="fileremove text-red ms-2<?php echo ($dprogress_data['file5'])?'':' hide'; ?>"><span class="dashicons dashicons-dismiss"></span></a>
										</div>
									</div>
									<div class=""><button type="button" class="btn btn-sm btn-danger dprogress_file_upload_button text-nowrap">Tải lên</button></div>
								</div>
							</div>
							<div class="mb-3">
								File 6
								<div class="dprogress-file-upload-wrap d-flex border p-1">
									<input type="hidden" class="dprogress_file" name="dprogress_file6" value="<?php echo ($dprogress_data['file6'])?absint($dprogress_data['file6']):''; ?>">
									<div class="flex-grow-1 file_preview">
										<div class="d-flex align-items-start flex-wrap">
											<span class="filename">
											<?php
											if($dprogress_data['file6']) {
												echo esc_html(basename(wp_get_attachment_url($dprogress_data['file6'])));
											}
											?>
											</span>
											<a href="javascript:;" class="fileremove text-red ms-2<?php echo ($dprogress_data['file6'])?'':' hide'; ?>"><span class="dashicons dashicons-dismiss"></span></a>
										</div>
									</div>
									<div class=""><button type="button" class="btn btn-sm btn-danger dprogress_file_upload_button text-nowrap">Tải lên</button></div>
								</div>
							</div>
							<div class="mb-3">
								File 7
								<div class="dprogress-file-upload-wrap d-flex border p-1">
									<input type="hidden" class="dprogress_file" name="dprogress_file7" value="<?php echo ($dprogress_data['file7'])?absint($dprogress_data['file7']):''; ?>">
									<div class="flex-grow-1 file_preview">
										<div class="d-flex align-items-start flex-wrap">
											<span class="filename">
											<?php
											if($dprogress_data['file7']) {
												echo esc_html(basename(wp_get_attachment_url($dprogress_data['file7'])));
											}
											?>
											</span>
											<a href="javascript:;" class="fileremove text-red ms-2<?php echo ($dprogress_data['file7'])?'':' hide'; ?>"><span class="dashicons dashicons-dismiss"></span></a>
										</div>
									</div>
									<div class=""><button type="button" class="btn btn-sm btn-danger dprogress_file_upload_button text-nowrap">Tải lên</button></div>
								</div>
							</div>
							<div class="mb-3">
								File 8
								<div class="dprogress-file-upload-wrap d-flex border p-1">
									<input type="hidden" class="dprogress_file" name="dprogress_file8" value="<?php echo ($dprogress_data['file8'])?absint($dprogress_data['file8']):''; ?>">
									<div class="flex-grow-1 file_preview">
										<div class="d-flex align-items-start flex-wrap">
											<span class="filename">
											<?php
											if($dprogress_data['file8']) {
												echo esc_html(basename(wp_get_attachment_url($dprogress_data['file8'])));
											}
											?>
											</span>
											<a href="javascript:;" class="fileremove text-red ms-2<?php echo ($dprogress_data['file8'])?'':' hide'; ?>"><span class="dashicons dashicons-dismiss"></span></a>
										</div>
									</div>
									<div class=""><button type="button" class="btn btn-sm btn-danger dprogress_file_upload_button text-nowrap">Tải lên</button></div>
								</div>
							</div>
							<div class="mb-3">
								File 9
								<div class="dprogress-file-upload-wrap d-flex border p-1">
									<input type="hidden" class="dprogress_file" name="dprogress_file9" value="<?php echo ($dprogress_data['file9'])?absint($dprogress_data['file9']):''; ?>">
									<div class="flex-grow-1 file_preview">
										<div class="d-flex align-items-start flex-wrap">
											<span class="filename">
											<?php
											if($dprogress_data['file9']) {
												echo esc_html(basename(wp_get_attachment_url($dprogress_data['file9'])));
											}
											?>
											</span>
											<a href="javascript:;" class="fileremove text-red ms-2<?php echo ($dprogress_data['file9'])?'':' hide'; ?>"><span class="dashicons dashicons-dismiss"></span></a>
										</div>
									</div>
									<div class=""><button type="button" class="btn btn-sm btn-danger dprogress_file_upload_button text-nowrap">Tải lên</button></div>
								</div>
							</div>
							<div class="mb-3">
								File 10
								<div class="dprogress-file-upload-wrap d-flex border p-1">
									<input type="hidden" class="dprogress_file" name="dprogress_file10" value="<?php echo ($dprogress_data['file10'])?absint($dprogress_data['file10']):''; ?>">
									<div class="flex-grow-1 file_preview">
										<div class="d-flex align-items-start flex-wrap">
											<span class="filename">
											<?php
											if($dprogress_data['file10']) {
												echo esc_html(basename(wp_get_attachment_url($dprogress_data['file10'])));
											}
											?>
											</span>
											<a href="javascript:;" class="fileremove text-red ms-2<?php echo ($dprogress_data['file10'])?'':' hide'; ?>"><span class="dashicons dashicons-dismiss"></span></a>
										</div>
									</div>
									<div class=""><button type="button" class="btn btn-sm btn-danger dprogress_file_upload_button text-nowrap">Tải lên</button></div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="mb-3">
				<div class="form-label mb-1">File dữ liệu</div>
				<div class="row row-cols-2 g-0 p-2 border rounded-2">
					<div class="col">
						<div id="attachment-uploaded">
							<input type="hidden" id="dprogress_file_id" name="dprogress_file_id" value="<?=esc_attr($dprogress_data['file_id'])?>">
							<div class="input-group input-group-sm">
								<div class="form-control text-truncate">
									<?php
									if($file_url) {
										echo esc_html(basename($file_url));
									}
									?>	
								</div>
								<button class="btn btn-sm btn-warning" id="dprogress_remove_file" type="button" <?php disabled( '', $dprogress_data['file_id'], true ); ?>>Xóa file</button>
							</div>
							
						</div>
						<div id="attachment-uploaded-error" class="d-none"></div>
						<div id="attachment-upload-bar" class="d-none">
							<div class="progress flex-grow-1 position-relative" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" style="height: 31px;">
								<div class="progress-bar"></div>
								<div class="percent position-absolute start-50 top-50 translate-middle text-danger"></div>
							</div>
							<button type="button" class="abort btn btn-sm btn-danger ms-2">Hủy</button>
						</div>
					</div>
					<label class="col d-block ps-5" for="dprogress_file">
						<div class="input-group input-group-sm">
							<div class="form-control text-nowrap text-truncate">Chọn file cần tải lên</div>
							<span class="btn btn-primary">Bấm tải lên</span>
						</div>
						<div style="width: 0;height: 0;overflow: hidden;">
							<input type="file" id="dprogress_file" name="dprogress_file" class="form-control">
						</div>
					</label>
				</div>
			</div>
			<div id="edit-dprogress-response" class="text-center"></div>
			<div class="mb-3">
				<button type="submit" class="btn btn-lg btn-danger text-uppercase fw-bold text-yellow text-nowrap d-block w-100" id="edit-dprogress-submit">Lưu lại</button>
			</div>
		</form>
		<?php

		$form_html = ob_get_clean();

		// 4. Trả về kết quả thành công chuẩn RESTful JSON
		return new WP_REST_Response(
			[
				'success' => true,
				'message' => 'Kết quả đã sẵn sàng',
				'data'    => [
					'form' => $form_html
				],
			],
			200
		);
	}

	public function attachment_delete(\WP_REST_Request $request) {
		$option = $request->has_param('option')?sanitize_key($request->get_param('option')):'';
		$client = $request->has_param('client')?absint($request->get_param('client')):0;
		$dprogress = $request->has_param('dprogress')?absint($request->get_param('dprogress')):0;
		$attachment_id = $request->has_param('attachment')?absint($request->get_param('attachment')):0;

		if (!in_array($option, ['file_id', 'file1', 'file2', 'file3', 'file4', 'file5', 'file6', 'file7', 'file8', 'file9', 'file10'])) {
			return new WP_Error(
				'rest_option_incorrect',
				'Tùy chọn không hợp lệ.',
				array('status' => 404)
			);
		}

		$client_term = get_term_by( 'term_id', $client, 'passwords' );
		$dprogress_post = get_post($dprogress);

		if ($client_term === false) {
			return new WP_Error(
				'rest_client_not_found',
				'Chủ đầu tư không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		if (!$dprogress_post || $dprogress_post->post_type !== 'dprogress') {
			return new WP_Error(
				'rest_dprogress_not_found',
				'Phần tử không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		if (!$attachment_id) {
			return new \WP_Error(
				'rest_attachment_not_found',
				'Tệp tin không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		$deleted = wp_delete_attachment( $attachment_id, true );

		$data = $this->get_data($client);
		$dprogress_data = $this->get_dprogress_data_from_data($dprogress, $data);
		$dprogress_data[$option] = '';
		$data[$dprogress] = $dprogress_data;
		$this->set_data($client, $data);

		return new \WP_REST_Response(
			[
				'success' => true,
				'message' => 'Kết quả đã sẵn sàng',
				'data'    => $deleted,
			],
			200
		);
	}

	public function fetch_dprogress_data(\WP_REST_Request $request) {
		$id = ($request->has_param('id'))?absint($request->get_param('id')):0;

		if (!$id) {
			return new \WP_Error(
				'rest_dprogress_not_found',
				'Thành phần không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		$dprogress = get_post($id);

		if (!$dprogress || $dprogress->post_type !== 'dprogress') {
			return new \WP_Error(
				'rest_dprogress_not_found',
				'Thành phần không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		$clients = get_terms([
			'taxonomy' => 'passwords',
			'hide_empty' => false,
		]);
		
		$has_data = false;

		ob_start();
		echo '<table class="dprogress-data table table-striped table-hover table-bordered">';
		foreach ($clients as $client) {
			$dprogress_data = $this->get_dprogress_data($id, $client->term_id);

			// 'zalo'=>'',
			// 'url'=>'',
			// 'file1'=>'',
			// 'file2'=>'',
			// 'file3'=>'',
			// 'file4'=>'',
			// 'file5'=>'',
			// 'file6'=>'',
			// 'file7'=>'',
			// 'file8'=>'',
			// 'file9'=>'',
			// 'file10'=>'',
			// 'file_id'=>'',

			if(
				empty($dprogress_data['zalo']) && 
				empty($dprogress_data['url']) && 
				!($dprogress_data['file1']>0) &&
				!($dprogress_data['file2']>0) &&
				!($dprogress_data['file3']>0) &&
				!($dprogress_data['file4']>0) &&
				!($dprogress_data['file5']>0) &&
				!($dprogress_data['file6']>0) &&
				!($dprogress_data['file7']>0) &&
				!($dprogress_data['file8']>0) &&
				!($dprogress_data['file9']>0) &&
				!($dprogress_data['file10']>0) &&
				!($dprogress_data['file_id']>0)
			) {
				continue;
			}

			$has_data = true;
			?>

			<tr class="table-dark">
				<td colspan="2"><h6 class="text-uppercase fw-bold p-0 m-0"><?=esc_html($client->name)?></h6></td>
			</tr>
			<tr>
				<td width="150">Link nhóm zalo:</td>
				<td><a href="<?=esc_url($dprogress_data['zalo'])?>" target="_blank"><?=esc_url($dprogress_data['zalo'])?></a></td>
			</tr>
			<tr>
				<td>Link dự toán:</td>
				<td><a href="<?=esc_url($dprogress_data['url'])?>" target="_blank"><?=esc_url($dprogress_data['url'])?></a></td>
			</tr>
			<tr>
				<td>File 1:</td>
				<td>
				<?php
				if($dprogress_data['file1']>0) {
					$attachment_url = wp_get_attachment_url($dprogress_data['file1']);
					$basename = ($attachment_url!='')?basename($attachment_url):'-';
					?>
					<div class="attachment-wrap-<?=$dprogress_data['file1']?>">
						<a href="<?=esc_url($attachment_url)?>" target="_blank"><?=esc_html($basename)?></a>
						<button type="button" data-client="<?=$client->term_id?>" data-option="file1" data-dprogress="<?=$id?>" data-attachment="<?=$dprogress_data['file1']?>" data-basename="<?=esc_attr($basename)?>" class="dprogress-attachment-delete btn btn-sm btn-link text-red">Xóa</button>
					</div>
					<?php
				}
				?>
				</td>
			</tr>
			<tr>
				<td>File 2:</td>
				<td>
				<?php
				if($dprogress_data['file2']>0) {
					$attachment_url = wp_get_attachment_url($dprogress_data['file2']);
					$basename = ($attachment_url!='')?basename($attachment_url):'-';
					?>
					<div class="attachment-wrap-<?=$dprogress_data['file2']?>">
						<a href="<?=esc_url($attachment_url)?>" target="_blank"><?=esc_html($basename)?></a>
						<button type="button" data-client="<?=$client->term_id?>" data-option="file2" data-dprogress="<?=$id?>" data-attachment="<?=$dprogress_data['file2']?>" data-basename="<?=esc_attr($basename)?>" class="dprogress-attachment-delete btn btn-sm btn-link text-red">Xóa</button>
					</div>
					<?php
				}
				?>
				</td>
			</tr>
			<tr>
				<td>File 3:</td>
				<td>
				<?php
				if($dprogress_data['file3']>0) {
					$attachment_url = wp_get_attachment_url($dprogress_data['file3']);
					$basename = ($attachment_url!='')?basename($attachment_url):'-';
					?>
					<div class="attachment-wrap-<?=$dprogress_data['file3']?>">
						<a href="<?=esc_url($attachment_url)?>" target="_blank"><?=esc_html($basename)?></a>
						<button type="button" data-client="<?=$client->term_id?>" data-option="file3" data-dprogress="<?=$id?>" data-attachment="<?=$dprogress_data['file3']?>" data-basename="<?=esc_attr($basename)?>" class="dprogress-attachment-delete btn btn-sm btn-link text-red">Xóa</button>
					</div>
					<?php
				}
				?>
				</td>
			</tr>
			<tr>
				<td>File 4:</td>
				<td>
				<?php
				if($dprogress_data['file4']>0) {
					$attachment_url = wp_get_attachment_url($dprogress_data['file4']);
					$basename = ($attachment_url!='')?basename($attachment_url):'-';
					?>
					<div class="attachment-wrap-<?=$dprogress_data['file4']?>">
						<a href="<?=esc_url($attachment_url)?>" target="_blank"><?=esc_html($basename)?></a>
						<button type="button" data-client="<?=$client->term_id?>" data-option="file4" data-dprogress="<?=$id?>" data-attachment="<?=$dprogress_data['file4']?>" data-basename="<?=esc_attr($basename)?>" class="dprogress-attachment-delete btn btn-sm btn-link text-red">Xóa</button>
					</div>
					<?php
				}
				?>
				</td>
			</tr>
			<tr>
				<td>File 5:</td>
				<td>
				<?php
				if($dprogress_data['file5']>0) {
					$attachment_url = wp_get_attachment_url($dprogress_data['file5']);
					$basename = ($attachment_url!='')?basename($attachment_url):'-';
					?>
					<div class="attachment-wrap-<?=$dprogress_data['file5']?>">
						<a href="<?=esc_url($attachment_url)?>" target="_blank"><?=esc_html($basename)?></a>
						<button type="button" data-client="<?=$client->term_id?>" data-option="file5" data-dprogress="<?=$id?>" data-attachment="<?=$dprogress_data['file5']?>" data-basename="<?=esc_attr($basename)?>" class="dprogress-attachment-delete btn btn-sm btn-link text-red">Xóa</button>
					</div>
					<?php
				}
				?>
				</td>
			</tr>
			<tr>
				<td>File 6:</td>
				<td>
				<?php
				if($dprogress_data['file6']>0) {
					$attachment_url = wp_get_attachment_url($dprogress_data['file6']);
					$basename = ($attachment_url!='')?basename($attachment_url):'-';
					?>
					<div class="attachment-wrap-<?=$dprogress_data['file6']?>">
						<a href="<?=esc_url($attachment_url)?>" target="_blank"><?=esc_html($basename)?></a>
						<button type="button" data-client="<?=$client->term_id?>" data-option="file6" data-dprogress="<?=$id?>" data-attachment="<?=$dprogress_data['file6']?>" data-basename="<?=esc_attr($basename)?>" class="dprogress-attachment-delete btn btn-sm btn-link text-red">Xóa</button>
					</div>
					<?php
				}
				?>
				</td>
			</tr>
			<tr>
				<td>File 7:</td>
				<td>
				<?php
				if($dprogress_data['file7']>0) {
					$attachment_url = wp_get_attachment_url($dprogress_data['file7']);
					$basename = ($attachment_url!='')?basename($attachment_url):'-';
					?>
					<div class="attachment-wrap-<?=$dprogress_data['file7']?>">
						<a href="<?=esc_url($attachment_url)?>" target="_blank"><?=esc_html($basename)?></a>
						<button type="button" data-client="<?=$client->term_id?>" data-option="file7" data-dprogress="<?=$id?>" data-attachment="<?=$dprogress_data['file7']?>" data-basename="<?=esc_attr($basename)?>" class="dprogress-attachment-delete btn btn-sm btn-link text-red">Xóa</button>
					</div>
					<?php
				}
				?>
				</td>
			</tr>
			<tr>
				<td>File 8:</td>
				<td>
				<?php
				if($dprogress_data['file8']>0) {
					$attachment_url = wp_get_attachment_url($dprogress_data['file8']);
					$basename = ($attachment_url!='')?basename($attachment_url):'-';
					?>
					<div class="attachment-wrap-<?=$dprogress_data['file8']?>">
						<a href="<?=esc_url($attachment_url)?>" target="_blank"><?=esc_html($basename)?></a>
						<button type="button" data-client="<?=$client->term_id?>" data-option="file8" data-dprogress="<?=$id?>" data-attachment="<?=$dprogress_data['file8']?>" data-basename="<?=esc_attr($basename)?>" class="dprogress-attachment-delete btn btn-sm btn-link text-red">Xóa</button>
					</div>
					<?php
				}
				?>
				</td>
			</tr>
			<tr>
				<td>File 9:</td>
				<td>
				<?php
				if($dprogress_data['file9']>0) {
					$attachment_url = wp_get_attachment_url($dprogress_data['file9']);
					$basename = ($attachment_url!='')?basename($attachment_url):'-';
					?>
					<div class="attachment-wrap-<?=$dprogress_data['file9']?>">
						<a href="<?=esc_url($attachment_url)?>" target="_blank"><?=esc_html($basename)?></a>
						<button type="button" data-client="<?=$client->term_id?>" data-option="file9" data-dprogress="<?=$id?>" data-attachment="<?=$dprogress_data['file9']?>" data-basename="<?=esc_attr($basename)?>" class="dprogress-attachment-delete btn btn-sm btn-link text-red">Xóa</button>
					</div>
					<?php
				}
				?>
				</td>
			</tr>
			<tr>
				<td>File 10:</td>
				<td>
				<?php
				if($dprogress_data['file10']>0) {
					$attachment_url = wp_get_attachment_url($dprogress_data['file10']);
					$basename = ($attachment_url!='')?basename($attachment_url):'-';
					?>
					<div class="attachment-wrap-<?=$dprogress_data['file10']?>">
						<a href="<?=esc_url($attachment_url)?>" target="_blank"><?=esc_html($basename)?></a>
						<button type="button" data-client="<?=$client->term_id?>" data-option="file10" data-dprogress="<?=$id?>" data-attachment="<?=$dprogress_data['file10']?>" data-basename="<?=esc_attr($basename)?>" class="dprogress-attachment-delete btn btn-sm btn-link text-red">Xóa</button>
					</div>
					<?php
				}
				?>
				</td>
			</tr>
			<tr>
				<td>File dữ liệu:</td>
				<td>
				<?php
				if($dprogress_data['file_id']>0) {
					$attachment_url = wp_get_attachment_url($dprogress_data['file_id']);
					$basename = ($attachment_url!='')?basename($attachment_url):'-';
					?>
					<div class="attachment-wrap-<?=$dprogress_data['file_id']?>">
						<a href="<?=esc_url($attachment_url)?>" target="_blank"><?=esc_html($basename)?></a>
						<button type="button" data-client="<?=$client->term_id?>" data-option="file_id" data-dprogress="<?=$id?>" data-attachment="<?=$dprogress_data['file_id']?>" data-basename="<?=esc_attr($basename)?>" class="dprogress-attachment-delete btn btn-sm btn-link text-red">Xóa</button>
					</div>
					<?php
				}
				?>
				</td>
			</tr>
			<tr><td colspan="2" class="border-0 bg-white" style="box-shadow: unset;"></td></tr>
			<?php
		}

		if(!$has_data) {
			echo '<tr><td class="text-secondary">Không có dữ liệu</td></tr>';
		}

		echo '</table>';

		$html = ob_get_clean();

		// 4. Trả về kết quả thành công chuẩn RESTful JSON
		return new \WP_REST_Response(
			[
				'success' => true,
				'message' => 'Kết quả đã sẵn sàng',
				'data'    => [
					'html' => $html
				],
			],
			200
		);
	}

	public function sort( \WP_REST_Request $request ) {
		//$cat = ($request->has_param('cat'))?$request->get_param('cat'):0;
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

	public function check_permission( \WP_REST_Request $request ) {
		// 1. Kiểm tra đăng nhập trước
		if (!is_user_logged_in()) {
			return new WP_Error('rest_forbidden', 'Bạn phải đăng nhập trước.', array('status' => 401));
		}

		// 4. Quyền đặc cách: Nếu là Admin thì cho qua luôn
		if (current_user_can('manage_options') || current_user_can('edit_dprogresss')) {
			return true;
		}

		// 6. Trả về mã lỗi 403 chuẩn RESTful
		return new WP_Error('rest_cannot_edit', 'Không có quyền!', array('status' => 403));
	}

	public function get_default_data($dprogress) {
		return [
			'content' => fw_get_db_post_option($dprogress, 'dprogress_content'),
			'content_voice' => fw_get_db_post_option($dprogress, 'dprogress_content_voice'),
			'value' => fw_get_db_post_option($dprogress, 'dprogress_value'),
			'unit' => fw_get_db_post_option($dprogress, 'dprogress_unit'),
			'zalo' => fw_get_db_post_option($dprogress, 'dprogress_zalo'),
			'url' => fw_get_db_post_option($dprogress, 'dprogress_url'),
			'drive' => fw_get_db_post_option($dprogress, 'dprogress_drive'),
			'attachment' => fw_get_db_post_option($dprogress, 'dprogress_attachment'),
			'profile' => fw_get_db_post_option($dprogress, 'dprogress_profile'),
			'sample' => fw_get_db_post_option($dprogress, 'dprogress_sample'),
			'contract' => fw_get_db_post_option($dprogress, 'dprogress_contract'),
			'pcpath' => fw_get_db_post_option($dprogress, 'dprogress_pcpath'),
		];
	}

	public function set_data($client, $data) {
		return update_term_meta( $client, 'dprogress', $data );
	}

	public function get_dprogress_data($dprogress, $client) {
		$data = $this->get_data($client);
		return $this->get_dprogress_data_from_data($dprogress, $data);
	}

	public function get_dprogress_data_from_data($dprogress, $data) {
		$dprogress_data = isset($data[$dprogress]) ? $data[$dprogress] : $this->default;
		$dprogress_data += $this->default;
		return $dprogress_data;
	}

	public function get_data($client) {
		$data = get_term_meta($client, 'dprogress', true);
		if(!is_array($data)) $data = [];
		return $data;
	}

	public function edit_modal() {
		?>
		<div class="modal fade" id="edit-dprogress" data-bs-backdrop="static" data-bs-focus="false" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="edit-dprogress-label">
			<div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title" id="edit-dprogress-label"></h5>
						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
					</div>
					<div class="modal-body"></div>
				</div>
			</div>
		</div>
		<div class="modal fade" id="dprogress-data" tabindex="-1" role="dialog" aria-labelledby="dprogress-data-label">
			<div class="modal-dialog modal-xl modal-dialog-scrollable">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title" id="dprogress-data-label"></h5>
						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
					</div>
					<div class="modal-body">Đang tải...</div>
				</div>
			</div>
		</div>
		<?php
	}
}
