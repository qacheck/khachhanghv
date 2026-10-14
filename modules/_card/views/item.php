<?php
/**
 * Một thẻ trong lưới.
 *
 * @var \HomeViet\Modules\Card_Module $m
 * @var int $id
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$s       = $m->slug();
$default = $m->get_default_data( $id );
$data    = $m->get_data( $id );
$removed = $m->is_removed( $id );
$active  = $m->is_active( $id );
$title   = get_the_title( $id );

$item_class = ( $active ? ' active' : '' ) . ( $removed ? ' removed' : '' );
?>
<div class="col-lg-3 col-md-6 <?php echo esc_attr( $s ); ?>-item <?php echo esc_attr( $s ); ?>-item-<?php echo (int) $id; ?> mb-4<?php echo esc_attr( $item_class ); ?>" data-id="<?php echo (int) $id; ?>">
	<div class="<?php echo esc_attr( $s ); ?> <?php echo esc_attr( $s ); ?>-<?php echo (int) $id; ?> h-100 bg-black border border-dark position-relative pb-5">
		<div class="row g-0 progressing-bar <?php echo esc_attr( $s ); ?>-progress text-center text-yellow">
			<?php foreach ( $m->proc_numbers() as $n ) { ?>
			<div class="col <?php echo esc_attr( $s ); ?>-proc<?php echo (int) $n; ?>">
				<?php echo $m->view( 'proc', [ 'n' => $n, 'data' => $data ] ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			</div>
			<?php } ?>
		</div>
		<div class="<?php echo esc_attr( $s ); ?>-thumbnail position-relative">
			<div class="<?php echo esc_attr( $s ); ?>-control position-absolute top-0 start-0 p-1 z-3 d-flex">
				<div class="<?php echo esc_attr( $s ); ?>-default-content">
					<?php echo $m->view( 'content-default', [ 'default' => $default ] ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				</div>
				<div class="<?php echo esc_attr( $s ); ?>-content">
					<?php echo $m->view( 'content-applied', [ 'data' => $data ] ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				</div>
			</div>

			<div class="thumbnail-image position-absolute w-100 h-100 start-0 top-0 border-bottom border-top border-dark">
				<?php if ( has_post_thumbnail( $id ) ) {
					echo get_the_post_thumbnail( $id, 'full' );
				} else { ?>
				<div class="thumbnail-title d-flex w-100 h-100 align-items-center text-center justify-content-center">
					<?php echo nl2br( esc_textarea( get_post_meta( $id, '_thumbnail_title', true ) ) ); ?>
				</div>
				<?php } ?>
			</div>

			<div class="<?php echo esc_attr( $s ); ?>-control position-absolute bottom-0 end-0 m-1 d-flex">
				<?php if ( $m->can_edit() ) { ?>
				<button class="btn-shadow <?php echo esc_attr( $s ); ?>-toggle btn btn-sm btn-danger text-yellow ms-1" type="button" data-<?php echo esc_attr( $s ); ?>="<?php echo (int) $id; ?>" data-<?php echo esc_attr( $s ); ?>-title="<?php echo esc_attr( $title ); ?>" data-bs-toggle="tooltip" data-bs-custom-class="violet-tooltip" title="<?php echo $removed ? 'Sử dụng' : 'Loại bỏ'; ?>"></button>

				<button class="btn-shadow <?php echo esc_attr( $s ); ?>-hide btn btn-sm btn-danger text-yellow ms-1" type="button" data-<?php echo esc_attr( $s ); ?>="<?php echo (int) $id; ?>" data-<?php echo esc_attr( $s ); ?>-title="<?php echo esc_attr( $title ); ?>" data-bs-toggle="tooltip" data-bs-custom-class="violet-tooltip" title="<?php echo $active ? 'Ẩn' : 'Hiện'; ?>"></button>

				<a href="<?php echo esc_url( get_edit_post_link( $id ) ); ?>" class="btn btn-sm btn-primary btn-shadow fw-bold ms-1" target="blank" title="Sửa chi tiết"><span class="dashicons dashicons-edit-page"></span></a>

				<button type="button" class="btn btn-sm btn-danger btn-shadow text-yellow fw-bold ms-1" data-bs-toggle="modal" data-bs-target="#edit-<?php echo esc_attr( $s ); ?>s" data-<?php echo esc_attr( $s ); ?>="<?php echo (int) $id; ?>" data-<?php echo esc_attr( $s ); ?>s-title="<?php echo esc_attr( $title ); ?>"><span class="dashicons dashicons-edit" title="Sửa nhanh"></span></button>
				<?php } ?>
			</div>

			<div class="<?php echo esc_attr( $s ); ?>-control zalo-link position-absolute top-0 end-0 p-1 d-flex">
				<?php echo $m->view( 'zalo', [ 'default' => $default, 'data' => $data ] ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			</div>

			<div class="<?php echo esc_attr( $s ); ?>-control position-absolute start-0 bottom-0 p-1 z-3 d-flex">
				<?php if ( $default['url'] ) { ?>
				<a class="btn btn-sm btn-primary btn-shadow fw-bold me-1" href="<?php echo esc_url( $default['url'] ); ?>" target="_blank">Gốc</a>
				<?php } ?>
				<?php if ( $default['pcpath'] ) { ?>
				<a class="btn btn-sm btn-primary btn-shadow fw-bold me-1" href="openfolder://open?path=<?php echo esc_attr( $default['pcpath'] ); ?>" target="_blank">Thư mục</a>
				<?php } ?>
			</div>
		</div>
		<div class="<?php echo esc_attr( $s ); ?>-info text-center px-1 pb-3">
			<?php echo $m->view( $m->arg( 'info_view' ), [ 'id' => $id, 'default' => $default, 'data' => $data ] ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		</div>

		<button type="button" class="arrange-item btn btn-sm btn-warning dashicons-before dashicons-arrow-up-alt position-absolute start-0 bottom-0 ms-1 mb-1" data-direction="start" data-id="<?php echo (int) $id; ?>" title="Đẩy lên đầu"></button>
		<button type="button" class="arrange-item btn btn-sm btn-warning dashicons-before dashicons-arrow-down-alt position-absolute end-0 bottom-0 me-1 mb-1" data-direction="end" data-id="<?php echo (int) $id; ?>" title="Đẩy xuống cuối"></button>
	</div>
</div>
