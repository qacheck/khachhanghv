<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}
$shortcode = $this; // module hiện tại (Shortcode_Module::render)

/**
 * @var array $atts
 */
global $current_client;

$contract_cats = get_terms(['taxonomy' => 'contract_cat','parent'=>0]);

if($contract_cats && $current_client) {

	$contract_hide = get_term_meta($current_client->term_id, 'contract_hide', true);
	if(empty($contract_hide)) $contract_hide = [];

	$contract_removed = get_term_meta($current_client->term_id, 'contract_removed', true);
	if(empty($contract_removed)) $contract_removed = [];

	?>
	<div class="fw-shortcode-contracts">
		<div class="accordion">
		<?php
		foreach ($contract_cats as $key => $value) {
		?>
		<section class="accordion-item mb-3">
			<h2 class="accordion-header" id="accordion-header-<?=$value->term_id?>">
				<button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#panels-<?=$key?>" aria-expanded="true" aria-controls="panels-<?=$key?>"><?=esc_html($value->name)?></button>
			</h2>
			<div id="panels-<?=$key?>" class="accordion-collapse collapse show">
  				<div class="accordion-body">
					<div class="row items justify-content-center<?php if(!wp_is_mobile()) { ?> contract-sortable<?php } ?>">
					<?php
					$contracts = get_posts([
						'post_type' => 'contract',
						'posts_per_page' => -1,
						'post_status' => 'publish',
						'fields' => 'ids',
						'tax_query' => [
							'cat' => [
								'taxonomy' => 'contract_cat',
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
					if($contracts) {
						foreach($contracts as $contract_id) {
							
							$default_data = $shortcode->get_default_data($contract_id);

							$contract_data = $shortcode->get_contract_data($contract_id, $current_client->term_id);
							
							$item_class = '';

							if(in_array($contract_id, $contract_hide)) {
								$item_class .= ' active';
							}

							if(in_array($contract_id, $contract_removed)) {
								$item_class .= ' removed';
							}
							?>
							<div class="col-lg-3 col-md-6 contract-item contract-item-<?=$contract_id?> mb-4<?=$item_class?>" data-id="<?=$contract_id?>">
								<div class="contract contract-<?=$contract_id?> border border-dark h-100 bg-black position-relative pb-5">
									<div class="row g-0 progressing-bar contract-progress text-center text-yellow">
										<div class="col contract-required">
										<?php
										if($contract_data['required']!='') {
											?>
											<div class="bg-danger" title="<?=esc_attr($contract_data['required_label'])?>">
												<?php echo esc_html(date('d/m', strtotime($contract_data['required']))); ?>
											</div>
											<?php
										}
										?>
										</div>
										<div class="col contract-created">
											<?php
											if($contract_data['created']!='') {
												?>
												<div class="bg-danger" title="<?=esc_attr($contract_data['created_label'])?>">
													<?php echo esc_html(date('d/m', strtotime($contract_data['created']))); ?>
												</div>
												<?php
											}
											?>
										</div>
										<div class="col contract-completed">
											<?php
											if($contract_data['completed']!='') {
												?>
												<div class="bg-danger" title="<?=esc_attr($contract_data['completed_label'])?>">
													<?php echo esc_html(date('d/m', strtotime($contract_data['completed']))); ?>
												</div>
												<?php
											}
											?>
										</div>
										<div class="col contract-sent">
											<?php
											if($contract_data['sent']!='') {
												?>
												<div class="bg-danger" title="<?=esc_attr($contract_data['sent_label'])?>">
													<?php echo esc_html(date('d/m', strtotime($contract_data['sent']))); ?>
												</div>
												<?php
											}
											?>
										</div>
									</div>
									<div class="contract-thumbnail position-relative">
										<div class="contract-control position-absolute top-0 start-0 p-1 z-3 d-flex">
											<div class="contract-require-content">
											<?php
											if($default_data['content']!='') {
												$contract_content = '<div class="copy-text">'.wp_format_content($default_data['content']).'</div><div class="text-end mb-3">';

												if(isset($default_data['content_voice']['attachment_id'])) {
													$contract_content .= '<div class="require-content-voice d-flex">'.wp_audio_shortcode(['src'=>$default_data['content_voice']['url'], 'preload'  => 'none', 'class'=>'wp-audio-shortcode', 'style'=>'width: 300px;']);

													$contract_content .= '<a href="'.admin_url("admin-ajax.php").'?action=force_download_attachment&id='.$default_data['content_voice']['attachment_id'].'" download class="audio-download d-flex align-items-center px-2 text-white"><span class="dashicons dashicons-download" target="_blank"></span></a></div>';
												}

												$contract_content .= '<a class="zalo-copy btn btn-sm btn-primary" href="#">Copy</a></div>';
												?>
												<button type="button" class="btn-shadow btn btn-sm btn-primary fw-bold me-1" data-bs-toggle="popover"<?php echo (isset($default_data['content_voice']['attachment_id']))?' data-bs-custom-class="popover-has-voice"':''?> data-bs-title="Nội dung yêu cầu" data-bs-content="<?=esc_attr($contract_content)?>" data-bs-html="true" data-bs-sanitize="false">Đề bài</button>
												<?php
											}
											?>
											</div>
											<div class="required-content">
											<?php
											if($contract_data['required_content']!='') {
												$required_content = '<div class="copy-text">'.wp_format_content($contract_data['required_content']).'</div><div class="text-end mb-3"><a class="zalo-copy btn btn-sm btn-primary" href="#">Copy</a></div>';
												?>
												<button type="button" class="btn-shadow btn btn-sm btn-danger fw-bold me-1" data-bs-toggle="popover" data-bs-title="Nội dung áp dụng" data-bs-content="<?=esc_attr($required_content)?>" data-bs-html="true" data-bs-sanitize="false">ÁP DỤNG</button>
												<?php
											}
											?>
											</div>
										</div>
										<div class="thumbnail-image position-absolute w-100 h-100 start-0 top-0 border-bottom border-top border-dark">
											<?php
											if(has_post_thumbnail( $contract_id )) {
												echo get_the_post_thumbnail( $contract_id, 'full' );
											} else {
												?>
												<div class="thumbnail-title d-flex w-100 h-100 align-items-center text-center justify-content-center">
													<?=nl2br(esc_textarea(get_post_meta($contract_id, '_thumbnail_title', true)))?>
												</div>
												<?php
											}
											?>
										</div>

										<div class="contract-control position-absolute start-0 bottom-0 p-1 z-3 d-flex">
											<?php if($default_data['url']) { ?>
											<a class="btn btn-sm btn-primary btn-shadow fw-bold me-1" href="<?=esc_url($default_data['url'])?>" target="_blank">Gốc</a>
											<?php } ?>
											<?php if($default_data['pcpath']) { ?>
											<a class="btn btn-sm btn-primary btn-shadow fw-bold me-1" href="openfolder://open?path=<?=esc_attr($default_data['pcpath'])?>" target="_blank">Thư mục</a>
											<?php } ?>
										</div>

										<div class="contract-control position-absolute bottom-0 end-0 m-1">
											<?php if(current_user_can('edit_contracts')) { ?>
											<div class="d-flex mt-2 justify-content-end">
												<button class="contract-data btn btn-sm btn-info ms-1 dashicons-before dashicons-info-outline" type="button" data-bs-toggle="modal" data-bs-target="#contract-data" data-contract="<?=$contract_id?>" data-contract-title="<?php echo esc_attr(get_the_title( $contract_id )); ?>">
												</button>
											</div>
											<div class="d-flex mt-2 justify-content-end">
												<button class="contract-toggle btn btn-sm btn-danger ms-1" type="button" data-client="<?=$current_client->term_id?>" data-contract="<?=$contract_id?>" data-contract-title="<?php echo esc_attr(get_the_title( $contract_id )); ?>" title="<?php echo (in_array($contract_id, $contract_removed))?'Sử dụng':'Loại bỏ'; ?>"></button>
												<button class="contract-hide btn btn-sm btn-danger text-yellow ms-1" type="button" data-client="<?=$current_client->term_id?>" data-contract="<?=$contract_id?>" data-contract-title="<?php echo esc_attr(get_the_title( $contract_id )); ?>" title="Ẩn/Hiện"></button>
												<a href="<?php echo get_edit_post_link( $contract_id ); ?>" class="btn btn-sm btn-primary btn-shadow fw-bold ms-1" target="blank" title="Sửa chi tiết"><span class="dashicons dashicons-edit-page"></span></a>
												<button type="button" class="btn btn-sm btn-danger btn-shadow text-yellow fw-bold ms-1" data-bs-toggle="modal" data-bs-target="#edit-contract" data-client="<?=$current_client->term_id?>" data-contract="<?=$contract_id?>" data-contract-title="<?php echo esc_attr(get_the_title( $contract_id )); ?>"><span class="dashicons dashicons-edit" title="Sửa nhanh"></span></button>
											</div>
											<?php } ?>
										</div>
										
										<div class="contract-control zalo-link position-absolute top-0 end-0 p-1 d-flex flex-wrap">
										<?php if($contract_data['zalo']) { ?>
											<a class="btn btn-sm btn-danger btn-shadow fw-bold ms-1" href="<?=esc_url($contract_data['zalo'])?>" target="_blank">Zalo</a>
										<?php } ?>
										<?php if($default_data['zalo']) { ?>
											<a class="btn btn-sm btn-primary btn-shadow fw-bold ms-1" href="<?=esc_url($default_data['zalo'])?>" target="_blank">Zalo</a>
										<?php } ?>
										</div>
									</div>
									<div class="contract-info text-center px-1">
										<div class="contract-title pt-3 mb-1 fs-5 text-green text-uppercase">
											<?php echo esc_html(get_the_title( $contract_id )); ?>
										</div>

										<?php
										$contract_value = ($contract_data['value']!='')?$contract_data['value']:$default_data['value'];
										if($contract_value!='') {
											$phone_number_2 = sanitize_phone_number($contract_value);
											?>
											<div class="contract-value mb-1 d-flex justify-content-center align-items-center flex-wrap">
												<span class="text-<?=(($contract_data['value']!='')?'red':'yellow')?> fw-bold"><?php echo esc_html($contract_value); ?></span>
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
										
										$contract_unit = ($contract_data['unit']!='')?$contract_data['unit']:$default_data['unit'];

										if($contract_unit!='') {
										?>
										<div class="contract-unit mb-1">
											<div class="text-<?=(($contract_data['unit']!='')?'red':'yellow')?> fw-bold"><?php echo esc_html($contract_unit); ?></div>
										</div>
										<?php
										}
										?>

										<div class="d-flex flex-wrap justify-content-center contract-links mb-2">
											<?php
											if($contract_data['url']) {
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($contract_data['url'])?>" target="_blank">Bản 1</a>
												<?php
											}
											if($contract_data['url2']) {
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($contract_data['url2'])?>" target="_blank">Bản 2</a>
												<?php
											}
											if($contract_data['url3']) {
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($contract_data['url3'])?>" target="_blank">Bản 3</a>
												<?php
											}
											?>
										</div>

										<?php if( $default_data['file1'] || $default_data['file2'] || $default_data['file3'] || $default_data['file4'] || $default_data['file5'] || $default_data['file6'] || $default_data['file7'] || $default_data['file8'] || $default_data['file9'] || $default_data['file10'] ) { ?>
										<div class="d-flex flex-wrap justify-content-center contract-files mb-2">
											<?php
											if($default_data['file1']) {
												?>
												<a class="btn btn-sm btn-primary my-1 mx-1" href="<?=esc_url($default_data['file1']['url'])?>" target="_blank">File 1</a>
												<?php
											}
											if($default_data['file2']) {
												?>
												<a class="btn btn-sm btn-primary my-1 mx-1" href="<?=esc_url($default_data['file2']['url'])?>" target="_blank">File 2</a>
												<?php
											}
											if($default_data['file3']) {
												?>
												<a class="btn btn-sm btn-primary my-1 mx-1" href="<?=esc_url($default_data['file3']['url'])?>" target="_blank">File 3</a>
												<?php
											}
											if($default_data['file4']) {
												?>
												<a class="btn btn-sm btn-primary my-1 mx-1" href="<?=esc_url($default_data['file4']['url'])?>" target="_blank">File 4</a>
												<?php
											}
											if($default_data['file5']) {
												?>
												<a class="btn btn-sm btn-primary my-1 mx-1" href="<?=esc_url($default_data['file5']['url'])?>" target="_blank">File 5</a>
												<?php
											}
											if($default_data['file6']) {
												?>
												<a class="btn btn-sm btn-primary my-1 mx-1" href="<?=esc_url($default_data['file6']['url'])?>" target="_blank">File 6</a>
												<?php
											}
											if($default_data['file7']) {
												?>
												<a class="btn btn-sm btn-primary my-1 mx-1" href="<?=esc_url($default_data['file7']['url'])?>" target="_blank">File 7</a>
												<?php
											}
											if($default_data['file8']) {
												?>
												<a class="btn btn-sm btn-primary my-1 mx-1" href="<?=esc_url($default_data['file8']['url'])?>" target="_blank">File 8</a>
												<?php
											}
											if($default_data['file9']) {
												?>
												<a class="btn btn-sm btn-primary my-1 mx-1" href="<?=esc_url($default_data['file9']['url'])?>" target="_blank">File 9</a>
												<?php
											}
											if($default_data['file10']) {
												?>
												<a class="btn btn-sm btn-primary my-1 mx-1" href="<?=esc_url($default_data['file10']['url'])?>" target="_blank">File 10</a>
												<?php
											}
											?>
										</div>
										<?php } ?>

										<?php if($contract_data['file1'] || $contract_data['file2'] || $contract_data['file3'] || $contract_data['file4'] || $contract_data['file5'] || $contract_data['file6'] || $contract_data['file7'] || $contract_data['file8'] || $contract_data['file9'] || $contract_data['file10']) { ?>
										<div class="d-flex flex-wrap justify-content-center contract-files mb-3">
											<?php
											if($contract_data['file1']) {
												$file_url = wp_get_attachment_url($contract_data['file1']);
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($file_url)?>" target="_blank">File 1</a>
												<?php
											}
											if($contract_data['file2']) {
												$file_url = wp_get_attachment_url($contract_data['file2']);
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($file_url)?>" target="_blank">File 2</a>
												<?php
											}
											if($contract_data['file3']) {
												$file_url = wp_get_attachment_url($contract_data['file3']);
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($file_url)?>" target="_blank">File 3</a>
												<?php
											}
											if($contract_data['file4']) {
												$file_url = wp_get_attachment_url($contract_data['file4']);
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($file_url)?>" target="_blank">File 4</a>
												<?php
											}
											if($contract_data['file5']) {
												$file_url = wp_get_attachment_url($contract_data['file5']);
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($file_url)?>" target="_blank">File 5</a>
												<?php
											}
											if($contract_data['file6']) {
												$file_url = wp_get_attachment_url($contract_data['file6']);
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($file_url)?>" target="_blank">File 6</a>
												<?php
											}
											if($contract_data['file7']) {
												$file_url = wp_get_attachment_url($contract_data['file7']);
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($file_url)?>" target="_blank">File 7</a>
												<?php
											}
											if($contract_data['file8']) {
												$file_url = wp_get_attachment_url($contract_data['file8']);
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($file_url)?>" target="_blank">File 8</a>
												<?php
											}
											if($contract_data['file9']) {
												$file_url = wp_get_attachment_url($contract_data['file9']);
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($file_url)?>" target="_blank">File 9</a>
												<?php
											}
											if($contract_data['file10']) {
												$file_url = wp_get_attachment_url($contract_data['file10']);
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($file_url)?>" target="_blank">File 10</a>
												<?php
											}
											?>
										</div>
										<?php } ?>
									</div>

									<button type="button" class="arrange-item btn btn-sm btn-warning dashicons-before dashicons-arrow-up-alt position-absolute start-0 bottom-0 ms-1 mb-1" data-direction="start" data-id="<?=$contract_id?>" title="Đẩy lên đầu"></button>
									<button type="button" class="arrange-item btn btn-sm btn-warning dashicons-before dashicons-arrow-down-alt position-absolute end-0 bottom-0 me-1 mb-1" data-direction="end" data-id="<?=$contract_id?>" title="Đẩy xuống cuối"></button>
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