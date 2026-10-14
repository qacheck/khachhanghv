<?php
/**
 * Phần thông tin dưới ảnh thẻ: tiêu đề, điện thoại, ghi chú, link, file.
 * Dùng cho cả lần vẽ trang đầu tiên và REST get-info (cập nhật thẻ sau khi sửa nhanh),
 * nên 2 nơi luôn khớp nhau (bản cũ chép 2 lần).
 * Quy ước màu: xanh (primary/yellow) = mặc định do admin nhập, đỏ (danger/red) = dữ liệu áp dụng.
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

// [nguồn dữ liệu, class nút] theo thứ tự hiển thị: mặc định trước, áp dụng sau
$sources = [
	[ $default, 'btn-primary', 'text-yellow', $m->default_files( $default ) ],
	[ $data, 'btn-danger', 'text-red', $m->data_files( $data ) ],
];
?>
<div class="<?php echo esc_attr( $s ); ?>-title pt-3 mb-2 fs-5 text-green text-uppercase">
	<?php echo esc_html( get_the_title( $id ) ); ?>
</div>

<?php foreach ( $sources as $src ) {
	if ( $src[0]['phone'] ) {
		$phone_number = sanitize_phone_number( $src[0]['phone'] ); ?>
<div class="<?php echo esc_attr( $s ); ?>-phone mt-2 d-flex justify-content-center">
	<?php if ( '' !== $phone_number ) { ?>
	<div class="btn-group btn-group-sm m-1">
		<span class="btn <?php echo esc_attr( $src[1] ); ?> user-select active"><?php echo esc_html( $src[0]['phone'] ); ?></span>
		<a class="btn btn-warning d-flex align-items-center" href="<?php echo esc_url( zalo_chat_url( $phone_number ) ); ?>" target="_blank">Zalo</a>
	</div>
	<?php } ?>
</div>
	<?php }
} ?>

<?php foreach ( $sources as $src ) {
	if ( $src[0]['note'] ) { ?>
<div class="<?php echo esc_attr( $s ); ?>-note mt-2 d-flex justify-content-center">
	<div class="<?php echo esc_attr( $src[2] ); ?>">
		<?php echo esc_html( $src[0]['note'] ); ?>
	</div>
</div>
	<?php }
} ?>

<?php foreach ( $sources as $src ) {
	$urls = array_filter( wp_array_slice_assoc( $src[0], $m->arg( 'urls' ) ) );
	if ( $urls ) { ?>
<div class="d-flex flex-wrap justify-content-center <?php echo esc_attr( $s ); ?>-urls mt-2">
	<?php foreach ( $urls as $key => $url ) { ?>
	<a class="btn btn-sm <?php echo esc_attr( $src[1] ); ?> my-1 mx-1" href="<?php echo esc_url( $url ); ?>" target="_blank">Link <?php echo esc_html( substr( $key, 3 ) ); ?></a>
	<?php } ?>
</div>
	<?php }
} ?>

<?php foreach ( $sources as $src ) {
	if ( $src[3] ) { ?>
<div class="d-flex flex-wrap justify-content-center <?php echo esc_attr( $s ); ?>-files mt-2">
	<?php foreach ( $src[3] as $n => $attachment_id ) { ?>
	<a class="btn btn-sm <?php echo esc_attr( $src[1] ); ?> my-1 mx-1" href="<?php echo esc_url( wp_get_attachment_url( $attachment_id ) ); ?>" target="_blank">File <?php echo esc_html( $n ); ?></a>
	<?php } ?>
</div>
	<?php }
}
