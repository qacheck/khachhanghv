document.addEventListener('DOMContentLoaded', function(e){
	jQuery(function($){

		$('#edit-taxations').on('show.bs.modal', function (event) {
			let $modal = $(this),
				$button = $(event.relatedTarget)
				,$body = $modal.find('.modal-body')
				,taxation = $button.data('taxation')
				,taxations_title = $button.data('taxations-title')
				;

			$('#edit-taxations-label').text(taxations_title);
			$body.html('Đang tải...');
			$button.prop('disabled', true);

			const url = buildGetUrl(API.root+"/v1/taxation/edit-form", {
				taxation:taxation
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
				wp.editor.initialize("taxation_content", JSON.parse($('#taxation_content_settings').val()));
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

			$('#edit-taxations-label').text('');

			wp.editor.remove('taxation_content');
			
			$body.html('');
		});

		function get_taxation_info(taxation) {
			const url = buildGetUrl(API.root+"/v1/taxation/get-info", {
				taxation:taxation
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
				$('.taxation-'+taxation+' .taxation-content').html(response.data['content']);
				$('.taxation-'+taxation+' .taxation-info').html(response.data['info']);
				$('.taxation-'+taxation+' .zalo-link').html(response.data['zalo']);
				$('.taxation-'+taxation+' .taxation-proc1').html(response.data['proc1']);
				$('.taxation-'+taxation+' .taxation-proc2').html(response.data['proc2']);
				$('.taxation-'+taxation+' .taxation-proc3').html(response.data['proc3']);
				$('.taxation-'+taxation+' .taxation-proc4').html(response.data['proc4']);

				// ✅ Sau khi nội dung được thêm vào DOM, khởi tạo popover mới
				$('.taxation-'+taxation+' .taxation-content [data-bs-toggle="popover"]').each(function() {
					new bootstrap.Popover(this, {
						html: true,
						sanitize: false, // ⚠️ Bắt buộc tắt sanitize ở đây
					});
				});
				
				$('#edit-taxations .btn-close').trigger('click');
			})
			.catch(error => {
				// Phân phối xử lý dựa trên mã lỗi HTTP
				HV.showError(error, function (msg) { console.log(msg); });
			});
		}

		$(document).on('submit', '#frm-edit-taxation', function(e){
			e.preventDefault();
			let $form = $(this)
				,formData = new FormData($form[0])
				,$button = $form.find('[type="submit"]')
				,$response = $('#edit-taxation-response')
				;
			$button.prop('disabled', true);
			$response.html('<p class="text-info">Đang xử lý...</p>');
			
			fetch(API.root+"/v1/taxation/update", {
				method: "POST",
				headers: {
					"X-WP-Nonce": API.nonce
				},
				body: formData
			})
			.then(HV.parseResponse)
			.then(response => {
				get_taxation_info(formData.get('taxation'));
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

		$('.taxation-hide').on('click', function(e){
			let $this = $(this),
				taxation = $this.data('taxation'),
				taxation_title = $this.data('taxationTitle'),
				$taxation = $this.closest('.taxation-item');

			if(confirm((($taxation.hasClass('active'))?'Ẩn "':'Hiện "')+taxation_title+'" ?')) {
				$this.prop('disabled', true);
				fetch(API.root+"/v1/taxation/toggle-hide", {
					method: "POST",
					headers: {
						"Content-Type": "application/json",
						"X-WP-Nonce": API.nonce // gửi theo để trong php có thông tin wp user đang đăng nhập
					},
					body: JSON.stringify({
						taxation: taxation
					})
				})
				.then(HV.parseResponse)
				.then(response => {
					const tooltip = bootstrap.Tooltip.getOrCreateInstance($this.get(0));
					if(response.data.status===-1) {
						$taxation.addClass('active');
						tooltip.setContent({ '.tooltip-inner': 'Ẩn' });
					} else if(response.data.status===1) {
						$taxation.removeClass('active');
						tooltip.setContent({ '.tooltip-inner': 'Hiện' });
					}
				})
				.catch(error => {
					// Phân phối xử lý dựa trên mã lỗi HTTP
					HV.showError(error, function (msg) { console.log(msg); });
					alert(error.message);
				})
				.finally(() => {
					$this.prop('disabled', false);
				});
			}
		});

		$('.taxation-toggle').on('click', function(e){
			let $this = $(this),
				taxation = $this.data('taxation'),
				taxation_title = $this.data('taxationTitle'),
				$taxation = $this.closest('.taxation-item');

			if(confirm((($taxation.hasClass('removed'))?'Sử dụng "':'Loại bỏ "')+taxation_title+'" ?')) {
				$this.prop('disabled', true);
				fetch(API.root+"/v1/taxation/toggle", {
					method: "POST",
					headers: {
						"Content-Type": "application/json",
						"X-WP-Nonce": API.nonce // gửi theo để trong php có thông tin wp user đang đăng nhập
					},
					body: JSON.stringify({
						taxation: taxation
					})
				})
				.then(HV.parseResponse)
				.then(response => {
					const tooltip = bootstrap.Tooltip.getOrCreateInstance($this.get(0));
					if(response.data.status===1) {
						$taxation.addClass('removed');
						tooltip.setContent({ '.tooltip-inner': 'Sử dụng' });
					} else if(response.data.status===-1) {
						$taxation.removeClass('removed');
						tooltip.setContent({ '.tooltip-inner': 'Loại bỏ' });
					}
				})
				.catch(error => {
					// Phân phối xử lý dựa trên mã lỗi HTTP
					HV.showError(error, function (msg) { console.log(msg); });
					alert(error.message);
				})
				.finally(() => {
					$this.prop('disabled', false);
				});
			}
		});

		$(".taxation-sortable").each(function(){
			let $sortable = $(this);
			if($sortable.find('.taxation-item').length>1) {
				$sortable.sortable({
					zIndex: 1022,
					handle: '.taxation-thumbnail',
					placeholder: "col-lg-3 col-md-6 mb-4 bg-secondary",
					update: function( event, ui ) {
						let $list = $(event.target),
							$items = $list.find('.taxation-item'),
							ids = [];
						$.each($items, function(){
							ids.push($(this).data('id'));
						});

						fetch(API.root+"/v1/taxation/sort", {
							method: "POST",
							headers: {
								"Content-Type": "application/json",
								"X-WP-Nonce": API.nonce // gửi theo để trong php có thông tin wp user đang đăng nhập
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
				$taxation_items = $('.taxation-item-'+id);

			$taxation_items.each(function(item) {
				let $item = $(this),
					$btns = $item.find('.arrange-item'),
					$items_wrap = $item.closest('.items'),
					$items = $items_wrap.find('.taxation-item'),
					ids = [];

				$items.each(function(){
					ids.push($(this).data('id'));
				});

				$btns.prop('disabled', true);
				$btns.removeClass('btn-warning').addClass('btn-secondary');
				
				fetch(API.root+"/v1/taxation/arrange-item", {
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