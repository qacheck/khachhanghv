document.addEventListener('DOMContentLoaded', function(e){
	jQuery(function($){

		$('#edit-medias').on('show.bs.modal', function (event) {
			let $modal = $(this),
				$button = $(event.relatedTarget)
				,$body = $modal.find('.modal-body')
				,media = $button.data('media')
				,medias_title = $button.data('medias-title')
				;

			$('#edit-medias-label').text(medias_title);
			$button.prop('disabled', true);

			const url = buildGetUrl(API.root+"/v1/media/edit-form", {
				media:media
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

			$('#edit-medias-label').text('');
			$body.html('');
		});

		function get_media_info(media) {
			const url = buildGetUrl(API.root+"/v1/media/get-info", {
				media:media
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
				$('.media-'+media+' .media-web').html(response.data['web']);
				$('.media-'+media+' .media-fb').html(response.data['fb']);
				$('.media-'+media+' .media-last_date').html(response.data['last_date']);
				$('.media-'+media+' .media-end_date').html(response.data['end_date']);
				$('.media-'+media+' .media-links').html(response.data['links']);
				$('#edit-medias .btn-close').trigger('click');
			})
			.catch(error => {
				// Phân phối xử lý dựa trên mã lỗi HTTP
				HV.showError(error, function (msg) { console.log(msg); });
			});
		}

		$(document).on('submit', '#frm-edit-media', function(e){
			e.preventDefault();
			let $form = $(this)
				,formData = new FormData($form[0])
				,$button = $form.find('[type="submit"]')
				,$response = $('#edit-media-response')
				;
			$button.prop('disabled', true);
			$response.html('<p class="text-info">Đang xử lý...</p>');

			fetch(API.root+"/v1/media/update", {
				method: "POST",
				headers: {
					"X-WP-Nonce": API.nonce
				},
				body: formData
			})
			.then(HV.parseResponse)
			.then(response => {
				get_media_info(formData.get('media'));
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

		$(".media-sortable").each(function(){
			let $sortable = $(this);
			if($sortable.find('.media-item').length>1) {
				$sortable.sortable({
					zIndex: 1022,
					handle: '.media-thumbnail',
					placeholder: "col-lg-3 col-md-6 mb-4 bg-secondary",
					update: function( event, ui ) {
						let $list = $(event.target),
							$items = $list.find('.media-item'),
							ids = [];
						$.each($items, function(){
							ids.push($(this).data('id'));
						});

						fetch(API.root+"/v1/media/sort", {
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
				$media_items = $('.media-item-'+id);

			$media_items.each(function(item) {
				let $item = $(this),
					$btns = $item.find('.arrange-item'),
					$items_wrap = $item.closest('.items'),
					$items = $items_wrap.find('.media-item'),
					ids = [];

				$items.each(function(){
					ids.push($(this).data('id'));
				});

				$btns.prop('disabled', true);
				$btns.removeClass('btn-warning').addClass('btn-secondary');
				
				fetch(API.root+"/v1/media/arrange-item", {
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
					HV.showError(error, function (msg) { $this.text(msg); });
				})
				.finally(() => {
					$btns.prop('disabled', false);
					$btns.removeClass('btn-secondary').addClass('btn-warning');
				});
			});
		});
	});
});