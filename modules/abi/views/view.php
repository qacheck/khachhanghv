<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

$shortcode = $this; // module hiện tại (Shortcode_Module::render)

/**
 * @var array $atts
 */
global $current_abi_type;

$abi_cats = get_terms(['taxonomy' => 'abi_cat','parent'=>0]);

if($abi_cats && $current_abi_type) {

	$abi_show = get_term_meta($current_abi_type->term_id, 'abi_show', true);
	if(empty($abi_show)) $abi_show = [];

	$abi_removed = get_term_meta($current_abi_type->term_id, 'abi_removed', true);
	if(empty($abi_removed)) $abi_removed = [];

	$data = $shortcode->get_data($current_abi_type->term_id);

	?>
	<div class="fw-shortcode-abis">
		<div class="accordion">
		<?php
		foreach ($abi_cats as $key => $value) {
		?>
		<section class="accordion-item mb-3">
			<h2 class="accordion-header" id="accordion-header-<?=$value->term_id?>">
				<button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#panels-<?=$value->term_id?>" aria-expanded="true" aria-controls="panels-<?=$value->term_id?>"><?=esc_html($value->name)?></button>
			</h2>
			<div id="panels-<?=$value->term_id?>" class="accordion-collapse collapse show">
  				<div class="accordion-body">
					<div class="row items justify-content-center<?php if(!wp_is_mobile()) { ?> abi-sortable<?php } ?>">
					<?php
					$abis = get_posts([
						'post_type' => 'abi',
						'posts_per_page' => -1,
						'post_status' => 'publish',
						'fields' => 'ids',
						'tax_query' => [
							'cat' => [
								'taxonomy' => 'abi_cat',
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
					if($abis) {
						foreach($abis as $abi_id) {
							
							$default_data = $shortcode->get_default_data($abi_id);

							$abi_data = $shortcode->get_abi_data_from_data($abi_id, $data);

							$item_class = '';

							if(in_array($abi_id, $abi_show)) {
								$item_class .= ' active';
							}

							if(in_array($abi_id, $abi_removed)) {
								$item_class .= ' removed';
							}
							?>
							<div class="col-lg-3 col-md-6 abi-item abi-item-<?=$abi_id?> mb-4<?=$item_class?>" data-id="<?=$abi_id?>">
								<div class="abi abi-<?=$abi_id?> border border-dark h-100 bg-black position-relative pb-5">
									<div class="row g-0 progressing-bar abi-progress text-center text-yellow">
										<div class="col abi-proc1">
										<?php
										if($abi_data['proc1']!='') {
											?>
											<div class="bg-danger" title="<?=esc_attr($abi_data['proc1_label'])?>">
												<?php echo esc_html(date('d/m', strtotime($abi_data['proc1']))); ?>
											</div>
											<?php
										}
										?>
										</div>
										<div class="col abi-proc2">
											<?php
											if($abi_data['proc2']!='') {
												?>
												<div class="bg-danger" title="<?=esc_attr($abi_data['proc2_label'])?>">
													<?php echo esc_html(date('d/m', strtotime($abi_data['proc2']))); ?>
												</div>
												<?php
											}
											?>
										</div>
										<div class="col abi-proc3">
											<?php
											if($abi_data['proc3']!='') {
												?>
												<div class="bg-danger" title="<?=esc_attr($abi_data['proc3_label'])?>">
													<?php echo esc_html(date('d/m', strtotime($abi_data['proc3']))); ?>
												</div>
												<?php
											}
											?>
										</div>
										<div class="col abi-proc4">
											<?php
											if($abi_data['proc4']!='') {
												?>
												<div class="bg-danger" title="<?=esc_attr($abi_data['proc4_label'])?>">
													<?php echo esc_html(date('d/m', strtotime($abi_data['proc4']))); ?>
												</div>
												<?php
											}
											?>
										</div>	
									</div>
									<div class="abi-thumbnail position-relative">
										<div class="abi-images position-absolute w-100 h-100<?php echo ($abi_data['images'])?' z-2':''; ?>">
											<?php
											if($abi_data['images']) {
												foreach ($abi_data['images'] as $index => $attachment_id) {
													$full_src = wp_get_attachment_image_src( $attachment_id, 'full' );

													?>
													<a class="<?php echo ($index>0)?'d-none':'d-block w-100 h-100'; ?>" href="<?php echo esc_url($full_src[0]); ?>" data-pswp-width="<?=absint($full_src[1])?>" data-pswp-height="<?=absint($full_src[2])?>">
														<?php if($index==0) echo wp_get_attachment_image( $attachment_id, 'large', false, ['class'=>'object-fit-cover w-100 h-100'] ); ?>
													</a>
													<?php
												}
											}
											?>
										</div>
										<div class="abi-control position-absolute top-0 start-0 p-1 z-3 d-flex flex-wrap">
											<div class="abi-default-content">
											<?php
											if($default_data['content']!='') {
												$require_content = '<div class="copy-text">'.wp_format_content($default_data['content']).'</div><div class="text-end mb-3">';

												if(isset($default_data['content_voice']['attachment_id'])) {
													$require_content .= '<div class="require-content-voice d-flex">'.wp_audio_shortcode(['src'=>$default_data['content_voice']['url'], 'preload'  => 'none', 'class'=>'wp-audio-shortcode', 'style'=>'width: 300px;']);

													$require_content .= '<a href="'.admin_url("admin-ajax.php").'?action=force_download_attachment&id='.$default_data['content_voice']['attachment_id'].'" download class="audio-download d-flex align-items-center px-2 text-white"><span class="dashicons dashicons-download" target="_blank"></span></a></div>';
												}

												$require_content .= '<a class="zalo-copy btn btn-sm btn-primary" href="#">Copy</a></div>';
												?>
												<button type="button" class="btn-shadow btn btn-sm btn-primary fw-bold me-1" data-bs-toggle="popover"<?php echo (isset($default_data['content_voice']['attachment_id']))?' data-bs-custom-class="popover-has-voice"':''?> data-bs-title="Nội dung yêu cầu" data-bs-content="<?=esc_attr($require_content)?>" data-bs-html="true" data-bs-sanitize="false">Đề bài</button>
												<?php
											}
											?>
											</div>
											<div class="abi-content">
											<?php
										
											if($abi_data['content']!='') {
												$content = '<div class="copy-text">'.wp_format_content($abi_data['content']).'</div><div class="text-end mb-3"><a class="zalo-copy btn btn-sm btn-primary" href="#">Copy</a></div>';
												?>
												<button type="button" class="btn-shadow btn btn-sm btn-danger fw-bold me-1" data-bs-toggle="popover" data-bs-title="Nội dung áp dụng" data-bs-content="<?=esc_attr($content)?>" data-bs-html="true" data-bs-sanitize="false">ÁP DỤNG</button>
												<?php
											}
											?>
											</div>
											<div class="w-100 mt-2">
												<div class="file-download">
												<?php
												if($abi_data['file_id']!='') {
													$attachment_url = wp_get_attachment_url($abi_data['file_id']);
													if($attachment_url) {
													?>
													<a class="btn-shadow btn btn-sm btn-danger fw-bold me-1" href="<?=esc_url($attachment_url)?>" target="_blank">TẢI FILE</a>
													<?php
													}
												}
												?>
												</div>
											</div>
										</div>
										<div class="thumbnail-image position-absolute w-100 h-100 start-0 top-0 border-top border-bottom border-dark">
											<?php
											if(has_post_thumbnail( $abi_id )) {
												echo get_the_post_thumbnail( $abi_id, 'full' );
											} else {
												?>
												<div class="thumbnail-title d-flex w-100 h-100 align-items-center text-center justify-content-center">
													<?=nl2br(esc_textarea(get_post_meta($abi_id, '_thumbnail_title', true)))?>
												</div>
												<?php
											}
											?>
										</div>

										<div class="abi-control position-absolute bottom-0 end-0 m-1 z-3">
										<?php if(current_user_can('edit_abis')) { ?>
											<div class="d-flex mt-2 justify-content-end">
												<button class="abi-data btn btn-sm btn-info ms-1 dashicons-before dashicons-info-outline" type="button" data-bs-toggle="modal" data-bs-target="#abi-data" data-abi="<?=$abi_id?>" data-abi-title="<?php echo esc_attr(get_the_title( $abi_id )); ?>">
												</button>
											</div>
											<div class="d-flex mt-2 justify-content-end">
												<button class="abi-toggle btn btn-sm btn-danger ms-1" type="button" data-abi_type="<?=$current_abi_type->term_id?>" data-abi="<?=$abi_id?>" data-abi-title="<?php echo esc_attr(get_the_title( $abi_id )); ?>" title="<?php echo (in_array($abi_id, $abi_removed))?'Sử dụng':'Loại bỏ'; ?>"></button>

												<button class="abi-show btn btn-sm btn-danger text-yellow ms-1" type="button" data-abi_type="<?=$current_abi_type->term_id?>" data-abi="<?=$abi_id?>" data-abi-title="<?php echo esc_attr(get_the_title( $abi_id )); ?>" title="Ẩn/Hiện"></button>

												<a href="<?php echo get_edit_post_link( $abi_id ); ?>" class="btn btn-sm btn-primary btn-shadow fw-bold ms-1" target="blank" title="Sửa chi tiết"><span class="dashicons dashicons-edit-page"></span></a>
											
												<button type="button" class="btn btn-sm btn-danger btn-shadow text-yellow fw-bold ms-1" data-bs-toggle="modal" data-bs-target="#edit-abi" data-abi_type="<?=$current_abi_type->term_id?>" data-abi="<?=$abi_id?>" data-abi-title="<?php echo esc_attr(get_the_title( $abi_id )); ?>"><span class="dashicons dashicons-edit" title="Sửa nhanh"></span></button>
											</div>
										<?php } ?>
										</div>
										
										<div class="abi-control zalo-link position-absolute top-0 end-0 p-1 d-flex z-3">
										<?php if($abi_data['zalo']) { ?>
											<a class="btn btn-sm btn-danger btn-shadow fw-bold ms-1" href="<?=esc_url($abi_data['zalo'])?>" target="_blank">Zalo</a>
										<?php } ?>
										<?php if($default_data['zalo']) { ?>
											<a class="btn btn-sm btn-primary btn-shadow fw-bold ms-1" href="<?=esc_url($default_data['zalo'])?>" target="_blank">Zalo</a>
										<?php } ?>
										</div>

										<div class="abi-control position-absolute start-0 bottom-0 p-1 z-3">
											<div class="d-flex">
												<?php if($default_data['pcpath']) { ?>
													<a class="btn btn-sm btn-primary btn-shadow fw-bold me-1 mt-2" href="openfolder://open?path=<?=esc_attr($default_data['pcpath'])?>" target="_blank">Thư mục</a>
												<?php } ?>
											</div>
											<div class="d-flex">
												<?php
												if($default_data['url']) {
													$url_parse = parse_url($default_data['url']);
													if(isset($url_parse['path'])) {
														$folder_cat_slug = str_replace('/folder/', '', $url_parse['path']);
														?>
														<a class="media_url btn btn-sm btn-secondary btn-shadow fw-bold me-1 mt-2" href="<?=esc_url($default_data['url'])?>" data-host="<?=esc_attr($url_parse['host'])?>" data-slug="<?=esc_attr($folder_cat_slug)?>" target="_blank">Media Gốc</a>
														<?php
													}
												}
												?>
												<div class="abi-media me-2">
												<?php
												if($abi_data['url0']) {
													$url_parse = parse_url($abi_data['url0']);
													if(isset($url_parse['path'])) {
														$folder_cat_slug = str_replace('/folder/', '', $url_parse['path']);
														?>
														<a class="media_url media_url_specific btn btn-sm btn-secondary btn-shadow fw-bold me-1 mt-2" href="<?=esc_url($abi_data['url0'])?>" data-host="<?=esc_attr($url_parse['host'])?>" data-slug="<?=esc_attr($folder_cat_slug)?>" target="_blank">Media</a>
														<?php
													}
												}
												?>
												</div>
											</div>
										</div>
									</div>
									<div class="abi-info text-center px-1 pb-2">
										<div class="abi-title pt-3 mb-1 fs-5 text-green text-uppercase">
											<?php echo esc_html(get_the_title( $abi_id )); ?>
										</div>
										<?php
										if($default_data['note']) {
											$phone_number_2 = sanitize_phone_number($default_data['note']);
											?>
											<div class="abi-note mb-1 d-flex justify-content-center align-items-center flex-wrap">
												<span class="text-yellow fw-bold"><?php echo esc_html($default_data['note']); ?></span>
												<?php
												if($phone_number_2!='') {
													?>
													<a href="<?=esc_url(zalo_chat_url($phone_number_2))?>" class="btn btn-sm btn-warning ms-2" target="_blank">Zalo</a>
													<?php
												}
												?>
											</div>
											<?php
										}

										if($abi_data['note']) {
											$phone_number_2 = sanitize_phone_number($abi_data['note']);
											?>
											<div class="abi-note mb-1 d-flex justify-content-center align-items-center flex-wrap">
												<span class="text-red fw-bold"><?php echo esc_html($abi_data['note']); ?></span>
												<?php
												if($phone_number_2!='') {
													?>
													<a href="<?=esc_url(zalo_chat_url($phone_number_2))?>" class="btn btn-sm btn-warning ms-2" target="_blank">Zalo</a>
													<?php
												}
												?>
											</div>
											<?php
										}

										if($abi_data['address']) {
											$phone_number_2 = sanitize_phone_number($abi_data['address']);
											?>
											<div class="bidopening-address mb-1 d-flex justify-content-center align-items-center flex-wrap">
												<span class="text-red fw-bold"><?php echo esc_html($abi_data['address']); ?></span>
												<?php
												if($phone_number_2!='') {
													?>
													<a href="<?=esc_url(zalo_chat_url($phone_number_2))?>" class="btn btn-sm btn-warning ms-2" target="_blank">Zalo</a>
													<?php
												}
												?>
											</div>
											<?php
										}

										if($abi_data['phone']) {
											$phone_number_2 = sanitize_phone_number($abi_data['phone']);
											?>
											<div class="abi-phone mb-1 d-flex justify-content-center align-items-center flex-wrap">
												<span class="text-red fw-bold"><?php echo esc_html($abi_data['phone']); ?></span>
												<?php
												if($phone_number_2!='') {
													?>
													<a href="<?=esc_url(zalo_chat_url($phone_number_2))?>" class="btn btn-sm btn-warning ms-2" target="_blank">Zalo</a>
													<?php
												}
												?>
											</div>
											<?php
										}

										if($default_data['url1']!='' || $default_data['url2']!='' || $default_data['url3']!='' || $default_data['url4']!='' || $default_data['url5']!='' || $default_data['url6']!='' || $default_data['url7']!='' || $default_data['url8']!='' || $default_data['url9']!='' || $default_data['url10']!='') {
										?>
										<div class="d-flex flex-wrap justify-content-center abi-urls mb-2">
											<?php
											if($default_data['url1']) {
												?>
												<a class="btn btn-sm btn-primary my-1 mx-1" href="<?=esc_url($default_data['url1'])?>" target="_blank">Link 1</a>
												<?php
											}

											if($default_data['url2']) {
												?>
												<a class="btn btn-sm btn-primary my-1 mx-1" href="<?=esc_url($default_data['url2'])?>" target="_blank">Link 2</a>
												<?php
											}

											if($default_data['url3']) {
												?>
												<a class="btn btn-sm btn-primary my-1 mx-1" href="<?=esc_url($default_data['url3'])?>" target="_blank">Link 3</a>
												<?php
											}

											if($default_data['url4']) {
												?>
												<a class="btn btn-sm btn-primary my-1 mx-1" href="<?=esc_url($default_data['url4'])?>" target="_blank">Link 4</a>
												<?php
											}

											if($default_data['url5']) {
												?>
												<a class="btn btn-sm btn-primary my-1 mx-1" href="<?=esc_url($default_data['url5'])?>" target="_blank">Link 5</a>
												<?php
											}

											if($default_data['url6']) {
												?>
												<a class="btn btn-sm btn-primary my-1 mx-1" href="<?=esc_url($default_data['url6'])?>" target="_blank">Link 6</a>
												<?php
											}

											if($default_data['url7']) {
												?>
												<a class="btn btn-sm btn-primary my-1 mx-1" href="<?=esc_url($default_data['url7'])?>" target="_blank">Link 7</a>
												<?php
											}

											if($default_data['url8']) {
												?>
												<a class="btn btn-sm btn-primary my-1 mx-1" href="<?=esc_url($default_data['url8'])?>" target="_blank">Link 8</a>
												<?php
											}

											if($default_data['url9']) {
												?>
												<a class="btn btn-sm btn-primary my-1 mx-1" href="<?=esc_url($default_data['url9'])?>" target="_blank">Link 9</a>
												<?php
											}

											if($default_data['url10']) {
												?>
												<a class="btn btn-sm btn-primary my-1 mx-1" href="<?=esc_url($default_data['url10'])?>" target="_blank">Link 10</a>
												<?php
											}
											?>
										</div>
										<?php
										}
										
										if($abi_data['url1']!='' || $abi_data['url2']!='' || $abi_data['url3']!='' || $abi_data['url4']!='' || $abi_data['url5']!='' || $abi_data['url6']!='' || $abi_data['url7']!='' || $abi_data['url8']!='' || $abi_data['url9']!='' || $abi_data['url10']!='') {
										?>
										<div class="d-flex flex-wrap justify-content-center abi-urls mb-2">
											<?php
											if($abi_data['url1']) {
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($abi_data['url1'])?>" target="_blank">Link 1</a>
												<?php
											}

											if($abi_data['url2']) {
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($abi_data['url2'])?>" target="_blank">Link 2</a>
												<?php
											}

											if($abi_data['url3']) {
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($abi_data['url3'])?>" target="_blank">Link 3</a>
												<?php
											}

											if($abi_data['url4']) {
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($abi_data['url4'])?>" target="_blank">Link 4</a>
												<?php
											}

											if($abi_data['url5']) {
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($abi_data['url5'])?>" target="_blank">Link 5</a>
												<?php
											}

											if($abi_data['url6']) {
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($abi_data['url6'])?>" target="_blank">Link 6</a>
												<?php
											}

											if($abi_data['url7']) {
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($abi_data['url7'])?>" target="_blank">Link 7</a>
												<?php
											}

											if($abi_data['url8']) {
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($abi_data['url8'])?>" target="_blank">Link 8</a>
												<?php
											}

											if($abi_data['url9']) {
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($abi_data['url9'])?>" target="_blank">Link 9</a>
												<?php
											}

											if($abi_data['url10']) {
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($abi_data['url10'])?>" target="_blank">Link 10</a>
												<?php
											}
											?>
										</div>
										<?php
										}
										?>
									</div>

									<button type="button" class="arrange-item btn btn-sm btn-warning dashicons-before dashicons-arrow-up-alt position-absolute start-0 bottom-0 ms-1 mb-1" data-direction="start" data-id="<?=$abi_id?>" title="Đẩy lên đầu"></button>
									<button type="button" class="arrange-item btn btn-sm btn-warning dashicons-before dashicons-arrow-down-alt position-absolute end-0 bottom-0 me-1 mb-1" data-direction="end" data-id="<?=$abi_id?>" title="Đẩy xuống cuối"></button>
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