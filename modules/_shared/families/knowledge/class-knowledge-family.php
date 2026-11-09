<?php
/**
 * Lớp dùng chung cho nhóm module: knowledge, group (Kiến thức nghề, Nhóm).
 * Trước đây mỗi module 1 bản chép (class + view), chỉ khác slug; nay slug lấy từ $this->slug.
 * Mỗi module chỉ còn modules/<slug>/module.php: return new HV_Knowledge_Family_Module( '<slug>', [...] ).
 * Hook, nạp view/asset, in modal: xem inc/modules/class-view-module.php
 *
 * Cấu hình 'custom_links' => true (knowledge): mục "Link" tùy ý gồm nhãn + url.
 *  - Admin: option Unyson <slug>_links (addable-box), hiện nút xanh.
 *  - Sửa nhanh: _data['links'], hiện nút đỏ.
 * Nút link nằm cuối phần mô tả của phần tử (links_html), dùng chung cho view và REST get-info.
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

	/** Số link tùy ý tối đa mỗi nơi (admin / sửa nhanh). */
	const LINKS_LIMIT = 30;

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
		'links'=>[], // link tùy ý nhập ở form sửa nhanh: [ [ 'label' => ..., 'url' => ... ], ... ]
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

		if ( $this->has_custom_links() ) {
			$new_knowledge_data['links'] = $this->links_from_request( $request->get_param( $this->slug . '_links' ) );
		}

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
		echo $this->links_html( $default, $knowledge_data ); // phpcs:ignore WordPress.Security.EscapeOutput -- đã escape trong links_html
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
							<div class="mb-3">
								Link dữ liệu
								<input type="text" id="<?php echo $this->slug; ?>_url" name="<?php echo $this->slug; ?>_url" class="form-control" value="<?php echo esc_attr($knowledge_data['url']); ?>">
							</div>
							<?php if ( $this->has_custom_links() ) { echo $this->links_form_html( $knowledge_data['links'] ); } // phpcs:ignore WordPress.Security.EscapeOutput ?>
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
			'links' => $this->has_custom_links() ? fw_get_db_post_option($knowledge, ($this->slug . '_links')) : [],
		];
	}

	/** Module có bật mục link tùy ý không ('custom_links' trong module.php). */
	public function has_custom_links() {
		return (bool) $this->arg( 'custom_links', false );
	}

	/**
	 * Chuẩn hóa danh sách link (từ admin hoặc _data): bỏ dòng không có url hợp lệ,
	 * nhãn trống thì dùng "Link", tối đa LINKS_LIMIT dòng.
	 *
	 * @return array [ [ 'label' => string, 'url' => string ], ... ]
	 */
	public function clean_links( $links ) {
		$clean = [];
		if ( ! is_array( $links ) ) {
			return $clean;
		}
		foreach ( $links as $link ) {
			if ( ! is_array( $link ) ) {
				continue;
			}
			$url = isset( $link['url'] ) ? esc_url_raw( trim( (string) $link['url'] ) ) : '';
			if ( '' === $url ) {
				continue;
			}
			$label   = isset( $link['label'] ) ? sanitize_text_field( (string) $link['label'] ) : '';
			$clean[] = [
				'label' => '' !== $label ? $label : 'Link',
				'url'   => $url,
			];
			if ( count( $clean ) >= self::LINKS_LIMIT ) {
				break;
			}
		}
		return $clean;
	}

	/**
	 * Đọc link từ form sửa nhanh: <slug>_links[label][] và <slug>_links[url][] (cùng thứ tự).
	 */
	protected function links_from_request( $raw ) {
		if ( ! is_array( $raw ) ) {
			return [];
		}
		$labels = isset( $raw['label'] ) ? array_values( (array) $raw['label'] ) : [];
		$urls   = isset( $raw['url'] ) ? array_values( (array) $raw['url'] ) : [];
		$links  = [];
		foreach ( $urls as $i => $url ) {
			$links[] = [
				'label' => is_scalar( $labels[ $i ] ?? '' ) ? (string) ( $labels[ $i ] ?? '' ) : '',
				'url'   => is_scalar( $url ) ? (string) $url : '',
			];
		}
		return $this->clean_links( $links );
	}

	/**
	 * Hàng nút link tùy ý cuối phần mô tả: link admin (xanh) trước, link sửa nhanh (đỏ) sau.
	 * Rỗng nếu module không bật hoặc không có link nào.
	 */
	public function links_html( $default, $data ) {
		if ( ! $this->has_custom_links() ) {
			return '';
		}
		$buttons = '';
		foreach ( [ 'btn-primary' => $default['links'] ?? [], 'btn-danger' => $data['links'] ?? [] ] as $class => $links ) {
			foreach ( $this->clean_links( $links ) as $link ) {
				$buttons .= '<a class="btn btn-sm ' . $class . ' my-1 mx-1" href="' . esc_url( $link['url'] ) . '" target="_blank" rel="noopener">' . esc_html( $link['label'] ) . '</a>';
			}
		}
		if ( '' === $buttons ) {
			return '';
		}
		return '<div class="d-flex flex-wrap justify-content-center ' . esc_attr( $this->slug ) . '-links mt-2">' . $buttons . '</div>';
	}

	/**
	 * Mục "Link" trong form sửa nhanh: các dòng nhãn + url, nút thêm/xóa dòng (JS: knowledge-family.js).
	 */
	protected function links_form_html( $links ) {
		$s    = $this->slug;
		$rows = $this->clean_links( $links );
		$row  = function ( $label, $url ) use ( $s ) {
			return '<div class="input-group mb-2 ' . esc_attr( $s ) . '-link-row">'
				. '<input type="text" class="form-control" name="' . esc_attr( $s ) . '_links[label][]" value="' . esc_attr( $label ) . '" placeholder="Nhãn">'
				. '<input type="text" class="form-control w-50" name="' . esc_attr( $s ) . '_links[url][]" value="' . esc_attr( $url ) . '" placeholder="https://...">'
				. '<button type="button" class="btn btn-outline-danger ' . esc_attr( $s ) . '-link-remove" title="Xóa link">&times;</button>'
				. '</div>';
		};
		// pb-3 (không dùng mb-3): cột phải là sticky-top, khi cuộn modal Chrome đẩy khối sticky sát đáy cột và
		// bỏ qua margin dưới của phần tử cuối -> nút "+ Thêm link" dính nút Lưu. Padding luôn được tính.
		$html = '<div class="pb-3 ' . esc_attr( $s ) . '-links-field">Link'
			. '<div class="' . esc_attr( $s ) . '-link-rows mt-1">';
		foreach ( $rows as $link ) {
			$html .= $row( $link['label'], $link['url'] );
		}
		$html .= '</div>'
			. '<template class="' . esc_attr( $s ) . '-link-template">' . $row( '', '' ) . '</template>'
			. '<button type="button" class="btn btn-sm btn-outline-primary ' . esc_attr( $s ) . '-link-add" data-limit="' . (int) self::LINKS_LIMIT . '">+ Thêm link</button>'
			. '</div>';
		return $html;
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
