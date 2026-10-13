<?php
namespace HomeViet;

class Admin_Pprogresss {

	private static $instance = null;

	private function __construct() {

		if(is_admin()) {
			add_action( 'admin_enqueue_scripts', [$this, 'enqueue_scripts'] );
			
			add_action( 'add_meta_boxes', [$this, 'switch_boxes'] );
			
			add_filter( 'disable_months_dropdown', [$this, 'disable_months_dropdown'], 10, 2 );

			add_action( 'manage_pprogress_posts_custom_column', [ $this, 'custom_columns_value' ], 2, 2 );
			add_filter( 'manage_pprogress_posts_columns', [ $this, 'add_custom_columns_header' ] );

			add_action( 'edit_form_before_permalink', [$this, 'thumbnail_title_field'] );

			if(unyson_exists()) {
				add_action( 'fw_save_post_options', [$this, 'save_pprogress_15'], 15, 2 );
			} else {
				add_action( 'save_post_pprogress', [$this, 'save_pprogress_15'], 15, 2 );
			}
		}

	}

	public function save_pprogress_15($post_id, $post) {
		if ($post->post_type!='pprogress') return;

		if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;

		if ( wp_is_post_revision( $post_id ) ) {
			return;
		}

		if ( ! current_user_can( 'edit_pprogress', $post_id ) ) {
			return;
		}

		if(isset($_POST['thumbnail_title'])) {
			$thumbnail_title = sanitize_textarea_field($_POST['thumbnail_title']);
			update_post_meta( $post_id, '_thumbnail_title', $thumbnail_title );
		}

	}


	public function thumbnail_title_field($post) {
		if($post->post_type=='pprogress') {
			$thumbnail_title = get_post_meta( $post->ID, '_thumbnail_title', true );
			?>
			<p><strong>TIÊU ĐỀ ẢNH THUMBNAIL</strong><textarea name="thumbnail_title" rows="3" class="large-text code" style="width: 100%;"><?=esc_attr($thumbnail_title)?></textarea><br><i>Sẽ hiển thị thay thế khi không có ảnh thumbnail</i></p>
			<?php
		}
	}

	public function custom_columns_value($column, $post_id) {
		switch ($column) {
			case 'gurl':
				echo esc_html(fw_get_db_post_option($post_id, 'pprogress_zalo'));
				break;
			case 'last_date':
				echo esc_html(fw_get_db_post_option($post_id, 'last_date'));
				break;
			case 'end_date':
				echo esc_html(fw_get_db_post_option($post_id, 'end_date'));
				break;
		}
	}

	public function add_custom_columns_header($columns) {
		
		//$columns['gurl'] = 'Link nhóm zalo';
		//$columns['last_date'] = 'Ngày save cũ nhất';
		//$columns['end_date'] = 'Ngày save mới nhất';
		
		return $columns;
	}

	public function disable_months_dropdown($disabled, $post_type) {
		if($post_type=='pprogress') {
			$disabled = true;
		}
		return $disabled;
	}


	public function switch_boxes() {

		remove_meta_box(
			'slugdiv',
			'pprogress',
			'normal'
		);

		remove_meta_box(
			'pageparentdiv',
			'pprogress',
			'side'
		);

		remove_meta_box(
			'tagsdiv-ppcustomer',
			'pprogress',
			'side'
		);

		
	}

	public function enqueue_scripts($hook) {
		global $post_type;
		if(($hook=='post.php' || $hook=='edit.php') && $post_type=='pprogress') {
			wp_enqueue_style( 'pprogress', THEME_URI.'/assets/css/admin-pprogress.css', [], '' );
		}
	}

	public static function instance() {
		if(empty(self::$instance))
			self::$instance = new self;

		return self::$instance;
	}
}

Admin_Pprogresss::instance();