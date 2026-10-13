<?php
/**
 * Module "investment" (chuyển từ shortcode Unyson [investment]). Khai báo trong modules/investment/module.php.
 * Hook, nạp view/asset, in modal: xem inc/modules/class-shortcode-module.php
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class HV_Investment_Module extends \HomeViet\Modules\Shortcode_Module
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
		'note'=>'',
		'zalo'=>'',
		'url1'=>'',
		'url2'=>'',
		'url3'=>'',
		'url4'=>'',
		'url5'=>'',
		'file_id'=>'',
	];


	public function rest_api_init() {
		register_rest_route('theme-api/v1', '/investment/data', [
			'methods' => WP_REST_Server::READABLE,
			'callback' => [$this, 'fetch_investment_data'],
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

		register_rest_route('theme-api/v1', '/investment/attachment-delete', [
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

		register_rest_route('theme-api/v1', '/investment/edit-form', [
			'methods' => WP_REST_Server::READABLE,
			'callback' => [$this, 'get_edit_form'],
			'permission_callback' => [$this, 'check_permission'],
			'args' => [ // làm sạch tham số
				'investor' => [
					'required'          => true,
					'validate_callback' => function($param) {
						return is_numeric($param);
					},
					'sanitize_callback' => 'absint',
				],
				'investment' => [
					'required'          => true,
					'validate_callback' => function($param) {
						return is_numeric($param);
					},
					'sanitize_callback' => 'absint',
				]
			]
		]);

		register_rest_route('theme-api/v1', '/investment/get-info', [
			'methods' => WP_REST_Server::READABLE,
			'callback' => [$this, 'get_info'],
			'permission_callback' => [$this, 'check_permission'],
			'args' => [ // làm sạch tham số
				'investor' => [
					'required'          => true,
					'validate_callback' => function($param) {
						return is_numeric($param);
					},
					'sanitize_callback' => 'absint',
				],
				'investment' => [
					'required'          => true,
					'validate_callback' => function($param) {
						return is_numeric($param);
					},
					'sanitize_callback' => 'absint',
				]
			]
		]);

		register_rest_route('theme-api/v1', '/investment/update', [
			'methods' => WP_REST_Server::CREATABLE,
			'callback' => [$this, 'update_investment'],
			'permission_callback' => [$this, 'check_permission'],
		]);

		register_rest_route('theme-api/v1', '/investment/check_uploaded_chunks', [
			'methods' => WP_REST_Server::CREATABLE,
			'callback' => [$this, 'check_uploaded_chunks'],
			'permission_callback' => [$this, 'check_permission'],
		]);

		register_rest_route('theme-api/v1', '/investment/chunk_upload', [
			'methods' => WP_REST_Server::CREATABLE,
			'callback' => [$this, 'chunk_upload'],
			'permission_callback' => [$this, 'check_permission'],
		]);

		register_rest_route('theme-api/v1', '/investment/toggle-show', [
			'methods' => WP_REST_Server::CREATABLE,
			'callback' => [$this, 'investment_toggle_show'],
			'permission_callback' => [$this, 'check_permission'],
			'args' => [ // làm sạch tham số
				'investor' => [
					'required'          => true,
					'validate_callback' => function($param) {
						return is_numeric($param);
					},
					'sanitize_callback' => 'absint',
				],
				'investment' => [
					'required'          => true,
					'validate_callback' => function($param) {
						return is_numeric($param);
					},
					'sanitize_callback' => 'absint',
				]
			]
		]);

		register_rest_route('theme-api/v1', '/investment/toggle', [
			'methods' => WP_REST_Server::CREATABLE,
			'callback' => [$this, 'investment_toggle'],
			'permission_callback' => [$this, 'check_permission'],
			'args' => [ // làm sạch tham số
				'investor' => [
					'required'          => true,
					'validate_callback' => function($param) {
						return is_numeric($param);
					},
					'sanitize_callback' => 'absint',
				],
				'investment' => [
					'required'          => true,
					'validate_callback' => function($param) {
						return is_numeric($param);
					},
					'sanitize_callback' => 'absint',
				]
			]
		]);

		register_rest_route('theme-api/v1', '/investment/sort', [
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

		register_rest_route('theme-api/v1', '/investment/arrange-item', [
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

		$investment = get_post( $id );

		if(!($investment instanceof \WP_Post)) {
			return new WP_Error(
				'rest_investment_incorrect',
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

	public function investment_toggle(\WP_REST_Request $request) {
		$investor = $request->has_param('investor')?absint($request->get_param('investor')):0;
		$investment = $request->has_param('investment')?absint($request->get_param('investment')):0;

		$investor_term = get_term_by( 'term_id', $investor, 'investor' );
		$investment_post = get_post($investment);
		
		if ($investor_term === false) {
			return new WP_Error(
				'rest_investor_not_found',
				'Chủ đầu tư không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		if (!$investment_post || $investment_post->post_type !== 'investment') {
			return new WP_Error(
				'rest_investment_not_found',
				'Phần tử không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		$response = 0;
		
		$investment_removed = get_term_meta($investor, 'investment_removed', true);
		if(empty($investment_removed)) $investment_removed = [];

		if(in_array($investment, $investment_removed)) {
			unset($investment_removed[array_search($investment, $investment_removed)]);
			$response = -1;
		} else {
			$investment_removed[] = $investment;
			$response = 1;
		}

		update_term_meta($investor, 'investment_removed', $investment_removed);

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

	public function investment_toggle_show(\WP_REST_Request $request) {
		$investor = $request->has_param('investor')?absint($request->get_param('investor')):0;
		$investment = $request->has_param('investment')?absint($request->get_param('investment')):0;

		$investor_term = get_term_by( 'term_id', $investor, 'investor' );
		$investment_post = get_post($investment);
		
		if ($investor_term === false) {
			return new WP_Error(
				'rest_investor_not_found',
				'Chủ đầu tư không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		if (!$investment_post || $investment_post->post_type !== 'investment') {
			return new WP_Error(
				'rest_investment_not_found',
				'Phần tử không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		$response = 0;
		
		$investment_show = get_term_meta($investor, 'investment_show', true);
		if(empty($investment_show)) $investment_show = [];

		if(in_array($investment, $investment_show)) {
			unset($investment_show[array_search($investment, $investment_show)]);
			$response = -1;
		} else {
			$investment_show[] = $investment;
			$response = 1;
		}

		update_term_meta($investor, 'investment_show', $investment_show);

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

		$investor = $request->has_param('investor')?absint($request->get_param('investor')):0;
		$investment = $request->has_param('investment')?absint($request->get_param('investment')):0;

		$investor_term = get_term_by( 'term_id', $investor, 'investor' );
		$investment_post = get_post($investment);
		
		if ($investor_term === false) {
			return new WP_Error(
				'rest_investor_not_found',
				'Chủ đầu tư không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		if (!$investment_post || $investment_post->post_type !== 'investment') {
			return new WP_Error(
				'rest_investment_not_found',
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

			$attach_id = media_handle_sideload( $file, 0 );
			if ( is_wp_error( $attach_id ) && isset( $final_path ) && file_exists( $final_path ) ) {
				@unlink( $final_path ); // không để file rác/nguy hiểm nằm lại trong combine/
			}

			if(!($attach_id instanceof \WP_Error)) {
				$data = $this->get_data($investor);
				$investment_data = $this->get_investment_data_from_data($investment, $data);

				if($investment_data['file_id']) wp_delete_attachment($investment_data['file_id'], true);

				$investment_data['file_id'] = $attach_id;

				$data[$investment] = $investment_data;

				$this->set_data($investor, $data);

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

	public function update_investment(\WP_REST_Request $request) {
		$investor = $request->has_param('investor')?absint($request->get_param('investor')):0;
		$investment = $request->has_param('investment')?absint($request->get_param('investment')):0;

		$investor_term = get_term_by( 'term_id', $investor, 'investor' );
		$investment_post = get_post($investment);
		
		if ($investor_term === false) {
			return new WP_Error(
				'rest_investor_not_found',
				'Chủ đầu tư không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		if (!$investment_post || $investment_post->post_type !== 'investment') {
			return new WP_Error(
				'rest_investment_not_found',
				'Phần tử không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		$investment_content = $request->has_param('investment_content')?wp_kses_post($request->get_param('investment_content')):'';
		$investment_note = $request->has_param('investment_note')?sanitize_text_field($request->get_param('investment_note')):'';
		$investment_zalo = $request->has_param('investment_zalo')?sanitize_text_field($request->get_param('investment_zalo')):'';
		$investment_url1 = $request->has_param('investment_url1')?sanitize_url($request->get_param('investment_url1')):'';
		$investment_url2 = $request->has_param('investment_url2')?sanitize_url($request->get_param('investment_url2')):'';
		$investment_url3 = $request->has_param('investment_url3')?sanitize_url($request->get_param('investment_url3')):'';
		$investment_url4 = $request->has_param('investment_url4')?sanitize_url($request->get_param('investment_url4')):'';
		$investment_url5 = $request->has_param('investment_url5')?sanitize_url($request->get_param('investment_url5')):'';
		$investment_file_id = $request->has_param('investment_file_id')?absint($request->get_param('investment_file_id')):'';
		$investment_proc1_label = $request->has_param('investment_proc1_label')?sanitize_text_field($request->get_param('investment_proc1_label')):'';
		$investment_proc1 = $request->has_param('investment_proc1')?sanitize_text_field($request->get_param('investment_proc1')):'';
		$investment_proc2_label = $request->has_param('investment_proc2_label')?sanitize_text_field($request->get_param('investment_proc2_label')):'';
		$investment_proc2 = $request->has_param('investment_proc2')?sanitize_text_field($request->get_param('investment_proc2')):'';
		$investment_proc3_label = $request->has_param('investment_proc3_label')?sanitize_text_field($request->get_param('investment_proc3_label')):'';
		$investment_proc3 = $request->has_param('investment_proc3')?sanitize_text_field($request->get_param('investment_proc3')):'';
		$investment_proc4_label = $request->has_param('investment_proc4_label')?sanitize_text_field($request->get_param('investment_proc4_label')):'';
		$investment_proc4 = $request->has_param('investment_proc4')?sanitize_text_field($request->get_param('investment_proc4')):'';
		
		$data = $this->get_data($investor);
		$investment_data = $this->get_investment_data_from_data($investment, $data);

		$new_investment_data = [
			'content' => $investment_content,
			'proc1_label' => $investment_proc1_label,
			'proc1' => $investment_proc1,
			'proc2_label' => $investment_proc2_label,
			'proc2' => $investment_proc2,
			'proc3_label' => $investment_proc3_label,
			'proc3' => $investment_proc3,
			'proc4_label' => $investment_proc4_label,
			'proc4' => $investment_proc4,
			'note' => $investment_note,
			'zalo' => $investment_zalo,
			'url1' => $investment_url1,
			'url2' => $investment_url2,
			'url3' => $investment_url3,
			'url4' => $investment_url4,
			'url5' => $investment_url5,
			'file_id' => ($investment_file_id!=0)?$investment_file_id:'',
		];

		if($new_investment_data['file_id']=='' || $new_investment_data['file_id']==0) {
			if(isset($investment_data['file_id']) && $investment_data['file_id']) wp_delete_attachment($investment_data['file_id'], true);
		}

		$data[$investment] = $new_investment_data;

		$this->set_data($investor, $data);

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
		$investor = $request->has_param('investor')?absint($request->get_param('investor')):0;
		$investment = $request->has_param('investment')?absint($request->get_param('investment')):0;

		$investor_term = get_term_by( 'term_id', $investor, 'investor' );
		$investment_post = get_post($investment);
		
		if ($investor_term === false) {
			return new WP_Error(
				'rest_investor_not_found',
				'Chủ đầu tư không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		if (!$investment_post || $investment_post->post_type !== 'investment') {
			return new WP_Error(
				'rest_investment_not_found',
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
			'file_id' => '',
		];
		

		$default_data = $this->get_default_data($investment);

		$investment_data = $this->get_investment_data($investment, $investor);
	
		$response['zalo'] = ($investment_data['zalo'])?'<a class="btn btn-sm btn-danger btn-shadow fw-bold ms-1" href="'.esc_url($investment_data['zalo']).'" target="_blank">Zalo</a>':'';
		$response['zalo'] .= ($default_data['zalo'])?'<a class="btn btn-sm btn-primary btn-shadow fw-bold ms-1" href="'.esc_url($default_data['zalo']).'" target="_blank">Zalo</a>':'';

		$response['file'] = ($investment_data['file_id'])?'<a class="btn-shadow btn btn-sm btn-danger fw-bold me-1" href="'.esc_url(wp_get_attachment_url($investment_data['file_id'])).'" target="_blank">TẢI FILE</a>':'';
		
		$response['proc1'] = (isset($investment_data['proc1']) && $investment_data['proc1']!='')?'<div class="bg-danger" title="'.esc_attr($investment_data['proc1_label']).'">'.esc_html(date('d/m', strtotime($investment_data['proc1']))).'</div>':'';
		$response['proc2'] = (isset($investment_data['proc2']) && $investment_data['proc2']!='')?'<div class="bg-danger" title="'.esc_attr($investment_data['proc2_label']).'">'.esc_html(date('d/m', strtotime($investment_data['proc2']))).'</div>':'';
		$response['proc3'] = (isset($investment_data['proc3']) && $investment_data['proc3']!='')?'<div class="bg-danger" title="'.esc_attr($investment_data['proc3_label']).'">'.esc_html(date('d/m', strtotime($investment_data['proc3']))).'</div>':'';
		$response['proc4'] = (isset($investment_data['proc4']) && $investment_data['proc4']!='')?'<div class="bg-danger" title="'.esc_attr($investment_data['proc4_label']).'">'.esc_html(date('d/m', strtotime($investment_data['proc4']))).'</div>':'';

		ob_start();
		
		if($investment_data['content']!='') {
			$content = '<div class="copy-text">'.wp_format_content($investment_data['content']).'</div><div class="text-end mb-3"><a class="zalo-copy btn btn-sm btn-primary" href="#">Copy</a></div>';
			?>
			<button type="button" class="btn-shadow btn btn-sm btn-danger fw-bold me-1" data-bs-toggle="popover" data-bs-title="Nội dung áp dụng" data-bs-content="<?=esc_attr($content)?>" data-bs-html="true" data-bs-sanitize="false">ÁP DỤNG</button>
			<?php
		}

		$response['content'] = ob_get_clean();

		ob_start();
		?>
		<div class="investment-title pt-3 mb-1 fs-5 text-green text-uppercase">
			<?php echo esc_html(get_the_title( $investment )); ?>
		</div>
		<?php
		if($default_data['note']) {
		?>
		<div class="investment-note mb-1">
			<div class="text-yellow fw-bold"><?php echo esc_html($default_data['note']); ?></div>
		</div>
		<?php
		}

		if($investment_data['note']) {
		?>
		<div class="investment-note mb-1">
			<div class="text-red fw-bold"><?php echo esc_html($investment_data['note']); ?></div>
		</div>
		<?php
		}
		?>
		<div class="d-flex flex-wrap justify-content-center investment-url1 mb-3">
			<?php
			if($investment_data['url1']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($investment_data['url1'])?>" target="_blank">Link 1</a>
				<?php
			}

			if($investment_data['url2']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($investment_data['url2'])?>" target="_blank">Link 2</a>
				<?php
			}

			if($investment_data['url3']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($investment_data['url3'])?>" target="_blank">Link 3</a>
				<?php
			}

			if($investment_data['url4']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($investment_data['url4'])?>" target="_blank">Link 4</a>
				<?php
			}

			if($investment_data['url5']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($investment_data['url5'])?>" target="_blank">Link 5</a>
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
		$investor = $request->has_param('investor')?absint($request->get_param('investor')):0;
		$investment = $request->has_param('investment')?absint($request->get_param('investment')):0;

		$investor_term = get_term_by( 'term_id', $investor, 'investor' );
		$investment_post = get_post($investment);
		
		if ($investor_term === false) {
			return new WP_Error(
				'rest_investor_not_found',
				'Chủ đầu tư không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		if (!$investment_post || $investment_post->post_type !== 'investment') {
			return new WP_Error(
				'rest_investment_not_found',
				'Phần tử không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}
			
		$investment_data = $this->get_investment_data($investment, $investor);

		$file_url = (isset($investment_data['file_id']) && $investment_data['file_id']!='')?wp_get_attachment_url($investment_data['file_id']):'';

		ob_start();
		?>
		<form id="frm-edit-investment" method="POST" action="" enctype="multipart/form-data">
			<input type="hidden" id="investor" name="investor" value="<?=$investor?>">
			<input type="hidden" id="investment" name="investment" value="<?=$investment?>">
			<div class="row">
				<div class="col-lg-7">
					<div class="h-100">
						<div class="sticky-top">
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
								wp_editor( $investment_data['content'], 'investment_content', $settings);
								?>
								<input type="hidden" id="investment_content_settings" value="<?=esc_attr(json_encode($settings))?>">
							</div>
						</div>
					</div>
				</div>
				<div class="col-lg-5">
					<div class="h-100">
						<div class="sticky-top">
							<div class="mb-3">
								<input class="form-control mb-2" type="text" value="<?php echo ($investment_data['proc1_label']!='')?esc_html($investment_data['proc1_label']):''; ?>" name="investment_proc1_label" id="investment_proc1_label" placeholder="Ghi chú ngày 1">
								<input class="form-control" type="date" value="<?php echo ($investment_data['proc1']!='')?esc_html(date('Y-m-d', strtotime($investment_data['proc1']))):''; ?>" name="investment_proc1" id="investment_proc1">
							</div>
							<div class="mb-3">
								<input class="form-control mb-2" type="text" value="<?php echo ($investment_data['proc2_label']!='')?esc_html($investment_data['proc2_label']):''; ?>" name="investment_proc2_label" id="investment_proc2_label" placeholder="Ghi chú ngày 2">
								<input class="form-control" type="date" value="<?php echo ($investment_data['proc2']!='')?esc_html(date('Y-m-d', strtotime($investment_data['proc2']))):''; ?>" name="investment_proc2" id="investment_proc2">
							</div>
							<div class="mb-3">
								<input class="form-control mb-2" type="text" value="<?php echo ($investment_data['proc3_label']!='')?esc_html($investment_data['proc3_label']):''; ?>" name="investment_proc3_label" id="investment_proc3_label" placeholder="Ghi chú ngày 3">
								<input class="form-control" type="date" value="<?php echo ($investment_data['proc3']!='')?esc_html(date('Y-m-d', strtotime($investment_data['proc3']))):''; ?>" name="investment_proc3" id="investment_proc3">
							</div>
							<div class="mb-3">
								<input class="form-control mb-2" type="text" value="<?php echo ($investment_data['proc4_label']!='')?esc_html($investment_data['proc4_label']):''; ?>" name="investment_proc4_label" id="investment_proc4_label" placeholder="Ghi chú ngày 4">
								<input class="form-control" type="date" value="<?php echo ($investment_data['proc4']!='')?esc_html(date('Y-m-d', strtotime($investment_data['proc4']))):''; ?>" name="investment_proc4" id="investment_proc4">
							</div>
							<div class="mb-3">
								Ghi chú
								<input type="text" id="investment_note" name="investment_note" class="form-control" value="<?php echo esc_attr($investment_data['note']); ?>">
							</div>
							<div class="mb-3">
								Link nhóm zalo
								<input type="text" id="investment_zalo" name="investment_zalo" class="form-control" value="<?php echo esc_attr($investment_data['zalo']); ?>">
							</div>
							<div class="mb-3">
								Link công việc 1
								<input type="text" id="investment_url1" name="investment_url1" class="form-control" value="<?php echo ($investment_data['url1'])?esc_url($investment_data['url1']):''; ?>">
							</div>
							<div class="mb-3">
								Link công việc 2
								<input type="text" id="investment_url2" name="investment_url2" class="form-control" value="<?php echo ($investment_data['url2'])?esc_url($investment_data['url2']):''; ?>">
							</div>
							<div class="mb-3">
								Link công việc 3
								<input type="text" id="investment_url3" name="investment_url3" class="form-control" value="<?php echo ($investment_data['url3'])?esc_url($investment_data['url3']):''; ?>">
							</div>
							<div class="mb-3">
								Link công việc 4
								<input type="text" id="investment_url4" name="investment_url4" class="form-control" value="<?php echo ($investment_data['url4'])?esc_url($investment_data['url4']):''; ?>">
							</div>
							<div class="mb-3">
								Link công việc 5
								<input type="text" id="investment_url5" name="investment_url5" class="form-control" value="<?php echo ($investment_data['url5'])?esc_url($investment_data['url5']):''; ?>">
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="mb-3">
				<div class="form-label mb-1">File công việc</div>
				<div class="row row-cols-2 g-0 p-2 border rounded-2">
					<div class="col">
						<div id="attachment-uploaded">
							<input type="hidden" id="investment_file_id" name="investment_file_id" value="<?=esc_attr($investment_data['file_id'])?>">
							<div class="input-group input-group-sm">
								<div class="form-control text-truncate">
									<?php
									if($file_url) {
										echo esc_html(basename($file_url));
									}elseif($investment_data['file_id']>0) {
										echo '-';
									}
									?>	
								</div>
								<button class="btn btn-sm btn-warning" id="investment_remove_file" type="button" <?php disabled( false, $investment_data['file_id']>0, true ); ?>>Xóa file</button>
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
					<label class="col d-block ps-5" for="investment_file">
						<div class="input-group input-group-sm">
							<div class="form-control text-nowrap text-truncate">Chọn file cần tải lên</div>
							<span class="btn btn-primary">Bấm tải lên</span>
						</div>
						<div style="width: 0;height: 0;overflow: hidden;">
							<input type="file" id="investment_file" name="investment_file" class="form-control">
						</div>
					</label>
				</div>
			</div>
			<div id="edit-investment-response" class="text-center"></div>
			<div class="mb-3">
				<button type="submit" class="btn btn-lg btn-danger text-uppercase fw-bold text-yellow text-nowrap d-block w-100" id="edit-investment-submit">Lưu lại</button>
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
		$investor = $request->has_param('investor')?absint($request->get_param('investor')):0;
		$investment = $request->has_param('investment')?absint($request->get_param('investment')):0;
		$attachment_id = $request->has_param('attachment')?absint($request->get_param('attachment')):0;

		if (!in_array($option, ['file_id'])) {
			return new WP_Error(
				'rest_option_incorrect',
				'Tùy chọn không hợp lệ.',
				array('status' => 404)
			);
		}

		$investor_term = get_term_by( 'term_id', $investor, 'investor' );
		$investment_post = get_post($investment);

		if ($investor_term === false) {
			return new WP_Error(
				'rest_investor_not_found',
				'Chủ đầu tư không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		if (!$investment_post || $investment_post->post_type !== 'investment') {
			return new WP_Error(
				'rest_investment_not_found',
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

		$data = $this->get_data($investor);
		$investment_data = $this->get_investment_data_from_data($investment, $data);
		$investment_data[$option] = '';
		$data[$investment] = $investment_data;
		$this->set_data($investor, $data);

		return new \WP_REST_Response(
			[
				'success' => true,
				'message' => 'Kết quả đã sẵn sàng',
				'data'    => $deleted,
			],
			200
		);
	}

	public function fetch_investment_data(\WP_REST_Request $request) {
		$id = ($request->has_param('id'))?absint($request->get_param('id')):0;

		if (!$id) {
			return new \WP_Error(
				'rest_investment_not_found',
				'Thành phần không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		$investment = get_post($id);

		if (!$investment || $investment->post_type !== 'investment') {
			return new \WP_Error(
				'rest_investment_not_found',
				'Thành phần không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		$investors = get_terms([
			'taxonomy' => 'investor',
			'hide_empty' => false,
		]);
		
		$has_data = false;

		ob_start();
		echo '<table class="investment-data table table-striped table-hover table-bordered">';
		foreach ($investors as $investor) {
			$investment_data = $this->get_investment_data($id, $investor->term_id);

			// 'zalo'=>'',
			// 'url1'=>'',
			// 'url2'=>'',
			// 'url3'=>'',
			// 'url4'=>'',
			// 'url5'=>'',
			// 'file_id'=>'',

			if(
				empty($investment_data['zalo']) && 
				empty($investment_data['url1']) && 
				empty($investment_data['url2']) &&
				empty($investment_data['url3']) &&
				empty($investment_data['url4']) &&
				empty($investment_data['url5']) &&
				!($investment_data['file_id']>0)
			) {
				continue;
			}

			$has_data = true;
			?>
			<tr class="table-dark">
				<td colspan="2"><h6 class="text-uppercase fw-bold p-0 m-0"><?=esc_html($investor->name)?></h6></td>
			</tr>
			<tr>
				<td width="150">Link nhóm zalo:</td>
				<td><a href="<?=esc_url($investment_data['zalo'])?>" target="_blank"><?=esc_url($investment_data['zalo'])?></a></td>
			</tr>
			<tr>
				<td>Link công việc 1:</td>
				<td><a href="<?=esc_url($investment_data['url1'])?>" target="_blank"><?=esc_url($investment_data['url1'])?></a></td>
			</tr>
			<tr>
				<td>Link công việc 2:</td>
				<td><a href="<?=esc_url($investment_data['url2'])?>" target="_blank"><?=esc_url($investment_data['url2'])?></a></td>
			</tr>
			<tr>
				<td>Link công việc 3:</td>
				<td><a href="<?=esc_url($investment_data['url3'])?>" target="_blank"><?=esc_url($investment_data['url3'])?></a></td>
			</tr>
			<tr>
				<td>Link công việc 4:</td>
				<td><a href="<?=esc_url($investment_data['url4'])?>" target="_blank"><?=esc_url($investment_data['url4'])?></a></td>
			</tr>
			<tr>
				<td>Link công việc 5:</td>
				<td><a href="<?=esc_url($investment_data['url5'])?>" target="_blank"><?=esc_url($investment_data['url5'])?></a></td>
			</tr>
			<tr>
				<td>File dữ liệu:</td>
				<td>
				<?php
				if($investment_data['file_id']>0) {
					$attachment_url = wp_get_attachment_url($investment_data['file_id']);
					$basename = ($attachment_url!='')?basename($attachment_url):'-';
					?>
					<div class="attachment-wrap-<?=$investment_data['file_id']?>">
						<a href="<?=esc_url($attachment_url)?>" target="_blank"><?=esc_html($basename)?></a>
						<button type="button" data-investor="<?=$investor->term_id?>" data-option="file_id" data-investment="<?=$id?>" data-attachment="<?=$investment_data['file_id']?>" data-basename="<?=esc_attr($basename)?>" class="investment-attachment-delete btn btn-sm btn-link text-red">Xóa</button>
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

	public function get_default_data($investment) {
		return [
			'content' => fw_get_db_post_option($investment, 'investment_content'),
			'content_voice' => fw_get_db_post_option($investment, 'investment_content_voice'),
			'note' => fw_get_db_post_option($investment, 'investment_note'),
			'zalo' => fw_get_db_post_option($investment, 'investment_zalo'),
			'url' => fw_get_db_post_option($investment, 'investment_url'),
			'pcpath' => fw_get_db_post_option($investment, 'investment_pcpath'),
		];
	}

	public function get_data($investor) {
		$data = get_term_meta($investor, 'investment', true);
		if(!is_array($data)) $data = [];
		return $data;
	}

	public function set_data($investor, $data) {
		return update_term_meta( $investor, 'investment', $data );
	}

	public function get_investment_data($investment, $investor) {
		$data = $this->get_data($investor);
		return $this->get_investment_data_from_data($investment, $data);
	}

	public function get_investment_data_from_data($investment, $data) {
		$investment_data = isset($data[$investment]) ? $data[$investment] : $this->default;
		$investment_data += $this->default;
		return $investment_data;
	}

	public function check_permission(\WP_REST_Request $request) {
		// 1. Kiểm tra đăng nhập trước
		if (!is_user_logged_in()) {
			return new WP_Error('rest_forbidden', 'Bạn phải đăng nhập trước.', array('status' => 401));
		}

		// 4. Quyền đặc cách: Nếu là Admin thì cho qua luôn
		if (current_user_can('manage_options') || current_user_can('edit_investments')) {
			return true;
		}

		// 6. Trả về mã lỗi 403 chuẩn RESTful
		return new WP_Error('rest_cannot_edit', 'Không có quyền!', array('status' => 403));
	}

	public function edit_modal() {
		?>
		<div class="modal fade" id="edit-investment" data-bs-backdrop="static" data-bs-focus="false" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="edit-investment-label">
			<div class="modal-dialog modal-xl modal-dialog-scrollable">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title" id="edit-investment-label"></h5>
						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
					</div>
					<div class="modal-body"></div>
				</div>
			</div>
		</div>
		<div class="modal fade" id="investment-data" tabindex="-1" role="dialog" aria-labelledby="investment-data-label">
			<div class="modal-dialog modal-xl modal-dialog-scrollable">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title" id="investment-data-label"></h5>
						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
					</div>
					<div class="modal-body">Đang tải...</div>
				</div>
			</div>
		</div>
		<?php
	}
}
