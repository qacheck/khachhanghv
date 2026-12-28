<?php
namespace HomeViet;

class Ajax {

	private static $instance = null;

	private function __construct() {
		
		// Chỉ người đã đăng nhập (bỏ wp_ajax_nopriv_: khách không có lý do gì để sửa ghi chú quyền)
		add_action('wp_ajax_update_permission_note', [$this, 'ajax_update_permission_note']);

		add_action('wp_ajax_force_download_attachment', [$this, 'ajax_force_download_attachment']);
	}

	public function ajax_force_download_attachment() {
		$attachment_id = isset($_GET['id']) ? absint($_GET['id']) : 0;
		if (!$attachment_id || get_post_type($attachment_id) !== 'attachment') wp_die('ID không hợp lệ');

		// Chỉ tải được qua nút tải do trang module in ra cho chính người dùng này (hv_attachment_download_url)
		if (!current_user_can('manage_options') && !check_ajax_referer(hv_attachment_download_action($attachment_id), '_wpnonce', false)) {
			wp_die('Link tải không hợp lệ hoặc đã hết hạn, vui lòng tải lại trang rồi bấm lại.', '', ['response' => 403]);
		}

		// Lấy URL của file trên DigitalOcean Spaces
		$file_url = wp_get_attachment_url($attachment_id);

		if ($file_url) {
			// Bỏ query string và ký tự đặc biệt để tên file không phá header Content-Disposition
			$file_name = sanitize_file_name(wp_basename((string) wp_parse_url($file_url, PHP_URL_PATH)));

			// Thiết lập Header
			header('Content-Description: File Transfer');
			header('Content-Type: application/octet-stream');
			header('Content-Disposition: attachment; filename="' . $file_name . '"');
			header('Pragma: public');

			// Quan trọng: Đọc file từ URL từ xa và đẩy ra output
			// Lưu ý: allow_url_fopen phải được bật trong cấu hình PHP
			readfile($file_url); 
			exit;
		}
		wp_die('Không tìm thấy file');
	}

	public function ajax_update_permission_note() {
		$response = [
			'status' => 0,
			'data' => '',
			'msg' => ''
		];

		$nonce = isset($_REQUEST['nonce']) ? $_REQUEST['nonce'] : '';

		// Nonce chỉ chống CSRF, KHÔNG phải kiểm tra quyền. Giao diện sửa ghi chú chỉ hiện cho
		// Administrator (Template_Tags::permission_note) nên API cũng phải giới hạn tương ứng.
		if(wp_verify_nonce( $nonce, 'global' ) && current_user_can('manage_options')) {
			$object_type = isset($_REQUEST['object_type']) ? $_REQUEST['object_type'] : '';
			$object_id = isset($_REQUEST['object_id']) ? absint($_REQUEST['object_id']) : 0;
			$_permission_note = isset($_REQUEST['_permission_note']) ? wp_kses_post($_REQUEST['_permission_note']) : '';
			if($object_id) {
				switch ($object_type) {
					case 'post':
						update_post_meta( $object_id, '_permission_note', $_permission_note );
						$response['status'] = 1;
						$response['data'] = get_post_meta( $object_id, '_permission_note', true );
						$response['msg'] = '<div class="text-success">Đã được cập nhật</div>';
						break;
					
					case 'term':
						update_term_meta( $object_id, '_permission_note', $_permission_note );
						$response['status'] = 1;
						$response['data'] = get_term_meta( $object_id, '_permission_note', true );
						$response['msg'] = '<div class="text-success">Đã được cập nhật</div>';
						break;
					default:
						$response['data'] = '';
						$response['msg'] = '<div class="text-danger">Thông tin không đúng!</div>';
						break;
				}
			}
		} else {
			$response['status'] = -1;
		}

		wp_send_json($response);
	}

	public static function instance() {
		if(empty(self::$instance))
			self::$instance = new self;

		return self::$instance;
	}
}

Ajax::instance();