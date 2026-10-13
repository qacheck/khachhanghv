<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}
$shortcode = fw_ext( 'shortcodes' )->get_shortcode('filming');

/**
 * @var array $atts
 */
$filming_cats = get_terms(['taxonomy' => 'filming_cat','parent'=>0]);

if($filming_cats) {
?>
<div class="fw-shortcode-filmings">
	<div class="accordion">
		<?php
		foreach ($filming_cats as $key => $value) {
			$filmings = get_posts([
				'post_type' => 'filming',
				'posts_per_page' => -1,
				'post_status' => 'publish',
				'fields' => 'ids',
				'tax_query' => [
					'cat' => [
						'taxonomy' => 'filming_cat',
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
			if($filmings) {
			?>
			<section class="accordion-item mb-3">
				<h2 class="accordion-header" id="accordion-header-<?=$value->term_id?>">
					<button class="accordion-button text-uppercase" type="button" data-bs-toggle="collapse" data-bs-target="#panels-<?=$key?>" aria-expanded="true" aria-controls="panels-<?=$key?>"><?=esc_html($value->name)?></button>
				</h2>
				<div id="panels-<?=$key?>" class="accordion-collapse collapse show">
					<div class="accordion-body">
						<div class="row items justify-content-center<?php if(!wp_is_mobile()) { ?> filming-sortable<?php } ?>">
						<?php
						foreach($filmings as $filming_id) {
							$default = $shortcode->get_default_data($filming_id);

							$default_files = [];

							if($default['file1']) $default_files['file1'] = $default['file1'];
							if($default['file2']) $default_files['file2'] = $default['file2'];
							if($default['file3']) $default_files['file3'] = $default['file3'];
							if($default['file4']) $default_files['file4'] = $default['file4'];
							if($default['file5']) $default_files['file5'] = $default['file5'];

							$filming_data = $shortcode->get_data($filming_id);

							$files = [];

							if($filming_data['file1']) $files['file1'] = $filming_data['file1'];
							if($filming_data['file2']) $files['file2'] = $filming_data['file2'];
							if($filming_data['file3']) $files['file3'] = $filming_data['file3'];
							if($filming_data['file4']) $files['file4'] = $filming_data['file4'];
							if($filming_data['file5']) $files['file5'] = $filming_data['file5'];

							$filming_removed = get_post_meta( $filming_id, '_filming_removed', true );
							$filming_hide = get_post_meta( $filming_id, '_filming_hide', true );

							$item_class = '';

							if($filming_hide=='no') {
								$item_class .= ' active';
							}

							if($filming_removed=='yes') {
								$item_class .= ' removed';
							}
							
							?>
							<div class="col-lg-3 col-md-6 filming-item filming-item-<?=$filming_id?> mb-4<?=$item_class?>" data-id="<?=$filming_id?>">
								<div class="filming filming-<?=$filming_id?> h-100 bg-black border border-dark position-relative pb-5">
									<div class="row g-0 progressing-bar filming-progress text-center text-yellow">
										<div class="col filming-proc1">
										<?php
										if($filming_data['proc1']!='') {
											?>
											<div class="bg-danger" title="<?=esc_attr($filming_data['proc1_label'])?>">
												<?php echo esc_html(date('d/m', strtotime($filming_data['proc1']))); ?>
											</div>
											<?php
										}
										?>
										</div>
										<div class="col filming-proc2">
											<?php
											if($filming_data['proc2']!='') {
												?>
												<div class="bg-danger" title="<?=esc_attr($filming_data['proc2_label'])?>">
													<?php echo esc_html(date('d/m', strtotime($filming_data['proc2']))); ?>
												</div>
												<?php
											}
											?>
										</div>
										<div class="col filming-proc3">
											<?php
											if($filming_data['proc3']!='') {
												?>
												<div class="bg-danger" title="<?=esc_attr($filming_data['proc3_label'])?>">
													<?php echo esc_html(date('d/m', strtotime($filming_data['proc3']))); ?>
												</div>
												<?php
											}
											?>
										</div>
										<div class="col filming-proc4">
											<?php
											if($filming_data['proc4']!='') {
												?>
												<div class="bg-danger" title="<?=esc_attr($filming_data['proc4_label'])?>">
													<?php echo esc_html(date('d/m', strtotime($filming_data['proc4']))); ?>
												</div>
												<?php
											}
											?>
										</div>	
									</div>
									<div class="filming-thumbnail position-relative">
										<div class="filming-control position-absolute top-0 start-0 p-1 z-3 d-flex">
											<div class="filming-default-content">
											<?php
											if($default['content']!='') {
												$filming_content = '<div class="copy-text">'.wp_format_content($default['content']).'</div><div class="text-end mb-3">';

												if(isset($default['content_voice']['attachment_id'])) {
													$filming_content .= '<div class="require-content-voice d-flex">'.wp_audio_shortcode(['src'=>$default['content_voice']['url'], 'preload'  => 'none', 'class'=>'wp-audio-shortcode', 'style'=>'width: 300px;']);

													$filming_content .= '<a href="'.admin_url("admin-ajax.php").'?action=force_download_attachment&id='.$default['content_voice']['attachment_id'].'" download class="audio-download d-flex align-items-center px-2 text-white"><span class="dashicons dashicons-download" target="_blank"></span></a></div>';
												}

												$filming_content .= '<a class="zalo-copy btn btn-sm btn-primary" href="#">Copy</a></div>';
												?>
												<button type="button" class="btn-shadow btn btn-sm btn-primary fw-bold me-1" data-bs-toggle="popover"<?php echo (isset($default['content_voice']['attachment_id']))?' data-bs-custom-class="popover-has-voice"':''?> data-bs-title="Nội dung yêu cầu" data-bs-content="<?=esc_attr($filming_content)?>" data-bs-html="true" data-bs-sanitize="false">Đề bài</button>
												<?php
											}
											?>
											</div>
											<div class="filming-content">
											<?php
											if($filming_data['content']!='') {
												$content = '<div class="copy-text">'.wp_format_content($filming_data['content']).'</div><div class="text-end mb-3"><a class="zalo-copy btn btn-sm btn-primary" href="#">Copy</a></div>';
												?>
												<button type="button" class="btn-shadow btn btn-sm btn-danger fw-bold me-1" data-bs-toggle="popover" data-bs-title="Nội dung áp dụng" data-bs-content="<?=esc_attr($content)?>" data-bs-html="true" data-bs-sanitize="false">ÁP DỤNG</button>
												<?php
											}
											?>
											</div>
										</div>

										<div class="thumbnail-image position-absolute w-100 h-100 start-0 top-0 border-bottom border-top border-dark">
											<?php
											if(has_post_thumbnail( $filming_id )) {
												echo get_the_post_thumbnail( $filming_id, 'full' );
											} else {
												?>
												<div class="thumbnail-title d-flex w-100 h-100 align-items-center text-center justify-content-center">
													<?=nl2br(esc_textarea(get_post_meta($filming_id, '_thumbnail_title', true)))?>
												</div>
												<?php
											}
											?>
										</div>

										<div class="filming-control position-absolute bottom-0 end-0 m-1 d-flex">
											<?php if(current_user_can('edit_filmings')) { ?>

											<button class="btn-shadow filming-toggle btn btn-sm btn-danger text-yellow ms-1" type="button" data-filming="<?=$filming_id?>" data-filming-title="<?php echo esc_attr(get_the_title( $filming_id )); ?>" data-bs-toggle="tooltip" data-bs-custom-class="violet-tooltip" title="<?php echo ($filming_removed!='yes')?'Loại bỏ':'Sử dụng'; ?>"></button>

											<button class="btn-shadow filming-hide btn btn-sm btn-danger text-yellow ms-1" type="button" data-filming="<?=$filming_id?>" data-filming-title="<?php echo esc_attr(get_the_title( $filming_id )); ?>" data-bs-toggle="tooltip" data-bs-custom-class="violet-tooltip" title="<?php echo ($filming_hide=='no')?'Ẩn':'Hiện'; ?>"></button>

											<a href="<?php echo get_edit_post_link( $filming_id ); ?>" class="btn btn-sm btn-primary btn-shadow fw-bold ms-1" target="blank" title="Sửa chi tiết"><span class="dashicons dashicons-edit-page"></span></a>

											<button type="button" class="btn btn-sm btn-danger btn-shadow text-yellow fw-bold ms-1" data-bs-toggle="modal" data-bs-target="#edit-filmings" data-filming="<?=$filming_id?>" data-filmings-title="<?php echo esc_attr(get_the_title( $filming_id )); ?>"><span class="dashicons dashicons-edit" title="Sửa nhanh"></span></button>
											<?php } ?>
										</div>

										<div class="filming-control zalo-link position-absolute top-0 end-0 p-1 d-flex">
										<?php if($filming_data['zalo']) { ?>
											<a class="btn btn-sm btn-danger btn-shadow fw-bold ms-1" href="<?=esc_url($filming_data['zalo'])?>" target="_blank">Zalo</a>
										<?php } ?>
										<?php if($default['zalo']) { ?>
											<a class="btn btn-sm btn-primary btn-shadow fw-bold ms-1" href="<?=esc_url($default['zalo'])?>" target="_blank">Zalo</a>
										<?php } ?>
										</div>

										<div class="filming-control position-absolute start-0 bottom-0 p-1 z-3 d-flex">
											<?php if($default['url']) { ?>
											<a class="btn btn-sm btn-primary btn-shadow fw-bold me-1" href="<?=esc_url($default['url'])?>" target="_blank">Gốc</a>
											<?php } ?>
											<?php if($default['pcpath']) { ?>
											<a class="btn btn-sm btn-primary btn-shadow fw-bold me-1" href="openfolder://open?path=<?=esc_attr($default['pcpath'])?>" target="_blank">Thư mục</a>
											<?php } ?>
										</div>
									</div>
									<div class="filming-info text-center px-1 pb-3">
										<div class="filming-title pt-3 mb-2 fs-5 text-green text-uppercase">
											<?php echo esc_html(get_the_title( $filming_id )); ?>
										</div>
										
										<?php
										if($default['phone']) {
										?>
										<div class="filming-phone mt-2 d-flex justify-content-center">
										<?php
											$phone_number = sanitize_phone_number($default['phone']);
											if($phone_number!='') { ?>
											<div class="btn-group btn-group-sm m-1">
												<span class="btn btn-primary user-select active"><?php echo esc_html($default['phone']); ?></span>
												<a class="btn btn-warning d-flex align-items-center" href="<?=esc_url(zalo_chat_url($phone_number))?>" target="_blank">Zalo</a>
											</div>
											<?php } ?>
										</div>
										<?php } ?>

										<?php
										if($filming_data['phone']) {
										?>
										<div class="filming-phone mt-2 d-flex justify-content-center">
										<?php
											$phone_number = sanitize_phone_number($filming_data['phone']);
											if($phone_number!='') { ?>
											<div class="btn-group btn-group-sm m-1">
												<span class="btn btn-danger user-select active"><?php echo esc_html($filming_data['phone']); ?></span>
												<a class="btn btn-warning d-flex align-items-center" href="<?=esc_url(zalo_chat_url($phone_number))?>" target="_blank">Zalo</a>
											</div>
											<?php } ?>
										</div>
										<?php } ?>

										<?php
										if($default['note']) {
										?>
										<div class="filming-note mt-2 d-flex justify-content-center">
											<div class="text-yellow">
												<?php echo esc_html($default['note']); ?></span>
											</div>
										</div>
										<?php } ?>
										
										<?php
										if($filming_data['note']) {
										?>
										<div class="filming-note mt-2 d-flex justify-content-center">
											<div class="text-red">
												<?php echo esc_html($filming_data['note']); ?></span>
											</div>
										</div>
										<?php } ?>

										<?php if($default['url1'] || $default['url2'] || $default['url3'] || $default['url4'] || $default['url5']) { ?>
										<div class="d-flex flex-wrap justify-content-center filming-urls mt-2">
											<?php
											if($default['url1']) {
												?>
												<a class="btn btn-sm btn-primary my-1 mx-1" href="<?=esc_url($default['url1'])?>" target="_blank">Link 1</a>
												<?php
											}
											if($default['url2']) {
												?>
												<a class="btn btn-sm btn-primary my-1 mx-1" href="<?=esc_url($default['url2'])?>" target="_blank">Link 2</a>
												<?php
											}
											if($default['url3']) {
												?>
												<a class="btn btn-sm btn-primary my-1 mx-1" href="<?=esc_url($default['url3'])?>" target="_blank">Link 3</a>
												<?php
											}
											if($default['url4']) {
												?>
												<a class="btn btn-sm btn-primary my-1 mx-1" href="<?=esc_url($default['url4'])?>" target="_blank">Link 4</a>
												<?php
											}
											if($default['url5']) {
												?>
												<a class="btn btn-sm btn-primary my-1 mx-1" href="<?=esc_url($default['url5'])?>" target="_blank">Link 5</a>
												<?php
											}
											
											?>
										</div>
										<?php } ?>

										<?php if($filming_data['url1'] || $filming_data['url2'] || $filming_data['url3'] || $filming_data['url4'] || $filming_data['url5']) { ?>
										<div class="d-flex flex-wrap justify-content-center filming-urls mt-2">
											<?php
											if($filming_data['url1']) {
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($filming_data['url1'])?>" target="_blank">Link 1</a>
												<?php
											}
											if($filming_data['url2']) {
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($filming_data['url2'])?>" target="_blank">Link 2</a>
												<?php
											}
											if($filming_data['url3']) {
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($filming_data['url3'])?>" target="_blank">Link 3</a>
												<?php
											}
											if($filming_data['url4']) {
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($filming_data['url4'])?>" target="_blank">Link 4</a>
												<?php
											}
											if($filming_data['url5']) {
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($filming_data['url5'])?>" target="_blank">Link 5</a>
												<?php
											}
											
											?>
										</div>
										<?php } ?>

										<?php if($default_files) { ?>
										<div class="d-flex flex-wrap justify-content-center filming-files mt-2">
											<?php
											foreach ($default_files as $file_key => $file_value) {
												$file_url = wp_get_attachment_url($file_value['attachment_id']);
												?>
												<a class="btn btn-sm btn-primary my-1 mx-1" href="<?=esc_url($file_url)?>" target="_blank">File <?=esc_html(substr($file_key, 4))?></a>
												<?php
											}
											?>
										</div>
										<?php } ?>

										<?php if($files) { ?>
										<div class="d-flex flex-wrap justify-content-center filming-files mt-2">
											<?php
											foreach ($files as $file_key => $file_value) {
												$file_url = wp_get_attachment_url($file_value['attachment_id']);
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($file_url)?>" target="_blank">File <?=esc_html(substr($file_key, 4))?></a>
												<?php
											}
											?>
										</div>
										<?php } ?>

									</div>

									<button type="button" class="arrange-item btn btn-sm btn-warning dashicons-before dashicons-arrow-up-alt position-absolute start-0 bottom-0 ms-1 mb-1" data-direction="start" data-id="<?=$filming_id?>" title="Đẩy lên đầu"></button>
									<button type="button" class="arrange-item btn btn-sm btn-warning dashicons-before dashicons-arrow-down-alt position-absolute end-0 bottom-0 me-1 mb-1" data-direction="end" data-id="<?=$filming_id?>" title="Đẩy xuống cuối"></button>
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
