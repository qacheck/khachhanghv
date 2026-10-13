<?php
/**
 * Nút "Đề bài" mở popover nội dung mặc định (admin nhập), kèm file ghi âm nếu có.
 *
 * @var array $default
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
if ( '' != $default['content'] ) { // phpcs:ignore Universal.Operators.StrictComparisons -- giá trị có thể là null
	$has_voice = isset( $default['content_voice']['attachment_id'] );
	$content   = '<div class="copy-text">' . wp_format_content( $default['content'] ) . '</div><div class="text-end mb-3">';

	if ( $has_voice ) {
		$content .= '<div class="require-content-voice d-flex">' . wp_audio_shortcode( [ 'src' => $default['content_voice']['url'], 'preload' => 'none', 'class' => 'wp-audio-shortcode', 'style' => 'width: 300px;' ] );
		$content .= '<a href="' . esc_url( admin_url( 'admin-ajax.php' ) . '?action=force_download_attachment&id=' . absint( $default['content_voice']['attachment_id'] ) ) . '" download class="audio-download d-flex align-items-center px-2 text-white"><span class="dashicons dashicons-download" target="_blank"></span></a></div>';
	}

	$content .= '<a class="zalo-copy btn btn-sm btn-primary" href="#">Copy</a></div>';
	?>
	<button type="button" class="btn-shadow btn btn-sm btn-primary fw-bold me-1" data-bs-toggle="popover"<?php echo $has_voice ? ' data-bs-custom-class="popover-has-voice"' : ''; ?> data-bs-title="Nội dung yêu cầu" data-bs-content="<?php echo esc_attr( $content ); ?>" data-bs-html="true" data-bs-sanitize="false">Đề bài</button>
	<?php
}
