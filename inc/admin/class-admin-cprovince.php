<?php
namespace HomeViet;

class Admin_CProvince {

	private static $instance = null;

	private function __construct() {

		if(is_admin()) {
			add_action( 'admin_enqueue_scripts', [$this, 'enqueue_scripts'] );

			add_action( 'add_meta_boxes', [$this, 'switch_boxes'] );
			
			add_filter( 'disable_months_dropdown', [$this, 'disable_months_dropdown'], 10, 2 );

			add_action( 'edit_form_before_permalink', [$this, 'thumbnail_title_field'] );

			// add_action( 'manage_cprovince_posts_custom_column', [ $this, 'custom_columns_value' ], 2, 2 );
			// add_filter( 'manage_cprovince_posts_columns', [ $this, 'add_custom_columns_header' ] );

			if(unyson_exists()) {
				add_action( 'fw_save_post_options', [$this, 'save_cprovince_15'], 15, 2 );
			} else {
				add_action( 'save_post_cprovince', [$this, 'save_cprovince_15'], 15, 2 );
			}

		}

		add_action('pre_get_posts', [$this, 'order_post']);
	}

	public function order_post($query) {
		if(is_admin() && $query->is_main_query() && $query->get('post_type')=='cprovince') {
			$query->set('orderby',[
				'menu_order' => 'ASC',
				'date' => 'DESC',
				'ID' => 'DESC'
			]);
		}
	}

	public function save_cprovince_15($post_id, $post) {
		if ($post->post_type!='cprovince') return;

		if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;

		if ( wp_is_post_revision( $post_id ) ) {
			return;
		}

		if ( ! current_user_can( 'edit_cprovince', $post_id ) ) {
			return;
		}

		if(isset($_POST['thumbnail_title'])) {
			$thumbnail_title = sanitize_textarea_field($_POST['thumbnail_title']);
			update_post_meta( $post_id, '_thumbnail_title', $thumbnail_title );
		}

	}

	public function thumbnail_title_field($post) {
		if($post->post_type=='cprovince') {
			$thumbnail_title = get_post_meta( $post->ID, '_thumbnail_title', true );
			?>
			<p><strong>TIÊU ĐỀ ẢNH THUMBNAIL</strong><textarea name="thumbnail_title" rows="3" class="large-text code" style="width: 100%;"><?=esc_attr($thumbnail_title)?></textarea><br><i>Sẽ hiển thị thay thế khi không có ảnh thumbnail</i></p>
			<?php
		}
	}

	public function custom_columns_value($column, $post_id) {
		switch ($column) {
			case 'phone_number':
				$post = get_post($post_id);
				echo esc_html($post->post_excerpt);
				break;
		}
	}

	public function add_custom_columns_header($columns) {
		
		$columns['phone_number'] = 'Số điện thoại';
		
		return $columns;
	}

	public function disable_months_dropdown($disabled, $post_type) {
		if($post_type=='cprovince') {
			$disabled = true;
		}
		return $disabled;
	}


	public function post_content_editor($post) {
		wp_editor( self::unescape($post->post_content), 'content', [
			'tinymce' => true,
			'textarea_rows' => 15,
		] );
	}

	public function switch_boxes() {

		remove_meta_box(
			'slugdiv',
			'cprovince',
			'normal'
		);

		// remove_meta_box(
		// 	'pageparentdiv',
		// 	'cprovince',
		// 	'side'
		// );

		// remove_meta_box(
		// 	'provincediv',
		// 	'cprovince',
		// 	'side'
		// );
		
	}

	public function enqueue_scripts($hook) {
		global $post_type;
		if(($hook=='post.php' || $hook=='edit.php') && $post_type=='cprovince') {
			wp_enqueue_style( 'cprovince', THEME_URI.'/assets/css/admin-cprovince.css', [], '' );
			//wp_enqueue_script( 'cprovince', THEME_URI.'/assets/js/admin-cprovince.js', array('jquery'), '1.0', false );
		}
	}

	public static function instance() {
		if(empty(self::$instance))
			self::$instance = new self;

		return self::$instance;
	}
}

Admin_CProvince::instance();