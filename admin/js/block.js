(function (wp) {
	var el = wp.element.createElement;
	var registerBlockType = wp.blocks.registerBlockType;
	var __ = wp.i18n.__;

	registerBlockType('nsol-cookies/cookie-declaration', {
		title: __('Cookie Declaration', 'nsol-cookies-solution'),
		icon: 'privacy',
		category: 'widgets',
		attributes: {
			show_categories: { type: 'boolean', default: true },
			searchable: { type: 'boolean', default: true },
			compact: { type: 'boolean', default: false }
		},
		edit: function () {
			return el('div', { className: 'wp-block-nsol-cookies-cookie-declaration' });
		},
		save: function () {
			return null;
		}
	});

	registerBlockType('nsol-cookies/consent-preferences', {
		title: __('Consent Preferences', 'nsol-cookies-solution'),
		icon: 'admin-settings',
		category: 'widgets',
		edit: function () {
			return el('div', { className: 'wp-block-nsol-cookies-consent-preferences' });
		},
		save: function () {
			return null;
		}
	});

	registerBlockType('nsol-cookies/consent-status', {
		title: __('Consent Status', 'nsol-cookies-solution'),
		icon: 'yes-alt',
		category: 'widgets',
		attributes: {
			show_details: { type: 'boolean', default: true }
		},
		edit: function () {
			return el('div', { className: 'wp-block-nsol-cookies-consent-status' });
		},
		save: function () {
			return null;
		}
	});

	registerBlockType('nsol-cookies/privacy-shortcuts', {
		title: __('Privacy Shortcuts', 'nsol-cookies-solution'),
		icon: 'shield',
		category: 'widgets',
		attributes: {
			show_preferences: { type: 'boolean', default: true },
			show_policy: { type: 'boolean', default: true },
			show_declaration: { type: 'boolean', default: true }
		},
		edit: function () {
			return el('div', { className: 'wp-block-nsol-cookies-privacy-shortcuts' });
		},
		save: function () {
			return null;
		}
	});
})(window.wp);
