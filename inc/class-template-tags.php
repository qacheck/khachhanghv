<?php
namespace HomeViet;

final class Template_Tags {

	/**
	 * @param \WP_Term|null|false $sub_term  Mục con hiển thị trên tiêu đề (null: chỉ tên trang).
	 * @param callable|null       $render_cb Hàm in nội dung. null => the_content() như trước;
	 *                                        module (inc/modules) truyền hàm tự vẽ khi trang không có shortcode.
	 */
	public static function manage_page_content($sub_term = null, $render_cb = null) {
		$queried = get_queried_object();
		?>
		<div id="client-heading-sticky-sentinel"></div>

		<div id="client-heading" class="client-heading text-center text-yellow m-0 position-sticky">
			<div class="container-fluid">
				<div class="d-flex <?php echo (wp_is_mobile())?'justify-content-center':'justify-content-between'; ?> align-items-center flex-wrap gap-1">
					<?php
					if($sub_term) {
					?>
					<div class="client-name text-uppercase d-flex align-items-center text-start gap-1 overflow-x-auto">
						<div class="flex-shrink-0"><?=esc_html($queried->post_title)?></div>
						<div class="flex-shrink-0 d-flex align-items-center"><span class="dashicons dashicons-arrow-right-alt2"></span></div>
						<div class="flex-shrink-0"><?=esc_html($sub_term->name)?></div>
						<?php if($sub_term->description!='') { ?>
						<div class="flex-shrink-0 fs-6">( <?=esc_html($sub_term->description)?> )</div>
						<?php } ?>
					</div>
					<?php
					} elseif ($sub_term===null) {
					?>
					<div class="client-name text-uppercase text-start">
						<div><?=esc_html($queried->post_title)?></div>
					</div>
					<?php
					}
					?>
					<?php self::search_box(); ?>
					<?php self::ancho(); ?>
				</div>
			</div> <!-- container-fluid -->
		</div> <!-- client-heading -->
		<div id="site-content">
			<?php if ( is_callable( $render_cb ) ) { call_user_func( $render_cb ); } else { the_content(); } ?>
		</div>
		<?php
	}

	public static function permission_note() {
		$queried = get_queried_object();
		if(has_role('administrator')) {
			$permission_note = get_post_meta( $queried->ID, '_permission_note', true );
			?>
			<div class="d-flex justify-content-center align-items-center flex-wrap mt-5 position-relative">
				<div id="permission_note" class="permission_note <?php echo (empty($permission_note))?'empty-note':''; ?>">
					<div class="permission_note_value"><?php echo wp_get_the_content( $permission_note ); ?></div>
					<div class="holder">Ghi chú quyền sử dụng</div>		
				</div>
				<a href="#permission_note_edit_modal" class="permission-note-edit-modal d-block ms-2 position-absolute left-50" data-bs-toggle="modal" data-object-type="post" data-object-id="<?=$queried->ID?>"><span class="dashicons dashicons-edit-large"></span></a>
			</div>
			<?php
		}
	}

	public static function search_box() {
		?>
		<div id="searchBox" class="d-none d-lg-block">
			<div class="input-group">
				<input id="searchInput" class="form-control border-warning bg-transparent text-white" type="text" placeholder="Tìm...">
				<button type="button" id="btnPrev" class="btn btn-outline-warning dashicons-before dashicons-arrow-left-alt2">
				</button>
				<button type="button" id="btnNext" class="btn btn-outline-warning dashicons-before dashicons-arrow-right-alt2">
				</button>
				<button type="button" id="count" class="btn btn-outline-warning">0/0</button>
			</div>
		</div>
		<?php
	}

	public static function ancho_fixed() {
		?>
		<div id="ancho-fixed" class="d-none d-lg-block position-fixed">
			<?php /* Ô lọc mục lục: JS ẩn đi khi danh sách rỗng (trang không có .accordion-header). Lọc không dấu, xem main.js. */ ?>
			<div id="ancho-search-fixed-wrap" class="px-3 pb-2">
				<input type="search" id="ancho-search-fixed" class="form-control form-control-sm" placeholder="<?php esc_attr_e( 'Lọc mục...', 'khhv' ); ?>" autocomplete="off" aria-controls="ancho-list-fixed" aria-label="<?php esc_attr_e( 'Lọc mục lục', 'khhv' ); ?>">
			</div>
			<ul id="ancho-list-fixed" class="list-unstyled m-0 p-0"></ul>
			<div id="ancho-fixed-empty" class="px-3 py-2 text-white-50 d-none"><?php esc_html_e( 'Không có mục phù hợp', 'khhv' ); ?></div>
		</div>
		<?php /* Nút thu/mở cột trái. Đặt ngoài #ancho-fixed vì cột có overflow, nút nằm trong sẽ bị cắt khi cột trượt sang trái. */ ?>
		<button class="toggle-ancho d-none d-lg-block position-fixed" type="button" aria-controls="ancho-fixed" aria-expanded="true" title="<?php esc_attr_e( 'Thu gọn / mở rộng mục lục', 'khhv' ); ?>">
			<span class="dashicons dashicons-arrow-left-alt2"></span>
			<span class="dashicons dashicons-arrow-right-alt2"></span>
		</button>
		<?php
	}

	public static function ancho() {
		?>
		<div id="ancho" class="d-lg-none mb-2">
			<div class="dropdown">
				<button class="btn btn-primary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">Nhảy tới mục</button>
				<div class="dropdown-menu">
					<div class="my-2 px-3"><input type="text" id="ancho-search" class="form-control"></div>
					<ul id="ancho-list" class="list-unstyled m-0 p-0 dropdown-menu-scrollable"></ul>
				</div>
			</div>
		</div>
		<?php
	}

	public static function edit_users_can($caps, $page=0) {
		if(current_user_can('edit_users')) {
			krsort($caps);
			$select2_caps = [];
			foreach ($caps as $key => $value) {
				$select2_caps[] = [
					'id' => $key,
					'text' => $value
				];
			}
			?>
			<div class="edit-users-can mt-3">
				<div class="container text-center">
					<div class="d-flex justify-content-center align-items-center flex-wrap">
						<div id="users-can-selected" class="d-flex flex-wrap">
						<?php
						$manager = get_users(['role'=>'manager', 'capability__in'=>array_keys($caps)]);
						$user_can_ids = [];
						if($manager) {
							foreach ($manager as $user) {
								$user_can_ids[] = $user->ID;
								?>
								<div class="user-can-item m-1 text-bg-primary d-flex align-items-stretch">
									<div class="uname py-1 px-3 border-end border-dark">
										<?php
										echo esc_html( $user->display_name );
										foreach ($caps as $cap => $title) {
											if($user->has_cap($cap)) {
												echo esc_attr(' ('.$title.')');
												break;
											}
										}
										?>
									</div>
									<div class="remove-wrap">
										<a href="javascript:;" class="remove-user-cap text-danger d-flex justify-content-center align-items-center h-100 px-2" data-id="<?=$user->ID?>" data-cap="<?php
										foreach ($caps as $cap => $title) {
											if($user->has_cap($cap)) {
												echo esc_attr($cap);
												break;
											}
										}
										?>"><span class="dashicons dashicons-no"></span></a>
									</div>
								</div>
								<?php
							}
						}
						?>
						</div>
						<div id="users-can-selection">
							<div class="user-can-item m-1 text-bg-primary d-flex align-items-stretch d-none">
								<div class="uname py-1 px-3 border-end border-dark"></div>
								<div class="remove-wrap">
									<a href="javascript:;" class="remove-user-cap text-danger d-flex justify-content-center align-items-center h-100 px-2" data-id="" data-cap=""><span class="dashicons dashicons-no"></span></a>
								</div>
							</div>
							<a href="#users_can_edit_modal" id="users_can_edit_modal_button" class="m-1 btn btn-sm btn-primary rounded-0" data-caps="<?=esc_attr(json_encode($select2_caps))?>" data-users="<?=esc_attr(json_encode($user_can_ids))?>" data-bs-toggle="modal" title="Thêm người dùng"><span class="dashicons dashicons-admin-users"></span></a>
						</div>
					</div>
				</div>
			</div>
			<?php
		}
	}

	public static function require_capability_message() {
		?>
		<div class="container py-5">
			<div class="d-flex justify-content-center">
				<div class="alert alert-danger" role="alert">Chưa được cấp quyền quản lý</div>
			</div>
		</div>
		<?php
	}
}