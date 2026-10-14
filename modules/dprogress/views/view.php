<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

$shortcode = $this; // module hiện tại (Shortcode_Module::render)

/**
 * @var array $atts
 */
global $current_client;

$dprogress_cats = get_terms(['taxonomy' => 'dprogress_cat','parent'=>0]);

if($dprogress_cats && $current_client) {

	$dprogress_hide = get_term_meta($current_client->term_id, 'dprogress_hide', true);
	if(empty($dprogress_hide)) $dprogress_hide = [];

	$dprogress_removed = get_term_meta($current_client->term_id, 'dprogress_removed', true);
	if(empty($dprogress_removed)) $dprogress_removed = [];

	$data = $shortcode->get_data($current_client->term_id);
	?>
	<div class="fw-shortcode-dprogresss">
		<div class="accordion">
		<?php
		foreach ($dprogress_cats as $key => $value) {
			$dprogresss = get_posts([
				'post_type' => 'dprogress',
				'posts_per_page' => -1,
				'post_status' => 'publish',
				'fields' => 'ids',
				'tax_query' => [
					'cat' => [
						'taxonomy' => 'dprogress_cat',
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

			if($dprogresss) {
			?>
			<section class="accordion-item mb-3">
				<h2 class="accordion-header" id="accordion-header-<?=$value->term_id?>">
					<button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#panels-<?=$value->term_id?>" aria-expanded="true" aria-controls="panels-<?=$value->term_id?>"><?=esc_html($value->name)?></button>
				</h2>
				<div id="panels-<?=$value->term_id?>" class="accordion-collapse collapse show">
	  				<div class="accordion-body">
						<div class="row items justify-content-center<?php if(!wp_is_mobile()) { ?> dprogress-sortable<?php } ?>">
						<?php
						foreach($dprogresss as $dprogress_id) {
							$default_data = $shortcode->get_default_data($dprogress_id);

							$dprogress_data = $shortcode->item_data_from_data($dprogress_id, $data );

							$item_class = '';

							if(in_array($dprogress_id, $dprogress_hide)) {
								$item_class .= ' active';
							}

							if(in_array($dprogress_id, $dprogress_removed)) {
								$item_class .= ' removed';
							}
							?>
							<div class="col-lg-3 col-md-6 estimate-item dprogress-item dprogress-item-<?=$dprogress_id?> mb-4<?=$item_class?>" data-id="<?=$dprogress_id?>">
								<div class="dprogress dprogress-<?=$dprogress_id?> border border-dark h-100 bg-black position-relative">
									<div class="row g-0 progressing-bar dprogress-progress text-center text-yellow">
										<div class="col estimate-required dprogress-required">
											<?php
											if($dprogress_data['required']!='') {
												?>
												<div class="bg-danger" title="<?=esc_attr($dprogress_data['required_label'])?>">
													<?php echo esc_html(date('d/m', strtotime($dprogress_data['required']))); ?>
												</div>
												<?php
											}
											?>
										</div>
										<div class="col estimate-received dprogress-received">
											<?php
											if($dprogress_data['received']!='') {
												?>
												<div class="bg-danger" title="<?=esc_attr($dprogress_data['received_label'])?>">
													<?php echo esc_html(date('d/m', strtotime($dprogress_data['received']))); ?>
												</div>
												<?php
											}
											?>
										</div>
										<div class="col estimate-completed dprogress-completed">
											<?php
											if($dprogress_data['completed']!='') {
												?>
												<div class="bg-danger" title="<?=esc_attr($dprogress_data['completed_label'])?>">
													<?php echo esc_html(date('d/m', strtotime($dprogress_data['completed']))); ?>
												</div>
												<?php
											}
											?>
										</div>
										<div class="col estimate-sent dprogress-sent">
											<?php
											if($dprogress_data['sent']!='') {
												?>
												<div class="bg-danger" title="<?=esc_attr($dprogress_data['sent_label'])?>">
													<?php echo esc_html(date('d/m', strtotime($dprogress_data['sent']))); ?>
												</div>
												<?php
											}
											?>
										</div>	
									</div>
									<div class="dprogress-thumbnail position-relative">
										<div class="dprogress-control position-absolute top-0 start-0 p-1 z-3 d-flex flex-wrap">
											<div class="dprogress-require-content">
											<?php
											if($default_data['content']!='') {
												$dprogress_content = '<div class="copy-text">'.wp_format_content($default_data['content']).'</div><div class="text-end mb-3">';

												if(isset($default_data['content_voice']['attachment_id'])) {
													$dprogress_content .= '<div class="require-content-voice d-flex">'.wp_audio_shortcode(['src'=>$default_data['content_voice']['url'], 'preload'  => 'none', 'class'=>'wp-audio-shortcode', 'style'=>'width: 300px;']);

													$dprogress_content .= '<a href="'.admin_url("admin-ajax.php").'?action=force_download_attachment&id='.$default_data['content_voice']['attachment_id'].'" download class="audio-download d-flex align-items-center px-2 text-white"><span class="dashicons dashicons-download" target="_blank"></span></a></div>';
												}

												$dprogress_content .= '<a class="zalo-copy btn btn-sm btn-primary" href="#">Copy</a></div>';
												?>
												<button type="button" class="btn-shadow btn btn-sm btn-primary fw-bold me-1" data-bs-toggle="popover"<?php echo (isset($default_data['content_voice']['attachment_id']))?' data-bs-custom-class="popover-has-voice"':''?> data-bs-title="Nội dung yêu cầu" data-bs-content="<?=esc_attr($dprogress_content)?>" data-bs-html="true" data-bs-sanitize="false">Đề bài</button>
												<?php
											}
											?>
											</div>
											<div class="required-content">
											<?php
											if($dprogress_data['required_content']!='') {
												$required_content = '<div class="copy-text">'.wp_format_content($dprogress_data['required_content']).'</div><div class="text-end mb-3"><a class="zalo-copy btn btn-sm btn-primary" href="#">Copy</a></div>';
												?>
												<button type="button" class="btn-shadow btn btn-sm btn-danger fw-bold me-1" data-bs-toggle="popover" data-bs-title="Nội dung áp dụng" data-bs-content="<?=esc_attr($required_content)?>" data-bs-html="true" data-bs-sanitize="false">ÁP DỤNG</button>
												<?php
											}
											?>
											</div>
											
											<div class="w-100 pt-2">
												<div class="file-download my-1">
												<?php
												if($dprogress_data['file_id']!='') {
													$attachment_url = wp_get_attachment_url($dprogress_data['file_id']);
													if($attachment_url) {
													?>
													<a class="btn-shadow btn btn-sm btn-danger fw-bold me-1" href="<?=esc_url($attachment_url)?>" target="_blank">DỰ TOÁN</a>
													<?php
													}
												} elseif(isset($default_data['attachment']['attachment_id'])) {
													$attachment_url = wp_get_attachment_url($default_data['attachment']['attachment_id']);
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
													$dprogress_profile_url = wp_get_attachment_url($default_data['profile']['attachment_id']);
													if($dprogress_profile_url) {
													?>
													<div class="my-1"><a class="btn-shadow btn btn-sm btn-primary fw-bold" href="<?=esc_url($dprogress_profile_url)?>" target="_blank">HSNL</a></div>
													<?php
													}
												}

												if(isset($default_data['sample']['attachment_id'])) {
													$dprogress_sample_url = wp_get_attachment_url($default_data['sample']['attachment_id']);
													if($dprogress_sample_url) {
													?>
													<div class="my-1"><a class="btn-shadow btn btn-sm btn-primary fw-bold" href="<?=esc_url($dprogress_sample_url)?>" target="_blank">NHÀ MẪU</a></div>
													<?php
													}
												}

												if(isset($default_data['contract']['attachment_id'])) {
													$dprogress_contract_url = wp_get_attachment_url($default_data['contract']['attachment_id']);
													if($dprogress_contract_url) {
													?>
													<div class="my-1"><a class="btn-shadow btn btn-sm btn-primary fw-bold" href="<?=esc_url($dprogress_contract_url)?>" target="_blank">HỢP ĐỒNG</a></div>
													<?php
													}
												}
												?>	
											</div>
										</div>
										<div class="thumbnail-image position-absolute w-100 h-100 start-0 top-0 border-top border-bottom border-dark">
											<?php
											if(has_post_thumbnail( $dprogress_id )) {
												echo get_the_post_thumbnail( $dprogress_id, 'full' );
											} else {
												?>
												<div class="thumbnail-title d-flex w-100 h-100 align-items-center text-center justify-content-center">
													<?=nl2br(esc_textarea(get_post_meta($dprogress_id, '_thumbnail_title', true)))?>
												</div>
												<?php
											}
											?>
										</div>

										<div class="dprogress-control position-absolute bottom-0 end-0 m-1">
											<?php if(current_user_can('edit_dprogresss')) { ?>
											<div class="d-flex mt-2 justify-content-end">
												<button class="dprogress-data btn btn-sm btn-info ms-1 dashicons-before dashicons-info-outline" type="button" data-bs-toggle="modal" data-bs-target="#dprogress-data" data-dprogress="<?=$dprogress_id?>" data-dprogress-title="<?php echo esc_attr(get_the_title( $dprogress_id )); ?>">
												</button>
											</div>
											<div class="d-flex mt-2 justify-content-end">
												<button class="dprogress-toggle btn btn-sm btn-danger ms-1" type="button" data-client="<?=$current_client->term_id?>" data-dprogress="<?=$dprogress_id?>" data-dprogress-title="<?php echo esc_attr(get_the_title( $dprogress_id )); ?>" title="<?php echo (in_array($dprogress_id, $dprogress_removed))?'Sử dụng':'Loại bỏ'; ?>"></button>

												<button class="dprogress-hide btn btn-sm btn-danger text-yellow ms-1" type="button" data-client="<?=$current_client->term_id?>" data-dprogress="<?=$dprogress_id?>" data-dprogress-title="<?php echo esc_attr(get_the_title( $dprogress_id )); ?>" title="Ẩn/Hiện"></button>

												<a href="<?php echo get_edit_post_link( $dprogress_id ); ?>" class="btn btn-sm btn-primary btn-shadow fw-bold ms-1" target="blank" title="Sửa chi tiết"><span class="dashicons dashicons-edit-page"></span></a>
												
												<button type="button" class="btn btn-sm btn-danger btn-shadow text-yellow fw-bold ms-1" data-bs-toggle="modal" data-bs-target="#edit-dprogress" data-client="<?=$current_client->term_id?>" data-dprogress="<?=$dprogress_id?>" data-dprogress-title="<?php echo esc_attr(get_the_title( $dprogress_id )); ?>"><span class="dashicons dashicons-edit" title="Sửa nhanh"></span></button>
											</div>
											<?php } ?>
										</div>
										
										<div class="dprogress-control zalo-link position-absolute top-0 end-0 p-1 d-flex">
										<?php if($dprogress_data['zalo']) { ?>
											<a class="btn btn-sm btn-danger btn-shadow fw-bold ms-1" href="<?=esc_url($dprogress_data['zalo'])?>" target="_blank">Zalo</a>
										<?php } ?>
										<?php if($default_data['zalo']) { ?>
											<a class="btn btn-sm btn-primary btn-shadow fw-bold ms-1" href="<?=esc_url($default_data['zalo'])?>" target="_blank">Zalo</a>
										<?php } ?>
										</div>

										<div class="dprogress-control position-absolute start-0 bottom-0 p-1 z-3 d-flex">
											<?php if($default_data['url']) { ?>
												<a class="btn btn-sm btn-primary btn-shadow fw-bold me-1" href="<?=esc_url($default_data['url'])?>" target="_blank">Gốc</a>
											<?php } ?>

											<?php
											if($default_data['drive']) {
												$folder_id = get_drive_folder_id_from_url($default_data['drive']);
												
												?>
												<a class="drive_url btn btn-sm btn-secondary btn-shadow fw-bold me-1" href="<?=esc_url($default_data['drive'])?>" target="_blank" data-folder="<?=esc_attr($folder_id)?>">Drive</a>
												<?php
											}
											?>
											<?php if($default_data['pcpath']) { ?>
												<a class="btn btn-sm btn-primary btn-shadow fw-bold me-1" href="openfolder://open?path=<?=esc_attr($default_data['pcpath'])?>" target="_blank">Thư mục</a>
											<?php } ?>
										</div>
									</div>
									<div class="dprogress-info text-center px-1">
										<div class="dprogress-title pt-3 mb-1 fs-5 text-green text-uppercase">
											<?php echo esc_html(get_the_title( $dprogress_id )); ?>
										</div>
										<?php
										if($default_data['value']!='') {
											$phone_number_2 = sanitize_phone_number($default_data['value']);
											?>
											<div class="dprogress-value mb-1 d-flex justify-content-center align-items-center flex-wrap">
												<span class="text-yellow fw-bold"><?php echo esc_html($default_data['value']); ?></span>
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

										if($dprogress_data['value']!='') {
											$phone_number_2 = sanitize_phone_number($dprogress_data['value']);
											?>
											<div class="dprogress-value mb-1 d-flex justify-content-center align-items-center flex-wrap">
												<span class="text-red fw-bold"><?php echo esc_html($dprogress_data['value']); ?></span>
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

										if($default_data['unit']) {
										?>
											<div class="dprogress-unit mb-1">
												<div class="text-yellow fw-bold"><?php echo esc_html($default_data['unit']); ?></div>
											</div>
										<?php
										}

										if($dprogress_data['unit']) {
										?>
										<div class="dprogress-unit mb-1">
											<div class="text-red fw-bold"><?php echo esc_html($dprogress_data['unit']); ?></div>
										</div>
										<?php
										}
										?>

										<div class="d-flex flex-wrap justify-content-center dprogress-url mb-3">
										<?php
										if($dprogress_data['file1']) {
											?>
											<a class="btn btn-sm btn-danger my-1 mx-1 text-yellow" href="<?=esc_url(wp_get_attachment_url($dprogress_data['file1']))?>" target="_blank">File 1</a>
											<?php
										}
										if($dprogress_data['file2']) {
											?>
											<a class="btn btn-sm btn-danger my-1 mx-1 text-yellow" href="<?=esc_url(wp_get_attachment_url($dprogress_data['file2']))?>" target="_blank">File 2</a>
											<?php
										}
										if($dprogress_data['file3']) {
											?>
											<a class="btn btn-sm btn-danger my-1 mx-1 text-yellow" href="<?=esc_url(wp_get_attachment_url($dprogress_data['file3']))?>" target="_blank">File 3</a>
											<?php
										}
										if($dprogress_data['file4']) {
											?>
											<a class="btn btn-sm btn-danger my-1 mx-1 text-yellow" href="<?=esc_url(wp_get_attachment_url($dprogress_data['file4']))?>" target="_blank">File 4</a>
											<?php
										}
										if($dprogress_data['file5']) {
											?>
											<a class="btn btn-sm btn-danger my-1 mx-1 text-yellow" href="<?=esc_url(wp_get_attachment_url($dprogress_data['file5']))?>" target="_blank">File 5</a>
											<?php
										}
										if($dprogress_data['file6']) {
											?>
											<a class="btn btn-sm btn-danger my-1 mx-1 text-yellow" href="<?=esc_url(wp_get_attachment_url($dprogress_data['file6']))?>" target="_blank">File 6</a>
											<?php
										}
										if($dprogress_data['file7']) {
											?>
											<a class="btn btn-sm btn-danger my-1 mx-1 text-yellow" href="<?=esc_url(wp_get_attachment_url($dprogress_data['file7']))?>" target="_blank">File 7</a>
											<?php
										}
										if($dprogress_data['file8']) {
											?>
											<a class="btn btn-sm btn-danger my-1 mx-1 text-yellow" href="<?=esc_url(wp_get_attachment_url($dprogress_data['file8']))?>" target="_blank">File 8</a>
											<?php
										}
										if($dprogress_data['file9']) {
											?>
											<a class="btn btn-sm btn-danger my-1 mx-1 text-yellow" href="<?=esc_url(wp_get_attachment_url($dprogress_data['file9']))?>" target="_blank">File 9</a>
											<?php
										}
										if($dprogress_data['file10']) {
											?>
											<a class="btn btn-sm btn-danger my-1 mx-1 text-yellow" href="<?=esc_url(wp_get_attachment_url($dprogress_data['file10']))?>" target="_blank">File 10</a>
											<?php
										}
										?>
										</div>
										<?php
										if(isset($dprogress_data['url']) && $dprogress_data['url']) {
											?>
											<div class="d-flex flex-wrap justify-content-center dprogress-url mb-3">
												<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($dprogress_data['url'])?>" target="_blank">Xem chi tiết</a>
											</div>
											<?php
										}
										?>
									</div>

									<button type="button" class="arrange-item btn btn-sm btn-warning dashicons-before dashicons-arrow-up-alt position-absolute start-0 bottom-0 ms-1 mb-1" data-direction="start" data-id="<?=$dprogress_id?>" title="Đẩy lên đầu"></button>
									<button type="button" class="arrange-item btn btn-sm btn-warning dashicons-before dashicons-arrow-down-alt position-absolute end-0 bottom-0 me-1 mb-1" data-direction="end" data-id="<?=$dprogress_id?>" title="Đẩy xuống cuối"></button>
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