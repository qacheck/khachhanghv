<?php
/**
 * Module "design" (chuyển từ shortcode Unyson [design]). Khai báo trong modules/design/module.php.
 * Hook, nạp view/asset, in modal: xem inc/modules/class-shortcode-module.php
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class HV_Design_Module extends \HomeViet\Modules\Shortcode_Module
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
		register_rest_route('theme-api/v1', '/design/edit-form', [
			'methods' => WP_REST_Server::READABLE,
			'callback' => [$this, 'get_edit_form'],
			'permission_callback' => [$this, 'check_permission'],
			'args' => [ // làm sạch tham số
				'design' => [
					'required'          => true,
					'validate_callback' => function($param) {
						return is_numeric($param);
					},
					'sanitize_callback' => 'absint',
				]
			]
		]);

		register_rest_route('theme-api/v1', '/design/get-info', [
			'methods' => WP_REST_Server::READABLE,
			'callback' => [$this, 'get_info'],
			'permission_callback' => [$this, 'check_permission'],
			'args' => [ // làm sạch tham số
				'design' => [
					'required'          => true,
					'validate_callback' => function($param) {
						return is_numeric($param);
					},
					'sanitize_callback' => 'absint',
				]
			]
		]);

		register_rest_route('theme-api/v1', '/design/update', [
			'methods' => WP_REST_Server::CREATABLE,
			'callback' => [$this, 'update_design'],
			'permission_callback' => [$this, 'check_permission'],
		]);

		register_rest_route('theme-api/v1', '/design/toggle-hide', [
			'methods' => WP_REST_Server::CREATABLE,
			'callback' => [$this, 'design_toggle_hide'],
			'permission_callback' => [$this, 'check_permission'],
			'args' => [ // làm sạch tham số
				'design' => [
					'required'          => true,
					'validate_callback' => function($param) {
						return is_numeric($param);
					},
					'sanitize_callback' => 'absint',
				]
			]
		]);

		register_rest_route('theme-api/v1', '/design/toggle', [
			'methods' => WP_REST_Server::CREATABLE,
			'callback' => [$this, 'design_toggle'],
			'permission_callback' => [$this, 'check_permission'],
			'args' => [ // làm sạch tham số
				'design' => [
					'required'          => true,
					'validate_callback' => function($param) {
						return is_numeric($param);
					},
					'sanitize_callback' => 'absint',
				]
			]
		]);

		register_rest_route('theme-api/v1', '/design/sort', [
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

		register_rest_route('theme-api/v1', '/design/arrange-item', [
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

		$design = get_post( $id );

		if(!($design instanceof \WP_Post)) {
			return new WP_Error(
				'rest_design_incorrect',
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

	public function design_toggle(\WP_REST_Request $request) {
		$design = $request->has_param('design')?absint($request->get_param('design')):0;

		$design_post = get_post($design);

		if (!$design_post || $design_post->post_type !== 'design') {
			return new WP_Error(
				'rest_design_not_found',
				'Phần tử không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		$response = 0;
		
		$design_removed = get_post_meta( $design, '_design_removed', true );

		if($design_removed=='yes') {
			$design_removed = 'no';
			$response = -1;
		} else {
			$design_removed = 'yes';
			$response = 1;
		}

		update_post_meta($design, '_design_removed', $design_removed);
		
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

	public function design_toggle_hide(\WP_REST_Request $request) {
		$design = $request->has_param('design')?absint($request->get_param('design')):0;

		$design_post = get_post($design);

		if (!$design_post || $design_post->post_type !== 'design') {
			return new WP_Error(
				'rest_design_not_found',
				'Phần tử không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		$response = 0;
		
		$design_hide = get_post_meta( $design, '_design_hide', true );

		if($design_hide=='no') {
			$design_hide = 'yes';
			$response = 1;
		} else {
			$design_hide = 'no';
			$response = -1;
		}

		update_post_meta($design, '_design_hide', $design_hide);
		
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

	public function update_design(\WP_REST_Request $request) {
		$design = $request->has_param('design')?absint($request->get_param('design')):0;

		$design_post = get_post($design);

		if (!$design_post || $design_post->post_type !== 'design') {
			return new WP_Error(
				'rest_design_not_found',
				'Phần tử không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		$design_content = $request->has_param('design_content') ? wp_kses_post($request->get_param('design_content')) : '';
		$design_proc1_label = $request->has_param('design_proc1_label') ? sanitize_text_field($request->get_param('design_proc1_label')) : '';
		$design_proc1 = $request->has_param('design_proc1') ? sanitize_text_field($request->get_param('design_proc1')) : '';
		$design_proc2_label = $request->has_param('design_proc2_label') ? sanitize_text_field($request->get_param('design_proc2_label')) : '';
		$design_proc2 = $request->has_param('design_proc2') ? sanitize_text_field($request->get_param('design_proc2')) : '';
		$design_proc3_label = $request->has_param('design_proc3_label') ? sanitize_text_field($request->get_param('design_proc3_label')) : '';
		$design_proc3 = $request->has_param('design_proc3') ? sanitize_text_field($request->get_param('design_proc3')) : '';
		$design_proc4_label = $request->has_param('design_proc4_label') ? sanitize_text_field($request->get_param('design_proc4_label')) : '';
		$design_proc4 = $request->has_param('design_proc4') ? sanitize_text_field($request->get_param('design_proc4')) : '';
		
		$design_zalo1 = $request->has_param('design_zalo1') ? sanitize_text_field($request->get_param('design_zalo1')) : '';
		$design_zalo2 = $request->has_param('design_zalo2') ? sanitize_text_field($request->get_param('design_zalo2')) : '';
		$design_zalo3 = $request->has_param('design_zalo3') ? sanitize_text_field($request->get_param('design_zalo3')) : '';
		$design_zalo4 = $request->has_param('design_zalo4') ? sanitize_text_field($request->get_param('design_zalo4')) : '';
		$design_zalo5 = $request->has_param('design_zalo5') ? sanitize_text_field($request->get_param('design_zalo5')) : '';

		$design_url1 = $request->has_param('design_url1') ? sanitize_text_field($request->get_param('design_url1')) : '';
		$design_url2 = $request->has_param('design_url2') ? sanitize_text_field($request->get_param('design_url2')) : '';
		$design_url3 = $request->has_param('design_url3') ? sanitize_text_field($request->get_param('design_url3')) : '';
		$design_url4 = $request->has_param('design_url4') ? sanitize_text_field($request->get_param('design_url4')) : '';
		$design_url5 = $request->has_param('design_url5') ? sanitize_text_field($request->get_param('design_url5')) : '';
		$design_url6 = $request->has_param('design_url6') ? sanitize_text_field($request->get_param('design_url6')) : '';
		$design_url7 = $request->has_param('design_url7') ? sanitize_text_field($request->get_param('design_url7')) : '';
		$design_url8 = $request->has_param('design_url8') ? sanitize_text_field($request->get_param('design_url8')) : '';
		$design_url9 = $request->has_param('design_url9') ? sanitize_text_field($request->get_param('design_url9')) : '';
		$design_url10 = $request->has_param('design_url10') ? sanitize_text_field($request->get_param('design_url10')) : '';

		$new_design_data = [
			'content' => $design_content,
			'proc1_label' => $design_proc1_label,
			'proc1' => $design_proc1,
			'proc2_label' => $design_proc2_label,
			'proc2' => $design_proc2,
			'proc3_label' => $design_proc3_label,
			'proc3' => $design_proc3,
			'proc4_label' => $design_proc4_label,
			'proc4' => $design_proc4,
			'zalo1' => $design_zalo1,
			'zalo2' => $design_zalo2,
			'zalo3' => $design_zalo3,
			'zalo4' => $design_zalo4,
			'zalo5' => $design_zalo5,
			'url1' => $design_url1,
			'url2' => $design_url2,
			'url3' => $design_url3,
			'url4' => $design_url4,
			'url5' => $design_url5,
			'url6' => $design_url6,
			'url7' => $design_url7,
			'url8' => $design_url8,
			'url9' => $design_url9,
			'url10' => $design_url10,
		];

		$this->set_data($design, $new_design_data);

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
		$design = $request->get_param('design');

		$design_post = get_post($design);

		if (!$design_post || $design_post->post_type !== 'design') {
			return new WP_Error(
				'rest_design_not_found',
				'Phần tử không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		$response = [
			'content' => '',
			'info' => '',
			'proc1' => '',
			'proc2' => '',
			'proc3' => '',
			'proc4' => '',
		];
		
		
		$default = $this->get_default_data($design);

		$design_data = $this->get_data($design);
		
		$response['proc1'] = (isset($design_data['proc1']) && $design_data['proc1']!='')?'<div class="bg-danger" title="'.esc_attr($design_data['proc1_label']).'">'.esc_html(date('d/m', strtotime($design_data['proc1']))).'</div>':'';
		$response['proc2'] = (isset($design_data['proc2']) && $design_data['proc2']!='')?'<div class="bg-danger" title="'.esc_attr($design_data['proc2_label']).'">'.esc_html(date('d/m', strtotime($design_data['proc2']))).'</div>':'';
		$response['proc3'] = (isset($design_data['proc3']) && $design_data['proc3']!='')?'<div class="bg-danger" title="'.esc_attr($design_data['proc3_label']).'">'.esc_html(date('d/m', strtotime($design_data['proc3']))).'</div>':'';
		$response['proc4'] = (isset($design_data['proc4']) && $design_data['proc4']!='')?'<div class="bg-danger" title="'.esc_attr($design_data['proc4_label']).'">'.esc_html(date('d/m', strtotime($design_data['proc4']))).'</div>':'';

		ob_start();
		
		if($design_data['content']!='') {
			$content = '<div class="copy-text">'.wp_format_content($design_data['content']).'</div><div class="text-end mb-3"><a class="zalo-copy btn btn-sm btn-primary" href="#">Copy</a></div>';
			?>
			<button type="button" class="btn-shadow btn btn-sm btn-danger fw-bold me-1" data-bs-toggle="popover" data-bs-title="Nội dung áp dụng" data-bs-content="<?=esc_attr($content)?>" data-bs-html="true" data-bs-sanitize="false">ÁP DỤNG</button>
			<?php
		}

		$response['content'] = ob_get_clean();

		ob_start();

		if($default['stage_options']) {
			?>
			<div class="design-state-options mt-3 d-flex justify-content-center align-items-center flex-wrap">
			<?php
			foreach ($default['stage_options'] as $op) {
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
		<div class="design-title pt-3 mb-2 fs-5 text-green text-uppercase">
			<?php echo esc_html(get_the_title( $design )); ?>
		</div>
		
		<?php
		if($design_data['zalo1']!='' || $design_data['zalo2']!='' || $design_data['zalo3']!='' || $design_data['zalo4']!='' || $design_data['zalo5']!='') {
		?>
		<div class="d-flex flex-wrap justify-content-center advisory-zalos mb-2">
			<?php
			if($design_data['zalo1']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($design_data['zalo1'])?>" target="_blank">Zalo 1</a>
				<?php
			}

			if($design_data['zalo2']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($design_data['zalo2'])?>" target="_blank">Zalo 2</a>
				<?php
			}

			if($design_data['zalo3']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($design_data['zalo3'])?>" target="_blank">Zalo 3</a>
				<?php
			}

			if($design_data['zalo4']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($design_data['zalo4'])?>" target="_blank">Zalo 4</a>
				<?php
			}

			if($design_data['zalo5']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($design_data['zalo5'])?>" target="_blank">Zalo 5</a>
				<?php
			}
			?>
		</div>
		<?php
		}
		if($design_data['url1']!='' || $design_data['url2']!='' || $design_data['url3']!='' || $design_data['url4']!='' || $design_data['url5']!='' || $design_data['url6']!='' || $design_data['url7']!='' || $design_data['url8']!='' || $design_data['url9']!='' || $design_data['url10']!='') {
		?>
		<div class="d-flex flex-wrap justify-content-center advisory-urls mb-2">
			<?php
			if($design_data['url1']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($design_data['url1'])?>" target="_blank">Link 1</a>
				<?php
			}

			if($design_data['url2']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($design_data['url2'])?>" target="_blank">Link 2</a>
				<?php
			}

			if($design_data['url3']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($design_data['url3'])?>" target="_blank">Link 3</a>
				<?php
			}

			if($design_data['url4']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($design_data['url4'])?>" target="_blank">Link 4</a>
				<?php
			}

			if($design_data['url5']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($design_data['url5'])?>" target="_blank">Link 5</a>
				<?php
			}

			if($design_data['url6']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($design_data['url6'])?>" target="_blank">Link 6</a>
				<?php
			}

			if($design_data['url7']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($design_data['url7'])?>" target="_blank">Link 7</a>
				<?php
			}

			if($design_data['url8']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($design_data['url8'])?>" target="_blank">Link 8</a>
				<?php
			}

			if($design_data['url9']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($design_data['url9'])?>" target="_blank">Link 9</a>
				<?php
			}

			if($design_data['url10']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($design_data['url10'])?>" target="_blank">Link 10</a>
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
		$design = $request->get_param('design');

		$design_post = get_post($design);

		if (!$design_post || $design_post->post_type !== 'design') {
			return new WP_Error(
				'rest_design_not_found',
				'Phần tử không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		$design_data = $this->get_data($design);
		
		ob_start();
		?>
		<form id="frm-edit-design" method="POST" action="">
			<input type="hidden" id="design" name="design" value="<?=$design?>">
			<div class="row mb-3">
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
							wp_editor( $design_data['content'], 'design_content', $settings);
							?>
							<input type="hidden" id="design_content_settings" value="<?=esc_attr(json_encode($settings))?>">
						</div>
						</div>
					</div>
				</div>
				<div class="col-lg-5">
					<div class="h-100">
						<div class="sticky-top">
							<div class="mb-3">
								<input class="form-control mb-2" type="text" value="<?php echo ($design_data['proc1_label']!='')?esc_html($design_data['proc1_label']):''; ?>" name="design_proc1_label" id="design_proc1_label" placeholder="Ghi chú ngày 1">
								<input class="form-control" type="date" value="<?php echo ($design_data['proc1']!='')?esc_html(date('Y-m-d', strtotime($design_data['proc1']))):''; ?>" name="design_proc1" id="design_proc1">
							</div>
							<div class="mb-3">
								<input class="form-control mb-2" type="text" value="<?php echo ($design_data['proc2_label']!='')?esc_html($design_data['proc2_label']):''; ?>" name="design_proc2_label" id="design_proc2_label" placeholder="Ghi chú ngày 2">
								<input class="form-control" type="date" value="<?php echo ($design_data['proc2']!='')?esc_html(date('Y-m-d', strtotime($design_data['proc2']))):''; ?>" name="design_proc2" id="design_proc2">
							</div>
							<div class="mb-3">
								<input class="form-control mb-2" type="text" value="<?php echo ($design_data['proc3_label']!='')?esc_html($design_data['proc3_label']):''; ?>" name="design_proc3_label" id="design_proc3_label" placeholder="Ghi chú ngày 3">
								<input class="form-control" type="date" value="<?php echo ($design_data['proc3']!='')?esc_html(date('Y-m-d', strtotime($design_data['proc3']))):''; ?>" name="design_proc3" id="design_proc3">
							</div>
							<div class="mb-3">
								<input class="form-control mb-2" type="text" value="<?php echo ($design_data['proc4_label']!='')?esc_html($design_data['proc4_label']):''; ?>" name="design_proc4_label" id="design_proc4_label" placeholder="Ghi chú ngày 4">
								<input class="form-control" type="date" value="<?php echo ($design_data['proc4']!='')?esc_html(date('Y-m-d', strtotime($design_data['proc4']))):''; ?>" name="design_proc4" id="design_proc4">
							</div>
							<div class="mb-3">
								Link nhóm zalo 1
								<input type="text" id="design_zalo1" name="design_zalo1" class="form-control" value="<?php echo esc_attr($design_data['zalo1']); ?>">
							</div>
							<div class="mb-3">
								Link nhóm zalo 2
								<input type="text" id="design_zalo2" name="design_zalo2" class="form-control" value="<?php echo esc_attr($design_data['zalo2']); ?>">
							</div>
							<div class="mb-3">
								Link nhóm zalo 3
								<input type="text" id="design_zalo3" name="design_zalo3" class="form-control" value="<?php echo esc_attr($design_data['zalo3']); ?>">
							</div>
							<div class="mb-3">
								Link nhóm zalo 4
								<input type="text" id="design_zalo4" name="design_zalo4" class="form-control" value="<?php echo esc_attr($design_data['zalo4']); ?>">
							</div>
							<div class="mb-3">
								Link nhóm zalo 5
								<input type="text" id="design_zalo5" name="design_zalo5" class="form-control" value="<?php echo esc_attr($design_data['zalo5']); ?>">
							</div>
							<div class="mb-3">
								Link dữ liệu 1
								<input type="text" id="design_url1" name="design_url1" class="form-control" value="<?php echo esc_attr($design_data['url1']); ?>">
							</div>
							<div class="mb-3">
								Link dữ liệu 2
								<input type="text" id="design_url2" name="design_url2" class="form-control" value="<?php echo esc_attr($design_data['url2']); ?>">
							</div>
							<div class="mb-3">
								Link dữ liệu 3
								<input type="text" id="design_url3" name="design_url3" class="form-control" value="<?php echo esc_attr($design_data['url3']); ?>">
							</div>
							<div class="mb-3">
								Link dữ liệu 4
								<input type="text" id="design_url4" name="design_url4" class="form-control" value="<?php echo esc_attr($design_data['url4']); ?>">
							</div>
							<div class="mb-3">
								Link dữ liệu 5
								<input type="text" id="design_url5" name="design_url5" class="form-control" value="<?php echo esc_attr($design_data['url5']); ?>">
							</div>
							<div class="mb-3">
								Link dữ liệu 6
								<input type="text" id="design_url6" name="design_url6" class="form-control" value="<?php echo esc_attr($design_data['url6']); ?>">
							</div>
							<div class="mb-3">
								Link dữ liệu 7
								<input type="text" id="design_url7" name="design_url7" class="form-control" value="<?php echo esc_attr($design_data['url7']); ?>">
							</div>
							<div class="mb-3">
								Link dữ liệu 8
								<input type="text" id="design_url8" name="design_url8" class="form-control" value="<?php echo esc_attr($design_data['url8']); ?>">
							</div>
							<div class="mb-3">
								Link dữ liệu 9
								<input type="text" id="design_url9" name="design_url9" class="form-control" value="<?php echo esc_attr($design_data['url9']); ?>">
							</div>
							<div class="mb-3">
								Link dữ liệu 10
								<input type="text" id="design_url10" name="design_url10" class="form-control" value="<?php echo esc_attr($design_data['url10']); ?>">
							</div>
						</div>
					</div>
				</div>
			</div>
			<div id="edit-design-response" class="text-center"></div>
			<div class="mb-3">
				<button type="submit" class="btn btn-lg btn-danger text-uppercase fw-bold text-yellow text-nowrap d-block w-100" id="edit-design-submit">Lưu lại</button>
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
		if (current_user_can('manage_options') || current_user_can('edit_designs')) {
			return true;
		}

		// 6. Trả về mã lỗi 403 chuẩn RESTful
		return new WP_Error('rest_cannot_edit', 'Không có quyền!', array('status' => 403));
	}

	public function get_default_data($design) {
		return [
			'stage_options' => fw_get_db_post_option($design, 'design_stage_options'),
			'content' => fw_get_db_post_option($design, 'design_content'),
			'content_voice' => fw_get_db_post_option($design, 'design_content_voice'),
			'phone' => fw_get_db_post_option($design, 'design_phone'),
			'zalo' => fw_get_db_post_option($design, 'design_zalo'),
			'estimate_link' => fw_get_db_post_option($design, 'design_estimate_link'),
			'pcpath' => fw_get_db_post_option($design,'design_pcpath'),
		];
	}

	public function set_data($design, $data) {
		return update_post_meta($design, '_data', $data);
	}

	public function get_data($design) {
		$design_data = get_post_meta($design, '_data', true);
		if(empty($design_data)) $design_data = [];
		$design_data += $this->default;
		return $design_data;
	}

	public function edit_modal() {
		?>
		<div class="modal fade" id="edit-designs" data-bs-backdrop="static" data-bs-focus="false" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="edit-designs-label">
			<div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title" id="edit-designs-label"></h5>
						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
					</div>
					<div class="modal-body"></div>
				</div>
			</div>
		</div>
		<?php
	}
}
