<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}
$shortcode = $this; // module hiện tại (Shortcode_Module::render)

/**
 * @var array $atts
 */
$video_cats = get_terms(['taxonomy' => 'video_cat','parent'=>0]);

if($video_cats) {
?>
<div class="fw-shortcode-videos">
	<div class="accordion">
		<?php
		foreach ($video_cats as $key => $value) {
		?>
		<section class="accordion-item mb-3">
			<h2 class="accordion-header" id="accordion-header-<?=$value->term_id?>">
				<button class="accordion-button text-uppercase" type="button" data-bs-toggle="collapse" data-bs-target="#panels-<?=$key?>" aria-expanded="true" aria-controls="panels-<?=$key?>"><?=esc_html($value->name)?></button>
			</h2>
			<div id="panels-<?=$key?>" class="accordion-collapse collapse show">
				<div class="accordion-body">
					<div class="row items justify-content-center<?php if(!wp_is_mobile()) { ?> video-sortable<?php } ?>">
					<?php
					$videos = get_posts([
						'post_type' => 'video',
						'posts_per_page' => -1,
						'post_status' => 'publish',
						'fields' => 'ids',
						'tax_query' => [
							'cat' => [
								'taxonomy' => 'video_cat',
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
					if($videos) {
						foreach($videos as $video_id) {
							$default = $shortcode->get_default_data($video_id);

							$default_files = [];
		
							if($default['file1']) $default_files['file1'] = $default['file1'];
							if($default['file2']) $default_files['file2'] = $default['file2'];
							if($default['file3']) $default_files['file3'] = $default['file3'];
							if($default['file4']) $default_files['file4'] = $default['file4'];
							if($default['file5']) $default_files['file5'] = $default['file5'];

							$video_data = $shortcode->get_data($video_id);

							$video_removed = get_post_meta( $video_id, '_video_removed', true );
							$video_hide = get_post_meta( $video_id, '_video_hide', true );

							$item_class = '';

							if($video_hide=='no') {
								$item_class .= ' active';
							}

							if($video_removed=='yes') {
								$item_class .= ' removed';
							}
							
							?>
							<div class="col-lg-3 col-md-6 video-item video-item-<?=$video_id?> mb-4<?=$item_class?>" data-id="<?=$video_id?>">
								<div class="video video-<?=$video_id?> h-100 bg-black border border-dark position-relative pb-5">
									<div class="row g-0 progressing-bar video-progress text-center text-yellow">
										<div class="col video-proc1">
										<?php
										if($video_data['proc1']!='') {
											?>
											<div class="bg-danger" title="<?=esc_attr($video_data['proc1_label'])?>">
												<?php echo esc_html(date('d/m', strtotime($video_data['proc1']))); ?>
											</div>
											<?php
										}
										?>
										</div>
										<div class="col video-proc2">
											<?php
											if($video_data['proc2']!='') {
												?>
												<div class="bg-danger" title="<?=esc_attr($video_data['proc2_label'])?>">
													<?php echo esc_html(date('d/m', strtotime($video_data['proc2']))); ?>
												</div>
												<?php
											}
											?>
										</div>
										<div class="col video-proc3">
											<?php
											if($video_data['proc3']!='') {
												?>
												<div class="bg-danger" title="<?=esc_attr($video_data['proc3_label'])?>">
													<?php echo esc_html(date('d/m', strtotime($video_data['proc3']))); ?>
												</div>
												<?php
											}
											?>
										</div>
										<div class="col video-proc4">
											<?php
											if($video_data['proc4']!='') {
												?>
												<div class="bg-danger" title="<?=esc_attr($video_data['proc4_label'])?>">
													<?php echo esc_html(date('d/m', strtotime($video_data['proc4']))); ?>
												</div>
												<?php
											}
											?>
										</div>	
									</div>
									<div class="video-thumbnail position-relative">
										<div class="video-control position-absolute top-0 start-0 p-1 z-3 d-flex">
											<div class="video-default-content">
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
											<div class="video-content">
											<?php
											if($video_data['content']!='') {
												$content = '<div class="copy-text">'.wp_format_content($video_data['content']).'</div><div class="text-end mb-3"><a class="zalo-copy btn btn-sm btn-primary" href="#">Copy</a></div>';
												?>
												<button type="button" class="btn-shadow btn btn-sm btn-danger fw-bold me-1" data-bs-toggle="popover" data-bs-title="Nội dung áp dụng" data-bs-content="<?=esc_attr($content)?>" data-bs-html="true" data-bs-sanitize="false">ÁP DỤNG</button>
												<?php
											}
											?>
											</div>
										</div>

										<div class="thumbnail-image position-absolute w-100 h-100 start-0 top-0 border-bottom border-top border-dark">
											<?php
											if(has_post_thumbnail( $video_id )) {
												echo get_the_post_thumbnail( $video_id, 'full' );
											} else {
												?>
												<div class="thumbnail-title d-flex w-100 h-100 align-items-center text-center justify-content-center">
													<?=nl2br(esc_textarea(get_post_meta($video_id, '_thumbnail_title', true)))?>
												</div>
												<?php
											}
											?>
										</div>

										<div class="video-control position-absolute bottom-0 end-0 m-1">
											<div class="d-flex justify-content-end mt-1">
												<?php if($default['pcpath']) { ?>
												<a class="btn btn-sm btn-primary btn-shadow fw-bold ms-1" href="openfolder://open?path=<?=esc_attr($default['pcpath'])?>" target="_blank">Thư mục</a>
												<?php } ?>
											</div>
											<?php if(current_user_can('edit_videos')) { ?>
											<div class="d-flex justify-content-end mt-1">
												<button class="btn-shadow video-toggle btn btn-sm btn-danger text-yellow ms-1" type="button" data-video="<?=$video_id?>" data-video-title="<?php echo esc_attr(get_the_title( $video_id )); ?>" data-bs-toggle="tooltip" data-bs-custom-class="violet-tooltip" title="<?php echo ($video_removed!='yes')?'Loại bỏ':'Sử dụng'; ?>"></button>

												<button class="btn-shadow video-hide btn btn-sm btn-danger text-yellow ms-1" type="button" data-video="<?=$video_id?>" data-video-title="<?php echo esc_attr(get_the_title( $video_id )); ?>" data-bs-toggle="tooltip" data-bs-custom-class="violet-tooltip" title="<?php echo ($video_hide=='no')?'Ẩn':'Hiện'; ?>"></button>

												<a href="<?php echo get_edit_post_link( $video_id ); ?>" class="btn btn-sm btn-primary btn-shadow fw-bold ms-1" target="blank" title="Sửa chi tiết"><span class="dashicons dashicons-edit-page"></span></a>

												<button type="button" class="btn btn-sm btn-danger btn-shadow text-yellow fw-bold ms-1" data-bs-toggle="modal" data-bs-target="#edit-videos" data-video="<?=$video_id?>" data-videos-title="<?php echo esc_attr(get_the_title( $video_id )); ?>"><span class="dashicons dashicons-edit" title="Sửa nhanh"></span></button>
											</div>
											<?php } ?>
										</div>

										<div class="video-control zalo-link position-absolute top-0 end-0 p-1 d-flex">
										<?php if($video_data['zalo']) { ?>
											<a class="btn btn-sm btn-danger btn-shadow fw-bold ms-1" href="<?=esc_url($video_data['zalo'])?>" target="_blank">Zalo</a>
										<?php } ?>
										<?php if($default['zalo']) { ?>
											<a class="btn btn-sm btn-primary btn-shadow fw-bold ms-1" href="<?=esc_url($default['zalo'])?>" target="_blank">Zalo</a>
										<?php } ?>
										</div>

										<div class="video-control position-absolute start-0 bottom-0 p-1 z-3">
											<div class="d-flex mt-1">
												<?php if($default['web']) { ?>
												<a class="btn btn-sm btn-primary btn-shadow fw-bold me-1" href="<?=esc_url($default['web'])?>" target="_blank">Website</a>
												<?php } ?>
												<?php if($default['facebook']) { ?>
												<a class="btn btn-sm btn-primary btn-shadow fw-bold me-1" href="<?=esc_url($default['facebook'])?>" target="_blank">Facebook</a>
												<?php } ?>
											</div>
											<div class="d-flex mt-1">
												<?php if($default['youtube']) { ?>
												<a class="btn btn-sm btn-primary btn-shadow fw-bold me-1" href="<?=esc_url($default['youtube'])?>" target="_blank">Youtube</a>
												<?php } ?>
												<?php if($default['tiktok']) { ?>
												<a class="btn btn-sm btn-primary btn-shadow fw-bold me-1" href="<?=esc_url($default['tiktok'])?>" target="_blank">Tiktok</a>
												<?php } ?>
											</div>
										</div>
									</div>
									<div class="video-info text-center px-1 pb-3">
										<div class="video-title pt-3 mb-2 fs-5 text-green text-uppercase">
											<?php echo esc_html(get_the_title( $video_id )); ?>
										</div>
										<?php
										$phone = ($video_data['phone'])?$video_data['phone']:$default['phone'];
										if($phone) {
											$phone_number_2 = sanitize_phone_number($phone);
											?>
											<div class="video-phone mb-1 d-flex justify-content-center align-items-center flex-wrap">
												<span class="text-<?=(($video_data['phone'])?'red':'yellow')?> fw-bold"><?php echo esc_html($phone); ?></span>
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
										$note = ($video_data['note'])?$video_data['note']:$default['note'];
										if($note) {
										?>
										<div class="video-note mt-2">
											<div class="text-<?=(($video_data['note'])?'red':'yellow')?> fw-bold"><?php echo esc_html($note); ?></div>
										</div>
										<?php
										}
										?>

										<?php if($default_files) { ?>
										<div class="d-flex flex-wrap justify-content-center video-files mt-2">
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

										<?php if($video_data['file1'] || $video_data['file2'] || $video_data['file3'] || $video_data['file4'] || $video_data['file5']) { ?>
										<div class="d-flex flex-wrap justify-content-center video-files mt-2">
											<?php
											if($video_data['file1']) {
												$file_url = wp_get_attachment_url($video_data['file1']);
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($file_url)?>" target="_blank">File 1</a>
												<?php
											}
											if($video_data['file2']) {
												$file_url = wp_get_attachment_url($video_data['file2']);
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($file_url)?>" target="_blank">File 2</a>
												<?php
											}
											if($video_data['file3']) {
												$file_url = wp_get_attachment_url($video_data['file3']);
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($file_url)?>" target="_blank">File 3</a>
												<?php
											}
											if($video_data['file4']) {
												$file_url = wp_get_attachment_url($video_data['file4']);
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($file_url)?>" target="_blank">File 4</a>
												<?php
											}
											if($video_data['file5']) {
												$file_url = wp_get_attachment_url($video_data['file5']);
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($file_url)?>" target="_blank">File 5</a>
												<?php
											}
											?>
										</div>
										<?php } ?>

										<div class="d-flex flex-wrap justify-content-center video-urls mt-2">
											<?php
											if($video_data['url']) {
												?>
												<a class="btn btn-sm btn-danger my-1 mx-1" href="<?=esc_url($video_data['url'])?>" target="_blank">Link dữ liệu</a>
												<?php
											}
											?>
										</div>
									</div>

									<button type="button" class="arrange-item btn btn-sm btn-warning dashicons-before dashicons-arrow-up-alt position-absolute start-0 bottom-0 ms-1 mb-1" data-direction="start" data-id="<?=$video_id?>" title="Đẩy lên đầu"></button>
									<button type="button" class="arrange-item btn btn-sm btn-warning dashicons-before dashicons-arrow-down-alt position-absolute end-0 bottom-0 me-1 mb-1" data-direction="end" data-id="<?=$video_id?>" title="Đẩy xuống cuối"></button>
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
