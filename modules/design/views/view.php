<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}
$shortcode = $this; // module hiện tại (Shortcode_Module::render)

/**
 * @var array $atts
 */
$design_cats = get_terms(['taxonomy' => 'design_cat','parent'=>0]);

if($design_cats) {
?>
<div class="fw-shortcode-designs">
	<div class="accordion">
		<?php
		foreach ($design_cats as $key => $value) {
			$designs = get_posts([
				'post_type' => 'design',
				'posts_per_page' => -1,
				'post_status' => 'publish',
				'fields' => 'ids',
				'tax_query' => [
					'cat' => [
						'taxonomy' => 'design_cat',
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
			if($designs) {
			?>
			<section class="accordion-item mb-3">
				<h2 class="accordion-header" id="accordion-header-<?=$value->term_id?>">
					<button class="accordion-button text-uppercase" type="button" data-bs-toggle="collapse" data-bs-target="#panels-<?=$key?>" aria-expanded="true" aria-controls="panels-<?=$key?>"><?=esc_html($value->name)?></button>
				</h2>
				<div id="panels-<?=$key?>" class="accordion-collapse collapse show">
					<div class="accordion-body">
						<div class="row items justify-content-center<?php if(!wp_is_mobile()) { ?> design-sortable<?php } ?>">
						<?php
						foreach($designs as $design_id) {
							$default = $shortcode->get_default_data($design_id);

							$design_data = $shortcode->get_data($design_id);

							$design_removed = get_post_meta( $design_id, '_design_removed', true );
							$design_hide = get_post_meta( $design_id, '_design_hide', true );

							$item_class = '';

							if($design_hide=='no') {
								$item_class .= ' active';
							}

							if($design_removed=='yes') {
								$item_class .= ' removed';
							}
							
							?>
							<div class="col-lg-3 col-md-6 design-item design-item-<?=$design_id?> mb-4<?=$item_class?>" data-id="<?=$design_id?>">
								<div class="design design-<?=$design_id?> h-100 bg-black border border-dark position-relative pb-5">
									<div class="row g-0 progressing-bar design-progress text-center text-yellow">
										<div class="col design-proc1">
										<?php
										if($design_data['proc1']!='') {
											?>
											<div class="bg-danger" title="<?=esc_attr($design_data['proc1_label'])?>">
												<?php echo esc_html(date('d/m', strtotime($design_data['proc1']))); ?>
											</div>
											<?php
										}
										?>
										</div>
										<div class="col design-proc2">
											<?php
											if($design_data['proc2']!='') {
												?>
												<div class="bg-danger" title="<?=esc_attr($design_data['proc2_label'])?>">
													<?php echo esc_html(date('d/m', strtotime($design_data['proc2']))); ?>
												</div>
												<?php
											}
											?>
										</div>
										<div class="col design-proc3">
											<?php
											if($design_data['proc3']!='') {
												?>
												<div class="bg-danger" title="<?=esc_attr($design_data['proc3_label'])?>">
													<?php echo esc_html(date('d/m', strtotime($design_data['proc3']))); ?>
												</div>
												<?php
											}
											?>
										</div>
										<div class="col design-proc4">
											<?php
											if($design_data['proc4']!='') {
												?>
												<div class="bg-danger" title="<?=esc_attr($design_data['proc4_label'])?>">
													<?php echo esc_html(date('d/m', strtotime($design_data['proc4']))); ?>
												</div>
												<?php
											}
											?>
										</div>	
									</div>
									<div class="design-thumbnail position-relative">
										<div class="design-control position-absolute top-0 start-0 p-1 z-3 d-flex">
											<div class="design-default-content">
											<?php
											if($default['content']!='') {
												$design_content = '<div class="copy-text">'.wp_format_content($default['content']).'</div><div class="text-end mb-3">';

												if(isset($default['content_voice']['attachment_id'])) {
													$design_content .= '<div class="require-content-voice d-flex">'.wp_audio_shortcode(['src'=>$default['content_voice']['url'], 'preload'  => 'none', 'class'=>'wp-audio-shortcode', 'style'=>'width: 300px;']);

													$design_content .= '<a href="'.admin_url("admin-ajax.php").'?action=force_download_attachment&id='.$default['content_voice']['attachment_id'].'" download class="audio-download d-flex align-items-center px-2 text-white"><span class="dashicons dashicons-download" target="_blank"></span></a></div>';
												}

												$design_content .= '<a class="zalo-copy btn btn-sm btn-primary" href="#">Copy</a></div>';
												?>
												<button type="button" class="btn-shadow btn btn-sm btn-primary fw-bold me-1" data-bs-toggle="popover"<?php echo (isset($default['content_voice']['attachment_id']))?' data-bs-custom-class="popover-has-voice"':''?> data-bs-title="Nội dung yêu cầu" data-bs-content="<?=esc_attr($design_content)?>" data-bs-html="true" data-bs-sanitize="false">Đề bài</button>
												<?php
											}
											?>
											</div>
											<div class="design-content">
											<?php
											if($design_data['content']!='') {
												$content = '<div class="copy-text">'.wp_format_content($design_data['content']).'</div><div class="text-end mb-3"><a class="zalo-copy btn btn-sm btn-primary" href="#">Copy</a></div>';
												?>
												<button type="button" class="btn-shadow btn btn-sm btn-danger fw-bold me-1" data-bs-toggle="popover" data-bs-title="Nội dung áp dụng" data-bs-content="<?=esc_attr($content)?>" data-bs-html="true" data-bs-sanitize="false">ÁP DỤNG</button>
												<?php
											}
											?>
											</div>
										</div>

										<div class="thumbnail-image position-absolute w-100 h-100 start-0 top-0 border-bottom border-top border-dark">
											<?php
											if(has_post_thumbnail( $design_id )) {
												echo get_the_post_thumbnail( $design_id, 'full' );
											} else {
												?>
												<div class="thumbnail-title d-flex w-100 h-100 align-items-center text-center justify-content-center">
													<?=nl2br(esc_textarea(get_post_meta($design_id, '_thumbnail_title', true)))?>
												</div>
												<?php
											}
											?>
										</div>

										<div class="design-control position-absolute bottom-0 end-0 m-1 d-flex">
											<?php if(current_user_can('edit_designs')) { ?>

											<button class="btn-shadow design-toggle btn btn-sm btn-danger text-yellow ms-1" type="button" data-design="<?=$design_id?>" data-design-title="<?php echo esc_attr(get_the_title( $design_id )); ?>" data-bs-toggle="tooltip" data-bs-custom-class="violet-tooltip" title="<?php echo ($design_removed!='yes')?'Loại bỏ':'Sử dụng'; ?>"></button>

											<button class="btn-shadow design-hide btn btn-sm btn-danger text-yellow ms-1" type="button" data-design="<?=$design_id?>" data-design-title="<?php echo esc_attr(get_the_title( $design_id )); ?>" data-bs-toggle="tooltip" data-bs-custom-class="violet-tooltip" title="<?php echo ($design_hide=='no')?'Ẩn':'Hiện'; ?>"></button>

											<a href="<?php echo get_edit_post_link( $design_id ); ?>" class="btn btn-sm btn-primary btn-shadow fw-bold ms-1" target="blank" title="Sửa chi tiết"><span class="dashicons dashicons-edit-page"></span></a>

											<button type="button" class="btn btn-sm btn-danger btn-shadow text-yellow fw-bold ms-1" data-bs-toggle="modal" data-bs-target="#edit-designs" data-design="<?=$design_id?>" data-designs-title="<?php echo esc_attr(get_the_title( $design_id )); ?>"><span class="dashicons dashicons-edit" title="Sửa nhanh"></span></button>
											<?php } ?>
										</div>

										<div class="design-control position-absolute top-0 end-0 p-1 d-flex">
										<?php if($default['zalo']) { ?>
											<a class="btn btn-sm btn-primary btn-shadow fw-bold ms-1" href="<?=esc_url($default['zalo'])?>" target="_blank">Zalo</a>
										<?php } ?>
										</div>

										<div class="design-control position-absolute start-0 bottom-0 p-1 z-3 d-flex">
											<?php if($default['estimate_link']) { ?>
											<a class="btn btn-sm btn-primary btn-shadow fw-bold me-1" href="<?=esc_url($default['estimate_link'])?>" target="_blank">Gốc</a>
											<?php } ?>
											<?php if($default['pcpath']) { ?>
											<a class="btn btn-sm btn-primary btn-shadow fw-bold me-1" href="openfolder://open?path=<?=esc_attr($default['pcpath'])?>" target="_blank">Thư mục</a>
											<?php } ?>
										</div>
									</div>
									<div class="design-info text-center px-1 pb-3">
										<?php
										if($default['stage_options']) {
											?>
											<div class="design-state-options mt-3 d-flex justify-content-center align-items-center flex-wrap">
											<?php
											foreach ($default['stage_options'] as $op) {
												if($op['images']) {
												?>
												<div class="m-1 pswp-gallery">
													<?php
													foreach ($op['images'] as $key => $value) {
														$src_full = wp_get_attachment_image_src( $value['attachment_id'], 'full' );
														if($key==0) {
														?>
														<a class="btn btn-sm btn-primary" href="<?=esc_url($src_full[0])?>" data-pswp-width="<?=$src_full[1]?>" data-pswp-height="<?=$src_full[2]?>"><?=esc_html($op['name'])?></a>
														<?php
														} else {
														?>
														<a class="d-none" href="<?=esc_url($src_full[0])?>" data-pswp-width="<?=$src_full[1]?>" data-pswp-height="<?=$src_full[2]?>"></a>
														<?php	
														}
													}
													?>		
												</div>
												<?php
												}
											}
											?>	
											</div>
											<?php
										}
										?>

										<div class="design-title pt-3 mb-2 fs-5 text-green text-uppercase">
											<?php echo esc_html(get_the_title( $design_id )); ?>
										</div>
										
										<?php

										if($default['phone']) {
											$phone_number = sanitize_phone_number($default['phone']);
											?>
											<div class="design-phone mb-1 d-flex justify-content-center align-items-center">
												<div class="btn-group btn-group-sm m-1">
													<span class="btn btn-primary user-select"><?=esc_html($default['phone'])?></span>
													<?php if($phone_number!='') { ?>
													<a class="btn btn-warning d-flex align-items-center" href="<?=esc_url(zalo_chat_url($phone_number))?>" target="_blank">Zalo</a>
													<?php } ?>
												</div>
											</div>
											<?php
										}

										if($design_data['zalo1']!='' || $design_data['zalo2']!='' || $design_data['zalo3']!='' || $design_data['zalo4']!='' || $design_data['zalo5']!='') {
										?>
										<div class="d-flex flex-wrap justify-content-center advisory-zalos mb-2">
											<?php
											if($design_data['zalo1']) {
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($design_data['zalo1'])?>" target="_blank">Zalo 1</a>
												<?php
											}

											if($design_data['zalo2']) {
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($design_data['zalo2'])?>" target="_blank">Zalo 2</a>
												<?php
											}

											if($design_data['zalo3']) {
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($design_data['zalo3'])?>" target="_blank">Zalo 3</a>
												<?php
											}

											if($design_data['zalo4']) {
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($design_data['zalo4'])?>" target="_blank">Zalo 4</a>
												<?php
											}

											if($design_data['zalo5']) {
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($design_data['zalo5'])?>" target="_blank">Zalo 5</a>
												<?php
											}
											?>
										</div>
										<?php
										}
										if($design_data['url1']!='' || $design_data['url2']!='' || $design_data['url3']!='' || $design_data['url4']!='' || $design_data['url5']!='' || $design_data['url6']!='' || $design_data['url7']!='' || $design_data['url8']!='' || $design_data['url9']!='' || $design_data['url10']!='') {
										?>
										<div class="d-flex flex-wrap justify-content-center advisory-urls mb-2">
											<?php
											if($design_data['url1']) {
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($design_data['url1'])?>" target="_blank">Link 1</a>
												<?php
											}

											if($design_data['url2']) {
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($design_data['url2'])?>" target="_blank">Link 2</a>
												<?php
											}

											if($design_data['url3']) {
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($design_data['url3'])?>" target="_blank">Link 3</a>
												<?php
											}

											if($design_data['url4']) {
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($design_data['url4'])?>" target="_blank">Link 4</a>
												<?php
											}

											if($design_data['url5']) {
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($design_data['url5'])?>" target="_blank">Link 5</a>
												<?php
											}

											if($design_data['url6']) {
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($design_data['url6'])?>" target="_blank">Link 6</a>
												<?php
											}

											if($design_data['url7']) {
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($design_data['url7'])?>" target="_blank">Link 7</a>
												<?php
											}

											if($design_data['url8']) {
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($design_data['url8'])?>" target="_blank">Link 8</a>
												<?php
											}

											if($design_data['url9']) {
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($design_data['url9'])?>" target="_blank">Link 9</a>
												<?php
											}

											if($design_data['url10']) {
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($design_data['url10'])?>" target="_blank">Link 10</a>
												<?php
											}
											?>
										</div>
										<?php
										}
										?>
									</div>

									<button type="button" class="arrange-item btn btn-sm btn-warning dashicons-before dashicons-arrow-up-alt position-absolute start-0 bottom-0 ms-1 mb-1" data-direction="start" data-id="<?=$design_id?>" title="Đẩy lên đầu"></button>
									<button type="button" class="arrange-item btn btn-sm btn-warning dashicons-before dashicons-arrow-down-alt position-absolute end-0 bottom-0 me-1 mb-1" data-direction="end" data-id="<?=$design_id?>" title="Đẩy xuống cuối"></button>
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
