document.addEventListener('DOMContentLoaded', function(e){
	const chunkSize = 2* 1024 * 1024; // 2MB

	jQuery(function($){
		
		$('#__SLUG__-data').on('show.bs.modal', function (event) {
			let $modal = $(this),
				$button = $(event.relatedTarget)
				,$body = $modal.find('.modal-body')
				,__SLUG__ = $button.data('__SLUG__')
				,__SLUG___title = $button.data('__SLUG__-title')
				;

			$('#__SLUG__-data-label').text(__SLUG___title);
			$button.prop('disabled', true);

			const url = buildGetUrl(API.root+"/v1/__SLUG__/data", {
				id: __SLUG__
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
				$body.html(response.data.html);
			})
			.catch(error => {
				// Phân phối xử lý dựa trên mã lỗi HTTP
				HV.showError(error, function (msg) { $body.html(msg); }, true);
			})
			.finally(() => {
				$button.prop('disabled', false);
			});
			
		}).on('hidden.bs.modal', function (e) {
			let $modal = $(this),
				$body = $modal.find('.modal-body');

			$('#__SLUG__-data-label').text('');
			$body.html('Đang tải...');
		});

		// edit __SLUG__
		$('#edit-__SLUG__').on('show.bs.modal', function (event) {
			let $modal = $(this),
				$button = $(event.relatedTarget)
				,$body = $modal.find('.modal-body')
				,client = $button.data('client')
				,__SLUG__ = $button.data('__SLUG__')
				,__SLUG___title = $button.data('__SLUG__-title')
				;

			$button.prop('disabled', true);
			$('#edit-__SLUG__-label').text(__SLUG___title);

			const url = buildGetUrl(API.root+"/v1/__SLUG__/edit-form", {
				client:client,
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
				// Khởi tạo lại TinyMCE
				wp.editor.initialize("required_content", JSON.parse($('#required_content_settings').val()));
			})
			.catch(error => {
				// Phân phối xử lý dựa trên mã lỗi HTTP
				HV.showError(error, function (msg) { $body.html(msg); }, true);
			})
			.finally(() => {
				$button.prop('disabled', false);
			});
		}).on('hidden.bs.modal', function (e) {
			let $modal = $(this),
				$body = $modal.find('.modal-body');

			wp.editor.remove('required_content');

			$('#edit-__SLUG__-label').text('');
			$body.html('');

		});

		function get___SLUG___info(client, __SLUG__, save=true) {
			const url = buildGetUrl(API.root+"/v1/__SLUG__/get-info", {
				client:client,
				__SLUG__:__SLUG__
			});

			fetch(url, {
				method: "GET",
				headers: {
					"Content-Type": "application/json",
					"X-WP-Nonce": API.nonce // gửi theo để trong php có thông tin wp user đang đăng nhập
				}
			})
			// 1. .then() đầu tiên: Kiểm tra phản hồi từ Server (HTTP Status)
			.then(HV.parseResponse)
			// 2. .then() thứ hai: Nhận dữ liệu sạch sau khi parse thành công
			.then(response => {
				$('.__SLUG__-'+__SLUG__+' .required-content').html(response.data['required_content']);
				$('.__SLUG__-'+__SLUG__+' .__SLUG__-required').html(response.data['required']);
				$('.__SLUG__-'+__SLUG__+' .__SLUG__-created').html(response.data['created']);
				$('.__SLUG__-'+__SLUG__+' .__SLUG__-completed').html(response.data['completed']);
				$('.__SLUG__-'+__SLUG__+' .__SLUG__-sent').html(response.data['sent']);
				$('.__SLUG__-'+__SLUG__+' .__SLUG__-info').html(response.data['info']);
				
				// ✅ Sau khi nội dung được thêm vào DOM, khởi tạo popover mới
				$('.__SLUG__-'+__SLUG__+' .required-content [data-bs-toggle="popover"]').each(function() {
					new bootstrap.Popover(this, {
						html: true,
						sanitize: false, // ⚠️ Bắt buộc tắt sanitize ở đây
					});
				});

				if(save) {
					$('#edit-__SLUG__ .btn-close').trigger('click');
				}
			})
			// 3. .catch(): Trạm xử lý lỗi tập trung
			.catch(error => {
				// Phân phối xử lý dựa trên mã lỗi HTTP
				HV.showError(error, function (msg) { console.log(msg); }, true);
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
			$response.html('<p class="text-primary">Đang xử lý...</p>');

			fetch(API.root+"/v1/__SLUG__/update", {
				method: "POST",
				headers: {
					"X-WP-Nonce": API.nonce
				},
				body: formData
			})
			.then(HV.parseResponse)
			.then(response => {
				get___SLUG___info(formData.get('client'), formData.get('__SLUG__'));
				$response.html(response.data.msg);
			})
			.catch(error => {
				// Phân phối xử lý dựa trên mã lỗi HTTP
				if (error.status === 401) {
					$response.html('<p class="text-danger">Hết phiên đăng nhập. Vui lòng đăng nhập lại!</p>');
				} else if (error.status === 403) {
					// Xử lý khi bị chặn bởi permission_callback
					$response.html(`<p class="text-danger">Từ chối truy cập [${error.code}]: Bạn không có quyền.</p>`);
				} else if (error.status === 404) {
					$response.html('<p class="text-danger">Tham số không tồn tại hoặc đã bị xóa!</p>');
				} else if (!error.status) {
					// Lỗi không có trạng thái HTTP thường là lỗi rớt mạng (Network Error) hoặc chặn CORS
					$response.html('<p class="text-danger">'+error.message+'</p>');
				}
			})
			.finally(()=>{
				$button.prop('disabled', false);
			});
		});

		$('.__SLUG__-hide').on('click', function(e){
			let $this = $(this),
				client = $this.data('client'),
				__SLUG__ = $this.data('__SLUG__'),
				__SLUG___title = $this.data('__SLUG__Title'),
				$__SLUG__ = $this.closest('.__SLUG__-item');

			if(confirm('Ẩn/Hiện "'+__SLUG___title+'" ?')) {
				$this.prop('disabled', true);
				fetch(API.root+"/v1/__SLUG__/toggle-hide", {
					method: "POST",
					headers: {
						"Content-Type": "application/json",
						"X-WP-Nonce": API.nonce // gửi theo để trong php có thông tin wp user đang đăng nhập
					},
					body: JSON.stringify({
						client: client,
						__SLUG__: __SLUG__
					})
				})
				.then(HV.parseResponse)
				.then(response => {
					if(response.data.status===1) {
						$__SLUG__.addClass('active');
					} else if(response.data.status===-1) {
						$__SLUG__.removeClass('active');
					}
				})
				.catch(error => {
					// Phân phối xử lý dựa trên mã lỗi HTTP
					HV.showError(error, function (msg) { console.log(msg); }, true);
				})
				.finally(() => {
					$this.prop('disabled', false);
				});
			}
		});

		$('.__SLUG__-toggle').on('click', function(e){
			let $this = $(this),
				client = $this.data('client'),
				__SLUG__ = $this.data('__SLUG__'),
				__SLUG___title = $this.data('__SLUG__Title'),
				$__SLUG__ = $this.closest('.__SLUG__-item');

			if(confirm((($__SLUG__.hasClass('removed'))?'Sử dụng "':'Loại bỏ "')+__SLUG___title+'" ?')) {
				$this.prop('disabled', true);
				fetch(API.root+"/v1/__SLUG__/toggle", {
					method: "POST",
					headers: {
						"Content-Type": "application/json",
						"X-WP-Nonce": API.nonce // gửi theo để trong php có thông tin wp user đang đăng nhập
					},
					body: JSON.stringify({
						client: client,
						__SLUG__: __SLUG__
					})
				})
				.then(HV.parseResponse)
				.then(response => {
					if(response.data.status===1) {
						$__SLUG__.addClass('removed');
					} else if(response.data.status===-1) {
						$__SLUG__.removeClass('removed');
					}
				})
				.catch(error => {
					// Phân phối xử lý dựa trên mã lỗi HTTP
					HV.showError(error, function (msg) { console.log(msg); }, true);
				})
				.finally(() => {
					$this.prop('disabled', false);
				});
			}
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