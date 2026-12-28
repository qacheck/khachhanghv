<?php
namespace HomeViet\Modules;

/**
 * Khóa ghi cho REST của MỌI module: các request lưu vào cùng 1 nơi phải chạy lần lượt.
 *
 * Lý do: dữ liệu sửa nhanh của cả một chủ đầu tư (hoặc phiên bản, dự án...) nằm chung trong 1 mảng ở 1 dòng meta.
 * Mỗi lần lưu là đọc cả mảng, sửa 1 phần tử rồi ghi lại cả mảng, nên 2 người lưu 2 phần tử khác nhau cùng lúc thì
 * người ghi sau xóa mất phần của người ghi trước.
 *
 * Cách làm: dùng GET_LOCK của MySQL theo term ngữ cảnh và bài viết có trong request. Có khóa rồi thì xóa cache meta
 * để callback đọc đúng dữ liệu người trước vừa ghi. Khóa được nhả sau khi mọi phần lưu xong (kể cả Custom_Links,
 * Applied_Contents ở rest_request_after_callbacks); request chết giữa chừng thì MySQL tự nhả khi đóng kết nối.
 *
 * Upload chia nhỏ: chỉ khóa sau khi tệp đã vào Media Library (View_Module::receive_chunk), để tệp lớn không
 * bắt người khác phải chờ.
 */
final class Write_Lock {
	use Item_Decorator; // module_route(), context_taxonomies(), request_post_id()

	/** Số giây tối đa chờ người khác lưu xong. */
	const TIMEOUT = 15;

	/** Action không ghi vào mảng dùng chung (chỉ đọc, hoặc chỉ đổi menu_order), và upload (khóa muộn). */
	const SKIP = [ 'fetchmore', 'info', 'check-uploaded-chunks', 'chunk-upload', 'sort', 'arrange-item' ];

	private static $instance = null;

	/** @var string[] tên các khóa request này đang giữ */
	private $held = [];

	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	private function __construct() {}

	/** Gắn hook. Gọi 1 lần sau khi Registry nạp module (inc/class-theme.php). */
	public function boot() {
		add_filter( 'rest_request_before_callbacks', [ $this, 'before' ], 10, 3 );
		add_filter( 'rest_request_after_callbacks', [ $this, 'after' ], PHP_INT_MAX );
	}

	/** Hook rest_request_before_callbacks: khóa trước khi callback của route đọc dữ liệu. */
	public function before( $response, $handler, $request ) {
		if ( is_wp_error( $response ) || ! is_user_logged_in() || 'GET' === $request->get_method() ) {
			return $response;
		}
		$route = $this->module_route( $request );
		if ( ! $route || in_array( $route[1], self::SKIP, true ) ) {
			return $response;
		}
		$locked = $this->acquire( $request );
		return is_wp_error( $locked ) ? $locked : $response;
	}

	/** Hook rest_request_after_callbacks (chạy sau cùng): nhả khóa. */
	public function after( $response ) {
		$this->release();
		return $response;
	}

	/**
	 * Khóa các term/bài mà request ghi vào, rồi xóa cache meta của chúng.
	 *
	 * @return true|\WP_Error WP_Error khi chờ quá TIMEOUT giây
	 */
	public function acquire( \WP_REST_Request $request ) {
		global $wpdb;

		foreach ( $this->targets( $request ) as $target ) {
			[ $type, $id ] = $target;
			$name          = $this->lock_name( $type, $id );

			if ( ! in_array( $name, $this->held, true ) ) {
				$suppress = $wpdb->suppress_errors( true );
				$got      = $wpdb->get_var( $wpdb->prepare( 'SELECT GET_LOCK(%s, %d)', $name, self::TIMEOUT ) );
				$wpdb->suppress_errors( $suppress );

				if ( null !== $got && ! (int) $got ) { // '0' = hết giờ chờ
					$this->release();
					return new \WP_Error( 'rest_save_busy', 'Có người khác đang lưu mục này, vui lòng thử lại sau ít giây.', [ 'status' => 503 ] );
				}
				if ( null !== $got ) { // null = CSDL không hỗ trợ GET_LOCK: vẫn cho lưu như trước
					$this->held[] = $name;
				}
			}

			wp_cache_delete( $id, $type . '_meta' );
		}

		return true;
	}

	public function release() {
		global $wpdb;
		foreach ( array_reverse( $this->held ) as $name ) {
			$wpdb->get_var( $wpdb->prepare( 'SELECT RELEASE_LOCK(%s)', $name ) );
		}
		$this->held = [];
	}

	/**
	 * Term ngữ cảnh và bài viết trong request. Thứ tự cố định (term trước, ID tăng dần) để 2 request không khóa chéo nhau.
	 *
	 * @return array danh sách [ 'term'|'post', id ]
	 */
	private function targets( $request ) {
		$terms = [];
		foreach ( self::context_taxonomies() as $global => $taxonomy ) {
			$value = $request->get_param( substr( $global, strlen( 'current_' ) ) );
			if ( is_scalar( $value ) && absint( $value ) && get_term( absint( $value ), $taxonomy ) instanceof \WP_Term ) {
				$terms[] = absint( $value );
			}
		}
		$terms = array_unique( $terms );
		sort( $terms );

		$targets = [];
		foreach ( $terms as $term_id ) {
			$targets[] = [ 'term', $term_id ];
		}

		$route   = $this->module_route( $request );
		$post_id = $route ? $this->request_post_id( $request, $route[0] ) : 0;
		if ( $post_id ) {
			$targets[] = [ 'post', $post_id ];
		}

		return $targets;
	}

	/** Tên khóa dùng chung cả máy chủ MySQL (tối đa 64 ký tự) nên phải gắn với CSDL và tiền tố bảng của web này. */
	private function lock_name( $type, $id ) {
		global $wpdb;
		return 'hv_' . substr( md5( DB_NAME . '|' . $wpdb->prefix ), 0, 12 ) . '_' . $type . '_' . $id;
	}
}
