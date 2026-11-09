document.addEventListener('DOMContentLoaded', function(e){
	jQuery(function($){

		$('#edit-__SLUG__s').on('show.bs.modal', function (event) {
			let $modal = $(this),
				$button = $(event.relatedTarget)
				,$body = $modal.find('.modal-body')
				,__SLUG__ = $button.data('__SLUG__')
				,__SLUG__s_title = $button.data('__SLUG__s-title')
				;

			$('#edit-__SLUG__s-label').text(__SLUG__s_title);
			$button.prop('disabled', true);

			const url = buildGetUrl(API.root+"/v1/__SLUG__/edit-form", {
				__SLUG__:__SLUG__
			});

			fetch(url, {
				method: "GET",
				headers: {
					"Content-Type": "application/json",
					"X-WP-Nonce": API.nonce // gửi theo để trong php có thông tin wp user đang đăng nhập
				}
			})
			.then(HV.parseResponse)
			.then(response => {
				$body.html(response.data.form);
			})
			.catch(error => {
				// Phân phối xử lý dựa trên mã lỗi HTTP
				HV.showError(error, function (msg) { $body.html(msg); });
			})
			.finally(() => {
				$button.prop('disabled', false);
			});
		}).on('hidden.bs.modal', function (e) {
			let $modal = $(this),
				$body = $modal.find('.modal-body');

			$('#edit-__SLUG__s-label').text('');
			$body.html('');
		});

		function get___SLUG___info(__SLUG__) {
			const url = buildGetUrl(API.root+"/v1/__SLUG__/get-info", {
				__SLUG__:__SLUG__
			});

			fetch(url, {
				method: "GET",
				headers: {
					"Content-Type": "application/json",
					"X-WP-Nonce": API.nonce // gửi theo để trong php có thông tin wp user đang đăng nhập
				}
			})
			.then(HV.parseResponse)
			.then(response => {
				$('.__SLUG__-'+__SLUG__+' .__SLUG__-web').html(response.data['web']);
				$('.__SLUG__-'+__SLUG__+' .__SLUG__-fb').html(response.data['fb']);
				$('.__SLUG__-'+__SLUG__+' .__SLUG__-last_date').html(response.data['last_date']);
				$('.__SLUG__-'+__SLUG__+' .__SLUG__-end_date').html(response.data['end_date']);
				$('.__SLUG__-'+__SLUG__+' .__SLUG__-links').html(response.data['links']);
				// Nút link tùy ý (inc/modules/class-custom-links.php): get-info của nhóm không có 'info' nên thay riêng
				$('.__SLUG__-'+__SLUG__+' .__SLUG__-custom-links').replaceWith(response.data['custom_links']);
				$('#edit-__SLUG__s .btn-close').trigger('click');
			})
			.catch(error => {
				// Phân phối xử lý dựa trên mã lỗi HTTP
				HV.showError(error, function (msg) { console.log(msg); });
			});
		}

		$(document).on('submit', '#frm-edit-__SLUG__', function(e){
			e.preventDefault();
			let $form = $(this)
				,formData = new FormData($form[0])
				,$button = $form.find('[type="submit"]')
				,$response = $('#edit-__SLUG__-response')
				;
			$button.prop('disabled', true);
			$response.html('<p class="text-info">Đang xử lý...</p>');

			fetch(API.root+"/v1/__SLUG__/update", {
				method: "POST",
				headers: {
					"X-WP-Nonce": API.nonce
				},
				body: formData
			})
			.then(HV.parseResponse)
			.then(response => {
				get___SLUG___info(formData.get('__SLUG__'));
				$response.html(response.data.msg);
			})
			.catch(error => {
				// Phân phối xử lý dựa trên mã lỗi HTTP
				HV.showError(error, function (msg) { $response.html('<p class="text-danger">' + msg + '</p>'); });
			})
			.finally(()=>{
				$button.prop('disabled', false);
			});
		});

		$(".__SLUG__-sortable").each(function(){
			let $sortable = $(this);
			if($sortable.find('.__SLUG__-item').length>1) {
				$sortable.sortable({
					zIndex: 1022,
					handle: '.__SLUG__-thumbnail',
					placeholder: "col-lg-3 col-md-6 mb-4 bg-secondary",
					update: function( event, ui ) {
						let $list = $(event.target),
							$items = $list.find('.__SLUG__-item'),
							ids = [];
						$.each($items, function(){
							ids.push($(this).data('id'));
						});

						fetch(API.root+"/v1/__SLUG__/sort", {
							method: "POST",
							headers: {
								"Content-Type": "application/json",
								"X-WP-Nonce": API.nonce
							},
							body: JSON.stringify({
								ids:ids
							})
						})
						.then(HV.parseResponse)
						.then(response => {
							//console.log(response);
						})
						.catch(error => {
							HV.showError(error, function (msg) { console.log(msg); });
						});
					}
				});
			}
		});

		$(document).on('click', '.arrange-item', function(e){
			let $button = $(this),
				id = $button.data('id'),
				direction = $button.data('direction'),
				$__SLUG___items = $('.__SLUG__-item-'+id);

			$__SLUG___items.each(function(item) {
				let $item = $(this),
					$btns = $item.find('.arrange-item'),
					$items_wrap = $item.closest('.items'),
					$items = $items_wrap.find('.__SLUG__-item'),
					ids = [];

				$items.each(function(){
					ids.push($(this).data('id'));
				});

				$btns.prop('disabled', true);
				$btns.removeClass('btn-warning').addClass('btn-secondary');
				
				fetch(API.root+"/v1/__SLUG__/arrange-item", {
					method: "POST",
					headers: {
						"Content-Type": "application/json",
						"X-WP-Nonce": API.nonce
					},
					body: JSON.stringify({
						id:id,
						ids:ids,
						direction:direction
					})
				})
				.then(HV.parseResponse)
				.then(response => {
					if(response.success) {
						//console.log(response.data.ids);
						if(direction=='start') {
							$item.prependTo($items_wrap);
						} else if (direction=='end') {
							$item.appendTo($items_wrap);
						}
					}
				})
				.catch(error => {
					// Phân phối xử lý dựa trên mã lỗi HTTP
					HV.showError(error, function (msg) { alert(msg); });
				})
				.finally(() => {
					$btns.prop('disabled', false);
					$btns.removeClass('btn-secondary').addClass('btn-warning');
				});
			});
		});
	});
});