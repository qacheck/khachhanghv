<?php
namespace HomeViet;

class Authentication {

	private static $instance = null;

	private function __construct() {
		/**
		 * HỆ THỐNG BẢO MẬT NỘI BỘ (INTERNAL TOOL SECURITY)
		 * 1. Bắt buộc đăng nhập để xem nội dung.
		 * 2. Mở cổng cho REST API (Application Passwords).
		 * 3. Cho phép WP-Cron và AJAX hoạt động ngầm.
		 * 4. Chống Index từ Bot tìm kiếm.
		 * 5. Chuyển hướng trang Login về Home nếu đã đăng nhập.
		 */

		add_action( 'wp_loaded', [$this, 'secure_internal_system'], 10 );

		add_action( 'do_feed', [$this, 'disable_feed'], 1 );
		add_action( 'do_feed_rdf', [$this, 'disable_feed'], 1 );
		add_action( 'do_feed_rss', [$this, 'disable_feed'], 1 );
		add_action( 'do_feed_rss2', [$this, 'disable_feed'], 1 );
		add_action( 'do_feed_atom', [$this, 'disable_feed'], 1 );

		//add_filter( 'the_password_form', [$this, 'the_password_form'], 10, 2 );

		//add_filter( 'nonce_life', [$this, 'nonce_life'] );
	}

	
	public function disable_feed() {
		wp_die(__('No feed available, please visit the <a href="'. esc_url( home_url( '/' ) ) .'">homepage</a>!'));
	}

	public function secure_internal_system() {
		global $pagenow;

		// --- LOẠI TRỪ CÁC TRƯỜNG HỢP HỆ THỐNG ---

		// Bỏ qua nếu là WP-Cron hoặc AJAX
		if ((defined('DOING_CRON') && DOING_CRON) || (defined('DOING_AJAX') && DOING_AJAX)) {
			return;
		}

		// NGOẠI LỆ CHO LOOPBACK REQUEST (Quan trọng nhất cho Wordfence)
		// Cho phép các yêu cầu xuất phát từ chính địa chỉ IP của server
		// điều kiện này đúng khi ở dev ở local vì $_SERVER['REMOTE_ADDR'] = $_SERVER['SERVER_ADDR'] = '127.0.0.1'
		if (isset($_SERVER['REMOTE_ADDR']) && isset($_SERVER['SERVER_ADDR']) && $_SERVER['REMOTE_ADDR'] === $_SERVER['SERVER_ADDR']) {
			return;
		}

		// NHẬN DIỆN REST API SỚM (Trước khi REST_REQUEST được định nghĩa)
		// rest_get_url_prefix() mặc định trả về "wp-json"
		$rest_prefix = untrailingslashit( rest_get_url_prefix() );
		$is_rest_api = (strpos($_SERVER['REQUEST_URI'], '/' . $rest_prefix . '/') !== false);

		if ($is_rest_api) {
			return; // Cho phép đi tiếp để WP tự xử lý Auth qua Application Passwords
		}

		// --- CHỐNG BOT VÀ BẢO MẬT DỮ LIỆU ---

		// Gắn tag chặn Bot ngay khi chưa đăng nhập và Cache
		if (!is_admin()) {
			header('X-Robots-Tag: noindex, nofollow, noarchive');
			header('Cache-Control: no-cache, must-revalidate, max-age=0');
		}

		// --- XỬ LÝ CHUYỂN HƯỚNG ---

		// Trường hợp 1: Đã đăng nhập nhưng cố truy cập wp-login.php
		if (is_user_logged_in() && $pagenow === 'wp-login.php') {
			$action = isset($_GET['action']) ? $_GET['action'] : '';
			$allowed_actions = array('logout', 'lostpassword', 'rp', 'resetpass');

			if (!in_array($action, $allowed_actions)) {
				wp_redirect(home_url());
				exit;
			}
			return; // Cho phép thực hiện các action như logout
		}

		// Trường hợp 2: Chưa đăng nhập
		if (!is_user_logged_in()) {
			
			// Cho phép truy cập trang login/register
			if (in_array($pagenow, array('wp-login.php', 'wp-register.php'))) {
				return;
			}

			// Cho phép các trang trong Admin (WordPress sẽ tự xử lý đẩy về login)
			if (is_admin()) {
				return;
			}

			// Các trường hợp còn lại (Frontend): Đẩy về login
			auth_redirect();
			exit;
		}
	}

	public function nonce_life() {
		return 2 * DAY_IN_SECONDS;
	}

	public function the_password_form($output, $post) {
		
		ob_start();
		?>
		<form action="<?=home_url( 'wp-login.php?action=postpass' )?>" class="post-password-form text-center py-4 px-3" method="post">
			<div class="d-inline-block">
				<div class="my-3">Nội dung này được bảo mật. Hãy nhập mật khẩu để xem tiếp:</div>
				<div class="input-group mb-3">
				  <input name="post_password" type="password" class="form-control" spellcheck="false">
				  <button class="btn btn-primary" type="submit">Nhập</button>
				</div>
				<?php if(!is_user_logged_in()) { ?>
				<p>Hoặc - <a href="<?php echo esc_url(wp_login_url( fw_current_url() )); ?>">Đăng nhập quản lý</a></p>
				<?php } ?>
			</div>
		</form>
		<?php
		$output = ob_get_clean();
		return $output;
	}


	public static function instance() {
		if(empty(self::$instance))
			self::$instance = new self;

		return self::$instance;
	}

}
Authentication::instance();