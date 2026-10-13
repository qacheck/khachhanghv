<?php
/**
 * Module "efurniture" (chuyển từ shortcode Unyson [efurniture]). Khai báo trong modules/efurniture/module.php.
 * Hook, nạp view/asset, in modal: xem inc/modules/class-shortcode-module.php
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class HV_Efurniture_Module extends \HomeViet\Modules\Shortcode_Module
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
		'url'=>'',
		'url2'=>'',
		'url3'=>'',
		'url4'=>'',
		'url5'=>'',
		'url6'=>'',
		'url7'=>'',
		'url8'=>'',
		'url9'=>'',
		'url10'=>'',
		'file_id'=>'',
	];


	public function rest_api_init() {
		register_rest_route('theme-api/v1', '/efurniture/data', [
			'methods' => WP_REST_Server::READABLE,
			'callback' => [$this, 'fetch_efurniture_data'],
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

		register_rest_route('theme-api/v1', '/efurniture/attachment-delete', [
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

		register_rest_route('theme-api/v1', '/efurniture/edit-form', [
			'methods' => WP_REST_Server::READABLE,
			'callback' => [$this, 'get_edit_form'],
			'permission_callback' => [$this, 'check_permission'],
			'args' => [ // làm sạch tham số
				'client' => [
					'required'          => true,
					'validate_callback' => function($param) {
						return is_numeric($param);
					},
					'sanitize_callback' => 'absint',
				],
				'efurniture' => [
					'required'          => true,
					'validate_callback' => function($param) {
						return is_numeric($param);
					},
					'sanitize_callback' => 'absint',
				]
			]
		]);

		register_rest_route('theme-api/v1', '/efurniture/get-info', [
			'methods' => WP_REST_Server::READABLE,
			'callback' => [$this, 'get_info'],
			'permission_callback' => [$this, 'check_permission'],
			'args' => [ // làm sạch tham số
				'client' => [
					'required'          => true,
					'validate_callback' => function($param) {
						return is_numeric($param);
					},
					'sanitize_callback' => 'absint',
				],
				'efurniture' => [
					'required'          => true,
					'validate_callback' => function($param) {
						return is_numeric($param);
					},
					'sanitize_callback' => 'absint',
				]
			]
		]);

		register_rest_route('theme-api/v1', '/efurniture/update', [
			'methods' => WP_REST_Server::CREATABLE,
			'callback' => [$this, 'update_efurniture'],
			'permission_callback' => [$this, 'check_permission'],
		]);

		register_rest_route('theme-api/v1', '/efurniture/check-uploaded-chunks', [
			'methods' => WP_REST_Server::READABLE,
			'callback' => [$this, 'check_uploaded_chunks'],
			'permission_callback' => [$this, 'check_permission'],
		]);

		register_rest_route('theme-api/v1', '/efurniture/chunk-upload', [
			'methods' => WP_REST_Server::CREATABLE,
			'callback' => [$this, 'chunk_upload'],
			'permission_callback' => [$this, 'check_permission'],
		]);

		register_rest_route('theme-api/v1', '/efurniture/toggle-hide', [
			'methods' => WP_REST_Server::CREATABLE,
			'callback' => [$this, 'efurniture_toggle_hide'],
			'permission_callback' => [$this, 'check_permission'],
			'args' => [ // làm sạch tham số
				'client' => [
					'required'          => true,
					'validate_callback' => function($param) {
						return is_numeric($param);
					},
					'sanitize_callback' => 'absint',
				],
				'efurniture' => [
					'required'          => true,
					'validate_callback' => function($param) {
						return is_numeric($param);
					},
					'sanitize_callback' => 'absint',
				]
			]
		]);

		register_rest_route('theme-api/v1', '/efurniture/toggle', [
			'methods' => WP_REST_Server::CREATABLE,
			'callback' => [$this, 'efurniture_toggle'],
			'permission_callback' => [$this, 'check_permission'],
			'args' => [ // làm sạch tham số
				'client' => [
					'required'          => true,
					'validate_callback' => function($param) {
						return is_numeric($param);
					},
					'sanitize_callback' => 'absint',
				],
				'efurniture' => [
					'required'          => true,
					'validate_callback' => function($param) {
						return is_numeric($param);
					},
					'sanitize_callback' => 'absint',
				]
			]
		]);

		register_rest_route('theme-api/v1', '/efurniture/sort', [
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

		register_rest_route('theme-api/v1', '/efurniture/arrange-item', [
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

		$efurniture = get_post( $id );

		if(!($efurniture instanceof \WP_Post)) {
			return new WP_Error(
				'rest_efurniture_incorrect',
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

	public function efurniture_toggle(\WP_REST_Request $request) {
		$client = $request->get_param('client');
		$efurniture = $request->get_param('efurniture');

		$client_term = get_term_by( 'term_id', $client, 'passwords' );
		$efurniture_post = get_post($efurniture);

		if ($client_term === false) {
			return new WP_Error(
				'rest_client_not_found',
				'Chủ đầu tư không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		if (!$efurniture_post || $efurniture_post->post_type !== 'efurniture') {
			return new WP_Error(
				'rest_efurniture_not_found',
				'Phần tử không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		$response = 0;
		
		$efurniture_removed = get_term_meta($client, 'efurniture_removed', true);
		if(empty($efurniture_removed)) $efurniture_removed = [];

		if(in_array($efurniture, $efurniture_removed)) {
			unset($efurniture_removed[array_search($efurniture, $efurniture_removed)]);
			$response = -1;
		} else {
			$efurniture_removed[] = $efurniture;
			$response = 1;
		}

		update_term_meta($client, 'efurniture_removed', $efurniture_removed);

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

	public function efurniture_toggle_hide(\WP_REST_Request $request) {
		$client = $request->get_param('client');
		$efurniture = $request->get_param('efurniture');

		$client_term = get_term_by( 'term_id', $client, 'passwords' );
		$efurniture_post = get_post($efurniture);

		if ($client_term === false) {
			return new WP_Error(
				'rest_client_not_found',
				'Chủ đầu tư không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		if (!$efurniture_post || $efurniture_post->post_type !== 'efurniture') {
			return new WP_Error(
				'rest_efurniture_not_found',
				'Phần tử không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		$response = 0;
		
		$efurniture_hide = get_term_meta($client, 'efurniture_hide', true);
		if(empty($efurniture_hide)) $efurniture_hide = [];

		if(in_array($efurniture, $efurniture_hide)) {
			unset($efurniture_hide[array_search($efurniture, $efurniture_hide)]);
			$response = -1;
		} else {
			$efurniture_hide[] = $efurniture;
			$response = 1;
		}

		update_term_meta($client, 'efurniture_hide', $efurniture_hide);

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
		$response_data = [
			'completed' => false,
			'url' => '',
			'file_id' => '',
			'filename' => '',
			'msg' => ''
		];

		$client = $request->has_param('client')?absint($request->get_param('client')):0;
		$efurniture = $request->has_param('efurniture')?absint($request->get_param('efurniture')):0;

		$client_term = get_term_by( 'term_id', $client, 'passwords' );
		$efurniture_post = get_post($efurniture);

		if ($client_term === false) {
			return new WP_Error(
				'rest_client_not_found',
				'Chủ đầu tư không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		if (!$efurniture_post || $efurniture_post->post_type !== 'efurniture') {
			return new WP_Error(
				'rest_efurniture_not_found',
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
				$efurniture_data = $this->get_efurniture_data_from_data($efurniture, $data);

				if($efurniture_data['file_id']) wp_delete_attachment($efurniture_data['file_id'], true);

				$efurniture_data['file_id'] = $attach_id;

				$data[$efurniture] = $efurniture_data;

				$this->set_data($client, $data);

				// Trả về ID hoặc URL nếu bạn cần xử lý tiếp
				$file_url = wp_get_attachment_url($attach_id);
				$response_data['completed'] = true;
				$response_data['url'] = $file_url;
				$response_data['filename'] = $fileName;
				$response_data['file_id'] = $attach_id;
			} else {
				$response_data['msg'] = $attach_id->get_error_message();
			}
		}

		return new WP_REST_Response(
			[
				'success' => true,
				'message' => 'Kết quả đã sẵn sàng',
				'data'    => $response_data,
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

	public function update_efurniture(\WP_REST_Request $request) {
		
		$client = $request->has_param('client')?absint($request->get_param('client')):0;
		$efurniture = $request->has_param('efurniture')?absint($request->get_param('efurniture')):0;

		$client_term = get_term_by( 'term_id', $client, 'passwords' );
		$efurniture_post = get_post($efurniture);

		if ($client_term === false) {
			return new WP_Error(
				'rest_client_not_found',
				'Chủ đầu tư không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		if (!$efurniture_post || $efurniture_post->post_type !== 'efurniture') {
			return new WP_Error(
				'rest_efurniture_not_found',
				'Phần tử không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		$required_content = $request->has_param('required_content')?wp_kses_post($request->get_param('required_content')):'';
		$efurniture_value = $request->has_param('efurniture_value')?sanitize_text_field($request->get_param('efurniture_value')):'';
		$efurniture_unit = $request->has_param('efurniture_unit')?sanitize_text_field($request->get_param('efurniture_unit')):'';
		$efurniture_zalo = $request->has_param('efurniture_zalo')?sanitize_text_field($request->get_param('efurniture_zalo')):'';
		$efurniture_url = $request->has_param('efurniture_url')?sanitize_url($request->get_param('efurniture_url')):'';
		$efurniture_url2 = $request->has_param('efurniture_url2')?sanitize_url($request->get_param('efurniture_url2')):'';
		$efurniture_url3 = $request->has_param('efurniture_url3')?sanitize_url($request->get_param('efurniture_url3')):'';
		$efurniture_url4 = $request->has_param('efurniture_url4')?sanitize_url($request->get_param('efurniture_url4')):'';
		$efurniture_url5 = $request->has_param('efurniture_url5')?sanitize_url($request->get_param('efurniture_url5')):'';
		$efurniture_url6 = $request->has_param('efurniture_url6')?sanitize_url($request->get_param('efurniture_url6')):'';
		$efurniture_url7 = $request->has_param('efurniture_url7')?sanitize_url($request->get_param('efurniture_url7')):'';
		$efurniture_url8 = $request->has_param('efurniture_url8')?sanitize_url($request->get_param('efurniture_url8')):'';
		$efurniture_url9 = $request->has_param('efurniture_url9')?sanitize_url($request->get_param('efurniture_url9')):'';
		$efurniture_url10 = $request->has_param('efurniture_url10')?sanitize_url($request->get_param('efurniture_url10')):'';
		
		$efurniture_file_id = $request->has_param('efurniture_file_id')?absint($request->get_param('efurniture_file_id')):'';
		
		$efurniture_required_label = $request->has_param('efurniture_required_label')?sanitize_text_field($request->get_param('efurniture_required_label')):'';
		$efurniture_required = $request->has_param('efurniture_required')?sanitize_text_field($request->get_param('efurniture_required')):'';
		$efurniture_received_label = $request->has_param('efurniture_received_label')?sanitize_text_field($request->get_param('efurniture_received_label')):'';
		$efurniture_received = $request->has_param('efurniture_received')?sanitize_text_field($request->get_param('efurniture_received')):'';
		$efurniture_completed_label = $request->has_param('efurniture_completed_label')?sanitize_text_field($request->get_param('efurniture_completed_label')):'';
		$efurniture_completed = $request->has_param('efurniture_completed')?sanitize_text_field($request->get_param('efurniture_completed')):'';
		$efurniture_sent_label = $request->has_param('efurniture_sent_label')?sanitize_text_field($request->get_param('efurniture_sent_label')):'';
		$efurniture_sent = $request->has_param('efurniture_sent')?sanitize_text_field($request->get_param('efurniture_sent')):'';

		$efurniture_file1 = $request->has_param('efurniture_file1')?absint($request->get_param('efurniture_file1')):'';
		$efurniture_file2 = $request->has_param('efurniture_file2')?absint($request->get_param('efurniture_file2')):'';
		$efurniture_file3 = $request->has_param('efurniture_file3')?absint($request->get_param('efurniture_file3')):'';
		$efurniture_file4 = $request->has_param('efurniture_file4')?absint($request->get_param('efurniture_file4')):'';
		$efurniture_file5 = $request->has_param('efurniture_file5')?absint($request->get_param('efurniture_file5')):'';
		$efurniture_file6 = $request->has_param('efurniture_file6')?absint($request->get_param('efurniture_file6')):'';
		$efurniture_file7 = $request->has_param('efurniture_file7')?absint($request->get_param('efurniture_file7')):'';
		$efurniture_file8 = $request->has_param('efurniture_file8')?absint($request->get_param('efurniture_file8')):'';
		$efurniture_file9 = $request->has_param('efurniture_file9')?absint($request->get_param('efurniture_file9')):'';
		$efurniture_file10 = $request->has_param('efurniture_file10')?absint($request->get_param('efurniture_file10')):'';
		

		$data = $this->get_data($client);
		$efurniture_data = $this->get_efurniture_data_from_data($efurniture, $data);

		$new_efurniture_data = [
			'required_content' => $required_content,
			'required_label' => $efurniture_required_label,
			'required' => $efurniture_required,
			'received_label' => $efurniture_received_label,
			'received' => $efurniture_received,
			'completed_label' => $efurniture_completed_label,
			'completed' => $efurniture_completed,
			'sent_label' => $efurniture_sent_label,
			'sent' => $efurniture_sent,
			'value' => $efurniture_value,
			'unit' => $efurniture_unit,
			'zalo' => $efurniture_zalo,
			'file1' => $efurniture_file1,
			'file2' => $efurniture_file2,
			'file3' => $efurniture_file3,
			'file4' => $efurniture_file4,
			'file5' => $efurniture_file5,
			'file6' => $efurniture_file6,
			'file7' => $efurniture_file7,
			'file8' => $efurniture_file8,
			'file9' => $efurniture_file9,
			'file10' => $efurniture_file10,
			'url' => $efurniture_url,
			'url2' => $efurniture_url2,
			'url3' => $efurniture_url3,
			'url4' => $efurniture_url4,
			'url5' => $efurniture_url5,
			'url6' => $efurniture_url6,
			'url7' => $efurniture_url7,
			'url8' => $efurniture_url8,
			'url9' => $efurniture_url9,
			'url10' => $efurniture_url10,
			'file_id' => ($efurniture_file_id!=0)?$efurniture_file_id:'',
		];

		if($new_efurniture_data['file_id']=='' || $new_efurniture_data['file_id']==0) {
			if(isset($efurniture_data['file_id']) && $efurniture_data['file_id']) wp_delete_attachment($efurniture_data['file_id'], true);
		}

		$data[$efurniture] = $new_efurniture_data;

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

	public function get_info(\WP_REST_Request $request) {

		$client = $request->get_param('client');
		$efurniture = $request->get_param('efurniture');

		$client_term = get_term_by( 'term_id', $client, 'passwords' );
		$efurniture_post = get_post($efurniture);

		if ($client_term === false) {
			return new WP_Error(
				'rest_client_not_found',
				'Chủ đầu tư không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		if (!$efurniture_post || $efurniture_post->post_type !== 'efurniture') {
			return new WP_Error(
				'rest_efurniture_not_found',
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

		$default_data = $this->get_default_data($efurniture);

		$efurniture_data = $this->get_efurniture_data($efurniture, $client);

		$response['zalo'] = ($efurniture_data['zalo'])?'<a class="btn btn-sm btn-danger btn-shadow fw-bold ms-1" href="'.esc_url($efurniture_data['zalo']).'" target="_blank">Zalo</a>':'';
		$response['zalo'] .= ($default_data['zalo'])?'<a class="btn btn-sm btn-primary btn-shadow fw-bold ms-1" href="'.esc_url($default_data['zalo']).'" target="_blank">Zalo</a>':'';

		if($efurniture_data['file_id']) {
			$attachment_url = wp_get_attachment_url($efurniture_data['file_id']);
			if($attachment_url) {
				$response['file'] = '<a class="btn-shadow btn btn-sm btn-danger fw-bold me-1" href="'.esc_url($attachment_url).'" target="_blank">DỰ TOÁN</a>';
			}
		} elseif(isset($default_data['file']['attachment_id'])) {
			$attachment_url = wp_get_attachment_url($default_data['file']['attachment_id']);
			if($attachment_url) {
				$response['file'] = '<a class="btn-shadow btn btn-sm btn-primary fw-bold me-1" href="'.esc_url($attachment_url).'" target="_blank">DỰ TOÁN</a>';
			}
		}
		
		$response['required'] = (isset($efurniture_data['required']) && $efurniture_data['required']!='')?'<div class="bg-danger" title="'.esc_attr($efurniture_data['required_label']).'">'.esc_html(date('d/m', strtotime($efurniture_data['required']))).'</div>':'';
		$response['received'] = (isset($efurniture_data['received']) && $efurniture_data['received']!='')?'<div class="bg-danger" title="'.esc_attr($efurniture_data['received_label']).'">'.esc_html(date('d/m', strtotime($efurniture_data['received']))).'</div>':'';
		$response['completed'] = (isset($efurniture_data['completed']) && $efurniture_data['completed']!='')?'<div class="bg-danger" title="'.esc_attr($efurniture_data['completed_label']).'">'.esc_html(date('d/m', strtotime($efurniture_data['completed']))).'</div>':'';
		$response['sent'] = (isset($efurniture_data['sent']) && $efurniture_data['sent']!='')?'<div class="bg-danger" title="'.esc_attr($efurniture_data['sent_label']).'">'.esc_html(date('d/m', strtotime($efurniture_data['sent']))).'</div>':'';

		ob_start();
		
		if($efurniture_data['required_content']!='') {
			$required_content = '<div class="copy-text">'.wp_format_content($efurniture_data['required_content']).'</div><div class="text-end mb-3"><a class="zalo-copy btn btn-sm btn-primary" href="#">Copy</a></div>';
			?>
			<button type="button" class="btn-shadow btn btn-sm btn-danger fw-bold me-1" data-bs-toggle="popover" data-bs-title="Nội dung áp dụng" data-bs-content="<?=esc_attr($required_content)?>" data-bs-html="true" data-bs-sanitize="false">ÁP DỤNG</button>
			<?php
		}

		$response['required_content'] = ob_get_clean();

		ob_start();
		?>
		<div class="efurniture-title pt-3 mb-1 fs-5 text-green text-uppercase">
			<?php echo esc_html(get_the_title( $efurniture )); ?>
		</div>
		
		<?php
		$efurniture_value = ($efurniture_data['value']!='')?$efurniture_data['value']:$default_data['value'];
		if($efurniture_value!='') {
			$phone_number_2 = sanitize_phone_number($efurniture_value);
			?>
			<div class="efurniture-value mb-1 d-flex justify-content-center align-items-center flex-wrap">
				<span class="text-<?=(($efurniture_data['value']!='')?'red':'yellow')?> fw-bold"><?php echo esc_html($efurniture_value); ?></span>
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
		
		$efurniture_unit = ($efurniture_data['unit']!='')?$efurniture_data['unit']:$default_data['unit'];
		if($efurniture_unit) {
		?>
		<div class="efurniture-unit mb-1">
			<div class="text-<?=(($efurniture_data['unit']!='')?'red':'yellow')?> fw-bold"><?php echo esc_html($efurniture_unit); ?></div>
		</div>
		<?php
		}
		?>

		<div class="d-flex flex-wrap justify-content-center efurniture-url mb-3">
			<?php
			if($efurniture_data['file1']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1 text-yellow" href="<?=esc_url(wp_get_attachment_url($efurniture_data['file1']))?>" target="_blank">Slice 1</a>
				<?php
			}
			if(isset($efurniture_data['url']) && $efurniture_data['url']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($efurniture_data['url'])?>" target="_blank">Link 1</a>
				<?php
			}
			if($efurniture_data['file2']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1 text-yellow" href="<?=esc_url(wp_get_attachment_url($efurniture_data['file2']))?>" target="_blank">Slice 2</a>
				<?php
			}
			if(isset($efurniture_data['url2']) && $efurniture_data['url2']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($efurniture_data['url2'])?>" target="_blank">Link 2</a>
				<?php
			}
			if($efurniture_data['file3']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1 text-yellow" href="<?=esc_url(wp_get_attachment_url($efurniture_data['file3']))?>" target="_blank">Slice 3</a>
				<?php
			}
			if(isset($efurniture_data['url3']) && $efurniture_data['url3']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($efurniture_data['url3'])?>" target="_blank">Link 3</a>
				<?php
			}
			if($efurniture_data['file4']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1 text-yellow" href="<?=esc_url(wp_get_attachment_url($efurniture_data['file4']))?>" target="_blank">Slice 4</a>
				<?php
			}
			if(isset($efurniture_data['url4']) && $efurniture_data['url4']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($efurniture_data['url4'])?>" target="_blank">Link 4</a>
				<?php
			}
			if($efurniture_data['file5']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1 text-yellow" href="<?=esc_url(wp_get_attachment_url($efurniture_data['file5']))?>" target="_blank">Slice 5</a>
				<?php
			}
			if(isset($efurniture_data['url5']) && $efurniture_data['url5']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($efurniture_data['url5'])?>" target="_blank">Link 5</a>
				<?php
			}
			if($efurniture_data['file6']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1 text-yellow" href="<?=esc_url(wp_get_attachment_url($efurniture_data['file6']))?>" target="_blank">Slice 6</a>
				<?php
			}
			if(isset($efurniture_data['url6']) && $efurniture_data['url6']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($efurniture_data['url6'])?>" target="_blank">Link 6</a>
				<?php
			}
			if($efurniture_data['file7']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1 text-yellow" href="<?=esc_url(wp_get_attachment_url($efurniture_data['file7']))?>" target="_blank">Slice 7</a>
				<?php
			}
			if(isset($efurniture_data['url7']) && $efurniture_data['url7']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($efurniture_data['url7'])?>" target="_blank">Link 7</a>
				<?php
			}
			if($efurniture_data['file8']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1 text-yellow" href="<?=esc_url(wp_get_attachment_url($efurniture_data['file8']))?>" target="_blank">Slice 8</a>
				<?php
			}
			if(isset($efurniture_data['url8']) && $efurniture_data['url8']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($efurniture_data['url8'])?>" target="_blank">Link 8</a>
				<?php
			}
			if($efurniture_data['file9']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1 text-yellow" href="<?=esc_url(wp_get_attachment_url($efurniture_data['file9']))?>" target="_blank">Slice 9</a>
				<?php
			}
			if(isset($efurniture_data['url9']) && $efurniture_data['url9']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($efurniture_data['url9'])?>" target="_blank">Link 9</a>
				<?php
			}
			if($efurniture_data['file10']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1 text-yellow" href="<?=esc_url(wp_get_attachment_url($efurniture_data['file10']))?>" target="_blank">Slice 10</a>
				<?php
			}
			if(isset($efurniture_data['url10']) && $efurniture_data['url10']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($efurniture_data['url10'])?>" target="_blank">Link 10</a>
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
		$client = $request->get_param('client');
		$efurniture = $request->get_param('efurniture');

		$client_term = get_term_by( 'term_id', $client, 'passwords' );
		$efurniture_post = get_post($efurniture);

		if ($client_term === false) {
			return new WP_Error(
				'rest_client_not_found',
				'Chủ đầu tư không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		if (!$efurniture_post || $efurniture_post->post_type !== 'efurniture') {
			return new WP_Error(
				'rest_efurniture_not_found',
				'Phần tử không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		$efurniture_data = $this->get_efurniture_data($efurniture, $client);

		$file_url = (isset($efurniture_data['file_id']) && $efurniture_data['file_id']!='')?wp_get_attachment_url($efurniture_data['file_id']):'';
		ob_start();
		?>
		<form id="frm-edit-efurniture" method="POST" action="" enctype="multipart/form-data">
			<input type="hidden" id="client" name="client" value="<?=$client?>">
			<input type="hidden" id="efurniture" name="efurniture" value="<?=$efurniture?>">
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
								'editor_height' => '510',
								'tinymce'       => [
									'toolbar1' => 'bold,italic,underline,alignleft,aligncenter,alignright,alignjustify,link,unlink,bullist,numlist,undo,redo,fullscreen',
									'toolbar2' => 'fontsizeselect,forecolor,pastetext,removeformat,charmap',
									'content_style' => 'body { font-family: Arial, Helvetica, sans-serif; font-size: 16px; }',
									'fontsize_formats' => "8px 10px 12px 14px 16px 18px 20px 22px 24px 26px 28px 30px 32px 34px 36px 38px 40px 48px"
								],

							];
							wp_editor( $efurniture_data['required_content'], 'required_content', $settings);
							?>
							<input type="hidden" id="required_content_settings" value="<?=esc_attr(json_encode($settings))?>">
						</div>
					</div>
				</div>
				<div class="col-lg-5">
					<div class="h-100">
						<div class="sticky-top">
							<div class="mb-3">
								<input class="form-control mb-2" type="text" value="<?php echo ($efurniture_data['required_label']!='')?esc_html($efurniture_data['required_label']):''; ?>" name="efurniture_required_label" id="efurniture_required_label" placeholder="Ghi chú ngày 1">
								<input class="form-control" type="date" value="<?php echo ($efurniture_data['required']!='')?esc_html(date('Y-m-d', strtotime($efurniture_data['required']))):''; ?>" name="efurniture_required" id="efurniture_required">
							</div>
							<div class="mb-3">
								<input class="form-control mb-2" type="text" value="<?php echo ($efurniture_data['received_label']!='')?esc_html($efurniture_data['received_label']):''; ?>" name="efurniture_received_label" id="efurniture_received_label" placeholder="Ghi chú ngày 2">
								<input class="form-control" type="date" value="<?php echo ($efurniture_data['received']!='')?esc_html(date('Y-m-d', strtotime($efurniture_data['received']))):''; ?>" name="efurniture_received" id="efurniture_received">
							</div>
							<div class="mb-3">
								<input class="form-control mb-2" type="text" value="<?php echo ($efurniture_data['completed_label']!='')?esc_html($efurniture_data['completed_label']):''; ?>" name="efurniture_completed_label" id="efurniture_completed_label" placeholder="Ghi chú ngày 3">
								<input class="form-control" type="date" value="<?php echo ($efurniture_data['completed']!='')?esc_html(date('Y-m-d', strtotime($efurniture_data['completed']))):''; ?>" name="efurniture_completed" id="efurniture_completed">
							</div>
							<div class="mb-3">
								<input class="form-control mb-2" type="text" value="<?php echo ($efurniture_data['sent_label']!='')?esc_html($efurniture_data['sent_label']):''; ?>" name="efurniture_sent_label" id="efurniture_sent_label" placeholder="Ghi chú ngày 4">
								<input class="form-control" type="date" value="<?php echo ($efurniture_data['sent']!='')?esc_html(date('Y-m-d', strtotime($efurniture_data['sent']))):''; ?>" name="efurniture_sent" id="efurniture_sent">
							</div>
							<div class="mb-3">
								Tên - Số điện thoại
								<input type="text" id="efurniture_value" name="efurniture_value" class="form-control" value="<?php echo esc_attr($efurniture_data['value']); ?>">
							</div>
							<div class="mb-3">
								Người kết nối
								<input type="text" id="efurniture_unit" name="efurniture_unit" class="form-control" value="<?php echo esc_attr($efurniture_data['unit']); ?>">
							</div>
							<div class="mb-3">
								Link nhóm zalo
								<input type="text" id="efurniture_zalo" name="efurniture_zalo" class="form-control" value="<?php echo esc_attr($efurniture_data['zalo']); ?>">
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="row">
				<div class="col mb-3">
					Slice 1
					<div class="efurniture-file-upload-wrap d-flex border p-1">
						<input type="hidden" class="efurniture_file" name="efurniture_file1" value="<?php echo ($efurniture_data['file1'])?absint($efurniture_data['file1']):''; ?>">
						<div class="flex-grow-1 file_preview">
							<div class="d-flex align-items-start flex-wrap">
								<span class="filename">
								<?php
								if($efurniture_data['file1']) {
									echo esc_html(basename(wp_get_attachment_url($efurniture_data['file1'])));
								}
								?>
								</span>
								<a href="javascript:;" class="fileremove text-red ms-2<?php echo ($efurniture_data['file1'])?'':' hide'; ?>"><span class="dashicons dashicons-dismiss"></span></a>
							</div>
						</div>
						<div class=""><button type="button" class="btn btn-sm btn-danger efurniture_file_upload_button text-nowrap">Tải lên</button></div>
					</div>
				</div>
				<div class="col mb-3">
					Link dự toán 1
					<input type="text" id="efurniture_url" name="efurniture_url" class="form-control" value="<?php echo ($efurniture_data['url'])?esc_url($efurniture_data['url']):''; ?>">
				</div>
			</div>
			<div class="row">
				<div class="col mb-3">
					Slice 2
					<div class="efurniture-file-upload-wrap d-flex border p-1">
						<input type="hidden" class="efurniture_file" name="efurniture_file2" value="<?php echo ($efurniture_data['file2'])?absint($efurniture_data['file2']):''; ?>">
						<div class="flex-grow-1 file_preview">
							<div class="d-flex align-items-start flex-wrap">
								<span class="filename">
								<?php
								if($efurniture_data['file2']) {
									echo esc_html(basename(wp_get_attachment_url($efurniture_data['file2'])));
								}
								?>
								</span>
								<a href="javascript:;" class="fileremove text-red ms-2<?php echo ($efurniture_data['file2'])?'':' hide'; ?>"><span class="dashicons dashicons-dismiss"></span></a>
							</div>
						</div>
						<div class=""><button type="button" class="btn btn-sm btn-danger efurniture_file_upload_button text-nowrap">Tải lên</button></div>
					</div>
				</div>
				<div class="col mb-3">
					Link dự toán 2
					<input type="text" id="efurniture_url2" name="efurniture_url2" class="form-control" value="<?php echo ($efurniture_data['url2'])?esc_url($efurniture_data['url2']):''; ?>">
				</div>
			</div>
			<div class="row">
				<div class="col mb-3">
					Slice 3
					<div class="efurniture-file-upload-wrap d-flex border p-1">
						<input type="hidden" class="efurniture_file" name="efurniture_file3" value="<?php echo ($efurniture_data['file3'])?absint($efurniture_data['file3']):''; ?>">
						<div class="flex-grow-1 file_preview">
							<div class="d-flex align-items-start flex-wrap">
								<span class="filename">
								<?php
								if($efurniture_data['file3']) {
									echo esc_html(basename(wp_get_attachment_url($efurniture_data['file3'])));
								}
								?>
								</span>
								<a href="javascript:;" class="fileremove text-red ms-2<?php echo ($efurniture_data['file3'])?'':' hide'; ?>"><span class="dashicons dashicons-dismiss"></span></a>
							</div>
						</div>
						<div class=""><button type="button" class="btn btn-sm btn-danger efurniture_file_upload_button text-nowrap">Tải lên</button></div>
					</div>
				</div>
				<div class="col mb-3">
					Link dự toán 3
					<input type="text" id="efurniture_url3" name="efurniture_url3" class="form-control" value="<?php echo ($efurniture_data['url3'])?esc_url($efurniture_data['url3']):''; ?>">
				</div>
			</div>
			<div class="row">
				<div class="col mb-3">
					Slice 4
					<div class="efurniture-file-upload-wrap d-flex border p-1">
						<input type="hidden" class="efurniture_file" name="efurniture_file4" value="<?php echo ($efurniture_data['file4'])?absint($efurniture_data['file4']):''; ?>">
						<div class="flex-grow-1 file_preview">
							<div class="d-flex align-items-start flex-wrap">
								<span class="filename">
								<?php
								if($efurniture_data['file4']) {
									echo esc_html(basename(wp_get_attachment_url($efurniture_data['file4'])));
								}
								?>
								</span>
								<a href="javascript:;" class="fileremove text-red ms-2<?php echo ($efurniture_data['file4'])?'':' hide'; ?>"><span class="dashicons dashicons-dismiss"></span></a>
							</div>
						</div>
						<div class=""><button type="button" class="btn btn-sm btn-danger efurniture_file_upload_button text-nowrap">Tải lên</button></div>
					</div>
				</div>
				<div class="col mb-3">
					Link dự toán 4
					<input type="text" id="efurniture_url4" name="efurniture_url4" class="form-control" value="<?php echo ($efurniture_data['url4'])?esc_url($efurniture_data['url4']):''; ?>">
				</div>
			</div>
			<div class="row">
				<div class="col mb-3">
					Slice 5
					<div class="efurniture-file-upload-wrap d-flex border p-1">
						<input type="hidden" class="efurniture_file" name="efurniture_file5" value="<?php echo ($efurniture_data['file5'])?absint($efurniture_data['file5']):''; ?>">
						<div class="flex-grow-1 file_preview">
							<div class="d-flex align-items-start flex-wrap">
								<span class="filename">
								<?php
								if($efurniture_data['file5']) {
									echo esc_html(basename(wp_get_attachment_url($efurniture_data['file5'])));
								}
								?>
								</span>
								<a href="javascript:;" class="fileremove text-red ms-2<?php echo ($efurniture_data['file5'])?'':' hide'; ?>"><span class="dashicons dashicons-dismiss"></span></a>
							</div>
						</div>
						<div class=""><button type="button" class="btn btn-sm btn-danger efurniture_file_upload_button text-nowrap">Tải lên</button></div>
					</div>
				</div>
				<div class="col mb-3">
					Link dự toán 5
					<input type="text" id="efurniture_url5" name="efurniture_url5" class="form-control" value="<?php echo ($efurniture_data['url5'])?esc_url($efurniture_data['url5']):''; ?>">
				</div>
			</div>
			<div class="row">
				<div class="col mb-3">
					Slice 6
					<div class="efurniture-file-upload-wrap d-flex border p-1">
						<input type="hidden" class="efurniture_file" name="efurniture_file6" value="<?php echo ($efurniture_data['file6'])?absint($efurniture_data['file6']):''; ?>">
						<div class="flex-grow-1 file_preview">
							<div class="d-flex align-items-start flex-wrap">
								<span class="filename">
								<?php
								if($efurniture_data['file6']) {
									echo esc_html(basename(wp_get_attachment_url($efurniture_data['file6'])));
								}
								?>
								</span>
								<a href="javascript:;" class="fileremove text-red ms-2<?php echo ($efurniture_data['file6'])?'':' hide'; ?>"><span class="dashicons dashicons-dismiss"></span></a>
							</div>
						</div>
						<div class=""><button type="button" class="btn btn-sm btn-danger efurniture_file_upload_button text-nowrap">Tải lên</button></div>
					</div>
				</div>
				<div class="col mb-3">
					Link dự toán 6
					<input type="text" id="efurniture_url6" name="efurniture_url6" class="form-control" value="<?php echo ($efurniture_data['url6'])?esc_url($efurniture_data['url6']):''; ?>">
				</div>
			</div>
			<div class="row">
				<div class="col mb-3">
					Slice 7
					<div class="efurniture-file-upload-wrap d-flex border p-1">
						<input type="hidden" class="efurniture_file" name="efurniture_file7" value="<?php echo ($efurniture_data['file7'])?absint($efurniture_data['file7']):''; ?>">
						<div class="flex-grow-1 file_preview">
							<div class="d-flex align-items-start flex-wrap">
								<span class="filename">
								<?php
								if($efurniture_data['file7']) {
									echo esc_html(basename(wp_get_attachment_url($efurniture_data['file7'])));
								}
								?>
								</span>
								<a href="javascript:;" class="fileremove text-red ms-2<?php echo ($efurniture_data['file7'])?'':' hide'; ?>"><span class="dashicons dashicons-dismiss"></span></a>
							</div>
						</div>
						<div class=""><button type="button" class="btn btn-sm btn-danger efurniture_file_upload_button text-nowrap">Tải lên</button></div>
					</div>
				</div>
				<div class="col mb-3">
					Link dự toán 7
					<input type="text" id="efurniture_url7" name="efurniture_url7" class="form-control" value="<?php echo ($efurniture_data['url7'])?esc_url($efurniture_data['url7']):''; ?>">
				</div>
			</div>
			<div class="row">
				<div class="col mb-3">
					Slice 8
					<div class="efurniture-file-upload-wrap d-flex border p-1">
						<input type="hidden" class="efurniture_file" name="efurniture_file8" value="<?php echo ($efurniture_data['file8'])?absint($efurniture_data['file8']):''; ?>">
						<div class="flex-grow-1 file_preview">
							<div class="d-flex align-items-start flex-wrap">
								<span class="filename">
								<?php
								if($efurniture_data['file8']) {
									echo esc_html(basename(wp_get_attachment_url($efurniture_data['file8'])));
								}
								?>
								</span>
								<a href="javascript:;" class="fileremove text-red ms-2<?php echo ($efurniture_data['file8'])?'':' hide'; ?>"><span class="dashicons dashicons-dismiss"></span></a>
							</div>
						</div>
						<div class=""><button type="button" class="btn btn-sm btn-danger efurniture_file_upload_button text-nowrap">Tải lên</button></div>
					</div>
				</div>
				<div class="col mb-3">
					Link dự toán 8
					<input type="text" id="efurniture_url8" name="efurniture_url8" class="form-control" value="<?php echo ($efurniture_data['url8'])?esc_url($efurniture_data['url8']):''; ?>">
				</div>
			</div>
			<div class="row">
				<div class="col mb-3">
					Slice 9
					<div class="efurniture-file-upload-wrap d-flex border p-1">
						<input type="hidden" class="efurniture_file" name="efurniture_file9" value="<?php echo ($efurniture_data['file9'])?absint($efurniture_data['file9']):''; ?>">
						<div class="flex-grow-1 file_preview">
							<div class="d-flex align-items-start flex-wrap">
								<span class="filename">
								<?php
								if($efurniture_data['file9']) {
									echo esc_html(basename(wp_get_attachment_url($efurniture_data['file9'])));
								}
								?>
								</span>
								<a href="javascript:;" class="fileremove text-red ms-2<?php echo ($efurniture_data['file9'])?'':' hide'; ?>"><span class="dashicons dashicons-dismiss"></span></a>
							</div>
						</div>
						<div class=""><button type="button" class="btn btn-sm btn-danger efurniture_file_upload_button text-nowrap">Tải lên</button></div>
					</div>
				</div>
				<div class="col mb-3">
					Link dự toán 9
					<input type="text" id="efurniture_url9" name="efurniture_url9" class="form-control" value="<?php echo ($efurniture_data['url9'])?esc_url($efurniture_data['url9']):''; ?>">
				</div>
			</div>
			<div class="row">
				<div class="col mb-3">
					Slice 10
					<div class="efurniture-file-upload-wrap d-flex border p-1">
						<input type="hidden" class="efurniture_file" name="efurniture_file10" value="<?php echo ($efurniture_data['file10'])?absint($efurniture_data['file10']):''; ?>">
						<div class="flex-grow-1 file_preview">
							<div class="d-flex align-items-start flex-wrap">
								<span class="filename">
								<?php
								if($efurniture_data['file10']) {
									echo esc_html(basename(wp_get_attachment_url($efurniture_data['file10'])));
								}
								?>
								</span>
								<a href="javascript:;" class="fileremove text-red ms-2<?php echo ($efurniture_data['file10'])?'':' hide'; ?>"><span class="dashicons dashicons-dismiss"></span></a>
							</div>
						</div>
						<div class=""><button type="button" class="btn btn-sm btn-danger efurniture_file_upload_button text-nowrap">Tải lên</button></div>
					</div>
				</div>
				<div class="col mb-3">
					Link dự toán 10
					<input type="text" id="efurniture_url10" name="efurniture_url10" class="form-control" value="<?php echo ($efurniture_data['url10'])?esc_url($efurniture_data['url10']):''; ?>">
				</div>
			</div>
			<div class="mb-3">
				<div class="form-label mb-1">File dữ liệu</div>
				<div class="row row-cols-2 g-0 p-2 border rounded-2">
					<div class="col">
						<div id="attachment-uploaded">
							<input type="hidden" id="efurniture_file_id" name="efurniture_file_id" value="<?=esc_attr($efurniture_data['file_id'])?>">
							<div class="input-group input-group-sm">
								<div class="form-control text-truncate">
									<?php
									if($file_url) {
										echo esc_html(basename($file_url));
									}
									?>	
								</div>
								<button class="btn btn-sm btn-warning" id="efurniture_remove_file" type="button" <?php disabled( '', $efurniture_data['file_id'], true ); ?>>Xóa file</button>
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
					<label class="col d-block ps-5" for="efurniture_file">
						<div class="input-group input-group-sm">
							<div class="form-control text-nowrap text-truncate">Chọn file cần tải lên</div>
							<span class="btn btn-primary">Bấm tải lên</span>
						</div>
						<div style="width: 0;height: 0;overflow: hidden;">
							<input type="file" id="efurniture_file" name="efurniture_file" class="form-control">
						</div>
					</label>
				</div>
			</div>
			<div id="edit-efurniture-response" class="text-center"></div>
			<div class="mb-3">
				<button type="submit" class="btn btn-lg btn-danger text-uppercase fw-bold text-yellow text-nowrap d-block w-100" id="edit-efurniture-submit">Lưu lại</button>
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

	public function attachment_delete(\WP_REST_Request $request) {
		$option = $request->has_param('option')?sanitize_key($request->get_param('option')):'';
		$client = $request->has_param('client')?absint($request->get_param('client')):0;
		$efurniture = $request->has_param('efurniture')?absint($request->get_param('efurniture')):0;
		$attachment_id = $request->has_param('attachment')?absint($request->get_param('attachment')):0;

		if (!in_array($option, ['file1', 'file2', 'file3', 'file4', 'file5', 'file6', 'file7', 'file8', 'file9', 'file10', 'file_id'])) {
			return new WP_Error(
				'rest_option_incorrect',
				'Tùy chọn không hợp lệ.',
				array('status' => 404)
			);
		}

		$client_term = get_term_by( 'term_id', $client, 'passwords' );
		$efurniture_post = get_post($efurniture);

		if ($client_term === false) {
			return new WP_Error(
				'rest_client_not_found',
				'Chủ đầu tư không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		if (!$efurniture_post || $efurniture_post->post_type !== 'efurniture') {
			return new WP_Error(
				'rest_efurniture_not_found',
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
		$efurniture_data = $this->get_efurniture_data_from_data($efurniture, $data);
		$efurniture_data[$option] = '';
		$data[$efurniture] = $efurniture_data;
		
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

	public function fetch_efurniture_data(\WP_REST_Request $request) {
		$id = ($request->has_param('id'))?absint($request->get_param('id')):0;

		if (!$id) {
			return new \WP_Error(
				'rest_efurniture_not_found',
				'Thành phần không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		$efurniture = get_post($id);

		if (!$efurniture || $efurniture->post_type !== 'efurniture') {
			return new \WP_Error(
				'rest_efurniture_not_found',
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
		echo '<table class="efurniture-data table table-striped table-hover table-bordered">';
		foreach ($clients as $client) {
			$efurniture_data = $this->get_efurniture_data($id, $client->term_id);

			// 'zalo'=>'',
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
			// 'url'=>'',
			// 'url2'=>'',
			// 'url3'=>'',
			// 'url4'=>'',
			// 'url5'=>'',
			// 'url6'=>'',
			// 'url7'=>'',
			// 'url8'=>'',
			// 'url9'=>'',
			// 'url10'=>'',
			// 'file_id'=>'',

			if(
				empty($efurniture_data['zalo']) && 
				empty($efurniture_data['url']) && 
				empty($efurniture_data['url2']) &&
				empty($efurniture_data['url3']) &&
				empty($efurniture_data['url4']) &&
				empty($efurniture_data['url5']) &&
				empty($efurniture_data['url6']) &&
				empty($efurniture_data['url7']) &&
				empty($efurniture_data['url8']) &&
				empty($efurniture_data['url9']) &&
				empty($efurniture_data['url10']) &&
				!($efurniture_data['file1']>0) &&
				!($efurniture_data['file2']>0) &&
				!($efurniture_data['file3']>0) &&
				!($efurniture_data['file4']>0) &&
				!($efurniture_data['file5']>0) &&
				!($efurniture_data['file6']>0) &&
				!($efurniture_data['file7']>0) &&
				!($efurniture_data['file8']>0) &&
				!($efurniture_data['file9']>0) &&
				!($efurniture_data['file10']>0) &&
				!($efurniture_data['file_id']>0)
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
				<td><a href="<?=esc_url($efurniture_data['zalo'])?>" target="_blank"><?=esc_url($efurniture_data['zalo'])?></a></td>
			</tr>
			<tr>
				<td>Slice 1:</td>
				<td>
					<?php
					if($efurniture_data['file1']>0) {
						$attachment_url = wp_get_attachment_url($efurniture_data['file1']);
						$basename = ($attachment_url) ? basename($attachment_url) : '-';
						?>
						<div class="attachment-wrap attachment-wrap-<?=$efurniture_data['file1']?>">
							<a href="<?=esc_url($attachment_url)?>" target="_blank"><?=esc_html($basename)?></a>
							<button type="button" data-client="<?=$client->term_id?>" data-option="file1" data-efurniture="<?=$id?>" data-attachment="<?=$efurniture_data['file1']?>" data-basename="<?=esc_attr($basename)?>" class="efurniture-attachment-delete btn btn-sm btn-link text-red">Xóa</button>
						</div>
						
						<?php
					}
					?>
				</td>
			</tr>
			<tr>
				<td>Slice 2:</td>
				<td>
					<?php
					if($efurniture_data['file2']>0) {
						$attachment_url = wp_get_attachment_url($efurniture_data['file2']);
						$basename = ($attachment_url) ? basename($attachment_url) : '-';
						?>
						<div class="attachment-wrap attachment-wrap-<?=$efurniture_data['file2']?>">
							<a href="<?=esc_url($attachment_url)?>" target="_blank"><?=esc_html($basename)?></a>
							<button type="button" data-client="<?=$client->term_id?>" data-option="file2" data-efurniture="<?=$id?>" data-attachment="<?=$efurniture_data['file2']?>" data-basename="<?=esc_attr($basename)?>" class="efurniture-attachment-delete btn btn-sm btn-link text-red">Xóa</button>
						</div>
						
						<?php
					}
					?>
				</td>
			</tr>
			<tr>
				<td>Slice 3:</td>
				<td>
					<?php
					if($efurniture_data['file3']>0) {
						$attachment_url = wp_get_attachment_url($efurniture_data['file3']);
						$basename = ($attachment_url) ? basename($attachment_url) : '-';
						?>
						<div class="attachment-wrap attachment-wrap-<?=$efurniture_data['file3']?>">
							<a href="<?=esc_url($attachment_url)?>" target="_blank"><?=esc_html($basename)?></a>
							<button type="button" data-client="<?=$client->term_id?>" data-option="file3" data-efurniture="<?=$id?>" data-attachment="<?=$efurniture_data['file3']?>" data-basename="<?=esc_attr($basename)?>" class="efurniture-attachment-delete btn btn-sm btn-link text-red">Xóa</button>
						</div>
						
						<?php
					}
					?>
				</td>
			</tr>
			<tr>
				<td>Slice 4:</td>
				<td>
					<?php
					if($efurniture_data['file4']>0) {
						$attachment_url = wp_get_attachment_url($efurniture_data['file4']);
						$basename = ($attachment_url) ? basename($attachment_url) : '-';
						?>
						<div class="attachment-wrap attachment-wrap-<?=$efurniture_data['file4']?>">
							<a href="<?=esc_url($attachment_url)?>" target="_blank"><?=esc_html($basename)?></a>
							<button type="button" data-client="<?=$client->term_id?>" data-option="file4" data-efurniture="<?=$id?>" data-attachment="<?=$efurniture_data['file4']?>" data-basename="<?=esc_attr($basename)?>" class="efurniture-attachment-delete btn btn-sm btn-link text-red">Xóa</button>
						</div>
						
						<?php
					}
					?>
				</td>
			</tr>
			<tr>
				<td>Slice 5:</td>
				<td>
					<?php
					if($efurniture_data['file5']>0) {
						$attachment_url = wp_get_attachment_url($efurniture_data['file5']);
						$basename = ($attachment_url) ? basename($attachment_url) : '-';
						?>
						<div class="attachment-wrap attachment-wrap-<?=$efurniture_data['file5']?>">
							<a href="<?=esc_url($attachment_url)?>" target="_blank"><?=esc_html($basename)?></a>
							<button type="button" data-client="<?=$client->term_id?>" data-option="file5" data-efurniture="<?=$id?>" data-attachment="<?=$efurniture_data['file5']?>" data-basename="<?=esc_attr($basename)?>" class="efurniture-attachment-delete btn btn-sm btn-link text-red">Xóa</button>
						</div>
						
						<?php
					}
					?>
				</td>
			</tr>
			<tr>
				<td>Slice 6:</td>
				<td>
					<?php
					if($efurniture_data['file6']>0) {
						$attachment_url = wp_get_attachment_url($efurniture_data['file6']);
						$basename = ($attachment_url) ? basename($attachment_url) : '-';
						?>
						<div class="attachment-wrap attachment-wrap-<?=$efurniture_data['file6']?>">
							<a href="<?=esc_url($attachment_url)?>" target="_blank"><?=esc_html($basename)?></a>
							<button type="button" data-client="<?=$client->term_id?>" data-option="file6" data-efurniture="<?=$id?>" data-attachment="<?=$efurniture_data['file6']?>" data-basename="<?=esc_attr($basename)?>" class="efurniture-attachment-delete btn btn-sm btn-link text-red">Xóa</button>
						</div>
						
						<?php
					}
					?>
				</td>
			</tr>
			<tr>
				<td>Slice 7:</td>
				<td>
					<?php
					if($efurniture_data['file7']>0) {
						$attachment_url = wp_get_attachment_url($efurniture_data['file7']);
						$basename = ($attachment_url) ? basename($attachment_url) : '-';
						?>
						<div class="attachment-wrap attachment-wrap-<?=$efurniture_data['file7']?>">
							<a href="<?=esc_url($attachment_url)?>" target="_blank"><?=esc_html($basename)?></a>
							<button type="button" data-client="<?=$client->term_id?>" data-option="file7" data-efurniture="<?=$id?>" data-attachment="<?=$efurniture_data['file7']?>" data-basename="<?=esc_attr($basename)?>" class="efurniture-attachment-delete btn btn-sm btn-link text-red">Xóa</button>
						</div>
						
						<?php
					}
					?>
				</td>
			</tr>
			<tr>
				<td>Slice 8:</td>
				<td>
					<?php
					if($efurniture_data['file8']>0) {
						$attachment_url = wp_get_attachment_url($efurniture_data['file8']);
						$basename = ($attachment_url) ? basename($attachment_url) : '-';
						?>
						<div class="attachment-wrap attachment-wrap-<?=$efurniture_data['file8']?>">
							<a href="<?=esc_url($attachment_url)?>" target="_blank"><?=esc_html($basename)?></a>
							<button type="button" data-client="<?=$client->term_id?>" data-option="file8" data-efurniture="<?=$id?>" data-attachment="<?=$efurniture_data['file8']?>" data-basename="<?=esc_attr($basename)?>" class="efurniture-attachment-delete btn btn-sm btn-link text-red">Xóa</button>
						</div>
						
						<?php
					}
					?>
				</td>
			</tr>
			<tr>
				<td>Slice 9:</td>
				<td>
					<?php
					if($efurniture_data['file9']>0) {
						$attachment_url = wp_get_attachment_url($efurniture_data['file9']);
						$basename = ($attachment_url) ? basename($attachment_url) : '-';
						?>
						<div class="attachment-wrap attachment-wrap-<?=$efurniture_data['file9']?>">
							<a href="<?=esc_url($attachment_url)?>" target="_blank"><?=esc_html($basename)?></a>
							<button type="button" data-client="<?=$client->term_id?>" data-option="file9" data-efurniture="<?=$id?>" data-attachment="<?=$efurniture_data['file9']?>" data-basename="<?=esc_attr($basename)?>" class="efurniture-attachment-delete btn btn-sm btn-link text-red">Xóa</button>
						</div>
						
						<?php
					}
					?>
				</td>
			</tr>
			<tr>
				<td>Slice 10:</td>
				<td>
					<?php
					if($efurniture_data['file10']>0) {
						$attachment_url = wp_get_attachment_url($efurniture_data['file10']);
						$basename = ($attachment_url) ? basename($attachment_url) : '-';
						?>
						<div class="attachment-wrap attachment-wrap-<?=$efurniture_data['file10']?>">
							<a href="<?=esc_url($attachment_url)?>" target="_blank"><?=esc_html($basename)?></a>
							<button type="button" data-client="<?=$client->term_id?>" data-option="file10" data-efurniture="<?=$id?>" data-attachment="<?=$efurniture_data['file10']?>" data-basename="<?=esc_attr($basename)?>" class="efurniture-attachment-delete btn btn-sm btn-link text-red">Xóa</button>
						</div>
						
						<?php
					}
					?>
				</td>
			</tr>
			<tr>
				<td>Link dự toán 1:</td>
				<td><a href="<?=esc_url($efurniture_data['url'])?>" target="_blank"><?=esc_url($efurniture_data['url'])?></a></td>
			</tr>
			<tr>
				<td>Link dự toán 2:</td>
				<td><a href="<?=esc_url($efurniture_data['url2'])?>" target="_blank"><?=esc_url($efurniture_data['url2'])?></a></td>
			</tr>
			<tr>
				<td>Link dự toán 3:</td>
				<td><a href="<?=esc_url($efurniture_data['url3'])?>" target="_blank"><?=esc_url($efurniture_data['url3'])?></a></td>
			</tr>
			<tr>
				<td>Link dự toán 4:</td>
				<td><a href="<?=esc_url($efurniture_data['url4'])?>" target="_blank"><?=esc_url($efurniture_data['url4'])?></a></td>
			</tr>
			<tr>
				<td>Link dự toán 5:</td>
				<td><a href="<?=esc_url($efurniture_data['url5'])?>" target="_blank"><?=esc_url($efurniture_data['url5'])?></a></td>
			</tr>
			<tr>
				<td>Link dự toán 6:</td>
				<td><a href="<?=esc_url($efurniture_data['url6'])?>" target="_blank"><?=esc_url($efurniture_data['url6'])?></a></td>
			</tr>
			<tr>
				<td>Link dự toán 7:</td>
				<td><a href="<?=esc_url($efurniture_data['url7'])?>" target="_blank"><?=esc_url($efurniture_data['url7'])?></a></td>
			</tr>
			<tr>
				<td>Link dự toán 8:</td>
				<td><a href="<?=esc_url($efurniture_data['url8'])?>" target="_blank"><?=esc_url($efurniture_data['url8'])?></a></td>
			</tr>
			<tr>
				<td>Link dự toán 9:</td>
				<td><a href="<?=esc_url($efurniture_data['url9'])?>" target="_blank"><?=esc_url($efurniture_data['url9'])?></a></td>
			</tr>
			<tr>
				<td>Link dự toán 10:</td>
				<td><a href="<?=esc_url($efurniture_data['url10'])?>" target="_blank"><?=esc_url($efurniture_data['url10'])?></a></td>
			</tr>
			<tr>
				<td>File dữ liệu:</td>
				<td>
					<?php
					if($efurniture_data['file_id']>0) {
						$attachment_url = wp_get_attachment_url($efurniture_data['file_id']);
						$basename = ($attachment_url) ? basename($attachment_url) : '-';
						?>
						<div class="attachment-wrap attachment-wrap-<?=$efurniture_data['file_id']?>">
							<a href="<?=esc_url($attachment_url)?>" target="_blank"><?=esc_html($basename)?></a>
							<button type="button" data-client="<?=$client->term_id?>" data-option="file_id" data-efurniture="<?=$id?>" data-attachment="<?=$efurniture_data['file_id']?>" data-basename="<?=esc_attr($basename)?>" class="efurniture-attachment-delete btn btn-sm btn-link text-red">Xóa</button>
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

	public function check_permission(\WP_REST_Request $request) {
		// 1. Kiểm tra đăng nhập trước
		if (!is_user_logged_in()) {
			return new WP_Error('rest_forbidden', 'Bạn phải đăng nhập trước.', array('status' => 401));
		}

		// 4. Quyền đặc cách: Nếu là Admin thì cho qua luôn
		if (current_user_can('manage_options') || current_user_can('edit_efurnitures')) {
			return true;
		}

		// 6. Trả về mã lỗi 403 chuẩn RESTful
		return new WP_Error('rest_cannot_edit', 'Không có quyền!', array('status' => 403));
	}

	public function get_default_data($efurniture) {
		return [
			'content' => fw_get_db_post_option($efurniture, 'efurniture_content'),
			'content_voice' => fw_get_db_post_option($efurniture, 'efurniture_content_voice'),
			'value' => fw_get_db_post_option($efurniture, 'efurniture_value'),
			'unit' => fw_get_db_post_option($efurniture, 'efurniture_unit'),
			'zalo' => fw_get_db_post_option($efurniture, 'efurniture_zalo'),
			'url' => fw_get_db_post_option($efurniture, 'efurniture_url'),
			'file' => fw_get_db_post_option($efurniture, 'efurniture_file'),
			'profile' => fw_get_db_post_option($efurniture, 'efurniture_profile'),
			'sample' => fw_get_db_post_option($efurniture, 'efurniture_sample'),
			'contract' => fw_get_db_post_option($efurniture, 'efurniture_contract'),
			'pcpath' => fw_get_db_post_option($efurniture, 'efurniture_pcpath'),
		];
	}

	public function get_data($client) {
		$data = get_term_meta($client, 'efurniture', true);
		if(!is_array($data)) $data = [];
		return $data;
	}

	public function set_data($client, $data) {
		return update_term_meta( $client, 'efurniture', $data );
	}

	public function get_efurniture_data($efurniture, $client) {
		$data = $this->get_data($client);
		return $this->get_efurniture_data_from_data($efurniture,$data);
	}

	public function get_efurniture_data_from_data($efurniture, $data) {
		$efurniture_data = isset($data[$efurniture]) ? $data[$efurniture] : $this->default;
		$efurniture_data += $this->default;
		return $efurniture_data;
	}

	public function edit_modal() {
		?>
		<div class="modal fade" id="edit-efurniture" data-bs-backdrop="static" data-bs-focus="false" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="edit-efurniture-label">
			<div class="modal-dialog modal-xl modal-dialog-scrollable">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title" id="edit-efurniture-label"></h5>
						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
					</div>
					<div class="modal-body"></div>
				</div>
			</div>
		</div>
		<div class="modal fade" id="efurniture-data" tabindex="-1" role="dialog" aria-labelledby="efurniture-data-label">
			<div class="modal-dialog modal-xl modal-dialog-scrollable">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title" id="efurniture-data-label"></h5>
						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
					</div>
					<div class="modal-body">Đang tải...</div>
				</div>
			</div>
		</div>
		<?php
	}
}
