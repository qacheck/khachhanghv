/**
 * Tab "ÁP DỤNG", "1".."5" trong form sửa nhanh của module View / nhóm (inc/modules/class-applied-contents.php).
 * Tab "ÁP DỤNG" là ô soạn thảo gốc của module (module tự dựng/gỡ TinyMCE); file này lo tab 1..5.
 *
 * Form do JS của từng module chèn vào modal, nên file này không gắn vào module nào:
 *  - Thấy bộ tab .hv-applied-field xuất hiện (MutationObserver) => dựng TinyMCE cho tab 1..5 nếu đang mở sẵn.
 *  - Mở tab 1..5 => dựng TinyMCE cho tab đó (lần đầu). Không dựng sẵn cả 5: TinyMCE trong khung ẩn dễ sai kích thước.
 *  - Đóng modal => gỡ các TinyMCE đã dựng (giống module gỡ ô "ÁP DỤNG").
 * Cấu hình TinyMCE lấy từ input cấu hình ô "ÁP DỤNG" của module (data-settings) để thanh công cụ giống hệt.
 * Lưu: textarea name="hv_applied[N]" nằm trong form, module gửi bằng FormData(form); TinyMCE tự ghi về textarea khi submit.
 */
(function ($) {
	'use strict';

	var editors = []; // id TinyMCE đã dựng

	function settingsOf($field) {
		var el = document.getElementById($field.attr('data-settings') || '');
		if (!el) {
			return null;
		}
		try {
			return JSON.parse(el.value);
		} catch (e) {
			return null;
		}
	}

	function initEditor(id, $field) {
		if (!id || editors.indexOf(id) !== -1 || !document.getElementById(id) || !window.wp || !wp.editor) {
			return;
		}
		var settings = settingsOf($field);
		if (!settings) {
			return;
		}
		wp.editor.initialize(id, settings);
		editors.push(id);
	}

	function removeEditors() {
		if (window.wp && wp.editor) {
			editors.forEach(function (id) {
				wp.editor.remove(id);
			});
		}
		editors = [];
	}

	function initField(field) {
		var $field = $(field);
		initEditor($field.find('.hv-applied-tabs .nav-link.active').attr('data-editor'), $field);
	}

	$(document).on('shown.bs.tab', '.hv-applied-tabs [data-editor]', function () {
		initEditor($(this).attr('data-editor'), $(this).closest('.hv-applied-field'));
	});

	$(document).on('hide.bs.modal', function (e) {
		if ($(e.target).find('.hv-applied-field').length) {
			removeEditors();
		}
	});

	$(function () {
		if (!window.MutationObserver) {
			return;
		}
		new MutationObserver(function (mutations) {
			var fields = [];
			mutations.forEach(function (m) {
				m.addedNodes.forEach(function (node) {
					if (node.nodeType !== 1) {
						return;
					}
					if (node.matches('.hv-applied-field')) {
						fields.push(node);
					} else {
						fields = fields.concat(Array.prototype.slice.call(node.querySelectorAll('.hv-applied-field')));
					}
				});
			});
			if (fields.length) {
				// Form mới thay form cũ mà modal không đóng: gỡ TinyMCE cũ trước khi dựng lại
				removeEditors();
				fields.forEach(initField);
			}
		}).observe(document.body, { childList: true, subtree: true });
	});
})(jQuery);
