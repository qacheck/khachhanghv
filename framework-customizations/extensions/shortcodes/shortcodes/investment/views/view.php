<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

$shortcode = fw_ext( 'shortcodes' )->get_shortcode('investment');

/**
 * @var array $atts
 */
global $current_investor;

$investment_cats = get_terms(['taxonomy' => 'investment_cat','parent'=>0]);

if($investment_cats && $current_investor) {

	$investment_show = get_term_meta($current_investor->term_id, 'investment_show', true);
	if(empty($investment_show)) $investment_show = [];

	$investment_removed = get_term_meta($current_investor->term_id, 'investment_removed', true);
	if(empty($investment_removed)) $investment_removed = [];

	$data = $shortcode->get_data($current_investor->term_id);

	?>
	<div class="fw-shortcode-investments">
		<div class="accordion">
		<?php
		foreach ($investment_cats as $key => $value) {
		?>
		<section class="accordion-item mb-3">
			<h2 class="accordion-header" id="accordion-header-<?=$value->term_id?>">
				<button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#panels-<?=$value->term_id?>" aria-expanded="true" aria-controls="panels-<?=$value->term_id?>"><?=esc_html($value->name)?></button>
			</h2>
			<div id="panels-<?=$value->term_id?>" class="accordion-collapse collapse show">
  				<div class="accordion-body">
					<div class="row items justify-content-center<?php if(!wp_is_mobile()) { ?> investment-sortable<?php } ?>">
					<?php
					$investments = get_posts([
						'post_type' => 'investment',
						'posts_per_page' => -1,
						'post_status' => 'publish',
						'fields' => 'ids',
						'tax_query' => [
							'cat' => [
								'taxonomy' => 'investment_cat',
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
					if($investments) {
						foreach($investments as $investment_id) {
							
							$default_data = $shortcode->get_default_data($investment_id);

							$investment_data = $shortcode->get_investment_data_from_data($investment_id, $data);

							$item_class = '';

							if(in_array($investment_id, $investment_show)) {
								$item_class .= ' active';
							}

							if(in_array($investment_id, $investment_removed)) {
								$item_class .= ' removed';
							}
							?>
							<div class="col-lg-3 col-md-6 investment-item investment-item-<?=$investment_id?> mb-4<?=$item_class?>" data-id="<?=$investment_id?>">
								<div class="investment investment-<?=$investment_id?> border border-dark h-100 bg-black position-relative pb-5">
									<div class="row g-0 progressing-bar investment-progress text-center text-yellow">
										<div class="col investment-proc1">
										<?php
										if($investment_data['proc1']!='') {
											?>
											<div class="bg-danger" title="<?=esc_attr($investment_data['proc1_label'])?>">
												<?php echo esc_html(date('d/m', strtotime($investment_data['proc1']))); ?>
											</div>
											<?php
										}
										?>
										</div>
										<div class="col investment-proc2 investment-proc2">
											<?php
											if($investment_data['proc2']!='') {
												?>
												<div class="bg-danger" title="<?=esc_attr($investment_data['proc2_label'])?>">
													<?php echo esc_html(date('d/m', strtotime($investment_data['proc2']))); ?>
												</div>
												<?php
											}
											?>
										</div>
										<div class="col investment-proc3">
											<?php
											if($investment_data['proc3']!='') {
												?>
												<div class="bg-danger" title="<?=esc_attr($investment_data['proc3_label'])?>">
													<?php echo esc_html(date('d/m', strtotime($investment_data['proc3']))); ?>
												</div>
												<?php
											}
											?>
										</div>
										<div class="col investment-proc4">
											<?php
											if($investment_data['proc4']!='') {
												?>
												<div class="bg-danger" title="<?=esc_attr($investment_data['proc4_label'])?>">
													<?php echo esc_html(date('d/m', strtotime($investment_data['proc4']))); ?>
												</div>
												<?php
											}
											?>
										</div>	
									</div>
									<div class="investment-thumbnail position-relative">
										<div class="investment-control position-absolute top-0 start-0 p-1 z-3 d-flex flex-wrap">
											<div class="investment-default-content">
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
											<div class="investment-content">
											<?php
										
											if($investment_data['content']!='') {
												$content = '<div class="copy-text">'.wp_format_content($investment_data['content']).'</div><div class="text-end mb-3"><a class="zalo-copy btn btn-sm btn-primary" href="#">Copy</a></div>';
												?>
												<button type="button" class="btn-shadow btn btn-sm btn-danger fw-bold me-1" data-bs-toggle="popover" data-bs-title="Nội dung áp dụng" data-bs-content="<?=esc_attr($content)?>" data-bs-html="true" data-bs-sanitize="false">ÁP DỤNG</button>
												<?php
											}
											?>
											</div>
											<div class="w-100 mt-2">
												<div class="file-download">
												<?php
												if($investment_data['file_id']!='') {
													$attachment_url = wp_get_attachment_url($investment_data['file_id']);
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
											if(has_post_thumbnail( $investment_id )) {
												echo get_the_post_thumbnail( $investment_id, 'full' );
											} else {
												?>
												<div class="thumbnail-title d-flex w-100 h-100 align-items-center text-center justify-content-center">
													<?=nl2br(esc_textarea(get_post_meta($investment_id, '_thumbnail_title', true)))?>
												</div>
												<?php
											}
											?>
										</div>

										<div class="investment-control position-absolute bottom-0 end-0 m-1">
										<?php if(current_user_can('edit_investments')) { ?>
											<div class="d-flex mt-2 justify-content-end">
												<button class="investment-data btn btn-sm btn-info ms-1 dashicons-before dashicons-info-outline" type="button" data-bs-toggle="modal" data-bs-target="#investment-data" data-investment="<?=$investment_id?>" data-investment-title="<?php echo esc_attr(get_the_title( $investment_id )); ?>">
												</button>
											</div>
											<div class="d-flex mt-2 justify-content-end">
												<button class="investment-toggle btn btn-sm btn-danger ms-1" type="button" data-investor="<?=$current_investor->term_id?>" data-investment="<?=$investment_id?>" data-investment-title="<?php echo esc_attr(get_the_title( $investment_id )); ?>" title="<?php echo (in_array($investment_id, $investment_removed))?'Sử dụng':'Loại bỏ'; ?>"></button>

												<button class="investment-show btn btn-sm btn-danger text-yellow ms-1" type="button" data-investor="<?=$current_investor->term_id?>" data-investment="<?=$investment_id?>" data-investment-title="<?php echo esc_attr(get_the_title( $investment_id )); ?>" title="Ẩn/Hiện"></button>

												<a href="<?php echo get_edit_post_link( $investment_id ); ?>" class="btn btn-sm btn-primary btn-shadow fw-bold ms-1" target="blank" title="Sửa chi tiết"><span class="dashicons dashicons-edit-page"></span></a>
											
												<button type="button" class="btn btn-sm btn-danger btn-shadow text-yellow fw-bold ms-1" data-bs-toggle="modal" data-bs-target="#edit-investment" data-investor="<?=$current_investor->term_id?>" data-investment="<?=$investment_id?>" data-investment-title="<?php echo esc_attr(get_the_title( $investment_id )); ?>"><span class="dashicons dashicons-edit" title="Sửa nhanh"></span></button>
											</div>
										<?php } ?>
										</div>
										
										<div class="investment-control zalo-link position-absolute top-0 end-0 p-1 d-flex">
										<?php if($investment_data['zalo']) { ?>
											<a class="btn btn-sm btn-danger btn-shadow fw-bold ms-1" href="<?=esc_url($investment_data['zalo'])?>" target="_blank">Zalo</a>
										<?php } ?>
										<?php if($default_data['zalo']) { ?>
											<a class="btn btn-sm btn-primary btn-shadow fw-bold ms-1" href="<?=esc_url($default_data['zalo'])?>" target="_blank">Zalo</a>
										<?php } ?>
										</div>

										<div class="investment-control position-absolute start-0 bottom-0 p-1 z-3 d-flex">
											<?php if($default_data['url']) { ?>
											<a class="btn btn-sm btn-primary btn-shadow fw-bold me-1" href="<?=esc_url($default_data['url'])?>" target="_blank">Gốc</a>
											<?php } ?>
											<?php if($default_data['pcpath']) { ?>
											<a class="btn btn-sm btn-primary btn-shadow fw-bold me-1" href="openfolder://open?path=<?=esc_attr($default_data['pcpath'])?>" target="_blank">Thư mục</a>
											<?php } ?>
										</div>
									</div>
									<div class="investment-info text-center px-1">
										<div class="investment-title pt-3 mb-1 fs-5 text-green text-uppercase">
											<?php echo esc_html(get_the_title( $investment_id )); ?>
										</div>
										<?php
										$investment_note = ($investment_data['note'])?$investment_data['note']:$default_data['note'];
										if($investment_note) {
										?>
										<div class="investment-note mb-1">
											<div class="text-<?php echo ($investment_data['note'])?'red':'yellow'; ?> fw-bold"><?php echo esc_html($investment_note); ?></div>
										</div>
										<?php
										}
										?>
										<div class="d-flex flex-wrap justify-content-center investment-url1 mb-3">
											<?php
											if($investment_data['url1']) {
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($investment_data['url1'])?>" target="_blank">Link 1</a>
												<?php
											}

											if($investment_data['url2']) {
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($investment_data['url2'])?>" target="_blank">Link 2</a>
												<?php
											}

											if($investment_data['url3']) {
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($investment_data['url3'])?>" target="_blank">Link 3</a>
												<?php
											}

											if($investment_data['url4']) {
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($investment_data['url4'])?>" target="_blank">Link 4</a>
												<?php
											}

											if($investment_data['url5']) {
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($investment_data['url5'])?>" target="_blank">Link 5</a>
												<?php
											}
											?>
										</div>
									</div>

									<button type="button" class="arrange-item btn btn-sm btn-warning dashicons-before dashicons-arrow-up-alt position-absolute start-0 bottom-0 ms-1 mb-1" data-direction="start" data-id="<?=$investment_id?>" title="Đẩy lên đầu"></button>
									<button type="button" class="arrange-item btn btn-sm btn-warning dashicons-before dashicons-arrow-down-alt position-absolute end-0 bottom-0 me-1 mb-1" data-direction="end" data-id="<?=$investment_id?>" title="Đẩy xuống cuối"></button>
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
