<?php
namespace HomeViet;

class Setup {

	private static $instance = null;

	private function __construct() {
		add_action( 'after_setup_theme', [$this, 'after_setup_theme'] );
		add_filter( 'use_widgets_block_editor', '__return_false' );
		add_filter( 'use_block_editor_for_post_type', '__return_false', 10 );

		add_filter( 'image_size_names_choose', [$this, 'image_sizes_choose'] );

		add_filter( 'edit_post_link', [$this, 'edit_post_link_target'] );

		add_filter( 'posts_search', [$this, 'seo_post_search_by_title'], 10, 2 );

		add_filter( 'mime_types', [$this, 'fix_rar_mime_type'] );
		add_filter( 'upload_mimes', [$this, 'custom_mime_types'] );

		add_action( 'wp_loaded', [$this, 'wp_loaded'], 11 );
		
		add_filter( 'kses_allowed_protocols', [$this, 'custom_allow_zalo_protocol'] );
	}

	public function custom_allow_zalo_protocol( $protocols ) {
		$protocols[] = 'zalo';
		return $protocols;
	}
	
	public function custom_mime_types($mimes) {
		$mimes['dwg'] = 'image/vnd.dwg'; //period not necessary; use proper mime-type
    	return $mimes;
	}

	public function fix_rar_mime_type($mime_types) {
		if(isset($mime_types['rar'])) {
			//$mime_types['rar'] = 'application/x-rar-compressed';
			$mime_types['rar'] = 'application/x-rar';
		}

		return $mime_types;
	}

	public function seo_post_search_by_title($search, $wp_query) {
	
		if ( ! empty( $search ) && ! empty( $wp_query->query_vars['s'] ) && isset( $wp_query->query_vars['custom_search'] ) ) {
			global $wpdb;

			$q = $wp_query->query_vars;
			$n = ! empty( $q['exact'] ) ? '' : '%';

			$search = array();

			foreach ( ( array ) $q['s'] as $term )
				$search[] = $wpdb->prepare( "$wpdb->posts.post_title LIKE %s", $n . $wpdb->esc_like( $term ) . $n );

			if ( ! is_user_logged_in() )
				$search[] = "$wpdb->posts.post_password = ''";

			$search = ' AND ' . implode( ' AND ', $search );

		}

		return $search;
	}

	public function edit_post_link_target($link) {

		$link = str_replace('<a', '<a target="_blank"', $link);

		return $link;
	}

	public function image_sizes_choose( $size_names ) {

		$full = $size_names['full'];
		unset($size_names['full']);
		
		$new_sizes = array(
			'medium_large' => 'Medium large',
			//'extra_large' => 'Extra large',
			'full' => $full,
		);

		return array_merge( $size_names, $new_sizes );
	}

	public function wp_loaded() {
		global $current_client, $current_employee, $current_investor, $current_version, $current_construct, $current_customer, $current_istyle, $current_estyle, $current_cstyle, $current_ppcustomer, $current_ocontractor, $current_aproject, $current_avproject, $current_iproject, $current_company, $current_abi_type, $current_hotel_project;

		$current_client = isset($_REQUEST['client'])?get_term_by( 'id', absint($_REQUEST['client']), 'passwords' ):null;
		$current_employee = isset($_REQUEST['em'])?get_term_by( 'id', absint($_REQUEST['em']), 'employee' ):null;
		$current_investor = isset($_REQUEST['inv'])?get_term_by( 'id', absint($_REQUEST['inv']), 'investor' ):null;
		$current_version = isset($_REQUEST['ver'])?get_term_by( 'id', absint($_REQUEST['ver']), 'version' ):null;
		$current_construct = isset($_REQUEST['con'])?get_term_by( 'id', absint($_REQUEST['con']), 'construct' ):null;
		$current_customer = isset($_REQUEST['cus'])?get_term_by( 'id', absint($_REQUEST['cus']), 'customer' ):null;
		$current_istyle = isset($_REQUEST['ist'])?get_term_by( 'id', absint($_REQUEST['ist']), 'istyle' ):null;
		$current_estyle = isset($_REQUEST['est'])?get_term_by( 'id', absint($_REQUEST['est']), 'estyle' ):null;
		$current_cstyle = isset($_REQUEST['cst'])?get_term_by( 'id', absint($_REQUEST['cst']), 'cstyle' ):null;
		$current_ppcustomer = isset($_REQUEST['ppc'])?get_term_by( 'id', absint($_REQUEST['ppc']), 'ppcustomer' ):null;
		$current_ocontractor = isset($_REQUEST['oct'])?get_term_by( 'id', absint($_REQUEST['oct']), 'ocontractor' ):null;
		$current_aproject = isset($_REQUEST['apj'])?get_term_by( 'id', absint($_REQUEST['apj']), 'architecture_project' ):null;
		$current_avproject = isset($_REQUEST['avpj'])?get_term_by( 'id', absint($_REQUEST['avpj']), 'avproject' ):null;
		$current_iproject = isset($_REQUEST['ipj'])?get_term_by( 'id', absint($_REQUEST['ipj']), 'interior_project' ):null;
		$current_company = isset($_REQUEST['com'])?get_term_by( 'id', absint($_REQUEST['com']), 'company' ):null;
		$current_abi_type = isset($_REQUEST['abit'])?get_term_by( 'id', absint($_REQUEST['abit']), 'abi_type' ):null;
		$current_hotel_project = isset($_REQUEST['hotel_project'])?get_term_by( 'id', absint($_REQUEST['hotel_project']), 'hotel_project' ):null;
	}


	public function after_setup_theme() {
		global $popup;
		$popup = isset($_REQUEST['popup']) ? true : false;

		if($popup):
			show_admin_bar( false );
		endif;

		// Add default posts and comments RSS feed links to head.
		add_theme_support( 'automatic-feed-links' );

		/*
		 * Let WordPress manage the document title.
		 * This theme does not use a hard-coded <title> tag in the document head,
		 * WordPress will provide it for us.
		 */
		add_theme_support( 'title-tag' );

		/*
		 * Enable support for Post Thumbnails on posts and pages.
		 *
		 * @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
		 */
		add_theme_support( 'post-thumbnails' );

		remove_image_size( '1536x1536' );
		remove_image_size( '2048x2048' );

		// delete_option('extra_large_size_w');
		// delete_option('extra_large_size_h');
		
		//add_image_size( 'extra_large', get_option('extra_large_size_w', 1600), get_option('extra_large_size_h', 0) );

		//add_theme_support( 'menus' );

		
		// register_nav_menus(
		// 	array(
		// 		'primary' => 'Vị trí chính',
		// 		'secondary_left' => 'Vị trí phụ trái',
		// 		'secondary_right' => 'Vị trí phụ phải',
		// 	)
		// );

		// add_theme_support('custom-background');

		/*
		 * Switch default core markup for search form, comment form, and comments
		 * to output valid HTML5.
		 */
		// add_theme_support(
		// 	'html5',
		// 	array(
		// 		'comment-form',
		// 		'comment-list',
		// 		'gallery',
		// 		'caption',
		// 		'style',
		// 		'script',
		// 		'navigation-widgets',
		// 	)
		// );

		// Add theme support for selective refresh for widgets.
		// add_theme_support( 'customize-selective-refresh-widgets' );

		// Add support for Block Styles.
		//add_theme_support( 'wp-block-styles' );

		// Add support for full and wide align images.
		// add_theme_support( 'align-wide' );

		// Add support for responsive embedded content.
		// add_theme_support( 'responsive-embeds' );

		add_filter('get_the_archive_title_prefix', '__return_empty_string');

		// Xoá auto-embed
		remove_filter( 'the_content', [ $GLOBALS['wp_embed'], 'autoembed' ], 8 );
		remove_filter( 'the_content', [ $GLOBALS['wp_embed'], 'run_shortcode' ], 8 );

		// Ngăn xử lý embed trong oEmbed discovery
		remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );
		remove_action( 'wp_head', 'wp_oembed_add_host_js' );
		remove_filter( 'oembed_dataparse', 'wp_filter_oembed_result', 10 );

		// Ngăn auto oembed URL
		remove_filter( 'the_content', 'wp_filter_oembed_result', 9999 );

		$upload_dir = wp_upload_dir();
		define('CHUNK_TEMP_DIR', $upload_dir['basedir'] . '/chunk_temp/');
		define('COMBINE_DIR', $upload_dir['basedir'] . '/combine/');
		self::ensure_private_dir(CHUNK_TEMP_DIR);
		self::ensure_private_dir(COMBINE_DIR);

	}

	/**
	 * Tạo thư mục tạm cho upload chia nhỏ (chunk) và CHẶN truy cập trực tiếp từ web.
	 *
	 * Lý do: chunk_temp/ và combine/ nằm trong wp-content/uploads (public). File ghép ở combine/
	 * mang đúng tên người dùng gửi lên; nếu ai đó up "x.php" thì file nằm lại đó và có thể
	 * được thực thi qua URL. .htaccess chặn toàn bộ truy cập (Apache/LiteSpeed - AZDIGI dùng
	 * LiteSpeed nên đọc được .htaccess); index.php chặn liệt kê thư mục.
	 * Chỉ ghi file khi chưa tồn tại => không tốn I/O ở các request sau.
	 */
	private static function ensure_private_dir($dir) {
		if (!is_dir($dir)) {
			wp_mkdir_p($dir);
		}

		$htaccess = $dir . '.htaccess';
		if (is_dir($dir) && !file_exists($htaccess)) {
			@file_put_contents($htaccess, "# Generated by theme Home Viet - App\n<IfModule mod_authz_core.c>\n\tRequire all denied\n</IfModule>\n<IfModule !mod_authz_core.c>\n\tOrder allow,deny\n\tDeny from all\n</IfModule>\n");
		}

		$index = $dir . 'index.php';
		if (is_dir($dir) && !file_exists($index)) {
			@file_put_contents($index, "<?php\n// Silence is golden.\n");
		}
	}

	public static function instance() {
		if(empty(self::$instance))
			self::$instance = new self;

		return self::$instance;
	}
}
Setup::instance();