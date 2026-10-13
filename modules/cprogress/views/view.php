<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}
$shortcode = $this; // module hiện tại (Shortcode_Module::render)
/**
 * @var array $atts
 */

global $current_client;

if($current_client) {

	$cprogress_cats = get_terms(['taxonomy' => 'cprogress_cat','parent'=>0]);

	if($cprogress_cats) {
		?>
		<div class="fw-shortcode-cprogress">
			<div class="accordion">
			<?php
			foreach ($cprogress_cats as $key => $value) {
				$cprogresss = get_posts([
					'post_type' => 'cprogress',
					'posts_per_page' => -1,
					'post_status' => 'publish',
					'fields' => 'ids',
					'tax_query' => [
						'cprogress_cat' => [
							'taxonomy' => 'cprogress_cat',
							'field' => 'id',
							'terms' => [$value->term_id]
						],
					],
					'orderby' => [
						'menu_order' => 'ASC',
						'date' => 'DESC',
						'ID' => 'DESC'
					]
				]);
				
				if($cprogresss) {

					?>
					<section class="accordion-item cprogress-cat-section cprogress-cat-section-<?=$value->term_id?> mb-3">
						<h2 class="accordion-header position-relative" id="accordion-header-<?=$value->term_id?>">
							<button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#panels-<?=$value->term_id?>" aria-expanded="true" aria-controls="panels-<?=$value->term_id?>"><?=esc_html($value->name)?></button>
						</h2>
						<div id="panels-<?=$value->term_id?>" class="accordion-collapse collapse show">
		      				<div class="accordion-body">
								<div class="items row justify-content-center<?php if(!wp_is_mobile()) { ?> cprogress-sortable<?php } ?>">
								<?php
								$cprogress_hide = get_term_meta($current_client->term_id, 'cprogress_hide', true);
								if(empty($cprogress_hide)) $cprogress_hide = [];

								$cprogress_removed = get_term_meta($current_client->term_id, 'cprogress_removed', true);
								if(empty($cprogress_removed)) $cprogress_removed = [];
								
								foreach($cprogresss as $cprogress_id) {
									
									$default = $shortcode->get_default_data($cprogress_id);

									$cprogress_data = $shortcode->get_cprogress_data($cprogress_id, $current_client->term_id);

									$item_class = '';

									if(in_array($cprogress_id, $cprogress_hide)) {
										$item_class .= ' active';
									}

									if(in_array($cprogress_id, $cprogress_removed)) {
										$item_class .= ' removed';
									}
									
									?>
									<div class="col-lg-3 col-md-6 cprogress-item cprogress-item-<?=$cprogress_id?> mb-4<?=$item_class?>" data-id="<?=$cprogress_id?>">
										<div class="cprogress cprogress-<?=$cprogress_id?> border border-dark h-100 bg-black position-relative pb-5">
											<div class="row g-0 progressing-bar cprogress-progress text-center text-yellow">
												<div class="col cprogress-required">
												<?php
												if(isset($cprogress_data['required']) && $cprogress_data['required']!='') {
													?>
													<div class="bg-danger" title="<?=esc_attr($cprogress_data['required_label'])?>">
														<?php echo esc_html(date('d/m', strtotime($cprogress_data['required']))); ?>
													</div>
													<?php
												}
												?>
												</div>
												<div class="col cprogress-received">
													<?php
													if(isset($cprogress_data['received']) && $cprogress_data['received']!='') {
														?>
														<div class="bg-danger" title="<?=esc_attr($cprogress_data['received_label'])?>">
															<?php echo esc_html(date('d/m', strtotime($cprogress_data['received']))); ?>
														</div>
														<?php
													}
													?>
												</div>
												<div class="col cprogress-completed">
													<?php
													if(isset($cprogress_data['completed']) && $cprogress_data['completed']!='') {
														?>
														<div class="bg-danger" title="<?=esc_attr($cprogress_data['completed_label'])?>">
															<?php echo esc_html(date('d/m', strtotime($cprogress_data['completed']))); ?>
														</div>
														<?php
													}
													?>
												</div>
												<div class="col cprogress-sent">
													<?php
													if(isset($cprogress_data['sent']) && $cprogress_data['sent']!='') {
														?>
														<div class="bg-danger" title="<?=esc_attr($cprogress_data['sent_label'])?>">
															<?php echo esc_html(date('d/m', strtotime($cprogress_data['sent']))); ?>
														</div>
														<?php
													}
													?>
												</div>
											</div>
											<div class="cprogress-thumbnail position-relative">
												<div class="cprogress-control position-absolute top-0 start-0 p-1 z-3 d-flex flex-wrap">
													<div class="cprogress-require-content">
													<?php
													if($default['content']!='') {
														$cprogress_content = '<div class="copy-text">'.wp_format_content($default_data['content']).'</div><div class="text-end mb-3">';

														if(isset($default['content_voice']['attachment_id'])) {
															$cprogress_content .= '<div class="require-content-voice d-flex">'.wp_audio_shortcode(['src'=>$default['content_voice']['url'], 'preload'  => 'none', 'class'=>'wp-audio-shortcode', 'style'=>'width: 300px;']);

															$cprogress_content .= '<a href="'.admin_url("admin-ajax.php").'?action=force_download_attachment&id='.$default['content_voice']['attachment_id'].'" download class="audio-download d-flex align-items-center px-2 text-white"><span class="dashicons dashicons-download" target="_blank"></span></a></div>';
														}

														$cprogress_content .= '<a class="zalo-copy btn btn-sm btn-primary" href="#">Copy</a></div>';
														?>
														<button type="button" class="btn-shadow btn btn-sm btn-primary fw-bold me-1" data-bs-toggle="popover"<?php echo (isset($default['content_voice']['attachment_id']))?' data-bs-custom-class="popover-has-voice"':''?> data-bs-title="Nội dung yêu cầu" data-bs-content="<?=esc_attr($cprogress_content)?>" data-bs-html="true" data-bs-sanitize="false">Đề bài</button>
														<?php
													}
													?>
													</div>
													<div class="required-content">
													<?php
													if($cprogress_data['required_content']!='') {
														$required_content = '<div class="copy-text">'.wp_get_the_content($cprogress_data['required_content']).'</div><div class="text-end mb-3"><a class="zalo-copy btn btn-sm btn-primary" href="#">Copy</a></div>';
														?>
														<button type="button" class="btn-shadow btn btn-sm btn-danger fw-bold me-1" data-bs-toggle="popover" data-bs-title="Nội dung áp dụng" data-bs-content="<?=esc_attr($required_content)?>" data-bs-html="true" data-bs-sanitize="false">ÁP DỤNG</button>
														<?php
													}
													?>
													</div>
													
													<div class="w-100 pt-2">
														<div class="attachment-download my-1">
														<?php
														if($cprogress_data['attachment_id']!='') {
															$attachment_url = wp_get_attachment_url($cprogress_data['attachment_id']);
															if($attachment_url) {
															?>
															<a class="btn-shadow btn btn-sm btn-danger fw-bold me-1" href="<?=esc_url($attachment_url)?>" target="_blank">DỰ TOÁN</a>
															<?php
															}
														} elseif(isset($default['attachment']['attachment_id'])) {
															$attachment_url = wp_get_attachment_url($default['attachment']['attachment_id']);
															if($attachment_url) {
															?>
															<a class="btn-shadow btn btn-sm btn-primary fw-bold me-1" href="<?=esc_url($attachment_url)?>" target="_blank">DỰ TOÁN</a>
															<?php
															}
														}
														?>
														</div>
															
													</div>
												</div>
												
												<div class="thumbnail-image position-absolute w-100 h-100 start-0 top-0 border-top border-bottom border-dark">
													<?php
													if(has_post_thumbnail( $cprogress_id )) {
														echo get_the_post_thumbnail( $cprogress_id, 'full' );
													} else {
														?>
														<div class="thumbnail-title d-flex w-100 h-100 align-items-center text-center justify-content-center">
															<?=nl2br(esc_textarea(get_post_meta($cprogress_id, '_thumbnail_title', true)))?>
														</div>
														<?php
													}
													?>
												</div>
												
												<div class="cprogress-control position-absolute bottom-0 end-0 m-1">
													<div class="d-flex justify-content-end mt-2">
														<?php
														$processing_request_text = '<div class="copy-text">'.wp_format_content($cprogress_data['processing_request_text']).'</div><div class="text-end mb-3"><a class="zalo-copy btn btn-sm btn-primary" href="#">Copy</a></div>';
														?>
														<button type="button" class="btn-shadow py-1 px-2 rounded-1 border-0 bg-yellow text-red processing-request ms-1 fs-sm fw-bold <?php echo ($cprogress_data['processing_request']!='on')?'d-none':''; ?>" data-bs-toggle="popover" data-bs-title="Yêu cầu xử lý" data-bs-content="<?=esc_attr($processing_request_text)?>" data-bs-html="true" data-bs-sanitize="false">YÊU CẦU XỬ LÝ</button>

														<button class="cprogress-data btn btn-sm btn-info ms-1 dashicons-before dashicons-info-outline" type="button" data-bs-toggle="modal" data-bs-target="#cprogress-data" data-cprogress="<?=$cprogress_id?>" data-cprogress-title="<?php echo esc_attr(get_the_title( $cprogress_id )); ?>">
												</button>
													</div>
													<?php if(current_user_can('edit_cprogresss')) { ?>
													<div class="d-flex justify-content-end mt-2">
														<button class="cprogress-toggle btn btn-sm btn-danger ms-1" type="button" data-client="<?=$current_client->term_id?>" data-cprogress="<?=$cprogress_id?>" data-cprogress-title="<?php echo esc_attr(get_the_title( $cprogress_id )); ?>" title="<?php echo (in_array($cprogress_id, $cprogress_removed))?'Sử dụng':'Loại bỏ'; ?>"></button>

														<button class="cprogress-hide btn btn-sm btn-danger text-yellow ms-1" type="button" data-client="<?=$current_client->term_id?>" data-cprogress="<?=$cprogress_id?>" data-cprogress-title="<?php echo esc_attr(get_the_title( $cprogress_id )); ?>" title="Ẩn/Hiện"></button>

														<a href="<?php echo get_edit_post_link( $cprogress_id ); ?>" class="btn btn-sm btn-primary btn-shadow fw-bold ms-1" target="blank" title="Sửa chi tiết"><span class="dashicons dashicons-edit-page"></span></a>

														<button type="button" class="btn btn-sm btn-danger btn-shadow text-yellow fw-bold ms-1" data-bs-toggle="modal" data-bs-target="#edit-cprogress" data-client="<?=$current_client->term_id?>" data-cprogress="<?=$cprogress_id?>" data-cprogress-title="<?php echo esc_attr(get_the_title( $cprogress_id )); ?>"><span class="dashicons dashicons-edit" title="Sửa nhanh"></span></button>
													</div>
													<?php } ?>
												</div>
												
												<div class="cprogress-control position-absolute top-0 end-0 p-1 d-flex">
													<div class="zalo-link d-flex justify-content-end">
													<?php if($cprogress_data['zalo']) { ?>
														<a class="btn btn-sm btn-danger btn-shadow fw-bold ms-1" href="<?=esc_url($cprogress_data['zalo'])?>" target="_blank">Zalo</a>
													<?php } ?>
													<?php if($default['zalo']) { ?>
														<a class="btn btn-sm btn-primary btn-shadow fw-bold ms-1" href="<?=esc_url($default['zalo'])?>" target="_blank">Zalo</a>
													<?php } ?>
													</div>
												</div>
												
												<div class="cprogress-control position-absolute start-0 bottom-0 p-1 z-3">
													<div class="d-flex">
													<?php
													if($default['pcpath']) {
														?>
														<a class="btn btn-sm btn-primary btn-shadow fw-bold me-1 mt-2" href="openfolder://open?path=<?=esc_attr($default['pcpath'])?>" target="_blank">Thư mục</a>
														<?php
													}
													?>
													</div>
													<div class="d-flex">
														<?php
														if($default['default_link']) {
														?>
														<a class="btn btn-sm btn-primary btn-shadow fw-bold me-1 mt-2" href="<?=esc_url($default['default_link'])?>" target="_blank">Gốc</a>
														<?php
														}

														if($default['media_link']) {
															$url_parse = parse_url($default['media_link']);
															if(isset($url_parse['path'])) {
																$folder_cat_slug = str_replace('/folder/', '', $url_parse['path']);
																?>
																<a class="media_url btn btn-sm btn-secondary btn-shadow fw-bold me-1 mt-2" href="<?=esc_url($default['media_link'])?>" data-slug="<?=esc_attr($folder_cat_slug)?>" data-host="<?=esc_attr($url_parse['host'])?>" target="_blank">Media</a>
																<?php
															}
														}

														if($defult['media_issue_link']) {
															$url_parse = parse_url($defult['media_issue_link']);
															if(isset($url_parse['path'])) {
																$folder_cat_slug = str_replace('/folder/', '', $url_parse['path']);
																?>
																<a class="media_url media_issue_url btn btn-sm btn-secondary btn-shadow fw-bold me-1 mt-2" href="<?=esc_url($defult['media_issue_link'])?>" data-slug="<?=esc_attr($folder_cat_slug)?>" data-host="<?=esc_attr($url_parse['host'])?>" target="_blank">Lỗi</a>
																<?php
															}
														}
														?>
													</div>
												</div>
											</div>
											<div class="cprogress-info text-center px-1 pb-3">
												<div class="cprogress-title pt-3 mb-1">
													<div class="text-green fs-5" title="<?php echo esc_attr(get_the_title( $cprogress_id )); ?>"><?php echo esc_html(get_the_title( $cprogress_id )); ?></div>
												</div>
												<?php
												if($default['value']) {
													$phone_number = sanitize_phone_number($default['value']);
													?>
													<div class="cprogress-value mb-1 d-flex justify-content-center align-items-center flex-wrap">
														<span class="text-yellow fw-bold"><?php echo esc_html($default['value']); ?></span>
														<?php
														if($phone_number!='') {
															?>
															<a href="<?=esc_url(zalo_chat_url($phone_number))?>" class="btn btn-sm btn-warning ms-2" target="_blank">Zalo</a>
															<?php
														}
														?>
													</div>
													<?php
												}

												if($cprogress_data['value']) {
													$phone_number = sanitize_phone_number($cprogress_data['value']);
													?>
													<div class="cprogress-value mb-1 d-flex justify-content-center align-items-center flex-wrap">
														<span class="text-red fw-bold"><?php echo esc_html($cprogress_data['value']); ?></span>
														<?php
														if($phone_number!='') {
															?>
															<a href="<?=esc_url(zalo_chat_url($phone_number))?>" class="btn btn-sm btn-warning ms-2" target="_blank">Zalo</a>
															<?php
														}
														?>
													</div>
													<?php
												}

												if($default['unit']) {
												?>
												<div class="cprogress-unit mb-1">
													<div class="text-yellow fw-bold"><?php echo esc_html($default['unit']); ?></div>
												</div>
												<?php
												}

												if($cprogress_data['unit']) {
												?>
												<div class="cprogress-unit mb-1">
													<div class="text-red fw-bold"><?php echo esc_html($cprogress_data['unit']); ?></div>
												</div>
												<?php
												}

												if($cprogress_data['zalo1']!='' || $cprogress_data['zalo2']!='' || $cprogress_data['zalo3']!='' || $cprogress_data['zalo4']!='' || $cprogress_data['zalo5']!='') {
												?>
												<div class="d-flex flex-wrap justify-content-center cprogress-zalos mb-2">
													<?php
													if($cprogress_data['zalo1']) {
														?>
														<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($cprogress_data['zalo1'])?>" target="_blank">Zalo 1</a>
														<?php
													}

													if($cprogress_data['zalo2']) {
														?>
														<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($cprogress_data['zalo2'])?>" target="_blank">Zalo 2</a>
														<?php
													}

													if($cprogress_data['zalo3']) {
														?>
														<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($cprogress_data['zalo3'])?>" target="_blank">Zalo 3</a>
														<?php
													}

													if($cprogress_data['zalo4']) {
														?>
														<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($cprogress_data['zalo4'])?>" target="_blank">Zalo 4</a>
														<?php
													}

													if($cprogress_data['zalo5']) {
														?>
														<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($cprogress_data['zalo5'])?>" target="_blank">Zalo 5</a>
														<?php
													}

													?>
												</div>
												<?php
												}

												if($cprogress_data['link1']!='' || $cprogress_data['link2']!='' || $cprogress_data['link3']!='' || $cprogress_data['link4']!='' || $cprogress_data['link5']!='') {
												?>
												<div class="d-flex flex-wrap justify-content-center cprogress-links mb-2">
													<?php
													if($cprogress_data['link1']) {
														?>
														<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($cprogress_data['link1'])?>" target="_blank">Link 1</a>
														<?php
													}

													if($cprogress_data['link2']) {
														?>
														<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($cprogress_data['link2'])?>" target="_blank">Link 2</a>
														<?php
													}

													if($cprogress_data['link3']) {
														?>
														<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($cprogress_data['link3'])?>" target="_blank">Link 3</a>
														<?php
													}

													if($cprogress_data['link4']) {
														?>
														<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($cprogress_data['link4'])?>" target="_blank">Link 4</a>
														<?php
													}

													if($cprogress_data['link5']) {
														?>
														<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($cprogress_data['link5'])?>" target="_blank">Link 5</a>
														<?php
													}

													?>
												</div>
												<?php
												}
												?>

												<div class="d-flex flex-wrap justify-content-center cprogress-links">
													<?php

													if($cprogress_data['info']) {
														?>
														<span class="bg-danger px-2 py-1 rounded-1 my-1 mx-2 fs-sm"><?=esc_html($cprogress_data['info'])?></span>
														<?php
													}

													if($cprogress_data['link']!='') {
														?>
														<a class="btn btn-sm btn-danger my-1 mx-2" href="<?=esc_url($cprogress_data['link'])?>" target="_blank">Xem chi tiết</a>
														<?php
													}
													?>
												</div>
											</div>

											<button type="button" class="arrange-item btn btn-sm btn-warning dashicons-before dashicons-arrow-up-alt position-absolute start-0 bottom-0 ms-1 mb-1" data-direction="start" data-id="<?=$cprogress_id?>" title="Đẩy lên đầu"></button>
											<button type="button" class="arrange-item btn btn-sm btn-warning dashicons-before dashicons-arrow-down-alt position-absolute end-0 bottom-0 me-1 mb-1" data-direction="end" data-id="<?=$cprogress_id?>" title="Đẩy xuống cuối"></button>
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
}