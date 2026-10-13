<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

$shortcode = $this; // module hiện tại (Shortcode_Module::render)
/**
 * @var array $atts
 */
$mexterior_cats = get_terms(['taxonomy' => 'mexterior_cat','parent'=>0]);

if($mexterior_cats) {
?>
<div class="fw-shortcode-mexteriors">
	<div class="accordion">
		<?php
		foreach ($mexterior_cats as $key => $value) {
		?>
		<section class="accordion-item mb-3">
			<h2 class="accordion-header" id="accordion-header-<?=$value->term_id?>">
				<button class="accordion-button text-uppercase" type="button" data-bs-toggle="collapse" data-bs-target="#panels-<?=$key?>" aria-expanded="true" aria-controls="panels-<?=$key?>"><?=esc_html($value->name)?></button>
			</h2>
			<div id="panels-<?=$key?>" class="accordion-collapse collapse show">
				<div class="accordion-body">
					<div class="row items justify-content-center<?php if(!wp_is_mobile()) { ?> mexterior-sortable<?php } ?>">
					<?php
					$mexteriors = get_posts([
						'post_type' => 'mexterior',
						'posts_per_page' => -1,
						'post_status' => 'publish',
						'fields' => 'ids',
						'tax_query' => [
							'cat' => [
								'taxonomy' => 'mexterior_cat',
								'field' => 'id',
								'terms' => [$value->term_id]
							]
						],
						'orderby' => [
							'menu_order' => 'ASC',
							'date' => 'DESC',
							'ID' => 'DESC'
						]
					]);
					if($mexteriors) {
						foreach($mexteriors as $mexterior_id) {

							$mexterior_data = $shortcode->get_data($mexterior_id);
							?>
							<div class="col-lg-3 col-md-6 mexterior-item mexterior-item-<?=$mexterior_id?> mb-4" data-id="<?=$mexterior_id?>">
								<div class="mexterior mexterior-<?=$mexterior_id?> h-100 bg-black border border-dark position-relative pb-5">
									<div class="links text-uppercase">
										<div class="row g-0">
											<div class="col mexterior-web position-relative" data-bs-toggle="tooltip" data-bs-title="Link web">
											<?php
											if($mexterior_data['web']!='') {
												?>
												<a href="<?=esc_url($mexterior_data['web'])?>" class="w-100 d-flex justify-content-center align-items-center text-yellow" target="_blank">Web</a>
												<?php
											}
											?>
											</div>
											<div class="col mexterior-fb position-relative" data-bs-toggle="tooltip" data-bs-title="Link facebook">
											<?php
											if($mexterior_data['fb']!='') {
												?>
												<a href="<?=esc_url($mexterior_data['fb'])?>" class="w-100 d-flex justify-content-center align-items-center text-yellow" target="_blank">Face</a>
												<?php
											}
											?>
											</div>
											<div class="col mexterior-last_date position-relative" data-bs-toggle="tooltip" data-bs-title="Ngày save cũ nhất">
											<?php
											if($mexterior_data['last_date']!='') {
												$last_date = date('d/m/y', strtotime($mexterior_data['last_date']));
												?>
												<span class="w-100 d-flex justify-content-center align-items-center text-yellow"><?=esc_html($last_date)?></span>
												<?php
											}
											?>
											</div>
											<div class="col mexterior-end_date position-relative" data-bs-toggle="tooltip" data-bs-title="Ngày save mới nhất">
											<?php
											if($mexterior_data['end_date']!='') {
												$end_date = date('d/m/y', strtotime($mexterior_data['end_date']));
												?>
												<span class="w-100 d-flex justify-content-center align-items-center bg-yellow text-red fw-bold"><?=esc_html($end_date)?></span>
												<?php
											}
											?>
											</div>
										</div>
									</div>
									<div class="mexterior-thumbnail position-relative">
										<div class="thumbnail-image position-absolute w-100 h-100 start-0 top-0 border-bottom border-top border-dark">
											<?php
											if(has_post_thumbnail( $mexterior_id )) {
												echo get_the_post_thumbnail( $mexterior_id, 'full' );
											} else {
												?>
												<div class="thumbnail-title d-flex w-100 h-100 align-items-center text-center justify-content-center">
													<?=nl2br(esc_textarea(get_post_meta($mexterior_id, '_thumbnail_title', true)))?>
												</div>
												<?php
											}
											?>
										</div>
										<div class="position-absolute mexterior-links start-0 top-0 d-flex m-1">
											<?php
											if($mexterior_data['yt']!='') {
												?>
												<a href="<?=esc_url($mexterior_data['yt'])?>" class="btn btn-sm btn-primary fw-bold me-1" target="_blank">Youtube</a>
												<?php
											}

											if($mexterior_data['tt']!='') {
												?>
												<a href="<?=esc_url($mexterior_data['tt'])?>" class="btn btn-sm btn-primary fw-bold me-1" target="_blank">Tiktok</a>
												<?php
											}
											?>
										</div>
										<div class="position-absolute bottom-0 start-0 m-1 d-flex">
											<?php if($mexterior_data['pcpath']) { ?>
											<a class="btn btn-sm btn-primary btn-shadow fw-bold me-1" href="openfolder://open?path=<?=esc_attr($mexterior_data['pcpath'])?>" target="_blank">Thư mục</a>
											<?php } ?>
										</div>
										<div class="position-absolute bottom-0 end-0 m-1 d-flex">
											<?php if(current_user_can('edit_mexteriors')) { ?>
											<a href="<?php echo get_edit_post_link( $mexterior_id ); ?>" class="btn btn-sm btn-primary btn-shadow fw-bold ms-1" target="blank" title="Sửa chi tiết"><span class="dashicons dashicons-edit-page"></span></a>

											<button type="button" class="btn btn-sm btn-danger btn-shadow text-yellow fw-bold ms-1" data-bs-toggle="modal" data-bs-target="#edit-mexteriors" data-mexterior="<?=$mexterior_id?>" data-mexteriors-title="<?php echo esc_attr(get_the_title( $mexterior_id )); ?>"><span class="dashicons dashicons-edit" title="Sửa nhanh"></span></button>
											<?php } ?>
										</div>
									</div>
									<div class="mexterior-info text-center px-1">
										<div class="mexterior-title pt-3 mb-3 fs-5 text-green text-uppercase">
											<?php echo esc_html(get_the_title( $mexterior_id )); ?>
										</div>
									</div>

									<button type="button" class="arrange-item btn btn-sm btn-warning dashicons-before dashicons-arrow-up-alt position-absolute start-0 bottom-0 ms-1 mb-1" data-direction="start" data-id="<?=$mexterior_id?>" title="Đẩy lên đầu"></button>
									<button type="button" class="arrange-item btn btn-sm btn-warning dashicons-before dashicons-arrow-down-alt position-absolute end-0 bottom-0 me-1 mb-1" data-direction="end" data-id="<?=$mexterior_id?>" title="Đẩy xuống cuối"></button>
								</div>
							</div>
					<?php }
					}
					?>
					</div>
				</div>
			</div>
		</section>
		<?php
		}
		?>
	</div>
</div>
<?php
}
