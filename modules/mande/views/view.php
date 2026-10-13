<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

$shortcode = $this; // module hiện tại (Shortcode_Module::render)

/**
 * @var array $atts
 */
global $current_client;

$mande_cats = get_terms(['taxonomy' => 'mande_cat','parent'=>0]);

if($mande_cats && $current_client) {
	
	$mande_hide = get_term_meta($current_client->term_id, 'mande_hide', true);
	if(empty($mande_hide)) $mande_hide = [];

	$mande_removed = get_term_meta($current_client->term_id, 'mande_removed', true);
	if(empty($mande_removed)) $mande_removed = [];

	$data = $shortcode->get_data($current_client->term_id);
	?>
	<div class="fw-shortcode-mandes">
		<div class="accordion">
		<?php
		foreach ($mande_cats as $key => $value) {
		?>
		<section class="accordion-item mb-3">
			<h2 class="accordion-header" id="accordion-header-<?=$value->term_id?>">
				<button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#panels-<?=$key?>" aria-expanded="true" aria-controls="panels-<?=$key?>"><?=esc_html($value->name)?></button>
			</h2>
			<div id="panels-<?=$key?>" class="accordion-collapse collapse show">
  				<div class="accordion-body">
					<div class="row items justify-content-center<?php if(!wp_is_mobile()) { ?> mande-sortable<?php } ?>">
					<?php
					$mande = get_posts([
						'post_type' => 'mande',
						'posts_per_page' => -1,
						'post_status' => 'publish',
						'fields' => 'ids',
						'tax_query' => [
							'cat' => [
								'taxonomy' => 'mande_cat',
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
					if($mande) {
						foreach($mande as $mande_id) {
							
							$default_data = $shortcode->get_default_data($mande_id);
							
							$mande_data = $shortcode->get_mande_data_from_data($mande_id, $data );
							
							$item_class = '';

							if(in_array($mande_id, $mande_hide)) {
								$item_class .= ' active';
							}

							if(in_array($mande_id, $mande_removed)) {
								$item_class .= ' removed';
							}
							?>
							<div class="col-lg-3 col-md-6 mande-item mande-item-<?=$mande_id?> mb-4<?=$item_class?>" data-id="<?=$mande_id?>">
								<div class="mande mande-<?=$mande_id?> border border-dark h-100 bg-black position-relative pb-5">
									<div class="row g-0 progressing-bar mande-progress text-center text-yellow">
										<div class="col mande-required">
										<?php
										if($mande_data['required']!='') {
											?>
											<div class="bg-danger" title="<?=esc_attr($mande_data['required_label'])?>">
												<?php echo esc_html(date('d/m', strtotime($mande_data['required']))); ?>
											</div>
											<?php
										}
										?>
										</div>
										<div class="col mande-created">
											<?php
											if($mande_data['created']!='') {
												?>
												<div class="bg-danger" title="<?=esc_attr($mande_data['created_label'])?>">
													<?php echo esc_html(date('d/m', strtotime($mande_data['created']))); ?>
												</div>
												<?php
											}
											?>
										</div>
										<div class="col mande-completed">
											<?php
											if($mande_data['completed']!='') {
												?>
												<div class="bg-danger" title="<?=esc_attr($mande_data['completed_label'])?>">
													<?php echo esc_html(date('d/m', strtotime($mande_data['completed']))); ?>
												</div>
												<?php
											}
											?>
										</div>
										<div class="col mande-sent">
											<?php
											if($mande_data['sent']!='') {
												?>
												<div class="bg-danger" title="<?=esc_attr($mande_data['sent_label'])?>">
													<?php echo esc_html(date('d/m', strtotime($mande_data['sent']))); ?>
												</div>
												<?php
											}
											?>
										</div>
									</div>
									<div class="mande-thumbnail position-relative">
										<div class="mande-control position-absolute top-0 start-0 p-1 z-3 d-flex flex-wrap">
											<div class="mande-require-content">
											<?php
											if($default_data['content']!='') {
												$mande_content = '<div class="copy-text">'.wp_format_content($default_data['content']).'</div><div class="text-end mb-3">';

												if(isset($default_data['content_voice']['attachment_id'])) {
													$mande_content .= '<div class="require-content-voice d-flex">'.wp_audio_shortcode(['src'=>$default_data['content_voice']['url'], 'preload'  => 'none', 'class'=>'wp-audio-shortcode', 'style'=>'width: 300px;']);

													$mande_content .= '<a href="'.admin_url("admin-ajax.php").'?action=force_download_attachment&id='.$default_data['content_voice']['attachment_id'].'" download class="audio-download d-flex align-items-center px-2 text-white"><span class="dashicons dashicons-download" target="_blank"></span></a></div>';
												}

												$mande_content .= '<a class="zalo-copy btn btn-sm btn-primary" href="#">Copy</a></div>';
												?>
												<button type="button" class="btn-shadow btn btn-sm btn-primary fw-bold me-1" data-bs-toggle="popover"<?php echo (isset($default_data['content_voice']['attachment_id']))?' data-bs-custom-class="popover-has-voice"':''?> data-bs-title="Nội dung yêu cầu" data-bs-content="<?=esc_attr($mande_content)?>" data-bs-html="true" data-bs-sanitize="false">Đề bài</button>
												<?php
											}
											?>
											</div>
											<div class="required-content">
											<?php
											if($mande_data['required_content']!='') {
												$required_content = '<div class="copy-text">'.wp_format_content($mande_data['required_content']).'</div><div class="text-end mb-3"><a class="zalo-copy btn btn-sm btn-primary" href="#">Copy</a></div>';
												?>
												<button type="button" class="btn-shadow btn btn-sm btn-danger fw-bold me-1" data-bs-toggle="popover" data-bs-title="Nội dung áp dụng" data-bs-content="<?=esc_attr($required_content)?>" data-bs-html="true" data-bs-sanitize="false">ÁP DỤNG</button>
												<?php
											}
											?>
											</div>
											
										</div>

										<div class="thumbnail-image position-absolute w-100 h-100 start-0 top-0 border-bottom border-top border-dark">
											<?php
											if(has_post_thumbnail( $mande_id )) {
												echo get_the_post_thumbnail( $mande_id, 'full' );
											} else {
												?>
												<div class="thumbnail-title d-flex w-100 h-100 align-items-center text-center justify-content-center">
													<?=nl2br(esc_textarea(get_post_meta($mande_id, '_thumbnail_title', true)))?>
												</div>
												<?php
											}
											?>
										</div>
										
										<div class="mande-control position-absolute bottom-0 start-0 m-1 d-flex">
											<?php if($default_data['url']) { ?>
											<a class="btn btn-sm btn-primary btn-shadow fw-bold me-1" href="<?=esc_url($default_data['url'])?>" target="_blank">Gốc</a>
											<?php } ?>
											<?php if($default_data['pcpath']) { ?>
											<a class="btn btn-sm btn-primary btn-shadow fw-bold me-1" href="openfolder://open?path=<?=esc_attr($default_data['pcpath'])?>" target="_blank">Thư mục</a>
											<?php } ?>
										</div>

										<div class="mande-control position-absolute bottom-0 end-0 m-1">
										<?php if(current_user_can('edit_mandes')) { ?>
											<div class="d-flex mt-2 justify-content-end">
												<button class="mande-data btn btn-sm btn-info ms-1 dashicons-before dashicons-info-outline" type="button" data-bs-toggle="modal" data-bs-target="#mande-data" data-mande="<?=$mande_id?>" data-mande-title="<?php echo esc_attr(get_the_title( $mande_id )); ?>">
												</button>
											</div>
											<div class="d-flex mt-2 justify-content-end">
												<button class="mande-toggle btn btn-sm btn-danger text-yellow ms-1" type="button" data-client="<?=$current_client->term_id?>" data-mande="<?=$mande_id?>" data-mande-title="<?php echo esc_attr(get_the_title( $mande_id )); ?>" title="<?php echo (in_array($mande_id, $mande_removed))?'Sử dụng':'Loại bỏ'; ?>"></button>

												<button class="mande-hide btn btn-sm btn-danger text-yellow ms-1" type="button" data-client="<?=$current_client->term_id?>" data-mande="<?=$mande_id?>" data-mande-title="<?php echo esc_attr(get_the_title( $mande_id )); ?>" title="Ẩn/Hiện"></button>
												
												<a href="<?php echo get_edit_post_link( $mande_id ); ?>" class="btn btn-sm btn-primary btn-shadow fw-bold ms-1" target="blank" title="Sửa chi tiết"><span class="dashicons dashicons-edit-page"></span></a>

												<button type="button" class="btn btn-sm btn-danger btn-shadow text-yellow fw-bold ms-1" data-bs-toggle="modal" data-bs-target="#edit-mande" data-client="<?=$current_client->term_id?>" data-mande="<?=$mande_id?>" data-mande-title="<?php echo esc_attr(get_the_title( $mande_id )); ?>"><span class="dashicons dashicons-edit" title="Sửa nhanh"></span></button>
											</div>
											<?php } ?>
										</div>
										
										<div class="mande-control zalo-link position-absolute top-0 end-0 p-1 d-flex">
										<?php if($default_data['zalo']) { ?>
											<a class="btn btn-sm btn-primary btn-shadow fw-bold ms-1" href="<?=esc_url($default_data['zalo'])?>" target="_blank">Zalo</a>
										<?php } ?>
										</div>
									</div>
									<div class="mande-info text-center px-1">
										<?php
										if($default_data['stage_options']) {
											?>
											<div class="mande-state-options mt-3 d-flex justify-content-center align-items-center flex-wrap">
											<?php
											foreach ($default_data['stage_options'] as $op) {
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
										<div class="mande-title pt-3 mb-1 fs-5 text-green text-uppercase">
											<?php echo esc_html(get_the_title( $mande_id )); ?>
										</div>

										<?php
										if($mande_data['note']) {
											?>
											<div class="mb-2 text-red fw-bold"><?=esc_html($mande_data['note'])?></div>
											<?php
										}
										
										if($mande_data['zalo1']!='' || $mande_data['zalo2']!='' || $mande_data['zalo3']!='' || $mande_data['zalo4']!='' || $mande_data['zalo5']!='') {
										?>
										<div class="d-flex flex-wrap justify-content-center advisory-zalos mb-2">
											<?php
											if($mande_data['zalo1']) {
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($mande_data['zalo1'])?>" target="_blank">Zalo 1</a>
												<?php
											}

											if($mande_data['zalo2']) {
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($mande_data['zalo2'])?>" target="_blank">Zalo 2</a>
												<?php
											}

											if($mande_data['zalo3']) {
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($mande_data['zalo3'])?>" target="_blank">Zalo 3</a>
												<?php
											}

											if($mande_data['zalo4']) {
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($mande_data['zalo4'])?>" target="_blank">Zalo 4</a>
												<?php
											}

											if($mande_data['zalo5']) {
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($mande_data['zalo5'])?>" target="_blank">Zalo 5</a>
												<?php
											}
											?>
										</div>
										<?php
										}
										if($mande_data['url1']!='' || $mande_data['url2']!='' || $mande_data['url3']!='' || $mande_data['url4']!='' || $mande_data['url5']!='' || $mande_data['url6']!='' || $mande_data['url7']!='' || $mande_data['url8']!='' || $mande_data['url9']!='' || $mande_data['url10']!='') {
										?>
										<div class="d-flex flex-wrap justify-content-center advisory-urls mb-2">
											<?php
											if($mande_data['url1']) {
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($mande_data['url1'])?>" target="_blank">Link 1</a>
												<?php
											}

											if($mande_data['url2']) {
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($mande_data['url2'])?>" target="_blank">Link 2</a>
												<?php
											}

											if($mande_data['url3']) {
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($mande_data['url3'])?>" target="_blank">Link 3</a>
												<?php
											}

											if($mande_data['url4']) {
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($mande_data['url4'])?>" target="_blank">Link 4</a>
												<?php
											}

											if($mande_data['url5']) {
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($mande_data['url5'])?>" target="_blank">Link 5</a>
												<?php
											}

											if($mande_data['url6']) {
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($mande_data['url6'])?>" target="_blank">Link 6</a>
												<?php
											}

											if($mande_data['url7']) {
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($mande_data['url7'])?>" target="_blank">Link 7</a>
												<?php
											}

											if($mande_data['url8']) {
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($mande_data['url8'])?>" target="_blank">Link 8</a>
												<?php
											}

											if($mande_data['url9']) {
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($mande_data['url9'])?>" target="_blank">Link 9</a>
												<?php
											}

											if($mande_data['url10']) {
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($mande_data['url10'])?>" target="_blank">Link 10</a>
												<?php
											}
											?>
										</div>
										<?php
										}
										?>
									</div>

									<button type="button" class="arrange-item btn btn-sm btn-warning dashicons-before dashicons-arrow-up-alt position-absolute start-0 bottom-0 ms-1 mb-1" data-direction="start" data-id="<?=$mande_id?>" title="Đẩy lên đầu"></button>
									<button type="button" class="arrange-item btn btn-sm btn-warning dashicons-before dashicons-arrow-down-alt position-absolute end-0 bottom-0 me-1 mb-1" data-direction="end" data-id="<?=$mande_id?>" title="Đẩy xuống cuối"></button>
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