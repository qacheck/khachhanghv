<?php
namespace HomeViet\Modules;

/**
 * Sổ đăng ký module.
 *
 * Design pattern: REGISTRY + FRONT CONTROLLER.
 *  - Tự tìm và nạp mọi file modules/<slug>/module.php (mỗi file trả về 1 đối tượng Module).
 *    => Thêm chức năng mới = thêm 1 thư mục trong modules/, không phải sửa chỗ nào khác.
 *  - Khai báo page template "ảo" cho từng module (filter theme_page_templates), nên KHÔNG cần
 *    file <slug>.php ở thư mục gốc theme nữa. Tên template giữ nguyên ("cuong.php"...) nên
 *    các trang đang dùng không phải chọn lại template.
 *  - Khi WordPress hiển thị 1 trang dùng template của module, template_include chuyển về
 *    inc/modules/page-template.php, file này gọi $module->render_page().
 *
 * Truy cập: Registry::instance()->get('cuong')
 */
final class Registry {

	private static $instance = null;

	/** @var Module[] slug => module */
	private $modules = [];

	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	private function __construct() {
		$this->load();

		add_filter( 'theme_page_templates', [ $this, 'page_templates' ] );
		add_filter( 'template_include', [ $this, 'template_include' ], 20 );
	}

	/**
	 * Nạp modules/<slug>/module.php. Thư mục bắt đầu bằng "_" (vd _card) là phần dùng chung, bỏ qua.
	 */
	private function load() {
		$files = glob( THEME_DIR . '/modules/*/module.php' );
		if ( ! $files ) {
			return;
		}
		sort( $files );

		foreach ( $files as $file ) {
			if ( strpos( basename( dirname( $file ) ), '_' ) === 0 ) {
				continue;
			}
			$module = require $file;
			if ( $module instanceof Module ) {
				$this->add( $module );
			}
		}
	}

	public function add( Module $module ) {
		$this->modules[ $module->slug() ] = $module;
		$module->boot();
	}

	/** @return Module|null */
	public function get( $slug ) {
		return isset( $this->modules[ $slug ] ) ? $this->modules[ $slug ] : null;
	}

	/**
	 * Dùng trong file page template (vd task.php) thay cho Template_Tags::manage_page_content():
	 * in tiêu đề + nội dung trang. Nội dung trang có shortcode [slug] (trang page builder cũ) thì
	 * in the_content() như trước; không có thì module tự vẽ => trang mới không cần gắn shortcode.
	 *
	 * @param string             $slug     slug module
	 * @param \WP_Term|null|false $sub_term mục con hiển thị trên tiêu đề (chủ đầu tư, phiên bản...)
	 */
	public static function page_content( $slug, $sub_term = null ) {
		$module = self::instance()->get( $slug );
		$post   = get_post();

		if ( ! $module || ( $post && has_shortcode( $post->post_content, $slug ) ) ) {
			\HomeViet\Template_Tags::manage_page_content( $sub_term );
			return;
		}

		\HomeViet\Template_Tags::manage_page_content( $sub_term, function () use ( $module ) {
			echo $module->render( apply_filters( 'hv_module_page_atts', [], $module ) ); // phpcs:ignore WordPress.Security.EscapeOutput
		} );
	}

	/** @return Module[] */
	public function all() {
		return $this->modules;
	}

	/** Module ứng với 1 tên file template (vd 'cuong.php'). */
	public function get_by_template( $template_file ) {
		foreach ( $this->modules as $module ) {
			if ( $module->template_file() === $template_file ) {
				return $module;
			}
		}
		return null;
	}

	/**
	 * Hook theme_page_templates: thêm template của module vào ô chọn "Template" khi sửa trang.
	 */
	public function page_templates( $templates ) {
		foreach ( $this->modules as $module ) {
			if ( $module->arg( 'virtual_template' ) ) {
				$templates[ $module->template_file() ] = $module->title();
			}
		}
		return $templates;
	}

	/**
	 * Hook template_include: trang dùng template của module => file khung chung.
	 */
	public function template_include( $template ) {
		if ( ! is_page() ) {
			return $template;
		}

		$module = $this->get_by_template( get_page_template_slug( get_queried_object_id() ) );
		if ( ! $module || ! $module->arg( 'virtual_template' ) ) {
			return $template; // module có file template riêng ở thư mục gốc theme
		}

		set_query_var( 'hv_module', $module );
		return THEME_DIR . '/inc/modules/page-template.php';
	}
}
