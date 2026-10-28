<?php
namespace HomeViet\Modules;

/**
 * Sổ đăng ký module.
 *
 * Design pattern: REGISTRY + FRONT CONTROLLER.
 *  - Tự tìm và nạp mọi file modules/<slug>/module.php (mỗi file trả về 1 đối tượng Module,
 *    hoặc mảng Module cho nhóm sinh từ danh sách, vd modules/may/module.php => MÁY 01..18).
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
			// module.php trả về 1 Module, hoặc mảng Module cho nhóm module sinh từ danh sách (vd modules/may/ => may01..may18)
			$result = require $file;
			foreach ( is_array( $result ) ? $result : [ $result ] as $module ) {
				if ( $module instanceof Module ) {
					$this->add( $module );
				}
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
			$templates[ $module->template_file() ] = $module->title();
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
		if ( ! $module ) {
			return $template;
		}

		set_query_var( 'hv_module', $module );
		return THEME_DIR . '/inc/modules/page-template.php';
	}
}
