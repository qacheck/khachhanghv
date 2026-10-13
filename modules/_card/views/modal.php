<?php
/**
 * Modal "Sửa nhanh" - nội dung form được tải qua REST edit-form khi mở.
 *
 * @var \HomeViet\Modules\Card_Module $m
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$s = esc_attr( $m->slug() );
?>
<div class="modal fade" id="edit-<?php echo $s; ?>s" data-bs-backdrop="static" data-bs-focus="false" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="edit-<?php echo $s; ?>s-label">
	<div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="edit-<?php echo $s; ?>s-label"></h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body"></div>
		</div>
	</div>
</div>
