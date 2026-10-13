<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

$shortcode = $this; // module hiện tại (Shortcode_Module::render)

/**
 * @var array $atts
 */
global $current_employee;

$work_cats = get_terms(['taxonomy' => 'work_cat','parent'=>0]);

if($work_cats && $current_employee) {

	$work_show = get_term_meta($current_employee->term_id, 'work_show', true);
	if(empty($work_show)) $work_show = [];

	$work_removed = get_term_meta($current_employee->term_id, 'work_removed', true);
	if(empty($work_removed)) $work_removed = [];

	$data = $shortcode->get_data($current_employee->term_id);

	?>
	<div class="fw-shortcode-works">
		<div class="accordion">
		<?php
		foreach ($work_cats as $key => $value) {
		?>
		<section class="accordion-item mb-3">
			<h2 class="accordion-header" id="accordion-header-<?=$value->term_id?>">
				<button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#panels-<?=$value->term_id?>" aria-expanded="true" aria-controls="panels-<?=$value->term_id?>"><?=esc_html($value->name)?></button>
			</h2>
			<div id="panels-<?=$value->term_id?>" class="accordion-collapse collapse show">
  				<div class="accordion-body">
					<div class="row items justify-content-center<?php if(!wp_is_mobile()) { ?> work-sortable<?php } ?>">
					<?php
					$works = get_posts([
						'post_type' => 'work',
						'posts_per_page' => -1,
						'post_status' => 'publish',
						'fields' => 'ids',
						'tax_query' => [
							'cat' => [
								'taxonomy' => 'work_cat',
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
					if($works) {
						foreach($works as $work_id) {
							
							$default_data = $shortcode->get_default_data($work_id);

							$work_data = $shortcode->get_work_data_from_data($work_id, $data);

							$item_class = '';

							if(in_array($work_id, $work_show)) {
								$item_class .= ' active';
							}

							if(in_array($work_id, $work_removed)) {
								$item_class .= ' removed';
							}
							?>
							<div class="col-lg-3 col-md-6 work-item work-item-<?=$work_id?> mb-4<?=$item_class?>" data-id="<?=$work_id?>">
								<div class="work work-<?=$work_id?> border border-dark h-100 bg-black position-relative pb-5">
									<div class="row g-0 progressing-bar work-progress text-center text-yellow">
										<div class="col work-proc1">
										<?php
										if($work_data['proc1']!='') {
											?>
											<div class="bg-danger" title="<?=esc_attr($work_data['proc1_label'])?>">
												<?php echo esc_html(date('d/m', strtotime($work_data['proc1']))); ?>
											</div>
											<?php
										}
										?>
										</div>
										<div class="col work-proc2">
											<?php
											if($work_data['proc2']!='') {
												?>
												<div class="bg-danger" title="<?=esc_attr($work_data['proc2_label'])?>">
													<?php echo esc_html(date('d/m', strtotime($work_data['proc2']))); ?>
												</div>
												<?php
											}
											?>
										</div>
										<div class="col work-proc3">
											<?php
											if($work_data['proc3']!='') {
												?>
												<div class="bg-danger" title="<?=esc_attr($work_data['proc3_label'])?>">
													<?php echo esc_html(date('d/m', strtotime($work_data['proc3']))); ?>
												</div>
												<?php
											}
											?>
										</div>
										<div class="col work-proc4">
											<?php
											if($work_data['proc4']!='') {
												?>
												<div class="bg-danger" title="<?=esc_attr($work_data['proc4_label'])?>">
													<?php echo esc_html(date('d/m', strtotime($work_data['proc4']))); ?>
												</div>
												<?php
											}
											?>
										</div>	
									</div>
									<div class="work-thumbnail position-relative">
										<div class="work-control position-absolute top-0 start-0 p-1 z-3 d-flex flex-wrap">
											<div class="work-default-content">
											<?php
											if($default_data['content']!='') {
												$work_content = '<div class="copy-text">'.wp_format_content($default_data['content']).'</div><div class="text-end mb-3">';

												if(isset($default_data['content_voice']['attachment_id'])) {
													$work_content .= '<div class="require-content-voice d-flex">'.wp_audio_shortcode(['src'=>$default_data['content_voice']['url'], 'preload'  => 'none', 'class'=>'wp-audio-shortcode', 'style'=>'width: 300px;']);

													$work_content .= '<a href="'.admin_url("admin-ajax.php").'?action=force_download_attachment&id='.$default_data['content_voice']['attachment_id'].'" download class="audio-download d-flex align-items-center px-2 text-white"><span class="dashicons dashicons-download" target="_blank"></span></a></div>';
												}

												$work_content .= '<a class="zalo-copy btn btn-sm btn-primary" href="#">Copy</a></div>';
												?>
												<button type="button" class="btn-shadow btn btn-sm btn-primary fw-bold me-1" data-bs-toggle="popover"<?php echo (isset($default_data['content_voice']['attachment_id']))?' data-bs-custom-class="popover-has-voice"':''?> data-bs-title="Nội dung yêu cầu" data-bs-content="<?=esc_attr($work_content)?>" data-bs-html="true" data-bs-sanitize="false">Đề bài</button>
												<?php
											}
											?>
											</div>
											<div class="work-content">
											<?php
										
											if($work_data['content']!='') {
												$content = '<div class="copy-text">'.wp_format_content($work_data['content']).'</div><div class="text-end mb-3"><a class="zalo-copy btn btn-sm btn-primary" href="#">Copy</a></div>';
												?>
												<button type="button" class="btn-shadow btn btn-sm btn-danger fw-bold me-1" data-bs-toggle="popover" data-bs-title="Nội dung áp dụng" data-bs-content="<?=esc_attr($content)?>" data-bs-html="true" data-bs-sanitize="false">ÁP DỤNG</button>
												<?php
											}
											?>
											</div>
											<div class="w-100 mt-2">
												<div class="file-download">
												<?php
												if($work_data['file_id']!='') {
													$attachment_url = wp_get_attachment_url($work_data['file_id']);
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
											if(has_post_thumbnail( $work_id )) {
												echo get_the_post_thumbnail( $work_id, 'full' );
											} else {
												?>
												<div class="thumbnail-title d-flex w-100 h-100 align-items-center text-center justify-content-center">
													<?=nl2br(esc_textarea(get_post_meta($work_id, '_thumbnail_title', true)))?>
												</div>
												<?php
											}
											?>
										</div>

										<div class="work-control position-absolute bottom-0 end-0 m-1">
										<?php if(current_user_can('edit_works')) { ?>
											<div class="d-flex mt-2 justify-content-end">
												<button class="work-data btn btn-sm btn-info ms-1 dashicons-before dashicons-info-outline" type="button" data-bs-toggle="modal" data-bs-target="#work-data" data-work="<?=$work_id?>" data-work-title="<?php echo esc_attr(get_the_title( $work_id )); ?>">
												</button>
											</div>
											<div class="d-flex mt-2 justify-content-end">
												<button class="work-toggle btn btn-sm btn-danger ms-1" type="button" data-employee="<?=$current_employee->term_id?>" data-work="<?=$work_id?>" data-work-title="<?php echo esc_attr(get_the_title( $work_id )); ?>" title="<?php echo (in_array($work_id, $work_removed))?'Sử dụng':'Loại bỏ'; ?>"></button>
												<button class="work-show btn btn-sm btn-danger text-yellow ms-1" type="button" data-employee="<?=$current_employee->term_id?>" data-work="<?=$work_id?>" data-work-title="<?php echo esc_attr(get_the_title( $work_id )); ?>" title="Ẩn/Hiện"></button>
												<a href="<?php echo get_edit_post_link( $work_id ); ?>" class="btn btn-sm btn-primary btn-shadow fw-bold ms-1" target="blank" title="Sửa chi tiết"><span class="dashicons dashicons-edit-page"></span></a>
												<button type="button" class="btn btn-sm btn-danger btn-shadow text-yellow fw-bold ms-1" data-bs-toggle="modal" data-bs-target="#edit-work" data-employee="<?=$current_employee->term_id?>" data-work="<?=$work_id?>" data-work-title="<?php echo esc_attr(get_the_title( $work_id )); ?>"><span class="dashicons dashicons-edit" title="Sửa nhanh"></span></button>
											</div>
										<?php } ?>
										</div>
										
										<div class="work-control zalo-link position-absolute top-0 end-0 p-1 d-flex">
										<?php if($work_data['zalo']) { ?>
											<a class="btn btn-sm btn-danger btn-shadow fw-bold ms-1" href="<?=esc_url($work_data['zalo'])?>" target="_blank">Zalo</a>
										<?php } ?>
										<?php if($default_data['zalo']) { ?>
											<a class="btn btn-sm btn-primary btn-shadow fw-bold ms-1" href="<?=esc_url($default_data['zalo'])?>" target="_blank">Zalo</a>
										<?php } ?>
										</div>

										<div class="work-control position-absolute start-0 bottom-0 p-1 z-3 d-flex">
											<?php if($default_data['url']) { ?>
											<a class="btn btn-sm btn-primary btn-shadow fw-bold me-1" href="<?=esc_url($default_data['url'])?>" target="_blank">Gốc</a>
											<?php } ?>
											<?php if($default_data['pcpath']) { ?>
											<a class="btn btn-sm btn-primary btn-shadow fw-bold me-1" href="openfolder://open?path=<?=esc_attr($default_data['pcpath'])?>" target="_blank">Thư mục</a>
											<?php } ?>
										</div>
									</div>
									<div class="work-info text-center px-1">
										<div class="work-title pt-3 mb-1 fs-5 text-green text-uppercase">
											<?php echo esc_html(get_the_title( $work_id )); ?>
										</div>
										<?php
										$work_note = ($work_data['note'])?$work_data['note']:$default_data['note'];
										if($work_note) {
										?>
										<div class="work-note mb-1">
											<div class="text-<?php echo ($work_data['note'])?'red':'yellow'; ?> fw-bold"><?php echo esc_html($work_note); ?></div>
										</div>
										<?php
										}
										?>
										<div class="d-flex flex-wrap justify-content-center work-urls mb-3">
											<?php
											if($work_data['url0']) {
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($work_data['url0'])?>" target="_blank">Hợp đồng</a>
												<?php
											}

											if($work_data['url1']) {
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($work_data['url1'])?>" target="_blank">Link 1</a>
												<?php
											}

											if($work_data['url2']) {
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($work_data['url2'])?>" target="_blank">Link 2</a>
												<?php
											}

											if($work_data['url3']) {
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($work_data['url3'])?>" target="_blank">Link 3</a>
												<?php
											}

											if($work_data['url4']) {
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($work_data['url4'])?>" target="_blank">Link 4</a>
												<?php
											}

											if($work_data['url5']) {
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($work_data['url5'])?>" target="_blank">Link 5</a>
												<?php
											}

											if($work_data['url6']) {
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($work_data['url6'])?>" target="_blank">Link 6</a>
												<?php
											}

											if($work_data['url7']) {
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($work_data['url7'])?>" target="_blank">Link 7</a>
												<?php
											}

											if($work_data['url8']) {
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($work_data['url8'])?>" target="_blank">Link 8</a>
												<?php
											}

											if($work_data['url9']) {
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($work_data['url9'])?>" target="_blank">Link 9</a>
												<?php
											}
											?>
										</div>
									</div>

									<button type="button" class="arrange-item btn btn-sm btn-warning dashicons-before dashicons-arrow-up-alt position-absolute start-0 bottom-0 ms-1 mb-1" data-direction="start" data-id="<?=$work_id?>" title="Đẩy lên đầu"></button>
									<button type="button" class="arrange-item btn btn-sm btn-warning dashicons-before dashicons-arrow-down-alt position-absolute end-0 bottom-0 me-1 mb-1" data-direction="end" data-id="<?=$work_id?>" title="Đẩy xuống cuối"></button>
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