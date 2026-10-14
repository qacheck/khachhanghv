<?php
/**
 * Lưới thẻ: accordion theo danh mục, mỗi danh mục 1 hàng thẻ.
 *
 * @var \HomeViet\Modules\Card_Module $m
 * @var array $groups [ ['key'=>int, 'cat'=>WP_Term, 'ids'=>int[]], ... ]
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$s = $m->slug();
?>
<div class="fw-shortcode-<?php echo esc_attr( $s ); ?>s">
	<div class="accordion">
		<?php foreach ( $groups as $group ) {
			$key = $group['key'];
			$cat = $group['cat'];
			?>
			<section class="accordion-item mb-3">
				<h2 class="accordion-header" id="accordion-header-<?php echo (int) $cat->term_id; ?>">
					<button class="accordion-button text-uppercase" type="button" data-bs-toggle="collapse" data-bs-target="#panels-<?php echo (int) $key; ?>" aria-expanded="true" aria-controls="panels-<?php echo (int) $key; ?>"><?php echo esc_html( $cat->name ); ?></button>
				</h2>
				<div id="panels-<?php echo (int) $key; ?>" class="accordion-collapse collapse show">
					<div class="accordion-body">
						<div class="row items justify-content-center<?php if ( ! wp_is_mobile() ) { ?> <?php echo esc_attr( $s ); ?>-sortable<?php } ?>">
						<?php
						foreach ( $group['ids'] as $id ) {
							echo $m->view( 'item', [ 'id' => $id ] ); // phpcs:ignore WordPress.Security.EscapeOutput
						}
						?>
						</div>
					</div>
				</div>
			</section>
		<?php } ?>
	</div>
</div>
