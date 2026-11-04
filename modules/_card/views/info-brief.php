<?php
/**
 * Phần thông tin dưới ảnh thẻ - kiểu "brief" (nhóm facebook, google, tiktok, website, zalo, idea, collection, posting, notion, supervision, ts24k):
 * tiêu đề, số điện thoại (chữ + nút Zalo), ghi chú, file, "Link dữ liệu".
 * Dùng cho cả lần vẽ trang đầu và REST get-info nên 2 nơi luôn khớp nhau (bản cũ chép 2 lần, lệch nhau mt-2/mb-2).
 * Quy ước màu: vàng/xanh = mặc định do admin nhập, đỏ = dữ liệu áp dụng.
 *
 * @var \HomeViet\Modules\Card_Module $m
 * @var int   $id
 * @var array $default
 * @var array $data
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$s = $m->slug();

// [nguồn dữ liệu, class chữ, class nút file, danh sách file] - mặc định trước, áp dụng sau
$sources = [
	[ $default, 'text-yellow', 'btn-primary', $m->default_files( $default ) ],
	[ $data, 'text-red', 'btn-danger', $m->data_files( $data ) ],
];
?>
<div class="<?php echo esc_attr( $s ); ?>-title pt-3 mb-2 fs-5 text-green text-uppercase">
	<?php echo esc_html( get_the_title( $id ) ); ?>
</div>

<?php foreach ( $sources as $src ) {
	if ( $src[0]['phone'] ) {
		$phone_number = sanitize_phone_number( $src[0]['phone'] ); ?>
<div class="<?php echo esc_attr( $s ); ?>-phone mb-1 d-flex justify-content-center align-items-center flex-wrap">
	<span class="<?php echo esc_attr( $src[1] ); ?> fw-bold"><?php echo esc_html( $src[0]['phone'] ); ?></span>
	<?php if ( '' !== $phone_number ) { ?>
	<a href="<?php echo esc_url( zalo_chat_url( $phone_number ) ); ?>" class="btn btn-sm btn-warning ms-2" target="_blank">Zalo</a>
	<?php } ?>
</div>
	<?php }
} ?>

<?php foreach ( $sources as $src ) {
	if ( $src[0]['note'] ) { ?>
<div class="<?php echo esc_attr( $s ); ?>-note mt-2">
	<div class="<?php echo esc_attr( $src[1] ); ?> fw-bold"><?php echo esc_html( $src[0]['note'] ); ?></div>
</div>
	<?php }
} ?>

<?php foreach ( $sources as $src ) {
	if ( $src[3] ) { ?>
<div class="d-flex flex-wrap justify-content-center <?php echo esc_attr( $s ); ?>-files mt-2">
	<?php foreach ( $src[3] as $n => $attachment_id ) { ?>
	<a class="btn btn-sm <?php echo esc_attr( $src[2] ); ?> my-1 mx-1" href="<?php echo esc_url( wp_get_attachment_url( $attachment_id ) ); ?>" target="_blank">File <?php echo esc_html( $n ); ?></a>
	<?php } ?>
</div>
	<?php }
} ?>

<div class="d-flex flex-wrap justify-content-center <?php echo esc_attr( $s ); ?>-urls mt-2">
	<?php if ( in_array( 'url', (array) $m->arg( 'urls' ), true ) && ! empty( $data['url'] ) ) { // module không có ô link (urls => []) thì không hiện ?>
	<a class="btn btn-sm btn-danger my-1 mx-1" href="<?php echo esc_url( $data['url'] ); ?>" target="_blank">Link dữ liệu</a>
	<?php } ?>
</div>
