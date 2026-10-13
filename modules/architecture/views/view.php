<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}
$shortcode = $this; // module hiện tại (Shortcode_Module::render)
/**
 * @var array $atts
 */
global $current_aproject;

$architecture_cats = get_terms(['taxonomy' => 'architecture_cat','parent'=>0]);

if($current_aproject && $architecture_cats) {

	$architecture_show = get_term_meta($current_aproject->term_id, 'architecture_show', true);
	if(empty($architecture_show)) $architecture_show = [];

	$architecture_removed = get_term_meta($current_aproject->term_id, 'architecture_removed', true);
	if(empty($architecture_removed)) $architecture_removed = [];

	$data = $shortcode->get_data($current_aproject->term_id);

	?>
	<div class="fw-shortcode-architectures">
		<div class="accordion">
		<?php
		foreach ($architecture_cats as $key => $cate) {
			$architectures = get_posts([
				'post_type' => 'architecture',
				'posts_per_page' => -1,
				'post_status' => 'publish',
				'fields' => 'ids',
				'tax_query' => [
					'cat' => [
						'taxonomy' => 'architecture_cat',
						'field' => 'id',
						'terms' => [$cate->term_id]
					]
				],
				'orderby' => [
					'menu_order' => 'ASC',
					'date' => 'DESC',
					'ID' => 'DESC'
				]
			]);

			if($architectures) {
				?>
				<section class="accordion-item architecture-cat-section architecture-cat-section-<?=$cate->term_id?> mb-3">
					<h2 class="accordion-header position-relative" id="accordion-header-<?=$cate->term_id?>">
						<button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#panels-<?=$key?>" aria-expanded="true" aria-controls="panels-<?=$key?>"><?=esc_html($cate->name)?></button>
					</h2>
					<div id="panels-<?=$key?>" class="accordion-collapse collapse show">
	      				<div class="accordion-body">
							<div class="items row justify-content-center<?php if(!wp_is_mobile()) { ?> architecture-sortable<?php } ?>">
							<?php
							foreach($architectures as $architecture_id) {
								$default = $shortcode->get_default_data($architecture_id);

								$default_files = [];
						
								if($default['file1']) $default_files['file1'] = $default['file1'];
								if($default['file2']) $default_files['file2'] = $default['file2'];
								if($default['file3']) $default_files['file3'] = $default['file3'];
								if($default['file4']) $default_files['file4'] = $default['file4'];
								if($default['file5']) $default_files['file5'] = $default['file5'];
								if($default['file6']) $default_files['file6'] = $default['file6'];
								if($default['file7']) $default_files['file7'] = $default['file7'];
								if($default['file8']) $default_files['file8'] = $default['file8'];
								if($default['file9']) $default_files['file9'] = $default['file9'];
								if($default['file10']) $default_files['file10'] = $default['file10'];

								$architecture_data = $shortcode->get_architecture_data_from_data($architecture_id, $data);

								$item_class = '';

								if(in_array($architecture_id, $architecture_show)) {
									$item_class .= ' active';
								}

								if(in_array($architecture_id, $architecture_removed)) {
									$item_class .= ' removed';
								}

								?>
								<div class="col-lg-3 col-md-6 architecture-item architecture-item-<?=$architecture_id?> mb-4<?=$item_class?>" data-id="<?=$architecture_id?>">
									<div class="architecture architecture-<?=$architecture_id?> border border-dark h-100 bg-black position-relative pb-5">
										<div class="row g-0 progressing-bar architecture-progress text-center text-yellow">
											<div class="col architecture-proc1">
											<?php
											if($architecture_data['proc1']!='') {
												?>
												<div class="bg-danger" title="<?=esc_attr($architecture_data['proc1_label'])?>">
													<?php echo esc_html(date('d/m', strtotime($architecture_data['proc1']))); ?>
												</div>
												<?php
											}
											?>
											</div>
											<div class="col architecture-proc2">
												<?php
												if($architecture_data['proc2']!='') {
													?>
													<div class="bg-danger" title="<?=esc_attr($architecture_data['proc2_label'])?>">
														<?php echo esc_html(date('d/m', strtotime($architecture_data['proc2']))); ?>
													</div>
													<?php
												}
												?>
											</div>
											<div class="col architecture-proc3">
												<?php
												if($architecture_data['proc3']!='') {
													?>
													<div class="bg-danger" title="<?=esc_attr($architecture_data['proc3_label'])?>">
														<?php echo esc_html(date('d/m', strtotime($architecture_data['proc3']))); ?>
													</div>
													<?php
												}
												?>
											</div>
											<div class="col architecture-proc4">
												<?php
												if($architecture_data['proc4']!='') {
													?>
													<div class="bg-danger" title="<?=esc_attr($architecture_data['proc4_label'])?>">
														<?php echo esc_html(date('d/m', strtotime($architecture_data['proc4']))); ?>
													</div>
													<?php
												}
												?>
											</div>
										</div>
										<div class="architecture-thumbnail position-relative">
											<div class="architecture-control position-absolute top-0 start-0 p-1 z-3 d-flex">
												<div class="architecture-default-content">
												<?php
												if($default['content']!='') {
													$require_content = '<div class="copy-text">'.wp_format_content($default['content']).'</div><div class="text-end mb-3">';

													if(isset($default['content_voice']['attachment_id'])) {
														$require_content .= '<div class="require-content-voice d-flex">'.wp_audio_shortcode(['src'=>$default['content_voice']['url'], 'preload'  => 'none', 'class'=>'wp-audio-shortcode', 'style'=>'width: 300px;']);

														$require_content .= '<a href="'.admin_url("admin-ajax.php").'?action=force_download_attachment&id='.$default['content_voice']['attachment_id'].'" download class="audio-download d-flex align-items-center px-2 text-white"><span class="dashicons dashicons-download" target="_blank"></span></a></div>';
													}

													$require_content .= '<a class="zalo-copy btn btn-sm btn-primary" href="#">Copy</a></div>';
													?>
													<button type="button" class="btn-shadow btn btn-sm btn-primary fw-bold me-1" data-bs-toggle="popover"<?php echo (isset($default['content_voice']['attachment_id']))?' data-bs-custom-class="popover-has-voice"':''?> data-bs-title="Nội dung yêu cầu" data-bs-content="<?=esc_attr($require_content)?>" data-bs-html="true" data-bs-sanitize="false">Đề bài</button>
													<?php
												}
												?>
												</div>
												<div class="architecture-content">
												<?php
												if($architecture_data['content']!='') {
													$content = '<div class="copy-text">'.wp_get_the_content($architecture_data['content']).'</div><div class="text-end mb-3"><a class="zalo-copy btn btn-sm btn-primary" href="#">Copy</a></div>';
													?>
													<button type="button" class="btn-shadow btn btn-sm btn-danger fw-bold me-1" data-bs-toggle="popover" data-bs-title="Nội dung áp dụng" data-bs-content="<?=esc_attr($content)?>" data-bs-html="true" data-bs-sanitize="false">ÁP DỤNG</button>
													<?php
												}
												?>
												</div>
											</div>
											
											<div class="thumbnail-image position-absolute w-100 h-100 start-0 top-0 border-top border-bottom border-dark">
												<?php
												if(has_post_thumbnail( $architecture_id )) {
													echo get_the_post_thumbnail( $architecture_id, 'full' );
												} else {
													?>
													<div class="thumbnail-title d-flex w-100 h-100 align-items-center text-center justify-content-center">
														<?=nl2br(esc_textarea(get_post_meta($architecture_id, '_thumbnail_title', true)))?>
													</div>
													<?php
												}
												?>
											</div>
											
											<div class="architecture-control position-absolute bottom-0 end-0 m-1">
												<?php if(current_user_can('edit_architectures')) { ?>
													<div class="d-flex mt-2 justify-content-end">
														<button class="architecture-data btn btn-sm btn-info ms-1 dashicons-before dashicons-info-outline" type="button" data-bs-toggle="modal" data-bs-target="#architecture-data" data-architecture="<?=$architecture_id?>" data-architecture-title="<?php echo esc_attr(get_the_title( $architecture_id )); ?>">
														</button>
													</div>
													<div class="d-flex mt-2 justify-content-end">
														<button class="architecture-toggle btn btn-sm btn-danger text-yellow ms-1" type="button" data-aproject="<?=$current_aproject->term_id?>" data-architecture="<?=$architecture_id?>" data-architecture-title="<?php echo esc_attr(get_the_title( $architecture_id )); ?>" title="<?php echo (in_array($architecture_id, $architecture_removed))?'Sử dụng':'Loại bỏ'; ?>"></button>

														<button class="architecture-show btn btn-sm btn-danger text-yellow ms-1" type="button" data-aproject="<?=$current_aproject->term_id?>" data-architecture="<?=$architecture_id?>" data-architecture-title="<?php echo esc_attr(get_the_title( $architecture_id )); ?>" title="Ẩn/Hiện"></button>

														<a href="<?php echo get_edit_post_link( $architecture_id ); ?>" class="btn btn-sm btn-primary btn-shadow fw-bold ms-1" target="blank" title="Sửa chi tiết"><span class="dashicons dashicons-edit-page"></span></a>

														<button type="button" class="btn btn-sm btn-danger btn-shadow text-yellow fw-bold ms-1" data-bs-toggle="modal" data-bs-target="#edit-architecture" data-aproject="<?=$current_aproject->term_id?>" data-architecture="<?=$architecture_id?>" data-architecture-title="<?php echo esc_attr(get_the_title( $architecture_id )); ?>"><span class="dashicons dashicons-edit" title="Sửa nhanh"></span></button>
													</div>
												<?php } ?>
											</div>
											
											<div class="architecture-control position-absolute top-0 end-0 p-1 d-flex">
												<div class="zalo-link d-flex justify-content-end">
												<?php if($architecture_data['zalo']) { ?>
													<a class="btn btn-sm btn-danger btn-shadow fw-bold ms-1" href="<?=esc_url($architecture_data['zalo'])?>" target="_blank">Zalo</a>
												<?php } ?>
												<?php if($default['zalo']) { ?>
													<a class="btn btn-sm btn-primary btn-shadow fw-bold ms-1" href="<?=esc_url($default['zalo'])?>" target="_blank">Zalo</a>
												<?php } ?>
												</div>
											</div>
											
											<div class="architecture-control position-absolute start-0 bottom-0 p-1 z-3">
												<div class="d-flex">
													<div class="architecture-slides fw-bold text-uppercase pswp-gallery">
													<?php
													if($default['slides']) {
														$index = 0;
														foreach ($default['slides'] as $slide) {
															$src_full = wp_get_attachment_image_src( $slide['attachment_id'], 'full', false );
															if(!empty($src_full)) {
																?>
																<a class="<?php echo ($index==0)?'btn btn-sm btn-primary btn-shadow mt-2 me-1':'d-none'; ?>" href="<?=esc_url($src_full[0])?>" data-pswp-width="<?=$src_full[1]?>" data-pswp-height="<?=$src_full[2]?>">Slice</a>
																<?php
																$index++;
															}
														}
													}
													?>
													</div>
													<?php if($default['pcpath']) { ?>
													<a class="btn btn-sm btn-primary btn-shadow fw-bold me-1 mt-2" href="openfolder://open?path=<?=esc_attr($default['pcpath'])?>" target="_blank">Thư mục</a>
													<?php } ?>
												</div>
												<div class="d-flex mt-2">
													<?php
													if($default['url']) {
														$url_parse = parse_url($default['url']);
														if(isset($url_parse['path'])) {
															$folder_cat_slug = str_replace('/folder/', '', $url_parse['path']);
															?>
															<a class="media_url btn btn-sm btn-secondary btn-shadow fw-bold me-1" href="<?=esc_url($default['url'])?>" data-host="<?=esc_attr($url_parse['host'])?>" data-slug="<?=esc_attr($folder_cat_slug)?>" target="_blank">Media Gốc</a>
															<?php
														}
													}
													?>
													<div class="architecture-media me-1">
													<?php
													if($architecture_data['url0']) {
														$url_parse = parse_url($architecture_data['url0']);
														if(isset($url_parse['path'])) {
															$folder_cat_slug = str_replace('/folder/', '', $url_parse['path']);
															?>
															<a class="media_url media_url_specific btn btn-sm btn-secondary btn-shadow fw-bold" href="<?=esc_url($architecture_data['url0'])?>" data-host="<?=esc_attr($url_parse['host'])?>" data-slug="<?=esc_attr($folder_cat_slug)?>" target="_blank">Media</a>
															<?php
														}
													}
													?>
													</div>
												</div>
											</div>
										</div>
										<div class="architecture-info text-center px-1 pb-3">
											<div class="architecture-title pt-3 mb-1">
												<div class="text-green fs-5" title="<?php echo esc_attr(get_the_title( $architecture_id )); ?>"><?php echo esc_html(get_the_title( $architecture_id )); ?></div>
											</div>
											<?php
											if($default['phone']) {
												$phone_number_2 = sanitize_phone_number($default['phone']);
												?>
												<div class="architecture-phone mb-1 d-flex justify-content-center align-items-center flex-wrap">
													<span class="text-yellow fw-bold"><?php echo esc_html($default['phone']); ?></span>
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

											if($architecture_data['phone']) {
												$phone_number_2 = sanitize_phone_number($architecture_data['phone']);
												?>
												<div class="architecture-phone mb-1 d-flex justify-content-center align-items-center flex-wrap">
													<span class="text-red fw-bold"><?php echo esc_html($architecture_data['phone']); ?></span>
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

											if($architecture_data['phone2']) {
												$phone_number_2 = sanitize_phone_number($architecture_data['phone2']);
												?>
												<div class="architecture-phone mb-1 d-flex justify-content-center align-items-center flex-wrap">
													<span class="text-red fw-bold"><?php echo esc_html($architecture_data['phone2']); ?></span>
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

											if($architecture_data['phone3']) {
												$phone_number_2 = sanitize_phone_number($architecture_data['phone3']);
												?>
												<div class="architecture-phone mb-1 d-flex justify-content-center align-items-center flex-wrap">
													<span class="text-red fw-bold"><?php echo esc_html($architecture_data['phone3']); ?></span>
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

											if($architecture_data['phone4']) {
												$phone_number_2 = sanitize_phone_number($architecture_data['phone4']);
												?>
												<div class="architecture-phone mb-1 d-flex justify-content-center align-items-center flex-wrap">
													<span class="text-red fw-bold"><?php echo esc_html($architecture_data['phone4']); ?></span>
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

											if($architecture_data['phone5']) {
												$phone_number_2 = sanitize_phone_number($architecture_data['phone5']);
												?>
												<div class="architecture-phone mb-1 d-flex justify-content-center align-items-center flex-wrap">
													<span class="text-red fw-bold"><?php echo esc_html($architecture_data['phone5']); ?></span>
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

											if($default['note']) {
											?>
											<div class="architecture-note mt-2">
												<div class="text-yellow fw-bold"><?php echo esc_html($default['note']); ?></div>
											</div>
											<?php
											}

											if($architecture_data['note']) {
											?>
											<div class="architecture-note mt-2">
												<div class="text-red fw-bold"><?php echo esc_html($architecture_data['note']); ?></div>
											</div>
											<?php
											}

											if($architecture_data['url1']!='' || $architecture_data['url2']!='' || $architecture_data['url3']!='' || $architecture_data['url4']!='' || $architecture_data['url5']!='' || $architecture_data['url6']!='' || $architecture_data['url7']!='' || $architecture_data['url8']!='' || $architecture_data['url9']!='' || $architecture_data['url10']!='') {
											?>
											<div class="d-flex flex-wrap justify-content-center architecture-urls mb-2">
												<?php
												if($architecture_data['url1']) {
													?>
													<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($architecture_data['url1'])?>" target="_blank">Link 1</a>
													<?php
												}

												if($architecture_data['url2']) {
													?>
													<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($architecture_data['url2'])?>" target="_blank">Link 2</a>
													<?php
												}

												if($architecture_data['url3']) {
													?>
													<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($architecture_data['url3'])?>" target="_blank">Link 3</a>
													<?php
												}

												if($architecture_data['url4']) {
													?>
													<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($architecture_data['url4'])?>" target="_blank">Link 4</a>
													<?php
												}

												if($architecture_data['url5']) {
													?>
													<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($architecture_data['url5'])?>" target="_blank">Link 5</a>
													<?php
												}

												if($architecture_data['url6']) {
													?>
													<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($architecture_data['url6'])?>" target="_blank">Link 6</a>
													<?php
												}

												if($architecture_data['url7']) {
													?>
													<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($architecture_data['url7'])?>" target="_blank">Link 7</a>
													<?php
												}

												if($architecture_data['url8']) {
													?>
													<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($architecture_data['url8'])?>" target="_blank">Link 8</a>
													<?php
												}

												if($architecture_data['url9']) {
													?>
													<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($architecture_data['url9'])?>" target="_blank">Link 9</a>
													<?php
												}

												if($architecture_data['url10']) {
													?>
													<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($architecture_data['url10'])?>" target="_blank">Link 10</a>
													<?php
												}
												?>
											</div>
											<?php
											}
											
											if($default_files) {
											?>
											<div class="d-flex flex-wrap justify-content-center architecture-files mt-2">
												<?php
												if(isset($default_files['file1'])) {
													$file_url = wp_get_attachment_url($default_files['file1']['attachment_id']);
													?>
													<a class="btn btn-sm btn-primary my-1 mx-1" href="<?=esc_url($file_url)?>" target="_blank">File 1</a>
													<?php
												}
												if(isset($default_files['file2'])) {
													$file_url = wp_get_attachment_url($default_files['file2']['attachment_id']);
													?>
													<a class="btn btn-sm btn-primary my-1 mx-1" href="<?=esc_url($file_url)?>" target="_blank">File 2</a>
													<?php
												}
												if(isset($default_files['file3'])) {
													$file_url = wp_get_attachment_url($default_files['file3']['attachment_id']);
													?>
													<a class="btn btn-sm btn-primary my-1 mx-1" href="<?=esc_url($file_url)?>" target="_blank">File 3</a>
													<?php
												}
												if(isset($default_files['file4'])) {
													$file_url = wp_get_attachment_url($default_files['file4']['attachment_id']);
													?>
													<a class="btn btn-sm btn-primary my-1 mx-1" href="<?=esc_url($file_url)?>" target="_blank">File 4</a>
													<?php
												}
												if(isset($default_files['file5'])) {
													$file_url = wp_get_attachment_url($default_files['file5']['attachment_id']);
													?>
													<a class="btn btn-sm btn-primary my-1 mx-1" href="<?=esc_url($file_url)?>" target="_blank">File 5</a>
													<?php
												}
												if(isset($default_files['file6'])) {
													$file_url = wp_get_attachment_url($default_files['file6']['attachment_id']);
													?>
													<a class="btn btn-sm btn-primary my-1 mx-1" href="<?=esc_url($file_url)?>" target="_blank">File 6</a>
													<?php
												}
												if(isset($default_files['file7'])) {
													$file_url = wp_get_attachment_url($default_files['file7']['attachment_id']);
													?>
													<a class="btn btn-sm btn-primary my-1 mx-1" href="<?=esc_url($file_url)?>" target="_blank">File 7</a>
													<?php
												}
												if(isset($default_files['file8'])) {
													$file_url = wp_get_attachment_url($default_files['file8']['attachment_id']);
													?>
													<a class="btn btn-sm btn-primary my-1 mx-1" href="<?=esc_url($file_url)?>" target="_blank">File 8</a>
													<?php
												}
												if(isset($default_files['file9'])) {
													$file_url = wp_get_attachment_url($default_files['file9']['attachment_id']);
													?>
													<a class="btn btn-sm btn-primary my-1 mx-1" href="<?=esc_url($file_url)?>" target="_blank">File 9</a>
													<?php
												}
												if(isset($default_files['file10'])) {
													$file_url = wp_get_attachment_url($default_files['file10']['attachment_id']);
													?>
													<a class="btn btn-sm btn-primary my-1 mx-1" href="<?=esc_url($file_url)?>" target="_blank">File 10</a>
													<?php
												}
												?>
											</div>
											<?php } ?>

											<?php

											if($architecture_data['file1'] || $architecture_data['file2'] || $architecture_data['file3'] || $architecture_data['file4'] || $architecture_data['file5'] || $architecture_data['file6'] || $architecture_data['file7'] || $architecture_data['file8'] || $architecture_data['file9'] || $architecture_data['file10']) { ?>
											<div class="d-flex flex-wrap justify-content-center architecture-files mt-2">
												<?php
												if($architecture_data['file1']) {
													$file_url = wp_get_attachment_url($architecture_data['file1']);
													?>
													<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($file_url)?>" target="_blank">File 1</a>
													<?php
												}
												if($architecture_data['file2']) {
													$file_url = wp_get_attachment_url($architecture_data['file2']);
													?>
													<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($file_url)?>" target="_blank">File 2</a>
													<?php
												}
												if($architecture_data['file3']) {
													$file_url = wp_get_attachment_url($architecture_data['file3']);
													?>
													<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($file_url)?>" target="_blank">File 3</a>
													<?php
												}
												if($architecture_data['file4']) {
													$file_url = wp_get_attachment_url($architecture_data['file4']);
													?>
													<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($file_url)?>" target="_blank">File 4</a>
													<?php
												}
												if($architecture_data['file5']) {
													$file_url = wp_get_attachment_url($architecture_data['file5']);
													?>
													<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($file_url)?>" target="_blank">File 5</a>
													<?php
												}
												if($architecture_data['file6']) {
													$file_url = wp_get_attachment_url($architecture_data['file6']);
													?>
													<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($file_url)?>" target="_blank">File 6</a>
													<?php
												}
												if($architecture_data['file7']) {
													$file_url = wp_get_attachment_url($architecture_data['file7']);
													?>
													<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($file_url)?>" target="_blank">File 7</a>
													<?php
												}
												if($architecture_data['file8']) {
													$file_url = wp_get_attachment_url($architecture_data['file8']);
													?>
													<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($file_url)?>" target="_blank">File 8</a>
													<?php
												}
												if($architecture_data['file9']) {
													$file_url = wp_get_attachment_url($architecture_data['file9']);
													?>
													<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($file_url)?>" target="_blank">File 9</a>
													<?php
												}
												if($architecture_data['file10']) {
													$file_url = wp_get_attachment_url($architecture_data['file10']);
													?>
													<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($file_url)?>" target="_blank">File 10</a>
													<?php
												}
												?>
											</div>
											<?php } ?>
										</div>

										<button type="button" class="arrange-item btn btn-sm btn-warning dashicons-before dashicons-arrow-up-alt position-absolute start-0 bottom-0 ms-1 mb-1" data-direction="start" data-id="<?=$architecture_id?>" title="Đẩy lên đầu"></button>
										<button type="button" class="arrange-item btn btn-sm btn-warning dashicons-before dashicons-arrow-down-alt position-absolute end-0 bottom-0 me-1 mb-1" data-direction="end" data-id="<?=$architecture_id?>" title="Đẩy xuống cuối"></button>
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