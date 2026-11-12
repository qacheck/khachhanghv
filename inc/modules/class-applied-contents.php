<?php
namespace HomeViet\Modules;

/**
 * Nút nội dung áp dụng "1".."5" cạnh nút "ÁP DỤNG" cho phần tử của các module View / nhóm (giống module Tiktok).
 *
 * Module thẻ (Card_Module) đã có sẵn cơ chế riêng (cấu hình 'contents', mặc định 5, lưu trong _data) nên bỏ qua ở đây.
 * Module Đăng bài (posting, kiểu thẻ) giữ 3 nút riêng Tiktok / Facebook / Youtube.
 *
 * Design pattern: DECORATOR qua hook (giống Custom_Links) - không sửa từng module, chỉ bọc các điểm chung:
 *  - Vẽ trang (filter hv_module_render) và REST fetchmore: chèn hàng nút vào cuối khối chứa nút "ÁP DỤNG" của từng
 *    phần tử. Khối này có 2 kiểu tên, theo khóa dữ liệu module dùng cho nội dung áp dụng:
 *      kiểu A  <div class="<post_type>-content">  (khóa 'content',          editor "<slug>_content")
 *      kiểu B  <div class="required-content">     (khóa 'required_content', editor "required_content")
 *  - get-info / info: thêm hàng nút vào cuối khóa 'required_content' (kiểu B) hoặc 'content' (kiểu A).
 *    JS sẵn có của module thay khối trên bằng khóa này rồi khởi tạo lại popover, nên không phải sửa JS module.
 *  - edit-form / get-edit-form: chèn mục "Nội dung áp dụng 1 – 5" (5 tab) ngay dưới ô soạn thảo "ÁP DỤNG".
 *    Ô soạn thảo dùng TinyMCE cùng cấu hình với ô "ÁP DỤNG" (đọc từ input #<editor>_settings của module),
 *    khởi tạo khi mở tab, gỡ khi đóng modal: assets/js/hv-applied.js.
 *  - update: lưu khi form có mục này (hv_applied_present).
 *
 * Nơi lưu: post meta _hv_applied = [ 1 => html, ..., 5 => html ] (không để trong _data vì nhiều module ghi đè cả
 * _data khi lưu). Module theo ngữ cảnh (sub_term_global / links_context, vd chủ đầu tư) lưu theo ngữ cảnh giống
 * nội dung "ÁP DỤNG" của chúng: term meta _hv_applied của term ngữ cảnh, dạng [ post_id => [ 1 => html, ... ] ].
 *
 * Cấu hình trong module.php:
 *  - 'applied_contents'  => false : không gắn (vd nhóm mconstruction không có nút "ÁP DỤNG").
 *  - 'applied_placement' => 'top' | 'bottom' : hướng popover khi khối không có nút "ÁP DỤNG" để lấy theo
 *    (có nút "ÁP DỤNG" thì lấy theo data-bs-placement của nó). Vd task/cpricing: bottom, nhóm thầu: top.
 */
final class Applied_Contents {
	use Item_Decorator; // tra module, ngữ cảnh, ID phần tử, chèn HTML (inc/modules/trait-item-decorator.php)

	/** Số nút. */
	const COUNT = 5;
	/** Post meta / term meta lưu nội dung. */
	const META = '_hv_applied';
	/** Module không gắn (posting là module thẻ có nhãn nút riêng, ghi rõ để không ai bật nhầm). */
	const EXCLUDE = [ 'posting' ];

	private static $instance = null;

	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	private function __construct() {}

	/** Gắn hook. Gọi 1 lần sau khi Registry nạp module (inc/class-theme.php). */
	public function boot() {
		add_filter( 'rest_request_after_callbacks', [ $this, 'rest_after' ], 10, 3 );
		add_filter( 'hv_module_render', [ $this, 'inject_items_html' ], 10, 2 );
	}

	/** Module có dùng thành phần này không. */
	public function handles( $module ) {
		return $module instanceof Module
			&& ! $module instanceof Card_Module
			&& ! in_array( $module->slug(), self::EXCLUDE, true )
			&& false !== $module->arg( 'applied_contents', true );
	}

	/* ------------------------------------------------------------------ *
	 * Dữ liệu
	 * ------------------------------------------------------------------ */

	/**
	 * Chuẩn hóa: [ số nút => html đã lọc wp_kses_post ], bỏ nút rỗng và số ngoài 1..COUNT.
	 */
	public function clean( $values ) {
		$clean = [];
		if ( ! is_array( $values ) ) {
			return $clean;
		}
		for ( $n = 1; $n <= self::COUNT; $n++ ) {
			$raw = $values[ $n ] ?? ( $values[ (string) $n ] ?? '' );
			if ( ! is_scalar( $raw ) ) {
				continue;
			}
			$html = wp_kses_post( (string) $raw );
			if ( '' !== trim( $html ) ) {
				$clean[ $n ] = $html;
			}
		}
		return $clean;
	}

	/** Nội dung 1..5 của 1 phần tử (theo ngữ cảnh nếu module theo ngữ cảnh). */
	public function values( $post_id, $context_term_id = 0 ) {
		if ( $context_term_id ) {
			$all = get_term_meta( $context_term_id, self::META, true );
			return $this->clean( is_array( $all ) && isset( $all[ $post_id ] ) ? $all[ $post_id ] : [] );
		}
		return $this->clean( get_post_meta( $post_id, self::META, true ) );
	}

	private function save( $post_id, $context_term_id, $values ) {
		if ( $context_term_id ) {
			$all = get_term_meta( $context_term_id, self::META, true );
			$all = is_array( $all ) ? $all : [];
			if ( $values ) {
				$all[ $post_id ] = $values;
			} else {
				unset( $all[ $post_id ] );
			}
			update_term_meta( $context_term_id, self::META, $all );
			return;
		}
		if ( $values ) {
			update_post_meta( $post_id, self::META, $values );
		} else {
			delete_post_meta( $post_id, self::META );
		}
	}

	/* ------------------------------------------------------------------ *
	 * HTML
	 * ------------------------------------------------------------------ */

	/**
	 * Hàng nút "1".."5" (chỉ nút có nội dung), markup giống nút "ÁP DỤNG". '' nếu không có nút nào.
	 *
	 * @param string $placement data-bs-placement của nút "ÁP DỤNG" cùng khối (vd task: bottom), '' = mặc định
	 */
	public function buttons_html( $values, $placement = '' ) {
		if ( ! $values ) {
			return '';
		}
		$html = '<div class="applied-extra d-flex">';
		foreach ( $values as $n => $raw ) {
			$content = '<div class="copy-text">' . wp_format_content( $raw ) . '</div><div class="text-end mb-3"><a class="zalo-copy btn btn-sm btn-primary" href="#">Copy</a></div>';
			$html   .= '<button type="button" class="btn-shadow btn btn-sm btn-danger fw-bold me-1" data-bs-toggle="popover"'
				. ( $placement ? ' data-bs-placement="' . esc_attr( $placement ) . '"' : '' )
				. ' data-bs-title="' . esc_attr( 'Nội dung áp dụng ' . $n ) . '" data-bs-content="' . esc_attr( $content ) . '" data-bs-html="true" data-bs-sanitize="false">'
				. (int) $n . '</button>';
		}
		return $html . '</div>';
	}

	/**
	 * Hướng popover cho nút 1..5: theo nút "ÁP DỤNG" trong khối (data-bs-placement), không có thì theo cấu hình
	 * 'applied_placement' của module, '' = mặc định Bootstrap (giống nút "ÁP DỤNG" không khai báo hướng).
	 */
	private function placement_for( $module, $html ) {
		if ( is_string( $html ) && preg_match( '#data-bs-placement="(top|bottom|left|right|auto)"#', $html, $m ) ) {
			return $m[1];
		}
		$placement = (string) $module->arg( 'applied_placement', '' );
		return in_array( $placement, [ 'top', 'bottom', 'left', 'right', 'auto' ], true ) ? $placement : '';
	}

	/**
	 * Mục "Nội dung áp dụng 1 – 5" trong form sửa nhanh: 5 tab, mỗi tab 1 textarea (JS dựng TinyMCE khi mở tab).
	 *
	 * @param string $settings_id id input chứa cấu hình TinyMCE của ô "ÁP DỤNG" (vd data_content_settings)
	 */
	public function form_html( $post_id, $context_term_id, $post_type, $settings_id ) {
		$values = $this->values( $post_id, $context_term_id );
		$pane   = 'hv-applied-' . sanitize_html_class( $post_type ) . '-';
		$tabs   = '';
		$panes  = '';
		for ( $n = 1; $n <= self::COUNT; $n++ ) {
			$active = 1 === $n;
			$tabs  .= '<li class="nav-item" role="presentation">'
				. '<button class="nav-link fw-bold' . ( $active ? ' active' : '' ) . '" type="button" data-bs-toggle="tab"'
				. ' data-bs-target="#' . esc_attr( $pane . $n ) . '" data-editor="hv_applied_' . $n . '" role="tab"'
				. ' aria-controls="' . esc_attr( $pane . $n ) . '" aria-selected="' . ( $active ? 'true' : 'false' ) . '">' . $n
				. ( isset( $values[ $n ] ) ? ' <span class="hv-applied-dot text-danger">&bull;</span>' : '' ) . '</button></li>';
			$panes .= '<div class="tab-pane' . ( $active ? ' show active' : '' ) . '" id="' . esc_attr( $pane . $n ) . '" role="tabpanel">'
				. '<textarea class="wp-editor-area w-100" rows="8" id="hv_applied_' . $n . '" name="hv_applied[' . $n . ']">'
				. esc_textarea( $values[ $n ] ?? '' ) . '</textarea></div>';
		}
		return '<div class="hv-applied-field mb-3" data-settings="' . esc_attr( $settings_id ) . '">'
			. '<input type="hidden" name="hv_applied_present" value="1">'
			. '<div class="mb-1">Nội dung áp dụng 1 – ' . self::COUNT . '</div>'
			. '<ul class="nav nav-tabs hv-applied-tabs" role="tablist">' . $tabs . '</ul>'
			. '<div class="tab-content pt-2">' . $panes . '</div>'
			. '</div>';
	}

	/* ------------------------------------------------------------------ *
	 * REST
	 * ------------------------------------------------------------------ */

	/**
	 * Hook rest_request_after_callbacks: chạy sau callback của route module (permission_callback đã qua).
	 */
	public function rest_after( $response, $handler, $request ) {
		if ( ! $response instanceof \WP_REST_Response || $response->get_status() >= 300 ) {
			return $response;
		}
		$route = $this->module_route( $request );
		if ( ! $route || ! $this->handles( $route[0] ) ) {
			return $response;
		}
		[ $module, $action ] = $route;
		$body = $response->get_data();
		if ( ! is_array( $body ) || empty( $body['success'] ) || ! isset( $body['data'] ) || ! is_array( $body['data'] ) ) {
			return $response;
		}

		if ( 'fetchmore' === $action ) {
			if ( isset( $body['data']['html'] ) && is_string( $body['data']['html'] ) ) {
				$context = $this->context_from_request( $request, $module );
				if ( false !== $context ) {
					$body['data']['html'] = $this->inject_items_html( $body['data']['html'], $module, $context );
					$response->set_data( $body );
				}
			}
			return $response;
		}

		if ( ! in_array( $action, [ 'edit-form', 'get-edit-form', 'update', 'get-info', 'info' ], true ) ) {
			return $response;
		}
		$post_id = $this->request_post_id( $request, $module );
		$context = $this->context_from_request( $request, $module );
		if ( ! $post_id || false === $context ) {
			return $response;
		}

		switch ( $action ) {
			case 'edit-form':
			case 'get-edit-form':
				if ( isset( $body['data']['form'] ) && is_string( $body['data']['form'] ) ) {
					$body['data']['form'] = $this->insert_form_field( $body['data']['form'], $post_id, $module, $context );
				}
				break;

			case 'update':
				if ( $request->get_param( 'hv_applied_present' ) && ( current_user_can( $module->cap_edit() ) || current_user_can( 'manage_options' ) ) ) {
					$this->save( $post_id, $context, $this->clean( $request->get_param( 'hv_applied' ) ) );
				}
				return $response;

			case 'get-info':
			case 'info':
				$key = $this->response_key( $body['data'] );
				$buttons = '';
				if ( $key ) {
					$buttons = $this->buttons_html( $this->values( $post_id, $context ), $this->placement_for( $module, $body['data'][ $key ] ) );
					$body['data'][ $key ] .= $buttons;
				}
				$body['data']['applied_contents'] = $buttons;
				break;
		}
		$response->set_data( $body );
		return $response;
	}

	/** Khóa get-info chứa nút "ÁP DỤNG": 'required_content' (kiểu B) hoặc 'content' (kiểu A), null nếu không có. */
	private function response_key( $data ) {
		foreach ( [ 'required_content', 'content' ] as $key ) {
			if ( isset( $data[ $key ] ) && is_string( $data[ $key ] ) ) {
				return $key;
			}
		}
		return null;
	}

	/**
	 * Chèn mục 1–5 ngay sau khối chứa ô soạn thảo "ÁP DỤNG" (khối bọc input #<editor>_settings).
	 * Form không có ô "ÁP DỤNG" thì không chèn.
	 */
	private function insert_form_field( $form, $post_id, $module, $context = 0 ) {
		$editors = array_unique( [ 'required_content', $module->slug() . '_content', $module->post_type() . '_content' ] );
		foreach ( $editors as $editor ) {
			$needle = 'id="' . $editor . '_settings"';
			$pos    = strpos( $form, $needle );
			if ( false === $pos ) {
				continue;
			}
			$input_end = strpos( $form, '>', $pos );
			$close     = false === $input_end ? null : $this->matching_div_close( $form, $input_end + 1 );
			$field     = $this->form_html( $post_id, $context, $module->post_type(), $editor . '_settings' );
			if ( null === $close ) {
				return substr( $form, 0, $input_end + 1 ) . $field . substr( $form, $input_end + 1 );
			}
			$after = $close + strlen( '</div>' );
			return substr( $form, 0, $after ) . $field . substr( $form, $after );
		}
		return $form;
	}

	/* ------------------------------------------------------------------ *
	 * Vẽ trang
	 * ------------------------------------------------------------------ */

	/**
	 * Chèn hàng nút vào cuối khối "ÁP DỤNG" (.<post_type>-content hoặc .required-content) của từng phần tử.
	 * ID phần tử lấy từ class "<post_type>-<id>" gần nhất phía trước (giống Custom_Links).
	 * Hook: hv_module_render (Module::render_page) và REST fetchmore.
	 */
	public function inject_items_html( $html, $module, $context = null ) {
		if ( ! is_string( $html ) || '' === $html || ! $this->handles( $module ) ) {
			return $html;
		}
		if ( null === $context ) {
			$context = $this->context_from_globals( $module );
		}
		$pt = $module->post_type();
		$q  = preg_quote( $pt, '#' );
		if ( ! preg_match_all( '#<div\b[^>]*\bclass="[^"]*(?<![\w-])(?:' . $q . '-content|required-content)(?![\w-])[^"]*"[^>]*>#', $html, $dm, PREG_OFFSET_CAPTURE ) ) {
			return $html;
		}
		$ids = $this->item_id_offsets( $html, $pt );
		if ( ! $ids ) {
			return $html;
		}
		$inserts = [];
		foreach ( $dm[0] as $open ) {
			$start = $open[1];
			$id    = $this->item_id_before( $ids, $start );
			if ( ! $id || get_post_type( $id ) !== $pt ) {
				continue;
			}
			$inner = $start + strlen( $open[0] );
			$close = $this->matching_div_close( $html, $inner );
			if ( null === $close ) {
				continue;
			}
			$buttons = $this->buttons_html( $this->values( $id, (int) $context ), $this->placement_for( $module, substr( $html, $inner, $close - $inner ) ) );
			if ( '' !== $buttons ) {
				$inserts[ $close ] = $buttons;
			}
		}
		krsort( $inserts );
		foreach ( $inserts as $pos => $buttons ) {
			$html = substr( $html, 0, $pos ) . $buttons . substr( $html, $pos );
		}
		return $html;
	}
}
