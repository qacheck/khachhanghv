<?php
/**
 * Nút "ÁP DỤNG" mở popover nội dung áp dụng (dữ liệu nhập nhanh).
 * Module có cấu hình 'contents' => N (vd tiktok) thêm các nút "1".."N", mỗi nút mở popover nội dung áp dụng phụ
 * content1..contentN, hoạt động giống hệt "ÁP DỤNG". Nút chỉ hiện khi nội dung tương ứng có chữ.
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

if ( '' !== $data['content'] ) {
	$hv_card_applied_button( 'ÁP DỤNG', 'Nội dung áp dụng', $data['content'] );
}

// Nút "1".."N": hàng riêng dưới "ÁP DỤNG" (thẻ hẹp ~300px, để cùng hàng sẽ đè lên nút Zalo góc phải)
$extra = [];
foreach ( $m->content_keys() as $n => $key ) {
	if ( isset( $data[ $key ] ) && '' !== $data[ $key ] ) {
		$extra[ $n ] = $data[ $key ];
	}
}
if ( $extra ) {
	?>
	<div class="applied-extra d-flex mt-1">
		<?php foreach ( $extra as $n => $raw ) {
			$hv_card_applied_button( (string) $n, 'Nội dung áp dụng ' . $n, $raw );
		} ?>
	</div>
	<?php
}
