/**
 * Mục "Link" tùy ý trong form sửa nhanh của mọi module (HTML do inc/modules/class-custom-links.php chèn vào form).
 * Dùng event delegation vì form được tải bằng REST sau khi mở modal.
 */
(function () {
	'use strict';

	document.addEventListener('click', function (e) {
		var add = e.target.closest('.hv-link-add');
		if (add) {
			e.preventDefault();
			var field = add.closest('.hv-links-field'),
				rows = field.querySelector('.hv-link-rows'),
				tpl = field.querySelector('template.hv-link-template'),
				limit = parseInt(add.getAttribute('data-limit'), 10) || 0;
			if (limit && rows.querySelectorAll('.hv-link-row').length >= limit) {
				return;
			}
			rows.appendChild(tpl.content.cloneNode(true));
			var inputs = rows.querySelectorAll('.hv-link-row:last-child input');
			if (inputs.length) {
				inputs[0].focus();
			}
			return;
		}

		var remove = e.target.closest('.hv-link-remove');
		if (remove) {
			e.preventDefault();
			remove.closest('.hv-link-row').remove();
		}
	});
})();
