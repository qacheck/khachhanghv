<?php
/**
 * Form "Sửa nhanh" dữ liệu áp dụng (trả về qua REST edit-form, nạp vào modal).
 * Tên trường giữ dạng <slug>_<khóa> như cũ.
 *
 * @var \HomeViet\Modules\Card_Module $m
 * @var int   $id
 * @var array $data
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$s = $m->slug();

$settings = [
	'media_buttons' => false,
	'teeny'         => false,
	'quicktags'     => false,
	'editor_height' => $m->arg( 'editor_height' ),
	'tinymce'       => [
		'toolbar1'         => 'bold,italic,underline,alignleft,aligncenter,alignright,alignjustify,link,unlink,bullist,numlist,undo,redo,fullscreen',
		'toolbar2'         => 'fontsizeselect,forecolor,pastetext,removeformat,charmap',
		'content_style'    => 'body { font-family: Arial, Helvetica, sans-serif; font-size: 16px; }',
		'fontsize_formats' => '8px 10px 12px 14px 16px 18px 20px 22px 24px 26px 28px 30px 32px 34px 36px 38px 40px 48px',
	],
];

$url_labels = (array) $m->arg( 'url_labels' );

// Ô chữ hiện trong form: cấu hình 'form_fields' (mặc định Số điện thoại, Ghi chú, Link nhóm zalo)
$text_fields = (array) $m->arg( 'form_fields' );
?>
<form id="frm-edit-<?php echo esc_attr( $s ); ?>" method="POST" action="">
	<input type="hidden" id="<?php echo esc_attr( $s ); ?>" name="<?php echo esc_attr( $s ); ?>" value="<?php echo (int) $id; ?>">
	<div class="row mb-3">
		<div class="col-lg-7">
			<div class="h-100">
				<div class="sticky-top">
					<?php if ( ! $m->content_keys() ) { ?>
					<div class="mb-3">
						Nội dung áp dụng
						<?php wp_editor( $data['content'], $s . '_content', $settings ); ?>
						<input type="hidden" id="<?php echo esc_attr( $s ); ?>_content_settings" value="<?php echo esc_attr( wp_json_encode( $settings ) ); ?>">
					</div>
					<?php } else {
						// Module có nội dung áp dụng phụ (cấu hình 'contents'): mỗi nội dung 1 tab "ÁP DỤNG", "1".."N".
						// Editor của tab ẩn được card.js khởi tạo khi mở tab lần đầu (TinyMCE khởi tạo trong khung ẩn dễ lỗi kích thước).
						$tabs = [ 'content' => $m->content_label( 0 ) ];
						foreach ( $m->content_keys() as $n => $key ) {
							$tabs[ $key ] = $m->content_label( $n );
						}
						?>
					<div class="mb-3">
						Nội dung áp dụng
						<ul class="nav nav-tabs <?php echo esc_attr( $s ); ?>-content-tabs mt-1" role="tablist">
							<?php foreach ( $tabs as $key => $label ) { $pane = $s . '-' . $key . '-pane'; ?>
							<li class="nav-item" role="presentation">
								<button class="nav-link fw-bold<?php echo 'content' === $key ? ' active' : ''; ?>" type="button" data-bs-toggle="tab" data-bs-target="#<?php echo esc_attr( $pane ); ?>" data-editor="<?php echo esc_attr( $s . '_' . $key ); ?>" role="tab" aria-controls="<?php echo esc_attr( $pane ); ?>" aria-selected="<?php echo 'content' === $key ? 'true' : 'false'; ?>"><?php echo esc_html( $label ); ?></button>
							</li>
							<?php } ?>
						</ul>
						<div class="tab-content pt-2">
							<?php foreach ( $tabs as $key => $label ) { ?>
							<div class="tab-pane<?php echo 'content' === $key ? ' show active' : ''; ?>" id="<?php echo esc_attr( $s . '-' . $key . '-pane' ); ?>" role="tabpanel">
								<?php wp_editor( $data[ $key ], $s . '_' . $key, $settings ); ?>
							</div>
							<?php } ?>
						</div>
						<input type="hidden" id="<?php echo esc_attr( $s ); ?>_content_settings" value="<?php echo esc_attr( wp_json_encode( $settings ) ); ?>">
					</div>
					<?php } ?>
				</div>
			</div>
		</div>
		<div class="col-lg-5">
			<div class="h-100">
				<div class="sticky-top">
					<?php foreach ( $m->proc_numbers() as $n ) {
						$label_name = $s . '_proc' . $n . '_label';
						$date_name  = $s . '_proc' . $n;
						?>
					<div class="mb-3">
						<input class="form-control mb-2" type="text" value="<?php echo esc_attr( $data[ 'proc' . $n . '_label' ] ); ?>" name="<?php echo esc_attr( $label_name ); ?>" id="<?php echo esc_attr( $label_name ); ?>" placeholder="Ghi chú ngày <?php echo (int) $n; ?>">
						<input class="form-control" type="date" value="<?php echo ( '' !== $data[ 'proc' . $n ] ) ? esc_attr( date( 'Y-m-d', strtotime( $data[ 'proc' . $n ] ) ) ) : ''; ?>" name="<?php echo esc_attr( $date_name ); ?>" id="<?php echo esc_attr( $date_name ); ?>">
					</div>
					<?php } ?>

					<?php foreach ( $text_fields as $key => $label ) { ?>
					<div class="mb-3">
						<?php echo esc_html( $label ); ?>
						<input type="text" id="<?php echo esc_attr( $s . '_' . $key ); ?>" name="<?php echo esc_attr( $s . '_' . $key ); ?>" class="form-control" value="<?php echo esc_attr( $data[ $key ] ); ?>">
					</div>
					<?php } ?>

					<?php foreach ( $m->arg( 'urls' ) as $key ) { ?>
					<div class="mb-3">
						<?php echo esc_html( isset( $url_labels[ $key ] ) ? $url_labels[ $key ] : 'Link ' . substr( $key, 3 ) ); ?>
						<input type="text" id="<?php echo esc_attr( $s . '_' . $key ); ?>" name="<?php echo esc_attr( $s . '_' . $key ); ?>" class="form-control" value="<?php echo esc_attr( $data[ $key ] ); ?>">
					</div>
					<?php } ?>

					<?php foreach ( $m->file_keys() as $key ) {
						$attachment_id = absint( $data[ $key ] );
						?>
					<div class="mb-3">
						File <?php echo esc_html( substr( $key, 4 ) ); ?>
						<div class="<?php echo esc_attr( $s ); ?>-file-upload-wrap d-flex border p-1">
							<input type="hidden" class="<?php echo esc_attr( $s ); ?>_file" name="<?php echo esc_attr( $s . '_' . $key ); ?>" value="<?php echo $attachment_id ? (int) $attachment_id : ''; ?>">
							<div class="flex-grow-1 file_preview">
								<div class="d-flex align-items-start flex-wrap">
									<span class="filename"><?php echo $attachment_id ? esc_html( wp_basename( (string) wp_get_attachment_url( $attachment_id ) ) ) : ''; ?></span>
									<a href="#" class="fileremove text-red ms-2<?php echo $attachment_id ? '' : ' hide'; ?>"><span class="dashicons dashicons-dismiss"></span></a>
								</div>
							</div>
							<div class=""><button type="button" class="btn btn-sm btn-danger <?php echo esc_attr( $s ); ?>_file_upload_button text-nowrap">Tải lên</button></div>
						</div>
					</div>
					<?php } ?>
				</div>
			</div>
		</div>
	</div>
	<div id="edit-<?php echo esc_attr( $s ); ?>-response" class="text-center"></div>
	<div class="mb-3">
		<button type="submit" class="btn btn-lg btn-danger text-uppercase fw-bold text-yellow text-nowrap d-block w-100" id="edit-<?php echo esc_attr( $s ); ?>-submit">Lưu lại</button>
	</div>
</form>
