<?php
/**
 * Nhóm module "MÁY 01" .. "MÁY 18" (slug may01 .. may18) - kiểu lưới thẻ, cấu hình giống "Bộ sưu tập" (collection).
 * File này trả về MẢNG 18 Card_Module (Registry nhận cả 1 module lẫn mảng module).
 * Danh sách máy, post type, option admin, menu admin: inc/class-machines.php.
 * Trang dùng page template "may01.php" .. "may18.php" (khai báo ảo trong Registry).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return \HomeViet\Machines::modules();
