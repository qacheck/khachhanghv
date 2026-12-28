<?php

function sanitize_ids($ids) {
	return array_map('absint', (array) $ids);
}

/**
 * Dựng lại tham số WP_Query cho nút "Tải thêm" (fetchmore) PHÍA SERVER.
 *
 * Lý do: trước đây REST /fetchmore nhận nguyên mảng 'query' do trình duyệt gửi lên rồi đưa thẳng
 * vào new WP_Query(). Người dùng có thể sửa request để truy vấn content type khác
 * (hợp đồng, nhà thầu...), bài nháp/riêng tư... và đọc được tiêu đề trả về.
 * Nay chỉ lấy đúng ID danh mục từ client; post_type, taxonomy, trạng thái, sắp xếp do server quyết định
 * (giống hệt truy vấn ban đầu trong views/view.php của shortcode).
 *
 * @param array  $client_args Mảng 'query' client gửi lên (chỉ dùng tax_query.cat.terms[0]).
 * @param string $post_type   Post type cố định của shortcode.
 * @param string $taxonomy    Taxonomy danh mục cố định.
 * @param int    $per         Số phần tử mỗi trang.
 * @return array|false        Tham số an toàn, hoặc false nếu thiếu danh mục hợp lệ.
 */
function hv_fetchmore_query_args($client_args, $post_type, $taxonomy, $per) {
	$term_id = 0;
	if (isset($client_args['tax_query']['cat']['terms']) && is_array($client_args['tax_query']['cat']['terms'])) {
		$terms   = array_values($client_args['tax_query']['cat']['terms']);
		$term_id = isset($terms[0]) ? absint($terms[0]) : 0;
	}

	if (!$term_id || !term_exists($term_id, $taxonomy)) {
		return false;
	}

	return [
		'post_type'      => $post_type,
		'posts_per_page' => absint($per) + 1, // +1 để biết còn trang sau hay không
		'post_status'    => 'publish',
		'fields'         => 'ids',
		'no_found_rows'  => true,
		'tax_query'      => [
			'cat' => [
				'taxonomy' => $taxonomy,
				'field'    => 'id',
				'terms'    => [$term_id],
			],
		],
		'orderby'        => [
			'menu_order' => 'ASC',
			'date'       => 'DESC',
			'ID'         => 'DESC',
		],
	];
}
/**
 * Lọc và làm sạch đường dẫn thư mục máy tính Windows.
 * Đảm bảo thư mục gốc của ổ đĩa luôn có dấu xuyệt (VD: D:\)
 *
 * @param string $path Đường dẫn thư mục đầu vào.
 * @param bool   $allow_unc Có cho phép đường dẫn mạng UNC hay không.
 * @return string Đường dẫn đã được làm sạch.
 */
function sanitize_pcpath( $path, $allow_unc = true ) {
	// 1. Kiểm tra đầu vào
	if ( ! is_string( $path ) || trim( $path ) === '' ) {
		return '';
	}

	$path = trim( $path );

	// 2. Chuyển TẤT CẢ xuyệt ngược (\) thành xuyệt thuận (/) để dễ xử lý
	$path = str_replace( '\\', '/', $path );

	// 3. Xóa các ký tự điều khiển (Null bytes)
	$path = preg_replace( '/[\x00-\x1F\x7F]/', '', $path );

	// 4. PHÂN TÁCH PHẦN GỐC (Ổ đĩa hoặc UNC) VÀ ĐƯỜNG DẪN CON
	$drive  = '';
	$is_unc = false;

	// Nếu là ổ đĩa (VD: C:, D:, c:, d:)
	if ( preg_match( '/^([a-zA-Z]:)/', $path, $matches ) ) {
		$drive = strtoupper( $matches[1] ); // Lấy "D:"
		$path  = substr( $path, 2 );        // Cắt phần "D:" đi, phần còn lại vào $path
	} 
	// Nếu là đường dẫn mạng UNC (VD: //Server/Share)
	elseif ( $allow_unc && strpos( $path, '//' ) === 0 ) {
		$is_unc = true;
		$path   = substr( $path, 2 );
	}

	// 5. LÀM SẠCH PHẦN ĐƯỜNG DẪN (Không ảnh hưởng đến ổ đĩa nữa)
	// Loại bỏ các ký tự CẤM trên Windows: < > : " | ? *
	$path = preg_replace( '/[<>:"|?*]/', '', $path );

	// Ngăn Path Traversal (chặn các chuỗi như /../ hoặc /./)
	$path = preg_replace( '#/\.+/#', '/', $path );
	$path = preg_replace( '#/+\.+$#', '', $path );

	// Gộp nhiều xuyệt thừa thành 1 xuyệt
	$path = preg_replace( '#/+#', '/', $path );

	// Xóa dấu xuyệt ở ĐẦU phần $path để chuẩn bị ráp nối
	$path = ltrim( $path, '/' );

	// 6. RÁP LẠI ĐƯỜNG DẪN HOÀN CHỈNH
	$final_path = '';
	
	if ( $drive !== '' ) {
		// Nếu có ổ đĩa (VD: D:)
		// Luôn chèn thêm dấu xuyệt ở giữa ổ đĩa và path -> "D:\" + "Folder"
		$final_path = $drive . '\\' . str_replace( '/', '\\', $path );
	} elseif ( $is_unc ) {
		$final_path = '\\\\' . str_replace( '/', '\\', $path );
	} else {
		// Đường dẫn tương đối (không có ổ đĩa)
		$final_path = str_replace( '/', '\\', $path );
	}

	// 7. XỬ LÝ DẤU XUYỆT Ở CUỐI
	// Nếu là thư mục gốc (đúng định dạng C:\, D:\,...) thì BẮT BUỘC giữ nguyên.
	// Nếu là thư mục con (VD: D:\Folder\) thì sẽ xóa dấu xuyệt cuối (thành D:\Folder) theo chuẩn WP.
	if ( preg_match( '/^[a-zA-Z]:\\\\$/', $final_path ) ) {
		// Là thư mục gốc (D:\) -> Không làm gì cả
	} else {
		// Là thư mục con -> Gọt bỏ xuyệt ở đuôi
		$final_path = rtrim( $final_path, '\\' );
	}

	return apply_filters( 'sanitize_pcpath', $final_path );
}

function get_drive_folder_id_from_url($url) {
	//$pattern = '~(?:id=|/folders/)([a-zA-Z0-9_-]{10,})~';
	//$pattern = '/https?:\/\/drive\.google\.com\/(?:open\?id=|drive\/folders\/)([a-zA-Z0-9_-]{10,})/';
	if (preg_match('/https?:\/\/drive\.google\.com\/(?:open\?id=|drive\/folders\/)([a-zA-Z0-9_-]{10,})/', $url, $matches)) {
		return $matches[1];
	}
	return null;
}

// Hàm lấy domain từ URL
function get_domain($url) {
	$host = parse_url($url, PHP_URL_HOST);

	if (!$host) return null;

	// Chuyển về chữ thường
	$host = strtolower($host);

	// Bỏ www.
	if (strpos($host, 'www.') === 0) {
		$host = substr($host, 4);
	}

	return $host;
}

// chuẩn hóa fb page url
function normalize_facebook_page_url($url) {
	// Lấy path
	$parts = parse_url(trim($url));
	if (!isset($parts['host']) || !isset($parts['path'])) return null;

	// Host hợp lệ?
	$validHosts = [
		'facebook.com',
		'www.facebook.com',
		'm.facebook.com',
		'fb.com',
		'www.fb.com'
	];

	if (!in_array(strtolower($parts['host']), $validHosts)) {
		return null; // Không phải link page FB hợp lệ
	}

	// Lấy path, bỏ dấu /
	$path = trim($parts['path'], "/");

	// Xoá mọi query (?param=xxx)
	if (strpos($path, '?') !== false) {
		$path = explode('?', $path)[0];
	}

	// Chuẩn hóa về dạng: https://facebook.com/{page}
	return "https://www.facebook.com/" . strtolower($path);
}

function zalo_chat_url($phone_number) {
	return 'https://zalo.me/'.$phone_number;
}

function zalo_chat_group_url($group_url) {
	if ( preg_match( '/zalo\.me\/g\/([a-zA-Z0-9_-]+)/', $group_url, $matches ) ) {
      // $matches[1] chính là id_nhom thu được
      $group_id = $matches[1];
      return 'zalo://chat?g=' . $group_id;
  }
  
  // Nếu không phải link nhóm Zalo hợp lệ, trả lại URL gốc hoặc false
  return $group_url;
}

function get_root_page($page) {
	$obj_page = get_post( $page );
	
	if($obj_page->post_parent==0) {
		return $obj_page;
	}
	
	return get_root_page($obj_page->post_parent);
}

function current_user_can_post($post_id) {
	if(has_role('administrator')) return true;

	$wp_user = wp_get_current_user();
	$user_can = fw_get_db_post_option($post_id, 'user_can', []);
	return in_array($wp_user->ID, $user_can);
}

function current_user_can_term($term_id) {
	if(has_role('administrator')) return true;

	$wp_user = wp_get_current_user();
	$user_can = fw_get_db_term_option($term_id, 'user_can', []);
	return in_array($wp_user->ID, $user_can);
}

function phone_8420($phone_no) {
	return preg_replace('/^84/', '0', $phone_no);
}

function phone_0284($phone_no) {
	return preg_replace('/^0/', '84', $phone_no);
}

function phone_number_format($phone_no, $sep=' ') {
	$phone_no = phone_8420($phone_no);
	$format_phone =
    substr($phone_no, -10, -7) . $sep .
    substr($phone_no, -7, -4) . $sep .
    substr($phone_no, -4);
	return $format_phone;
}

function sanitize_phone_number($number) {
	$number = preg_replace('/\D/', '', $number);
	$number = phone_8420($number);
	if(preg_match('/^0\d{9}$/', $number)) {
		return $number;
	}
	return '';
}

function debug($var) {
	?>
	<pre><?php print_r($var); ?></pre>
	<?php
}

function debug_log($var) {
	error_log(print_r($var,true));
}

function unyson_exists() {
	return (defined('FW')) ? true : false;
}

function base64url_encode( $data ){
  return rtrim( strtr( base64_encode( $data ), '+/', '-_'), '=');
}

function base64url_decode( $data ){
  return base64_decode( strtr( $data, '-_', '+/') . str_repeat('=', 3 - ( 3 + strlen( $data )) % 4 ));
}

function wp_current_url() {
	global $wp;
	return home_url( add_query_arg( array(), $wp->request ) );
}

function unparse_url($parsed_url) {

	$scheme   = isset($parsed_url['scheme']) ? $parsed_url['scheme'] . '://' : 'https://';

	$host     = isset($parsed_url['host']) ? $parsed_url['host'] : '';

	$port     = isset($parsed_url['port']) ? ':' . $parsed_url['port'] : '';

	$user     = isset($parsed_url['user']) ? $parsed_url['user'] : '';

	$pass     = isset($parsed_url['pass']) ? ':' . $parsed_url['pass']  : '';

	$pass     = ($user || $pass) ? "$pass@" : '';

	$path     = isset($parsed_url['path']) ? $parsed_url['path'] : '';

	$query    = isset($parsed_url['query']) ? '?' . $parsed_url['query'] : '';

	$fragment = isset($parsed_url['fragment']) ? '#' . $parsed_url['fragment'] : '';

	return "$scheme$user$pass$host$port$path$query$fragment";

}

function get_youtube_id($url) {
	$pattern = '#^(?:https?://)?(?:www\.)?(?:youtu\.be/|youtube(?:-nocookie)?\.com(?:/embed/|/v/|/watch\?v=))([\w-]{10,12})#';
	$result = preg_match($pattern, $url, $matches);
	if (false !== boolval($result)) {
		return $matches[1];
	}
	return sanitize_text_field($url);
}

function unescape( $str ) {
	// return str_replace(
	// 	array ( '&lt;', '&gt;', '&quot;', '&amp;', '&nbsp;', '&amp;nbsp;' ),
	// 	array ( '<', '>', '"', '&', ' ', ' ' ),
	// 	$str
	// );
	return html_entity_decode( $str, ENT_QUOTES, 'UTF-8' );
}

function wp_format_content($raw_string='') {
	global $wp_embed;
	
	$content = wp_kses_post( $raw_string );

	$content = apply_block_hooks_to_content_from_post_object($content);
	$content = do_blocks($content);
	$content = wptexturize($content);
	$content = convert_chars($content);
	$content = wpautop($content);
	$content = shortcode_unautop($content);
	$content = prepend_attachment($content);
	$content = wp_filter_content_tags($content);
	$content = wp_replace_insecure_home_url($content);
	$content = convert_smilies($content);
	$content = $wp_embed->run_shortcode($content);
	$content = do_shortcode($content);
	//$content = $wp_embed->autoembed($content);

	return $content;
}

function wp_get_the_content($content) {
	return apply_filters( 'the_content', $content );
}

function wp_do_shortcode( $tag, array $atts = array(), $content = null ) {
	global $shortcode_tags;

	if ( ! isset( $shortcode_tags[$tag] ) ) {
		return false;
	}

	return call_user_func( $shortcode_tags[$tag], $atts, $content, $tag );
}

function has_role($role, $user=null) {
	if($user==null) $user = wp_get_current_user();
	if($user instanceof WP_User) {
		return in_array($role, (array) $user->roles);
	} else {
		return false;
	}
}

/** Tên nonce của nút tải tệp đính kèm, riêng cho từng tệp. */
function hv_attachment_download_action($attachment_id) {
	return 'hv_download_attachment_' . absint($attachment_id);
}

/**
 * Link nút tải tệp đính kèm (admin-ajax force_download_attachment, xem inc/class-ajax.php).
 * Link gắn nonce của người đang xem nên chỉ người được xem module chứa tệp mới tải được.
 */
function hv_attachment_download_url($attachment_id) {
	return add_query_arg([
		'action'   => 'force_download_attachment',
		'id'       => absint($attachment_id),
		'_wpnonce' => wp_create_nonce(hv_attachment_download_action($attachment_id)),
	], admin_url('admin-ajax.php'));
}
