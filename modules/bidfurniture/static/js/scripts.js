document.addEventListener('DOMContentLoaded', function(e){
	const chunkSize = 2* 1024 * 1024; // 2MB
	
	jQuery(function($){

		$(document).on('click', '.bidfurniture-attachment-delete', function(e){
			let $button = $(this),
				option = $button.data('option'),
				client = parseInt($button.data('client')),
				bidfurniture = parseInt($button.data('bidfurniture')),
				attachment = parseInt($button.data('attachment')),
				basename = $button.data('basename');

			if(confirm('Xóa file "'+basename+'"?')) {
				$button.prop('disabled', true);
				fetch(API.root+"/v1/bidfurniture/attachment-delete", {
					method: "DELETE",
					headers: {
						"Content-Type": "application/json",
						"X-WP-Nonce": API.nonce
					},
					body: JSON.stringify({
						option: option,
						client: client,
						bidfurniture: bidfurniture,
						attachment: attachment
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
					get_bidfurniture_info(client, bidfurniture);
					$('.attachment-wrap-'+attachment).remove();
					$button.remove();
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
				.finally(()=>{
					$button.prop('disabled', false);
				});
			}
		});

		$('#bidfurniture-data').on('show.bs.modal', function (event) {
			let $modal = $(this),
				$button = $(event.relatedTarget)
				,$body = $modal.find('.modal-body')
				,bidfurniture = $button.data('bidfurniture')
				,bidfurniture_title = $button.data('bidfurniture-title')
				;

			$('#bidfurniture-data-label').text(bidfurniture_title);
			$button.prop('disabled', true);

			const url = buildGetUrl(API.root+"/v1/bidfurniture/data", {
				id: bidfurniture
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
				$body.html(response.data.html);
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
					$body.html(error.message);
				}
			})
			.finally(() => {
				$button.prop('disabled', false);
			});
		}).on('hidden.bs.modal', function (e) {
			let $modal = $(this),
				$body = $modal.find('.modal-body');

			$('#bidfurniture-data-label').text('');
			$body.html('Đang tải...');
		});

		let uploadId = '';
		let upload_controller = null;

		$('#edit-bidfurniture').on('show.bs.modal', function (event) {
			let $modal = $(this),
				$button = $(event.relatedTarget)
				,$body = $modal.find('.modal-body')
				,client = $button.data('client')
				,bidfurniture = $button.data('bidfurniture')
				,bidfurniture_title = $button.data('bidfurniture-title')
				;

			$button.prop('disabled', true);
			$('#edit-bidfurniture-label').text(bidfurniture_title);

			const url = buildGetUrl(API.root+"/v1/bidfurniture/edit-form", {
				client:client,
				bidfurniture:bidfurniture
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
				wp.editor.initialize("required_content", JSON.parse($('#required_content_settings').val()));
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
					$body.html(error.message);
				}
			})
			.finally(() => {
				$button.prop('disabled', false);
			});
		}).on('hidden.bs.modal', function (e) {
			let $modal = $(this),
				$body = $modal.find('.modal-body');

			wp.editor.remove('required_content');

			$('#edit-bidfurniture-label').text('');
			$body.html('');

			if(upload_controller) {
				upload_controller.abort();
			}
		});

		function get_bidfurniture_info(client, bidfurniture, save=true) {
			const url = buildGetUrl(API.root+"/v1/bidfurniture/get-info", {
				client:client,
				bidfurniture:bidfurniture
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
				$('.bidfurniture-'+bidfurniture+' .required-content').html(response.data['required_content']);
				$('.bidfurniture-'+bidfurniture+' .bidfurniture-info').html(response.data['info']);
				$('.bidfurniture-'+bidfurniture+' .zalo-link').html(response.data['zalo']);
				$('.bidfurniture-'+bidfurniture+' .file-download').html(response.data['file']);
				$('.bidfurniture-'+bidfurniture+' .bidfurniture-required').html(response.data['required']);
				$('.bidfurniture-'+bidfurniture+' .bidfurniture-received').html(response.data['received']);
				$('.bidfurniture-'+bidfurniture+' .bidfurniture-completed').html(response.data['completed']);
				$('.bidfurniture-'+bidfurniture+' .bidfurniture-sent').html(response.data['sent']);
				if(save) {
					$('#edit-bidfurniture .btn-close').trigger('click');
				}
				
				// ✅ Sau khi nội dung được thêm vào DOM, khởi tạo popover mới
				$('.bidfurniture-'+bidfurniture+' .required-content [data-bs-toggle="popover"]').each(function() {
					new bootstrap.Popover(this, {
						html: true,
						sanitize: false, // ⚠️ Bắt buộc tắt sanitize ở đây
					});
				});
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
					console.log(error.message);
				}
			});
		}

		$(document).on('submit', '#frm-edit-bidfurniture', function(e){
			e.preventDefault();
			let $form = $(this)
				,formData = new FormData($form[0])
				,$button = $form.find('[type="submit"]')
				,$response = $('#edit-bidfurniture-response')
				;
			$button.prop('disabled', true);
			$response.html('<p class="text-primary">Đang xử lý...</p>');

			fetch(API.root+"/v1/bidfurniture/update", {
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
				get_bidfurniture_info(formData.get('client'), formData.get('bidfurniture'));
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

		$(document).on('click', '#bidfurniture_remove_file', function(e){
			e.preventDefault();
			let $this = $(this), $wrap = $this.closest('.input-group');
			$('#bidfurniture_file_id').val('');
			$this.prop('disabled', true);
			$wrap.find('.form-control').html('');
		});

		$(document).on('input', '#bidfurniture_file', function() {
			let $input = $(this), $form = $input.closest('form'), files = $input.prop('files');
			$input.closest('[for="bidfurniture_file"]').find('.form-control').text($input.val().split('\\').pop());
			
			let client = $form.find('#client').val(),
				bidfurniture = $form.find('#bidfurniture').val(),
				$uploaded = $form.find('#attachment-uploaded'),
				$uploaded_error = $form.find('#attachment-uploaded-error'),
				$upload_bar = $form.find('#attachment-upload-bar');

			$upload_bar.removeClass('d-none').addClass('d-flex');
			$uploaded.addClass('d-none');
			$uploaded_error.addClass('d-none');

			$upload_bar.find('.abort').on('click', function(e){
				if(upload_controller) {
					upload_controller.abort();
				}

				$uploaded.removeClass('d-none');
				$upload_bar.addClass('d-none').removeClass('d-flex');
		
				$input.prop('files', new DataTransfer().files);
				$input.closest('[for="bidfurniture_file"]').find('.form-control').text('');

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
					formData.append('client', client);
					formData.append('bidfurniture', bidfurniture);

					if(upload_controller) {
						upload_controller.abort();
					}

					upload_controller = new AbortController();

					fetch(API.root+"/v1/bidfurniture/chunk-upload", {
						method: "POST",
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
							$uploaded.find('#bidfurniture_file_id').val(response.data.file_id);
							$uploaded.find('#bidfurniture_remove_file').prop('disabled', false);
							$uploaded.find('.form-control').text(response.data.filename);

							get_bidfurniture_info(client, bidfurniture, false);

							setTimeout(function(){
								$uploaded.removeClass('d-none');
								$upload_bar.addClass('d-none').removeClass('d-flex');
								$input.prop('files', new DataTransfer().files);
								$input.closest('[for="bidfurniture_file"]').find('.form-control').text('');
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

				const url = buildGetUrl(API.root+"/v1/bidfurniture/check-uploaded-chunks", {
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

		$('.bidfurniture-hide').on('click', function(e){
			let $this = $(this),
				client = $this.data('client'),
				bidfurniture = $this.data('bidfurniture'),
				bidfurniture_title = $this.data('bidfurnitureTitle'),
				$bidfurniture = $this.closest('.bidfurniture-item');

			if(confirm('Ẩn/Hiện "'+bidfurniture_title+'" ?')) {
				$this.prop('disabled', true);
				fetch(API.root+"/v1/bidfurniture/toggle-hide", {
					method: "POST",
					headers: {
						"Content-Type": "application/json",
						"X-WP-Nonce": API.nonce // gửi theo để trong php có thông tin wp user đang đăng nhập
					},
					body: JSON.stringify({
						client: client,
						bidfurniture: bidfurniture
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
						$bidfurniture.addClass('active');
					} else if(response.data.status===-1) {
						$bidfurniture.removeClass('active');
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
						console.log(error.message);
					}
				})
				.finally(() => {
					$this.prop('disabled', false);
				});
			}
		});

		$('.bidfurniture-toggle').on('click', function(e){
			let $this = $(this),
				client = $this.data('client'),
				bidfurniture = $this.data('bidfurniture'),
				bidfurniture_title = $this.data('bidfurnitureTitle'),
				$bidfurniture = $this.closest('.bidfurniture-item');

			if(confirm((($bidfurniture.hasClass('removed'))?'Sử dụng "':'Loại bỏ "')+bidfurniture_title+'" ?')) {
				$this.prop('disabled', true);
				fetch(API.root+"/v1/bidfurniture/toggle", {
					method: "POST",
					headers: {
						"Content-Type": "application/json",
						"X-WP-Nonce": API.nonce // gửi theo để trong php có thông tin wp user đang đăng nhập
					},
					body: JSON.stringify({
						client: client,
						bidfurniture: bidfurniture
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
						$bidfurniture.addClass('removed');
					} else if(response.data.status===-1) {
						$bidfurniture.removeClass('removed');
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
						console.log(error.message);
					}
				})
				.finally(() => {
					$this.prop('disabled', false);
				});
			}
		});

		$(document).on('click', '.bidfurniture_file_upload_button', function(e){
			e.preventDefault();
			let $wrap = $(this).closest('.bidfurniture-file-upload-wrap'),
				$bidfurniture_file = $wrap.find('.bidfurniture_file'),
				$file_preview = $wrap.find('.file_preview'),
				attachmentId = $bidfurniture_file.val();

			let mediaUploader = wp.media({
				title: 'Chọn hoặc upload file',
				button: {
					text: 'Chọn file'
				},
				multiple: false
			});

			mediaUploader.on('open', function () {
				if (attachmentId) {
					let selection = mediaUploader.state().get('selection');
					let attachment = wp.media.attachment(attachmentId);

					attachment.fetch();
					selection.reset([attachment]);
				}
			});

			mediaUploader.on('select', function () {
				const attachment = mediaUploader.state().get('selection').first().toJSON();

				$bidfurniture_file.val(attachment.id);

				$file_preview.find('.filename').text(attachment.filename);
				$file_preview.find('.fileremove').removeClass('hide');
			});

			mediaUploader.open();
		});

		$(document).on('click', '.bidfurniture-file-upload-wrap .fileremove', function(e){
			e.preventDefault();
			let $wrap = $(this).closest('.bidfurniture-file-upload-wrap'),
				$bidfurniture_file = $wrap.find('.bidfurniture_file'),
				$file_preview = $wrap.find('.file_preview');
			$bidfurniture_file.val('');
			$file_preview.find('.filename').text('');
			$file_preview.find('.fileremove').addClass('hide');
		});

		$(".bidfurniture-sortable").each(function(){
			let $sortable = $(this);
			if($sortable.find('.bidfurniture-item').length>1) {
				$sortable.sortable({
					zIndex: 1022,
					handle: '.bidfurniture-thumbnail',
					placeholder: "col-lg-3 col-md-6 mb-4 bg-secondary",
					update: function( event, ui ) {
						let $list = $(event.target),
							$items = $list.find('.bidfurniture-item'),
							ids = [];
						$.each($items, function(){
							ids.push($(this).data('id'));
						});

						fetch(API.root+"/v1/bidfurniture/sort", {
							method: "POST",
							headers: {
								"Content-Type": "application/json",
								"X-WP-Nonce": API.nonce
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
				$bidfurniture_items = $('.bidfurniture-item-'+id);

			$bidfurniture_items.each(function(item) {
				let $item = $(this),
					$btns = $item.find('.arrange-item'),
					$items_wrap = $item.closest('.items'),
					$items = $items_wrap.find('.bidfurniture-item'),
					ids = [];

				$items.each(function(){
					ids.push($(this).data('id'));
				});

				$btns.prop('disabled', true);
				$btns.removeClass('btn-warning').addClass('btn-secondary');
				
				fetch(API.root+"/v1/bidfurniture/arrange-item", {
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