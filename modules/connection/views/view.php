<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

$shortcode = $this; // module hiện tại (Shortcode_Module::render)

/**
 * @var array $atts
 */
global $current_ocontractor;

$connection_cats = get_terms(['taxonomy' => 'connection_cat','parent'=>0]);

if($connection_cats && $current_ocontractor) {

	$connection_show = get_term_meta($current_ocontractor->term_id, 'connection_show', true);
	if(empty($connection_show)) $connection_show = [];

	$connection_removed = get_term_meta($current_ocontractor->term_id, 'connection_removed', true);
	if(empty($connection_removed)) $connection_removed = [];

	$data = $shortcode->get_data($current_ocontractor->term_id);

	?>
	<div class="fw-shortcode-connections">
		<div class="accordion">
		<?php
		foreach ($connection_cats as $key => $cate) {
		?>
		<section class="accordion-item mb-3">
			<h2 class="accordion-header" id="accordion-header-<?=$cate->term_id?>">
				<button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#panels-<?=$cate->term_id?>" aria-expanded="true" aria-controls="panels-<?=$cate->term_id?>"><?=esc_html($cate->name)?></button>
			</h2>
			<div id="panels-<?=$cate->term_id?>" class="accordion-collapse collapse show">
  				<div class="accordion-body">
					<div class="row items justify-content-center<?php if(!wp_is_mobile()) { ?> connection-sortable<?php } ?>">
					<?php
					$connections = get_posts([
						'post_type' => 'connection',
						'posts_per_page' => -1,
						'post_status' => 'publish',
						'fields' => 'ids',
						'tax_query' => [
							'cat' => [
								'taxonomy' => 'connection_cat',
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
					if($connections) {
						
						foreach($connections as $connection_id) {
							$default_data = $shortcode->get_default_data($connection_id);

							$default_files = [];
							
							if($default_data['file1']) $default_files['file1'] = $default_data['file1'];
							if($default_data['file2']) $default_files['file2'] = $default_data['file2'];
							if($default_data['file3']) $default_files['file3'] = $default_data['file3'];
							if($default_data['file4']) $default_files['file4'] = $default_data['file4'];
							if($default_data['file5']) $default_files['file5'] = $default_data['file5'];

							$connection_data = $shortcode->get_connection_data_from_data($connection_id, $data);

							$item_class = '';

							if(in_array($connection_id, $connection_show)) {
								$item_class .= ' active';
							}

							if(in_array($connection_id, $connection_removed)) {
								$item_class .= ' removed';
							}
							?>
							<div class="col-lg-3 col-md-6 connection-item connection-item-<?=$connection_id?> mb-4<?=$item_class?>" data-id="<?=$connection_id?>">
								<div class="connection connection-<?=$connection_id?> border border-dark h-100 bg-black position-relative pb-5">
									<div class="row g-0 progressing-bar connection-progress text-center text-yellow">
										<div class="col connection-proc1">
										<?php
										if($connection_data['proc1']!='') {
											?>
											<div class="bg-danger" title="<?=esc_attr($connection_data['proc1_label'])?>">
												<?php echo esc_html(date('d/m', strtotime($connection_data['proc1']))); ?>
											</div>
											<?php
										}
										?>
										</div>
										<div class="col connection-proc2">
											<?php
											if($connection_data['proc2']!='') {
												?>
												<div class="bg-danger" title="<?=esc_attr($connection_data['proc2_label'])?>">
													<?php echo esc_html(date('d/m', strtotime($connection_data['proc2']))); ?>
												</div>
												<?php
											}
											?>
										</div>
										<div class="col connection-proc3">
											<?php
											if($connection_data['proc3']!='') {
												?>
												<div class="bg-danger" title="<?=esc_attr($connection_data['proc3_label'])?>">
													<?php echo esc_html(date('d/m', strtotime($connection_data['proc3']))); ?>
												</div>
												<?php
											}
											?>
										</div>
										<div class="col connection-proc4">
											<?php
											if($connection_data['proc4']!='') {
												?>
												<div class="bg-danger" title="<?=esc_attr($connection_data['proc4_label'])?>">
													<?php echo esc_html(date('d/m', strtotime($connection_data['proc4']))); ?>
												</div>
												<?php
											}
											?>
										</div>	
									</div>
									<div class="connection-thumbnail position-relative">
										<div class="connection-images position-absolute w-100 h-100<?php echo ($connection_data['images'])?' z-2':''; ?>">
											<?php
											if($connection_data['images']) {
												$index = 0;
												foreach ($connection_data['images'] as $attachment_id) {
													$full_src = wp_get_attachment_image_src( $attachment_id, 'full' );
													if(!empty($full_src)) {
														?>
														<a class="<?php echo ($index>0)?'d-none':'d-block w-100 h-100'; ?>" href="<?php echo esc_url($full_src[0]); ?>" data-pswp-width="<?=absint($full_src[1])?>" data-pswp-height="<?=absint($full_src[2])?>">
															<?php if($index==0) echo wp_get_attachment_image( $attachment_id, 'large', false, ['class'=>'object-fit-cover w-100 h-100'] ); ?>
														</a>
														<?php
														$index++;
													}
												}
											}
											?>
										</div>
										<div class="connection-control position-absolute top-0 start-0 p-1 z-3 d-flex flex-wrap">
											<div class="connection-default-content">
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
											<div class="connection-content">
											<?php
										
											if($connection_data['content']!='') {
												$content = '<div class="copy-text">'.wp_get_the_content($connection_data['content']).'</div><div class="text-end mb-3"><a class="zalo-copy btn btn-sm btn-primary" href="#">Copy</a></div>';
												?>
												<button type="button" class="btn-shadow btn btn-sm btn-danger fw-bold me-1" data-bs-toggle="popover" data-bs-title="Nội dung áp dụng" data-bs-content="<?=esc_attr($content)?>" data-bs-html="true" data-bs-sanitize="false">ÁP DỤNG</button>
												<?php
											}
											?>
											</div>
											<div class="w-100 mt-2">
												<div class="file-download">
												<?php
												if($connection_data['file_id']!='') {
													$attachment_url = wp_get_attachment_url($connection_data['file_id']);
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
											if(has_post_thumbnail( $connection_id )) {
												echo get_the_post_thumbnail( $connection_id, 'full' );
											} else {
												?>
												<div class="thumbnail-title d-flex w-100 h-100 align-items-center text-center justify-content-center">
													<?=nl2br(esc_textarea(get_post_meta($connection_id, '_thumbnail_title', true)))?>
												</div>
												<?php
											}
											?>
										</div>

										<div class="connection-control position-absolute bottom-0 end-0 m-1 z-3">
										<?php if(current_user_can('edit_connections')) { ?>
											<div class="d-flex justify-content-end mb-2">
												<button class="push-to-top btn btn-sm btn-warning ms-1" type="button" data-cate="<?=$cate->term_id?>" data-connection="<?=$connection_id?>" title="Đẩy lên"><span class="dashicons dashicons-arrow-up-alt"></span></button>
												<button class="connection-data btn btn-sm btn-info ms-1 dashicons-before dashicons-info-outline" type="button" data-bs-toggle="modal" data-bs-target="#connection-data" data-connection="<?=$connection_id?>" data-connection-title="<?php echo esc_attr(get_the_title( $connection_id )); ?>">
													</button>
											</div>
											<div class="d-flex justify-content-end">
												<button class="connection-toggle btn btn-sm btn-danger text-yellow ms-1" type="button" data-ocontractor="<?=$current_ocontractor->term_id?>" data-connection="<?=$connection_id?>" data-connection-title="<?php echo esc_attr(get_the_title( $connection_id )); ?>" title="<?php echo (in_array($connection_id, $connection_removed))?'Sử dụng':'Loại bỏ'; ?>"></button>

												<button class="connection-show btn btn-sm btn-danger text-yellow ms-1" type="button" data-ocontractor="<?=$current_ocontractor->term_id?>" data-connection="<?=$connection_id?>" data-connection-title="<?php echo esc_attr(get_the_title( $connection_id )); ?>" title="Ẩn/Hiện"></button>

												<a href="<?php echo get_edit_post_link( $connection_id ); ?>" class="btn btn-sm btn-primary btn-shadow fw-bold ms-1" target="blank" title="Sửa chi tiết"><span class="dashicons dashicons-edit-page"></span></a>
											
												<button type="button" class="btn btn-sm btn-danger btn-shadow text-yellow fw-bold ms-1" data-bs-toggle="modal" data-bs-target="#edit-connection" data-ocontractor="<?=$current_ocontractor->term_id?>" data-connection="<?=$connection_id?>" data-connection-title="<?php echo esc_attr(get_the_title( $connection_id )); ?>"><span class="dashicons dashicons-edit" title="Sửa nhanh"></span></button>
											</div>
										<?php } ?>
										</div>
										
										<div class="connection-control zalo-link position-absolute top-0 end-0 p-1 d-flex z-3">
										<?php if($connection_data['zalo']) { ?>
											<a class="btn btn-sm btn-danger btn-shadow fw-bold ms-1" href="<?=esc_url($connection_data['zalo'])?>" target="_blank">Zalo</a>
										<?php } ?>
										<?php if($default_data['zalo']) { ?>
											<a class="btn btn-sm btn-primary btn-shadow fw-bold ms-1" href="<?=esc_url($default_data['zalo'])?>" target="_blank">Zalo</a>
										<?php } ?>
										</div>

										<div class="connection-control position-absolute start-0 bottom-0 p-1 z-3">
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
												<div class="connection-media">
												<?php
												if($connection_data['media']) {
													$url_parse = parse_url($connection_data['media']);
													if(isset($url_parse['path'])) {
														$folder_cat_slug = str_replace('/folder/', '', $url_parse['path']);
														?>
														<a class="media_url media_url_specific btn btn-sm btn-secondary btn-shadow fw-bold me-1 mt-2" href="<?=esc_url($connection_data['media'])?>" data-host="<?=esc_attr($url_parse['host'])?>" data-slug="<?=esc_attr($folder_cat_slug)?>" target="_blank">Media</a>
														<?php
													}
												}
												?>
												</div>
											</div>
										</div>
									</div>
									<div class="connection-info text-center px-1 pb-2">
										<div class="connection-title pt-3 mb-1 fs-5 text-green text-uppercase">
											<?php echo esc_html(get_the_title( $connection_id )); ?>
										</div>
										<?php

										if($default_data['phone']) {
											$phone_number_2 = sanitize_phone_number($default_data['phone']);
											?>
											<div class="connection-phone mb-1 d-flex justify-content-center align-items-center flex-wrap">
												<span class="text-yellow fw-bold"><?php echo esc_html($default_data['phone']); ?></span>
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

										if($connection_data['phone1']) {
											$phone_number_2 = sanitize_phone_number($connection_data['phone1']);
											?>
											<div class="connection-phone mb-1 d-flex justify-content-center align-items-center flex-wrap">
												<span class="text-red fw-bold"><?php echo esc_html($connection_data['phone1']); ?></span>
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

										if($connection_data['phone2']) {
											$phone_number_2 = sanitize_phone_number($connection_data['phone2']);
											?>
											<div class="connection-phone mb-1 d-flex justify-content-center align-items-center flex-wrap">
												<span class="text-red fw-bold"><?php echo esc_html($connection_data['phone2']); ?></span>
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

										if($connection_data['phone3']) {
											$phone_number_2 = sanitize_phone_number($connection_data['phone3']);
											?>
											<div class="connection-phone mb-1 d-flex justify-content-center align-items-center flex-wrap">
												<span class="text-red fw-bold"><?php echo esc_html($connection_data['phone3']); ?></span>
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

										if($connection_data['phone4']) {
											$phone_number_2 = sanitize_phone_number($connection_data['phone4']);
											?>
											<div class="connection-phone mb-1 d-flex justify-content-center align-items-center flex-wrap">
												<span class="text-red fw-bold"><?php echo esc_html($connection_data['phone4']); ?></span>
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

										if($connection_data['phone5']) {
											$phone_number_2 = sanitize_phone_number($connection_data['phone5']);
											?>
											<div class="connection-phone mb-1 d-flex justify-content-center align-items-center flex-wrap">
												<span class="text-red fw-bold"><?php echo esc_html($connection_data['phone5']); ?></span>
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

										if($default_data['note']) {
										?>
										<div class="cservice-note mt-2">
											<div class="text-yellow fw-bold"><?php echo esc_html($default_data['note']); ?></div>
										</div>
										<?php
										}

										if($connection_data['note']) {
										?>
										<div class="cservice-note mt-2">
											<div class="text-red fw-bold"><?php echo esc_html($connection_data['note']); ?></div>
										</div>
										<?php
										}


										if($default_files) {
										?>
										<div class="d-flex flex-wrap justify-content-center connection-files mt-2">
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
											?>
										</div>
										<?php 
										}

										if($connection_data['file1'] || $connection_data['file2'] || $connection_data['file3'] || $connection_data['file4'] || $connection_data['file5']) { ?>
										<div class="d-flex flex-wrap justify-content-center connection-files mt-2">
											<?php
											if($connection_data['file1']) {
												$file_url = wp_get_attachment_url($connection_data['file1']);
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($file_url)?>" target="_blank">File 1</a>
												<?php
											}
											if($connection_data['file2']) {
												$file_url = wp_get_attachment_url($connection_data['file2']);
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($file_url)?>" target="_blank">File 2</a>
												<?php
											}
											if($connection_data['file3']) {
												$file_url = wp_get_attachment_url($connection_data['file3']);
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($file_url)?>" target="_blank">File 3</a>
												<?php
											}
											if($connection_data['file4']) {
												$file_url = wp_get_attachment_url($connection_data['file4']);
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($file_url)?>" target="_blank">File 4</a>
												<?php
											}
											if($connection_data['file5']) {
												$file_url = wp_get_attachment_url($connection_data['file5']);
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($file_url)?>" target="_blank">File 5</a>
												<?php
											}
											?>
										</div>
										<?php } ?>
									</div>

									<button type="button" class="arrange-item btn btn-sm btn-warning dashicons-before dashicons-arrow-up-alt position-absolute start-0 bottom-0 ms-1 mb-1" data-direction="start" data-id="<?=$connection_id?>" title="Đẩy lên đầu"></button>
									<button type="button" class="arrange-item btn btn-sm btn-warning dashicons-before dashicons-arrow-down-alt position-absolute end-0 bottom-0 me-1 mb-1" data-direction="end" data-id="<?=$connection_id?>" title="Đẩy xuống cuối"></button>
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