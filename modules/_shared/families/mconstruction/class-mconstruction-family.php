<?php
/**
 * Lớp dùng chung cho nhóm module: mconstruction, media, mexterior (Ảnh thi công, Ảnh nội thất, Ảnh kiến trúc).
 * Trước đây mỗi module 1 bản chép (class + view), chỉ khác slug; nay slug lấy từ $this->slug.
 * Mỗi module chỉ còn modules/<slug>/module.php: return new HV_Mconstruction_Family_Module( '<slug>', [...] ).
 * Hook, nạp view/asset, in modal: xem inc/modules/class-shortcode-module.php
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class HV_Mconstruction_Family_Module extends \HomeViet\Modules\Shortcode_Module
{
	/** View chung của nhóm (Shortcode_Module::render). */
	protected function view_file() {
		return __DIR__ . '/view.php';
	}

	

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
			'callback' => [$this, 'update_mconstruction'],
			'permission_callback' => [$this, 'check_permission'],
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

	public function update_mconstruction(\WP_REST_Request $request) {
		$mconstruction = $request->get_param($this->slug);

		$mconstruction_post = get_post($mconstruction);

		if (!$mconstruction_post || $mconstruction_post->post_type !== $this->slug) {
			return $this->error( ('rest_' . $this->slug . '_not_found'), 'Phần tử không tồn tại hoặc đã bị xóa trước đó.', 404 );
		}

		$mconstruction_web = $request->has_param(($this->slug . '_web'))?sanitize_url($request->get_param(($this->slug . '_web'))):'';
		$mconstruction_fb = $request->has_param(($this->slug . '_fb'))?sanitize_url($request->get_param(($this->slug . '_fb'))):'';
		$mconstruction_yt = $request->has_param(($this->slug . '_yt'))?sanitize_url($request->get_param(($this->slug . '_yt'))):'';
		$mconstruction_tt = $request->has_param(($this->slug . '_tt'))?sanitize_url($request->get_param(($this->slug . '_tt'))):'';
		$mconstruction_last_date = $request->has_param(($this->slug . '_last_date'))?sanitize_text_field($request->get_param(($this->slug . '_last_date'))):'';
		$mconstruction_end_date = $request->has_param(($this->slug . '_end_date'))?sanitize_text_field($request->get_param(($this->slug . '_end_date'))):'';

		fw_set_db_post_option($mconstruction, 'web', $mconstruction_web);
		fw_set_db_post_option($mconstruction, 'fb', $mconstruction_fb);
		fw_set_db_post_option($mconstruction, 'yt', $mconstruction_yt);
		fw_set_db_post_option($mconstruction, 'tt', $mconstruction_tt);
		fw_set_db_post_option($mconstruction, 'last_date', $mconstruction_last_date);
		fw_set_db_post_option($mconstruction, 'end_date', $mconstruction_end_date);

		return $this->ok( [
					'msg' => '<p class="text-success">Đã lưu</p>'
				] );
	}

	public function get_info(\WP_REST_Request $request) {
		$mconstruction = $request->get_param($this->slug);

		$mconstruction_post = get_post($mconstruction);

		if (!$mconstruction_post || $mconstruction_post->post_type !== $this->slug) {
			return $this->error( ('rest_' . $this->slug . '_not_found'), 'Phần tử không tồn tại hoặc đã bị xóa trước đó.', 404 );
		}

		$response = [
			'web' => '',
			'fb' => '',
			'links' => '',
			'last_date' => '',
			'end_date' => '',
		];

		$mconstruction_data = $this->get_data($mconstruction);

		$response['web'] = ($mconstruction_data['web'])?'<a href="'.esc_url($mconstruction_data['web']).'" class="w-100 d-flex justify-content-center align-items-center text-yellow" target="_blank">Web</a>':'';
		$response['fb'] = ($mconstruction_data['fb'])?'<a href="'.esc_url($mconstruction_data['fb']).'" class="w-100 d-flex justify-content-center align-items-center text-yellow" target="_blank">Face</a>':'';
		
		$response['last_date'] = ($mconstruction_data['last_date']!='')?'<span class="w-100 d-flex justify-content-center align-items-center text-yellow">'.esc_html(date('d/m/y', strtotime($mconstruction_data['last_date']))).'</span>':'';
		$response['end_date'] = ($mconstruction_data['end_date']!='')?'<span class="w-100 d-flex justify-content-center align-items-center bg-yellow text-red fw-bold">'.esc_html(date('d/m/y', strtotime($mconstruction_data['end_date']))).'</span>':'';

		$response['links'] .= ($mconstruction_data['yt'])?'<a href="'.esc_url($mconstruction_data['yt']).'" class="btn btn-sm btn-primary fw-bold me-1" target="_blank">Youtube</a>':'';
		$response['links'] .= ($mconstruction_data['tt'])?'<a href="'.esc_url($mconstruction_data['tt']).'" class="btn btn-sm btn-primary fw-bold me-1" target="_blank">Tiktok</a>':'';
			
		return $this->ok( $response );
	}

	public function get_edit_form(\WP_REST_Request $request) {
		$mconstruction = $request->get_param($this->slug);

		$mconstruction_post = get_post($mconstruction);

		if (!$mconstruction_post || $mconstruction_post->post_type !== $this->slug) {
			return $this->error( ('rest_' . $this->slug . '_not_found'), 'Phần tử không tồn tại hoặc đã bị xóa trước đó.', 404 );
		}

		$mconstruction_data = $this->get_data($mconstruction);
		
		ob_start();
		?>
		<form id="frm-edit-<?php echo $this->slug; ?>" method="POST" action="" enctype="multipart/form-data">
			<input type="hidden" id="<?php echo $this->slug; ?>" name="<?php echo $this->slug; ?>" value="<?=$mconstruction?>">
			<div class="mb-3">
				URL Web
				<input type="text" id="<?php echo $this->slug; ?>_web" name="<?php echo $this->slug; ?>_web" class="form-control" value="<?php echo esc_url($mconstruction_data['web']); ?>">
			</div>
			<div class="mb-3">
				URL facebook
				<input type="text" id="<?php echo $this->slug; ?>_fb" name="<?php echo $this->slug; ?>_fb" class="form-control" value="<?php echo esc_url($mconstruction_data['fb']); ?>">
			</div>
			<div class="mb-3">
				URL youtube
				<input type="text" id="<?php echo $this->slug; ?>_yt" name="<?php echo $this->slug; ?>_yt" class="form-control" value="<?php echo esc_url($mconstruction_data['yt']); ?>">
			</div>
			<div class="mb-3">
				URL tiktok
				<input type="text" id="<?php echo $this->slug; ?>_tt" name="<?php echo $this->slug; ?>_tt" class="form-control" value="<?php echo esc_url($mconstruction_data['tt']); ?>">
			</div>
			<div class="mb-3">
				Ngày save cũ nhất
				<input class="form-control" type="date" value="<?php echo ($mconstruction_data['last_date']!='')?esc_html(date('Y-m-d', strtotime($mconstruction_data['last_date']))):''; ?>" name="<?php echo $this->slug; ?>_last_date" id="<?php echo $this->slug; ?>_last_date">
			</div>
			<div class="mb-3">
				Ngày save mới nhất
				<input class="form-control" type="date" value="<?php echo ($mconstruction_data['end_date']!='')?esc_html(date('Y-m-d', strtotime($mconstruction_data['end_date']))):''; ?>" name="<?php echo $this->slug; ?>_end_date" id="<?php echo $this->slug; ?>_end_date">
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

	public function get_data($mconstruction) {
		return [
			'web' => fw_get_db_post_option($mconstruction, 'web', ''),
			'fb' => fw_get_db_post_option($mconstruction, 'fb', ''),
			'yt' => fw_get_db_post_option($mconstruction, 'yt', ''),
			'tt' => fw_get_db_post_option($mconstruction, 'tt', ''),
			'last_date' => fw_get_db_post_option($mconstruction, 'last_date', ''),
			'end_date' => fw_get_db_post_option($mconstruction, 'end_date', ''),
			'pcpath' => fw_get_db_post_option($mconstruction, 'pcpath', ''),
		];
	}

	public function edit_modal() {
		$this->modal( ('edit-' . $this->slug . 's'), [ 'static' => true, 'dialog' => 'modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable' ] );
	}

}
