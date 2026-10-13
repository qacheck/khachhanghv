<?php
/**
 * Cầu nối giữa shortcode Unyson cũ và module mới.
 *
 * Design pattern: ADAPTER.
 * Page builder của Unyson vẫn cần thấy phần tử "Cường", "Công việc"... để không làm hỏng các trang
 * đã dựng bằng page builder. Lớp shortcode của module đã chuyển chỉ còn kế thừa lớp này:
 *
 *   class FW_Shortcode_Cuong extends HV_Shortcode_Adapter {}
 *
 * Mọi việc vẽ HTML và nạp CSS/JS được chuyển cho module cùng tên trong Registry.
 * Thư mục shortcode chỉ giữ config.php (tên/biểu tượng trong page builder) và options.php.
 *
 * Lớp nằm ở global namespace vì Unyson tìm lớp FW_Shortcode_<Tag> ở global namespace.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( class_exists( 'FW_Shortcode' ) && ! class_exists( 'HV_Shortcode_Adapter' ) ) {

	abstract class HV_Shortcode_Adapter extends FW_Shortcode {

		/** @return \HomeViet\Modules\Module|null */
		protected function module() {
			return \HomeViet\Modules\Registry::instance()->get( $this->get_tag() );
		}

		protected function _render( $atts, $content = null, $tag = '' ) {
			$module = $this->module();
			if ( ! $module ) {
				return '';
			}
			return $module->render( is_array( $atts ) ? $atts : [] );
		}

		/**
		 * Unyson gọi hàm này để nạp static.php của shortcode. Module tự nạp asset ở wp_enqueue_scripts
		 * (Module::maybe_enqueue_assets) nên ở đây không làm gì.
		 */
		protected function enqueue_static() {
		}
	}
}
