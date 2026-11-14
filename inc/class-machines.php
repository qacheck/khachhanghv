<?php
namespace HomeViet;

/**
 * Nhóm module "MÁY 01" .. "MÁY 18" (slug may01 .. may18).
 *
 * Mỗi máy là 1 module kiểu thẻ cấu hình giống hệt "Bộ sưu tập" (collection): post type <slug>,
 * taxonomy <slug>_cat, quyền read_<slug>s / edit_<slug>s, option admin <slug>_*, template trang "<slug>.php".
 *
 * Thay vì chép 18 lần 10 chỗ như collection (custom-types, option Unyson, 2 lớp admin, CSS admin,
 * blacklist Duplicate Post, menu header, module.php...), mọi thứ của nhóm MÁY nằm ở file này và
 * được sinh bằng vòng lặp từ danh sách slugs(). Muốn thêm MÁY 19: tăng COUNT.
 *
 * Các nơi dùng danh sách này:
 *  - modules/may/module.php       trả về 18 Card_Module (Registry nhận mảng module)
 *  - inc/class-header.php         dòng menu thứ 4 (machines_menu)
 *
 * Admin: 18 post type không tạo 36 menu cấp 1 (18 máy + 18 nhóm) mà gom vào 1 menu "MÁY",
 * mỗi máy 2 menu con: "Máy NN" (danh sách) và "Nhóm Máy NN" (taxonomy).
 */
final class Machines {

	/** Số máy. */
	const COUNT = 18;

	/** Tiền tố slug. */
	const PREFIX = 'may';

	/** Nonce của ô "Tiêu đề ảnh thumbnail" trong trang sửa bài. */
	const NONCE = 'hv_machine_thumbnail_title';

	private static $instance = null;

	/** Slug máy làm menu cha (theo quyền người dùng hiện tại), tính 1 lần mỗi request. */
	private $menu_machine = null;

	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Danh sách máy: slug => tên hiển thị, vd 'may01' => 'Máy 01'.
	 *
	 * @return array<string,string>
	 */
	public static function slugs() {
		static $slugs = null;
		if ( null === $slugs ) {
			$slugs = [];
			for ( $i = 1; $i <= self::COUNT; $i++ ) {
				$num                             = sprintf( '%02d', $i );
				$slugs[ self::PREFIX . $num ] = 'Máy ' . $num;
			}
		}
		return $slugs;
	}

	public static function is_machine( $slug ) {
		return is_string( $slug ) && isset( self::slugs()[ $slug ] );
	}

	/** Slug máy của 1 taxonomy "<slug>_cat", hoặc '' nếu không phải. */
	public static function slug_of_taxonomy( $taxonomy ) {
		if ( is_string( $taxonomy ) && substr( $taxonomy, -4 ) === '_cat' ) {
			$slug = substr( $taxonomy, 0, -4 );
			if ( self::is_machine( $slug ) ) {
				return $slug;
			}
		}
		return '';
	}

	/**
	 * Các Card_Module của nhóm, cấu hình giống modules/collection/module.php.
	 * Gọi từ modules/may/module.php (lúc đó Card_Module đã được nạp).
	 *
	 * @return \HomeViet\Modules\Card_Module[]
	 */
	public static function modules() {
		$modules = [];
		foreach ( self::slugs() as $slug => $title ) {
			$modules[] = new \HomeViet\Modules\Card_Module( $slug, [
				'title'        => $title,
				'urls'         => [ 'url' ],
				'url_labels'   => [ 'url' => 'Link dữ liệu' ],
				'info_view'    => 'info-brief',
				'modal_dialog' => 'modal-dialog modal-xl modal-dialog-scrollable',
			] );
		}
		return $modules;
	}

	private function __construct() {
		// Cùng thời điểm với Custom_Types (after_setup_theme, priority 8).
		add_action( 'after_setup_theme', [ $this, 'register_types' ], 8 );

		// Option admin Unyson (thay cho 18 file framework-customizations/theme/options/posts/<slug>.php).
		add_filter( 'fw_post_options', [ $this, 'post_options' ], 10, 2 );

		// Không chép trạng thái ẩn/loại bỏ khi nhân bản bài (plugin Duplicate Post).
		add_filter( 'duplicate_post_excludelist_filter', [ $this, 'duplicate_excludelist' ] );

		if ( is_admin() ) {
			add_action( 'admin_menu', [ $this, 'admin_menu' ] );
			add_filter( 'parent_file', [ $this, 'admin_parent_file' ] );
			add_filter( 'submenu_file', [ $this, 'admin_submenu_file' ] );
			add_action( 'admin_enqueue_scripts', [ $this, 'admin_enqueue' ] );
			add_action( 'add_meta_boxes', [ $this, 'remove_boxes' ] );
			add_filter( 'disable_months_dropdown', [ $this, 'disable_months_dropdown' ], 10, 2 );
			add_action( 'edit_form_before_permalink', [ $this, 'thumbnail_title_field' ] );

			if ( unyson_exists() ) {
				add_action( 'fw_save_post_options', [ $this, 'save_post' ], 15, 2 );
			} else {
				add_action( 'save_post', [ $this, 'save_post' ], 15, 2 );
			}

			foreach ( array_keys( self::slugs() ) as $slug ) {
				// Danh sách bài: cột "Phân nhóm" + cột "Ảnh" hiện tiêu đề ảnh khi không có ảnh
				add_filter( 'manage_' . $slug . '_posts_columns', [ $this, 'post_columns' ] );
				add_action( 'manage_' . $slug . '_posts_custom_column', [ $this, 'post_column_value' ], 10, 2 );
				add_filter( 'manage_edit-' . $slug . '_cat_columns', [ $this, 'term_columns' ] );
				add_action( 'created_' . $slug . '_cat', [ $this, 'term_auto_slug' ] );
			}
		}
	}

	/* ------------------------------------------------------------------ *
	 * Post type + taxonomy (giống collection trong inc/class-custom-types.php)
	 * ------------------------------------------------------------------ */

	public function register_types() {
		foreach ( self::slugs() as $slug => $name ) {
			register_post_type( $slug, [
				'labels'              => [
					'name'               => $name,
					'singular_name'      => $name,
					'add_new'            => 'Thêm mới ' . $name,
					'add_new_item'       => 'Thêm mới ' . $name,
					'edit_item'          => 'Sửa ' . $name,
					'new_item'           => $name . ' mới',
					'view_item'          => 'Xem ' . $name,
					'search_items'       => 'Tìm ' . $name,
					'not_found'          => 'Không có ' . $name . ' nào',
					'not_found_in_trash' => 'Không có ' . $name . ' nào trong Thùng rác',
					'parent_item_colon'  => $name . ' cấp trên:',
					'menu_name'          => $name,
					'all_items'          => $name,
				],
				'hierarchical'        => false,
				'public'              => true,
				'show_ui'             => true,
				'show_in_menu'        => false, // gom vào menu "MÁY" (admin_menu)
				'show_in_admin_bar'   => false,
				'show_in_nav_menus'   => false,
				'publicly_queryable'  => false, // ẩn bài viết ở front-end
				'exclude_from_search' => true,  // loại khỏi kết quả tìm kiếm
				'has_archive'         => false,
				'query_var'           => true,
				'can_export'          => true,
				'rewrite'             => false,
				'capability_type'     => [ $slug, $slug . 's' ],
				'map_meta_cap'        => true,
				'supports'            => [ 'title', 'thumbnail' ],
			] );

			$cap = 'edit_' . $slug . 's';
			register_taxonomy( $slug . '_cat', $slug, [
				'hierarchical'      => true,
				'labels'            => [
					'name'          => 'Nhóm ' . $name,
					'singular_name' => 'Nhóm ' . $name,
					'search_items'  => 'Tìm Nhóm ' . $name,
					'all_items'     => 'Tất cả Nhóm ' . $name,
					'edit_item'     => 'Sửa Nhóm ' . $name,
					'update_item'   => 'Cập nhật Nhóm ' . $name,
					'add_new_item'  => 'Thêm Nhóm ' . $name . ' mới',
					'new_item_name' => 'Nhóm ' . $name . ' mới',
					'menu_name'     => 'Nhóm ' . $name,
				],
				'show_ui'           => true,
				'show_admin_column' => true, // cột "Phân nhóm" trong danh sách bài (post_columns), link lọc theo nhóm
				'query_var'         => false,
				'rewrite'           => false,
				'capabilities'      => [
					'manage_terms' => $cap,
					'edit_terms'   => $cap,
					'delete_terms' => $cap,
					'assign_terms' => $cap,
				],
				'public'            => false,
				'show_in_menu'      => false,
				'show_in_nav_menus' => false,
				'show_tagcloud'     => false,
			] );
		}
	}

	/* ------------------------------------------------------------------ *
	 * Option admin Unyson (giống framework-customizations/theme/options/posts/collection.php)
	 * ------------------------------------------------------------------ */

	/**
	 * Hook fw_post_options: trả về bộ option "<slug>_*" cho post type máy.
	 * Unyson không thấy file options/posts/<slug>.php nên $options rỗng, filter này bổ sung.
	 */
	public function post_options( $options, $post_type ) {
		if ( ! self::is_machine( $post_type ) ) {
			return $options;
		}

		$p = $post_type . '_';

		$files = [];
		for ( $i = 1; $i <= 5; $i++ ) {
			$files[ $p . 'file' . $i ] = [
				'label'       => 'File ' . $i,
				'type'        => 'upload',
				'images_only' => false,
			];
		}

		return [
			$post_type             => [
				'context' => 'advanced',
				'title'   => 'Thông mặc định',
				'type'    => 'box',
				'options' => [
					$p . 'phone'  => [ 'label' => 'Số điện thoại', 'type' => 'text' ],
					$p . 'note'   => [ 'label' => 'Ghi chú', 'type' => 'text' ],
					$p . 'zalo'   => [ 'label' => 'Link nhóm zalo', 'type' => 'text' ],
					$p . 'url'    => [ 'label' => 'Link gốc', 'type' => 'text' ],
					$p . 'pcpath' => [ 'label' => 'Thư mục', 'type' => 'text' ],
				],
			],
			$p . 'files'           => [
				'context' => 'advanced',
				'title'   => 'Các file',
				'type'    => 'box',
				'options' => $files,
			],
			$p . 'content'         => [
				'context' => 'advanced',
				'title'   => 'Đề bài',
				'type'    => 'box',
				'options' => [
					$p . 'content'       => [
						'label'         => '',
						'desc'          => '',
						'type'          => 'wp-editor',
						'value'         => '',
						'size'          => 'large',
						'editor_height' => '400',
						'media_buttons' => false,
					],
					$p . 'content_voice' => [
						'label'       => 'File voice',
						'type'        => 'upload',
						'images_only' => false,
						'files_ext'   => [ 'mp3', 'wav' ],
					],
				],
			],
		];
	}

	public function duplicate_excludelist( $meta_blacklist ) {
		foreach ( array_keys( self::slugs() ) as $slug ) {
			$meta_blacklist[] = '_' . $slug . '_removed';
			$meta_blacklist[] = '_' . $slug . '_hide';
		}
		return $meta_blacklist;
	}

	/* ------------------------------------------------------------------ *
	 * Menu admin: 1 menu "MÁY", mỗi máy 2 menu con
	 * ------------------------------------------------------------------ */

	/**
	 * Máy dùng làm menu cha "MÁY": máy đầu tiên người dùng hiện tại có quyền sửa (mặc định may01).
	 *
	 * Menu cha phải mang quyền của chính máy đó. Nếu cố định menu cha = Máy 01 (quyền edit_may01s), người chỉ có
	 * quyền máy khác (vd edit_may11s) bị WordPress đổi menu cha sang menu con của họ nhưng vẫn giữ quyền edit_may01s;
	 * user_can_access_admin_page() không khớp được edit.php?post_type=may11 với menu con (nó so với "edit.php") nên
	 * kiểm tra quyền menu cha => "không có quyền" ở trang danh sách / nhóm, dù sửa từng bài vẫn được.
	 */
	private function menu_machine() {
		if ( null === $this->menu_machine ) {
			$this->menu_machine = self::PREFIX . '01';
			foreach ( array_keys( self::slugs() ) as $slug ) {
				if ( current_user_can( 'edit_' . $slug . 's' ) ) {
					$this->menu_machine = $slug;
					break;
				}
			}
		}
		return $this->menu_machine;
	}

	/** Slug menu cha = trang danh sách của máy menu_machine(). */
	private function parent_slug() {
		return 'edit.php?post_type=' . $this->menu_machine();
	}

	private static function term_page( $slug ) {
		return 'edit-tags.php?taxonomy=' . $slug . '_cat&post_type=' . $slug;
	}

	public function admin_menu() {
		$parent = $this->parent_slug();
		add_menu_page( 'MÁY', 'MÁY', 'edit_' . $this->menu_machine() . 's', $parent, '', 'dashicons-desktop', 3 );

		foreach ( self::slugs() as $slug => $name ) {
			$cap = 'edit_' . $slug . 's';
			add_submenu_page( $parent, $name, $name, $cap, 'edit.php?post_type=' . $slug );
			add_submenu_page( $parent, 'Nhóm ' . $name, '— Nhóm ' . $name, $cap, self::term_page( $slug ) );
		}
	}

	/** Đang ở màn hình admin của 1 máy => slug máy, ngược lại ''. */
	private function current_admin_slug() {
		$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
		if ( ! $screen ) {
			return '';
		}
		if ( $screen->taxonomy ) {
			return self::slug_of_taxonomy( $screen->taxonomy );
		}
		return self::is_machine( $screen->post_type ) ? $screen->post_type : '';
	}

	/** Hook parent_file: mở menu "MÁY" khi đang ở trang của 1 máy. */
	public function admin_parent_file( $parent_file ) {
		return $this->current_admin_slug() ? $this->parent_slug() : $parent_file;
	}

	/** Hook submenu_file: tô đậm đúng menu con (danh sách / nhóm) của máy đang xem. */
	public function admin_submenu_file( $submenu_file ) {
		$slug = $this->current_admin_slug();
		if ( ! $slug ) {
			return $submenu_file;
		}
		$screen = get_current_screen();
		return $screen->taxonomy ? self::term_page( $slug ) : 'edit.php?post_type=' . $slug;
	}

	/* ------------------------------------------------------------------ *
	 * Màn hình sửa bài / taxonomy (giống class-admin-collection(_cat).php)
	 * ------------------------------------------------------------------ */

	public function admin_enqueue( $hook ) {
		$slug = $this->current_admin_slug();
		if ( ! $slug ) {
			return;
		}

		if ( 'post.php' === $hook || 'post-new.php' === $hook || 'edit.php' === $hook ) {
			wp_enqueue_style( 'hv-admin-machine', THEME_URI . '/assets/css/admin-machine.css', [], filemtime( THEME_DIR . '/assets/css/admin-machine.css' ) );
		}
		if ( 'edit-tags.php' === $hook || 'term.php' === $hook ) {
			wp_enqueue_style( 'hv-manage-machine_cat', THEME_URI . '/assets/css/manage-machine_cat.css', [], filemtime( THEME_DIR . '/assets/css/manage-machine_cat.css' ) );
		}
	}

	public function remove_boxes() {
		foreach ( array_keys( self::slugs() ) as $slug ) {
			remove_meta_box( 'slugdiv', $slug, 'normal' );
			remove_meta_box( 'pageparentdiv', $slug, 'side' );
		}
	}

	public function disable_months_dropdown( $disabled, $post_type ) {
		return self::is_machine( $post_type ) ? true : $disabled;
	}

	/** Hook edit_form_before_permalink: ô "Tiêu đề ảnh thumbnail" (meta _thumbnail_title, dùng chung với các module thẻ). */
	public function thumbnail_title_field( $post ) {
		if ( ! self::is_machine( $post->post_type ) ) {
			return;
		}
		$thumbnail_title = get_post_meta( $post->ID, '_thumbnail_title', true );
		wp_nonce_field( self::NONCE, self::NONCE );
		?>
		<p><strong>TIÊU ĐỀ ẢNH THUMBNAIL</strong><textarea name="thumbnail_title" rows="3" class="large-text code" style="width: 100%;"><?php echo esc_textarea( $thumbnail_title ); ?></textarea><br><i>Sẽ hiển thị thay thế khi không có ảnh thumbnail</i></p>
		<?php
	}

	/** Lưu "Tiêu đề ảnh thumbnail". Hook fw_save_post_options (có Unyson) hoặc save_post. */
	public function save_post( $post_id, $post ) {
		if ( ! $post || ! self::is_machine( $post->post_type ) ) {
			return;
		}
		if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) ) {
			return;
		}
		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		if ( ! isset( $_POST[ self::NONCE ], $_POST['thumbnail_title'] )
			|| ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST[ self::NONCE ] ) ), self::NONCE ) ) {
			return;
		}

		update_post_meta( $post_id, '_thumbnail_title', sanitize_textarea_field( wp_unslash( $_POST['thumbnail_title'] ) ) );
	}

	/**
	 * Hook manage_<máy>_posts_columns: đổi nhãn cột phân loại "Nhóm Máy NN" (show_admin_column) thành "Phân nhóm".
	 * WordPress đặt cột này sau "Tiêu đề", trước "Thời gian"; cột "Ảnh" do Admin::add_custom_columns_header() thêm.
	 */
	public function post_columns( $columns ) {
		foreach ( array_keys( self::slugs() ) as $slug ) {
			if ( isset( $columns[ 'taxonomy-' . $slug . '_cat' ] ) ) {
				$columns[ 'taxonomy-' . $slug . '_cat' ] = 'Phân nhóm';
			}
		}
		return $columns;
	}

	/**
	 * Hook manage_<máy>_posts_custom_column: cột "Ảnh" không có ảnh thì hiện "Tiêu đề ảnh thumbnail"
	 * (meta _thumbnail_title, giống thẻ ngoài front-end). Có ảnh thì Admin::custom_columns_value() đã in ảnh.
	 */
	public function post_column_value( $column, $post_id ) {
		if ( 'thumbnail' !== $column || has_post_thumbnail( $post_id ) ) {
			return;
		}
		$title = trim( (string) get_post_meta( $post_id, '_thumbnail_title', true ) );
		if ( '' !== $title ) {
			echo '<div class="hv-thumbnail-title">' . nl2br( esc_html( $title ) ) . '</div>';
		}
	}

	public function term_columns( $columns ) {
		unset( $columns['description'], $columns['slug'] );
		if ( isset( $columns['posts'] ) ) {
			$columns['posts'] = 'Đếm';
		}
		return $columns;
	}

	/** Slug nhóm = thời điểm tạo (giống các taxonomy <x>_cat khác). */
	public function term_auto_slug( $term_id ) {
		global $wpdb;
		$wpdb->update( $wpdb->terms, [ 'slug' => current_time( 'U' ) ], [ 'term_id' => $term_id ] ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		clean_term_cache( $term_id );
	}
}

Machines::instance();
