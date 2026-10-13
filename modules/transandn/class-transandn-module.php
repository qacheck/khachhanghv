<?php
/**
 * Module "transandn" (chuyển từ shortcode Unyson [transandn]). Khai báo trong modules/transandn/module.php.
 * Hook, nạp view/asset, in modal: xem inc/modules/class-shortcode-module.php
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class HV_Transandn_Module extends \HomeViet\Modules\Shortcode_Module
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
		'note'=>'',
		'zalo1'=>'',
		'zalo2'=>'',
		'zalo3'=>'',
		'zalo4'=>'',
		'zalo5'=>'',
		'url1'=>'',
		'url2'=>'',
		'url3'=>'',
		'url4'=>'',
		'url5'=>'',
		'url6'=>'',
		'url7'=>'',
		'url8'=>'',
		'url9'=>'',
		'url10'=>'',
	];


	public function rest_api_init() {
		register_rest_route('theme-api/v1', '/transandn/data', [
			'methods' => WP_REST_Server::READABLE,
			'callback' => [$this, 'fetch_transandn_data'],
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

		register_rest_route('theme-api/v1', '/transandn/edit-form', [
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
				'transandn' => [
					'required'          => true,
					'validate_callback' => function($param) {
						return is_numeric($param);
					},
					'sanitize_callback' => 'absint',
				]
			]
		]);

		register_rest_route('theme-api/v1', '/transandn/get-info', [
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
				'transandn' => [
					'required'          => true,
					'validate_callback' => function($param) {
						return is_numeric($param);
					},
					'sanitize_callback' => 'absint',
				]
			]
		]);

		register_rest_route('theme-api/v1', '/transandn/update', [
			'methods' => WP_REST_Server::CREATABLE,
			'callback' => [$this, 'update_transandn'],
			'permission_callback' => [$this, 'check_permission'],
		]);

		register_rest_route('theme-api/v1', '/transandn/toggle-hide', [
			'methods' => WP_REST_Server::CREATABLE,
			'callback' => [$this, 'transandn_toggle_hide'],
			'permission_callback' => [$this, 'check_permission'],
			'args' => [ // làm sạch tham số
				'client' => [
					'required'          => true,
					'validate_callback' => function($param) {
						return is_numeric($param);
					},
					'sanitize_callback' => 'absint',
				],
				'transandn' => [
					'required'          => true,
					'validate_callback' => function($param) {
						return is_numeric($param);
					},
					'sanitize_callback' => 'absint',
				]
			]
		]);

		register_rest_route('theme-api/v1', '/transandn/toggle', [
			'methods' => WP_REST_Server::CREATABLE,
			'callback' => [$this, 'transandn_toggle'],
			'permission_callback' => [$this, 'check_permission'],
			'args' => [ // làm sạch tham số
				'client' => [
					'required'          => true,
					'validate_callback' => function($param) {
						return is_numeric($param);
					},
					'sanitize_callback' => 'absint',
				],
				'transandn' => [
					'required'          => true,
					'validate_callback' => function($param) {
						return is_numeric($param);
					},
					'sanitize_callback' => 'absint',
				]
			]
		]);

		register_rest_route('theme-api/v1', '/transandn/sort', [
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

		register_rest_route('theme-api/v1', '/transandn/arrange-item', [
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

		$transandn = get_post( $id );

		if(!($transandn instanceof \WP_Post)) {
			return new WP_Error(
				'rest_transandn_incorrect',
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

	public function transandn_toggle(\WP_REST_Request $request) {
		$client = $request->get_param('client');
		$transandn = $request->get_param('transandn');

		$client_term = get_term_by( 'term_id', $client, 'passwords' );
		$transandn_post = get_post($transandn);

		if ($client_term === false) {
			return new WP_Error(
				'rest_client_not_found',
				'Chủ đầu tư không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		if (!$transandn_post || $transandn_post->post_type !== 'transandn') {
			return new WP_Error(
				'rest_transandn_not_found',
				'Phần tử không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		$response = 0;
		
		$transandn_removed = get_term_meta($client, 'transandn_removed', true);
		if(empty($transandn_removed)) $transandn_removed = [];

		if(in_array($transandn, $transandn_removed)) {
			unset($transandn_removed[array_search($transandn, $transandn_removed)]);
			$response = -1;
		} else {
			$transandn_removed[] = $transandn;
			$response = 1;
		}

		update_term_meta($client, 'transandn_removed', $transandn_removed);
		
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

	public function transandn_toggle_hide(\WP_REST_Request $request) {
		$client = $request->get_param('client');
		$transandn = $request->get_param('transandn');

		$client_term = get_term_by( 'term_id', $client, 'passwords' );
		$transandn_post = get_post($transandn);

		if ($client_term === false) {
			return new WP_Error(
				'rest_client_not_found',
				'Chủ đầu tư không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		if (!$transandn_post || $transandn_post->post_type !== 'transandn') {
			return new WP_Error(
				'rest_transandn_not_found',
				'Phần tử không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		$response = 0;

		$transandn_hide = get_term_meta($client, 'transandn_hide', true);
		if(empty($transandn_hide)) $transandn_hide = [];

		if(in_array($transandn, $transandn_hide)) {
			unset($transandn_hide[array_search($transandn, $transandn_hide)]);
			$response = -1;
		} else {
			$transandn_hide[] = $transandn;
			$response = 1;
		}

		update_term_meta($client, 'transandn_hide', $transandn_hide);
		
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

	public function update_transandn(\WP_REST_Request $request) {
		$client = $request->get_param('client');
		$transandn = $request->get_param('transandn');

		$client_term = get_term_by( 'term_id', $client, 'passwords' );
		$transandn_post = get_post($transandn);

		if ($client_term === false) {
			return new WP_Error(
				'rest_client_not_found',
				'Chủ đầu tư không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		if (!$transandn_post || $transandn_post->post_type !== 'transandn') {
			return new WP_Error(
				'rest_transandn_not_found',
				'Phần tử không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}
			
		$required_content = $request->has_param('required_content')?wp_kses_post($request->get_param('required_content')):'';

		$transandn_required_label = $request->has_param('transandn_required_label')?sanitize_text_field($request->get_param('transandn_required_label')):'';
		$transandn_required = $request->has_param('transandn_required')?sanitize_text_field($request->get_param('transandn_required')):'';
		$transandn_created_label = $request->has_param('transandn_created_label')?sanitize_text_field($request->get_param('transandn_created_label')):'';
		$transandn_created = $request->has_param('transandn_created')?sanitize_text_field($request->get_param('transandn_created')):'';
		$transandn_completed_label = $request->has_param('transandn_completed_label')?sanitize_text_field($request->get_param('transandn_completed_label')):'';
		$transandn_completed = $request->has_param('transandn_completed')?sanitize_text_field($request->get_param('transandn_completed')):'';
		$transandn_sent_label = $request->has_param('transandn_sent_label')?sanitize_text_field($request->get_param('transandn_sent_label')):'';
		$transandn_sent = $request->has_param('transandn_sent')?sanitize_text_field($request->get_param('transandn_sent')):'';

		$transandn_note = $request->has_param('transandn_note')?sanitize_text_field($request->get_param('transandn_note')):'';

		$transandn_zalo1 = $request->has_param('transandn_zalo1')?sanitize_text_field($request->get_param('transandn_zalo1')):'';
		$transandn_zalo2 = $request->has_param('transandn_zalo2')?sanitize_text_field($request->get_param('transandn_zalo2')):'';
		$transandn_zalo3 = $request->has_param('transandn_zalo3')?sanitize_text_field($request->get_param('transandn_zalo3')):'';
		$transandn_zalo4 = $request->has_param('transandn_zalo4')?sanitize_text_field($request->get_param('transandn_zalo4')):'';
		$transandn_zalo5 = $request->has_param('transandn_zalo5')?sanitize_text_field($request->get_param('transandn_zalo5')):'';
		$transandn_url1 = $request->has_param('transandn_url1')?sanitize_text_field($request->get_param('transandn_url1')):'';
		$transandn_url2 = $request->has_param('transandn_url2')?sanitize_text_field($request->get_param('transandn_url2')):'';
		$transandn_url3 = $request->has_param('transandn_url3')?sanitize_text_field($request->get_param('transandn_url3')):'';
		$transandn_url4 = $request->has_param('transandn_url4')?sanitize_text_field($request->get_param('transandn_url4')):'';
		$transandn_url5 = $request->has_param('transandn_url5')?sanitize_text_field($request->get_param('transandn_url5')):'';
		$transandn_url6 = $request->has_param('transandn_url6')?sanitize_text_field($request->get_param('transandn_url6')):'';
		$transandn_url7 = $request->has_param('transandn_url7')?sanitize_text_field($request->get_param('transandn_url7')):'';
		$transandn_url8 = $request->has_param('transandn_url8')?sanitize_text_field($request->get_param('transandn_url8')):'';
		$transandn_url9 = $request->has_param('transandn_url9')?sanitize_text_field($request->get_param('transandn_url9')):'';
		$transandn_url10 = $request->has_param('transandn_url10')?sanitize_text_field($request->get_param('transandn_url10')):'';


		$data = $this->get_data($client);
		//$transandn_data = $this->get_transandn_data_from_data($transandn, $data);

		$new_transandn_data = [
			'required_content' => $required_content,
			'required_label' => $transandn_required_label,
			'required' => $transandn_required,
			'created_label' => $transandn_created_label,
			'created' => $transandn_created,
			'completed_label' => $transandn_completed_label,
			'completed' => $transandn_completed,
			'sent_label' => $transandn_sent_label,
			'sent' => $transandn_sent,
			'note' => $transandn_note,
			'zalo1' => $transandn_zalo1,
			'zalo2' => $transandn_zalo2,
			'zalo3' => $transandn_zalo3,
			'zalo4' => $transandn_zalo4,
			'zalo5' => $transandn_zalo5,
			'url1' => $transandn_url1,
			'url2' => $transandn_url2,
			'url3' => $transandn_url3,
			'url4' => $transandn_url4,
			'url5' => $transandn_url5,
			'url6' => $transandn_url6,
			'url7' => $transandn_url7,
			'url8' => $transandn_url8,
			'url9' => $transandn_url9,
			'url10' => $transandn_url10,
			
		];


		$data[$transandn] = $new_transandn_data;

		$this->set_data( $client, $data );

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
		$transandn = $request->get_param('transandn');

		$client_term = get_term_by( 'term_id', $client, 'passwords' );
		$transandn_post = get_post($transandn);

		if ($client_term === false) {
			return new WP_Error(
				'rest_client_not_found',
				'Chủ đầu tư không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		if (!$transandn_post || $transandn_post->post_type !== 'transandn') {
			return new WP_Error(
				'rest_transandn_not_found',
				'Phần tử không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		$response = [
			'required_content' => '',
			'info' => '',
			'zalo' => ''
		];
		
		$default_data = $this->get_default_data($transandn);

		$transandn_data = $this->get_transandn_data($transandn, $client);

		$response['required'] = ($transandn_data['required']!='')?'<div class="bg-danger" title="'.esc_attr($transandn_data['required_label']).'" data-bs-toggle="tooltip">'.esc_html(date('d/m', strtotime($transandn_data['required']))).'</div>':'';
		$response['created'] = ($transandn_data['created']!='')?'<div class="bg-danger" title="'.esc_attr($transandn_data['created_label']).'" data-bs-toggle="tooltip">'.esc_html(date('d/m', strtotime($transandn_data['created']))).'</div>':'';
		$response['completed'] = ($transandn_data['completed']!='')?'<div class="bg-danger" title="'.esc_attr($transandn_data['completed_label']).'" data-bs-toggle="tooltip">'.esc_html(date('d/m', strtotime($transandn_data['completed']))).'</div>':'';
		$response['sent'] = ($transandn_data['sent']!='')?'<div class="bg-danger" title="'.esc_attr($transandn_data['sent_label']).'" data-bs-toggle="tooltip">'.esc_html(date('d/m', strtotime($transandn_data['sent']))).'</div>':'';

		ob_start();
		
		if($transandn_data['required_content']!='') {
			$required_content = '<div class="copy-text">'.wp_format_content($transandn_data['required_content']).'</div><div class="text-end mb-3"><a class="zalo-copy btn btn-sm btn-primary" href="#">Copy</a></div>';
			?>
			<button type="button" class="btn-shadow btn btn-sm btn-danger fw-bold me-1" data-bs-toggle="popover" data-bs-title="Nội dung áp dụng" data-bs-content="<?=esc_attr($required_content)?>" data-bs-html="true" data-bs-sanitize="false">ÁP DỤNG</button>
			<?php
		}

		$response['required_content'] = ob_get_clean();

		ob_start();
		if($default_data['stage_options']) {
			?>
			<div class="transandn-state-options mt-3 d-flex justify-content-center align-items-center flex-wrap">
			<?php
			foreach ($default_data['stage_options'] as $op) {
				if($op['images']) {
				?>
				<div class="m-1 pswp-gallery">
					<?php
					foreach ($op['images'] as $key => $value) {
						$src_full = wp_get_attachment_image_src( $value['attachment_id'], 'full' );
						if($key==0) {
						?>
						<a class="btn btn-sm btn-primary" href="<?=esc_url($src_full[0])?>" data-pswp-width="<?=$src_full[1]?>" data-pswp-height="<?=$src_full[2]?>"><?=esc_html($op['name'])?></a>
						<?php
						} else {
						?>
						<a class="d-none" href="<?=esc_url($src_full[0])?>" data-pswp-width="<?=$src_full[1]?>" data-pswp-height="<?=$src_full[2]?>"></a>
						<?php	
						}
					}
					?>		
				</div>
				<?php
				}
			}
			?>	
			</div>
			<?php
		}
		?>
		<div class="transandn-title pt-3 mb-1 fs-5 text-green text-uppercase">
			<?php echo esc_html(get_the_title( $transandn )); ?>
		</div>
		
		<?php
		if($transandn_data['note']) {
			?>
			<div class="mb-2 text-red fw-bold"><?=esc_html($transandn_data['note'])?></div>
			<?php
		}

		if($transandn_data['zalo1']!='' || $transandn_data['zalo2']!='' || $transandn_data['zalo3']!='' || $transandn_data['zalo4']!='' || $transandn_data['zalo5']!='') {
		?>
		<div class="d-flex flex-wrap justify-content-center advisory-zalos mb-2">
			<?php
			if($transandn_data['zalo1']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($transandn_data['zalo1'])?>" target="_blank">Zalo 1</a>
				<?php
			}

			if($transandn_data['zalo2']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($transandn_data['zalo2'])?>" target="_blank">Zalo 2</a>
				<?php
			}

			if($transandn_data['zalo3']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($transandn_data['zalo3'])?>" target="_blank">Zalo 3</a>
				<?php
			}

			if($transandn_data['zalo4']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($transandn_data['zalo4'])?>" target="_blank">Zalo 4</a>
				<?php
			}

			if($transandn_data['zalo5']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($transandn_data['zalo5'])?>" target="_blank">Zalo 5</a>
				<?php
			}
			?>
		</div>
		<?php
		}
		if($transandn_data['url1']!='' || $transandn_data['url2']!='' || $transandn_data['url3']!='' || $transandn_data['url4']!='' || $transandn_data['url5']!='' || $transandn_data['url6']!='' || $transandn_data['url7']!='' || $transandn_data['url8']!='' || $transandn_data['url9']!='' || $transandn_data['url10']!='') {
		?>
		<div class="d-flex flex-wrap justify-content-center advisory-urls mb-2">
			<?php
			if($transandn_data['url1']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($transandn_data['url1'])?>" target="_blank">Link 1</a>
				<?php
			}

			if($transandn_data['url2']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($transandn_data['url2'])?>" target="_blank">Link 2</a>
				<?php
			}

			if($transandn_data['url3']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($transandn_data['url3'])?>" target="_blank">Link 3</a>
				<?php
			}

			if($transandn_data['url4']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($transandn_data['url4'])?>" target="_blank">Link 4</a>
				<?php
			}

			if($transandn_data['url5']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($transandn_data['url5'])?>" target="_blank">Link 5</a>
				<?php
			}

			if($transandn_data['url6']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($transandn_data['url6'])?>" target="_blank">Link 6</a>
				<?php
			}

			if($transandn_data['url7']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($transandn_data['url7'])?>" target="_blank">Link 7</a>
				<?php
			}

			if($transandn_data['url8']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($transandn_data['url8'])?>" target="_blank">Link 8</a>
				<?php
			}

			if($transandn_data['url9']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($transandn_data['url9'])?>" target="_blank">Link 9</a>
				<?php
			}

			if($transandn_data['url10']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($transandn_data['url10'])?>" target="_blank">Link 10</a>
				<?php
			}
			?>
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
		$client = $request->get_param('client');
		$transandn = $request->get_param('transandn');

		$client_term = get_term_by( 'term_id', $client, 'passwords' );
		$transandn_post = get_post($transandn);

		if ($client_term === false) {
			return new WP_Error(
				'rest_client_not_found',
				'Chủ đầu tư không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		if (!$transandn_post || $transandn_post->post_type !== 'transandn') {
			return new WP_Error(
				'rest_transandn_not_found',
				'Phần tử không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		$transandn_data = $this->get_transandn_data($transandn, $client);

		ob_start();
		?>
		<form id="frm-edit-transandn" method="POST" action="" enctype="multipart/form-data">
			<input type="hidden" id="client" name="client" value="<?=$client?>">
			<input type="hidden" id="transandn" name="transandn" value="<?=$transandn?>">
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
							wp_editor( $transandn_data['required_content'], 'required_content', $settings);
							?>
							<input type="hidden" id="required_content_settings" value="<?=esc_attr(json_encode($settings))?>">
						</div>
					</div>
				</div>
				<div class="col-lg-5">
					<div class="h-100">
						<div class="sticky-top">
							<div class="mb-3">
								<input class="form-control mb-2" type="text" value="<?php echo ($transandn_data['required_label']!='')?esc_html($transandn_data['required_label']):''; ?>" name="transandn_required_label" id="transandn_required_label" placeholder="Ghi chú ngày 1">
								<input class="form-control" type="date" value="<?php echo ($transandn_data['required']!='')?esc_html(date('Y-m-d', strtotime($transandn_data['required']))):''; ?>" name="transandn_required" id="transandn_required">
							</div>
							<div class="mb-3">
								<input class="form-control mb-2" type="text" value="<?php echo ($transandn_data['created_label']!='')?esc_html($transandn_data['created_label']):''; ?>" name="transandn_created_label" id="transandn_created_label" placeholder="Ghi chú ngày 2">
								<input class="form-control" type="date" value="<?php echo ($transandn_data['created']!='')?esc_html(date('Y-m-d', strtotime($transandn_data['created']))):''; ?>" name="transandn_created" id="transandn_created">
							</div>
							<div class="mb-3">
								<input class="form-control mb-2" type="text" value="<?php echo ($transandn_data['completed_label']!='')?esc_html($transandn_data['completed_label']):''; ?>" name="transandn_completed_label" id="transandn_completed_label" placeholder="Ghi chú ngày 3">
								<input class="form-control" type="date" value="<?php echo ($transandn_data['completed']!='')?esc_html(date('Y-m-d', strtotime($transandn_data['completed']))):''; ?>" name="transandn_completed" id="transandn_completed">
							</div>
							<div class="mb-3">
								<input class="form-control mb-2" type="text" value="<?php echo ($transandn_data['sent_label']!='')?esc_html($transandn_data['sent_label']):''; ?>" name="transandn_sent_label" id="transandn_sent_label" placeholder="Ghi chú ngày 4">
								<input class="form-control" type="date" value="<?php echo ($transandn_data['sent']!='')?esc_html(date('Y-m-d', strtotime($transandn_data['sent']))):''; ?>" name="transandn_sent" id="transandn_sent">
							</div>
							<div class="mb-3">
								Ghi chú
								<input type="text" id="transandn_note" name="transandn_note" class="form-control" value="<?php echo esc_attr($transandn_data['note']); ?>">
							</div>
							<div class="mb-3">
								Link nhóm zalo 1
								<input type="text" id="transandn_zalo1" name="transandn_zalo1" class="form-control" value="<?php echo esc_attr($transandn_data['zalo1']); ?>">
							</div>
							<div class="mb-3">
								Link nhóm zalo 2
								<input type="text" id="transandn_zalo2" name="transandn_zalo2" class="form-control" value="<?php echo esc_attr($transandn_data['zalo2']); ?>">
							</div>
							<div class="mb-3">
								Link nhóm zalo 3
								<input type="text" id="transandn_zalo3" name="transandn_zalo3" class="form-control" value="<?php echo esc_attr($transandn_data['zalo3']); ?>">
							</div>
							<div class="mb-3">
								Link nhóm zalo 4
								<input type="text" id="transandn_zalo4" name="transandn_zalo4" class="form-control" value="<?php echo esc_attr($transandn_data['zalo4']); ?>">
							</div>
							<div class="mb-3">
								Link nhóm zalo 5
								<input type="text" id="transandn_zalo5" name="transandn_zalo5" class="form-control" value="<?php echo esc_attr($transandn_data['zalo5']); ?>">
							</div>
							<div class="mb-3">
								Link dữ liệu 1
								<input type="text" id="transandn_url1" name="transandn_url1" class="form-control" value="<?php echo esc_attr($transandn_data['url1']); ?>">
							</div>
							<div class="mb-3">
								Link dữ liệu 2
								<input type="text" id="transandn_url2" name="transandn_url2" class="form-control" value="<?php echo esc_attr($transandn_data['url2']); ?>">
							</div>
							<div class="mb-3">
								Link dữ liệu 3
								<input type="text" id="transandn_url3" name="transandn_url3" class="form-control" value="<?php echo esc_attr($transandn_data['url3']); ?>">
							</div>
							<div class="mb-3">
								Link dữ liệu 4
								<input type="text" id="transandn_url4" name="transandn_url4" class="form-control" value="<?php echo esc_attr($transandn_data['url4']); ?>">
							</div>
							<div class="mb-3">
								Link dữ liệu 5
								<input type="text" id="transandn_url5" name="transandn_url5" class="form-control" value="<?php echo esc_attr($transandn_data['url5']); ?>">
							</div>
							<div class="mb-3">
								Link dữ liệu 6
								<input type="text" id="transandn_url6" name="transandn_url6" class="form-control" value="<?php echo esc_attr($transandn_data['url6']); ?>">
							</div>
							<div class="mb-3">
								Link dữ liệu 7
								<input type="text" id="transandn_url7" name="transandn_url7" class="form-control" value="<?php echo esc_attr($transandn_data['url7']); ?>">
							</div>
							<div class="mb-3">
								Link dữ liệu 8
								<input type="text" id="transandn_url8" name="transandn_url8" class="form-control" value="<?php echo esc_attr($transandn_data['url8']); ?>">
							</div>
							<div class="mb-3">
								Link dữ liệu 9
								<input type="text" id="transandn_url9" name="transandn_url9" class="form-control" value="<?php echo esc_attr($transandn_data['url9']); ?>">
							</div>
							<div class="mb-3">
								Link dữ liệu 10
								<input type="text" id="transandn_url10" name="transandn_url10" class="form-control" value="<?php echo esc_attr($transandn_data['url10']); ?>">
							</div>
							
						</div>
					</div>
				</div>
				
			</div>
			<div id="edit-transandn-response" class="text-center"></div>
			<div class="mb-3">
				<button type="submit" class="btn btn-lg btn-danger text-uppercase fw-bold text-yellow text-nowrap d-block w-100" id="edit-transandn-submit">Lưu lại</button>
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

	public function fetch_transandn_data(\WP_REST_Request $request) {
		$id = ($request->has_param('id'))?absint($request->get_param('id')):0;

		if (!$id) {
			return new \WP_Error(
				'rest_transandn_not_found',
				'Thành phần không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		$transandn = get_post($id);

		if (!$transandn || $transandn->post_type !== 'transandn') {
			return new \WP_Error(
				'rest_transandn_not_found',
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
		echo '<table class="transandn-data table table-striped table-hover table-bordered">';
		foreach ($clients as $client) {
			$transandn_data = $this->get_transandn_data($id, $client->term_id);

			// 'zalo1'=>'',
			// 'zalo2'=>'',
			// 'zalo3'=>'',
			// 'zalo4'=>'',
			// 'zalo5'=>'',
			// 'url1'=>'',
			// 'url2'=>'',
			// 'url3'=>'',
			// 'url4'=>'',
			// 'url5'=>'',
			// 'url6'=>'',
			// 'url7'=>'',
			// 'url8'=>'',
			// 'url9'=>'',
			// 'url10'=>'',
			

			if(
				empty($transandn_data['zalo1']) && 
				empty($transandn_data['zalo2']) && 
				empty($transandn_data['zalo3']) && 
				empty($transandn_data['zalo4']) && 
				empty($transandn_data['zalo5']) && 
				empty($transandn_data['url1']) && 
				empty($transandn_data['url2']) && 
				empty($transandn_data['url3']) && 
				empty($transandn_data['url4']) && 
				empty($transandn_data['url5']) && 
				empty($transandn_data['url6']) && 
				empty($transandn_data['url7']) && 
				empty($transandn_data['url8']) && 
				empty($transandn_data['url9']) && 
				empty($transandn_data['url10'])
				
			) {
				continue;
			}

			$has_data = true;
			?>
			<tr class="table-dark">
				<td colspan="2"><h6 class="text-uppercase fw-bold p-0 m-0"><?=esc_html($client->name)?></h6></td>
			</tr>
			<tr>
				<td width="150">Link nhóm zalo 1:</td>
				<td><a href="<?=esc_url($transandn_data['zalo1'])?>" target="_blank"><?=esc_url($transandn_data['zalo1'])?></a></td>
			</tr>
			<tr>
				<td>Link nhóm zalo 2:</td>
				<td><a href="<?=esc_url($transandn_data['zalo2'])?>" target="_blank"><?=esc_url($transandn_data['zalo2'])?></a></td>
			</tr>
			<tr>
				<td>Link nhóm zalo 3:</td>
				<td><a href="<?=esc_url($transandn_data['zalo3'])?>" target="_blank"><?=esc_url($transandn_data['zalo3'])?></a></td>
			</tr>
			<tr>
				<td>Link nhóm zalo 4:</td>
				<td><a href="<?=esc_url($transandn_data['zalo4'])?>" target="_blank"><?=esc_url($transandn_data['zalo4'])?></a></td>
			</tr>
			<tr>
				<td>Link nhóm zalo 5:</td>
				<td><a href="<?=esc_url($transandn_data['zalo5'])?>" target="_blank"><?=esc_url($transandn_data['zalo5'])?></a></td>
			</tr>
			<tr>
				<td>Link dữ liệu 1:</td>
				<td><a href="<?=esc_url($transandn_data['url1'])?>" target="_blank"><?=esc_url($transandn_data['url1'])?></a></td>
			</tr>
			<tr>
				<td>Link dữ liệu 2:</td>
				<td><a href="<?=esc_url($transandn_data['url2'])?>" target="_blank"><?=esc_url($transandn_data['url2'])?></a></td>
			</tr>
			<tr>
				<td>Link dữ liệu 3:</td>
				<td><a href="<?=esc_url($transandn_data['url3'])?>" target="_blank"><?=esc_url($transandn_data['url3'])?></a></td>
			</tr>
			<tr>
				<td>Link dữ liệu 4:</td>
				<td><a href="<?=esc_url($transandn_data['url4'])?>" target="_blank"><?=esc_url($transandn_data['url4'])?></a></td>
			</tr>
			<tr>
				<td>Link dữ liệu 5:</td>
				<td><a href="<?=esc_url($transandn_data['url5'])?>" target="_blank"><?=esc_url($transandn_data['url5'])?></a></td>
			</tr>
			<tr>
				<td>Link dữ liệu 6:</td>
				<td><a href="<?=esc_url($transandn_data['url6'])?>" target="_blank"><?=esc_url($transandn_data['url6'])?></a></td>
			</tr>
			<tr>
				<td>Link dữ liệu 7:</td>
				<td><a href="<?=esc_url($transandn_data['url7'])?>" target="_blank"><?=esc_url($transandn_data['url7'])?></a></td>
			</tr>
			<tr>
				<td>Link dữ liệu 8:</td>
				<td><a href="<?=esc_url($transandn_data['url8'])?>" target="_blank"><?=esc_url($transandn_data['url8'])?></a></td>
			</tr>
			<tr>
				<td>Link dữ liệu 9:</td>
				<td><a href="<?=esc_url($transandn_data['url9'])?>" target="_blank"><?=esc_url($transandn_data['url9'])?></a></td>
			</tr>
			<tr>
				<td>Link dữ liệu 10:</td>
				<td><a href="<?=esc_url($transandn_data['url10'])?>" target="_blank"><?=esc_url($transandn_data['url10'])?></a></td>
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
		if (current_user_can('manage_options') || current_user_can('edit_transandns')) {
			return true;
		}

		// 6. Trả về mã lỗi 403 chuẩn RESTful
		return new WP_Error('rest_cannot_edit', 'Không có quyền!', array('status' => 403));
	}

	public function get_default_data($transandn_id) {
		return [
			'stage_options' => fw_get_db_post_option($transandn_id, 'transandn_stage_options'),
			'content' => fw_get_db_post_option($transandn_id, 'transandn_content'),
			'content_voice' => fw_get_db_post_option($transandn_id, 'transandn_content_voice'),
			'zalo' => fw_get_db_post_option($transandn_id, 'transandn_zalo'),
			'pcpath' => fw_get_db_post_option($transandn_id, 'transandn_pcpath'),
			'url' => fw_get_db_post_option($transandn_id, 'transandn_default_url'),
			
		];
	}

	public function set_data($client, $data) {
		return update_term_meta( $client, 'transandn', $data );
	}

	public function get_transandn_data($transandn, $client) {
		$data = $this->get_data($client);
		return $this->get_transandn_data_from_data($transandn, $data);
	}

	public function get_transandn_data_from_data($transandn, $data) {
		$transandn_data = isset($data[$transandn]) ? $data[$transandn] : $this->default;
		$transandn_data += $this->default;
		return $transandn_data;
	}

	public function get_data($client) {
		$data = get_term_meta($client, 'transandn', true);
		if(!is_array($data)) $data = [];
		return $data;
	}

	public function edit_modal() {
		?>
		<div class="modal fade" id="edit-transandn" data-bs-backdrop="static" data-bs-focus="false" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="edit-transandn-label">
			<div class="modal-dialog modal-xl modal-dialog-scrollable">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title" id="edit-transandn-label"></h5>
						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
					</div>
					<div class="modal-body"></div>
				</div>
			</div>
		</div>
		<div class="modal fade" id="transandn-data" tabindex="-1" role="dialog" aria-labelledby="transandn-data-label">
			<div class="modal-dialog modal-xl modal-dialog-scrollable">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title" id="transandn-data-label"></h5>
						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
					</div>
					<div class="modal-body">Đang tải...</div>
				</div>
			</div>
		</div>
		<?php
	}
}
