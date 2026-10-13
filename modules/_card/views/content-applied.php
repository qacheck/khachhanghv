<?php
/**
 * Nút "ÁP DỤNG" mở popover nội dung áp dụng (dữ liệu nhập nhanh).
 *
 * @var \HomeViet\Modules\Card_Module $m
 * @var array $data
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
if ( '' !== $data['content'] ) {
	$content = '<div class="copy-text">' . call_user_func( $m->arg( 'content_filter' ), $data['content'] ) . '</div><div class="text-end mb-3"><a class="zalo-copy btn btn-sm btn-primary" href="#">Copy</a></div>';
	?>
	<button type="button" class="btn-shadow btn btn-sm btn-danger fw-bold me-1" data-bs-toggle="popover" data-bs-title="Nội dung áp dụng" data-bs-content="<?php echo esc_attr( $content ); ?>" data-bs-html="true" data-bs-sanitize="false">ÁP DỤNG</button>
	<?php
}
