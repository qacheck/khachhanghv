<?php
namespace HomeViet\Modules;

/**
 * Link tùy ý (nhãn + url) cho phần tử của MỌI module.
 *
 * Design pattern: DECORATOR qua hook - không sửa từng module, chỉ "bọc" các điểm chung mà mọi module đều có:
 *  - Admin: filter fw_post_options thêm option "<post_type>_links" (Unyson addable-popup) vào box
 *    "Thông mặc định" (box có khóa = post type), không có box đó thì thêm box "Link" riêng.
 *  - Sửa nhanh: filter rest_request_after_callbacks trên các route sẵn có của module
 *      edit-form / get_edit_form : chèn mục "Link" ngay trên nút Lưu (trước <div id="edit-<post_type>-response">)
 *      update                    : lưu link vào post meta _hv_links (không để trong _data vì nhiều module
 *                                  ghi đè cả _data khi lưu, có module không dùng _data)
 *      get-info / info           : thêm hàng nút link vào cuối 'info' (JS module thay .<post_type>-<id> .<post_type>-info)
 *                                  và trả riêng khóa 'custom_links' cho module không có 'info'
 *      fetchmore                 : chèn nút link vào HTML phần tử tải thêm (task, cpricing)
 *  - Vẽ trang: filter hv_module_render chèn hàng nút link vào cuối khối .<post_type>-info của từng phần tử.
 *
 * Hiển thị: link admin màu xanh (btn-primary) trước, link sửa nhanh màu đỏ (btn-danger) sau.
 *
 * Module theo ngữ cảnh (cấu hình 'sub_term_global' hoặc 'links_context', vd current_client = chủ đầu tư): dữ liệu sửa nhanh của các
 * module này lưu riêng cho từng ngữ cảnh, nên link đỏ cũng vậy: term meta _hv_links của term ngữ cảnh,
 * dạng [ post_id => links ]. Link xanh (admin) vẫn theo phần tử như "Thông mặc định".
 * Ngữ cảnh: khi vẽ trang lấy từ biến toàn cục (inc/class-setup.php), khi gọi REST lấy từ tham số trùng tên biến
 * bỏ tiền tố "current_" (vd client, abi_type) - đúng tham số JS của module đang gửi.
 * JS thêm/xóa dòng trong form: assets/js/hv-links.js.
 */
final class Custom_Links {
	/** Post meta lưu link nhập ở form sửa nhanh: [ [ 'label' => ..., 'url' => ... ], ... ] */
	const META = '_hv_links';
	/** Số link tối đa mỗi nơi (admin / sửa nhanh). */
	const LIMIT = 30;

	/** Biến ngữ cảnh => taxonomy (giống inc/class-setup.php), để kiểm tra term ngữ cảnh gửi qua REST. */
	const CONTEXT_TAXONOMIES = [
		'current_client'        => 'passwords',
		'current_employee'      => 'employee',
		'current_investor'      => 'investor',
		'current_version'       => 'version',
		'current_construct'     => 'construct',
		'current_customer'      => 'customer',
		'current_istyle'        => 'istyle',
		'current_estyle'        => 'estyle',
		'current_cstyle'        => 'cstyle',
		'current_ppcustomer'    => 'ppcustomer',
		'current_ocontractor'   => 'ocontractor',
		'current_aproject'      => 'architecture_project',
		'current_avproject'     => 'avproject',
		'current_iproject'      => 'interior_project',
		'current_company'       => 'company',
		'current_abi_type'      => 'abi_type',
		'current_hotel_project' => 'hotel_project',
	];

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
		add_filter( 'fw_post_options', [ $this, 'admin_options' ], 20, 2 );
		add_filter( 'rest_request_after_callbacks', [ $this, 'rest_after' ], 10, 3 );
		add_filter( 'hv_module_render', [ $this, 'inject_items_html' ], 10, 2 );
	}

	/* ------------------------------------------------------------------ *
	 * Tra module
	 * ------------------------------------------------------------------ */

	/** Module theo slug hoặc post type (vd route /document/... của module documents). */
	private function module_for( $key ) {
		$registry = Registry::instance();
		if ( $module = $registry->get( $key ) ) {
			return $module;
		}
		foreach ( $registry->all() as $module ) {
			if ( $module->post_type() === $key ) {
				return $module;
			}
		}
		return null;
	}

	/** Tên option Unyson chứa link admin của 1 post type. */
	private function option_id( $post_type ) {
		return $post_type . '_links';
	}

	/* ------------------------------------------------------------------ *
	 * Dữ liệu
	 * ------------------------------------------------------------------ */

	/**
	 * Chuẩn hóa danh sách link: bỏ dòng không có url hợp lệ (vd javascript:), nhãn trống thành "Link",
	 * tối đa LIMIT dòng.
	 */
	public function clean( $links ) {
		$clean = [];
		if ( ! is_array( $links ) ) {
			return $clean;
		}
		foreach ( $links as $link ) {
			if ( ! is_array( $link ) ) {
				continue;
			}
			$url = isset( $link['url'] ) && is_scalar( $link['url'] ) ? esc_url_raw( trim( (string) $link['url'] ) ) : '';
			if ( '' === $url ) {
				continue;
			}
			$label   = isset( $link['label'] ) && is_scalar( $link['label'] ) ? sanitize_text_field( (string) $link['label'] ) : '';
			$clean[] = [
				'label' => '' !== $label ? $label : 'Link',
				'url'   => $url,
			];
			if ( count( $clean ) >= self::LIMIT ) {
				break;
			}
		}
		return $clean;
	}

	/** Link nhập trong admin (option Unyson). */
	public function admin_links( $post_id, $post_type ) {
		return $this->clean( fw_get_db_post_option( $post_id, $this->option_id( $post_type ) ) );
	}

	/**
	 * Link nhập ở form sửa nhanh: theo phần tử, hoặc theo (phần tử, ngữ cảnh) với module theo ngữ cảnh.
	 *
	 * @param int $context_term_id term ngữ cảnh (0 = module không theo ngữ cảnh)
	 */
	public function quick_links( $post_id, $context_term_id = 0 ) {
		if ( $context_term_id ) {
			$all = get_term_meta( $context_term_id, self::META, true );
			return $this->clean( is_array( $all ) && isset( $all[ $post_id ] ) ? $all[ $post_id ] : [] );
		}
		return $this->clean( get_post_meta( $post_id, self::META, true ) );
	}

	private function save_quick_links( $post_id, $context_term_id, $links ) {
		if ( $context_term_id ) {
			$all = get_term_meta( $context_term_id, self::META, true );
			$all = is_array( $all ) ? $all : [];
			if ( $links ) {
				$all[ $post_id ] = $links;
			} else {
				unset( $all[ $post_id ] );
			}
			update_term_meta( $context_term_id, self::META, $all );
			return;
		}
		update_post_meta( $post_id, self::META, $links );
	}

	/* ------------------------------------------------------------------ *
	 * Ngữ cảnh (module có 'sub_term_global')
	 * ------------------------------------------------------------------ */

	/**
	 * Biến ngữ cảnh của module: cấu hình 'links_context' (cho module lưu dữ liệu theo ngữ cảnh mà không khai báo
	 * 'sub_term_global', vd cprovince), mặc định = 'sub_term_global'.
	 */
	private function context_global( $module ) {
		$global = (string) $module->arg( 'links_context', $module->arg( 'sub_term_global', '' ) );
		return isset( self::CONTEXT_TAXONOMIES[ $global ] ) ? $global : '';
	}

	/** Term ngữ cảnh khi vẽ trang (biến toàn cục do inc/class-setup.php gán từ URL). */
	private function context_from_globals( $module ) {
		$global = $this->context_global( $module );
		if ( ! $global ) {
			return 0;
		}
		$term = $GLOBALS[ $global ] ?? null;
		return ( $term instanceof \WP_Term && $term->taxonomy === self::CONTEXT_TAXONOMIES[ $global ] ) ? (int) $term->term_id : 0;
	}

	/**
	 * Term ngữ cảnh trong request REST: tham số tên = biến bỏ "current_" (vd client), phải đúng taxonomy.
	 *
	 * @return int|false 0 = module không theo ngữ cảnh; false = theo ngữ cảnh nhưng thiếu/sai term (bỏ qua)
	 */
	private function context_from_request( $request, $module ) {
		$global = $this->context_global( $module );
		if ( ! $global ) {
			return 0;
		}
		$value = $request->get_param( substr( $global, strlen( 'current_' ) ) );
		$term  = is_scalar( $value ) && absint( $value ) ? get_term( absint( $value ), self::CONTEXT_TAXONOMIES[ $global ] ) : null;
		return ( $term instanceof \WP_Term ) ? (int) $term->term_id : false;
	}

	/**
	 * Đọc link từ form sửa nhanh: hv_links[label][] và hv_links[url][] (cùng thứ tự).
	 */
	private function links_from_request( $raw ) {
		if ( ! is_array( $raw ) ) {
			return [];
		}
		$labels = isset( $raw['label'] ) ? array_values( (array) $raw['label'] ) : [];
		$urls   = isset( $raw['url'] ) ? array_values( (array) $raw['url'] ) : [];
		$links  = [];
		foreach ( $urls as $i => $url ) {
			$links[] = [
				'label' => $labels[ $i ] ?? '',
				'url'   => $url,
			];
		}
		return $this->clean( $links );
	}

	/* ------------------------------------------------------------------ *
	 * HTML
	 * ------------------------------------------------------------------ */

	/**
	 * Hàng nút link của 1 phần tử: admin xanh trước, sửa nhanh đỏ sau.
	 * Luôn trả về khối bọc (rỗng nếu chưa có link) để JS thay được sau khi sửa nhanh.
	 */
	public function links_html( $post_id, $post_type, $context_term_id = 0 ) {
		$buttons = '';
		$groups  = [
			'btn-primary' => $this->admin_links( $post_id, $post_type ),
			'btn-danger'  => $this->quick_links( $post_id, $context_term_id ),
		];
		foreach ( $groups as $class => $links ) {
			foreach ( $links as $link ) {
				$buttons .= '<a class="btn btn-sm ' . $class . ' my-1 mx-1" href="' . esc_url( $link['url'] ) . '" target="_blank" rel="noopener">' . esc_html( $link['label'] ) . '</a>';
			}
		}
		$class = 'hv-custom-links ' . sanitize_html_class( $post_type ) . '-custom-links';
		if ( '' !== $buttons ) {
			$class .= ' d-flex flex-wrap justify-content-center mt-2';
		}
		return '<div class="' . esc_attr( $class ) . '">' . $buttons . '</div>';
	}

	/**
	 * Mục "Link" trong form sửa nhanh: các dòng nhãn + url, nút thêm/xóa dòng (JS: assets/js/hv-links.js).
	 * hv_links_present báo cho update biết form có mục này (xóa hết dòng = lưu rỗng).
	 */
	public function form_html( $post_id, $context_term_id = 0 ) {
		$row = function ( $label, $url ) {
			return '<div class="input-group mb-2 hv-link-row">'
				. '<input type="text" class="form-control" name="hv_links[label][]" value="' . esc_attr( $label ) . '" placeholder="Nhãn">'
				. '<input type="text" class="form-control w-50" name="hv_links[url][]" value="' . esc_attr( $url ) . '" placeholder="https://...">'
				. '<button type="button" class="btn btn-outline-danger hv-link-remove" title="Xóa link">&times;</button>'
				. '</div>';
		};
		$html = '<div class="hv-links-field mt-3 mb-3">'
			. '<input type="hidden" name="hv_links_present" value="1">'
			. '<div class="mb-1">Link</div>'
			. '<div class="hv-link-rows">';
		foreach ( $this->quick_links( $post_id, $context_term_id ) as $link ) {
			$html .= $row( $link['label'], $link['url'] );
		}
		$html .= '</div>'
			. '<template class="hv-link-template">' . $row( '', '' ) . '</template>'
			. '<button type="button" class="btn btn-sm btn-outline-primary hv-link-add" data-limit="' . (int) self::LIMIT . '">+ Thêm link</button>'
			. '</div>';
		return $html;
	}

	/* ------------------------------------------------------------------ *
	 * Admin
	 * ------------------------------------------------------------------ */

	/**
	 * Hook fw_post_options: thêm option "<post_type>_links" vào box "Thông mặc định" (khóa = post type).
	 */
	public function admin_options( $options, $post_type ) {
		if ( ! is_array( $options ) || ! $this->module_for_post_type( $post_type ) ) {
			return $options;
		}
		$id = $this->option_id( $post_type );
		if ( $this->has_option( $options, $id ) ) {
			return $options; // module tự khai báo
		}
		$option = [
			'label'           => 'Link',
			'type'            => 'addable-popup',
			'value'           => [],
			'desc'            => 'Mỗi dòng 1 nút link (màu xanh). Dòng không có URL sẽ không hiện.',
			'popup-title'     => 'Link',
			'popup-options'   => [
				'label' => [
					'label' => 'Nhãn',
					'type'  => 'text',
				],
				'url'   => [
					'label' => 'URL',
					'type'  => 'text',
				],
			],
			'template'        => '{{- label || url }}',
			'size'            => 'small',
			'add-button-text' => 'Thêm link',
			'sortable'        => true,
			'limit'           => self::LIMIT,
		];
		if ( isset( $options[ $post_type ]['type'] ) && 'box' === $options[ $post_type ]['type'] && isset( $options[ $post_type ]['options'] ) && is_array( $options[ $post_type ]['options'] ) ) {
			$options[ $post_type ]['options'][ $id ] = $option;
		} else {
			$options[ $post_type . '_links_box' ] = [
				'context' => 'advanced',
				'title'   => 'Link',
				'type'    => 'box',
				'options' => [ $id => $option ],
			];
		}
		return $options;
	}

	private function module_for_post_type( $post_type ) {
		foreach ( Registry::instance()->all() as $module ) {
			if ( $module->post_type() === $post_type ) {
				return $module;
			}
		}
		return null;
	}

	private function has_option( $options, $id ) {
		foreach ( $options as $key => $value ) {
			if ( $key === $id && is_array( $value ) && isset( $value['type'] ) && 'box' !== $value['type'] ) {
				return true;
			}
			if ( is_array( $value ) ) {
				foreach ( [ 'options', 'popup-options', 'box-options' ] as $child ) {
					if ( isset( $value[ $child ] ) && is_array( $value[ $child ] ) && $this->has_option( $value[ $child ], $id ) ) {
						return true;
					}
				}
			}
		}
		return false;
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
		if ( ! preg_match( '#^/theme-api/v1/([a-z0-9_]+)/([a-z0-9_-]+)$#', $request->get_route(), $m ) ) {
			return $response;
		}
		$module = $this->module_for( $m[1] );
		if ( ! $module ) {
			return $response;
		}
		$action = str_replace( '_', '-', $m[2] );
		$body   = $response->get_data();
		if ( ! is_array( $body ) || empty( $body['success'] ) || ! isset( $body['data'] ) || ! is_array( $body['data'] ) ) {
			return $response;
		}
		$post_type = $module->post_type();

		if ( 'fetchmore' === $action ) {
			if ( isset( $body['data']['html'] ) && is_string( $body['data']['html'] ) ) {
				$context = $this->context_from_request( $request, $module );
				if ( false !== $context ) {
					$body['data']['html'] = $this->inject_items_html( $body['data']['html'], $module, $context );
				}
				$response->set_data( $body );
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
				if ( $request->get_param( 'hv_links_present' ) && ( current_user_can( $module->cap_edit() ) || current_user_can( 'manage_options' ) ) ) {
					$this->save_quick_links( $post_id, $context, $this->links_from_request( $request->get_param( 'hv_links' ) ) );
				}
				return $response;

			case 'get-info':
			case 'info':
				$links = $this->links_html( $post_id, $post_type, $context );
				if ( isset( $body['data']['info'] ) && is_string( $body['data']['info'] ) ) {
					$body['data']['info'] .= $links;
				}
				$body['data']['custom_links'] = $links;
				break;
		}
		$response->set_data( $body );
		return $response;
	}

	/**
	 * ID phần tử trong request: tham số trùng post type, hoặc slug module, hoặc 'id'; phải đúng post type.
	 */
	private function request_post_id( $request, $module ) {
		foreach ( array_unique( [ $module->post_type(), $module->slug(), 'id' ] ) as $param ) {
			$value = $request->get_param( $param );
			if ( is_scalar( $value ) && absint( $value ) ) {
				$post = get_post( absint( $value ) );
				if ( $post && $post->post_type === $module->post_type() ) {
					return (int) $post->ID;
				}
			}
		}
		return 0;
	}

	/**
	 * Chèn mục Link vào form sửa nhanh, ngay trên vùng thông báo + nút Lưu.
	 */
	private function insert_form_field( $form, $post_id, $module, $context = 0 ) {
		$field = $this->form_html( $post_id, $context );
		foreach ( array_unique( [ $module->post_type(), $module->slug() ] ) as $key ) {
			$pos = strpos( $form, '<div id="edit-' . $key . '-response"' );
			if ( false !== $pos ) {
				return substr( $form, 0, $pos ) . $field . substr( $form, $pos );
			}
		}
		$pos = strrpos( $form, '</form>' );
		return false === $pos ? $form . $field : substr( $form, 0, $pos ) . $field . substr( $form, $pos );
	}

	/* ------------------------------------------------------------------ *
	 * Vẽ trang
	 * ------------------------------------------------------------------ */

	/**
	 * Chèn hàng nút link vào cuối khối .<post_type>-info của từng phần tử trong HTML module.
	 * ID phần tử lấy từ class "<post_type>-<id>" gần nhất phía trước (chính phần tử JS dùng để thay info).
	 * Hook: hv_module_render (Module::render_page) và REST fetchmore.
	 */
	public function inject_items_html( $html, $module, $context = null ) {
		if ( ! is_string( $html ) || '' === $html || ! $module instanceof Module ) {
			return $html;
		}
		if ( null === $context ) {
			// Vẽ trang: ngữ cảnh từ URL. Module theo ngữ cảnh mà chưa chọn ngữ cảnh (0) thì chỉ có link xanh,
			// vì link đỏ của các module này chỉ lưu theo ngữ cảnh (không bao giờ ở post meta).
			$context = $this->context_from_globals( $module );
		}
		$pt = $module->post_type();
		if ( false === strpos( $html, $pt . '-info' ) ) {
			return $html;
		}
		$q = preg_quote( $pt, '#' );

		// Vị trí các class "<post_type>-<id>"
		$ids = [];
		if ( preg_match_all( '#class="[^"]*(?<![\w-])' . $q . '-(\d+)(?![\w-])[^"]*"#', $html, $mm, PREG_OFFSET_CAPTURE ) ) {
			foreach ( $mm[1] as $hit ) {
				$ids[] = [ $hit[1], (int) $hit[0] ];
			}
		}
		if ( ! $ids ) {
			return $html;
		}

		// Các thẻ mở <div class="... <post_type>-info ...">
		if ( ! preg_match_all( '#<div\b[^>]*\bclass="[^"]*(?<![\w-])' . $q . '-info(?![\w-])[^"]*"[^>]*>#', $html, $dm, PREG_OFFSET_CAPTURE ) ) {
			return $html;
		}
		$inserts = [];
		foreach ( $dm[0] as $open ) {
			$start = $open[1];
			$id    = 0;
			foreach ( $ids as $pair ) {
				if ( $pair[0] >= $start ) {
					break;
				}
				$id = $pair[1];
			}
			if ( ! $id || get_post_type( $id ) !== $pt ) {
				continue;
			}
			$close = $this->matching_div_close( $html, $start + strlen( $open[0] ) );
			if ( null !== $close ) {
				$inserts[ $close ] = $this->links_html( $id, $pt, (int) $context );
			}
		}
		krsort( $inserts );
		foreach ( $inserts as $pos => $links ) {
			$html = substr( $html, 0, $pos ) . $links . substr( $html, $pos );
		}
		return $html;
	}

	/** Vị trí thẻ </div> đóng khối div bắt đầu ngay trước $offset (đếm div lồng nhau). */
	private function matching_div_close( $html, $offset ) {
		$depth = 1;
		while ( preg_match( '#<div\b|</div\s*>#i', $html, $m, PREG_OFFSET_CAPTURE, $offset ) ) {
			$depth += ( '<' === $m[0][0][0] && '/' !== $m[0][0][1] ) ? 1 : -1;
			if ( 0 === $depth ) {
				return $m[0][1];
			}
			$offset = $m[0][1] + strlen( $m[0][0] );
		}
		return null;
	}
}
