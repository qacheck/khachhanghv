<?php
/**
 * Lớp dùng chung cho nhóm module: mconstruction, media, mexterior (Ảnh thi công, Ảnh nội thất, Ảnh kiến trúc).
 * Trước đây mỗi module 1 bản chép (class + view), chỉ khác slug; nay slug lấy từ $this->slug.
 * Mỗi module chỉ còn modules/<slug>/module.php: return new HV_Mconstruction_Family_Module( '<slug>', [...] ).
 * Hook, nạp view/asset, in modal: xem inc/modules/class-view-module.php
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class HV_Mconstruction_Family_Module extends \HomeViet\Modules\View_Module
{
	/** View chung của nhóm (View_Module::render). */
	protected function view_file() {
		return __DIR__ . '/view.php';
	}

	/** Nhóm ảnh không có nút "ÁP DỤNG" nên không gắn nút 1..5 (inc/modules/class-applied-contents.php). */
	protected function defaults() {
		return array_merge( parent::defaults(), [ 'applied_contents' => false ] );
	}

	

	public function rest_api_init() {
		$this->route( 'edit-form', WP_REST_Server::READABLE, [ $this, 'get_edit_form' ], [ $this->slug => $this->arg_id() ] );

		$this->route( 'get-info', WP_REST_Server::READABLE, [ $this, 'get_info' ], [ $this->slug => $this->arg_id() ] );

		$this->route( 'update', WP_REST_Server::CREATABLE, [ $this, 'update_mconstruction' ] );

		$this->route( 'sort', WP_REST_Server::CREATABLE, [ $this, 'sort' ], [ 'ids' => $this->arg_ids() ] );

		$this->route( 'arrange-item', 'POST', [ $this, 'arrange_item' ], [
			'id' => $this->arg_id(),
			'ids' => $this->arg_ids(),
			'direction' => $this->arg_direction(),
		] );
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
