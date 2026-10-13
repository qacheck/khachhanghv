<?php
namespace HomeViet;

class Ajax {

	private static $instance = null;

	private function __construct() {
		
		add_action('wp_ajax_update_permission_note', [$this, 'ajax_update_permission_note']);
		add_action('wp_ajax_nopriv_update_permission_note', [$this, 'ajax_update_permission_note']);

		add_action('wp_ajax_force_download_attachment', [$this, 'ajax_force_download_attachment']);
	}

	public function ajax_force_download_attachment() {
		$attachment_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
		if (!$attachment_id) wp_die('ID không hợp lệ');

		// Lấy URL của file trên DigitalOcean Spaces
		$file_url = wp_get_attachment_url($attachment_id);

		if ($file_url) {
			$file_name = basename($file_url);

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

		if(wp_verify_nonce( $nonce, 'global' )) {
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