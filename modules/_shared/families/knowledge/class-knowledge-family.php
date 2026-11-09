<?php
/**
 * Lớp dùng chung cho nhóm module: knowledge, group (Kiến thức nghề, Nhóm).
 * Trước đây mỗi module 1 bản chép (class + view), chỉ khác slug; nay slug lấy từ $this->slug.
 * Mỗi module chỉ còn modules/<slug>/module.php: return new HV_Knowledge_Family_Module( '<slug>', [...] ).
 * Hook, nạp view/asset, in modal: xem inc/modules/class-view-module.php
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class HV_Knowledge_Family_Module extends \HomeViet\Modules\View_Module
{
	/** View chung của nhóm (View_Module::render). */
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
		'phone'=>'',
		'zalo'=>'',
		'url'=>'',
	];


	public function rest_api_init() {
		$this->route( 'edit-form', WP_REST_Server::READABLE, [ $this, 'get_edit_form' ], [ $this->slug => $this->arg_id() ] );

		$this->route( 'get-info', WP_REST_Server::READABLE, [ $this, 'get_info' ], [ $this->slug => $this->arg_id() ] );

		$this->route( 'update', WP_REST_Server::CREATABLE, [ $this, 'update_knowledge' ] );

		$this->route( 'toggle-hide', WP_REST_Server::CREATABLE, [ $this, 'knowledge_toggle_hide' ], [ $this->slug => $this->arg_id() ] );

		$this->route( 'toggle', WP_REST_Server::CREATABLE, [ $this, 'knowledge_toggle' ], [ $this->slug => $this->arg_id() ] );

		$this->route( 'sort', WP_REST_Server::CREATABLE, [ $this, 'sort' ], [ 'ids' => $this->arg_ids() ] );
		
		$this->route( 'arrange-item', 'POST', [ $this, 'arrange_item' ], [
			'id' => $this->arg_id(),
			'ids' => $this->arg_ids(),
			'direction' => $this->arg_direction(),
		] );
	}

	public function knowledge_toggle( \WP_REST_Request $request ) {
		return $this->rest_toggle_post_meta( $request, 'removed' );
	}

	public function knowledge_toggle_hide( \WP_REST_Request $request ) {
		return $this->rest_toggle_post_meta( $request, 'hide' );
	}

	public function update_knowledge(\WP_REST_Request $request) {
		$knowledge = $request->has_param($this->slug)?absint($request->get_param($this->slug)):0;

		$knowledge_post = get_post($knowledge);

		if (!$knowledge_post || $knowledge_post->post_type !== $this->slug) {
			return $this->error( ('rest_' . $this->slug . '_not_found'), 'Phần tử không tồn tại hoặc đã bị xóa trước đó.', 404 );
		}

		$knowledge_content = $request->has_param(($this->slug . '_content')) ? wp_kses_post($request->get_param(($this->slug . '_content'))) : '';
		$knowledge_proc1_label = $request->has_param(($this->slug . '_proc1_label')) ? sanitize_text_field($request->get_param(($this->slug . '_proc1_label'))) : '';
		$knowledge_proc1 = $request->has_param(($this->slug . '_proc1')) ? sanitize_text_field($request->get_param(($this->slug . '_proc1'))) : '';
		$knowledge_proc2_label = $request->has_param(($this->slug . '_proc2_label')) ? sanitize_text_field($request->get_param(($this->slug . '_proc2_label'))) : '';
		$knowledge_proc2 = $request->has_param(($this->slug . '_proc2')) ? sanitize_text_field($request->get_param(($this->slug . '_proc2'))) : '';
		$knowledge_proc3_label = $request->has_param(($this->slug . '_proc3_label')) ? sanitize_text_field($request->get_param(($this->slug . '_proc3_label'))) : '';
		$knowledge_proc3 = $request->has_param(($this->slug . '_proc3')) ? sanitize_text_field($request->get_param(($this->slug . '_proc3'))) : '';
		$knowledge_proc4_label = $request->has_param(($this->slug . '_proc4_label')) ? sanitize_text_field($request->get_param(($this->slug . '_proc4_label'))) : '';
		$knowledge_proc4 = $request->has_param(($this->slug . '_proc4')) ? sanitize_text_field($request->get_param(($this->slug . '_proc4'))) : '';
		$knowledge_zalo = $request->has_param(($this->slug . '_zalo')) ? sanitize_text_field($request->get_param(($this->slug . '_zalo'))) : '';
		$knowledge_phone = $request->has_param(($this->slug . '_phone')) ? sanitize_text_field($request->get_param(($this->slug . '_phone'))) : '';
		$knowledge_url = $request->has_param(($this->slug . '_url')) ? sanitize_text_field($request->get_param(($this->slug . '_url'))) : '';

		$new_knowledge_data = [
			'content' => $knowledge_content,
			'proc1_label' => $knowledge_proc1_label,
			'proc1' => $knowledge_proc1,
			'proc2_label' => $knowledge_proc2_label,
			'proc2' => $knowledge_proc2,
			'proc3_label' => $knowledge_proc3_label,
			'proc3' => $knowledge_proc3,
			'proc4_label' => $knowledge_proc4_label,
			'proc4' => $knowledge_proc4,
			'phone' => $knowledge_phone,
			'zalo' => $knowledge_zalo,
			'url' => $knowledge_url,
		];

		$this->set_data($knowledge, $new_knowledge_data);

		return $this->ok( [
					'msg' => '<p class="text-success">Đã lưu</p>'
				] );
	}

	public function get_info(\WP_REST_Request $request) {
		$knowledge = $request->get_param($this->slug);

		$knowledge_post = get_post($knowledge);

		if (!$knowledge_post || $knowledge_post->post_type !== $this->slug) {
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
		
		
		$default = $this->get_default_data($knowledge);

		$knowledge_data = $this->get_data($knowledge);

		$response['zalo'] = ($knowledge_data['zalo'])?'<a class="btn btn-sm btn-danger btn-shadow fw-bold ms-1" href="'.esc_url($knowledge_data['zalo']).'" target="_blank">Zalo</a>':'';
		$response['zalo'] .= ($default['zalo'])?'<a class="btn btn-sm btn-primary btn-shadow fw-bold ms-1" href="'.esc_url($default['zalo']).'" target="_blank">Zalo</a>':'';
		
		$response['proc1'] = (isset($knowledge_data['proc1']) && $knowledge_data['proc1']!='')?'<div class="bg-danger" title="'.esc_attr($knowledge_data['proc1_label']).'">'.esc_html(date('d/m', strtotime($knowledge_data['proc1']))).'</div>':'';
		$response['proc2'] = (isset($knowledge_data['proc2']) && $knowledge_data['proc2']!='')?'<div class="bg-danger" title="'.esc_attr($knowledge_data['proc2_label']).'">'.esc_html(date('d/m', strtotime($knowledge_data['proc2']))).'</div>':'';
		$response['proc3'] = (isset($knowledge_data['proc3']) && $knowledge_data['proc3']!='')?'<div class="bg-danger" title="'.esc_attr($knowledge_data['proc3_label']).'">'.esc_html(date('d/m', strtotime($knowledge_data['proc3']))).'</div>':'';
		$response['proc4'] = (isset($knowledge_data['proc4']) && $knowledge_data['proc4']!='')?'<div class="bg-danger" title="'.esc_attr($knowledge_data['proc4_label']).'">'.esc_html(date('d/m', strtotime($knowledge_data['proc4']))).'</div>':'';

		ob_start();
		
		if($knowledge_data['content']!='') {
			$content = '<div class="copy-text">'.wp_format_content($knowledge_data['content']).'</div><div class="text-end mb-3"><a class="zalo-copy btn btn-sm btn-primary" href="#">Copy</a></div>';
			?>
			<button type="button" class="btn-shadow btn btn-sm btn-danger fw-bold me-1" data-bs-toggle="popover" data-bs-title="Nội dung áp dụng" data-bs-content="<?=esc_attr($content)?>" data-bs-html="true" data-bs-sanitize="false">ÁP DỤNG</button>
			<?php
		}

		$response['content'] = ob_get_clean();

		ob_start();
		?>
		<div class="<?php echo $this->slug; ?>-title pt-3 mb-2 fs-5 text-green text-uppercase">
			<?php echo esc_html(get_the_title( $knowledge )); ?>
		</div>
		
		<?php
		if($default['note']) {
		?>
		<div class="<?php echo $this->slug; ?>-note mt-2 d-flex justify-content-center">
		<?php
			$phone_number = sanitize_phone_number($default['note']);
			if($phone_number!='') { ?>
			<div class="btn-group btn-group-sm m-1">
				<span class="btn btn-primary user-select active"><?php echo esc_html($default['note']); ?></span>
				<a class="btn btn-warning d-flex align-items-center" href="<?=esc_url(zalo_chat_url($phone_number))?>" target="_blank">Zalo</a>
			</div>
			<?php } ?>
		</div>
		<?php } ?>

		<?php
		if($knowledge_data['phone']) {
		?>
		<div class="<?php echo $this->slug; ?>-phone mt-2 d-flex justify-content-center">
		<?php
			$phone_number = sanitize_phone_number($knowledge_data['phone']);
			if($phone_number!='') { ?>
			<div class="btn-group btn-group-sm m-1">
				<span class="btn btn-danger user-select active"><?php echo esc_html($knowledge_data['phone']); ?></span>
				<a class="btn btn-warning d-flex align-items-center" href="<?=esc_url(zalo_chat_url($phone_number))?>" target="_blank">Zalo</a>
			</div>
			<?php } ?>
		</div>
		<?php
		}
		?>

		<div class="d-flex flex-wrap justify-content-center <?php echo $this->slug; ?>-urls mt-2">
			<?php
			if($knowledge_data['url']) {
				?>
				<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($knowledge_data['url'])?>" target="_blank">Link dữ liệu</a>
				<?php
			}
			?>
		</div>
		<?php
		$response['info'] = ob_get_clean();
		
		return $this->ok( $response );
	}

	public function get_edit_form(\WP_REST_Request $request) {
		$knowledge = $request->get_param($this->slug);

		$knowledge_post = get_post($knowledge);

		if (!$knowledge_post || $knowledge_post->post_type !== $this->slug) {
			return $this->error( ('rest_' . $this->slug . '_not_found'), 'Phần tử không tồn tại hoặc đã bị xóa trước đó.', 404 );
		}

		$knowledge_data = $this->get_data($knowledge);
		
		ob_start();
		?>
		<form id="frm-edit-<?php echo $this->slug; ?>" method="POST" action="">
			<input type="hidden" id="<?php echo $this->slug; ?>" name="<?php echo $this->slug; ?>" value="<?=$knowledge?>">
			<div class="row">
				<div class="col-lg-7">
					<div class="h-100">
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
							wp_editor( $knowledge_data['content'], ($this->slug . '_content'), $settings);
							?>
							<input type="hidden" id="<?php echo $this->slug; ?>_content_settings" value="<?=esc_attr(json_encode($settings))?>">
						</div>
					</div>
				</div>
				<div class="col-lg-5">
					<div class="h-100">
						<div class="sticky-top">
							<div class="mb-3">
								<input class="form-control mb-2" type="text" value="<?php echo ($knowledge_data['proc1_label']!='')?esc_html($knowledge_data['proc1_label']):''; ?>" name="<?php echo $this->slug; ?>_proc1_label" id="<?php echo $this->slug; ?>_proc1_label" placeholder="Ghi chú ngày 1">
								<input class="form-control" type="date" value="<?php echo ($knowledge_data['proc1']!='')?esc_html(date('Y-m-d', strtotime($knowledge_data['proc1']))):''; ?>" name="<?php echo $this->slug; ?>_proc1" id="<?php echo $this->slug; ?>_proc1">
							</div>
							<div class="mb-3">
								<input class="form-control mb-2" type="text" value="<?php echo ($knowledge_data['proc2_label']!='')?esc_html($knowledge_data['proc2_label']):''; ?>" name="<?php echo $this->slug; ?>_proc2_label" id="<?php echo $this->slug; ?>_proc2_label" placeholder="Ghi chú ngày 2">
								<input class="form-control" type="date" value="<?php echo ($knowledge_data['proc2']!='')?esc_html(date('Y-m-d', strtotime($knowledge_data['proc2']))):''; ?>" name="<?php echo $this->slug; ?>_proc2" id="<?php echo $this->slug; ?>_proc2">
							</div>
							<div class="mb-3">
								<input class="form-control mb-2" type="text" value="<?php echo ($knowledge_data['proc3_label']!='')?esc_html($knowledge_data['proc3_label']):''; ?>" name="<?php echo $this->slug; ?>_proc3_label" id="<?php echo $this->slug; ?>_proc3_label" placeholder="Ghi chú ngày 3">
								<input class="form-control" type="date" value="<?php echo ($knowledge_data['proc3']!='')?esc_html(date('Y-m-d', strtotime($knowledge_data['proc3']))):''; ?>" name="<?php echo $this->slug; ?>_proc3" id="<?php echo $this->slug; ?>_proc3">
							</div>
							<div class="mb-3">
								<input class="form-control mb-2" type="text" value="<?php echo ($knowledge_data['proc4_label']!='')?esc_html($knowledge_data['proc4_label']):''; ?>" name="<?php echo $this->slug; ?>_proc4_label" id="<?php echo $this->slug; ?>_proc4_label" placeholder="Ghi chú ngày 4">
								<input class="form-control" type="date" value="<?php echo ($knowledge_data['proc4']!='')?esc_html(date('Y-m-d', strtotime($knowledge_data['proc4']))):''; ?>" name="<?php echo $this->slug; ?>_proc4" id="<?php echo $this->slug; ?>_proc4">
							</div>
							<div class="mb-3">
								Số điện thoại
								<input type="text" id="<?php echo $this->slug; ?>_phone" name="<?php echo $this->slug; ?>_phone" class="form-control" value="<?php echo esc_attr($knowledge_data['phone']); ?>">
							</div>
							<div class="mb-3">
								Link nhóm zalo
								<input type="text" id="<?php echo $this->slug; ?>_zalo" name="<?php echo $this->slug; ?>_zalo" class="form-control" value="<?php echo esc_attr($knowledge_data['zalo']); ?>">
							</div>
							<?php // pb-3 (không dùng mb-3): cột phải là sticky-top, khi cuộn modal margin dưới của phần tử cuối bị bỏ qua nên dính phần bên dưới; padding luôn được tính ?>
							<div class="pb-3">
								Link dữ liệu
								<input type="text" id="<?php echo $this->slug; ?>_url" name="<?php echo $this->slug; ?>_url" class="form-control" value="<?php echo esc_attr($knowledge_data['url']); ?>">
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

	public function get_default_data($knowledge) {
		return [
			'content' => fw_get_db_post_option($knowledge, ($this->slug . '_content')),
			'content_voice' => fw_get_db_post_option($knowledge, ($this->slug . '_content_voice')),
			'url' => fw_get_db_post_option($knowledge, ($this->slug . '_url')),
			'zalo' => fw_get_db_post_option($knowledge, ($this->slug . '_zalo')),
			'note' => fw_get_db_post_option($knowledge,($this->slug . '_note')),
			'pcpath' => fw_get_db_post_option($knowledge,($this->slug . '_pcpath')),
		];
	}

	public function set_data($knowledge, $data) {
		return update_post_meta($knowledge, '_data', $data);
	}

	public function get_data($knowledge) {
		$knowledge_data = get_post_meta($knowledge, '_data', true);
		if(empty($knowledge_data)) $knowledge_data = [];
		$knowledge_data += $this->default;
		return $knowledge_data;
	}

	public function edit_modal() {
		$this->modal( ('edit-' . $this->slug . 's'), [ 'static' => true, 'dialog' => 'modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable' ] );
	}

}
