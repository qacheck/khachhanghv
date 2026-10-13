/**
 * JS dùng chung cho mọi module kiểu thẻ (Card_Module).
 *
 * Thay cho các file static/js/scripts.js trước đây (mỗi module 1 bản chép ~490 dòng, chỉ khác tên).
 * PHP gọi HVCardModule('<slug>') cho module đang hiển thị (Card_Module::enqueue_assets).
 * Tên class / id / route trong HTML giữ nguyên quy ước cũ: .<slug>-item, #edit-<slug>s, /v1/<slug>/...
 *
 * Phụ thuộc: jQuery, jquery-ui-sortable, Bootstrap 5 (bootstrap.bundle), wp.editor, wp.media,
 * biến toàn cục API {root, nonce} và hàm buildGetUrl() (assets/js/main.js).
 */
(function (window, document) {
	'use strict';

	/**
	 * Gọi REST API của theme và chuẩn hóa lỗi.
	 * Lỗi được ném ra với .status (HTTP) và .code (mã WP_Error) để nơi gọi hiển thị phù hợp.
	 */
	function api(method, path, body) {
		var options = {
			method: method,
			headers: { 'X-WP-Nonce': window.API.nonce }
		};
		if (body instanceof FormData) {
			options.body = body;
		} else if (body !== undefined) {
			options.headers['Content-Type'] = 'application/json';
			options.body = JSON.stringify(body);
		} else {
			options.headers['Content-Type'] = 'application/json';
		}

		// path: đường dẫn sau API.root, hoặc URL đầy đủ (từ buildGetUrl)
		var url = /^https?:\/\//.test(path) ? path : window.API.root + path;
		return fetch(url, options).then(function (response) {
			if (!response.ok) {
				return response.json().then(function (errBody) {
					var error = new Error(errBody.message || ('Lỗi HTTP: ' + response.status));
					error.status = response.status;
					error.code = errBody.code;
					throw error;
				});
			}
			return response.json();
		});
	}

	/** Câu thông báo lỗi tiếng Việt theo mã HTTP (giống các bản cũ). */
	function errorMessage(error) {
		if (error.status === 401) {
			return 'Hết phiên đăng nhập. Vui lòng đăng nhập lại!';
		} else if (error.status === 403) {
			return 'Từ chối truy cập [' + error.code + ']: Bạn không có quyền.';
		} else if (error.status === 404) {
			return 'Tham số không tồn tại hoặc đã bị xóa!';
		} else if (!error.status) {
			return 'Không thể kết nối tới máy chủ. Vui lòng kiểm tra đường truyền.';
		}
		return error.message;
	}

	window.HVCardModule = function (slug) {
		document.addEventListener('DOMContentLoaded', function () {
			jQuery(function ($) {
				var base = '/v1/' + slug + '/',
					modalId = '#edit-' + slug + 's',
					editorId = slug + '_content';

				/* ---------- Modal sửa nhanh: tải form khi mở ---------- */
				$(modalId).on('show.bs.modal', function (event) {
					var $modal = $(this),
						$button = $(event.relatedTarget),
						$body = $modal.find('.modal-body'),
						id = $button.data(slug);

					$(modalId + '-label').text($button.attr('data-' + slug + 's-title') || '');
					$body.html('Đang tải...');
					$button.prop('disabled', true);

					var params = {};
					params[slug] = id;

					api('GET', buildGetUrl(window.API.root + base + 'edit-form', params))
						.then(function (response) {
							$body.html(response.data.form);
							// Khởi tạo lại TinyMCE cho ô nội dung
							wp.editor.initialize(editorId, JSON.parse($('#' + slug + '_content_settings').val()));
						})
						.catch(function (error) {
							$body.html(errorMessage(error));
						})
						.finally(function () {
							$button.prop('disabled', false);
						});
				}).on('hidden.bs.modal', function () {
					$(modalId + '-label').text('');
					wp.editor.remove(editorId);
					$(this).find('.modal-body').html('');
				});

				/* ---------- Cập nhật lại 1 thẻ sau khi lưu ---------- */
				function refreshItem(id) {
					var params = {};
					params[slug] = id;

					api('GET', buildGetUrl(window.API.root + base + 'get-info', params))
						.then(function (response) {
							var $card = $('.' + slug + '-' + id);
							$.each(response.data, function (key, html) {
								if (key === 'content') {
									$card.find('.' + slug + '-content').html(html);
								} else if (key === 'info') {
									$card.find('.' + slug + '-info').html(html);
								} else if (key === 'zalo') {
									$card.find('.zalo-link').html(html);
								} else {
									$card.find('.' + slug + '-' + key).html(html); // proc1..procN
								}
							});

							// Nội dung mới vừa vào DOM => khởi tạo popover cho nó
							$card.find('.' + slug + '-content [data-bs-toggle="popover"]').each(function () {
								new bootstrap.Popover(this, { html: true, sanitize: false });
							});

							$(modalId + ' .btn-close').trigger('click');
						})
						.catch(function (error) {
							console.log(errorMessage(error));
						});
				}

				/* ---------- Lưu form sửa nhanh ---------- */
				$(document).on('submit', '#frm-edit-' + slug, function (e) {
					e.preventDefault();
					var $form = $(this),
						formData = new FormData($form[0]),
						$button = $form.find('[type="submit"]'),
						$response = $('#edit-' + slug + '-response');

					$button.prop('disabled', true);
					$response.html('<p class="text-info">Đang xử lý...</p>');

					api('POST', base + 'update', formData)
						.then(function (response) {
							refreshItem(formData.get(slug));
							$response.html(response.data.msg);
						})
						.catch(function (error) {
							$response.html('<p class="text-danger">' + errorMessage(error) + '</p>');
						})
						.finally(function () {
							$button.prop('disabled', false);
						});
				});

				/**
				 * Nút bật/tắt trạng thái (ẩn/hiện, loại bỏ/sử dụng).
				 * @param {string} selector    nút
				 * @param {string} route       toggle-hide | toggle
				 * @param {string} cssClass    class trên thẻ thể hiện trạng thái
				 * @param {boolean} classOnPlus status 1 => thêm class (true) hay bỏ class (false)
				 * @param {Function} confirmText (đang có class?) => câu hỏi xác nhận
				 * @param {Array} tips         [tooltip khi có class, tooltip khi không có class]
				 */
				function bindToggle(selector, route, cssClass, classOnPlus, confirmText, tips) {
					$(selector).on('click', function () {
						var $this = $(this),
							id = $this.data(slug),
							title = $this.attr('data-' + slug + '-title'),
							$item = $this.closest('.' + slug + '-item');

						if (!confirm(confirmText($item.hasClass(cssClass)) + title + '" ?')) {
							return;
						}

						var body = {};
						body[slug] = id;
						$this.prop('disabled', true);

						api('POST', base + route, body)
							.then(function (response) {
								var tooltip = bootstrap.Tooltip.getOrCreateInstance($this.get(0)),
									status = response.data.status,
									add = (status === 1) === classOnPlus;
								if (status !== 1 && status !== -1) {
									return;
								}
								$item.toggleClass(cssClass, add);
								tooltip.setContent({ '.tooltip-inner': add ? tips[0] : tips[1] });
							})
							.catch(function (error) {
								console.log(errorMessage(error));
								alert(error.message);
							})
							.finally(function () {
								$this.prop('disabled', false);
							});
					});
				}

				// Ẩn/hiện: status -1 = vừa hiện => thêm "active"
				bindToggle('.' + slug + '-hide', 'toggle-hide', 'active', false,
					function (has) { return has ? 'Ẩn "' : 'Hiện "'; }, ['Ẩn', 'Hiện']);

				// Loại bỏ/sử dụng: status 1 = vừa loại bỏ => thêm "removed"
				bindToggle('.' + slug + '-toggle', 'toggle', 'removed', true,
					function (has) { return has ? 'Sử dụng "' : 'Loại bỏ "'; }, ['Sử dụng', 'Loại bỏ']);

				/* ---------- Kéo-thả sắp xếp trong 1 nhóm ---------- */
				$('.' + slug + '-sortable').each(function () {
					var $sortable = $(this);
					if ($sortable.find('.' + slug + '-item').length < 2) {
						return;
					}
					$sortable.sortable({
						zIndex: 1022,
						handle: '.' + slug + '-thumbnail',
						placeholder: 'col-lg-3 col-md-6 mb-4 bg-secondary',
						update: function (event) {
							var ids = $(event.target).find('.' + slug + '-item').map(function () {
								return $(this).data('id');
							}).get();

							api('POST', base + 'sort', { ids: ids }).catch(function (error) {
								console.log(errorMessage(error));
							});
						}
					});
				});

				/* ---------- Đẩy lên đầu / xuống cuối ---------- */
				$(document).on('click', '.' + slug + '-item .arrange-item', function () {
					var $button = $(this),
						id = $button.data('id'),
						direction = $button.data('direction');

					$('.' + slug + '-item-' + id).each(function () {
						var $item = $(this),
							$btns = $item.find('.arrange-item'),
							$wrap = $item.closest('.items'),
							ids = $wrap.find('.' + slug + '-item').map(function () {
								return $(this).data('id');
							}).get();

						$btns.prop('disabled', true).removeClass('btn-warning').addClass('btn-secondary');

						api('POST', base + 'arrange-item', { id: id, ids: ids, direction: direction })
							.then(function (response) {
								if (!response.success) {
									return;
								}
								if (direction === 'start') {
									$item.prependTo($wrap);
								} else if (direction === 'end') {
									$item.appendTo($wrap);
								}
							})
							.catch(function (error) {
								// Bản cũ gọi $this.text(...) với biến không tồn tại => lỗi JS. Nay chỉ báo ra console.
								console.log(errorMessage(error));
							})
							.finally(function () {
								$btns.prop('disabled', false).removeClass('btn-secondary').addClass('btn-warning');
							});
					});
				});

				/* ---------- Chọn file từ thư viện Media trong form sửa nhanh ---------- */
				$(document).on('click', '.' + slug + '_file_upload_button', function (e) {
					e.preventDefault();
					var $wrap = $(this).closest('.' + slug + '-file-upload-wrap'),
						$input = $wrap.find('.' + slug + '_file'),
						$preview = $wrap.find('.file_preview'),
						attachmentId = $input.val(),
						frame = wp.media({
							title: 'Chọn hoặc upload file',
							button: { text: 'Chọn file' },
							multiple: false
						});

					frame.on('open', function () {
						if (attachmentId) {
							var attachment = wp.media.attachment(attachmentId);
							attachment.fetch();
							frame.state().get('selection').reset([attachment]);
						}
					});

					frame.on('select', function () {
						var attachment = frame.state().get('selection').first().toJSON();
						$input.val(attachment.id);
						$preview.find('.filename').text(attachment.filename);
						$preview.find('.fileremove').removeClass('hide');
					});

					frame.open();
				});

				$(document).on('click', '.' + slug + '-file-upload-wrap .fileremove', function (e) {
					e.preventDefault();
					var $wrap = $(this).closest('.' + slug + '-file-upload-wrap');
					$wrap.find('.' + slug + '_file').val('');
					$wrap.find('.file_preview .filename').text('');
					$wrap.find('.file_preview .fileremove').addClass('hide');
				});
			});
		});
	};
})(window, document);
