<?php
namespace HomeViet;

/**
 * Chuyển đổi dữ liệu một lần khi cập nhật theme (giống "migration" trong Laravel/Rails).
 *
 * Cơ chế: option 'hv_db_version' lưu số phiên bản dữ liệu hiện tại. Ở hook init, nếu nhỏ hơn
 * DB_VERSION thì chạy lần lượt các migration còn thiếu rồi cập nhật số phiên bản.
 * Mỗi migration phải chạy lại nhiều lần vẫn an toàn (idempotent), vì 2 request đồng thời
 * có thể cùng chạy trước khi số phiên bản kịp cập nhật.
 *
 * Thêm migration mới: thêm phương thức migration_N() và tăng DB_VERSION lên N.
 */
final class Migrations {

	const DB_VERSION = 1;
	const OPTION     = 'hv_db_version';

	public static function init() {
		// Sau khi Unyson khởi tạo (after_setup_theme) và CPT đã đăng ký
		add_action( 'init', [ __CLASS__, 'maybe_run' ], 99 );
	}

	public static function maybe_run() {
		$current = (int) get_option( self::OPTION, 0 );
		if ( $current >= self::DB_VERSION ) {
			return; // đường nhanh: 1 lần đọc option (autoload) mỗi request
		}

		for ( $v = $current + 1; $v <= self::DB_VERSION; $v++ ) {
			$method = 'migration_' . $v;
			if ( method_exists( __CLASS__, $method ) ) {
				self::$method();
			}
			update_option( self::OPTION, $v, true );
		}
	}

	/**
	 * Migration 1: sửa tiền tố khóa option admin bị chép nhầm.
	 *
	 * File option admin của Cường, Ngọc được chép từ Nội quy (khóa regulation_*), của TS24K chép từ
	 * Notion (khóa notion_*), trong khi code hiển thị đọc cuong_*, ngoc_*, ts24k_*. Hậu quả: thông tin
	 * mặc định admin nhập không bao giờ hiện ra ngoài trang. File option đã sửa về đúng tiền tố;
	 * migration này chép giá trị đã lưu dưới khóa cũ sang khóa mới để admin không mất dữ liệu.
	 */
	private static function migration_1() {
		self::rename_post_option_prefix( 'cuong', 'regulation', 'cuong' );
		self::rename_post_option_prefix( 'ngoc', 'regulation', 'ngoc' );
		self::rename_post_option_prefix( 'ts24k', 'notion', 'ts24k' );
	}

	/**
	 * Với mọi bài thuộc $post_type: chép các khóa Unyson post option "<old>_xxx" (và khóa hộp "<old>")
	 * sang "<new>_xxx". Chỉ ghi khi khóa mới đang trống => không đè dữ liệu đã nhập theo khóa mới.
	 * Khóa cũ được GIỮ LẠI (không xóa) để có thể khôi phục nếu cần.
	 *
	 * Dữ liệu Unyson nằm trong post meta 'fw_options' (mảng). Sau khi ghi, đồng bộ lại các meta
	 * riêng "fw_option:<khóa>" mà Unyson tạo kèm.
	 */
	private static function rename_post_option_prefix( $post_type, $old, $new ) {
		$ids = get_posts( [
			'post_type'        => $post_type,
			'post_status'      => [ 'publish', 'draft', 'pending', 'private', 'future', 'trash' ],
			'posts_per_page'   => -1,
			'fields'           => 'ids',
			'suppress_filters' => true,
		] );

		foreach ( $ids as $id ) {
			$values = \FW_WP_Meta::get( 'post', $id, 'fw_options', [] );
			if ( empty( $values ) || ! is_array( $values ) ) {
				continue;
			}

			$changed = false;
			foreach ( $values as $key => $value ) {
				if ( $key !== $old && strpos( $key, $old . '_' ) !== 0 ) {
					continue;
				}
				$new_key = $new . substr( $key, strlen( $old ) );
				if ( ! isset( $values[ $new_key ] ) || '' === $values[ $new_key ] || [] === $values[ $new_key ] || null === $values[ $new_key ] ) {
					$values[ $new_key ] = $value;
					$changed            = true;
				}
			}

			if ( $changed ) {
				\FW_WP_Meta::set( 'post', $id, 'fw_options', $values );
				if ( method_exists( fw()->backend, '_sync_post_separate_meta' ) ) {
					fw()->backend->_sync_post_separate_meta( $id );
				}
			}
		}
	}
}

Migrations::init();
