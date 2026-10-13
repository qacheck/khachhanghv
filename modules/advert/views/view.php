<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

$shortcode = $this; // module hiện tại (Shortcode_Module::render)

/**
 * @var array $atts
 */
global $current_version;

$advert_cats = get_terms(['taxonomy' => 'advert_cat','parent'=>0]);

if($advert_cats && $current_version) {

	$advert_show = get_term_meta($current_version->term_id, 'advert_show', true);
	if(empty($advert_show)) $advert_show = [];

	$advert_removed = get_term_meta($current_version->term_id, 'advert_removed', true);
	if(empty($advert_removed)) $advert_removed = [];

	$data = $shortcode->get_data($current_version->term_id);

	?>
	<div class="fw-shortcode-adverts">
		<div class="accordion">
		<?php
		foreach ($advert_cats as $key => $value) {
		?>
		<section class="accordion-item mb-3">
			<h2 class="accordion-header" id="accordion-header-<?=$value->term_id?>">
				<button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#panels-<?=$value->term_id?>" aria-expanded="true" aria-controls="panels-<?=$value->term_id?>"><?=esc_html($value->name)?></button>
			</h2>
			<div id="panels-<?=$value->term_id?>" class="accordion-collapse collapse show">
  				<div class="accordion-body">
					<div class="row items justify-content-center<?php if(!wp_is_mobile()) { ?> advert-sortable<?php } ?>">
					<?php
					$adverts = get_posts([
						'post_type' => 'advert',
						'posts_per_page' => -1,
						'post_status' => 'publish',
						'fields' => 'ids',
						'tax_query' => [
							'cat' => [
								'taxonomy' => 'advert_cat',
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
					if($adverts) {
						foreach($adverts as $advert_id) {
							$default_data = $shortcode->get_default_data($advert_id);

							$advert_data = $shortcode->get_advert_data_from_data($advert_id, $data);

							$item_class = '';

							if(in_array($advert_id, $advert_show)) {
								$item_class .= ' active';
							}

							if(in_array($advert_id, $advert_removed)) {
								$item_class .= ' removed';
							}
							?>
							<div class="col-lg-3 col-md-6 advert-item advert-item-<?=$advert_id?> mb-4<?=$item_class?>" data-id="<?=$advert_id?>">
								<div class="advert advert-<?=$advert_id?> border border-dark h-100 bg-black position-relative pb-5">
									<div class="row g-0 progressing-bar advert-progress text-center text-yellow">
										<div class="col advert-proc1">
										<?php
										if($advert_data['proc1']!='') {
											?>
											<div class="bg-danger" title="<?=esc_attr($advert_data['proc1_label'])?>">
												<?php echo esc_html(date('d/m', strtotime($advert_data['proc1']))); ?>
											</div>
											<?php
										}
										?>
										</div>
										<div class="col advert-proc2 advert-proc2">
											<?php
											if($advert_data['proc2']!='') {
												?>
												<div class="bg-danger" title="<?=esc_attr($advert_data['proc2_label'])?>">
													<?php echo esc_html(date('d/m', strtotime($advert_data['proc2']))); ?>
												</div>
												<?php
											}
											?>
										</div>
										<div class="col advert-proc3">
											<?php
											if($advert_data['proc3']!='') {
												?>
												<div class="bg-danger" title="<?=esc_attr($advert_data['proc3_label'])?>">
													<?php echo esc_html(date('d/m', strtotime($advert_data['proc3']))); ?>
												</div>
												<?php
											}
											?>
										</div>
										<div class="col advert-proc4">
											<?php
											if($advert_data['proc4']!='') {
												?>
												<div class="bg-danger" title="<?=esc_attr($advert_data['proc4_label'])?>">
													<?php echo esc_html(date('d/m', strtotime($advert_data['proc4']))); ?>
												</div>
												<?php
											}
											?>
										</div>	
									</div>
									<div class="advert-thumbnail position-relative">
										<div class="advert-control position-absolute top-0 start-0 p-1 z-3 d-flex flex-wrap">
											<div class="advert-default-content">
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
											<div class="advert-content">
											<?php
										
											if($advert_data['content']!='') {
												$content = '<div class="copy-text">'.wp_format_content($advert_data['content']).'</div><div class="text-end mb-3"><a class="zalo-copy btn btn-sm btn-primary" href="#">Copy</a></div>';
												?>
												<button type="button" class="btn-shadow btn btn-sm btn-danger fw-bold me-1" data-bs-toggle="popover" data-bs-title="Nội dung áp dụng" data-bs-content="<?=esc_attr($content)?>" data-bs-html="true" data-bs-sanitize="false">ÁP DỤNG</button>
												<?php
											}
											?>
											</div>
											<div class="w-100 mt-2">
												<div class="file-download">
												<?php
												if($advert_data['file_id']!='') {
													$attachment_url = wp_get_attachment_url($advert_data['file_id']);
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
											if(has_post_thumbnail( $advert_id )) {
												echo get_the_post_thumbnail( $advert_id, 'full' );
											} else {
												?>
												<div class="thumbnail-title d-flex w-100 h-100 align-items-center text-center justify-content-center">
													<?=nl2br(esc_textarea(get_post_meta($advert_id, '_thumbnail_title', true)))?>
												</div>
												<?php
											}
											?>
										</div>

										<div class="advert-control position-absolute bottom-0 end-0 m-1">
										<?php if(current_user_can('edit_adverts')) { ?>
											<div class="d-flex mt-2 justify-content-end">
												<button class="advert-data btn btn-sm btn-info ms-1 dashicons-before dashicons-info-outline" type="button" data-bs-toggle="modal" data-bs-target="#advert-data" data-advert="<?=$advert_id?>" data-advert-title="<?php echo esc_attr(get_the_title( $advert_id )); ?>">
												</button>
											</div>
											<div class="d-flex mt-2 justify-content-end">
												<button class="advert-toggle btn btn-sm btn-danger ms-1" type="button" data-version="<?=$current_version->term_id?>" data-advert="<?=$advert_id?>" data-advert-title="<?php echo esc_attr(get_the_title( $advert_id )); ?>" title="<?php echo (in_array($advert_id, $advert_removed))?'Sử dụng':'Loại bỏ'; ?>"></button>
												<button class="advert-show btn btn-sm btn-danger text-yellow ms-1" type="button" data-version="<?=$current_version->term_id?>" data-advert="<?=$advert_id?>" data-advert-title="<?php echo esc_attr(get_the_title( $advert_id )); ?>" title="Ẩn/Hiện"></button>
												<?php if(current_user_can('edit_post', $advert_id)) { ?>
												<a href="<?php echo get_edit_post_link( $advert_id ); ?>" class="btn btn-sm btn-primary btn-shadow fw-bold ms-1" target="blank" title="Sửa chi tiết"><span class="dashicons dashicons-edit-page"></span></a>
												<?php } ?>
												<button type="button" class="btn btn-sm btn-danger btn-shadow text-yellow fw-bold ms-1" data-bs-toggle="modal" data-bs-target="#edit-advert" data-version="<?=$current_version->term_id?>" data-advert="<?=$advert_id?>" data-advert-title="<?php echo esc_attr(get_the_title( $advert_id )); ?>"><span class="dashicons dashicons-edit" title="Sửa nhanh"></span></button>
											</div>
										<?php } ?>
										</div>
										
										<div class="advert-control zalo-link position-absolute top-0 end-0 p-1 d-flex">
										<?php if($advert_data['zalo']) { ?>
											<a class="btn btn-sm btn-danger btn-shadow fw-bold ms-1" href="<?=esc_url($advert_data['zalo'])?>" target="_blank">Zalo</a>
										<?php } ?>
										<?php if($default_data['zalo']) { ?>
											<a class="btn btn-sm btn-primary btn-shadow fw-bold ms-1" href="<?=esc_url($default_data['zalo'])?>" target="_blank">Zalo</a>
										<?php } ?>
										</div>

										<div class="advert-control position-absolute start-0 bottom-0 p-1 z-3 d-flex">
											<?php if($default_data['url']) { ?>
											<a class="btn btn-sm btn-primary btn-shadow fw-bold me-1" href="<?=esc_url($default_data['url'])?>" target="_blank">Gốc</a>
											<?php } ?>
											<?php if($default_data['pcpath']) { ?>
											<a class="btn btn-sm btn-primary btn-shadow fw-bold me-1" href="openfolder://open?path=<?=esc_attr($default_data['pcpath'])?>" target="_blank">Thư mục</a>
											<?php } ?>
										</div>
									</div>
									<div class="advert-info text-center px-1">
										<div class="advert-title pt-3 mb-1 fs-5 text-green text-uppercase">
											<?php echo esc_html(get_the_title( $advert_id )); ?>
										</div>
										<?php
										$advert_note = ($advert_data['note'])?$advert_data['note']:$default_data['note'];
										if($advert_note) {
											?>
										<div class="advert-note mb-1">
											<div class="text-<?php echo ($advert_data['note'])?'red':'yellow'; ?> fw-bold"><?php echo esc_html($advert_note); ?></div>
										</div>
										<?php
										}
										?>

										<div class="d-flex flex-wrap justify-content-center advert-url1 mb-3">
											<?php
											if(isset($advert_data['url1']) && $advert_data['url1']) {
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($advert_data['url1'])?>" target="_blank">Link 1</a>
												<?php
											}

											if(isset($advert_data['url2']) && $advert_data['url2']) {
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($advert_data['url2'])?>" target="_blank">Link 2</a>
												<?php
											}

											if(isset($advert_data['url3']) && $advert_data['url3']) {
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($advert_data['url3'])?>" target="_blank">Link 3</a>
												<?php
											}

											if(isset($advert_data['url4']) && $advert_data['url4']) {
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($advert_data['url4'])?>" target="_blank">Link 4</a>
												<?php
											}

											if(isset($advert_data['url5']) && $advert_data['url5']) {
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($advert_data['url5'])?>" target="_blank">Link 5</a>
												<?php
											}
											?>
										</div>
									</div>

									<button type="button" class="arrange-item btn btn-sm btn-warning dashicons-before dashicons-arrow-up-alt position-absolute start-0 bottom-0 ms-1 mb-1" data-direction="start" data-id="<?=$advert_id?>" title="Đẩy lên đầu"></button>
									<button type="button" class="arrange-item btn btn-sm btn-warning dashicons-before dashicons-arrow-down-alt position-absolute end-0 bottom-0 me-1 mb-1" data-direction="end" data-id="<?=$advert_id?>" title="Đẩy xuống cuối"></button>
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