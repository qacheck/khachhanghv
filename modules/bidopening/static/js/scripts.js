document.addEventListener('DOMContentLoaded', function(e){
	const chunkSize = 2* 1024 * 1024; // 2MB
	
	jQuery(function($){

		function upload_images_sortable($wrap) {
			$wrap.sortable({
				placeholder: "border m-1 ui-state-highlight"
			});
		}

		let lightbox;

		function initLightbox() {
			if (lightbox) {
				lightbox.destroy();
			}

			lightbox = new PhotoSwipeLightbox({
				gallery: '.bidopening-images',
				children: 'a',
				pswpModule: PhotoSwipe
			});

			lightbox.addFilter('domItemData', (itemData, el, link) => {
				itemData.src = link.href;
				itemData.w = +link.dataset.pswpWidth;
				itemData.h = +link.dataset.pswpHeight;
				itemData.title = link.querySelector('img')?.alt || '';
				return itemData;
			});

			lightbox.on('openingAnimationEnd', () => {
				
			});
			lightbox.on('closingAnimationStart', () => {
				
			});
			
			lightbox.init();
		}
		initLightbox();

		$(document).on('click', '.upload_images_button', function(e){
			e.preventDefault();
			let $wrap = $(this).closest('.upload_images_wrap');
			let $upload_images = $wrap.find('.upload_images');
			let $upload_image_template = $wrap.find('.upload_image_template');
			let $attachments = $wrap.find('.upload_images .upload_image_input');

			let mediaUploader = wp.media({
				title: 'Chọn hoặc upload file',
				button: {
					text: 'Chọn file'
				},
				library: {
					type: [ 'image' ]
				},
				multiple: true
			});

			mediaUploader.on('open', function () {
				let selection = mediaUploader.state().get('selection');
				selection.reset();

				$.each($attachments, function(index, item){
					let attachment = wp.media.attachment($(item).val());
					attachment.fetch();
					selection.add(attachment);
				});
			});

			mediaUploader.on('select', function () {
				const attachments = mediaUploader.state().get('selection').toJSON();
				if(attachments.length) {
					$upload_images.html('');
					$.each(attachments, function(index, item){
						let $upload_image = $upload_image_template.clone(),
							$upload_image_input = $upload_image.find('.upload_image_input');
						
						$upload_image_input.attr('name', $upload_image_input.data('name'));
						$upload_image_input.val(item.id);
						$upload_image.find('.upload_image_preview').html(`<img src="${item.sizes.thumbnail.url}" width="${item.sizes.thumbnail.width}" width="${item.sizes.thumbnail.height}">`);
						$upload_image.removeClass('upload_image_template').removeClass('d-none');
						$upload_images.append($upload_image);
					});

					upload_images_sortable($upload_images);
				}

			});

			mediaUploader.open();
		});

		$(document).on('click', 'a.upload_image_remove', function(e){
			e.preventDefault();
			$(this).closest('.upload_image').remove();
		});

		let uploadId = '';
		let upload_controller = null;

		$('#edit-bidopening').on('show.bs.modal', function (event) {
			let $modal = $(this),
				$button = $(event.relatedTarget)
				,$body = $modal.find('.modal-body')
				,bidopening = $button.data('bidopening')
				,bidopening_title = $button.data('bidopening-title')
				;

			$('#edit-bidopening-label').text(bidopening_title);

			$button.prop('disabled', true);

			const url = buildGetUrl(API.root+"/v1/bidopening/edit-form", {
				bidopening:bidopening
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
				wp.editor.initialize("bidopening_content", JSON.parse($('#bidopening_content_settings').val()));
				upload_images_sortable($modal.find('.upload_images'));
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

			wp.editor.remove('bidopening_content');

			$('#edit-bidopening-label').text('');
			$body.html('');

			if (upload_controller) {
				upload_controller.abort();
			}
		});

		function get_bidopening_info(bidopening, save=true) {

			const url = buildGetUrl(API.root+"/v1/bidopening/get-info", {
				bidopening:bidopening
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
				$('.bidopening-'+bidopening+' .bidopening-content').html(response.data['content']);
				$('.bidopening-'+bidopening+' .bidopening-info').html(response.data['info']);
				$('.bidopening-'+bidopening+' .zalo-link').html(response.data['zalo']);
				$('.bidopening-'+bidopening+' .file-download').html(response.data['file']);
				$('.bidopening-'+bidopening+' .bidopening-proc1').html(response.data['proc1']);
				$('.bidopening-'+bidopening+' .bidopening-proc2').html(response.data['proc2']);
				$('.bidopening-'+bidopening+' .bidopening-proc3').html(response.data['proc3']);
				$('.bidopening-'+bidopening+' .bidopening-proc4').html(response.data['proc4']);
				$('.bidopening-'+bidopening+' .bidopening-media').html(response.data['url0']);
				$('.bidopening-'+bidopening+' .bidopening-images').html(response.data['images']);

				if(response.data['images']!='') {
					$('.bidopening-'+bidopening+' .bidopening-images').addClass('z-2');
				} else {
					$('.bidopening-'+bidopening+' .bidopening-images').removeClass('z-2');
				}
				
				// ✅ Sau khi nội dung được thêm vào DOM, khởi tạo popover mới
				$('.bidopening-'+bidopening+' .bidopening-content [data-bs-toggle="popover"]').each(function() {
					new bootstrap.Popover(this, {
						html: true,
						sanitize: false, // ⚠️ Bắt buộc tắt sanitize ở đây
					});
				});
				
				if(save) {
					$('#edit-bidopening .btn-close').trigger('click');
				}

				initLightbox();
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

		$(document).on('submit', '#frm-edit-bidopening', function(e){
			e.preventDefault();
			let $form = $(this)
				,formData = new FormData($form[0])
				,$button = $form.find('[type="submit"]')
				,$response = $('#edit-bidopening-response')
				;
			$button.prop('disabled', true);

			fetch(API.root+"/v1/bidopening/update", {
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
				get_bidopening_info(formData.get('bidopening'));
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

		$(document).on('click', '#bidopening_remove_file', function(e){
			e.preventDefault();
			let $this = $(this), $wrap = $this.closest('.input-group');
			$('#bidopening_file_id').val('');
			$this.prop('disabled', true);
			$wrap.find('.form-control').html('');
		});

		$(document).on('input', '#bidopening_file', function() {
			let $input = $(this), $form = $input.closest('form'), files = $input.prop('files');
			$input.closest('[for="bidopening_file"]').find('.form-control').text($input.val().split('\\').pop());
			
			let bidopening = $form.find('#bidopening').val(),
				$uploaded = $form.find('#attachment-uploaded'),
				$uploaded_error = $form.find('#attachment-uploaded-error'),
				$upload_bar = $form.find('#attachment-upload-bar');

			$upload_bar.removeClass('d-none').addClass('d-flex');
			$uploaded.addClass('d-none');
			$uploaded_error.addClass('d-none');

			$upload_bar.find('.abort').on('click', function(e){
				if (upload_controller) {
					upload_controller.abort();
				}

				$uploaded.removeClass('d-none');
				$upload_bar.addClass('d-none').removeClass('d-flex');
				
				$input.prop('files', new DataTransfer().files);
				$input.closest('[for="bidopening_file"]').find('.form-control').text('');

			});

			if(files.length>0) {

				const file = files[0];
				
				if (!file) return alert("Chọn file!");

				const totalChunks = Math.ceil(file.size / chunkSize);
				uploadId = btoaUtf8(file.name + '_' + file.size);

				let chunkIndex = 0;

				function uploadNext(uploadedChunks) {
					if (chunkIndex >= totalChunks) {
						return;
					}
					

					if (uploadedChunks.includes(chunkIndex)) {
						chunkIndex++;
						uploadNext(uploadedChunks);
						return;
					}

					const start = chunkIndex * chunkSize;
					const end = Math.min(start + chunkSize, file.size);
					const blob = file.slice(start, end);

					const formData = new FormData();
					formData.append('file', blob);
					formData.append('uploadId', uploadId);
					formData.append('fileName', file.name);
					formData.append('chunkIndex', chunkIndex);
					formData.append('totalChunks', totalChunks);
					formData.append('bidopening', bidopening);

					if (upload_controller) {
						upload_controller.abort();
					}
					upload_controller = new AbortController();

					fetch(API.root+"/v1/bidopening/chunk-upload", {
						method: "POST",
						//cache: 'no-store',
						signal: upload_controller.signal,
						headers: {
							//"Content-Type": "application/json",
							"X-WP-Nonce": API.nonce // gửi theo để trong php có thông tin wp user đang đăng nhập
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
						return response.json(); // chuyển kết quả thành JSON
					})
					.then(response => {
						chunkIndex++;
						let percent = Math.floor((chunkIndex / totalChunks) * 100);
						
						$upload_bar.find('.progress').attr('aria-valuenow', percent);
						$upload_bar.find('.progress-bar').css('width', percent+'%');
						$upload_bar.find('.percent').text(percent+'%');
						
						uploadNext(uploadedChunks);

						if(response.data.completed) {
							$uploaded.find('#bidopening_file_id').val(response.data.file_id);
							$uploaded.find('#bidopening_remove_file').prop('disabled', false);
							$uploaded.find('.form-control').text(response.data.filename);

							get_bidopening_info(bidopening, false);

							setTimeout(function(){
								$uploaded.removeClass('d-none');
								$upload_bar.addClass('d-none').removeClass('d-flex');
								$input.prop('files', new DataTransfer().files);
								$input.closest('[for="bidopening_file"]').find('.form-control').text('');
							},1000);

						} else if (chunkIndex == totalChunks) {
							$uploaded_error.html(response.data.msg);
							$uploaded_error.removeClass('d-none');
						}
					})
					.catch(error => {
						$upload_bar.find('.percent').text(error.status);
						upload_controller.abort();
					});

				}

				const url = buildGetUrl(API.root+"/v1/bidopening/check-uploaded-chunks", {
					uploadId:uploadId
				});

				// Gọi để kiểm tra chunk đã upload (resume)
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
					return response.json(); // chuyển kết quả thành JSON
				})
				.then(response => {
					if (Array.isArray(response.data.chunks)) {
						uploadNext(response.data.chunks);
					} else {
						uploadNext([]);
					}
				})
				.catch(error => {
					$upload_bar.find('.percent').text(error.status);
				});
			}
		});

		$('.bidopening-show').on('click', function(e){
			let $this = $(this),
				bidopening = $this.data('bidopening'),
				bidopening_title = $this.data('bidopeningTitle'),
				$bidopening = $('.bidopening-item-'+bidopening);

			if(confirm('Ẩn/Hiện "'+bidopening_title+'" ?')) {
				$this.prop('disabled', true);
				fetch(API.root+"/v1/bidopening/toggle-hide", {
					method: "POST",
					headers: {
						"Content-Type": "application/json",
						"X-WP-Nonce": API.nonce // gửi theo để trong php có thông tin wp user đang đăng nhập
					},
					body: JSON.stringify({
						bidopening: bidopening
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
					if(response.data.status===1) {
						$bidopening.addClass('active');
					} else if(response.data.status===-1) {
						$bidopening.removeClass('active');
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

		$('.bidopening-toggle').on('click', function(e){
			let $this = $(this),
				bidopening = $this.data('bidopening'),
				bidopening_title = $this.data('bidopeningTitle'),
				$bidopening = $('.bidopening-item-'+bidopening);

			if(confirm((($bidopening.hasClass('removed'))?'Sử dụng "':'Loại bỏ "')+bidopening_title+'" ?')) {
				$this.prop('disabled', true);
				fetch(API.root+"/v1/bidopening/toggle", {
					method: "POST",
					headers: {
						"Content-Type": "application/json",
						"X-WP-Nonce": API.nonce // gửi theo để trong php có thông tin wp user đang đăng nhập
					},
					body: JSON.stringify({
						bidopening: bidopening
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
					if(response.data.status===1) {
						$bidopening.addClass('removed');
					} else if(response.data.status===-1) {
						$bidopening.removeClass('removed');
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

		$(".bidopening-sortable").each(function(){
			let $sortable = $(this);
			if($sortable.find('.bidopening-item').length>1) {
				$sortable.sortable({
					zIndex: 1022,
					handle: '.bidopening-thumbnail',
					placeholder: "col-lg-3 col-md-6 mb-4 bg-secondary",
					update: function( event, ui ) {
						let $list = $(event.target),
							$items = $list.find('.bidopening-item'),
							ids = [];
						$.each($items, function(){
							ids.push($(this).data('id'));
						});

						fetch(API.root+"/v1/bidopening/sort", {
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
								return response.json().then(errBody => {
									const error = new Error(errBody.message || `Lỗi HTTP: ${response.status}`);
									error.status = response.status;
									error.code = errBody.code;
									throw error;
								});
							}
							return response.json();
						})
						.then(response => {
							//console.log(response);
						})
						.catch(error => {
							if (error.status === 401) {
								console.log('Hết phiên đăng nhập. Vui lòng đăng nhập lại!');
							} else if (error.status === 403) {
								console.log(`Từ chối truy cập [${error.code}]: Bạn không có quyền.`);
							} else if (error.status === 404) {
								console.log('Tham số không tồn tại hoặc đã bị xóa!');
							} else if (!error.status) {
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
				$bidopening_items = $('.bidopening-item-'+id);

			$bidopening_items.each(function(item) {
				let $item = $(this),
					$btns = $item.find('.arrange-item'),
					$items_wrap = $item.closest('.items'),
					$items = $items_wrap.find('.bidopening-item'),
					ids = [];

				$items.each(function(){
					ids.push($(this).data('id'));
				});

				$btns.prop('disabled', true);
				$btns.removeClass('btn-warning').addClass('btn-secondary');
				
				fetch(API.root+"/v1/bidopening/arrange-item", {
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