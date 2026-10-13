<?php
/**
 * Nạp Unyson Framework được đóng gói SẴN TRONG THEME (thư mục /framework).
 *
 * Trước đây Unyson chạy dưới dạng plugin. Unyson được thiết kế để chạy được ở bất kỳ đâu
 * ("The framework doesn't know that it's used as a plugin" - unyson.php), nên chỉ cần
 * require framework/bootstrap.php là đủ. Lợi ích:
 *  - Theme tự chứa: deploy 1 thư mục là chạy, không phụ thuộc phiên bản plugin trên host.
 *  - Không bị ai vô tình cập nhật / gỡ plugin làm sập app.
 *
 * Thứ tự an toàn khi chuyển đổi trên host:
 *  - Nếu plugin Unyson VẪN đang bật, plugin nạp trước (plugins_loaded) và định nghĩa hằng FW,
 *    bootstrap trong theme sẽ tự bỏ qua => không xung đột, không lỗi "cannot redeclare".
 *  - Sau khi cập nhật theme, tắt plugin Unyson: theme tự nạp framework của mình.
 *
 * Dữ liệu (fw_options trong post meta / term meta / wp_options) KHÔNG thay đổi vì nằm trong DB.
 *
 * Hook: file này được require trực tiếp trong functions.php (khi theme được nạp, trước after_setup_theme).
 * Bản thân Unyson khởi tạo ở after_setup_theme (priority 10) - giống hệt khi chạy dạng plugin.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( defined( 'FW' ) ) {
	// Plugin Unyson đang bật (giai đoạn chuyển tiếp) => dùng bản của plugin.
	return;
}

require_once THEME_DIR . '/framework/bootstrap.php';

/**
 * Thư mục tạm khi Unyson cần tải/giải nén (giống plugin cũ): đặt trong uploads thay vì
 * WP_CONTENT_DIR/tmp để tránh lỗi quyền ghi trên shared hosting.
 */
add_filter( 'fw_tmp_dir', function () {
	$upload_dir = wp_upload_dir();
	return $upload_dir['basedir'] . '/fw-tmp';
} );

// Lưu ý: extension "update" của Unyson (tự tải bản mới từ GitHub) đã được bỏ khỏi framework/extensions,
// vì framework giờ là một phần của theme - muốn cập nhật thì cập nhật theme.
