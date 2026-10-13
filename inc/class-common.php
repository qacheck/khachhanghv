<?php
namespace HomeViet;

final class Common {

	public static function get_custom_page($template) {
		$pages = self::get_custom_pages($template);

		return ($pages) ? $pages[0] : null;
	}

	public static function get_custom_pages($template) {
		$pages = self::get_page_by_template($template);

		return $pages;
	}

	/**
	 * Lấy các trang dùng page template $template.
	 *
	 * TỐI ƯU: header dựng ~60 menu, mỗi menu gọi hàm này với một template khác nhau.
	 * Bản cũ chạy 1 truy vấn get_pages (JOIN postmeta) cho MỖI template => ~60 truy vấn/trang.
	 * Bản mới chạy 1 truy vấn lấy mọi trang có gán template, nhóm theo template và
	 * lưu tĩnh trong request; các lần gọi sau không tốn truy vấn nào.
	 *
	 * Kết quả giống hệt bản cũ: cùng thứ tự (menu_order ASC, date DESC) và cùng cách
	 * get_pages() xử lý cây cha-con (get_page_children(0, ...)) trên từng nhóm.
	 */
	public static function get_page_by_template($template = '') {
		static $by_template = null;

		if ($by_template === null) {
			$by_template = [];

			$pages = get_pages([
				'meta_key'     => '_wp_page_template',
				'orderby'      => ['menu_order'=>'ASC', 'date'=>'DESC'],
				'hierarchical' => false, // sắp cây ở dưới, theo từng nhóm template
			]);

			if ($pages) {
				// Nạp meta của tất cả trang trong 1 truy vấn thay vì mỗi trang 1 truy vấn
				update_meta_cache('post', wp_list_pluck($pages, 'ID'));

				foreach ($pages as $page) {
					$slug = get_post_meta($page->ID, '_wp_page_template', true);
					$by_template[$slug][] = $page;
				}

				// get_pages() mặc định hierarchical=true => áp get_page_children(0, ...) lên kết quả.
				foreach ($by_template as $slug => $group) {
					$by_template[$slug] = get_page_children(0, $group);
				}
			}
		}

		return isset($by_template[$template]) ? $by_template[$template] : [];
	}

	public static function cf_captcha_verify($token) {
		// Get Turnstile Keys from Settings
		$key = sanitize_text_field(fw_get_db_settings_option('cf_turnstile_key'));
		$secret = sanitize_text_field(fw_get_db_settings_option('cf_turnstile_secret'));

		if ($key && $secret) {

			$headers = array(
				'body' => [
					'secret' => $secret,
					'response' => $token
				]
			);
			$verify = wp_remote_post('https://challenges.cloudflare.com/turnstile/v0/siteverify', $headers);
			$verify = wp_remote_retrieve_body($verify);
			$response = json_decode($verify);

			//debug_log($response);

			if(is_object($response) && !empty($response->success)) {
				return true;
			}
		}

		return false;
	}

	public static function get_admin2_email() {
		$admin2_email = explode(',',fw_get_db_settings_option('admin2_email'));
		return array_map('sanitize_email', $admin2_email);
	}

}