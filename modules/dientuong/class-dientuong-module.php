<?php
/**
 * Module "dientuong" (chuyển từ shortcode Unyson [dientuong]). Khai báo trong modules/dientuong/module.php.
 * Hook, nạp view/asset, in modal: xem inc/modules/class-shortcode-module.php
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class HV_Dientuong_Module extends \HomeViet\Modules\Shortcode_Module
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
		register_rest_route('theme-api/v1', '/dientuong/data', [
			'methods' => WP_REST_Server::READABLE,
			'callback' => [$this, 'fetch_dientuong_data'],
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

		register_rest_route('theme-api/v1', '/dientuong/edit-form', [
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
				'dientuong' => [
					'required'          => true,
					'validate_callback' => function($param) {
						return is_numeric($param);
					},
					'sanitize_callback' => 'absint',
				]
			]
		]);

		register_rest_route('theme-api/v1', '/dientuong/get-info', [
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
				'dientuong' => [
					'required'          => true,
					'validate_callback' => function($param) {
						return is_numeric($param);
					},
					'sanitize_callback' => 'absint',
				]
			]
		]);

		register_rest_route('theme-api/v1', '/dientuong/update', [
			'methods' => WP_REST_Server::CREATABLE,
			'callback' => [$this, 'update_dientuong'],
			'permission_callback' => [$this, 'check_permission'],
		]);

		register_rest_route('theme-api/v1', '/dientuong/toggle-hide', [
			'methods' => WP_REST_Server::CREATABLE,
			'callback' => [$this, 'dientuong_toggle_hide'],
			'permission_callback' => [$this, 'check_permission'],
			'args' => [ // làm sạch tham số
				'client' => [
					'required'          => true,
					'validate_callback' => function($param) {
						return is_numeric($param);
					},
					'sanitize_callback' => 'absint',
				],
				'dientuong' => [
					'required'          => true,
					'validate_callback' => function($param) {
						return is_numeric($param);
					},
					'sanitize_callback' => 'absint',
				]
			]
		]);

		register_rest_route('theme-api/v1', '/dientuong/toggle', [
			'methods' => WP_REST_Server::CREATABLE,
			'callback' => [$this, 'dientuong_toggle'],
			'permission_callback' => [$this, 'check_permission'],
			'args' => [ // làm sạch tham số
				'client' => [
					'required'          => true,
					'validate_callback' => function($param) {
						return is_numeric($param);
					},
					'sanitize_callback' => 'absint',
				],
				'dientuong' => [
					'required'          => true,
					'validate_callback' => function($param) {
						return is_numeric($param);
					},
					'sanitize_callback' => 'absint',
				]
			]
		]);

		register_rest_route('theme-api/v1', '/dientuong/sort', [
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

		register_rest_route('theme-api/v1', '/dientuong/arrange-item', [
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

		$dientuong = get_post( $id );

		if(!($dientuong instanceof \WP_Post)) {
			return new WP_Error(
				'rest_dientuong_incorrect',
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

	public function dientuong_toggle(\WP_REST_Request $request) {
		$client = $request->get_param('client');
		$dientuong = $request->get_param('dientuong');

		$client_term = get_term_by( 'term_id', $client, 'passwords' );
		$dientuong_post = get_post($dientuong);

		if ($client_term === false) {
			return new WP_Error(
				'rest_client_not_found',
				'Chủ đầu tư không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		if (!$dientuong_post || $dientuong_post->post_type !== 'dientuong') {
			return new WP_Error(
				'rest_dientuong_not_found',
				'Phần tử không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		$response = 0;
		
		$dientuong_removed = get_term_meta($client, 'dientuong_removed', true);
		if(empty($dientuong_removed)) $dientuong_removed = [];

		if(in_array($dientuong, $dientuong_removed)) {
			unset($dientuong_removed[array_search($dientuong, $dientuong_removed)]);
			$response = -1;
		} else {
			$dientuong_removed[] = $dientuong;
			$response = 1;
		}

		update_term_meta($client, 'dientuong_removed', $dientuong_removed);
		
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

	public function dientuong_toggle_hide(\WP_REST_Request $request) {
		$client = $request->get_param('client');
		$dientuong = $request->get_param('dientuong');

		$client_term = get_term_by( 'term_id', $client, 'passwords' );
		$dientuong_post = get_post($dientuong);

		if ($client_term === false) {
			return new WP_Error(
				'rest_client_not_found',
				'Chủ đầu tư không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		if (!$dientuong_post || $dientuong_post->post_type !== 'dientuong') {
			return new WP_Error(
				'rest_dientuong_not_found',
				'Phần tử không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		$response = 0;

		$dientuong_hide = get_term_meta($client, 'dientuong_hide', true);
		if(empty($dientuong_hide)) $dientuong_hide = [];

		if(in_array($dientuong, $dientuong_hide)) {
			unset($dientuong_hide[array_search($dientuong, $dientuong_hide)]);
			$response = -1;
		} else {
			$dientuong_hide[] = $dientuong;
			$response = 1;
		}

		update_term_meta($client, 'dientuong_hide', $dientuong_hide);
		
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

	public function update_dientuong(\WP_REST_Request $request) {
		$client = $request->get_param('client');
		$dientuong = $request->get_param('dientuong');

		$client_term = get_term_by( 'term_id', $client, 'passwords' );
		$dientuong_post = get_post($dientuong);

		if ($client_term === false) {
			return new WP_Error(
				'rest_client_not_found',
				'Chủ đầu tư không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		if (!$dientuong_post || $dientuong_post->post_type !== 'dientuong') {
			return new WP_Error(
				'rest_dientuong_not_found',
				'Phần tử không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}
			
		$required_content = $request->has_param('required_content')?wp_kses_post($request->get_param('required_content')):'';

		$dientuong_required_label = $request->has_param('dientuong_required_label')?sanitize_text_field($request->get_param('dientuong_required_label')):'';
		$dientuong_required = $request->has_param('dientuong_required')?sanitize_text_field($request->get_param('dientuong_required')):'';
		$dientuong_created_label = $request->has_param('dientuong_created_label')?sanitize_text_field($request->get_param('dientuong_created_label')):'';
		$dientuong_created = $request->has_param('dientuong_created')?sanitize_text_field($request->get_param('dientuong_created')):'';
		$dientuong_completed_label = $request->has_param('dientuong_completed_label')?sanitize_text_field($request->get_param('dientuong_completed_label')):'';
		$dientuong_completed = $request->has_param('dientuong_completed')?sanitize_text_field($request->get_param('dientuong_completed')):'';
		$dientuong_sent_label = $request->has_param('dientuong_sent_label')?sanitize_text_field($request->get_param('dientuong_sent_label')):'';
		$dientuong_sent = $request->has_param('dientuong_sent')?sanitize_text_field($request->get_param('dientuong_sent')):'';

		$dientuong_note = $request->has_param('dientuong_note')?sanitize_text_field($request->get_param('dientuong_note')):'';

		$dientuong_zalo1 = $request->has_param('dientuong_zalo1')?sanitize_text_field($request->get_param('dientuong_zalo1')):'';
		$dientuong_zalo2 = $request->has_param('dientuong_zalo2')?sanitize_text_field($request->get_param('dientuong_zalo2')):'';
		$dientuong_zalo3 = $request->has_param('dientuong_zalo3')?sanitize_text_field($request->get_param('dientuong_zalo3')):'';
		$dientuong_zalo4 = $request->has_param('dientuong_zalo4')?sanitize_text_field($request->get_param('dientuong_zalo4')):'';
		$dientuong_zalo5 = $request->has_param('dientuong_zalo5')?sanitize_text_field($request->get_param('dientuong_zalo5')):'';
		$dientuong_url1 = $request->has_param('dientuong_url1')?sanitize_text_field($request->get_param('dientuong_url1')):'';
		$dientuong_url2 = $request->has_param('dientuong_url2')?sanitize_text_field($request->get_param('dientuong_url2')):'';
		$dientuong_url3 = $request->has_param('dientuong_url3')?sanitize_text_field($request->get_param('dientuong_url3')):'';
		$dientuong_url4 = $request->has_param('dientuong_url4')?sanitize_text_field($request->get_param('dientuong_url4')):'';
		$dientuong_url5 = $request->has_param('dientuong_url5')?sanitize_text_field($request->get_param('dientuong_url5')):'';
		$dientuong_url6 = $request->has_param('dientuong_url6')?sanitize_text_field($request->get_param('dientuong_url6')):'';
		$dientuong_url7 = $request->has_param('dientuong_url7')?sanitize_text_field($request->get_param('dientuong_url7')):'';
		$dientuong_url8 = $request->has_param('dientuong_url8')?sanitize_text_field($request->get_param('dientuong_url8')):'';
		$dientuong_url9 = $request->has_param('dientuong_url9')?sanitize_text_field($request->get_param('dientuong_url9')):'';
		$dientuong_url10 = $request->has_param('dientuong_url10')?sanitize_text_field($request->get_param('dientuong_url10')):'';


		$data = $this->get_data($client);
		//$dientuong_data = $this->get_dientuong_data_from_data($dientuong, $data);

		$new_dientuong_data = [
			'required_content' => $required_content,
			'required_label' => $dientuong_required_label,
			'required' => $dientuong_required,
			'created_label' => $dientuong_created_label,
			'created' => $dientuong_created,
			'completed_label' => $dientuong_completed_label,
			'completed' => $dientuong_completed,
			'sent_label' => $dientuong_sent_label,
			'sent' => $dientuong_sent,
			'note' => $dientuong_note,
			'zalo1' => $dientuong_zalo1,
			'zalo2' => $dientuong_zalo2,
			'zalo3' => $dientuong_zalo3,
			'zalo4' => $dientuong_zalo4,
			'zalo5' => $dientuong_zalo5,
			'url1' => $dientuong_url1,
			'url2' => $dientuong_url2,
			'url3' => $dientuong_url3,
			'url4' => $dientuong_url4,
			'url5' => $dientuong_url5,
			'url6' => $dientuong_url6,
			'url7' => $dientuong_url7,
			'url8' => $dientuong_url8,
			'url9' => $dientuong_url9,
			'url10' => $dientuong_url10,
			
		];


		$data[$dientuong] = $new_dientuong_data;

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
		$dientuong = $request->get_param('dientuong');

		$client_term = get_term_by( 'term_id', $client, 'passwords' );
		$dientuong_post = get_post($dientuong);

		if ($client_term === false) {
			return new WP_Error(
				'rest_client_not_found',
				'Chủ đầu tư không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		if (!$dientuong_post || $dientuong_post->post_type !== 'dientuong') {
			return new WP_Error(
				'rest_dientuong_not_found',
				'Phần tử không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		$response = [
			'required_content' => '',
			'info' => '',
			'zalo' => ''
		];
		
		$default_data = $this->get_default_data($dientuong);

		$dientuong_data = $this->get_dientuong_data($dientuong, $client);

		$response['required'] = ($dientuong_data['required']!='')?'<div class="bg-danger" title="'.esc_attr($dientuong_data['required_label']).'" data-bs-toggle="tooltip">'.esc_html(date('d/m', strtotime($dientuong_data['required']))).'</div>':'';
		$response['created'] = ($dientuong_data['created']!='')?'<div class="bg-danger" title="'.esc_attr($dientuong_data['created_label']).'" data-bs-toggle="tooltip">'.esc_html(date('d/m', strtotime($dientuong_data['created']))).'</div>':'';
		$response['completed'] = ($dientuong_data['completed']!='')?'<div class="bg-danger" title="'.esc_attr($dientuong_data['completed_label']).'" data-bs-toggle="tooltip">'.esc_html(date('d/m', strtotime($dientuong_data['completed']))).'</div>':'';
		$response['sent'] = ($dientuong_data['sent']!='')?'<div class="bg-danger" title="'.esc_attr($dientuong_data['sent_label']).'" data-bs-toggle="tooltip">'.esc_html(date('d/m', strtotime($dientuong_data['sent']))).'</div>':'';

		ob_start();
		
		if($dientuong_data['required_content']!='') {
			$required_content = '<div class="copy-text">'.wp_format_content($dientuong_data['required_content']).'</div><div class="text-end mb-3"><a class="zalo-copy btn btn-sm btn-primary" href="#">Copy</a></div>';
			?>
			<button type="button" class="btn-shadow btn btn-sm btn-danger fw-bold me-1" data-bs-toggle="popover" data-bs-title="Nội dung áp dụng" data-bs-content="<?=esc_attr($required_content)?>" data-bs-html="true" data-bs-sanitize="false">ÁP DỤNG</button>
			<?php
		}

		$response['required_content'] = ob_get_clean();

		ob_start();
		if($default_data['stage_options']) {
			?>
			<div class="dientuong-state-options mt-3 d-flex justify-content-center align-items-center flex-wrap">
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
		<div class="dientuong-title pt-3 mb-1 fs-5 text-green text-uppercase">
			<?php echo esc_html(get_the_title( $dientuong )); ?>
		</div>
		
		<?php
		if($dientuong_data['note']) {
			?>
			<div class="mb-2 text-red fw-bold"><?=esc_html($dientuong_data['note'])?></div>
			<?php
		}
		
		if($dientuong_data['zalo1']!='' || $dientuong_data['zalo2']!='' || $dientuong_data['zalo3']!='' || $dientuong_data['zalo4']!='' || $dientuong_data['zalo5']!='') {
		?>
		<div class="d-flex flex-wrap justify-content-center advisory-zalos mb-2">
			<?php
			if($dientuong_data['zalo1']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($dientuong_data['zalo1'])?>" target="_blank">Zalo 1</a>
				<?php
			}

			if($dientuong_data['zalo2']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($dientuong_data['zalo2'])?>" target="_blank">Zalo 2</a>
				<?php
			}

			if($dientuong_data['zalo3']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($dientuong_data['zalo3'])?>" target="_blank">Zalo 3</a>
				<?php
			}

			if($dientuong_data['zalo4']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($dientuong_data['zalo4'])?>" target="_blank">Zalo 4</a>
				<?php
			}

			if($dientuong_data['zalo5']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($dientuong_data['zalo5'])?>" target="_blank">Zalo 5</a>
				<?php
			}
			?>
		</div>
		<?php
		}
		if($dientuong_data['url1']!='' || $dientuong_data['url2']!='' || $dientuong_data['url3']!='' || $dientuong_data['url4']!='' || $dientuong_data['url5']!='' || $dientuong_data['url6']!='' || $dientuong_data['url7']!='' || $dientuong_data['url8']!='' || $dientuong_data['url9']!='' || $dientuong_data['url10']!='') {
		?>
		<div class="d-flex flex-wrap justify-content-center advisory-urls mb-2">
			<?php
			if($dientuong_data['url1']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($dientuong_data['url1'])?>" target="_blank">Link 1</a>
				<?php
			}

			if($dientuong_data['url2']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($dientuong_data['url2'])?>" target="_blank">Link 2</a>
				<?php
			}

			if($dientuong_data['url3']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($dientuong_data['url3'])?>" target="_blank">Link 3</a>
				<?php
			}

			if($dientuong_data['url4']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($dientuong_data['url4'])?>" target="_blank">Link 4</a>
				<?php
			}

			if($dientuong_data['url5']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($dientuong_data['url5'])?>" target="_blank">Link 5</a>
				<?php
			}

			if($dientuong_data['url6']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($dientuong_data['url6'])?>" target="_blank">Link 6</a>
				<?php
			}

			if($dientuong_data['url7']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($dientuong_data['url7'])?>" target="_blank">Link 7</a>
				<?php
			}

			if($dientuong_data['url8']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($dientuong_data['url8'])?>" target="_blank">Link 8</a>
				<?php
			}

			if($dientuong_data['url9']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($dientuong_data['url9'])?>" target="_blank">Link 9</a>
				<?php
			}

			if($dientuong_data['url10']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($dientuong_data['url10'])?>" target="_blank">Link 10</a>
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
		$dientuong = $request->get_param('dientuong');

		$client_term = get_term_by( 'term_id', $client, 'passwords' );
		$dientuong_post = get_post($dientuong);

		if ($client_term === false) {
			return new WP_Error(
				'rest_client_not_found',
				'Chủ đầu tư không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		if (!$dientuong_post || $dientuong_post->post_type !== 'dientuong') {
			return new WP_Error(
				'rest_dientuong_not_found',
				'Phần tử không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		$dientuong_data = $this->get_dientuong_data($dientuong, $client);

		ob_start();
		?>
		<form id="frm-edit-dientuong" method="POST" action="" enctype="multipart/form-data">
			<input type="hidden" id="client" name="client" value="<?=$client?>">
			<input type="hidden" id="dientuong" name="dientuong" value="<?=$dientuong?>">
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
							wp_editor( $dientuong_data['required_content'], 'required_content', $settings);
							?>
							<input type="hidden" id="required_content_settings" value="<?=esc_attr(json_encode($settings))?>">
						</div>
					</div>
				</div>
				<div class="col-lg-5">
					<div class="h-100">
						<div class="sticky-top">
							<div class="mb-3">
								<input class="form-control mb-2" type="text" value="<?php echo ($dientuong_data['required_label']!='')?esc_html($dientuong_data['required_label']):''; ?>" name="dientuong_required_label" id="dientuong_required_label" placeholder="Ghi chú ngày 1">
								<input class="form-control" type="date" value="<?php echo ($dientuong_data['required']!='')?esc_html(date('Y-m-d', strtotime($dientuong_data['required']))):''; ?>" name="dientuong_required" id="dientuong_required">
							</div>
							<div class="mb-3">
								<input class="form-control mb-2" type="text" value="<?php echo ($dientuong_data['created_label']!='')?esc_html($dientuong_data['created_label']):''; ?>" name="dientuong_created_label" id="dientuong_created_label" placeholder="Ghi chú ngày 2">
								<input class="form-control" type="date" value="<?php echo ($dientuong_data['created']!='')?esc_html(date('Y-m-d', strtotime($dientuong_data['created']))):''; ?>" name="dientuong_created" id="dientuong_created">
							</div>
							<div class="mb-3">
								<input class="form-control mb-2" type="text" value="<?php echo ($dientuong_data['completed_label']!='')?esc_html($dientuong_data['completed_label']):''; ?>" name="dientuong_completed_label" id="dientuong_completed_label" placeholder="Ghi chú ngày 3">
								<input class="form-control" type="date" value="<?php echo ($dientuong_data['completed']!='')?esc_html(date('Y-m-d', strtotime($dientuong_data['completed']))):''; ?>" name="dientuong_completed" id="dientuong_completed">
							</div>
							<div class="mb-3">
								<input class="form-control mb-2" type="text" value="<?php echo ($dientuong_data['sent_label']!='')?esc_html($dientuong_data['sent_label']):''; ?>" name="dientuong_sent_label" id="dientuong_sent_label" placeholder="Ghi chú ngày 4">
								<input class="form-control" type="date" value="<?php echo ($dientuong_data['sent']!='')?esc_html(date('Y-m-d', strtotime($dientuong_data['sent']))):''; ?>" name="dientuong_sent" id="dientuong_sent">
							</div>
							<div class="mb-3">
								Ghi chú
								<input type="text" id="dientuong_note" name="dientuong_note" class="form-control" value="<?php echo esc_attr($dientuong_data['note']); ?>">
							</div>
							<div class="mb-3">
								Link nhóm zalo 1
								<input type="text" id="dientuong_zalo1" name="dientuong_zalo1" class="form-control" value="<?php echo esc_attr($dientuong_data['zalo1']); ?>">
							</div>
							<div class="mb-3">
								Link nhóm zalo 2
								<input type="text" id="dientuong_zalo2" name="dientuong_zalo2" class="form-control" value="<?php echo esc_attr($dientuong_data['zalo2']); ?>">
							</div>
							<div class="mb-3">
								Link nhóm zalo 3
								<input type="text" id="dientuong_zalo3" name="dientuong_zalo3" class="form-control" value="<?php echo esc_attr($dientuong_data['zalo3']); ?>">
							</div>
							<div class="mb-3">
								Link nhóm zalo 4
								<input type="text" id="dientuong_zalo4" name="dientuong_zalo4" class="form-control" value="<?php echo esc_attr($dientuong_data['zalo4']); ?>">
							</div>
							<div class="mb-3">
								Link nhóm zalo 5
								<input type="text" id="dientuong_zalo5" name="dientuong_zalo5" class="form-control" value="<?php echo esc_attr($dientuong_data['zalo5']); ?>">
							</div>
							<div class="mb-3">
								Link dữ liệu 1
								<input type="text" id="dientuong_url1" name="dientuong_url1" class="form-control" value="<?php echo esc_attr($dientuong_data['url1']); ?>">
							</div>
							<div class="mb-3">
								Link dữ liệu 2
								<input type="text" id="dientuong_url2" name="dientuong_url2" class="form-control" value="<?php echo esc_attr($dientuong_data['url2']); ?>">
							</div>
							<div class="mb-3">
								Link dữ liệu 3
								<input type="text" id="dientuong_url3" name="dientuong_url3" class="form-control" value="<?php echo esc_attr($dientuong_data['url3']); ?>">
							</div>
							<div class="mb-3">
								Link dữ liệu 4
								<input type="text" id="dientuong_url4" name="dientuong_url4" class="form-control" value="<?php echo esc_attr($dientuong_data['url4']); ?>">
							</div>
							<div class="mb-3">
								Link dữ liệu 5
								<input type="text" id="dientuong_url5" name="dientuong_url5" class="form-control" value="<?php echo esc_attr($dientuong_data['url5']); ?>">
							</div>
							<div class="mb-3">
								Link dữ liệu 6
								<input type="text" id="dientuong_url6" name="dientuong_url6" class="form-control" value="<?php echo esc_attr($dientuong_data['url6']); ?>">
							</div>
							<div class="mb-3">
								Link dữ liệu 7
								<input type="text" id="dientuong_url7" name="dientuong_url7" class="form-control" value="<?php echo esc_attr($dientuong_data['url7']); ?>">
							</div>
							<div class="mb-3">
								Link dữ liệu 8
								<input type="text" id="dientuong_url8" name="dientuong_url8" class="form-control" value="<?php echo esc_attr($dientuong_data['url8']); ?>">
							</div>
							<div class="mb-3">
								Link dữ liệu 9
								<input type="text" id="dientuong_url9" name="dientuong_url9" class="form-control" value="<?php echo esc_attr($dientuong_data['url9']); ?>">
							</div>
							<div class="mb-3">
								Link dữ liệu 10
								<input type="text" id="dientuong_url10" name="dientuong_url10" class="form-control" value="<?php echo esc_attr($dientuong_data['url10']); ?>">
							</div>
							
						</div>
					</div>
				</div>
				
			</div>
			<div id="edit-dientuong-response" class="text-center"></div>
			<div class="mb-3">
				<button type="submit" class="btn btn-lg btn-danger text-uppercase fw-bold text-yellow text-nowrap d-block w-100" id="edit-dientuong-submit">Lưu lại</button>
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

	public function fetch_dientuong_data(\WP_REST_Request $request) {
		$id = ($request->has_param('id'))?absint($request->get_param('id')):0;

		if (!$id) {
			return new \WP_Error(
				'rest_dientuong_not_found',
				'Thành phần không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		$dientuong = get_post($id);

		if (!$dientuong || $dientuong->post_type !== 'dientuong') {
			return new \WP_Error(
				'rest_dientuong_not_found',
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
		echo '<table class="dientuong-data table table-striped table-hover table-bordered">';
		foreach ($clients as $client) {
			$dientuong_data = $this->get_dientuong_data($id, $client->term_id);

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
				empty($dientuong_data['zalo1']) && 
				empty($dientuong_data['zalo2']) && 
				empty($dientuong_data['zalo3']) && 
				empty($dientuong_data['zalo4']) && 
				empty($dientuong_data['zalo5']) && 
				empty($dientuong_data['url1']) && 
				empty($dientuong_data['url2']) && 
				empty($dientuong_data['url3']) && 
				empty($dientuong_data['url4']) && 
				empty($dientuong_data['url5']) && 
				empty($dientuong_data['url6']) && 
				empty($dientuong_data['url7']) && 
				empty($dientuong_data['url8']) && 
				empty($dientuong_data['url9']) && 
				empty($dientuong_data['url10'])
				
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
				<td><a href="<?=esc_url($dientuong_data['zalo1'])?>" target="_blank"><?=esc_url($dientuong_data['zalo1'])?></a></td>
			</tr>
			<tr>
				<td>Link nhóm zalo 2:</td>
				<td><a href="<?=esc_url($dientuong_data['zalo2'])?>" target="_blank"><?=esc_url($dientuong_data['zalo2'])?></a></td>
			</tr>
			<tr>
				<td>Link nhóm zalo 3:</td>
				<td><a href="<?=esc_url($dientuong_data['zalo3'])?>" target="_blank"><?=esc_url($dientuong_data['zalo3'])?></a></td>
			</tr>
			<tr>
				<td>Link nhóm zalo 4:</td>
				<td><a href="<?=esc_url($dientuong_data['zalo4'])?>" target="_blank"><?=esc_url($dientuong_data['zalo4'])?></a></td>
			</tr>
			<tr>
				<td>Link nhóm zalo 5:</td>
				<td><a href="<?=esc_url($dientuong_data['zalo5'])?>" target="_blank"><?=esc_url($dientuong_data['zalo5'])?></a></td>
			</tr>
			<tr>
				<td>Link dữ liệu 1:</td>
				<td><a href="<?=esc_url($dientuong_data['url1'])?>" target="_blank"><?=esc_url($dientuong_data['url1'])?></a></td>
			</tr>
			<tr>
				<td>Link dữ liệu 2:</td>
				<td><a href="<?=esc_url($dientuong_data['url2'])?>" target="_blank"><?=esc_url($dientuong_data['url2'])?></a></td>
			</tr>
			<tr>
				<td>Link dữ liệu 3:</td>
				<td><a href="<?=esc_url($dientuong_data['url3'])?>" target="_blank"><?=esc_url($dientuong_data['url3'])?></a></td>
			</tr>
			<tr>
				<td>Link dữ liệu 4:</td>
				<td><a href="<?=esc_url($dientuong_data['url4'])?>" target="_blank"><?=esc_url($dientuong_data['url4'])?></a></td>
			</tr>
			<tr>
				<td>Link dữ liệu 5:</td>
				<td><a href="<?=esc_url($dientuong_data['url5'])?>" target="_blank"><?=esc_url($dientuong_data['url5'])?></a></td>
			</tr>
			<tr>
				<td>Link dữ liệu 6:</td>
				<td><a href="<?=esc_url($dientuong_data['url6'])?>" target="_blank"><?=esc_url($dientuong_data['url6'])?></a></td>
			</tr>
			<tr>
				<td>Link dữ liệu 7:</td>
				<td><a href="<?=esc_url($dientuong_data['url7'])?>" target="_blank"><?=esc_url($dientuong_data['url7'])?></a></td>
			</tr>
			<tr>
				<td>Link dữ liệu 8:</td>
				<td><a href="<?=esc_url($dientuong_data['url8'])?>" target="_blank"><?=esc_url($dientuong_data['url8'])?></a></td>
			</tr>
			<tr>
				<td>Link dữ liệu 9:</td>
				<td><a href="<?=esc_url($dientuong_data['url9'])?>" target="_blank"><?=esc_url($dientuong_data['url9'])?></a></td>
			</tr>
			<tr>
				<td>Link dữ liệu 10:</td>
				<td><a href="<?=esc_url($dientuong_data['url10'])?>" target="_blank"><?=esc_url($dientuong_data['url10'])?></a></td>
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
		if (current_user_can('manage_options') || current_user_can('edit_dientuongs')) {
			return true;
		}

		// 6. Trả về mã lỗi 403 chuẩn RESTful
		return new WP_Error('rest_cannot_edit', 'Không có quyền!', array('status' => 403));
	}

	public function get_default_data($dientuong_id) {
		return [
			'stage_options' => fw_get_db_post_option($dientuong_id, 'dientuong_stage_options'),
			'content' => fw_get_db_post_option($dientuong_id, 'dientuong_content'),
			'content_voice' => fw_get_db_post_option($dientuong_id, 'dientuong_content_voice'),
			'zalo' => fw_get_db_post_option($dientuong_id, 'dientuong_zalo'),
			'pcpath' => fw_get_db_post_option($dientuong_id, 'dientuong_pcpath'),
			'url' => fw_get_db_post_option($dientuong_id, 'dientuong_default_url'),
			
		];
	}

	public function set_data($client, $data) {
		return update_term_meta( $client, 'dientuong', $data );
	}

	public function get_dientuong_data($dientuong, $client) {
		$data = $this->get_data($client);
		return $this->get_dientuong_data_from_data($dientuong, $data);
	}

	public function get_dientuong_data_from_data($dientuong, $data) {
		$dientuong_data = isset($data[$dientuong]) ? $data[$dientuong] : $this->default;
		$dientuong_data += $this->default;
		return $dientuong_data;
	}

	public function get_data($client) {
		$data = get_term_meta($client, 'dientuong', true);
		if(!is_array($data)) $data = [];
		return $data;
	}

	public function edit_modal() {
		?>
		<div class="modal fade" id="edit-dientuong" data-bs-backdrop="static" data-bs-focus="false" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="edit-dientuong-label">
			<div class="modal-dialog modal-xl modal-dialog-scrollable">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title" id="edit-dientuong-label"></h5>
						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
					</div>
					<div class="modal-body"></div>
				</div>
			</div>
		</div>
		<div class="modal fade" id="dientuong-data" tabindex="-1" role="dialog" aria-labelledby="dientuong-data-label">
			<div class="modal-dialog modal-xl modal-dialog-scrollable">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title" id="dientuong-data-label"></h5>
						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
					</div>
					<div class="modal-body">Đang tải...</div>
				</div>
			</div>
		</div>
		<?php
	}
}
