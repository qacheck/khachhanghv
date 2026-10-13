<?php
/**
 * Module "ispec" (chuyển từ shortcode Unyson [ispec]). Khai báo trong modules/ispec/module.php.
 * Hook, nạp view/asset, in modal: xem inc/modules/class-shortcode-module.php
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class HV_Ispec_Module extends \HomeViet\Modules\Shortcode_Module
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
		'url0'=>'',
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
		'file_id'=>'',
		'images'=>'',
	];


	public function rest_api_init() {
		register_rest_route('theme-api/v1', '/ispec/data', [
			'methods' => WP_REST_Server::READABLE,
			'callback' => [$this, 'fetch_ispec_data'],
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

		register_rest_route('theme-api/v1', '/ispec/attachment-delete', [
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

		register_rest_route('theme-api/v1', '/ispec/edit-form', [
			'methods' => WP_REST_Server::READABLE,
			'callback' => [$this, 'get_edit_form'],
			'permission_callback' => [$this, 'check_permission'],
			'args' => [ // làm sạch tham số
				'istyle' => [
					'required'          => true,
					'validate_callback' => function($param) {
						return is_numeric($param);
					},
					'sanitize_callback' => 'absint',
				],
				'ispec' => [
					'required'          => true,
					'validate_callback' => function($param) {
						return is_numeric($param);
					},
					'sanitize_callback' => 'absint',
				]
			]
		]);

		register_rest_route('theme-api/v1', '/ispec/get-info', [
			'methods' => WP_REST_Server::READABLE,
			'callback' => [$this, 'get_info'],
			'permission_callback' => [$this, 'check_permission'],
			'args' => [ // làm sạch tham số
				'istyle' => [
					'required'          => true,
					'validate_callback' => function($param) {
						return is_numeric($param);
					},
					'sanitize_callback' => 'absint',
				],
				'ispec' => [
					'required'          => true,
					'validate_callback' => function($param) {
						return is_numeric($param);
					},
					'sanitize_callback' => 'absint',
				]
			]
		]);

		register_rest_route('theme-api/v1', '/ispec/update', [
			'methods' => WP_REST_Server::CREATABLE,
			'callback' => [$this, 'update_ispec'],
			'permission_callback' => [$this, 'check_permission'],
		]);

		register_rest_route('theme-api/v1', '/ispec/check_uploaded_chunks', [
			'methods' => WP_REST_Server::CREATABLE,
			'callback' => [$this, 'check_uploaded_chunks'],
			'permission_callback' => [$this, 'check_permission'],
		]);

		register_rest_route('theme-api/v1', '/ispec/chunk_upload', [
			'methods' => WP_REST_Server::CREATABLE,
			'callback' => [$this, 'chunk_upload'],
			'permission_callback' => [$this, 'check_permission'],
		]);

		register_rest_route('theme-api/v1', '/ispec/toggle-show', [
			'methods' => WP_REST_Server::CREATABLE,
			'callback' => [$this, 'ispec_toggle_show'],
			'permission_callback' => [$this, 'check_permission'],
			'args' => [ // làm sạch tham số
				'istyle' => [
					'required'          => true,
					'validate_callback' => function($param) {
						return is_numeric($param);
					},
					'sanitize_callback' => 'absint',
				],
				'ispec' => [
					'required'          => true,
					'validate_callback' => function($param) {
						return is_numeric($param);
					},
					'sanitize_callback' => 'absint',
				]
			]
		]);

		register_rest_route('theme-api/v1', '/ispec/toggle', [
			'methods' => WP_REST_Server::CREATABLE,
			'callback' => [$this, 'ispec_toggle'],
			'permission_callback' => [$this, 'check_permission'],
			'args' => [ // làm sạch tham số
				'istyle' => [
					'required'          => true,
					'validate_callback' => function($param) {
						return is_numeric($param);
					},
					'sanitize_callback' => 'absint',
				],
				'ispec' => [
					'required'          => true,
					'validate_callback' => function($param) {
						return is_numeric($param);
					},
					'sanitize_callback' => 'absint',
				]
			]
		]);

		register_rest_route('theme-api/v1', '/ispec/sort', [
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

		register_rest_route('theme-api/v1', '/ispec/arrange-item', [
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

		$ispec = get_post( $id );

		if(!($ispec instanceof \WP_Post)) {
			return new WP_Error(
				'rest_ispec_incorrect',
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
	
	public function attachment_delete(\WP_REST_Request $request) {
		$option = $request->has_param('option')?sanitize_key($request->get_param('option')):'';
		$istyle = $request->has_param('istyle')?absint($request->get_param('istyle')):0;
		$ispec = $request->has_param('ispec')?absint($request->get_param('ispec')):0;
		$attachment_id = $request->has_param('attachment')?absint($request->get_param('attachment')):0;

		if (!in_array($option, ['file_id', 'images'])) {
			return new WP_Error(
				'rest_option_incorrect',
				'Tùy chọn không hợp lệ.',
				array('status' => 404)
			);
		}

		$istyle_term = get_term_by( 'term_id', $istyle, 'istyle' );
		$ispec_post = get_post($ispec);

		if ($istyle_term === false) {
			return new WP_Error(
				'rest_istyle_not_found',
				'Phong cách không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		if (!$ispec_post || $ispec_post->post_type !== 'ispec') {
			return new WP_Error(
				'rest_ispec_not_found',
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

		$data = $this->get_data($istyle);
		$ispec_data = $this->get_ispec_data_from_data($ispec, $data);

		if ($option=='images') {
			$images = $ispec_data['images'];
			$key = array_search($attachment_id, $images);
			if ($key !== false) {
				unset($images[$key]);
			}
			$ispec_data[$option] = array_values($images);
		} else {
			$ispec_data[$option] = '';	
		}
		
		$data[$ispec] = $ispec_data;
		$this->set_data($istyle, $data);

		return new \WP_REST_Response(
			[
				'success' => true,
				'message' => 'Kết quả đã sẵn sàng',
				'data'    => $deleted,
			],
			200
		);
	}

	public function fetch_ispec_data(\WP_REST_Request $request) {
		$id = ($request->has_param('id'))?absint($request->get_param('id')):0;

		if (!$id) {
			return new \WP_Error(
				'rest_ispec_not_found',
				'Thành phần không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		$ispec = get_post($id);

		if (!$ispec || $ispec->post_type !== 'ispec') {
			return new \WP_Error(
				'rest_ispec_not_found',
				'Thành phần không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		$istyles = get_terms([
			'taxonomy' => 'istyle',
			'hide_empty' => false,
		]);
		
		$has_data = false;

		ob_start();
		echo '<table class="ispec-data table table-striped table-hover table-bordered">';
		foreach ($istyles as $istyle) {
			$ispec_data = $this->get_ispec_data($id, $istyle->term_id);

			// 'zalo'=>'',
			// 'url0'=>'',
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
			// 'file_id'=>'',
			// 'images'=>'',

			if(
				empty($ispec_data['zalo']) && 
				empty($ispec_data['url0']) && 
				empty($ispec_data['url1']) && 
				empty($ispec_data['url2']) &&
				empty($ispec_data['url3']) &&
				empty($ispec_data['url4']) &&
				empty($ispec_data['url5']) &&
				empty($ispec_data['url6']) &&
				empty($ispec_data['url7']) &&
				empty($ispec_data['url8']) &&
				empty($ispec_data['url9']) &&
				empty($ispec_data['url10']) &&
				empty($ispec_data['images']) &&
				!($ispec_data['file_id']>0)
			) {
				continue;
			}

			$has_data = true;

			?>
			<tr class="table-dark">
				<td colspan="2"><h6 class="text-uppercase fw-bold p-0 m-0"><?=esc_html($istyle->name)?></h6></td>
			</tr>
			<tr>
				<td width="150">Link nhóm zalo:</td>
				<td><a href="<?=esc_url($ispec_data['zalo'])?>" target="_blank"><?=esc_url($ispec_data['zalo'])?></a></td>
			</tr>
			<tr>
				<td>Link media:</td>
				<td><a href="<?=esc_url($ispec_data['url0'])?>" target="_blank"><?=esc_url($ispec_data['url0'])?></a></td>
			</tr>
			<tr>
				<td>Link 1:</td>
				<td><a href="<?=esc_url($ispec_data['url1'])?>" target="_blank"><?=esc_url($ispec_data['url1'])?></a></td>
			</tr>
			<tr>
				<td>Link 2:</td>
				<td><a href="<?=esc_url($ispec_data['url2'])?>" target="_blank"><?=esc_url($ispec_data['url2'])?></a></td>
			</tr>
			<tr>
				<td>Link 3:</td>
				<td><a href="<?=esc_url($ispec_data['url3'])?>" target="_blank"><?=esc_url($ispec_data['url3'])?></a></td>
			</tr>
			<tr>
				<td>Link 4:</td>
				<td><a href="<?=esc_url($ispec_data['url4'])?>" target="_blank"><?=esc_url($ispec_data['url4'])?></a></td>
			</tr>
			<tr>
				<td>Link 5:</td>
				<td><a href="<?=esc_url($ispec_data['url5'])?>" target="_blank"><?=esc_url($ispec_data['url5'])?></a></td>
			</tr>
			<tr>
				<td>Link 6:</td>
				<td><a href="<?=esc_url($ispec_data['url6'])?>" target="_blank"><?=esc_url($ispec_data['url6'])?></a></td>
			</tr>
			<tr>
				<td>Link 7:</td>
				<td><a href="<?=esc_url($ispec_data['url7'])?>" target="_blank"><?=esc_url($ispec_data['url7'])?></a></td>
			</tr>
			<tr>
				<td>Link 8:</td>
				<td><a href="<?=esc_url($ispec_data['url8'])?>" target="_blank"><?=esc_url($ispec_data['url8'])?></a></td>
			</tr>
			<tr>
				<td>Link 9:</td>
				<td><a href="<?=esc_url($ispec_data['url9'])?>" target="_blank"><?=esc_url($ispec_data['url9'])?></a></td>
			</tr>
			<tr>
				<td>Link 10:</td>
				<td><a href="<?=esc_url($ispec_data['url10'])?>" target="_blank"><?=esc_url($ispec_data['url10'])?></a></td>
			</tr>
			<tr>
				<td>File dữ liệu:</td>
				<td>
				<?php
				if($ispec_data['file_id']>0) {
					$attachment_url = wp_get_attachment_url($ispec_data['file_id']);
					$basename = ($attachment_url!='')?basename($attachment_url):'-';
					?>
					<div class="attachment-wrap-<?=$ispec_data['file_id']?>">
						<a href="<?=esc_url($attachment_url)?>" target="_blank"><?=esc_html($basename)?></a>
						<button type="button" data-istyle="<?=$istyle->term_id?>" data-option="file_id" data-ispec="<?=$id?>" data-attachment="<?=$ispec_data['file_id']?>" data-basename="<?=esc_attr($basename)?>" class="ispec-attachment-delete btn btn-sm btn-link text-red">Xóa</button>
					</div>
					<?php
				}
				?>
				</td>
			</tr>
			<?php
			if($ispec_data['images']!='') {
				foreach ($ispec_data['images'] as $key => $attachment_id) {
					$attachment_url = wp_get_attachment_url($attachment_id);
					$basename = ($attachment_url!='') ? basename($attachment_url) : '-';
					?>
					<tr>
						<?php
						if($key==0) {
							?>
							<td rowspan="<?=count($ispec_data['images'])?>" class="align-middle">Các ảnh:</td>
							<?php
						}
						?>
						<td>
							<div class="attachment-wrap attachment-wrap-<?=$attachment_id?>">
								<a href="<?=esc_url($attachment_url)?>" target="_blank"><?=esc_html($basename)?></a>
								<button type="button" data-istyle="<?=$istyle->term_id?>" data-option="images" data-ispec="<?=$id?>" data-attachment="<?=$attachment_id?>" data-basename="<?=esc_attr($basename)?>" class="ispec-attachment-delete btn btn-sm btn-link text-red">Xóa</button>
							</div>
						</td>
					</tr>
					<?php
				}
			}
			?>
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

	public function ispec_toggle(\WP_REST_Request $request) {
		$istyle = $request->has_param('istyle')?absint($request->get_param('istyle')):0;
		$ispec = $request->has_param('ispec')?absint($request->get_param('ispec')):0;

		$istyle_term = get_term_by( 'term_id', $istyle, 'istyle' );
		$ispec_post = get_post($ispec);
		
		if ($istyle_term === false) {
			return new WP_Error(
				'rest_istyle_not_found',
				'Chủ đầu tư không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		if (!$ispec_post || $ispec_post->post_type !== 'ispec') {
			return new WP_Error(
				'rest_ispec_not_found',
				'Phần tử không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		$response = 0;

		$ispec_removed = get_term_meta($istyle, 'ispec_removed', true);
		if(empty($ispec_removed)) $ispec_removed = [];

		if(in_array($ispec, $ispec_removed)) {
			unset($ispec_removed[array_search($ispec, $ispec_removed)]);
			$response = -1;
		} else {
			$ispec_removed[] = $ispec;
			$response = 1;
		}

		update_term_meta($istyle, 'ispec_removed', $ispec_removed);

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

	public function ispec_toggle_show(\WP_REST_Request $request) {
		$istyle = $request->has_param('istyle')?absint($request->get_param('istyle')):0;
		$ispec = $request->has_param('ispec')?absint($request->get_param('ispec')):0;

		$istyle_term = get_term_by( 'term_id', $istyle, 'istyle' );
		$ispec_post = get_post($ispec);
		
		if ($istyle_term === false) {
			return new WP_Error(
				'rest_istyle_not_found',
				'Chủ đầu tư không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		if (!$ispec_post || $ispec_post->post_type !== 'ispec') {
			return new WP_Error(
				'rest_ispec_not_found',
				'Phần tử không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		$response = 0;
		
		$ispec_show = get_term_meta($istyle, 'ispec_show', true);
		if(empty($ispec_show)) $ispec_show = [];

		if(in_array($ispec, $ispec_show)) {
			unset($ispec_show[array_search($ispec, $ispec_show)]);
			$response = -1;
		} else {
			$ispec_show[] = $ispec;
			$response = 1;
		}

		update_term_meta($istyle, 'ispec_show', $ispec_show);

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

	public function get_info(\WP_REST_Request $request) {
		$istyle = $request->has_param('istyle')?absint($request->get_param('istyle')):0;
		$ispec = $request->has_param('ispec')?absint($request->get_param('ispec')):0;

		$istyle_term = get_term_by( 'term_id', $istyle, 'istyle' );
		$ispec_post = get_post($ispec);
		
		if ($istyle_term === false) {
			return new WP_Error(
				'rest_istyle_not_found',
				'Chủ đầu tư không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		if (!$ispec_post || $ispec_post->post_type !== 'ispec') {
			return new WP_Error(
				'rest_ispec_not_found',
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
			'url0' => '',
			'file_id' => '',
			'images' => '',
		];
		

		$default_data = $this->get_default_data($ispec);

		$ispec_data = $this->get_ispec_data($ispec, $istyle);

		$response['zalo'] = ($ispec_data['zalo'])?'<a class="btn btn-sm btn-danger btn-shadow fw-bold ms-1" href="'.esc_url($ispec_data['zalo']).'" target="_blank">Zalo</a>':'';
		$response['zalo'] .= ($default_data['zalo'])?'<a class="btn btn-sm btn-primary btn-shadow fw-bold ms-1" href="'.esc_url($default_data['zalo']).'" target="_blank">Zalo</a>':'';

		$response['file'] = ($ispec_data['file_id'])?'<a class="btn-shadow btn btn-sm btn-danger fw-bold me-1" href="'.esc_url(wp_get_attachment_url($ispec_data['file_id'])).'" target="_blank">TẢI FILE</a>':'';
		
		$response['proc1'] = (isset($ispec_data['proc1']) && $ispec_data['proc1']!='')?'<div class="bg-danger" title="'.esc_attr($ispec_data['proc1_label']).'">'.esc_html(date('d/m', strtotime($ispec_data['proc1']))).'</div>':'';
		$response['proc2'] = (isset($ispec_data['proc2']) && $ispec_data['proc2']!='')?'<div class="bg-danger" title="'.esc_attr($ispec_data['proc2_label']).'">'.esc_html(date('d/m', strtotime($ispec_data['proc2']))).'</div>':'';
		$response['proc3'] = (isset($ispec_data['proc3']) && $ispec_data['proc3']!='')?'<div class="bg-danger" title="'.esc_attr($ispec_data['proc3_label']).'">'.esc_html(date('d/m', strtotime($ispec_data['proc3']))).'</div>':'';
		$response['proc4'] = (isset($ispec_data['proc4']) && $ispec_data['proc4']!='')?'<div class="bg-danger" title="'.esc_attr($ispec_data['proc4_label']).'">'.esc_html(date('d/m', strtotime($ispec_data['proc4']))).'</div>':'';
		
		if($ispec_data['url0']) {
			ob_start();
			$url_parse = parse_url($ispec_data['url0']);
			if(isset($url_parse['path'])) {
				$folder_cat_slug = str_replace('/folder/', '', $url_parse['path']);
				?>
				<a class="media_url media_url_specific btn btn-sm btn-secondary btn-shadow fw-bold me-1 mt-2" href="<?=esc_url($ispec_data['url0'])?>" data-slug="<?=esc_attr($folder_cat_slug)?>" data-host="<?=esc_attr($url_parse['host'])?>" target="_blank">Media</a>
				<?php
			}
			$response['url0'] = ob_get_clean();
		}

		ob_start();
		
		if($ispec_data['content']!='') {
			$content = '<div class="copy-text">'.wp_format_content($ispec_data['content']).'</div><div class="text-end mb-3"><a class="zalo-copy btn btn-sm btn-primary" href="#">Copy</a></div>';
			?>
			<button type="button" class="btn-shadow btn btn-sm btn-danger fw-bold me-1" data-bs-toggle="popover" data-bs-title="Nội dung áp dụng" data-bs-content="<?=esc_attr($content)?>" data-bs-html="true" data-bs-sanitize="false">ÁP DỤNG</button>
			<?php
		}

		$response['content'] = ob_get_clean();

		if($ispec_data['images']) {
			ob_start();
			foreach ($ispec_data['images'] as $index => $attachment_id) {
				$full_src = wp_get_attachment_image_src( $attachment_id, 'full' );
				?>
				<a class="<?php echo ($index>0)?'d-none':'d-block w-100 h-100'; ?>" href="<?php echo esc_url($full_src[0]); ?>" data-pswp-width="<?=absint($full_src[1])?>" data-pswp-height="<?=absint($full_src[2])?>">
					<?php if($index==0) echo wp_get_attachment_image( $attachment_id, 'large', false, ['class'=>'object-fit-cover w-100 h-100'] ); ?>
				</a>
				<?php
			}
			$response['images'] = trim(ob_get_clean());
		}

		ob_start();
		?>
		<div class="ispec-title pt-3 mb-1 fs-5 text-green text-uppercase">
			<?php echo esc_html(get_the_title( $ispec )); ?>
		</div>
		<?php
		$ispec_note = ($ispec_data['note'])?$ispec_data['note']:$default_data['note'];
		if($ispec_note) {
			$phone_number_2 = sanitize_phone_number($ispec_note);
			?>
			<div class="ispec-note mb-1 d-flex justify-content-center align-items-center flex-wrap">
				<span class="text-<?php echo ($ispec_data['note'])?'red':'yellow'; ?> fw-bold"><?php echo esc_html($ispec_note); ?></span>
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

		if($default_data['url1']!='' || $default_data['url2']!='' || $default_data['url3']!='' || $default_data['url4']!='' || $default_data['url5']!='' || $default_data['url6']!='' || $default_data['url7']!='' || $default_data['url8']!='' || $default_data['url9']!='' || $default_data['url10']!='') {
		?>
		<div class="d-flex flex-wrap justify-content-center ispec-urls mb-2">
			<?php
			if($default_data['url1']) {
				?>
				<a class="btn btn-sm btn-primary my-1 mx-1" href="<?=esc_url($default_data['url1'])?>" target="_blank">Link 1</a>
				<?php
			}

			if($default_data['url2']) {
				?>
				<a class="btn btn-sm btn-primary my-1 mx-1" href="<?=esc_url($default_data['url2'])?>" target="_blank">Link 2</a>
				<?php
			}

			if($default_data['url3']) {
				?>
				<a class="btn btn-sm btn-primary my-1 mx-1" href="<?=esc_url($default_data['url3'])?>" target="_blank">Link 3</a>
				<?php
			}

			if($default_data['url4']) {
				?>
				<a class="btn btn-sm btn-primary my-1 mx-1" href="<?=esc_url($default_data['url4'])?>" target="_blank">Link 4</a>
				<?php
			}

			if($default_data['url5']) {
				?>
				<a class="btn btn-sm btn-primary my-1 mx-1" href="<?=esc_url($default_data['url5'])?>" target="_blank">Link 5</a>
				<?php
			}

			if($default_data['url6']) {
				?>
				<a class="btn btn-sm btn-primary my-1 mx-1" href="<?=esc_url($default_data['url6'])?>" target="_blank">Link 6</a>
				<?php
			}

			if($default_data['url7']) {
				?>
				<a class="btn btn-sm btn-primary my-1 mx-1" href="<?=esc_url($default_data['url7'])?>" target="_blank">Link 7</a>
				<?php
			}

			if($default_data['url8']) {
				?>
				<a class="btn btn-sm btn-primary my-1 mx-1" href="<?=esc_url($default_data['url8'])?>" target="_blank">Link 8</a>
				<?php
			}

			if($default_data['url9']) {
				?>
				<a class="btn btn-sm btn-primary my-1 mx-1" href="<?=esc_url($default_data['url9'])?>" target="_blank">Link 9</a>
				<?php
			}

			if($default_data['url10']) {
				?>
				<a class="btn btn-sm btn-primary my-1 mx-1" href="<?=esc_url($default_data['url10'])?>" target="_blank">Link 10</a>
				<?php
			}
			?>
		</div>
		<?php
		}
		
		if($ispec_data['url1']!='' || $ispec_data['url2']!='' || $ispec_data['url3']!='' || $ispec_data['url4']!='' || $ispec_data['url5']!='' || $ispec_data['url6']!='' || $ispec_data['url7']!='' || $ispec_data['url8']!='' || $ispec_data['url9']!='' || $ispec_data['url10']!='') {
		?>
		<div class="d-flex flex-wrap justify-content-center ispec-urls mb-2">
			<?php
			if($ispec_data['url1']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($ispec_data['url1'])?>" target="_blank">Link 1</a>
				<?php
			}

			if($ispec_data['url2']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($ispec_data['url2'])?>" target="_blank">Link 2</a>
				<?php
			}

			if($ispec_data['url3']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($ispec_data['url3'])?>" target="_blank">Link 3</a>
				<?php
			}

			if($ispec_data['url4']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($ispec_data['url4'])?>" target="_blank">Link 4</a>
				<?php
			}

			if($ispec_data['url5']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($ispec_data['url5'])?>" target="_blank">Link 5</a>
				<?php
			}

			if($ispec_data['url6']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($ispec_data['url6'])?>" target="_blank">Link 6</a>
				<?php
			}

			if($ispec_data['url7']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($ispec_data['url7'])?>" target="_blank">Link 7</a>
				<?php
			}

			if($ispec_data['url8']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($ispec_data['url8'])?>" target="_blank">Link 8</a>
				<?php
			}

			if($ispec_data['url9']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($ispec_data['url9'])?>" target="_blank">Link 9</a>
				<?php
			}

			if($ispec_data['url10']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($ispec_data['url10'])?>" target="_blank">Link 10</a>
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

	public function update_ispec(\WP_REST_Request $request) {
		$istyle = $request->has_param('istyle')?absint($request->get_param('istyle')):0;
		$ispec = $request->has_param('ispec')?absint($request->get_param('ispec')):0;

		$istyle_term = get_term_by( 'term_id', $istyle, 'istyle' );
		$ispec_post = get_post($ispec);
		
		if ($istyle_term === false) {
			return new WP_Error(
				'rest_istyle_not_found',
				'Chủ đầu tư không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		if (!$ispec_post || $ispec_post->post_type !== 'ispec') {
			return new WP_Error(
				'rest_ispec_not_found',
				'Phần tử không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		$ispec_content = $request->has_param('ispec_content')?wp_kses_post($request->get_param('ispec_content')):'';
		$ispec_note = $request->has_param('ispec_note')?sanitize_text_field($request->get_param('ispec_note')):'';
		$ispec_zalo = $request->has_param('ispec_zalo')?sanitize_text_field($request->get_param('ispec_zalo')):'';
		$ispec_url0 = $request->has_param('ispec_url0')?sanitize_url($request->get_param('ispec_url0')):'';
		$ispec_url1 = $request->has_param('ispec_url1')?sanitize_url($request->get_param('ispec_url1')):'';
		$ispec_url2 = $request->has_param('ispec_url2')?sanitize_url($request->get_param('ispec_url2')):'';
		$ispec_url3 = $request->has_param('ispec_url3')?sanitize_url($request->get_param('ispec_url3')):'';
		$ispec_url4 = $request->has_param('ispec_url4')?sanitize_url($request->get_param('ispec_url4')):'';
		$ispec_url5 = $request->has_param('ispec_url5')?sanitize_url($request->get_param('ispec_url5')):'';
		$ispec_url6 = $request->has_param('ispec_url6')?sanitize_url($request->get_param('ispec_url6')):'';
		$ispec_url7 = $request->has_param('ispec_url7')?sanitize_url($request->get_param('ispec_url7')):'';
		$ispec_url8 = $request->has_param('ispec_url8')?sanitize_url($request->get_param('ispec_url8')):'';
		$ispec_url9 = $request->has_param('ispec_url9')?sanitize_url($request->get_param('ispec_url9')):'';
		$ispec_url10 = $request->has_param('ispec_url10')?sanitize_url($request->get_param('ispec_url10')):'';
		$ispec_file_id = $request->has_param('ispec_file_id')?absint($request->get_param('ispec_file_id')):'';
		$ispec_proc1_label = $request->has_param('ispec_proc1_label')?sanitize_text_field($request->get_param('ispec_proc1_label')):'';
		$ispec_proc1 = $request->has_param('ispec_proc1')?sanitize_text_field($request->get_param('ispec_proc1')):'';
		$ispec_proc2_label = $request->has_param('ispec_proc2_label')?sanitize_text_field($request->get_param('ispec_proc2_label')):'';
		$ispec_proc2 = $request->has_param('ispec_proc2')?sanitize_text_field($request->get_param('ispec_proc2')):'';
		$ispec_proc3_label = $request->has_param('ispec_proc3_label')?sanitize_text_field($request->get_param('ispec_proc3_label')):'';
		$ispec_proc3 = $request->has_param('ispec_proc3')?sanitize_text_field($request->get_param('ispec_proc3')):'';
		$ispec_proc4_label = $request->has_param('ispec_proc4_label')?sanitize_text_field($request->get_param('ispec_proc4_label')):'';
		$ispec_proc4 = $request->has_param('ispec_proc4')?sanitize_text_field($request->get_param('ispec_proc4')):'';
		$ispec_images = $request->has_param('ispec_images')?array_map('absint', $request->get_param('ispec_images')):'';
		
		$data = $this->get_data($istyle);

		$ispec_data = $this->get_ispec_data_from_data($ispec, $data);

		$new_ispec_data = [
			'content' => $ispec_content,
			'proc1_label' => $ispec_proc1_label,
			'proc1' => $ispec_proc1,
			'proc2_label' => $ispec_proc2_label,
			'proc2' => $ispec_proc2,
			'proc3_label' => $ispec_proc3_label,
			'proc3' => $ispec_proc3,
			'proc4_label' => $ispec_proc4_label,
			'proc4' => $ispec_proc4,
			'note' => $ispec_note,
			'zalo' => $ispec_zalo,
			'url0' => $ispec_url0,
			'url1' => $ispec_url1,
			'url2' => $ispec_url2,
			'url3' => $ispec_url3,
			'url4' => $ispec_url4,
			'url5' => $ispec_url5,
			'url6' => $ispec_url6,
			'url7' => $ispec_url7,
			'url8' => $ispec_url8,
			'url9' => $ispec_url9,
			'url10' => $ispec_url10,
			'images' => $ispec_images,
			'file_id' => ($ispec_file_id!=0)?$ispec_file_id:'',
		];

		if($new_ispec_data['file_id']=='' || $new_ispec_data['file_id']==0) {
			if(isset($ispec_data['file_id']) && $ispec_data['file_id']) wp_delete_attachment($ispec_data['file_id'], true);
		}

		$data[$ispec] = $new_ispec_data;

		$this->set_data($istyle, $data);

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

	public function chunk_upload(\WP_REST_Request $request) {
		$response = [
			'completed' => false,
			'file_id' => '',
			'url' => '',
			'filename' => '',
			'msg' => ''
		];

		$istyle = $request->has_param('istyle')?absint($request->get_param('istyle')):0;
		$ispec = $request->has_param('ispec')?absint($request->get_param('ispec')):0;

		$istyle_term = get_term_by( 'term_id', $istyle, 'istyle' );
		$ispec_post = get_post($ispec);
		
		if ($istyle_term === false) {
			return new WP_Error(
				'rest_istyle_not_found',
				'Chủ đầu tư không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		if (!$ispec_post || $ispec_post->post_type !== 'ispec') {
			return new WP_Error(
				'rest_ispec_not_found',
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
				$data = $this->get_data($istyle);
				$ispec_data = $this->get_ispec_data_from_data($ispec, $data);

				if($ispec_data['file_id']) wp_delete_attachment($ispec_data['file_id'], true);

				$ispec_data['file_id'] = $attach_id;

				$data[$ispec] = $ispec_data;

				$this->set_data($istyle, $data);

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

	public function get_edit_form(\WP_REST_Request $request) {
		$istyle = $request->has_param('istyle')?absint($request->get_param('istyle')):0;
		$ispec = $request->has_param('ispec')?absint($request->get_param('ispec')):0;

		$istyle_term = get_term_by( 'term_id', $istyle, 'istyle' );
		$ispec_post = get_post($ispec);
		
		if ($istyle_term === false) {
			return new WP_Error(
				'rest_istyle_not_found',
				'Chủ đầu tư không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		if (!$ispec_post || $ispec_post->post_type !== 'ispec') {
			return new WP_Error(
				'rest_ispec_not_found',
				'Phần tử không tồn tại hoặc đã bị xóa trước đó.',
				array('status' => 404)
			);
		}

		$ispec_data = $this->get_ispec_data($ispec, $istyle);

		$file_url = (isset($ispec_data['file_id']) && $ispec_data['file_id']!='')?wp_get_attachment_url($ispec_data['file_id']):'';

		ob_start();
		?>
		<form id="frm-edit-ispec" method="POST" action="" enctype="multipart/form-data">
			<input type="hidden" id="istyle" name="istyle" value="<?=$istyle?>">
			<input type="hidden" id="ispec" name="ispec" value="<?=$ispec?>">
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
								]
							];
							wp_editor( $ispec_data['content'], 'ispec_content', $settings);
							?>
							<input type="hidden" id="ispec_content_settings" value="<?=esc_attr(json_encode($settings))?>">
						</div>
					</div>
				</div>
				<div class="col-lg-5">
					<div class="h-100">
						<div class="mb-3 sticky-top">
							<div class="mb-3">
								<input class="form-control mb-2" type="text" value="<?php echo ($ispec_data['proc1_label']!='')?esc_html($ispec_data['proc1_label']):''; ?>" name="ispec_proc1_label" id="ispec_proc1_label" placeholder="Ghi chú ngày 1">
								<input class="form-control" type="date" value="<?php echo ($ispec_data['proc1']!='')?esc_html(date('Y-m-d', strtotime($ispec_data['proc1']))):''; ?>" name="ispec_proc1" id="ispec_proc1">
							</div>
							<div class="mb-3">
								<input class="form-control mb-2" type="text" value="<?php echo ($ispec_data['proc2_label']!='')?esc_html($ispec_data['proc2_label']):''; ?>" name="ispec_proc2_label" id="ispec_proc2_label" placeholder="Ghi chú ngày 2">
								<input class="form-control" type="date" value="<?php echo ($ispec_data['proc2']!='')?esc_html(date('Y-m-d', strtotime($ispec_data['proc2']))):''; ?>" name="ispec_proc2" id="ispec_proc2">
							</div>
							<div class="mb-3">
								<input class="form-control mb-2" type="text" value="<?php echo ($ispec_data['proc3_label']!='')?esc_html($ispec_data['proc3_label']):''; ?>" name="ispec_proc3_label" id="ispec_proc3_label" placeholder="Ghi chú ngày 3">
								<input class="form-control" type="date" value="<?php echo ($ispec_data['proc3']!='')?esc_html(date('Y-m-d', strtotime($ispec_data['proc3']))):''; ?>" name="ispec_proc3" id="ispec_proc3">
							</div>
							<div class="mb-3">
								<input class="form-control mb-2" type="text" value="<?php echo ($ispec_data['proc4_label']!='')?esc_html($ispec_data['proc4_label']):''; ?>" name="ispec_proc4_label" id="ispec_proc4_label" placeholder="Ghi chú ngày 4">
								<input class="form-control" type="date" value="<?php echo ($ispec_data['proc4']!='')?esc_html(date('Y-m-d', strtotime($ispec_data['proc4']))):''; ?>" name="ispec_proc4" id="ispec_proc4">
							</div>
							<div class="mb-3">
								Ghi chú
								<input type="text" id="ispec_note" name="ispec_note" class="form-control" value="<?php echo esc_attr($ispec_data['note']); ?>">
							</div>
							<div class="mb-3">
								Link nhóm zalo
								<input type="text" id="ispec_zalo" name="ispec_zalo" class="form-control" value="<?php echo esc_attr($ispec_data['zalo']); ?>">
							</div>
							<div class="mb-3">
								Link media
								<input type="text" id="ispec_url0" name="ispec_url0" class="form-control" value="<?php echo ($ispec_data['url0'])?esc_url($ispec_data['url0']):''; ?>">
							</div>
							<div class="mb-3">
								Link 1
								<input type="text" id="ispec_url1" name="ispec_url1" class="form-control" value="<?php echo ($ispec_data['url1'])?esc_url($ispec_data['url1']):''; ?>">
							</div>
							<div class="mb-3">
								Link 2
								<input type="text" id="ispec_url2" name="ispec_url2" class="form-control" value="<?php echo ($ispec_data['url2'])?esc_url($ispec_data['url2']):''; ?>">
							</div>
							<div class="mb-3">
								Link 3
								<input type="text" id="ispec_url3" name="ispec_url3" class="form-control" value="<?php echo ($ispec_data['url3'])?esc_url($ispec_data['url3']):''; ?>">
							</div>
							<div class="mb-3">
								Link 4
								<input type="text" id="ispec_url4" name="ispec_url4" class="form-control" value="<?php echo ($ispec_data['url4'])?esc_url($ispec_data['url4']):''; ?>">
							</div>
							<div class="mb-3">
								Link 5
								<input type="text" id="ispec_url5" name="ispec_url5" class="form-control" value="<?php echo ($ispec_data['url5'])?esc_url($ispec_data['url5']):''; ?>">
							</div>
							<div class="mb-3">
								Link 6
								<input type="text" id="ispec_url6" name="ispec_url6" class="form-control" value="<?php echo ($ispec_data['url6'])?esc_url($ispec_data['url6']):''; ?>">
							</div>
							<div class="mb-3">
								Link 7
								<input type="text" id="ispec_url7" name="ispec_url7" class="form-control" value="<?php echo ($ispec_data['url7'])?esc_url($ispec_data['url7']):''; ?>">
							</div>
							<div class="mb-3">
								Link 8
								<input type="text" id="ispec_url8" name="ispec_url8" class="form-control" value="<?php echo ($ispec_data['url8'])?esc_url($ispec_data['url8']):''; ?>">
							</div>
							<div class="mb-3">
								Link 9
								<input type="text" id="ispec_url9" name="ispec_url9" class="form-control" value="<?php echo ($ispec_data['url9'])?esc_url($ispec_data['url9']):''; ?>">
							</div>
							<div class="mb-3">
								Link 10
								<input type="text" id="ispec_url10" name="ispec_url10" class="form-control" value="<?php echo ($ispec_data['url10'])?esc_url($ispec_data['url10']):''; ?>">
							</div>
						</div>
					</div>
				</div>
				<div class="mb-3">
					Slice ảnh
					<div class="upload_images_wrap border p-1">
						<div class="upload_images d-flex flex-wrap">
						<?php
						if($ispec_data['images']) {
							foreach ($ispec_data['images'] as $attachment_id) {
								?>
								<div class="upload_image border m-1 position-relative">
									<input type="hidden" class="upload_image_input" data-name="ispec_images[]" name="ispec_images[]" value="<?=absint($attachment_id)?>">
									<div class="upload_image_preview">
									<?php echo wp_get_attachment_image( $attachment_id, 'thumbnail' ); ?>
									</div>
									<a href="#" class="upload_image_remove text-red position-absolute top-0 end-0"><span class="dashicons dashicons-dismiss"></span></a>
								</div>
								<?php
							}
						}
						?>
						</div>
						<div class="upload_image border m-1 position-relative upload_image_template d-none">
							<input type="hidden" class="upload_image_input" data-name="ispec_images[]" value="">
							<div class="upload_image_preview"></div>
							<a href="#" class="upload_image_remove text-red position-absolute top-0 end-0"><span class="dashicons dashicons-dismiss"></span></a>
						</div>
						<div class="mt-3 text-center"><button type="button" class="btn btn-sm btn-danger upload_images_button text-nowrap">Tải lên</button></div>
					</div>
				</div>
				<div class="mb-3">
					<div class="form-label mb-1">File dữ liệu</div>
					<div class="row row-cols-2 g-0 p-2 border rounded-2">
						<div class="col">
							<div id="attachment-uploaded">
								<input type="hidden" id="ispec_file_id" name="ispec_file_id" value="<?=esc_attr($ispec_data['file_id'])?>">
								<div class="input-group input-group-sm">
									<div class="form-control text-truncate">
										<?php
										if($file_url) {
											echo esc_html(basename($file_url));
										}
										?>	
									</div>
									<button class="btn btn-sm btn-warning" id="ispec_remove_file" type="button" <?php disabled( '', $file_url, true ); ?>>Xóa file</button>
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
						<label class="col d-block ps-5" for="ispec_file">
							<div class="input-group input-group-sm">
								<div class="form-control text-nowrap text-truncate">Chọn file cần tải lên</div>
								<span class="btn btn-primary">Bấm tải lên</span>
							</div>
							<div style="width: 0;height: 0;overflow: hidden;">
								<input type="file" id="ispec_file" name="ispec_file" class="form-control">
							</div>
						</label>
					</div>
				</div>
			</div>
			<div id="edit-ispec-response" class="text-center"></div>
			<div class="mb-3">
				<button type="submit" class="btn btn-lg btn-danger text-uppercase fw-bold text-yellow text-nowrap d-block w-100" id="edit-ispec-submit">Lưu lại</button>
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

	public function get_default_data($ispec) {
		return [
			'content' => fw_get_db_post_option($ispec, 'ispec_content'),
			'content_voice' => fw_get_db_post_option($ispec, 'ispec_content_voice'),
			'note' => fw_get_db_post_option($ispec, 'ispec_note'),
			'zalo' => fw_get_db_post_option($ispec, 'ispec_zalo'),
			'url' => fw_get_db_post_option($ispec, 'ispec_url'),
			'pcpath' => fw_get_db_post_option($ispec, 'ispec_pcpath'),
			'url1' => fw_get_db_post_option($ispec, 'ispec_url1'),
			'url2' => fw_get_db_post_option($ispec, 'ispec_url2'),
			'url3' => fw_get_db_post_option($ispec, 'ispec_url3'),
			'url4' => fw_get_db_post_option($ispec, 'ispec_url4'),
			'url5' => fw_get_db_post_option($ispec, 'ispec_url5'),
			'url6' => fw_get_db_post_option($ispec, 'ispec_url6'),
			'url7' => fw_get_db_post_option($ispec, 'ispec_url7'),
			'url8' => fw_get_db_post_option($ispec, 'ispec_url8'),
			'url9' => fw_get_db_post_option($ispec, 'ispec_url9'),
			'url10' => fw_get_db_post_option($ispec, 'ispec_url10'),
		];
	}

	public function get_data($istyle) {
		$data = get_term_meta($istyle, 'ispec', true);
		if(!is_array($data)) $data = [];
		return $data;
	}

	public function set_data($istyle, $data) {
		return update_term_meta( $istyle, 'ispec', $data );
	}

	public function get_ispec_data($ispec, $istyle) {
		$data = $this->get_data($istyle);
		return $this->get_ispec_data_from_data($ispec, $data);
	}

	public function get_ispec_data_from_data($ispec, $data) {
		$ispec_data = isset($data[$ispec]) ? $data[$ispec] : $this->default;
		$ispec_data += $this->default;
		return $ispec_data;
	}

	public function check_permission(\WP_REST_Request $request) {
		// 1. Kiểm tra đăng nhập trước
		if (!is_user_logged_in()) {
			return new WP_Error('rest_forbidden', 'Bạn phải đăng nhập trước.', array('status' => 401));
		}

		// 4. Quyền đặc cách: Nếu là Admin thì cho qua luôn
		if (current_user_can('manage_options') || current_user_can('edit_ispecs')) {
			return true;
		}

		// 6. Trả về mã lỗi 403 chuẩn RESTful
		return new WP_Error('rest_cannot_edit', 'Không có quyền!', array('status' => 403));
	}

	public function edit_modal() {
		?>
		<div class="modal fade" id="edit-ispec" data-bs-backdrop="static" data-bs-focus="false" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="edit-ispec-label">
			<div class="modal-dialog modal-xl modal-dialog-scrollable">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title" id="edit-ispec-label"></h5>
						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
					</div>
					<div class="modal-body"></div>
				</div>
			</div>
		</div>
		<div class="modal fade" id="ispec-data" tabindex="-1" role="dialog" aria-labelledby="ispec-data-label">
			<div class="modal-dialog modal-xl modal-dialog-scrollable">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title" id="ispec-data-label"></h5>
						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
					</div>
					<div class="modal-body">Đang tải...</div>
				</div>
			</div>
		</div>
		<?php
	}
}
