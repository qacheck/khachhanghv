<?php
/**
 * Lớp dùng chung cho nhóm module: business, plan (Kinh doanh, Kế hoạch).
 * Trước đây mỗi module 1 bản chép (class + view), chỉ khác slug; nay slug lấy từ $this->slug.
 * Mỗi module chỉ còn modules/<slug>/module.php: return new HV_Business_Family_Module( '<slug>', [...] ).
 * Hook, nạp view/asset, in modal: xem inc/modules/class-shortcode-module.php
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class HV_Business_Family_Module extends \HomeViet\Modules\Shortcode_Module
{
	/** View chung của nhóm (Shortcode_Module::render). */
	protected function view_file() {
		return __DIR__ . '/view.php';
	}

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
		'zalo'=>'',
		'url'=>'',
	];


	public function rest_api_init() {
		register_rest_route('theme-api/v1', ('/' . $this->slug . '/edit-form'), [
			'methods' => WP_REST_Server::READABLE,
			'callback' => [$this, 'get_edit_form'],
			'permission_callback' => [$this, 'check_permission'],
			'args' => [ // làm sạch tham số
				$this->slug => [
					'required'          => true,
					'validate_callback' => function($param) {
						return is_numeric($param);
					},
					'sanitize_callback' => 'absint',
				]
			]
		]);

		register_rest_route('theme-api/v1', ('/' . $this->slug . '/get-info'), [
			'methods' => WP_REST_Server::READABLE,
			'callback' => [$this, 'get_info'],
			'permission_callback' => [$this, 'check_permission'],
			'args' => [ // làm sạch tham số
				$this->slug => [
					'required'          => true,
					'validate_callback' => function($param) {
						return is_numeric($param);
					},
					'sanitize_callback' => 'absint',
				]
			]
		]);

		register_rest_route('theme-api/v1', ('/' . $this->slug . '/update'), [
			'methods' => WP_REST_Server::CREATABLE,
			'callback' => [$this, 'update_plan'],
			'permission_callback' => [$this, 'check_permission'],
		]);

		register_rest_route('theme-api/v1', ('/' . $this->slug . '/toggle-hide'), [
			'methods' => WP_REST_Server::CREATABLE,
			'callback' => [$this, 'plan_toggle_hide'],
			'permission_callback' => [$this, 'check_permission'],
			'args' => [ // làm sạch tham số
				$this->slug => [
					'required'          => true,
					'validate_callback' => function($param) {
						return is_numeric($param);
					},
					'sanitize_callback' => 'absint',
				]
			]
		]);

		register_rest_route('theme-api/v1', ('/' . $this->slug . '/toggle'), [
			'methods' => WP_REST_Server::CREATABLE,
			'callback' => [$this, 'plan_toggle'],
			'permission_callback' => [$this, 'check_permission'],
			'args' => [ // làm sạch tham số
				$this->slug => [
					'required'          => true,
					'validate_callback' => function($param) {
						return is_numeric($param);
					},
					'sanitize_callback' => 'absint',
				]
			]
		]);

		register_rest_route('theme-api/v1', ('/' . $this->slug . '/sort'), [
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

		register_rest_route('theme-api/v1', ('/' . $this->slug . '/arrange-item'), [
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

	
	public function plan_toggle( \WP_REST_Request $request ) {
		return $this->rest_toggle_post_meta( $request, 'removed' );
	}

	public function plan_toggle_hide( \WP_REST_Request $request ) {
		return $this->rest_toggle_post_meta( $request, 'hide' );
	}

	public function get_info(\WP_REST_Request $request) {
		$plan = $request->get_param($this->slug);

		$plan_post = get_post($plan);

		if (!$plan_post || $plan_post->post_type !== $this->slug) {
			return $this->error( ('rest_' . $this->slug . '_not_found'), 'Phần tử không tồn tại hoặc đã bị xóa trước đó.', 404 );
		}

		$response = [
			'content' => '',
			'info' => '',
			'zalo' => '',
			'proc1' => '',
			'proc2' => '',
			'proc3' => '',
			'proc4' => '',
			'url' => '',
		];
		
		$default = $this->get_default_data($plan);

		$plan_data = $this->get_data($plan);

		$response['zalo'] = ($plan_data['zalo'])?'<a class="btn btn-sm btn-danger btn-shadow fw-bold ms-1" href="'.esc_url($plan_data['zalo']).'" target="_blank">Zalo</a>':'';
		$response['zalo'] .= ($default['zalo'])?'<a class="btn btn-sm btn-primary btn-shadow fw-bold ms-1" href="'.esc_url($default['zalo']).'" target="_blank">Zalo</a>':'';
		
		$response['proc1'] = (isset($plan_data['proc1']) && $plan_data['proc1']!='')?'<div class="bg-danger" title="'.esc_attr($plan_data['proc1_label']).'">'.esc_html(date('d/m', strtotime($plan_data['proc1']))).'</div>':'';
		$response['proc2'] = (isset($plan_data['proc2']) && $plan_data['proc2']!='')?'<div class="bg-danger" title="'.esc_attr($plan_data['proc2_label']).'">'.esc_html(date('d/m', strtotime($plan_data['proc2']))).'</div>':'';
		$response['proc3'] = (isset($plan_data['proc3']) && $plan_data['proc3']!='')?'<div class="bg-danger" title="'.esc_attr($plan_data['proc3_label']).'">'.esc_html(date('d/m', strtotime($plan_data['proc3']))).'</div>':'';
		$response['proc4'] = (isset($plan_data['proc4']) && $plan_data['proc4']!='')?'<div class="bg-danger" title="'.esc_attr($plan_data['proc4_label']).'">'.esc_html(date('d/m', strtotime($plan_data['proc4']))).'</div>':'';

		ob_start();
		
		if($plan_data['content']!='') {
			$content = '<div class="copy-text">'.wp_format_content($plan_data['content']).'</div><div class="text-end mb-3"><a class="zalo-copy btn btn-sm btn-primary" href="#">Copy</a></div>';
			?>
			<button type="button" class="btn-shadow btn btn-sm btn-danger fw-bold me-1" data-bs-toggle="popover" data-bs-title="Nội dung áp dụng" data-bs-content="<?=esc_attr($content)?>" data-bs-html="true" data-bs-sanitize="false">ÁP DỤNG</button>
			<?php
		}

		$response['content'] = ob_get_clean();

		ob_start();
		?>
		<div class="<?php echo $this->slug; ?>-title pt-3 mb-2 fs-5 text-green text-uppercase">
			<?php echo esc_html(get_the_title( $plan )); ?>
		</div>
		<?php
		$staffs = get_the_terms( $plan, ($this->slug . '_staff') );
		if ( !empty($staffs) && !is_wp_error( $staffs ) ) {
		?>
		<div class="mt-2 d-flex justify-content-center flex-wrap">
		<?php
		foreach ($staffs as $staff) {
			?>
			<div class="py-1 px-3 border border-dark m-1"><?=esc_html($staff->name)?></div>
			<?php
		}
		?>
		</div>
		<?php
		}
		?>
		
		<?php if($default['note']) { ?>
		<div class="<?php echo $this->slug; ?>-note mb-2">
			<div class="text-yellow fw-bold"><?php echo esc_html($default['note']); ?></div>
		</div>
		<?php } ?>
		<div class="d-flex flex-wrap justify-content-center <?php echo $this->slug; ?>-urls mb-2">
			<?php
			if($plan_data['url']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($plan_data['url'])?>" target="_blank">Link dữ liệu</a>
				<?php
			}
			?>
		</div>
		<?php
		$response['info'] = ob_get_clean();

		return $this->ok( $response );
	}

	public function update_plan(\WP_REST_Request $request) {
		$plan = $request->get_param($this->slug);

		$plan_post = get_post($plan);

		if (!$plan_post || $plan_post->post_type !== $this->slug) {
			return $this->error( ('rest_' . $this->slug . '_not_found'), 'Phần tử không tồn tại hoặc đã bị xóa trước đó.', 404 );
		}

		$plan_content = $request->has_param(($this->slug . '_content'))?wp_kses_post($request->get_param(($this->slug . '_content'))):'';
		
		$plan_proc1_label = $request->has_param(($this->slug . '_proc1_label'))?sanitize_text_field($request->get_param(($this->slug . '_proc1_label'))):'';
		$plan_proc1 = $request->has_param(($this->slug . '_proc1'))?sanitize_text_field($request->get_param(($this->slug . '_proc1'))):'';
		$plan_proc2_label = $request->has_param(($this->slug . '_proc2_label'))?sanitize_text_field($request->get_param(($this->slug . '_proc2_label'))):'';
		$plan_proc2 = $request->has_param(($this->slug . '_proc2'))?sanitize_text_field($request->get_param(($this->slug . '_proc2'))):'';
		$plan_proc3_label = $request->has_param(($this->slug . '_proc3_label'))?sanitize_text_field($request->get_param(($this->slug . '_proc3_label'))):'';
		$plan_proc3 = $request->has_param(($this->slug . '_proc3'))?sanitize_text_field($request->get_param(($this->slug . '_proc3'))):'';
		$plan_proc4_label = $request->has_param(($this->slug . '_proc4_label'))?sanitize_text_field($request->get_param(($this->slug . '_proc4_label'))):'';
		$plan_proc4 = $request->has_param(($this->slug . '_proc4'))?sanitize_text_field($request->get_param(($this->slug . '_proc4'))):'';
		$plan_zalo = $request->has_param(($this->slug . '_zalo'))?sanitize_text_field($request->get_param(($this->slug . '_zalo'))):'';
		$plan_url = $request->has_param(($this->slug . '_url'))?sanitize_text_field($request->get_param(($this->slug . '_url'))):'';

		$new_plan_data = [
			'content' => $plan_content,
			'proc1_label' => $plan_proc1_label,
			'proc1' => $plan_proc1,
			'proc2_label' => $plan_proc2_label,
			'proc2' => $plan_proc2,
			'proc3_label' => $plan_proc3_label,
			'proc3' => $plan_proc3,
			'proc4_label' => $plan_proc4_label,
			'proc4' => $plan_proc4,
			'zalo' => $plan_zalo,
			'url' => $plan_url,
		];

		update_post_meta($plan, '_data', $new_plan_data);

		return $this->ok( [
					'msg' => '<p class="text-success">Đã lưu</p>'
				] );
	}

	public function get_edit_form(\WP_REST_Request $request) {
		$plan = $request->get_param($this->slug);

		$plan_post = get_post($plan);

		if (!$plan_post || $plan_post->post_type !== $this->slug) {
			return $this->error( ('rest_' . $this->slug . '_not_found'), 'Phần tử không tồn tại hoặc đã bị xóa trước đó.', 404 );
		}

		$plan_data = $this->get_data($plan);

		ob_start();
		?>
		<form id="frm-edit-<?php echo $this->slug; ?>" method="POST" action="">
			<input type="hidden" id="<?php echo $this->slug; ?>" name="<?php echo $this->slug; ?>" value="<?=$plan?>">
			<div class="row mb-3">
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
							wp_editor( $plan_data['content'], ($this->slug . '_content'), $settings);
							?>
							<input type="hidden" id="<?php echo $this->slug; ?>_content_settings" value="<?=esc_attr(json_encode($settings))?>">
						</div>
					</div>
				</div>
				<div class="col-lg-5">
					<div class="h-100">
						<div class="sticky-top">
							<div class="mb-3">
								<input class="form-control mb-2" type="text" value="<?php echo ($plan_data['proc1_label']!='')?esc_html($plan_data['proc1_label']):''; ?>" name="<?php echo $this->slug; ?>_proc1_label" id="<?php echo $this->slug; ?>_proc1_label" placeholder="Ghi chú ngày 1">
								<input class="form-control" type="date" value="<?php echo ($plan_data['proc1']!='')?esc_html(date('Y-m-d', strtotime($plan_data['proc1']))):''; ?>" name="<?php echo $this->slug; ?>_proc1" id="<?php echo $this->slug; ?>_proc1">
							</div>
							<div class="mb-3">
								<input class="form-control mb-2" type="text" value="<?php echo ($plan_data['proc2_label']!='')?esc_html($plan_data['proc2_label']):''; ?>" name="<?php echo $this->slug; ?>_proc2_label" id="<?php echo $this->slug; ?>_proc2_label" placeholder="Ghi chú ngày 2">
								<input class="form-control" type="date" value="<?php echo ($plan_data['proc2']!='')?esc_html(date('Y-m-d', strtotime($plan_data['proc2']))):''; ?>" name="<?php echo $this->slug; ?>_proc2" id="<?php echo $this->slug; ?>_proc2">
							</div>
							<div class="mb-3">
								<input class="form-control mb-2" type="text" value="<?php echo ($plan_data['proc3_label']!='')?esc_html($plan_data['proc3_label']):''; ?>" name="<?php echo $this->slug; ?>_proc3_label" id="<?php echo $this->slug; ?>_proc3_label" placeholder="Ghi chú ngày 3">
								<input class="form-control" type="date" value="<?php echo ($plan_data['proc3']!='')?esc_html(date('Y-m-d', strtotime($plan_data['proc3']))):''; ?>" name="<?php echo $this->slug; ?>_proc3" id="<?php echo $this->slug; ?>_proc3">
							</div>
							<div class="mb-3">
								<input class="form-control mb-2" type="text" value="<?php echo ($plan_data['proc4_label']!='')?esc_html($plan_data['proc4_label']):''; ?>" name="<?php echo $this->slug; ?>_proc4_label" id="<?php echo $this->slug; ?>_proc4_label" placeholder="Ghi chú ngày 4">
								<input class="form-control" type="date" value="<?php echo ($plan_data['proc4']!='')?esc_html(date('Y-m-d', strtotime($plan_data['proc4']))):''; ?>" name="<?php echo $this->slug; ?>_proc4" id="<?php echo $this->slug; ?>_proc4">
							</div>
							<div class="mb-3">
								Link nhóm zalo
								<input type="text" id="<?php echo $this->slug; ?>_zalo" name="<?php echo $this->slug; ?>_zalo" class="form-control" value="<?php echo esc_attr($plan_data['zalo']); ?>">
							</div>
							<div class="mb-3">
								Link dữ liệu
								<input type="text" id="<?php echo $this->slug; ?>_url" name="<?php echo $this->slug; ?>_url" class="form-control" value="<?php echo esc_attr($plan_data['url']); ?>">
							</div>
						</div>
					</div>
				</div>
			</div>
			<div id="edit-<?php echo $this->slug; ?>-response" class="text-center"></div>
			<div class="mb-3">
				<button type="submit" class="btn btn-lg btn-danger text-uppercase fw-bold text-yellow text-nowrap d-block w-100" id="edit-<?php echo $this->slug; ?>-submit">Lưu lại</button>
			</div>
		</form>
		<?php
		$form = ob_get_clean();

		return $this->ok( [
					'form' => $form
				] );
	}

	public function get_default_data($plan) {
		return [
			'content' => fw_get_db_post_option($plan, ($this->slug . '_content')),
			'content_voice' => fw_get_db_post_option($plan, ($this->slug . '_content_voice')),
			'note' => fw_get_db_post_option($plan,($this->slug . '_note')),
			'zalo' => fw_get_db_post_option($plan, ($this->slug . '_zalo')),
			'url' => fw_get_db_post_option($plan,($this->slug . '_url')),
			'pcpath' => fw_get_db_post_option($plan,($this->slug . '_pcpath')),
		];
	}

	public function set_data($plan, $data) {
		return update_post_meta($plan, '_data', $data);
	}

	public function get_data($plan) {
		$plan_data = get_post_meta($plan, '_data', true);
		if(empty($plan_data)) $plan_data = [];
		$plan_data += $this->default;
		return $plan_data;
	}

	public function edit_modal() {
		$this->modal( ('edit-' . $this->slug . 's'), [ 'static' => true, 'dialog' => 'modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable' ] );
	}

}
