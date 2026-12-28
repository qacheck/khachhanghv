/**
 * Helper gọi REST API dùng chung cho JS của mọi module (nạp ở <head> trên mọi trang).
 *
 * Trước đây mỗi lần gọi fetch() trong ~58 file JS đều chép lại ~12 dòng kiểm tra response.ok
 * và ~12 dòng xử lý lỗi theo mã HTTP. Nay gom về đây:
 *
 *   fetch(url, options)
 *     .then(HV.parseResponse)                     // lỗi HTTP => ném Error có .status, .code
 *     .then(response => { ... })
 *     .catch(error => {
 *       HV.showError(error, function (msg) { $body.html(msg); });
 *     });
 */
(function (window) {
	'use strict';

	var HV = window.HV = window.HV || {};

	/**
	 * Đọc JSON từ phản hồi fetch(). Nếu HTTP lỗi (4xx/5xx) thì ném Error kèm
	 * .status (mã HTTP) và .code (mã WP_Error) để .catch() phân loại.
	 */
	HV.parseResponse = function (response) {
		if (!response.ok) {
			return response.json().then(function (errBody) {
				var error = new Error(errBody.message || ('Lỗi HTTP: ' + response.status));
				error.status = response.status;
				error.code = errBody.code;
				throw error;
			});
		}
		return response.json();
	};

	/**
	 * Câu thông báo tiếng Việt cho lỗi; null nếu không thuộc các trường hợp có thông báo riêng.
	 * @param {Error} error
	 * @param {boolean} rawNetwork true: lỗi mạng (không có mã HTTP) dùng nguyên error.message
	 */
	HV.errorText = function (error, rawNetwork) {
		if (error.status === 401) {
			return 'Hết phiên đăng nhập. Vui lòng đăng nhập lại!';
		} else if (error.status === 403) {
			return 'Từ chối truy cập [' + error.code + ']: Bạn không có quyền.';
		} else if (error.status === 404) {
			return 'Tham số không tồn tại hoặc đã bị xóa!';
		} else if (error.code === 'rest_save_busy') {
			return error.message; // chờ người khác lưu quá lâu (inc/modules/class-write-lock.php)
		} else if (!error.status) {
			// Không có mã HTTP: thường là rớt mạng hoặc bị chặn CORS
			return rawNetwork ? error.message : 'Không thể kết nối tới máy chủ. Vui lòng kiểm tra đường truyền.';
		}
		return null;
	};

	/**
	 * Gọi show(câu thông báo) nếu lỗi có thông báo tương ứng (xem HV.errorText).
	 */
	HV.showError = function (error, show, rawNetwork) {
		var text = HV.errorText(error, rawNetwork);
		if (text !== null) {
			show(text);
		}
	};
})(window);
