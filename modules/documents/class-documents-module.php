<?php
/**
 * Module "documents" (chuyển từ shortcode Unyson [documents]). Khai báo trong modules/documents/module.php.
 * Hook, nạp view/asset, in modal: xem inc/modules/class-shortcode-module.php
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class HV_Documents_Module extends \HomeViet\Modules\Shortcode_Module
{
	public $default = [
		'required_content' => '',
		'required_label' => '',
		'required' => '',
		'created_label' => '',
		'created' => '',
		'completed_label' => '',
		'completed' => '',
		'sent_label' => '',
		'sent' => '',
		'zalo' => '',
		'link' => '',
		'pcpath' => '',
		'file0'=>'',
		'file1'=>'',
		'file2'=>'',
		'file3'=>'',
		'file4'=>'',
		'file5'=>'',
		'file6'=>'',
		'file7'=>'',
		'file8'=>'',
		'file9'=>'',
		'attachment_id' => '',
	];


	public function rest_api_init() {
		register_rest_route('theme-api/v1', '/document/data', [
			'methods' => WP_REST_Server::READABLE,
			'callback' => [$this, 'fetch_document_data'],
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

		register_rest_route('theme-api/v1', '/document/attachment-delete', [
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

		register_rest_route('theme-api/v1', '/document/edit-form', [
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
				'document' => [
					'required'          => true,
					'validate_callback' => function($param) {
						return is_numeric($param);
					},
					'sanitize_callback' => 'absint',
				]
			]
		]);

		register_rest_route('theme-api/v1', '/document/get-info', [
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
				'document' => [
					'required'          => true,
					'validate_callback' => function($param) {
						return is_numeric($param);
					},
					'sanitize_callback' => 'absint',
				]
			]
		]);

		register_rest_route('theme-api/v1', '/document/update', [
			'methods' => WP_REST_Server::CREATABLE,
			'callback' => [$this, 'update_document'],
			'permission_callback' => [$this, 'check_permission'],
		]);

		register_rest_route('theme-api/v1', '/document/check-uploaded-chunks', [
			'methods' => WP_REST_Server::READABLE,
			'callback' => [$this, 'check_uploaded_chunks'],
			'permission_callback' => [$this, 'check_permission'],
		]);

		register_rest_route('theme-api/v1', '/document/chunk-upload', [
			'methods' => WP_REST_Server::CREATABLE,
			'callback' => [$this, 'chunk_upload'],
			'permission_callback' => [$this, 'check_permission'],
		]);

		register_rest_route('theme-api/v1', '/document/toggle-hide', [
			'methods' => WP_REST_Server::CREATABLE,
			'callback' => [$this, 'document_toggle_hide'],
			'permission_callback' => [$this, 'check_permission'],
			'args' => [ // làm sạch tham số
				'client' => [
					'required'          => true,
					'validate_callback' => function($param) {
						return is_numeric($param);
					},
					'sanitize_callback' => 'absint',
				],
				'document' => [
					'required'          => true,
					'validate_callback' => function($param) {
						return is_numeric($param);
					},
					'sanitize_callback' => 'absint',
				]
			]
		]);

		register_rest_route('theme-api/v1', '/document/toggle', [
			'methods' => WP_REST_Server::CREATABLE,
			'callback' => [$this, 'document_toggle'],
			'permission_callback' => [$this, 'check_permission'],
			'args' => [ // làm sạch tham số
				'client' => [
					'required'          => true,
					'validate_callback' => function($param) {
						return is_numeric($param);
					},
					'sanitize_callback' => 'absint',
				],
				'document' => [
					'required'          => true,
					'validate_callback' => function($param) {
						return is_numeric($param);
					},
					'sanitize_callback' => 'absint',
				]
			]
		]);

		register_rest_route('theme-api/v1', '/document/sort', [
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

		register_rest_route('theme-api/v1', '/document/arrange-item', [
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

		$document = get_post( $id );

		if(!($document instanceof \WP_Post)) {
			return new WP_Error(
				'rest_document_incorrect',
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

	public function document_toggle(\WP_REST_Request $request) {
		$client = $request->get_param('client');
		$document = $request->get_param('document');

		$client_term = get_term_by( 'term_id', $client, 'passwords' );
		$document_post = get_post($document);

		if ($client_term === false) {
			return new WP_Error(
				'rest_client_not_found',
				'Chủ đầu tư không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		if (!$document_post || $document_post->post_type !== 'document') {
			return new WP_Error(
				'rest_document_not_found',
				'Phần tử không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		$response = 0;
		
		$document_removed = get_term_meta($client, 'document_removed', true);
		if(empty($document_removed)) $document_removed = [];

		if(in_array($document, $document_removed)) {
			unset($document_removed[array_search($document, $document_removed)]);
			$response = -1;
		} else {
			$document_removed[] = $document;
			$response = 1;
		}

		update_term_meta($client, 'document_removed', $document_removed);
		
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

	public function document_toggle_hide(\WP_REST_Request $request) {
		$client = $request->get_param('client');
		$document = $request->get_param('document');

		$client_term = get_term_by( 'term_id', $client, 'passwords' );
		$document_post = get_post($document);

		if ($client_term === false) {
			return new WP_Error(
				'rest_client_not_found',
				'Chủ đầu tư không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		if (!$document_post || $document_post->post_type !== 'document') {
			return new WP_Error(
				'rest_document_not_found',
				'Phần tử không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		$response = 0;

		$document_hide = get_term_meta($client, 'document_hide', true);
		if(empty($document_hide)) $document_hide = [];

		if(in_array($document, $document_hide)) {
			unset($document_hide[array_search($document, $document_hide)]);
			$response = -1;
		} else {
			$document_hide[] = $document;
			$response = 1;
		}

		update_term_meta($client, 'document_hide', $document_hide);
		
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
			'url' => '',
			'attachment_id' => '',
			'filename' => '',
			'msg' => ''
		];

		$client = $request->has_param('client')?absint($request->get_param('client')):0;
		$document = $request->has_param('document')?absint($request->get_param('document')):0;

		$client_term = get_term_by( 'term_id', $client, 'passwords' );
		$document_post = get_post($document);

		if ($client_term === false) {
			return new WP_Error(
				'rest_client_not_found',
				'Chủ đầu tư không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		if (!$document_post || $document_post->post_type !== 'document') {
			return new WP_Error(
				'rest_document_not_found',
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
				'name'     => $fileName,
				'type'     => $filetype['type'],
				'tmp_name' => $final_path,
				'error'    => 0,
				'size'     => filesize( $final_path ),
			];

			// Move the temporary file into the uploads directory.
			$attach_id = media_handle_sideload( $file, $document );
			if ( is_wp_error( $attach_id ) && isset( $final_path ) && file_exists( $final_path ) ) {
				@unlink( $final_path ); // không để file rác/nguy hiểm nằm lại trong combine/
			}

			if(!($attach_id instanceof \WP_Error)) {
				$data = $this->get_data($document);
				$document_data = $this->get_document_data_from_data($client, $data);

				if($document_data['attachment_id']) wp_delete_attachment($document_data['attachment_id'], true);

				$document_data['attachment_id'] = $attach_id;

				$data[$client] = $document_data;

				$this->set_data( $document, $data );

				// Trả về ID hoặc URL nếu bạn cần xử lý tiếp
				$file_url = wp_get_attachment_url($attach_id);
				$response['completed'] = true;
				$response['attachment_id'] = $attach_id;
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

	public function update_document(\WP_REST_Request $request) {
		$client = $request->get_param('client');
		$document = $request->get_param('document');

		$client_term = get_term_by( 'term_id', $client, 'passwords' );
		$document_post = get_post($document);

		if ($client_term === false) {
			return new WP_Error(
				'rest_client_not_found',
				'Chủ đầu tư không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		if (!$document_post || $document_post->post_type !== 'document') {
			return new WP_Error(
				'rest_document_not_found',
				'Phần tử không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}
			
		$document_attachment_id = $request->has_param('document_attachment_id')?absint($request->get_param('document_attachment_id')):'';
		$required_content = $request->has_param('required_content')?wp_kses_post($request->get_param('required_content')):'';
		$document_value = $request->has_param('document_value')?sanitize_text_field($request->get_param('document_value')):'';
		$document_unit = $request->has_param('document_unit')?sanitize_text_field($request->get_param('document_unit')):'';
		$document_zalo = $request->has_param('document_zalo')?sanitize_text_field($request->get_param('document_zalo')):'';
		$document_link = $request->has_param('document_link')?sanitize_text_field($request->get_param('document_link')):'';
		$document_pcpath = $request->has_param('document_pcpath')?sanitize_pcpath($request->get_param('document_pcpath')):'';

		$document_required_label = $request->has_param('document_required_label')?sanitize_text_field($request->get_param('document_required_label')):'';
		$document_required = $request->has_param('document_required')?sanitize_text_field($request->get_param('document_required')):'';
		$document_created_label = $request->has_param('document_created_label')?sanitize_text_field($request->get_param('document_created_label')):'';
		$document_created = $request->has_param('document_created')?sanitize_text_field($request->get_param('document_created')):'';
		$document_completed_label = $request->has_param('document_completed_label')?sanitize_text_field($request->get_param('document_completed_label')):'';
		$document_completed = $request->has_param('document_completed')?sanitize_text_field($request->get_param('document_completed')):'';
		$document_sent_label = $request->has_param('document_sent_label')?sanitize_text_field($request->get_param('document_sent_label')):'';
		$document_sent = $request->has_param('document_sent')?sanitize_text_field($request->get_param('document_sent')):'';

		$document_file0 = $request->has_param('document_file0')?absint($request->get_param('document_file0')):'';
		$document_file1 = $request->has_param('document_file1')?absint($request->get_param('document_file1')):'';
		$document_file2 = $request->has_param('document_file2')?absint($request->get_param('document_file2')):'';
		$document_file3 = $request->has_param('document_file3')?absint($request->get_param('document_file3')):'';
		$document_file4 = $request->has_param('document_file4')?absint($request->get_param('document_file4')):'';
		$document_file5 = $request->has_param('document_file5')?absint($request->get_param('document_file5')):'';
		$document_file6 = $request->has_param('document_file6')?absint($request->get_param('document_file6')):'';
		$document_file7 = $request->has_param('document_file7')?absint($request->get_param('document_file7')):'';
		$document_file8 = $request->has_param('document_file8')?absint($request->get_param('document_file8')):'';
		$document_file9 = $request->has_param('document_file9')?absint($request->get_param('document_file9')):'';

		$data = $this->get_data($document);
		$document_data = $this->get_document_data_from_data($client, $data);

		$new_document_data = [
			'required_content' => $required_content,
			'required_label' => $document_required_label,
			'required' => $document_required,
			'created_label' => $document_created_label,
			'created' => $document_created,
			'completed_label' => $document_completed_label,
			'completed' => $document_completed,
			'sent_label' => $document_sent_label,
			'sent' => $document_sent,
			'value' => $document_value,
			'unit' => $document_unit,
			'zalo' => $document_zalo,
			'link' => $document_link,
			'pcpath' => wp_slash($document_pcpath),
			'file0' => $document_file0,
			'file1' => $document_file1,
			'file2' => $document_file2,
			'file3' => $document_file3,
			'file4' => $document_file4,
			'file5' => $document_file5,
			'file6' => $document_file6,
			'file7' => $document_file7,
			'file8' => $document_file8,
			'file9' => $document_file9,
			'attachment_id' => $document_attachment_id,
		];

		if($new_document_data['attachment_id']=='' || $new_document_data['attachment_id']==0) {
			if($document_data['attachment_id']) wp_delete_attachment($document_data['attachment_id'], true);
		}

		$data[$client] = $new_document_data;

		$this->set_data( $document, $data );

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
		$document = $request->get_param('document');

		$client_term = get_term_by( 'term_id', $client, 'passwords' );
		$document_post = get_post($document);

		if ($client_term === false) {
			return new WP_Error(
				'rest_client_not_found',
				'Chủ đầu tư không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		if (!$document_post || $document_post->post_type !== 'document') {
			return new WP_Error(
				'rest_document_not_found',
				'Phần tử không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		$response = [
			'required_content' => '',
			'info' => '',
			'zalo' => ''
		];
		
		$default_data = $this->get_default_data($document);

		$document_data = $this->get_document_data($document, $client);

		$response['zalo'] = ($document_data['zalo'])?'<a class="btn btn-sm btn-danger btn-shadow fw-bold ms-1" href="'.esc_url($document_data['zalo']).'" target="_blank">Zalo</a>':'';
		$response['zalo'] .= ($default_data['zalo'])?'<a class="btn btn-sm btn-primary btn-shadow fw-bold ms-1" href="'.esc_url($default_data['zalo']).'" target="_blank">Zalo</a>':'';

		$response['attachment'] = ($document_data['attachment_id'])?'<a class="btn-shadow btn btn-sm btn-danger fw-bold me-1" href="'.esc_url(wp_get_attachment_url($document_data['attachment_id'])).'" target="_blank">TẢI FILE</a>':'';
		
		$response['required'] = ($document_data['required']!='')?'<div class="bg-danger" title="'.esc_attr($document_data['required_label']).'" data-bs-toggle="tooltip">'.esc_html(date('d/m', strtotime($document_data['required']))).'</div>':'';
		$response['created'] = ($document_data['created']!='')?'<div class="bg-danger" title="'.esc_attr($document_data['created_label']).'" data-bs-toggle="tooltip">'.esc_html(date('d/m', strtotime($document_data['created']))).'</div>':'';
		$response['completed'] = ($document_data['completed']!='')?'<div class="bg-danger" title="'.esc_attr($document_data['completed_label']).'" data-bs-toggle="tooltip">'.esc_html(date('d/m', strtotime($document_data['completed']))).'</div>':'';
		$response['sent'] = ($document_data['sent']!='')?'<div class="bg-danger" title="'.esc_attr($document_data['sent_label']).'" data-bs-toggle="tooltip">'.esc_html(date('d/m', strtotime($document_data['sent']))).'</div>':'';

		ob_start();
		
		if($document_data['required_content']!='') {
			$required_content = '<div class="copy-text">'.wp_format_content($document_data['required_content']).'</div><div class="text-end mb-3"><a class="zalo-copy btn btn-sm btn-primary" href="#">Copy</a></div>';
			?>
			<button type="button" class="btn-shadow btn btn-sm btn-danger fw-bold me-1" data-bs-toggle="popover" data-bs-title="Nội dung áp dụng" data-bs-content="<?=esc_attr($required_content)?>" data-bs-html="true" data-bs-sanitize="false">ÁP DỤNG</button>
			<?php
		}

		$response['required_content'] = ob_get_clean();

		ob_start();
		?>
		<div class="document-title pt-3 mb-1 fs-5 text-green text-uppercase">
			<?php echo esc_html(get_the_title( $document )); ?>
		</div>
		<?php
		if(!empty($default_data['file1']) || !empty($default_data['file2']) || !empty($default_data['file3']) || !empty($default_data['file4']) || !empty($default_data['file5']) || !empty($default_data['file6']) || !empty($default_data['file7']) || !empty($default_data['file8']) || !empty($default_data['file9']) || !empty($default_data['file10'])) {
			?>
			<div class="d-flex flex-wrap justify-content-center architecture-files mt-2">
				<?php
				if(!empty($default_data['file1'])) {
					$file_url = wp_get_attachment_url($default_data['file1']['attachment_id']);
					?>
					<a class="btn btn-sm btn-primary my-1 mx-1" href="<?=esc_url($file_url)?>" target="_blank">File 1</a>
					<?php
				}
				if(!empty($default_data['file2'])) {
					$file_url = wp_get_attachment_url($default_data['file2']['attachment_id']);
					?>
					<a class="btn btn-sm btn-primary my-1 mx-1" href="<?=esc_url($file_url)?>" target="_blank">File 2</a>
					<?php
				}
				if(!empty($default_data['file3'])) {
					$file_url = wp_get_attachment_url($default_data['file3']['attachment_id']);
					?>
					<a class="btn btn-sm btn-primary my-1 mx-1" href="<?=esc_url($file_url)?>" target="_blank">File 3</a>
					<?php
				}
				if(!empty($default_data['file4'])) {
					$file_url = wp_get_attachment_url($default_data['file4']['attachment_id']);
					?>
					<a class="btn btn-sm btn-primary my-1 mx-1" href="<?=esc_url($file_url)?>" target="_blank">File 4</a>
					<?php
				}
				if(!empty($default_data['file5'])) {
					$file_url = wp_get_attachment_url($default_data['file5']['attachment_id']);
					?>
					<a class="btn btn-sm btn-primary my-1 mx-1" href="<?=esc_url($file_url)?>" target="_blank">File 5</a>
					<?php
				}
				if(!empty($default_data['file6'])) {
					$file_url = wp_get_attachment_url($default_data['file6']['attachment_id']);
					?>
					<a class="btn btn-sm btn-primary my-1 mx-1" href="<?=esc_url($file_url)?>" target="_blank">File 6</a>
					<?php
				}
				if(!empty($default_data['file7'])) {
					$file_url = wp_get_attachment_url($default_data['file7']['attachment_id']);
					?>
					<a class="btn btn-sm btn-primary my-1 mx-1" href="<?=esc_url($file_url)?>" target="_blank">File 7</a>
					<?php
				}
				if(!empty($default_data['file8'])) {
					$file_url = wp_get_attachment_url($default_data['file8']['attachment_id']);
					?>
					<a class="btn btn-sm btn-primary my-1 mx-1" href="<?=esc_url($file_url)?>" target="_blank">File 8</a>
					<?php
				}
				if(!empty($default_data['file9'])) {
					$file_url = wp_get_attachment_url($default_data['file9']['attachment_id']);
					?>
					<a class="btn btn-sm btn-primary my-1 mx-1" href="<?=esc_url($file_url)?>" target="_blank">File 9</a>
					<?php
				}
				if(!empty($default_data['file10'])) {
					$file_url = wp_get_attachment_url($default_data['file10']['attachment_id']);
					?>
					<a class="btn btn-sm btn-primary my-1 mx-1" href="<?=esc_url($file_url)?>" target="_blank">File 10</a>
					<?php
				}
				?>
			</div>
		<?php } ?>
		<?php if($document_data['file0'] || $document_data['file1'] || $document_data['file2'] || $document_data['file3'] || $document_data['file4'] || $document_data['file5'] || $document_data['file6'] || $document_data['file7'] || $document_data['file8'] || $document_data['file9']) { ?>
		<div class="d-flex flex-wrap justify-content-center document-files mt-2">
			<?php
			if($document_data['file0']) {
				$file_url = wp_get_attachment_url($document_data['file0']);
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($file_url)?>" target="_blank">File 1</a>
				<?php
			}
			if($document_data['file1']) {
				$file_url = wp_get_attachment_url($document_data['file1']);
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($file_url)?>" target="_blank">File 2</a>
				<?php
			}
			if($document_data['file2']) {
				$file_url = wp_get_attachment_url($document_data['file2']);
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($file_url)?>" target="_blank">File 3</a>
				<?php
			}
			if($document_data['file3']) {
				$file_url = wp_get_attachment_url($document_data['file3']);
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($file_url)?>" target="_blank">File 4</a>
				<?php
			}
			if($document_data['file4']) {
				$file_url = wp_get_attachment_url($document_data['file4']);
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($file_url)?>" target="_blank">File 5</a>
				<?php
			}
			if($document_data['file5']) {
				$file_url = wp_get_attachment_url($document_data['file5']);
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($file_url)?>" target="_blank">File 6</a>
				<?php
			}
			if($document_data['file6']) {
				$file_url = wp_get_attachment_url($document_data['file6']);
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($file_url)?>" target="_blank">File 7</a>
				<?php
			}
			if($document_data['file7']) {
				$file_url = wp_get_attachment_url($document_data['file7']);
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($file_url)?>" target="_blank">File 8</a>
				<?php
			}
			if($document_data['file8']) {
				$file_url = wp_get_attachment_url($document_data['file8']);
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($file_url)?>" target="_blank">File 9</a>
				<?php
			}
			if($document_data['file9']) {
				$file_url = wp_get_attachment_url($document_data['file9']);
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($file_url)?>" target="_blank">File 10</a>
				<?php
			}
			?>
		</div>
		<?php } ?>

		<div class="d-flex flex-wrap justify-content-center document-links mb-3">
		<?php
		if($document_data['link']) {
			?>
			<a class="btn btn-sm btn-danger my-1 mx-2" href="<?=esc_url($document_data['link'])?>" target="_blank">Xem chi tiết</a>
			<?php
		}
		
		if($document_data['pcpath']) {
			?>
			<a class="btn btn-sm btn-danger my-1 mx-1" href="openfolder://open?path=<?=esc_attr($document_data['pcpath'])?>" target="_blank">Thư mục PC</a>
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
		$document = $request->get_param('document');

		$client_term = get_term_by( 'term_id', $client, 'passwords' );
		$document_post = get_post($document);

		if ($client_term === false) {
			return new WP_Error(
				'rest_client_not_found',
				'Chủ đầu tư không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		if (!$document_post || $document_post->post_type !== 'document') {
			return new WP_Error(
				'rest_document_not_found',
				'Phần tử không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		$document_data = $this->get_document_data($document, $client);

		$attachment_url = ($document_data['attachment_id'])?wp_get_attachment_url($document_data['attachment_id']):'';

		ob_start();
		?>
		<form id="frm-edit-document" method="POST" action="" enctype="multipart/form-data">
			<input type="hidden" id="client" name="client" value="<?=$client?>">
			<input type="hidden" id="document" name="document" value="<?=$document?>">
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
								'editor_height' => '655',
								'tinymce'       => [
									'toolbar1' => 'bold,italic,underline,alignleft,aligncenter,alignright,alignjustify,link,unlink,bullist,numlist,fullscreen',
									'toolbar2' => 'fontsizeselect,forecolor,pastetext,removeformat,charmap',
									'content_style' => 'body { font-family: Arial, Helvetica, sans-serif; font-size: 16px; }',
									'fontsize_formats' => "8px 10px 12px 14px 16px 18px 20px 22px 24px 26px 28px 30px 32px 34px 36px 38px 40px 48px"
								]
							];
							wp_editor( $document_data['required_content'], 'required_content', $settings);
							?>
							<input type="hidden" id="required_content_settings" value="<?=esc_attr(json_encode($settings))?>">
						</div>
					</div>
				</div>
				<div class="col-lg-5">
					<div class="h-100">
						<div class="sticky-top">
							<div class="mb-3">
								<input class="form-control mb-2" type="text" value="<?php echo ($document_data['required_label']!='')?esc_html($document_data['required_label']):''; ?>" name="document_required_label" id="document_required_label" placeholder="Ghi chú ngày 1">
								<input class="form-control" type="date" value="<?php echo ($document_data['required']!='')?esc_html(date('Y-m-d', strtotime($document_data['required']))):''; ?>" name="document_required" id="document_required">
							</div>
							<div class="mb-3">
								<input class="form-control mb-2" type="text" value="<?php echo ($document_data['created_label']!='')?esc_html($document_data['created_label']):''; ?>" name="document_created_label" id="document_created_label" placeholder="Ghi chú ngày 2">
								<input class="form-control" type="date" value="<?php echo ($document_data['created']!='')?esc_html(date('Y-m-d', strtotime($document_data['created']))):''; ?>" name="document_created" id="document_created">
							</div>
							<div class="mb-3">
								<input class="form-control mb-2" type="text" value="<?php echo ($document_data['completed_label']!='')?esc_html($document_data['completed_label']):''; ?>" name="document_completed_label" id="document_completed_label" placeholder="Ghi chú ngày 3">
								<input class="form-control" type="date" value="<?php echo ($document_data['completed']!='')?esc_html(date('Y-m-d', strtotime($document_data['completed']))):''; ?>" name="document_completed" id="document_completed">
							</div>
							<div class="mb-3">
								<input class="form-control mb-2" type="text" value="<?php echo ($document_data['sent_label']!='')?esc_html($document_data['sent_label']):''; ?>" name="document_sent_label" id="document_sent_label" placeholder="Ghi chú ngày 4">
								<input class="form-control" type="date" value="<?php echo ($document_data['sent']!='')?esc_html(date('Y-m-d', strtotime($document_data['sent']))):''; ?>" name="document_sent" id="document_sent">
							</div>
							<div class="mb-3">
								URL nhóm zalo
								<input type="text" id="document_zalo" name="document_zalo" class="form-control" value="<?php echo esc_attr($document_data['zalo']); ?>">
							</div>
							<div class="mb-3">
								Link dữ liệu
								<input type="text" id="document_link" name="document_link" class="form-control" value="<?php echo esc_attr($document_data['link']); ?>">
							</div>
							<div class="mb-3">
								Thư mục
								<input type="text" id="document_pcpath" name="document_pcpath" class="form-control" value="<?php echo esc_attr($document_data['pcpath']); ?>">
							</div>
							<div class="mb-3">
								File 1
								<div class="document-file-upload-wrap d-flex border p-0">
									<input type="hidden" class="document_file" name="document_file0" value="<?php echo ($document_data['file0'])?absint($document_data['file0']):''; ?>">
									<div class="flex-grow-1 file_preview">
										<div class="d-flex align-items-start flex-wrap">
											<span class="filename">
											<?php
											if($document_data['file0']) {
												echo esc_html(basename(wp_get_attachment_url($document_data['file0'])));
											}
											?>
											</span>
											<a href="#" class="fileremove text-red ms-2<?php echo ($document_data['file0'])?'':' hide'; ?>"><span class="dashicons dashicons-dismiss"></span></a>
										</div>
									</div>
									<div class=""><button type="button" class="btn btn-sm btn-danger document_file_upload_button text-nowrap">Tải lên</button></div>
								</div>
							</div>
							<div class="mb-3">
								File 2
								<div class="document-file-upload-wrap d-flex border p-1">
									<input type="hidden" class="document_file" name="document_file1" value="<?php echo ($document_data['file1'])?absint($document_data['file1']):''; ?>">
									<div class="flex-grow-1 file_preview">
										<div class="d-flex align-items-start flex-wrap">
											<span class="filename">
											<?php
											if($document_data['file1']) {
												echo esc_html(basename(wp_get_attachment_url($document_data['file1'])));
											}
											?>
											</span>
											<a href="#" class="fileremove text-red ms-2<?php echo ($document_data['file1'])?'':' hide'; ?>"><span class="dashicons dashicons-dismiss"></span></a>
										</div>
									</div>
									<div class=""><button type="button" class="btn btn-sm btn-danger document_file_upload_button text-nowrap">Tải lên</button></div>
								</div>
							</div>
							<div class="mb-3">
								File 3
								<div class="document-file-upload-wrap d-flex border p-1">
									<input type="hidden" class="document_file" name="document_file2" value="<?php echo ($document_data['file2'])?absint($document_data['file2']):''; ?>">
									<div class="flex-grow-1 file_preview">
										<div class="d-flex align-items-start flex-wrap">
											<span class="filename">
											<?php
											if($document_data['file2']) {
												echo esc_html(basename(wp_get_attachment_url($document_data['file2'])));
											}
											?>
											</span>
											<a href="#" class="fileremove text-red ms-2<?php echo ($document_data['file2'])?'':' hide'; ?>"><span class="dashicons dashicons-dismiss"></span></a>
										</div>
									</div>
									<div class=""><button type="button" class="btn btn-sm btn-danger document_file_upload_button text-nowrap">Tải lên</button></div>
								</div>
							</div>
							<div class="mb-3">
								File 4
								<div class="document-file-upload-wrap d-flex border p-1">
									<input type="hidden" class="document_file" name="document_file3" value="<?php echo ($document_data['file3'])?absint($document_data['file3']):''; ?>">
									<div class="flex-grow-1 file_preview">
										<div class="d-flex align-items-start flex-wrap">
											<span class="filename">
											<?php
											if($document_data['file3']) {
												echo esc_html(basename(wp_get_attachment_url($document_data['file3'])));
											}
											?>
											</span>
											<a href="#" class="fileremove text-red ms-2<?php echo ($document_data['file3'])?'':' hide'; ?>"><span class="dashicons dashicons-dismiss"></span></a>
										</div>
									</div>
									<div class=""><button type="button" class="btn btn-sm btn-danger document_file_upload_button text-nowrap">Tải lên</button></div>
								</div>
							</div>
							<div class="mb-3">
								File 5
								<div class="document-file-upload-wrap d-flex border p-1">
									<input type="hidden" class="document_file" name="document_file4" value="<?php echo ($document_data['file4'])?absint($document_data['file4']):''; ?>">
									<div class="flex-grow-1 file_preview">
										<div class="d-flex align-items-start flex-wrap">
											<span class="filename">
											<?php
											if($document_data['file4']) {
												echo esc_html(basename(wp_get_attachment_url($document_data['file4'])));
											}
											?>
											</span>
											<a href="#" class="fileremove text-red ms-2<?php echo ($document_data['file4'])?'':' hide'; ?>"><span class="dashicons dashicons-dismiss"></span></a>
										</div>
									</div>
									<div class=""><button type="button" class="btn btn-sm btn-danger document_file_upload_button text-nowrap">Tải lên</button></div>
								</div>
							</div>
							<div class="mb-3">
								File 6
								<div class="document-file-upload-wrap d-flex border p-1">
									<input type="hidden" class="document_file" name="document_file5" value="<?php echo ($document_data['file5'])?absint($document_data['file5']):''; ?>">
									<div class="flex-grow-1 file_preview">
										<div class="d-flex align-items-start flex-wrap">
											<span class="filename">
											<?php
											if($document_data['file5']) {
												echo esc_html(basename(wp_get_attachment_url($document_data['file5'])));
											}
											?>
											</span>
											<a href="#" class="fileremove text-red ms-2<?php echo ($document_data['file5'])?'':' hide'; ?>"><span class="dashicons dashicons-dismiss"></span></a>
										</div>
									</div>
									<div class=""><button type="button" class="btn btn-sm btn-danger document_file_upload_button text-nowrap">Tải lên</button></div>
								</div>
							</div>
							<div class="mb-3">
								File 7
								<div class="document-file-upload-wrap d-flex border p-1">
									<input type="hidden" class="document_file" name="document_file6" value="<?php echo ($document_data['file6'])?absint($document_data['file6']):''; ?>">
									<div class="flex-grow-1 file_preview">
										<div class="d-flex align-items-start flex-wrap">
											<span class="filename">
											<?php
											if($document_data['file6']) {
												echo esc_html(basename(wp_get_attachment_url($document_data['file6'])));
											}
											?>
											</span>
											<a href="#" class="fileremove text-red ms-2<?php echo ($document_data['file6'])?'':' hide'; ?>"><span class="dashicons dashicons-dismiss"></span></a>
										</div>
									</div>
									<div class=""><button type="button" class="btn btn-sm btn-danger document_file_upload_button text-nowrap">Tải lên</button></div>
								</div>
							</div>
							<div class="mb-3">
								File 8
								<div class="document-file-upload-wrap d-flex border p-1">
									<input type="hidden" class="document_file" name="document_file7" value="<?php echo ($document_data['file7'])?absint($document_data['file7']):''; ?>">
									<div class="flex-grow-1 file_preview">
										<div class="d-flex align-items-start flex-wrap">
											<span class="filename">
											<?php
											if($document_data['file7']) {
												echo esc_html(basename(wp_get_attachment_url($document_data['file7'])));
											}
											?>
											</span>
											<a href="#" class="fileremove text-red ms-2<?php echo ($document_data['file7'])?'':' hide'; ?>"><span class="dashicons dashicons-dismiss"></span></a>
										</div>
									</div>
									<div class=""><button type="button" class="btn btn-sm btn-danger document_file_upload_button text-nowrap">Tải lên</button></div>
								</div>
							</div>
							<div class="mb-3">
								File 9
								<div class="document-file-upload-wrap d-flex border p-1">
									<input type="hidden" class="document_file" name="document_file8" value="<?php echo ($document_data['file8'])?absint($document_data['file8']):''; ?>">
									<div class="flex-grow-1 file_preview">
										<div class="d-flex align-items-start flex-wrap">
											<span class="filename">
											<?php
											if($document_data['file8']) {
												echo esc_html(basename(wp_get_attachment_url($document_data['file8'])));
											}
											?>
											</span>
											<a href="#" class="fileremove text-red ms-2<?php echo ($document_data['file8'])?'':' hide'; ?>"><span class="dashicons dashicons-dismiss"></span></a>
										</div>
									</div>
									<div class=""><button type="button" class="btn btn-sm btn-danger document_file_upload_button text-nowrap">Tải lên</button></div>
								</div>
							</div>
							<div class="mb-3">
								File 10
								<div class="document-file-upload-wrap d-flex border p-1">
									<input type="hidden" class="document_file" name="document_file9" value="<?php echo ($document_data['file9'])?absint($document_data['file9']):''; ?>">
									<div class="flex-grow-1 file_preview">
										<div class="d-flex align-items-start flex-wrap">
											<span class="filename">
											<?php
											if($document_data['file9']) {
												echo esc_html(basename(wp_get_attachment_url($document_data['file9'])));
											}
											?>
											</span>
											<a href="#" class="fileremove text-red ms-2<?php echo ($document_data['file9'])?'':' hide'; ?>"><span class="dashicons dashicons-dismiss"></span></a>
										</div>
									</div>
									<div class=""><button type="button" class="btn btn-sm btn-danger document_file_upload_button text-nowrap">Tải lên</button></div>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="col-lg-12">
					<div class="mb-3">
						<div class="form-label mb-1">File dữ liệu</div>
						<div class="row row-cols-2 g-0 p-2 border rounded-2">
							<div class="col">
								<div id="attachment-uploaded">
									<input type="hidden" id="document_attachment_id" name="document_attachment_id" value="<?=esc_attr($document_data['attachment_id'])?>">
									<div class="input-group input-group-sm">
										<div class="form-control text-truncate">
											<?php
											if($attachment_url) {
												echo esc_html(basename($attachment_url));
											}
											?>	
										</div>
										<button class="btn btn-sm btn-warning" id="document_remove_attachment" type="button" <?php disabled( '', $document_data['attachment_id'], true ); ?>>Xóa file</button>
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
							<label class="col d-block ps-5" for="document_attachment">
								<div class="input-group input-group-sm">
									<div class="form-control text-nowrap text-truncate">Chọn file cần tải lên</div>
									<span class="btn btn-primary">Bấm tải lên</span>
								</div>
								<div style="width: 0;height: 0;overflow: hidden;">
									<input type="file" id="document_attachment" name="document_attachment" class="form-control">
								</div>
							</label>
						</div>
					</div>
				</div>
			</div>
			<div id="edit-document-response" class="text-center"></div>
			<div class="mb-3">
				<button type="submit" class="btn btn-lg btn-danger text-uppercase fw-bold text-yellow text-nowrap d-block w-100" id="edit-document-submit">Lưu lại</button>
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
		$document = $request->has_param('document')?absint($request->get_param('document')):0;
		$attachment_id = $request->has_param('attachment')?absint($request->get_param('attachment')):0;

		if (!in_array($option, ['attachment_id', 'file0', 'file1', 'file2', 'file3', 'file4', 'file5', 'file6', 'file7', 'file8', 'file9'])) {
			return new WP_Error(
				'rest_option_incorrect',
				'Tùy chọn không hợp lệ.',
				array('status' => 404)
			);
		}

		$client_term = get_term_by( 'term_id', $client, 'passwords' );
		$document_post = get_post($document);

		if ($client_term === false) {
			return new WP_Error(
				'rest_client_not_found',
				'Chủ đầu tư không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		if (!$document_post || $document_post->post_type !== 'document') {
			return new WP_Error(
				'rest_document_not_found',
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

		$data = $this->get_data($document);
		$document_data = $this->get_document_data_from_data($client, $data);
		$document_data[$option] = '';
		$data[$client] = $document_data;
		$this->set_data($document, $data);

		return new \WP_REST_Response(
			[
				'success' => true,
				'message' => 'Kết quả đã sẵn sàng',
				'data'    => $deleted,
			],
			200
		);
	}

	public function fetch_document_data(\WP_REST_Request $request) {
		$id = ($request->has_param('id'))?absint($request->get_param('id')):0;

		if (!$id) {
			return new \WP_Error(
				'rest_document_not_found',
				'Thành phần không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		$document = get_post($id);

		if (!$document || $document->post_type !== 'document') {
			return new \WP_Error(
				'rest_document_not_found',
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
		echo '<table class="document-data table table-striped table-hover table-bordered">';
		foreach ($clients as $client) {
			$document_data = $this->get_document_data($id, $client->term_id);

			// 'zalo' => '',
			// 'link' => '',
			// 'attachment_id' => '',
			// 'file0'=>'',
			// 'file1'=>'',
			// 'file2'=>'',
			// 'file3'=>'',
			// 'file4'=>'',
			// 'file5'=>'',
			// 'file6'=>'',
			// 'file7'=>'',
			// 'file8'=>'',
			// 'file9'=>'',

			if(
				empty($document_data['zalo']) && 
				empty($document_data['link']) && 
				!($document_data['file0']>0) &&
				!($document_data['file1']>0) &&
				!($document_data['file2']>0) &&
				!($document_data['file3']>0) &&
				!($document_data['file4']>0) &&
				!($document_data['file5']>0) &&
				!($document_data['file6']>0) &&
				!($document_data['file7']>0) &&
				!($document_data['file8']>0) &&
				!($document_data['file9']>0) &&
				!($document_data['attachment_id']>0)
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
				<td><a href="<?=esc_url($document_data['zalo'])?>" target="_blank"><?=esc_url($document_data['zalo'])?></a></td>
			</tr>
			<tr>
				<td>Link dữ liệu:</td>
				<td><a href="<?=esc_url($document_data['link'])?>" target="_blank"><?=esc_url($document_data['link'])?></a></td>
			</tr>
			<tr>
				<td>File 1:</td>
				<td>
				<?php
				if($document_data['file0']>0) {
					$attachment_url = wp_get_attachment_url($document_data['file0']);
					$basename = ($attachment_url!='')?basename($attachment_url):'-';
					?>
					<div class="attachment-wrap-<?=$document_data['file0']?>">
						<a href="<?=esc_url($attachment_url)?>" target="_blank"><?=esc_html($basename)?></a>
						<button type="button" data-client="<?=$client->term_id?>" data-option="file0" data-document="<?=$id?>" data-attachment="<?=$document_data['file0']?>" data-basename="<?=esc_attr($basename)?>" class="document-attachment-delete btn btn-sm btn-link text-red">Xóa</button>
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
				if($document_data['file1']>0) {
					$attachment_url = wp_get_attachment_url($document_data['file1']);
					$basename = ($attachment_url!='')?basename($attachment_url):'-';
					?>
					<div class="attachment-wrap-<?=$document_data['file1']?>">
						<a href="<?=esc_url($attachment_url)?>" target="_blank"><?=esc_html($basename)?></a>
						<button type="button" data-client="<?=$client->term_id?>" data-option="file1" data-document="<?=$id?>" data-attachment="<?=$document_data['file1']?>" data-basename="<?=esc_attr($basename)?>" class="document-attachment-delete btn btn-sm btn-link text-red">Xóa</button>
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
				if($document_data['file2']>0) {
					$attachment_url = wp_get_attachment_url($document_data['file2']);
					$basename = ($attachment_url!='')?basename($attachment_url):'-';
					?>
					<div class="attachment-wrap-<?=$document_data['file2']?>">
						<a href="<?=esc_url($attachment_url)?>" target="_blank"><?=esc_html($basename)?></a>
						<button type="button" data-client="<?=$client->term_id?>" data-option="file2" data-document="<?=$id?>" data-attachment="<?=$document_data['file2']?>" data-basename="<?=esc_attr($basename)?>" class="document-attachment-delete btn btn-sm btn-link text-red">Xóa</button>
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
				if($document_data['file3']>0) {
					$attachment_url = wp_get_attachment_url($document_data['file3']);
					$basename = ($attachment_url!='')?basename($attachment_url):'-';
					?>
					<div class="attachment-wrap-<?=$document_data['file3']?>">
						<a href="<?=esc_url($attachment_url)?>" target="_blank"><?=esc_html($basename)?></a>
						<button type="button" data-client="<?=$client->term_id?>" data-option="file3" data-document="<?=$id?>" data-attachment="<?=$document_data['file3']?>" data-basename="<?=esc_attr($basename)?>" class="document-attachment-delete btn btn-sm btn-link text-red">Xóa</button>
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
				if($document_data['file4']>0) {
					$attachment_url = wp_get_attachment_url($document_data['file4']);
					$basename = ($attachment_url!='')?basename($attachment_url):'-';
					?>
					<div class="attachment-wrap-<?=$document_data['file4']?>">
						<a href="<?=esc_url($attachment_url)?>" target="_blank"><?=esc_html($basename)?></a>
						<button type="button" data-client="<?=$client->term_id?>" data-option="file4" data-document="<?=$id?>" data-attachment="<?=$document_data['file4']?>" data-basename="<?=esc_attr($basename)?>" class="document-attachment-delete btn btn-sm btn-link text-red">Xóa</button>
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
				if($document_data['file5']>0) {
					$attachment_url = wp_get_attachment_url($document_data['file5']);
					$basename = ($attachment_url!='')?basename($attachment_url):'-';
					?>
					<div class="attachment-wrap-<?=$document_data['file5']?>">
						<a href="<?=esc_url($attachment_url)?>" target="_blank"><?=esc_html($basename)?></a>
						<button type="button" data-client="<?=$client->term_id?>" data-option="file5" data-document="<?=$id?>" data-attachment="<?=$document_data['file5']?>" data-basename="<?=esc_attr($basename)?>" class="document-attachment-delete btn btn-sm btn-link text-red">Xóa</button>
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
				if($document_data['file6']>0) {
					$attachment_url = wp_get_attachment_url($document_data['file6']);
					$basename = ($attachment_url!='')?basename($attachment_url):'-';
					?>
					<div class="attachment-wrap-<?=$document_data['file6']?>">
						<a href="<?=esc_url($attachment_url)?>" target="_blank"><?=esc_html($basename)?></a>
						<button type="button" data-client="<?=$client->term_id?>" data-option="file6" data-document="<?=$id?>" data-attachment="<?=$document_data['file6']?>" data-basename="<?=esc_attr($basename)?>" class="document-attachment-delete btn btn-sm btn-link text-red">Xóa</button>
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
				if($document_data['file7']>0) {
					$attachment_url = wp_get_attachment_url($document_data['file7']);
					$basename = ($attachment_url!='')?basename($attachment_url):'-';
					?>
					<div class="attachment-wrap-<?=$document_data['file7']?>">
						<a href="<?=esc_url($attachment_url)?>" target="_blank"><?=esc_html($basename)?></a>
						<button type="button" data-client="<?=$client->term_id?>" data-option="file7" data-document="<?=$id?>" data-attachment="<?=$document_data['file7']?>" data-basename="<?=esc_attr($basename)?>" class="document-attachment-delete btn btn-sm btn-link text-red">Xóa</button>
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
				if($document_data['file8']>0) {
					$attachment_url = wp_get_attachment_url($document_data['file8']);
					$basename = ($attachment_url!='')?basename($attachment_url):'-';
					?>
					<div class="attachment-wrap-<?=$document_data['file8']?>">
						<a href="<?=esc_url($attachment_url)?>" target="_blank"><?=esc_html($basename)?></a>
						<button type="button" data-client="<?=$client->term_id?>" data-option="file8" data-document="<?=$id?>" data-attachment="<?=$document_data['file8']?>" data-basename="<?=esc_attr($basename)?>" class="document-attachment-delete btn btn-sm btn-link text-red">Xóa</button>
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
				if($document_data['file9']>0) {
					$attachment_url = wp_get_attachment_url($document_data['file9']);
					$basename = ($attachment_url!='')?basename($attachment_url):'-';
					?>
					<div class="attachment-wrap-<?=$document_data['file9']?>">
						<a href="<?=esc_url($attachment_url)?>" target="_blank"><?=esc_html($basename)?></a>
						<button type="button" data-client="<?=$client->term_id?>" data-option="file9" data-document="<?=$id?>" data-attachment="<?=$document_data['file9']?>" data-basename="<?=esc_attr($basename)?>" class="document-attachment-delete btn btn-sm btn-link text-red">Xóa</button>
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
				if($document_data['attachment_id']>0) {
					$attachment_url = wp_get_attachment_url($document_data['attachment_id']);
					$basename = ($attachment_url!='')?basename($attachment_url):'-';
					?>
					<div class="attachment-wrap-<?=$document_data['attachment_id']?>">
						<a href="<?=esc_url($attachment_url)?>" target="_blank"><?=esc_html($basename)?></a>
						<button type="button" data-client="<?=$client->term_id?>" data-option="attachment_id" data-document="<?=$id?>" data-attachment="<?=$document_data['attachment_id']?>" data-basename="<?=esc_attr($basename)?>" class="document-attachment-delete btn btn-sm btn-link text-red">Xóa</button>
					</div>
					<?php
				}
				?>
				</td>
			</tr>
			<tr><td colspan="2" class="border-0 bg-white" style="box-shadow: unset;"></td></tr>
			<?php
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
		if (current_user_can('manage_options') || current_user_can('edit_documents')) {
			return true;
		}

		// 6. Trả về mã lỗi 403 chuẩn RESTful
		return new WP_Error('rest_cannot_edit', 'Không có quyền!', array('status' => 403));
	}

	public function get_default_data($document_id) {
		return [
			'content' => fw_get_db_post_option($document_id, 'document_content'),
			'content_voice' => fw_get_db_post_option($document_id, 'document_content_voice'),
			'zalo' => fw_get_db_post_option($document_id, 'document_zalo'),
			'pcpath' => fw_get_db_post_option($document_id, 'document_pcpath'),
			'url' => fw_get_db_post_option($document_id, 'document_default_url'),
			'file1' => fw_get_db_post_option($document_id,'document_file1'),
			'file2' => fw_get_db_post_option($document_id,'document_file2'),
			'file3' => fw_get_db_post_option($document_id,'document_file3'),
			'file4' => fw_get_db_post_option($document_id,'document_file4'),
			'file5' => fw_get_db_post_option($document_id,'document_file5'),
			'file6' => fw_get_db_post_option($document_id,'document_file6'),
			'file7' => fw_get_db_post_option($document_id,'document_file7'),
			'file8' => fw_get_db_post_option($document_id,'document_file8'),
			'file9' => fw_get_db_post_option($document_id,'document_file9'),
			'file10' => fw_get_db_post_option($document_id,'document_file10'),
		];
	}

	public function set_data($document, $data) {
		return update_post_meta($document, '_data', $data);
	}

	public function get_data($document) {
		$data = get_post_meta($document, '_data', true);
		if(!is_array($data)) $data = [];
		return $data;
	}

	public function get_document_data($document, $client) {
		$data = $this->get_data($document);
		return $this->get_document_data_from_data($client, $data);
	}

	public function get_document_data_from_data($client, $data) {
		$document_data = isset($data[$client])?$data[$client]:$this->default;
		$document_data += $this->default;
		return $document_data;
	}

	public function edit_modal() {
		?>
		<div class="modal fade" id="edit-document" data-bs-backdrop="static" data-bs-focus="false" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="edit-document-label">
			<div class="modal-dialog modal-xl modal-dialog-scrollable">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title" id="edit-document-label"></h5>
						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
					</div>
					<div class="modal-body"></div>
				</div>
			</div>
		</div>
		<div class="modal fade" id="document-data" tabindex="-1" role="dialog" aria-labelledby="document-data-label">
			<div class="modal-dialog modal-xl modal-dialog-scrollable">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title" id="document-data-label"></h5>
						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
					</div>
					<div class="modal-body">Đang tải...</div>
				</div>
			</div>
		</div>
		<?php
	}
}
