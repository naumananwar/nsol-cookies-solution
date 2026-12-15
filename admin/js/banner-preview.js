(function ($) {
	'use strict';

	$(function () {
		$('#nsol-preview-banner').on('click', function () {
			var $form = $('#nsol-design-form');
			var settings = {};

			$form.find('input, select, textarea').each(function () {
				var $el = $(this);
				var name = $el.attr('name');
				if (!name || name.indexOf('nsol_cookies_settings') === -1) return;

				var parts = name.replace('nsol_cookies_settings[', '').replace(']', '').split('[');
				if (parts.length !== 2) return;

				var section = parts[0];
				var key = parts[1].replace(']', '');
				if (!settings[section]) settings[section] = {};
				var val = $el.is(':checkbox') ? ($el.is(':checked') ? '1' : '0') : $el.val();
				settings[section][key] = val;
			});

			$.post(nsolCookiesAdmin.ajaxUrl, {
				action: 'nsol_preview_banner',
				nonce: nsolCookiesAdmin.nonce,
				settings: JSON.stringify(settings)
			}, function (html) {
				var $preview = $('#nsol-live-preview-area');
				$preview.html(html);
				$preview.find('.nsol-cookie-banner').css({
					position: 'relative',
					zIndex: '1',
					display: 'block',
					opacity: '1',
					transform: 'none'
				});
				$preview.find('.nsol-banner-overlay').hide();
			});
		});
	});
})(jQuery);
