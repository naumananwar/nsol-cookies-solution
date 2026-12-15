(function ($) {
	'use strict';

	var nsol = nsolCookiesAdmin || {};

	$(function () {
		initColorPickers();
		initCategoryForm();
		initCookieForm();
		initDeleteActions();
		initClearLogs();
		initRunScanner();
		initResetSettings();
		initConsentDataView();
		initDesignNav();
		initBannerToggle();

		if (window.Chart && document.getElementById('nsol-consent-chart')) {
			loadConsentChart();
		}

		loadTodayConsents();
	});

	function initColorPickers() {
		$('.nsol-color-picker').wpColorPicker();
	}

	function initCategoryForm() {
		var $form = $('#nsol-category-form');
		if (!$form.length) return;

		$('#category-name').on('input', function () {
			var $slug = $('#category-slug');
			if (!$slug.data('manual')) {
				$slug.val(slugify($(this).val()));
			}
		});

		$('#category-slug').on('input', function () {
			$(this).data('manual', true);
		});

		$form.on('submit', function (e) {
			e.preventDefault();
			var data = $(this).serialize();
			data += '&action=nsol_save_category&nonce=' + nsol.nonce;

			$.post(nsol.ajaxUrl, data, function (response) {
				if (response.success) {
					showNotice('success', response.data.message);
					setTimeout(function () { location.reload(); }, 1000);
				} else {
					showNotice('error', response.data.message || nsol.i18n.error);
				}
			});
		});

		$(document).on('click', '.nsol-edit-category', function () {
			var $btn = $(this);
			$('#category-id').val($btn.data('id'));
			$('#category-name').val($btn.data('name'));
			$('#category-slug').val($btn.data('slug')).data('manual', true);
			$('#category-description').val($btn.data('description'));
			$('#category-priority').val($btn.data('priority'));
			$('#category-required').prop('checked', !!parseInt($btn.data('required')));
			$('#category-active').prop('checked', !!parseInt($btn.data('active')));
			$('#category-scripts').val($btn.data('scripts'));
			$('#nsol-cancel-category').show();
			$('html, body').animate({ scrollTop: $form.offset().top - 40 }, 400);
		});

		$('#nsol-cancel-category').on('click', function () {
			$form[0].reset();
			$('#category-id').val('');
			$(this).hide();
		});
	}

	function initCookieForm() {
		var $form = $('#nsol-cookie-form');
		if (!$form.length) return;

		$form.on('submit', function (e) {
			e.preventDefault();
			var data = $(this).serialize();
			data += '&action=nsol_save_cookie&nonce=' + nsol.nonce;

			$.post(nsol.ajaxUrl, data, function (response) {
				if (response.success) {
					showNotice('success', response.data.message);
					setTimeout(function () { location.reload(); }, 1000);
				} else {
					showNotice('error', response.data.message || nsol.i18n.error);
				}
			});
		});

		$(document).on('click', '.nsol-edit-cookie', function () {
			var $btn = $(this);
			$('#cookie-id').val($btn.data('id'));
			$('#cookie-name').val($btn.data('name'));
			$('#cookie-category').val($btn.data('category-id'));
			$('#cookie-provider').val($btn.data('provider'));
			$('#cookie-domain').val($btn.data('domain'));
			$('#cookie-description').val($btn.data('description'));
			$('#cookie-duration').val($btn.data('duration'));
			$('#cookie-type').val($btn.data('type'));
			$('#cookie-third-party').prop('checked', !!parseInt($btn.data('third-party')));
			$('#cookie-session').prop('checked', !!parseInt($btn.data('session')));
			$('#cookie-sensitive').prop('checked', !!parseInt($btn.data('sensitive')));
			$('#nsol-cancel-cookie').show();
			$('html, body').animate({ scrollTop: $form.offset().top - 40 }, 400);
		});

		$('#nsol-cancel-cookie').on('click', function () {
			$form[0].reset();
			$('#cookie-id').val('');
			$(this).hide();
		});
	}

	function initDeleteActions() {
		$(document).on('click', '.nsol-delete-category', function () {
			if (!confirm(nsol.i18n.confirmDelete)) return;
			var id = $(this).data('id');
			$.post(nsol.ajaxUrl, {
				action: 'nsol_delete_category',
				nonce: nsol.nonce,
				id: id
			}, function (response) {
				if (response.success) {
					showNotice('success', response.data.message);
					setTimeout(function () { location.reload(); }, 1000);
				}
			});
		});

		$(document).on('click', '.nsol-delete-cookie', function () {
			if (!confirm(nsol.i18n.confirmDelete)) return;
			var id = $(this).data('id');
			$.post(nsol.ajaxUrl, {
				action: 'nsol_delete_cookie',
				nonce: nsol.nonce,
				id: id
			}, function (response) {
				if (response.success) {
					showNotice('success', response.data.message);
					setTimeout(function () { location.reload(); }, 1000);
				}
			});
		});
	}

	function initClearLogs() {
		$('#nsol-clear-logs').on('click', function () {
			if (!confirm(nsol.i18n.confirmClearLogs)) return;
			$.post(nsol.ajaxUrl, {
				action: 'nsol_clear_logs',
				nonce: nsol.nonce
			}, function (response) {
				if (response.success) {
					showNotice('success', response.data.message);
					setTimeout(function () { location.reload(); }, 1000);
				}
			});
		});
	}

	function initRunScanner() {
		$('#nsol-run-scanner').on('click', function () {
			var $btn = $(this);
			var $progress = $('#nsol-scanner-progress');
			var $status = $('#nsol-scanner-status');
			var $fill = $('.nsol-progress-fill');

			$btn.prop('disabled', true).text(nsol.i18n.scanRunning);
			$progress.show();
			$fill.css('width', '10%');
			$status.text(nsol.i18n.scanRunning);

			$.post(nsol.ajaxUrl, {
				action: 'nsol_run_scanner',
				nonce: nsol.nonce
			}, function (response) {
				if (response.success) {
					$fill.css('width', '100%');
					$status.text(nsol.i18n.scanComplete + ' ' + response.data.cookies_found + ' cookies found on ' + response.data.pages_scanned + ' pages.');
					setTimeout(function () { location.reload(); }, 2000);
				} else {
					$status.text(nsol.i18n.error);
					$btn.prop('disabled', false).text('Start Scan');
				}
			}).fail(function () {
				$status.text(nsol.i18n.error);
				$btn.prop('disabled', false).text('Start Scan');
			});
		});
	}

	function initResetSettings() {
		$('#nsol-reset-settings').on('click', function () {
			if (!confirm(nsol.i18n.confirmReset)) return;
			$.post(nsol.ajaxUrl, {
				action: 'nsol_reset_settings',
				nonce: nsol.nonce
			}, function (response) {
				if (response.success) {
					showNotice('success', response.data.message);
					setTimeout(function () { location.reload(); }, 1500);
				}
			});
		});
	}

	function initConsentDataView() {
		$(document).on('click', '.nsol-view-consent-data', function () {
			var data = $(this).data('consent');
			if (typeof data === 'object') {
				data = JSON.stringify(data, null, 2);
			}
			$('#nsol-consent-data-display').text(data);
			$('#nsol-consent-data-modal').show();
		});

		$('.nsol-modal-close').on('click', function () {
			$(this).closest('.nsol-modal').hide();
		});

		$(window).on('click', function (e) {
			if ($(e.target).hasClass('nsol-modal')) {
				$('.nsol-modal').hide();
			}
		});
	}

	function initDesignNav() {
		$('.nsol-template-item').on('click', function () {
			$('.nsol-template-item').removeClass('active');
			$(this).addClass('active');
		});
	}

	function loadConsentChart() {
		$.post(nsol.ajaxUrl, {
			action: 'nsol_get_consent_stats',
			nonce: nsol.nonce
		}, function (response) {
			if (response.success && response.data.daily) {
				var data = response.data;
				var labels = [];
				var acceptData = [];
				var declineData = [];

				data.daily.forEach(function (item) {
					if (labels.indexOf(item.date) === -1) {
						labels.push(item.date);
					}
				});

				var acceptMap = {};
				var declineMap = {};
				data.daily.forEach(function (item) {
					if (item.action_taken === 'accept_all') acceptMap[item.date] = parseInt(item.count);
					else if (item.action_taken === 'decline_all') declineMap[item.date] = parseInt(item.count);
				});

				labels.forEach(function (label) {
					acceptData.push(acceptMap[label] || 0);
					declineData.push(declineMap[label] || 0);
				});

				var ctx = document.getElementById('nsol-consent-chart').getContext('2d');
				new Chart(ctx, {
					type: 'bar',
					data: {
						labels: labels.slice(0, 14).reverse(),
						datasets: [{
							label: 'Accepted',
							data: acceptData.slice(0, 14).reverse(),
							backgroundColor: '#4CAF50',
							borderRadius: 4
						}, {
							label: 'Declined',
							data: declineData.slice(0, 14).reverse(),
							backgroundColor: '#f44336',
							borderRadius: 4
						}]
					},
					options: {
						responsive: true,
						maintainAspectRatio: false,
						plugins: { legend: { position: 'top' } },
						scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
					}
				});
			}
		});
	}

	function loadTodayConsents() {
		var $el = $('#nsol-today-consents .nsol-stat-value');
		if (!$el.length) return;
		$.post(nsol.ajaxUrl, {
			action: 'nsol_get_consent_stats',
			nonce: nsol.nonce
		}, function (response) {
			if (response.success && response.data.today !== undefined) {
				$el.text(response.data.today);
			}
		});
	}

	function showNotice(type, message) {
		var $area = $('.nsol-notice-area');
		var noticeClass = type === 'success' ? 'notice-success' : 'notice-error';
		var $notice = $('<div class="notice ' + noticeClass + ' is-dismissible"><p>' + message + '</p></div>');
		$area.html($notice);
		$notice.delay(4000).slideUp(300, function () { $(this).remove(); });
	}

	function initBannerToggle() {
		var $toggle = $('#nsol-toggle-banner');
		var $wrap = $toggle.closest('.nsol-toggle-wrap');
		var $status = $('#nsol-toggle-status');
		if (!$toggle.length) return;

		$toggle.on('change', function () {
			var on = $(this).is(':checked');
			$wrap.toggleClass('nsol-disabled', !on);
			$status.toggleClass('nsol-off', !on).text(on ? 'Active' : 'Disabled');
		});
	}

	function initPositionCards() {
		$('.nsol-pos-card').on('click', function () {
			$('.nsol-pos-card').removeClass('active');
			$(this).addClass('active');
			$(this).find('input[type="radio"]').prop('checked', true);
		});
	}
	$(function () { initPositionCards(); });

	function slugify(text) {
		return text.toString().toLowerCase().trim()
			.replace(/\s+/g, '-')
			.replace(/[^\w\-]+/g, '')
			.replace(/\-\-+/g, '-')
			.replace(/^-+/, '')
			.replace(/-+$/, '');
	}
})(jQuery);
