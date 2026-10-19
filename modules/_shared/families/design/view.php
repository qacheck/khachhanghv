<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}
/**
 * View chung của nhóm design (Quy cách hồ sơ, Chuyên gia...). Slug lấy từ $this->slug.
 * Phần nút ÁP DỤNG, mốc ngày và thông tin dưới ảnh vẽ bằng hàm của lớp để REST get-info vẽ lại y hệt.
 *
 * @var HV_Design_Family_Module $this
 * @var array $atts
 */
$shortcode = $this; // module hiện tại (View_Module::render)
$s = $this->slug;

$item_cats = get_terms(['taxonomy' => ($s . '_cat'),'parent'=>0]);

if($item_cats && ! is_wp_error($item_cats)) {
?>
<div class="fw-shortcode-<?=$s?>s">
	<div class="accordion">
		<?php
		foreach ($item_cats as $key => $value) {
			$items = get_posts([
				'post_type' => $s,
				'posts_per_page' => -1,
				'post_status' => 'publish',
				'fields' => 'ids',
				'tax_query' => [
					'cat' => [
						'taxonomy' => ($s . '_cat'),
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
			if($items) {
			?>
			<section class="accordion-item mb-3">
				<h2 class="accordion-header" id="accordion-header-<?=$value->term_id?>">
					<button class="accordion-button text-uppercase" type="button" data-bs-toggle="collapse" data-bs-target="#panels-<?=$key?>" aria-expanded="true" aria-controls="panels-<?=$key?>"><?=esc_html($value->name)?></button>
				</h2>
				<div id="panels-<?=$key?>" class="accordion-collapse collapse show">
					<div class="accordion-body">
						<div class="row items justify-content-center<?php if(!wp_is_mobile()) { ?> <?=$s?>-sortable<?php } ?>">
						<?php
						foreach($items as $item_id) {
							$default = $shortcode->get_default_data($item_id);

							$item_data = $shortcode->get_data($item_id);

							$item_removed = get_post_meta( $item_id, '_' . $s . '_removed', true );
							$item_hide = get_post_meta( $item_id, '_' . $s . '_hide', true );
							$item_title = get_the_title( $item_id );

							$item_class = '';

							if($item_hide=='no') {
								$item_class .= ' active';
							}

							if($item_removed=='yes') {
								$item_class .= ' removed';
							}

							?>
							<div class="col-lg-3 col-md-6 <?=$s?>-item <?=$s?>-item-<?=$item_id?> mb-4<?=$item_class?>" data-id="<?=$item_id?>">
								<div class="<?=$s?> <?=$s?>-<?=$item_id?> h-100 bg-black border border-dark position-relative pb-5">
									<div class="row g-0 progressing-bar <?=$s?>-progress text-center text-yellow">
										<?php for ( $n = 1; $n <= 4; $n++ ) { ?>
										<div class="col <?=$s?>-proc<?=$n?>"><?php echo $shortcode->proc_html( $item_data, $n ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
										<?php } ?>
									</div>
									<div class="<?=$s?>-thumbnail position-relative">
										<div class="<?=$s?>-control position-absolute top-0 start-0 p-1 z-3 d-flex">
											<div class="<?=$s?>-default-content">
											<?php
											if($default['content']!='') {
												$default_content = '<div class="copy-text">'.wp_format_content($default['content']).'</div><div class="text-end mb-3">';

												if(isset($default['content_voice']['attachment_id'])) {
													$default_content .= '<div class="require-content-voice d-flex">'.wp_audio_shortcode(['src'=>$default['content_voice']['url'], 'preload'  => 'none', 'class'=>'wp-audio-shortcode', 'style'=>'width: 300px;']);

													$default_content .= '<a href="'.admin_url("admin-ajax.php").'?action=force_download_attachment&id='.$default['content_voice']['attachment_id'].'" download class="audio-download d-flex align-items-center px-2 text-white"><span class="dashicons dashicons-download" target="_blank"></span></a></div>';
												}

												$default_content .= '<a class="zalo-copy btn btn-sm btn-primary" href="#">Copy</a></div>';
												?>
												<button type="button" class="btn-shadow btn btn-sm btn-primary fw-bold me-1" data-bs-toggle="popover"<?php echo (isset($default['content_voice']['attachment_id']))?' data-bs-custom-class="popover-has-voice"':''?> data-bs-title="Nội dung yêu cầu" data-bs-content="<?=esc_attr($default_content)?>" data-bs-html="true" data-bs-sanitize="false">Đề bài</button>
												<?php
											}
											?>
											</div>
											<div class="<?=$s?>-content"><?php echo $shortcode->content_button_html( $item_data ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
										</div>

										<div class="thumbnail-image position-absolute w-100 h-100 start-0 top-0 border-bottom border-top border-dark">
											<?php
											if(has_post_thumbnail( $item_id )) {
												echo get_the_post_thumbnail( $item_id, 'full' );
											} else {
												?>
												<div class="thumbnail-title d-flex w-100 h-100 align-items-center text-center justify-content-center">
													<?=nl2br(esc_textarea(get_post_meta($item_id, '_thumbnail_title', true)))?>
												</div>
												<?php
											}
											?>
										</div>

										<div class="<?=$s?>-control position-absolute bottom-0 end-0 m-1 d-flex">
											<?php if($shortcode->can_edit()) { ?>

											<button class="btn-shadow <?=$s?>-toggle btn btn-sm btn-danger text-yellow ms-1" type="button" data-<?=$s?>="<?=$item_id?>" data-<?=$s?>-title="<?php echo esc_attr($item_title); ?>" data-bs-toggle="tooltip" data-bs-custom-class="violet-tooltip" title="<?php echo ($item_removed!='yes')?'Loại bỏ':'Sử dụng'; ?>"></button>

											<button class="btn-shadow <?=$s?>-hide btn btn-sm btn-danger text-yellow ms-1" type="button" data-<?=$s?>="<?=$item_id?>" data-<?=$s?>-title="<?php echo esc_attr($item_title); ?>" data-bs-toggle="tooltip" data-bs-custom-class="violet-tooltip" title="<?php echo ($item_hide=='no')?'Ẩn':'Hiện'; ?>"></button>

											<a href="<?php echo esc_url(get_edit_post_link( $item_id )); ?>" class="btn btn-sm btn-primary btn-shadow fw-bold ms-1" target="blank" title="Sửa chi tiết"><span class="dashicons dashicons-edit-page"></span></a>

											<button type="button" class="btn btn-sm btn-danger btn-shadow text-yellow fw-bold ms-1" data-bs-toggle="modal" data-bs-target="#edit-<?=$s?>s" data-<?=$s?>="<?=$item_id?>" data-<?=$s?>s-title="<?php echo esc_attr($item_title); ?>"><span class="dashicons dashicons-edit" title="Sửa nhanh"></span></button>
											<?php } ?>
										</div>

										<div class="<?=$s?>-control position-absolute top-0 end-0 p-1 d-flex">
										<?php if($default['zalo']) { ?>
											<a class="btn btn-sm btn-primary btn-shadow fw-bold ms-1" href="<?=esc_url($default['zalo'])?>" target="_blank">Zalo</a>
										<?php } ?>
										</div>

										<div class="<?=$s?>-control position-absolute start-0 bottom-0 p-1 z-3 d-flex">
											<?php if($default['estimate_link']) { ?>
											<a class="btn btn-sm btn-primary btn-shadow fw-bold me-1" href="<?=esc_url($default['estimate_link'])?>" target="_blank">Gốc</a>
											<?php } ?>
											<?php if($default['pcpath']) { ?>
											<a class="btn btn-sm btn-primary btn-shadow fw-bold me-1" href="openfolder://open?path=<?=esc_attr($default['pcpath'])?>" target="_blank">Thư mục</a>
											<?php } ?>
										</div>
									</div>
									<div class="<?=$s?>-info text-center px-1 pb-3"><?php echo $shortcode->info_html( $item_id, $default, $item_data, true ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>

									<button type="button" class="arrange-item btn btn-sm btn-warning dashicons-before dashicons-arrow-up-alt position-absolute start-0 bottom-0 ms-1 mb-1" data-direction="start" data-id="<?=$item_id?>" title="Đẩy lên đầu"></button>
									<button type="button" class="arrange-item btn btn-sm btn-warning dashicons-before dashicons-arrow-down-alt position-absolute end-0 bottom-0 me-1 mb-1" data-direction="end" data-id="<?=$item_id?>" title="Đẩy xuống cuối"></button>
								</div>
							</div>
							<?php
						}
						?>
						</div>
					</div>
				</div>
			</section>
			<?php
			}
		}
		?>
	</div>
</div>
<?php
}
