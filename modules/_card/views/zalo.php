<?php
/**
 * Nút Zalo: link áp dụng (đỏ) rồi link mặc định (xanh).
 *
 * @var array $default
 * @var array $data
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
if ( $data['zalo'] ) { ?><a class="btn btn-sm btn-danger btn-shadow fw-bold ms-1" href="<?php echo esc_url( $data['zalo'] ); ?>" target="_blank">Zalo</a><?php }
if ( $default['zalo'] ) { ?><a class="btn btn-sm btn-primary btn-shadow fw-bold ms-1" href="<?php echo esc_url( $default['zalo'] ); ?>" target="_blank">Zalo</a><?php }
