<?php
namespace HomeViet\Modules;

/**
 * Lớp cơ sở cho các module được chuyển từ shortcode Unyson sang (giữ nguyên logic nghiệp vụ).
 *
 * Mỗi module nằm trong modules/<slug>/:
 *   module.php               cấu hình + return new HV_<Slug>_Module('<slug>', [...])
 *   class-<slug>-module.php   lớp nghiệp vụ (trước là FW_Shortcode_<Slug>)
 *   views/view.php            giao diện chính
 *   static.php, static/       CSS/JS
 *
 * Lớp này thay vai trò của FW_Shortcode (Unyson): vẽ view, nạp static.php, in modal, đăng ký REST.
 * Các phương thức trùng lặp giữa các module (sort, arrange_item, sanitize_ids...) được kéo lên đây
 * (refactoring "Pull Up Method") để mỗi module chỉ còn phần riêng của nó.
 */
abstract class Shortcode_Module extends Module {

	/** Giá trị mặc định của dữ liệu "áp dụng" (mỗi module tự khai báo, giữ tên thuộc tính cũ). */
	public $default = [];

	protected function defaults() {
		return array_merge( parent::defaults(), [
			'virtual_template' => false, // các module này vẫn dùng file page template ở thư mục gốc theme
		] );
	}

	public function dir( $rel = '' ) {
		return THEME_DIR . '/modules/' . $this->slug . ( $rel ? '/' . ltrim( $rel, '/' ) : '' );
	}

	public function uri( $rel = '' ) {
		return THEME_URI . '/modules/' . $this->slug . ( $rel ? '/' . ltrim( $rel, '/' ) : '' );
	}

	/**
	 * Tương thích code cũ trong static.php: $shortcodes_extension->locate_URI('/shortcodes/<slug>/static/...')
	 */
	public function locate_URI( $rel_path ) {
		return $this->uri( $this->strip_shortcode_prefix( $rel_path ) );
	}

	public function locate_path( $rel_path ) {
		return $this->dir( $this->strip_shortcode_prefix( $rel_path ) );
	}

	private function strip_shortcode_prefix( $rel_path ) {
		$prefix = '/shortcodes/' . $this->slug;
		return ( strpos( $rel_path, $prefix ) === 0 ) ? substr( $rel_path, strlen( $prefix ) ) : $rel_path;
	}

	/* ------------------------------------------------------------------ *
	 * Vòng đời
	 * ------------------------------------------------------------------ */

	public function render( array $atts = [] ) {
		$this->rendered = true;

		$view = $this->dir( 'views/view.php' );
		if ( ! file_exists( $view ) ) {
			return '';
		}

		// Biến dùng trong view cũ: $atts, $content, $tag, $shortcode
		$content   = null;
		$tag       = $this->slug;
		$shortcode = $this;

		ob_start();
		include $view;
		return ob_get_clean();
	}

	/**
	 * Hook rest_api_init. Các module cũ khai báo route trong phương thức rest_api_init() của mình.
	 */
	public function register_routes() {
		if ( method_exists( $this, 'rest_api_init' ) ) {
			$this->rest_api_init();
		}
	}

	protected function enqueue_assets() {
		$static = $this->dir( 'static.php' );
		if ( file_exists( $static ) ) {
			$shortcodes_extension = $this; // tên biến code cũ trong static.php đang dùng
			include $static;
		}
	}

	/**
	 * HTML cuối trang: modal sửa nhanh (edit_modal) và modal khác (modals) nếu module có.
	 */
	protected function footer_html() {
		ob_start();
		foreach ( [ 'edit_modal', 'modals', 'modal_template' ] as $method ) {
			if ( method_exists( $this, $method ) ) {
				$this->$method();
			}
		}
		return ob_get_clean();
	}

	/* ------------------------------------------------------------------ *
	 * Phương thức dùng chung (Pull Up Method)
	 * ------------------------------------------------------------------ */

	public function sanitize_ids( $ids ) {
		return array_map( 'absint', (array) $ids );
	}
}
