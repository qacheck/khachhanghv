<?php
namespace HomeViet;

class Admin_Hotel_Project {

	private static $instance = null;

	private function __construct() {

		if(is_admin()) {
			
			add_action( 'admin_enqueue_scripts', [$this, 'enqueue_scripts'] );

			add_action( 'created_hotel_project', [$this, 'auto_slug'] );

			add_filter('manage_edit-hotel_project_columns', [$this, 'custom_column_header']);
			add_filter('manage_hotel_project_custom_column', [$this, 'custom_column_value'], 10, 3);
			
		}

	}

	public function custom_column_value($value, $column_name, $term_id) {
		switch ($column_name) {
			case 'address':
				echo esc_html(fw_get_db_term_option($term_id, 'hotel_project', 'address'));
				break;
			case 'province':
				$province = fw_get_db_term_option($term_id, 'hotel_project', 'province');
				if($province) {
					echo esc_html(get_term_field( 'name', $province[0], 'province' ));
				}
				break;
			case 'ordered':
				echo intval(get_term_field('term_order', $term_id, 'hotel_project'));
				break;
		}
		return $value;
	}

	public function custom_column_header($columns) {
		if(isset($columns['name'])) {
			$columns['name'] = 'Tên gọi';
		}
		if(isset($columns['description'])) {
			unset($columns['description']);
		}
		if(isset($columns['slug'])) {
			unset($columns['slug']);
		}
		if(isset($columns['posts'])) {
			unset($columns['posts']);
		}
		
		$columns['address'] = 'Địa chỉ';
		$columns['province'] = 'Tỉnh thành';
		$columns['ordered'] = 'Số thứ tự';

		return $columns;
	}

	public function auto_slug($term_id) {
		global $wpdb;
		$wpdb->update( $wpdb->terms, ['slug' => current_time( 'U' )], ['term_id' => $term_id] );
		wp_cache_delete( $term_id, 'terms' );
	}

	public function enqueue_scripts($hook) {
		global $taxonomy;
	
		if(($hook=='edit-tags.php' || $hook=='term.php') && $taxonomy=='hotel_project') {
			wp_enqueue_style( 'manage-hotel_project', THEME_URI.'/assets/css/manage-hotel_project.css', [], '' );
			wp_enqueue_script('manage-hotel_project', THEME_URI.'/assets/js/manage-hotel_project.js', array('jquery'), '');
		}
	}

	public static function instance() {
		if(empty(self::$instance))
			self::$instance = new self;

		return self::$instance;
	}
}

Admin_Hotel_Project::instance();