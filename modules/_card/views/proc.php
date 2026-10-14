<?php
/**
 * Một mốc ngày (procN) dạng "dd/mm" trên thanh tiến độ.
 *
 * @var \HomeViet\Modules\Card_Module $m
 * @var int   $n    số thứ tự mốc
 * @var array $data dữ liệu áp dụng
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
if ( isset( $data[ 'proc' . $n ] ) && '' !== $data[ 'proc' . $n ] ) { ?>
<div class="bg-danger" title="<?php echo esc_attr( $data[ 'proc' . $n . '_label' ] ); ?>"><?php echo esc_html( date( 'd/m', strtotime( $data[ 'proc' . $n ] ) ) ); ?></div>
<?php }
