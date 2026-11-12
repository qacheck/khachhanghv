<?php
namespace HomeViet\Modules;

/**
 * Phần dùng chung của các thành phần "bọc" phần tử của MỌI module bằng hook (Decorator):
 * Custom_Links (link tùy ý) và Applied_Contents (nút nội dung áp dụng 1..5).
 *
 *  - Tra module theo slug / post type.
 *  - Ngữ cảnh: module theo ngữ cảnh (cấu hình 'sub_term_global', hoặc 'links_context' khi module lưu dữ liệu theo
 *    ngữ cảnh mà không khai báo 'sub_term_global', vd cprovince) lưu dữ liệu sửa nhanh riêng cho từng term ngữ cảnh.
 *    Khi vẽ trang lấy term từ biến toàn cục (inc/class-setup.php), khi gọi REST lấy từ tham số trùng tên biến bỏ
 *    tiền tố "current_" (vd client, abi_type) - đúng tham số JS của module đang gửi.
 *  - ID phần tử trong request REST; vị trí thẻ </div> đóng 1 khối khi chèn HTML.
 */
trait Item_Decorator {

	/** Biến ngữ cảnh => taxonomy (giống inc/class-setup.php), để kiểm tra term ngữ cảnh gửi qua REST. */
	protected static function context_taxonomies() {
		return [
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
	}

	/* ------------------------------------------------------------------ *
	 * Tra module
	 * ------------------------------------------------------------------ */

	/** Module theo slug hoặc post type (vd route /document/... của module documents). */
	protected function module_for( $key ) {
		$registry = Registry::instance();
		if ( $module = $registry->get( $key ) ) {
			return $module;
		}
		return $this->module_for_post_type( $key );
	}

	protected function module_for_post_type( $post_type ) {
		foreach ( Registry::instance()->all() as $module ) {
			if ( $module->post_type() === $post_type ) {
				return $module;
			}
		}
		return null;
	}

	/**
	 * Route REST của module: /theme-api/v1/<module>/<action> => [ module, action (gạch dưới đổi thành gạch ngang) ].
	 *
	 * @return array{0:Module,1:string}|null
	 */
	protected function module_route( $request ) {
		if ( ! preg_match( '#^/theme-api/v1/([a-z0-9_]+)/([a-z0-9_-]+)$#', $request->get_route(), $m ) ) {
			return null;
		}
		$module = $this->module_for( $m[1] );
		return $module ? [ $module, str_replace( '_', '-', $m[2] ) ] : null;
	}

	/* ------------------------------------------------------------------ *
	 * Ngữ cảnh
	 * ------------------------------------------------------------------ */

	/** Biến ngữ cảnh của module: cấu hình 'links_context', mặc định = 'sub_term_global'. '' = không theo ngữ cảnh. */
	protected function context_global( $module ) {
		$global = (string) $module->arg( 'links_context', $module->arg( 'sub_term_global', '' ) );
		return isset( self::context_taxonomies()[ $global ] ) ? $global : '';
	}

	/** Term ngữ cảnh khi vẽ trang (biến toàn cục do inc/class-setup.php gán từ URL). 0 = không có. */
	protected function context_from_globals( $module ) {
		$global = $this->context_global( $module );
		if ( ! $global ) {
			return 0;
		}
		$term = $GLOBALS[ $global ] ?? null;
		return ( $term instanceof \WP_Term && $term->taxonomy === self::context_taxonomies()[ $global ] ) ? (int) $term->term_id : 0;
	}

	/**
	 * Term ngữ cảnh trong request REST: tham số tên = biến bỏ "current_" (vd client), phải đúng taxonomy.
	 *
	 * @return int|false 0 = module không theo ngữ cảnh; false = theo ngữ cảnh nhưng thiếu/sai term (bỏ qua)
	 */
	protected function context_from_request( $request, $module ) {
		$global = $this->context_global( $module );
		if ( ! $global ) {
			return 0;
		}
		$value = $request->get_param( substr( $global, strlen( 'current_' ) ) );
		$term  = is_scalar( $value ) && absint( $value ) ? get_term( absint( $value ), self::context_taxonomies()[ $global ] ) : null;
		return ( $term instanceof \WP_Term ) ? (int) $term->term_id : false;
	}

	/* ------------------------------------------------------------------ *
	 * Phần tử
	 * ------------------------------------------------------------------ */

	/**
	 * ID phần tử trong request: tham số trùng post type, hoặc slug module, hoặc 'id'; phải đúng post type.
	 */
	protected function request_post_id( $request, $module ) {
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

	/** Vị trí thẻ </div> đóng khối div bắt đầu ngay trước $offset (đếm div lồng nhau). */
	protected function matching_div_close( $html, $offset ) {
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

	/**
	 * Vị trí các class "<post_type>-<id>" trong HTML: [ [ offset, id ], ... ] theo thứ tự.
	 * Dùng để biết 1 khối con thuộc phần tử nào (class gần nhất phía trước).
	 */
	protected function item_id_offsets( $html, $post_type ) {
		$ids = [];
		$q   = preg_quote( $post_type, '#' );
		if ( preg_match_all( '#class="[^"]*(?<![\w-])' . $q . '-(\d+)(?![\w-])[^"]*"#', $html, $mm, PREG_OFFSET_CAPTURE ) ) {
			foreach ( $mm[1] as $hit ) {
				$ids[] = [ $hit[1], (int) $hit[0] ];
			}
		}
		return $ids;
	}

	/** ID phần tử chứa vị trí $offset (class "<post_type>-<id>" gần nhất phía trước), 0 nếu không có. */
	protected function item_id_before( $ids, $offset ) {
		$id = 0;
		foreach ( $ids as $pair ) {
			if ( $pair[0] >= $offset ) {
				break;
			}
			$id = $pair[1];
		}
		return $id;
	}
}
