document.addEventListener('DOMContentLoaded', function(e){
	const chunkSize = 2* 1024 * 1024; // 2MB

	jQuery(function($){

		$('#cprogress-data').on('show.bs.modal', function (event) {
			let $modal = $(this),
				$button = $(event.relatedTarget)
				,$body = $modal.find('.modal-body')
				,cprogress = $button.data('cprogress')
				,cprogress_title = $button.data('cprogress-title')
				;

			$('#cprogress-data-label').text(cprogress_title);
			$button.prop('disabled', true);

			const url = buildGetUrl(API.root+"/v1/cprogress/data", {
				id: cprogress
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
					$body.html('Không thể kết nối tới máy chủ. Vui lòng kiểm tra đường truyền.');
				}
				alert(error.message);
			})
			.finally(() => {
				$button.prop('disabled', false);
			});
		}).on('hidden.bs.modal', function (e) {
			let $modal = $(this),
				$body = $modal.find('.modal-body');

			$('#cprogress-data-label').text('');
			$body.html('Đang tải...');
		});

		$(document).on('click', 'button.addlink', function(e){
			let $this = $(this)
				,op = $this.data('op')
				,parent_slug = $this.data('parent-slug')
				,client = $('#client').val()
				,cprogress = $('#cprogress').val()
				;
			//console.log(parent_slug);
			$this.prop('disabled', true);
			
			fetch(API.root+"/v1/cprogress/addlink", {
				method: "POST",
				headers: {
					"Content-Type": "application/json",
					"X-WP-Nonce": API.nonce
				},
				body: JSON.stringify({
					op:op,
					parent_slug:parent_slug,
					client:client,
					cprogress:cprogress
				})
			})
			.then(response => {
				if (!response.ok) {
					alert("Network response was not ok " + response.statusText);
				}
				return response.json(); // chuyển kết quả thành JSON
			})
			.then(data => {
				if(data['code']==1) {
					$('#cprogress_link'+op).val(data['data']['folder']['url']);
				} else {
					alert('Lỗi');
					$this.prop('disabled', false);
				}
			})
			.catch(error => {
				alert('Lỗi');
				$this.prop('disabled', false);
			});
		});

		let uploadId = '';
		let upload_controller = null;
		
		$('#edit-cprogress').on('show.bs.modal', function (event) {
			let $modal = $(this),
				$button = $(event.relatedTarget)
				,$body = $modal.find('.modal-body')
				,client = $button.data('client')
				,cprogress = $button.data('cprogress')
				,cprogress_title = $button.data('cprogress-title')
				;

			$button.prop('disabled', true);
			$('#edit-cprogress-label').text(cprogress_title);

			const url = buildGetUrl(API.root+"/v1/cprogress/get_edit_form", {
				client: client,
				cprogress: cprogress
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

				if($('#processing_request_text_settings').length) {
					wp.editor.initialize("processing_request_text", JSON.parse($('#processing_request_text_settings').val()));
				}
			})
			.catch(error => {
				// Phân phối xử lý dựa trên mã lỗi HTTP
				if (error.status === 401) {
					$body.text('Hết phiên đăng nhập. Vui lòng đăng nhập lại!');
				} else if (error.status === 403) {
					// Xử lý khi bị chặn bởi permission_callback
					$body.text(`Từ chối truy cập [${error.code}]: Bạn không có quyền.`);
				} else if (error.status === 404) {
					$body.text('Tham số không tồn tại hoặc đã bị xóa!');
				} else if (!error.status) {
					// Lỗi không có trạng thái HTTP thường là lỗi rớt mạng (Network Error) hoặc chặn CORS
					$body.text('Không thể kết nối tới máy chủ. Vui lòng kiểm tra đường truyền.');
				}
			})
			.finally(() => {
				//console.log('Hoàn thành tiến trình gọi API.');
				// Nơi lý tưởng nhất để tắt màn hình Loading
				$button.prop('disabled', false);
			});
		}).on('hidden.bs.modal', function (e) {
			let $modal = $(this),
				$body = $modal.find('.modal-body');

			wp.editor.remove('required_content');
			if($('#processing_request_text_settings').length) {
				wp.editor.remove('processing_request_text');
			}

			$('#edit-cprogress-label').text('');
			$body.html('');

			if(upload_controller) {
				upload_controller.abort();
			}
		});

		function get_cprogress_info(client, cprogress, save=true) {
			fetch(API.root+"/v1/cprogress/info", {
				method: "POST",
				headers: {
					"Content-Type": "application/json",
					"X-WP-Nonce": API.nonce
				},
				body: JSON.stringify({
					client:client,
					cprogress:cprogress
				})
			})
			.then(response => {
				if (!response.ok) {
					alert("Network response was not ok " + response.statusText);
				}
				return response.json(); // chuyển kết quả thành JSON
			})
			.then(response => {

				$('.cprogress-'+cprogress+' .required-content').html(response.data['required_content']);
				$('.cprogress-'+cprogress+' .zalo-link').html(response.data['zalo']);
				$('.cprogress-'+cprogress+' .attachment-download').html(response.data['attachment']);
				$('.cprogress-'+cprogress+' .cprogress-info').html(response.data['info']);
				$('.cprogress-'+cprogress+' .cprogress-required').html(response.data['required']);
				$('.cprogress-'+cprogress+' .cprogress-received').html(response.data['received']);
				$('.cprogress-'+cprogress+' .cprogress-completed').html(response.data['completed']);
				$('.cprogress-'+cprogress+' .cprogress-sent').html(response.data['sent']);

				if(response.data['processing_request']=='on') {
					$('.cprogress-'+cprogress+' .processing-request').removeClass('d-none');
				} else {
					$('.cprogress-'+cprogress+' .processing-request').addClass('d-none');
				}

				new bootstrap.Popover($('.cprogress-'+cprogress+' .processing-request').get(0), {
					html: true,
					sanitize: false,
					content: response.data['processing_request_text']
				});

				// ✅ Sau khi nội dung được thêm vào DOM, khởi tạo popover mới
				$('.cprogress-'+cprogress+' .required-content [data-bs-toggle="popover"]').each(function() {
					new bootstrap.Popover(this, {
						html: true,
						sanitize: false, // ⚠️ Bắt buộc tắt sanitize ở đây
					});
				});
				
				if(save) {
					$('#edit-cprogress .btn-close').trigger('click');
				}
			});
		}

		$(document).on('submit', '#frm-edit-cprogress', function(e){
			e.preventDefault();
			let $form = $(this)
				,formData = new FormData($form[0])
				,$button = $form.find('[type="submit"]')
				,$response = $('#edit-cprogress-response')
				;
			$button.prop('disabled', true);

			fetch(API.root+"/v1/cprogress/update", {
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
				get_cprogress_info(formData.get('client'), formData.get('cprogress'));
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
				alert(error.message);
			})
			.finally(()=>{
				$button.prop('disabled', false);
			});
		});

		$(document).on('click', '#cprogress_remove_attachment', function(e){
			e.preventDefault();
			let $this = $(this), $wrap = $this.closest('.input-group');
			$('#cprogress_attachment_id').val('');
			$this.prop('disabled', true);
			$wrap.find('.form-control').html('');
		});

		$(document).on('input', '#cprogress_attachment', function() {
			let $input = $(this), $form = $input.closest('form'), files = $input.prop('files');
			$input.closest('[for="cprogress_attachment"]').find('.form-control').text($input.val().split('\\').pop());
			
			let client = $form.find('#client').val(),
				cprogress = $form.find('#cprogress').val(),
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
				$input.closest('[for="cprogress_attachment"]').find('.form-control').text('');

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
					formData.append('cprogress', cprogress);

					if (upload_controller) {
						upload_controller.abort();
					}
					upload_controller = new AbortController();

					fetch(API.root+"/v1/cprogress/chunk_upload", {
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
							$upload_bar.find('.percent').text("Network response was not ok " + response.statusText);
							upload_controller.abort();
						}
						return response.json(); // chuyển kết quả thành JSON
					})
					.then(data => {
						chunkIndex++;
						let percent = Math.floor((chunkIndex / totalChunks) * 100);
						
						$upload_bar.find('.progress').attr('aria-valuenow', percent);
						$upload_bar.find('.progress-bar').css('width', percent+'%');
						$upload_bar.find('.percent').text(percent+'%');
						
						uploadNext(uploadedChunks);

						if(data.completed) {
							$uploaded.find('#cprogress_attachment_id').val(data.attachment_id);
							$uploaded.find('#cprogress_remove_attachment').prop('disabled', false);
							$uploaded.find('.form-control').text(data.filename);

							get_cprogress_info(client, cprogress, false);

							setTimeout(function(){
								$uploaded.removeClass('d-none');
								$upload_bar.addClass('d-none').removeClass('d-flex');
								$input.prop('files', new DataTransfer().files);
								$input.closest('[for="cprogress_attachment"]').find('.form-control').text('');
							},1000);

						} else if (chunkIndex == totalChunks) {
							$uploaded_error.html(data.msg);
							$uploaded_error.removeClass('d-none');
						}
					})
					.catch(error => {
						$upload_bar.find('.percent').text(error);
					});
				}
				
				// Gọi để kiểm tra chunk đã upload (resume)
				fetch(API.root+"/v1/cprogress/check_uploaded_chunks", {
					method: "POST",
					headers: {
						"Content-Type": "application/json",
						"X-WP-Nonce": API.nonce // gửi theo để trong php có thông tin wp user đang đăng nhập
					},
					body: JSON.stringify({
						uploadId:uploadId
					})
				})
				.then(response => {
					if (!response.ok) {
						$upload_bar.find('.percent').text("Network response was not ok " + response.statusText);
					}
					return response.json(); // chuyển kết quả thành JSON
				})
				.then(data => {
					//console.log(data);
					if (Array.isArray(data)) {
						uploadNext(data);
					} else {
						uploadNext([]);
					}
				})
				.catch(error => {
					$upload_bar.find('.percent').text('Lỗi khi kiểm tra tệp đang tải lên.');
					upload_controller.abort();
				});
			}
		});

		$('.cprogress-toggle').on('click', function(e){
			let $this = $(this),
				client = $this.data('client'),
				cprogress = $this.data('cprogress'),
				cprogress_title = $this.data('cprogressTitle'),
				$cprogress = $this.closest('.cprogress-item');

			if(confirm((($cprogress.hasClass('removed'))?'Sử dụng "':'Loại bỏ "')+cprogress_title+'" ?')) {
				$this.prop('disabled', true);
				fetch(API.root+"/v1/cprogress/toggle", {
					method: "POST",
					headers: {
						"Content-Type": "application/json",
						"X-WP-Nonce": API.nonce // gửi theo để trong php có thông tin wp user đang đăng nhập
					},
					body: JSON.stringify({
						client: client,
						cprogress: cprogress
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
						$cprogress.addClass('removed');
					} else if(response.data.status===-1) {
						$cprogress.removeClass('removed');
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

		$('.cprogress-hide').on('click', function(e){
			let $this = $(this),
				client = $this.data('client'),
				cprogress = $this.data('cprogress'),
				cprogress_title = $this.data('cprogressTitle'),
				$cprogress = $this.closest('.cprogress-item');

			if(confirm('Ẩn/Hiện "'+cprogress_title+'" ?')) {
				$this.prop('disabled', true);
				fetch(API.root+"/v1/cprogress/toggle-hide", {
					method: "POST",
					headers: {
						"Content-Type": "application/json",
						"X-WP-Nonce": API.nonce // gửi theo để trong php có thông tin wp user đang đăng nhập
					},
					body: JSON.stringify({
						client: client,
						cprogress: cprogress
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
						$cprogress.addClass('active');
					} else if(response.data.status===-1) {
						$cprogress.removeClass('active');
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
		
		$(document).on('click', '.cprogress-attachment-delete', function(e){
			let $button = $(this),
				option = $button.data('option'),
				client = parseInt($button.data('client')),
				cprogress = parseInt($button.data('cprogress')),
				attachment = parseInt($button.data('attachment')),
				basename = $button.data('basename');

			if(confirm('Xóa file "'+basename+'"?')) {
				$button.prop('disabled', true);
				fetch(API.root+"/v1/cprogress/attachment-delete", {
					method: "DELETE",
					headers: {
						"Content-Type": "application/json",
						"X-WP-Nonce": API.nonce
					},
					body: JSON.stringify({
						option: option,
						client: client,
						cprogress: cprogress,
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
					get_cprogress_info(client, cprogress);
					$('.attachment-wrap-'+attachment).remove();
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

		$(".cprogress-sortable").each(function(){
			let $sortable = $(this);
			if($sortable.find('.cprogress-item').length>1) {
				$sortable.sortable({
					zIndex: 1022,
					handle: '.cprogress-thumbnail',
					placeholder: "col-lg-3 col-md-6 mb-4 bg-secondary",
					update: function( event, ui ) {
						let $list = $(event.target),
							$items = $list.find('.cprogress-item'),
							ids = [];
						$.each($items, function(){
							ids.push($(this).data('id'));
						});

						fetch(API.root+"/v1/cprogress/sort", {
							method: "POST",
							headers: {
								"Content-Type": "application/json",
								"X-WP-Nonce": API.nonce // gửi theo để trong php có thông tin wp user đang đăng nhập
							},
							body: JSON.stringify({
								ids:ids
							})
						})
						// 1. .then() đầu tiên: Kiểm tra phản hồi từ Server (HTTP Status)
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
						// 2. .then() thứ hai: Nhận dữ liệu sạch sau khi parse thành công
						.then(response => {
							//console.log(response);
						})
						// 3. .catch(): Trạm xử lý lỗi tập trung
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
						})
						// 4. .finally(): Luôn luôn chạy bất kể thành công hay thất bại
						.finally(() => {
							
						});
					}
				});
			}
		});

		$(document).on('click', '.arrange-item', function(e){
			let $button = $(this),
				id = $button.data('id'),
				direction = $button.data('direction'),
				$cprogress_items = $('.cprogress-item-'+id);

			$cprogress_items.each(function(item) {
				let $item = $(this),
					$btns = $item.find('.arrange-item'),
					$items_wrap = $item.closest('.items'),
					$items = $items_wrap.find('.cprogress-item'),
					ids = [];

				$items.each(function(){
					ids.push($(this).data('id'));
				});

				$btns.prop('disabled', true);
				$btns.removeClass('btn-warning').addClass('btn-secondary');
				
				fetch(API.root+"/v1/cprogress/arrange-item", {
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