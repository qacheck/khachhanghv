<?php
/**
 * Nút "ÁP DỤNG" mở popover nội dung áp dụng (dữ liệu nhập nhanh).
 * Module có cấu hình 'contents' => N (vd tiktok) thêm các nút "1".."N", mỗi nút mở popover nội dung áp dụng phụ
 * content1..contentN, hoạt động giống hệt "ÁP DỤNG". Nút chỉ hiện khi nội dung tương ứng có chữ.
 * Tên nút đổi được bằng cấu hình 'content_labels' (vd posting: Tiktok, Facebook, Youtube).
 * Dùng cho cả lần vẽ trang đầu và REST get-info (khóa 'content') nên 2 nơi luôn khớp nhau.
 *
 * @var \HomeViet\Modules\Card_Module $m
 * @var array $data
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * In 1 nút mở popover nội dung (giữ nguyên markup nút "ÁP DỤNG" cũ).
 */
$hv_card_applied_button = function ( $text, $title, $raw ) use ( $m ) {
	$content = '<div class="copy-text">' . call_user_func( $m->arg( 'content_filter' ), $raw ) . '</div><div class="text-end mb-3"><a class="zalo-copy btn btn-sm btn-primary" href="#">Copy</a></div>';
	?>
	<button type="button" class="btn-shadow btn btn-sm btn-danger fw-bold me-1" data-bs-toggle="popover" data-bs-title="<?php echo esc_attr( $title ); ?>" data-bs-content="<?php echo esc_attr( $content ); ?>" data-bs-html="true" data-bs-sanitize="false"><?php echo esc_html( $text ); ?></button>
	<?php
};

// Tên nút lấy từ cấu hình 'content_labels' (vd posting: Tiktok, Facebook, Youtube), mặc định "ÁP DỤNG", "1".."N"
if ( '' !== $data['content'] ) {
	$hv_card_applied_button( $m->content_label( 0 ), $m->content_title( 0 ), $data['content'] );
}

// Nút "1".."N": cùng hàng, ngay sau "ÁP DỤNG" (bố cục chung mọi module: cuối assets/css/main.css)
$extra = [];
foreach ( $m->content_keys() as $n => $key ) {
	if ( isset( $data[ $key ] ) && '' !== $data[ $key ] ) {
		$extra[ $n ] = $data[ $key ];
	}
}
if ( $extra ) {
	?>
	<div class="applied-extra d-flex">
		<?php foreach ( $extra as $n => $raw ) {
			$hv_card_applied_button( $m->content_label( $n ), $m->content_title( $n ), $raw );
		} ?>
	</div>
	<?php
}
