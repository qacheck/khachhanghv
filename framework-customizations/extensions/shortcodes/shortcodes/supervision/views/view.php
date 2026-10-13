<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}
$shortcode = fw_ext( 'shortcodes' )->get_shortcode('supervision');

/**
 * @var array $atts
 */
$supervision_cats = get_terms(['taxonomy' => 'supervision_cat','parent'=>0]);

if($supervision_cats) {
?>
<div class="fw-shortcode-supervisions">
	<div class="accordion">
		<?php
		foreach ($supervision_cats as $key => $value) {
		?>
		<section class="accordion-item mb-3">
			<h2 class="accordion-header" id="accordion-header-<?=$value->term_id?>">
				<button class="accordion-button text-uppercase" type="button" data-bs-toggle="collapse" data-bs-target="#panels-<?=$key?>" aria-expanded="true" aria-controls="panels-<?=$key?>"><?=esc_html($value->name)?></button>
			</h2>
			<div id="panels-<?=$key?>" class="accordion-collapse collapse show">
				<div class="accordion-body">
					<div class="row items justify-content-center<?php if(!wp_is_mobile()) { ?> supervision-sortable<?php } ?>">
					<?php
					$supervisions = get_posts([
						'post_type' => 'supervision',
						'posts_per_page' => -1,
						'post_status' => 'publish',
						'fields' => 'ids',
						'tax_query' => [
							'cat' => [
								'taxonomy' => 'supervision_cat',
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
					if($supervisions) {
						foreach($supervisions as $supervision_id) {
							$default = $shortcode->get_default_data($supervision_id);

							$default_files = [];

							if($default['file1']) $default_files['file1'] = $default['file1'];
							if($default['file2']) $default_files['file2'] = $default['file2'];
							if($default['file3']) $default_files['file3'] = $default['file3'];
							if($default['file4']) $default_files['file4'] = $default['file4'];
							if($default['file5']) $default_files['file5'] = $default['file5'];

							$supervision_data = $shortcode->get_data($supervision_id);

							$supervision_removed = get_post_meta( $supervision_id, '_supervision_removed', true );
							$supervision_hide = get_post_meta( $supervision_id, '_supervision_hide', true );

							$item_class = '';

							if($supervision_hide=='no') {
								$item_class .= ' active';
							}

							if($supervision_removed=='yes') {
								$item_class .= ' removed';
							}
							
							?>
							<div class="col-lg-3 col-md-6 supervision-item supervision-item-<?=$supervision_id?> mb-4<?=$item_class?>" data-id="<?=$supervision_id?>">
								<div class="supervision supervision-<?=$supervision_id?> h-100 bg-black border border-dark position-relative pb-5">
									<div class="row g-0 progressing-bar supervision-progress text-center text-yellow">
										<div class="col supervision-proc1">
										<?php
										if($supervision_data['proc1']!='') {
											?>
											<div class="bg-danger" title="<?=esc_attr($supervision_data['proc1_label'])?>">
												<?php echo esc_html(date('d/m', strtotime($supervision_data['proc1']))); ?>
											</div>
											<?php
										}
										?>
										</div>
										<div class="col supervision-proc2">
											<?php
											if($supervision_data['proc2']!='') {
												?>
												<div class="bg-danger" title="<?=esc_attr($supervision_data['proc2_label'])?>">
													<?php echo esc_html(date('d/m', strtotime($supervision_data['proc2']))); ?>
												</div>
												<?php
											}
											?>
										</div>
										<div class="col supervision-proc3">
											<?php
											if($supervision_data['proc3']!='') {
												?>
												<div class="bg-danger" title="<?=esc_attr($supervision_data['proc3_label'])?>">
													<?php echo esc_html(date('d/m', strtotime($supervision_data['proc3']))); ?>
												</div>
												<?php
											}
											?>
										</div>
										<div class="col supervision-proc4">
											<?php
											if($supervision_data['proc4']!='') {
												?>
												<div class="bg-danger" title="<?=esc_attr($supervision_data['proc4_label'])?>">
													<?php echo esc_html(date('d/m', strtotime($supervision_data['proc4']))); ?>
												</div>
												<?php
											}
											?>
										</div>	
									</div>
									<div class="supervision-thumbnail position-relative">
										<div class="supervision-control position-absolute top-0 start-0 p-1 z-3 d-flex">
											<div class="supervision-default-content">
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
											<div class="supervision-content">
											<?php
											if($supervision_data['content']!='') {
												$content = '<div class="copy-text">'.wp_format_content($supervision_data['content']).'</div><div class="text-end mb-3"><a class="zalo-copy btn btn-sm btn-primary" href="#">Copy</a></div>';
												?>
												<button type="button" class="btn-shadow btn btn-sm btn-danger fw-bold me-1" data-bs-toggle="popover" data-bs-title="Nội dung áp dụng" data-bs-content="<?=esc_attr($content)?>" data-bs-html="true" data-bs-sanitize="false">ÁP DỤNG</button>
												<?php
											}
											?>
											</div>
										</div>

										<div class="thumbnail-image position-absolute w-100 h-100 start-0 top-0 border-bottom border-top border-dark">
											<?php
											if(has_post_thumbnail( $supervision_id )) {
												echo get_the_post_thumbnail( $supervision_id, 'full' );
											} else {
												?>
												<div class="thumbnail-title d-flex w-100 h-100 align-items-center text-center justify-content-center">
													<?=nl2br(esc_textarea(get_post_meta($supervision_id, '_thumbnail_title', true)))?>
												</div>
												<?php
											}
											?>
										</div>

										<div class="supervision-control position-absolute bottom-0 end-0 m-1 d-flex">
											<?php if(current_user_can('edit_supervisions')) { ?>

											<button class="btn-shadow supervision-toggle btn btn-sm btn-danger text-yellow ms-1" type="button" data-supervision="<?=$supervision_id?>" data-supervision-title="<?php echo esc_attr(get_the_title( $supervision_id )); ?>" data-bs-toggle="tooltip" data-bs-custom-class="violet-tooltip" title="<?php echo ($supervision_removed!='yes')?'Loại bỏ':'Sử dụng'; ?>"></button>

											<button class="btn-shadow supervision-hide btn btn-sm btn-danger text-yellow ms-1" type="button" data-supervision="<?=$supervision_id?>" data-supervision-title="<?php echo esc_attr(get_the_title( $supervision_id )); ?>" data-bs-toggle="tooltip" data-bs-custom-class="violet-tooltip" title="<?php echo ($supervision_hide=='no')?'Ẩn':'Hiện'; ?>"></button>

											<a href="<?php echo get_edit_post_link( $supervision_id ); ?>" class="btn btn-sm btn-primary btn-shadow fw-bold ms-1" target="blank" title="Sửa chi tiết"><span class="dashicons dashicons-edit-page"></span></a>

											<button type="button" class="btn btn-sm btn-danger btn-shadow text-yellow fw-bold ms-1" data-bs-toggle="modal" data-bs-target="#edit-supervisions" data-supervision="<?=$supervision_id?>" data-supervisions-title="<?php echo esc_attr(get_the_title( $supervision_id )); ?>"><span class="dashicons dashicons-edit" title="Sửa nhanh"></span></button>
											<?php } ?>
										</div>

										<div class="supervision-control zalo-link position-absolute top-0 end-0 p-1 d-flex">
										<?php if($supervision_data['zalo']) { ?>
											<a class="btn btn-sm btn-danger btn-shadow fw-bold ms-1" href="<?=esc_url($supervision_data['zalo'])?>" target="_blank">Zalo</a>
										<?php } ?>
										<?php if($default['zalo']) { ?>
											<a class="btn btn-sm btn-primary btn-shadow fw-bold ms-1" href="<?=esc_url($default['zalo'])?>" target="_blank">Zalo</a>
										<?php } ?>
										</div>

										<div class="supervision-control position-absolute start-0 bottom-0 p-1 z-3 d-flex">
											<?php if($default['url']) { ?>
											<a class="btn btn-sm btn-primary btn-shadow fw-bold me-1" href="<?=esc_url($default['url'])?>" target="_blank">Gốc</a>
											<?php } ?>
											<?php if($default['pcpath']) { ?>
											<a class="btn btn-sm btn-primary btn-shadow fw-bold me-1" href="openfolder://open?path=<?=esc_attr($default['pcpath'])?>" target="_blank">Thư mục</a>
											<?php } ?>
										</div>
									</div>
									<div class="supervision-info text-center px-1 pb-3">
										<div class="supervision-title pt-3 mb-2 fs-5 text-green text-uppercase">
											<?php echo esc_html(get_the_title( $supervision_id )); ?>
										</div>
										<?php
										if($default['phone']) {
											$phone_number_2 = sanitize_phone_number($default['phone']);
											?>
											<div class="supervision-phone mb-1 d-flex justify-content-center align-items-center flex-wrap">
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
										?>

										<?php
										if($supervision_data['phone']) {
											$phone_number_2 = sanitize_phone_number($supervision_data['phone']);
											?>
											<div class="zalo-phone mb-1 d-flex justify-content-center align-items-center flex-wrap">
												<span class="text-red fw-bold"><?php echo esc_html($supervision_data['phone']); ?></span>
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
										?>

										<?php
										if($default['note']) {
										?>
										<div class="zalo-note mt-2">
											<div class="text-yellow fw-bold"><?php echo esc_html($default['note']); ?></div>
										</div>
										<?php
										}
										?>

										<?php
										if($supervision_data['note']) {
										?>
										<div class="supervision-note mt-2">
											<div class="text-red fw-bold"><?php echo esc_html($supervision_data['note']); ?></div>
										</div>
										<?php
										}
										?>

										<?php if($default_files) { ?>
										<div class="d-flex flex-wrap justify-content-center zalo-files mt-2">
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
										<?php } ?>

										<?php if($supervision_data['file1'] || $supervision_data['file2'] || $supervision_data['file3'] || $supervision_data['file4'] || $supervision_data['file5']) { ?>
										<div class="d-flex flex-wrap justify-content-center zalo-files mt-2">
											<?php
											if($supervision_data['file1']) {
												$file_url = wp_get_attachment_url($supervision_data['file1']);
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($file_url)?>" target="_blank">File 1</a>
												<?php
											}
											if($supervision_data['file2']) {
												$file_url = wp_get_attachment_url($supervision_data['file2']);
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($file_url)?>" target="_blank">File 2</a>
												<?php
											}
											if($supervision_data['file3']) {
												$file_url = wp_get_attachment_url($supervision_data['file3']);
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($file_url)?>" target="_blank">File 3</a>
												<?php
											}
											if($supervision_data['file4']) {
												$file_url = wp_get_attachment_url($supervision_data['file4']);
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($file_url)?>" target="_blank">File 4</a>
												<?php
											}
											if($supervision_data['file5']) {
												$file_url = wp_get_attachment_url($supervision_data['file5']);
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($file_url)?>" target="_blank">File 5</a>
												<?php
											}
											?>
										</div>
										<?php } ?>

										<div class="d-flex flex-wrap justify-content-center supervision-urls mt-2">
											<?php
											if($supervision_data['url']) {
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($supervision_data['url'])?>" target="_blank">Link dữ liệu</a>
												<?php
											}
											?>
										</div>
									</div>

									<button type="button" class="arrange-item btn btn-sm btn-warning dashicons-before dashicons-arrow-up-alt position-absolute start-0 bottom-0 ms-1 mb-1" data-direction="start" data-id="<?=$supervision_id?>" title="Đẩy lên đầu"></button>
									<button type="button" class="arrange-item btn btn-sm btn-warning dashicons-before dashicons-arrow-down-alt position-absolute end-0 bottom-0 me-1 mb-1" data-direction="end" data-id="<?=$supervision_id?>" title="Đẩy xuống cuối"></button>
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
