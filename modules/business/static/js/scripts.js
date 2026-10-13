document.addEventListener('DOMContentLoaded', function(e){
	jQuery(function($){

		$('#edit-businesss').on('show.bs.modal', function (event) {
			let $modal = $(this),
				$button = $(event.relatedTarget)
				,$body = $modal.find('.modal-body')
				,business = $button.data('business')
				,businesss_title = $button.data('businesss-title')
				;

			$('#edit-businesss-label').text(businesss_title);
			$button.prop('disabled', true);
			$body.html('Đang tải...');

			const url = buildGetUrl(API.root+"/v1/business/edit-form", {
				business:business
			});

			fetch(url, {
				method: "GET",
				headers: {
					"Content-Type": "application/json",
					"X-WP-Nonce": API.nonce // gửi theo để trong php có thông tin wp user đang đăng nhập
				}
			})
			.then(response => {
				if (!response.ok) {
					// Lấy nội dung lỗi JSON từ WP_Error (nếu có) rồi ném (throw) lỗi ra ngoài
					return response.json().then(errBody => {
						const error = new Error(errBody.message || `Lỗi HTTP: ${response.status}`);
						error.status = response.status;
						error.code = errBody.code;
						throw error; // Lệnh throw này sẽ đẩy luồng dữ liệu nhảy xuống .catch()
					});
				}
				// Nếu thành công, parse JSON và chuyển tiếp sang .then() tiếp theo
				return response.json();
			})
			.then(response => {
				$body.html(response.data.form);
				// Khởi tạo lại TinyMCE
				wp.editor.initialize("business_content", JSON.parse($('#business_content_settings').val()));
			})
			.catch(error => {
				// Phân phối xử lý dựa trên mã lỗi HTTP
				if (error.status === 401) {
					$body.html('Hết phiên đăng nhập. Vui lòng đăng nhập lại!');
				} else if (error.status === 403) {
					// Xử lý khi bị chặn bởi permission_callback
					$body.html(`Từ chối truy cập [${error.code}]: Bạn không có quyền.`);
				} else if (error.status === 404) {
					$body.html('Tham số không tồn tại hoặc đã bị xóa!');
				} else if (!error.status) {
					// Lỗi không có trạng thái HTTP thường là lỗi rớt mạng (Network Error) hoặc chặn CORS
					$body.html('Không thể kết nối tới máy chủ. Vui lòng kiểm tra đường truyền.');
				}
			})
			.finally(() => {
				$button.prop('disabled', false);
			});
		}).on('hidden.bs.modal', function (e) {
			let $modal = $(this),
				$body = $modal.find('.modal-body');

			$('#edit-businesss-label').text('');

			wp.editor.remove('business_content');
			
			$body.html('');
		});

		function get_business_info(business) {
			const url = buildGetUrl(API.root+"/v1/business/get-info", {
				business:business
			});

			fetch(url, {
				method: "GET",
				headers: {
					"Content-Type": "application/json",
					"X-WP-Nonce": API.nonce // gửi theo để trong php có thông tin wp user đang đăng nhập
				}
			})
			.then(response => {
				if (!response.ok) {
					// Lấy nội dung lỗi JSON từ WP_Error (nếu có) rồi ném (throw) lỗi ra ngoài
					return response.json().then(errBody => {
						const error = new Error(errBody.message || `Lỗi HTTP: ${response.status}`);
						error.status = response.status;
						error.code = errBody.code;
						throw error; // Lệnh throw này sẽ đẩy luồng dữ liệu nhảy xuống .catch()
					});
				}
				// Nếu thành công, parse JSON và chuyển tiếp sang .then() tiếp theo
				return response.json();
			})
			.then(response => {
				$('.business-'+business+' .business-content').html(response.data['content']);
				$('.business-'+business+' .business-info').html(response.data['info']);
				$('.business-'+business+' .zalo-link').html(response.data['zalo']);
				$('.business-'+business+' .business-proc1').html(response.data['proc1']);
				$('.business-'+business+' .business-proc2').html(response.data['proc2']);
				$('.business-'+business+' .business-proc3').html(response.data['proc3']);
				$('.business-'+business+' .business-proc4').html(response.data['proc4']);

				// ✅ Sau khi nội dung được thêm vào DOM, khởi tạo popover mới
				$('.business-'+business+' .business-content [data-bs-toggle="popover"]').each(function() {
					new bootstrap.Popover(this, {
						html: true,
						sanitize: false, // ⚠️ Bắt buộc tắt sanitize ở đây
					});
				});
				
				$('#edit-businesss .btn-close').trigger('click');
			})
			.catch(error => {
				// Phân phối xử lý dựa trên mã lỗi HTTP
				if (error.status === 401) {
					console.log('Hết phiên đăng nhập. Vui lòng đăng nhập lại!');
				} else if (error.status === 403) {
					// Xử lý khi bị chặn bởi permission_callback
					console.log(`Từ chối truy cập [${error.code}]: Bạn không có quyền.`);
				} else if (error.status === 404) {
					console.log('Tham số không tồn tại hoặc đã bị xóa!');
				} else if (!error.status) {
					// Lỗi không có trạng thái HTTP thường là lỗi rớt mạng (Network Error) hoặc chặn CORS
					console.log('Không thể kết nối tới máy chủ. Vui lòng kiểm tra đường truyền.');
				}
			});
		}

		$(document).on('submit', '#frm-edit-business', function(e){
			e.preventDefault();
			let $form = $(this)
				,formData = new FormData($form[0])
				,$button = $form.find('[type="submit"]')
				,$response = $('#edit-business-response')
				;
			$button.prop('disabled', true);
			$response.html('<p class="text-info">Đang xử lý...</p>');
			
			fetch(API.root+"/v1/business/update", {
				method: "POST",
				headers: {
					"X-WP-Nonce": API.nonce
				},
				body: formData
			})
			.then(response => {
				if (!response.ok) {
					// Lấy nội dung lỗi JSON từ WP_Error (nếu có) rồi ném (throw) lỗi ra ngoài
					return response.json().then(errBody => {
						const error = new Error(errBody.message || `Lỗi HTTP: ${response.status}`);
						error.status = response.status;
						error.code = errBody.code;
						throw error; // Lệnh throw này sẽ đẩy luồng dữ liệu nhảy xuống .catch()
					});
				}
				// Nếu thành công, parse JSON và chuyển tiếp sang .then() tiếp theo
				return response.json();
			})
			.then(response => {
				get_business_info(formData.get('business'));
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
					$response.html('<p class="text-danger">Không thể kết nối tới máy chủ. Vui lòng kiểm tra đường truyền.</p>');
				}
			})
			.finally(()=>{
				$button.prop('disabled', false);
			});
		});

		$('.business-hide').on('click', function(e){
			let $this = $(this),
				business = $this.data('business'),
				business_title = $this.data('businessTitle'),
				$business = $this.closest('.business-item');

			if(confirm((($business.hasClass('active'))?'Ẩn "':'Hiện "')+business_title+'" ?')) {
				$this.prop('disabled', true);
				fetch(API.root+"/v1/business/toggle-hide", {
					method: "POST",
					headers: {
						"Content-Type": "application/json",
						"X-WP-Nonce": API.nonce // gửi theo để trong php có thông tin wp user đang đăng nhập
					},
					body: JSON.stringify({
						business: business
					})
				})
				.then(response => {
					if (!response.ok) {
						// Lấy nội dung lỗi JSON từ WP_Error (nếu có) rồi ném (throw) lỗi ra ngoài
						return response.json().then(errBody => {
							const error = new Error(errBody.message || `Lỗi HTTP: ${response.status}`);
							error.status = response.status;
							error.code = errBody.code;
							throw error; // Lệnh throw này sẽ đẩy luồng dữ liệu nhảy xuống .catch()
						});
					}
					// Nếu thành công, parse JSON và chuyển tiếp sang .then() tiếp theo
					return response.json();
				})
				.then(response => {
					const tooltip = bootstrap.Tooltip.getOrCreateInstance($this.get(0));
					if(response.data.status===-1) {
						$business.addClass('active');
						tooltip.setContent({ '.tooltip-inner': 'Ẩn' });
					} else if(response.data.status===1) {
						$business.removeClass('active');
						tooltip.setContent({ '.tooltip-inner': 'Hiện' });
					}
				})
				.catch(error => {
					// Phân phối xử lý dựa trên mã lỗi HTTP
					if (error.status === 401) {
						console.log('Hết phiên đăng nhập. Vui lòng đăng nhập lại!');
					} else if (error.status === 403) {
						// Xử lý khi bị chặn bởi permission_callback
						console.log(`Từ chối truy cập [${error.code}]: Bạn không có quyền.`);
					} else if (error.status === 404) {
						console.log('Tham số không tồn tại hoặc đã bị xóa!');
					} else if (!error.status) {
						// Lỗi không có trạng thái HTTP thường là lỗi rớt mạng (Network Error) hoặc chặn CORS
						console.log('Không thể kết nối tới máy chủ. Vui lòng kiểm tra đường truyền.');
					}
					alert(error.message);
				})
				.finally(() => {
					$this.prop('disabled', false);
				});
			}
		});

		$('.business-toggle').on('click', function(e){
			let $this = $(this),
				business = $this.data('business'),
				business_title = $this.data('businessTitle'),
				$business = $this.closest('.business-item');

			if(confirm((($business.hasClass('removed'))?'Sử dụng "':'Loại bỏ "')+business_title+'" ?')) {
				$this.prop('disabled', true);
				fetch(API.root+"/v1/business/toggle", {
					method: "POST",
					headers: {
						"Content-Type": "application/json",
						"X-WP-Nonce": API.nonce // gửi theo để trong php có thông tin wp user đang đăng nhập
					},
					body: JSON.stringify({
						business: business
					})
				})
				.then(response => {
					if (!response.ok) {
						// Lấy nội dung lỗi JSON từ WP_Error (nếu có) rồi ném (throw) lỗi ra ngoài
						return response.json().then(errBody => {
							const error = new Error(errBody.message || `Lỗi HTTP: ${response.status}`);
							error.status = response.status;
							error.code = errBody.code;
							throw error; // Lệnh throw này sẽ đẩy luồng dữ liệu nhảy xuống .catch()
						});
					}
					// Nếu thành công, parse JSON và chuyển tiếp sang .then() tiếp theo
					return response.json();
				})
				.then(response => {
					const tooltip = bootstrap.Tooltip.getOrCreateInstance($this.get(0));
					if(response.data.status===1) {
						$business.addClass('removed');
						tooltip.setContent({ '.tooltip-inner': 'Sử dụng' });
					} else if(response.data.status===-1) {
						$business.removeClass('removed');
						tooltip.setContent({ '.tooltip-inner': 'Loại bỏ' });
					}
				})
				.catch(error => {
					// Phân phối xử lý dựa trên mã lỗi HTTP
					if (error.status === 401) {
						console.log('Hết phiên đăng nhập. Vui lòng đăng nhập lại!');
					} else if (error.status === 403) {
						// Xử lý khi bị chặn bởi permission_callback
						console.log(`Từ chối truy cập [${error.code}]: Bạn không có quyền.`);
					} else if (error.status === 404) {
						console.log('Tham số không tồn tại hoặc đã bị xóa!');
					} else if (!error.status) {
						// Lỗi không có trạng thái HTTP thường là lỗi rớt mạng (Network Error) hoặc chặn CORS
						console.log('Không thể kết nối tới máy chủ. Vui lòng kiểm tra đường truyền.');
					}
					alert(error.message);
				})
				.finally(() => {
					$this.prop('disabled', false);
				});
			}
		});

		$(".business-sortable").each(function(){
			let $sortable = $(this);
			if($sortable.find('.business-item').length>1) {
				$sortable.sortable({
					zIndex: 1022,
					handle: '.business-thumbnail',
					placeholder: "col-lg-3 col-md-6 mb-4 bg-secondary",
					update: function( event, ui ) {
						let $list = $(event.target),
							$items = $list.find('.business-item'),
							ids = [];
						$.each($items, function(){
							ids.push($(this).data('id'));
						});

						fetch(API.root+"/v1/business/sort", {
							method: "POST",
							headers: {
								"Content-Type": "application/json",
								"X-WP-Nonce": API.nonce // gửi theo để trong php có thông tin wp user đang đăng nhập
							},
							body: JSON.stringify({
								ids:ids
							})
						})
						.then(response => {
							if (!response.ok) {
								// Lấy nội dung lỗi JSON từ WP_Error (nếu có) rồi ném (throw) lỗi ra ngoài
								return response.json().then(errBody => {
									const error = new Error(errBody.message || `Lỗi HTTP: ${response.status}`);
									error.status = response.status;
									error.code = errBody.code;
									throw error; // Lệnh throw này sẽ đẩy luồng dữ liệu nhảy xuống .catch()
								});
							}
							// Nếu thành công, parse JSON và chuyển tiếp sang .then() tiếp theo
							return response.json();
						})
						.then(response => {
							//console.log(response);
						})
						.catch(error => {
							// Phân phối xử lý dựa trên mã lỗi HTTP
							if (error.status === 401) {
								console.log('Hết phiên đăng nhập. Vui lòng đăng nhập lại!');
							} else if (error.status === 403) {
								// Xử lý khi bị chặn bởi permission_callback
								console.log(`Từ chối truy cập [${error.code}]: Bạn không có quyền.`);
							} else if (error.status === 404) {
								console.log('Tham số không tồn tại hoặc đã bị xóa!');
							} else if (!error.status) {
								// Lỗi không có trạng thái HTTP thường là lỗi rớt mạng (Network Error) hoặc chặn CORS
								console.log('Không thể kết nối tới máy chủ. Vui lòng kiểm tra đường truyền.');
							}
						});
					}
				});
			}
		});

		$(document).on('click', '.arrange-item', function(e){
			let $button = $(this),
				id = $button.data('id'),
				direction = $button.data('direction'),
				$business_items = $('.business-item-'+id);

			$business_items.each(function(item) {
				let $item = $(this),
					$btns = $item.find('.arrange-item'),
					$items_wrap = $item.closest('.items'),
					$items = $items_wrap.find('.business-item'),
					ids = [];

				$items.each(function(){
					ids.push($(this).data('id'));
				});

				$btns.prop('disabled', true);
				$btns.removeClass('btn-warning').addClass('btn-secondary');
				
				fetch(API.root+"/v1/business/arrange-item", {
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
				.then(response => {
					if (!response.ok) {
						// Lấy nội dung lỗi JSON từ WP_Error (nếu có) rồi ném (throw) lỗi ra ngoài
						return response.json().then(errBody => {
							const error = new Error(errBody.message || `Lỗi HTTP: ${response.status}`);
							error.status = response.status;
							error.code = errBody.code;
							throw error; // Lệnh throw này sẽ đẩy luồng dữ liệu nhảy xuống .catch()
						});
					}
					// Nếu thành công, parse JSON và chuyển tiếp sang .then() tiếp theo
					return response.json();
				})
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
					if (error.status === 401) {
						$this.text('Hết phiên đăng nhập. Vui lòng đăng nhập lại!');
					} else if (error.status === 403) {
						// Xử lý khi bị chặn bởi permission_callback
						$this.text(`Từ chối truy cập [${error.code}]: Bạn không có quyền.`);
					} else if (error.status === 404) {
						$this.text('Tham số không tồn tại hoặc đã bị xóa!');
					} else if (!error.status) {
						// Lỗi không có trạng thái HTTP thường là lỗi rớt mạng (Network Error) hoặc chặn CORS
						$this.text('Không thể kết nối tới máy chủ. Vui lòng kiểm tra đường truyền.');
					}
				})
				.finally(() => {
					$btns.prop('disabled', false);
					$btns.removeClass('btn-secondary').addClass('btn-warning');
				});
			});
		});
	});
});