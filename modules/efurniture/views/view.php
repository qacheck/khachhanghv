<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

$shortcode = $this; // module hiện tại (Shortcode_Module::render)

/**
 * @var array $atts
 */
global $current_client;

$efurniture_cats = get_terms(['taxonomy' => 'efurniture_cat','parent'=>0]);

if($efurniture_cats && $current_client) {

	$efurniture_hide = get_term_meta($current_client->term_id, 'efurniture_hide', true);
	if(empty($efurniture_hide)) $efurniture_hide = [];

	$efurniture_removed = get_term_meta($current_client->term_id, 'efurniture_removed', true);
	if(empty($efurniture_removed)) $efurniture_removed = [];

	$data = $shortcode->get_data($current_client->term_id);
	?>
	<div class="fw-shortcode-efurnitures">
		<div class="accordion">
		<?php
		foreach ($efurniture_cats as $key => $value) {
		?>
		<section class="accordion-item mb-3">
			<h2 class="accordion-header" id="accordion-header-<?=$value->term_id?>">
				<button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#panels-<?=$value->term_id?>" aria-expanded="true" aria-controls="panels-<?=$value->term_id?>"><?=esc_html($value->name)?></button>
			</h2>
			<div id="panels-<?=$value->term_id?>" class="accordion-collapse collapse show">
  				<div class="accordion-body">
					<div class="row items justify-content-center<?php if(!wp_is_mobile()) { ?> efurniture-sortable<?php } ?>">
					<?php
					$efurnitures = get_posts([
						'post_type' => 'efurniture',
						'posts_per_page' => -1,
						'post_status' => 'publish',
						'fields' => 'ids',
						'tax_query' => [
							'cat' => [
								'taxonomy' => 'efurniture_cat',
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
					if($efurnitures) {
						foreach($efurnitures as $efurniture_id) {
							$default_data = $shortcode->get_default_data($efurniture_id);

							$efurniture_data = $shortcode->get_efurniture_data_from_data($efurniture_id, $data);

							$item_class = '';

							if(in_array($efurniture_id, $efurniture_hide)) {
								$item_class .= ' active';
							}

							if(in_array($efurniture_id, $efurniture_removed)) {
								$item_class .= ' removed';
							}
							?>
							<div class="col-lg-3 col-md-6 estimate-item efurniture-item efurniture-item-<?=$efurniture_id?> mb-4<?=$item_class?>" data-id="<?=$efurniture_id?>">
								<div class="efurniture efurniture-<?=$efurniture_id?> border border-dark h-100 bg-black position-relative pb-5">
									<div class="row g-0 progressing-bar efurniture-progress text-center text-yellow">
										<div class="col estimate-required efurniture-required">
										<?php
										if($efurniture_data['required']!='') {
											?>
											<div class="bg-danger" title="<?=esc_attr($efurniture_data['required_label'])?>">
												<?php echo esc_html(date('d/m', strtotime($efurniture_data['required']))); ?>
											</div>
											<?php
										}
										?>
										</div>
										<div class="col estimate-received efurniture-received">
											<?php
											if($efurniture_data['received']!='') {
												?>
												<div class="bg-danger" title="<?=esc_attr($efurniture_data['received_label'])?>">
													<?php echo esc_html(date('d/m', strtotime($efurniture_data['received']))); ?>
												</div>
												<?php
											}
											?>
										</div>
										<div class="col estimate-completed efurniture-completed">
											<?php
											if($efurniture_data['completed']!='') {
												?>
												<div class="bg-danger" title="<?=esc_attr($efurniture_data['completed_label'])?>">
													<?php echo esc_html(date('d/m', strtotime($efurniture_data['completed']))); ?>
												</div>
												<?php
											}
											?>
										</div>
										<div class="col estimate-sent efurniture-sent">
											<?php
											if($efurniture_data['sent']!='') {
												?>
												<div class="bg-danger" title="<?=esc_attr($efurniture_data['sent_label'])?>">
													<?php echo esc_html(date('d/m', strtotime($efurniture_data['sent']))); ?>
												</div>
												<?php
											}
											?>
										</div>	
									</div>
									<div class="efurniture-thumbnail position-relative">
										<div class="efurniture-control position-absolute top-0 start-0 p-1 z-3 d-flex flex-wrap">
											<div class="efurniture-require-content">
											<?php
											if($default_data['content']!='') {
												$efurniture_content = '<div class="copy-text">'.wp_format_content($default_data['content']).'</div><div class="text-end mb-3">';

												if(isset($default_data['content_voice']['attachment_id'])) {
													$efurniture_content .= '<div class="require-content-voice d-flex">'.wp_audio_shortcode(['src'=>$default_data['content_voice']['url'], 'preload'  => 'none', 'class'=>'wp-audio-shortcode', 'style'=>'width: 300px;']);

													$efurniture_content .= '<a href="'.admin_url("admin-ajax.php").'?action=force_download_attachment&id='.$default_data['content_voice']['attachment_id'].'" download class="audio-download d-flex align-items-center px-2 text-white"><span class="dashicons dashicons-download" target="_blank"></span></a></div>';
												}

												$efurniture_content .= '<a class="zalo-copy btn btn-sm btn-primary" href="#">Copy</a></div>';
												?>
												<button type="button" class="btn-shadow btn btn-sm btn-primary fw-bold me-1" data-bs-toggle="popover"<?php echo (isset($default_data['content_voice']['attachment_id']))?' data-bs-custom-class="popover-has-voice"':''?> data-bs-title="Nội dung yêu cầu" data-bs-content="<?=esc_attr($efurniture_content)?>" data-bs-html="true" data-bs-sanitize="false">Đề bài</button>
												<?php
											}
											?>
											</div>
											<div class="required-content">
											<?php
										
											if($efurniture_data['required_content']!='') {
												$required_content = '<div class="copy-text">'.wp_get_the_content($efurniture_data['required_content']).'</div><div class="text-end mb-3"><a class="zalo-copy btn btn-sm btn-primary" href="#">Copy</a></div>';
												?>
												<button type="button" class="btn-shadow btn btn-sm btn-danger fw-bold me-1" data-bs-toggle="popover" data-bs-title="Nội dung áp dụng" data-bs-content="<?=esc_attr($required_content)?>" data-bs-html="true" data-bs-sanitize="false">ÁP DỤNG</button>
												<?php
											}
											?>
											</div>
											
											<div class="w-100 pt-2">
												<div class="file-download my-1">
												<?php
												if($efurniture_data['file_id']!='') {
													$attachment_url = wp_get_attachment_url($efurniture_data['file_id']);
													if($attachment_url) {
													?>
													<a class="btn-shadow btn btn-sm btn-danger fw-bold me-1" href="<?=esc_url($attachment_url)?>" target="_blank">DỰ TOÁN</a>
													<?php
													}
												} elseif(isset($default_data['file']['attachment_id'])) {
													$attachment_url = wp_get_attachment_url($default_data['file']['attachment_id']);
													if($attachment_url) {
													?>
													<a class="btn-shadow btn btn-sm btn-primary fw-bold me-1" href="<?=esc_url($attachment_url)?>" target="_blank">DỰ TOÁN</a>
													<?php
													}
												}
												?>
												</div>
												<?php
												if(isset($default_data['profile']['attachment_id'])) {
													$efurniture_profile_url = wp_get_attachment_url($default_data['profile']['attachment_id']);
													if($efurniture_profile_url) {
													?>
													<div class="my-1"><a class="btn-shadow btn btn-sm btn-primary fw-bold" href="<?=esc_url($efurniture_profile_url)?>" target="_blank">HSNL</a></div>
													<?php
													}
												}

												if(isset($default_data['sample']['attachment_id'])) {
													$efurniture_sample_url = wp_get_attachment_url($default_data['sample']['attachment_id']);
													if($efurniture_sample_url) {
													?>
													<div class="my-1"><a class="btn-shadow btn btn-sm btn-primary fw-bold" href="<?=esc_url($efurniture_sample_url)?>" target="_blank">NHÀ MẪU</a></div>
													<?php
													}
												}

												if(isset($default_data['contract']['attachment_id'])) {
													$efurniture_contract_url = wp_get_attachment_url($default_data['contract']['attachment_id']);
													if($efurniture_contract_url) {
													?>
													<div class="my-1"><a class="btn-shadow btn btn-sm btn-primary fw-bold" href="<?=esc_url($efurniture_contract_url)?>" target="_blank">HỢP ĐỒNG</a></div>
													<?php
													}
												}
												?>	
											</div>
										</div>
										<div class="thumbnail-image position-absolute w-100 h-100 start-0 top-0 border-top border-bottom border-dark">
											<?php
											if(has_post_thumbnail( $efurniture_id )) {
												echo get_the_post_thumbnail( $efurniture_id, 'full' );
											} else {
												?>
												<div class="thumbnail-title d-flex w-100 h-100 align-items-center text-center justify-content-center">
													<?=nl2br(esc_textarea(get_post_meta($efurniture_id, '_thumbnail_title', true)))?>
												</div>
												<?php
											}
											?>
										</div>

										<div class="efurniture-control position-absolute bottom-0 end-0 m-1">
											<?php if(current_user_can('edit_efurnitures')) { ?>
											<div class="d-flex mt-2 justify-content-end">
												<button class="efurniture-data btn btn-sm btn-info ms-1 dashicons-before dashicons-info-outline" type="button" data-bs-toggle="modal" data-bs-target="#efurniture-data" data-efurniture="<?=$efurniture_id?>" data-efurniture-title="<?php echo esc_attr(get_the_title( $efurniture_id )); ?>">
												</button>
											</div>
											<div class="d-flex mt-2 justify-content-end">
												<button class="efurniture-toggle btn btn-sm btn-danger ms-1" type="button" data-client="<?=$current_client->term_id?>" data-efurniture="<?=$efurniture_id?>" data-efurniture-title="<?php echo esc_attr(get_the_title( $efurniture_id )); ?>" title="<?php echo (in_array($efurniture_id, $efurniture_removed))?'Sử dụng':'Loại bỏ'; ?>"></button>

												<button class="efurniture-hide btn btn-sm btn-danger text-yellow ms-1" type="button" data-client="<?=$current_client->term_id?>" data-efurniture="<?=$efurniture_id?>" data-efurniture-title="<?php echo esc_attr(get_the_title( $efurniture_id )); ?>" title="Ẩn/Hiện"></button>

												<a href="<?php echo get_edit_post_link( $efurniture_id ); ?>" class="btn btn-sm btn-primary btn-shadow fw-bold ms-1" target="blank" title="Sửa chi tiết"><span class="dashicons dashicons-edit-page"></span></a>
												
												<button type="button" class="btn btn-sm btn-danger btn-shadow text-yellow fw-bold ms-1" data-bs-toggle="modal" data-bs-target="#edit-efurniture" data-client="<?=$current_client->term_id?>" data-efurniture="<?=$efurniture_id?>" data-efurniture-title="<?php echo esc_attr(get_the_title( $efurniture_id )); ?>"><span class="dashicons dashicons-edit" title="Sửa nhanh"></span></button>
											</div>
											<?php } ?>
										</div>
										
										<div class="efurniture-control zalo-link position-absolute top-0 end-0 p-1 d-flex">
										<?php if($efurniture_data['zalo']) { ?>
											<a class="btn btn-sm btn-danger btn-shadow fw-bold ms-1" href="<?=esc_url($efurniture_data['zalo'])?>" target="_blank">Zalo</a>
										<?php } ?>
										<?php if($default_data['zalo']) { ?>
											<a class="btn btn-sm btn-primary btn-shadow fw-bold ms-1" href="<?=esc_url($default_data['zalo'])?>" target="_blank">Zalo</a>
										<?php } ?>
										</div>

										<div class="efurniture-control position-absolute start-0 bottom-0 p-1 z-3 d-flex">
											<?php if($default_data['url']) { ?>
											<a class="btn btn-sm btn-primary btn-shadow fw-bold me-1" href="<?=esc_url($default_data['url'])?>" target="_blank">Gốc</a>
											<?php } ?>
											<?php if($default_data['pcpath']) { ?>
											<a class="btn btn-sm btn-primary btn-shadow fw-bold me-1" href="openfolder://open?path=<?=esc_attr($default_data['pcpath'])?>" target="_blank">Thư mục</a>
											<?php } ?>
										</div>
									</div>
									<div class="efurniture-info text-center px-1">
										<div class="efurniture-title pt-3 mb-1 fs-5 text-green text-uppercase">
											<?php echo esc_html(get_the_title( $efurniture_id )); ?>
										</div>
										
										<?php
										$efurniture_value = ($efurniture_data['value']!='')?$efurniture_data['value']:$default_data['value'];
										if($efurniture_value!='') {
											$phone_number_2 = sanitize_phone_number($efurniture_value);
											?>
											<div class="efurniture-value mb-1 d-flex justify-content-center align-items-center flex-wrap">
												<span class="text-<?=(($efurniture_data['value']!='')?'red':'yellow')?> fw-bold"><?php echo esc_html($efurniture_value); ?></span>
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

										$efurniture_unit = ($efurniture_data['unit']!='')?$efurniture_data['unit']:$default_data['unit'];
										if($efurniture_unit) {
										?>
										<div class="efurniture-unit mb-1">
											<div class="text-<?=(($efurniture_data['unit']!='')?'red':'yellow')?> fw-bold"><?php echo esc_html($efurniture_unit); ?></div>
										</div>
										<?php
										}
										?>

										<div class="d-flex flex-wrap justify-content-center efurniture-url mb-3">
											<?php
											if($efurniture_data['file1']) {
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1 text-yellow" href="<?=esc_url(wp_get_attachment_url($efurniture_data['file1']))?>" target="_blank">Slice 1</a>
												<?php
											}
											if(isset($efurniture_data['url']) && $efurniture_data['url']) {
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($efurniture_data['url'])?>" target="_blank">Link 1</a>
												<?php
											}
											if($efurniture_data['file2']) {
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1 text-yellow" href="<?=esc_url(wp_get_attachment_url($efurniture_data['file2']))?>" target="_blank">Slice 2</a>
												<?php
											}
											if(isset($efurniture_data['url2']) && $efurniture_data['url2']) {
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($efurniture_data['url2'])?>" target="_blank">Link 2</a>
												<?php
											}
											if($efurniture_data['file3']) {
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1 text-yellow" href="<?=esc_url(wp_get_attachment_url($efurniture_data['file3']))?>" target="_blank">Slice 3</a>
												<?php
											}
											if(isset($efurniture_data['url3']) && $efurniture_data['url3']) {
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($efurniture_data['url3'])?>" target="_blank">Link 3</a>
												<?php
											}
											if($efurniture_data['file4']) {
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1 text-yellow" href="<?=esc_url(wp_get_attachment_url($efurniture_data['file4']))?>" target="_blank">Slice 4</a>
												<?php
											}
											if(isset($efurniture_data['url4']) && $efurniture_data['url4']) {
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($efurniture_data['url4'])?>" target="_blank">Link 4</a>
												<?php
											}
											if($efurniture_data['file5']) {
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1 text-yellow" href="<?=esc_url(wp_get_attachment_url($efurniture_data['file5']))?>" target="_blank">Slice 5</a>
												<?php
											}
											if(isset($efurniture_data['url5']) && $efurniture_data['url5']) {
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($efurniture_data['url5'])?>" target="_blank">Link 5</a>
												<?php
											}
											if($efurniture_data['file6']) {
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1 text-yellow" href="<?=esc_url(wp_get_attachment_url($efurniture_data['file6']))?>" target="_blank">Slice 6</a>
												<?php
											}
											if(isset($efurniture_data['url6']) && $efurniture_data['url6']) {
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($efurniture_data['url6'])?>" target="_blank">Link 6</a>
												<?php
											}
											if($efurniture_data['file7']) {
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1 text-yellow" href="<?=esc_url(wp_get_attachment_url($efurniture_data['file7']))?>" target="_blank">Slice 7</a>
												<?php
											}
											if(isset($efurniture_data['url7']) && $efurniture_data['url7']) {
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($efurniture_data['url7'])?>" target="_blank">Link 7</a>
												<?php
											}
											if($efurniture_data['file8']) {
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1 text-yellow" href="<?=esc_url(wp_get_attachment_url($efurniture_data['file8']))?>" target="_blank">Slice 8</a>
												<?php
											}
											if(isset($efurniture_data['url8']) && $efurniture_data['url8']) {
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($efurniture_data['url8'])?>" target="_blank">Link 8</a>
												<?php
											}
											if($efurniture_data['file9']) {
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1 text-yellow" href="<?=esc_url(wp_get_attachment_url($efurniture_data['file9']))?>" target="_blank">Slice 9</a>
												<?php
											}
											if(isset($efurniture_data['url9']) && $efurniture_data['url9']) {
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($efurniture_data['url9'])?>" target="_blank">Link 9</a>
												<?php
											}
											if($efurniture_data['file10']) {
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1 text-yellow" href="<?=esc_url(wp_get_attachment_url($efurniture_data['file10']))?>" target="_blank">Slice 10</a>
												<?php
											}
											if(isset($efurniture_data['url10']) && $efurniture_data['url10']) {
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($efurniture_data['url10'])?>" target="_blank">Link 10</a>
												<?php
											}
											?>
										</div>
									</div>

									<button type="button" class="arrange-item btn btn-sm btn-warning dashicons-before dashicons-arrow-up-alt position-absolute start-0 bottom-0 ms-1 mb-1" data-direction="start" data-id="<?=$efurniture_id?>" title="Đẩy lên đầu"></button>
									<button type="button" class="arrange-item btn btn-sm btn-warning dashicons-before dashicons-arrow-down-alt position-absolute end-0 bottom-0 me-1 mb-1" data-direction="end" data-id="<?=$efurniture_id?>" title="Đẩy xuống cuối"></button>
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