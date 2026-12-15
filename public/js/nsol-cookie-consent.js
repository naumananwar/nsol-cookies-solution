(function () {
	'use strict';

	if (typeof nsolCookies === 'undefined') return;

	var config = nsolCookies.settings || {};
	var texts = nsolCookies.texts || {};
	var categories = nsolCookies.categories || [];

	var banner = document.getElementById('nsol-cookie-banner');
	var overlay = document.getElementById('nsol-banner-overlay');
	var preferences = document.getElementById('nsol-cookie-preferences');
	var showAgain = document.getElementById('nsol-cookie-show-again');

	var consentGiven = getCookie('nsol_cookie_consent');

	function init() {
		if (!banner) return;

		if (consentGiven) {
			try {
				var parsed = JSON.parse(consentGiven);
				applyConsent(parsed);
			} catch (e) {
				showBanner();
			}
		} else {
			if (config.consent_mode === 'opt_out') {
				autoOptOutConsent();
			} else {
				showBanner();
			}
		}

		bindEvents();
	}

	function bindEvents() {
		var acceptBtn = document.getElementById('nsol-accept-all');
		var declineBtn = document.getElementById('nsol-decline-all');
		var settingsBtn = document.getElementById('nsol-open-settings');
		var saveBtn = document.getElementById('nsol-save-preferences');
		var closeBtn = document.getElementById('nsol-banner-close');
		var prefClose = document.getElementById('nsol-preferences-close');
		var modalOverlay = document.querySelector('.nsol-modal-overlay');

		if (acceptBtn) acceptBtn.addEventListener('click', function () { handleConsent('accept_all', getAllCategories()); });
		if (declineBtn) declineBtn.addEventListener('click', function () { handleConsent('decline_all', {}); });
		if (settingsBtn) settingsBtn.addEventListener('click', openPreferences);
		if (saveBtn) saveBtn.addEventListener('click', savePreferences);
		if (closeBtn) closeBtn.addEventListener('click', dismissBanner);
		if (prefClose) prefClose.addEventListener('click', closePreferences);
		if (modalOverlay) modalOverlay.addEventListener('click', closePreferences);
		if (showAgain) showAgain.addEventListener('click', function () { showBanner(); if (banner) banner.scrollIntoView({ behavior: 'smooth' }); });

		if (config.close_on_click_outside && overlay) {
			overlay.addEventListener('click', dismissBanner);
		}

		if (config.auto_accept) {
			window.addEventListener('scroll', function onScroll() {
				if (window.scrollY > 100) {
					window.removeEventListener('scroll', onScroll);
					if (!getCookie('nsol_cookie_consent')) {
						handleConsent('accept_all', getAllCategories());
					}
				}
			});
		}

		if (typeof window.ConsentManager !== 'undefined') {
			window.ConsentManager.setConsentCallback(function (consentData) {
				if (preferences) preferences.style.display = 'none';
			});
		}
	}

	function showBanner() {
		if (!banner) return;
		banner.style.display = 'block';
		if (overlay) overlay.style.display = 'block';
		if (showAgain) showAgain.style.display = 'none';

		requestAnimationFrame(function () {
			banner.classList.add('nsol-visible');
		});
	}

	function dismissBanner() {
		if (!banner) return;
		banner.style.display = 'none';
		if (overlay) overlay.style.display = 'none';
		if (showAgain) showAgain.style.display = 'flex';
	}

	function openPreferences() {
		if (!preferences) return;
		dismissBanner();
		preferences.style.display = 'flex';
		document.body.style.overflow = 'hidden';
	}

	function closePreferences() {
		if (!preferences) return;
		preferences.style.display = 'none';
		document.body.style.overflow = '';
		if (!getCookie('nsol_cookie_consent') && showAgain) {
			showAgain.style.display = 'flex';
		}
	}

	function handleConsent(action, consentData) {
		var data = {
			action: 'nsol_consent',
			nonce: nsolCookies.nonce,
			consent: consentData,
			action_taken: action,
			page_url: window.location.href,
			expiry: config.consent_expiry || 365
		};

		var xhr = new XMLHttpRequest();
		xhr.open('POST', nsolCookies.ajaxUrl, true);
		xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
		xhr.onload = function () {
			if (xhr.status >= 200 && xhr.status < 400) {
				try {
					var response = JSON.parse(xhr.responseText);
					if (response.success) {
						applyConsent({ consent: consentData, timestamp: new Date().toISOString(), version: nsolCookies.version });
						if (banner) { banner.style.display = 'none'; if (overlay) overlay.style.display = 'none'; }
						if (showAgain) showAgain.style.display = 'flex';
						if (preferences) { preferences.style.display = 'none'; document.body.style.overflow = ''; }
					}
				} catch (e) {}
			}
		};
		xhr.send(serialize(data));
	}

	function savePreferences() {
		var toggles = document.querySelectorAll('.nsol-category-toggle');
		var consentData = {};
		toggles.forEach(function (toggle) {
			var cat = toggle.getAttribute('data-category');
			if (toggle.checked) {
				consentData[cat] = true;
			}
		});
		if (Object.keys(consentData).length === 0) {
			consentData = getAllCategories();
		}
		handleConsent('save_preferences', consentData);
	}

	function applyConsent(consentObj) {
		var data = consentObj.consent || consentObj;
		if (typeof data !== 'object') return;

		blockScripts(data);

		if (typeof window.ConsentManager !== 'undefined') {
			window.ConsentManager.setConsent(data);
		}

		fireConsentEvent(data);
	}

	function blockScripts(consentData) {
		if (!config.block_scripts) return;
		if (!consentData || Object.keys(consentData).length === 0) return;

		var allowedCategories = Object.keys(consentData).filter(function (k) { return consentData[k]; });
		var blockedScripts = [];

		categories.forEach(function (cat) {
			if (allowedCategories.indexOf(cat.slug) === -1 && cat.scripts && cat.scripts.length) {
				blockedScripts = blockedScripts.concat(cat.scripts);
			}
		});

		if (blockedScripts.length) {
			var tagManager = document.querySelectorAll('script[data-cookie-category]');
			tagManager.forEach(function (script) {
				var cat = script.getAttribute('data-cookie-category');
				if (allowedCategories.indexOf(cat) > -1) {
					var newScript = document.createElement('script');
					if (script.src) {
						newScript.src = script.src;
					} else {
						newScript.textContent = script.textContent || script.innerText;
					}
					newScript.setAttribute('data-cookie-consent', 'loaded');
					Array.from(script.attributes).forEach(function (attr) {
						if (attr.name !== 'data-cookie-category' && attr.name !== 'src' && attr.name !== 'type') {
							newScript.setAttribute(attr.name, attr.value);
						}
					});
					script.parentNode.replaceChild(newScript, script);
				}
			});
		}
	}

	function fireConsentEvent(data) {
		var event = new CustomEvent('nsolConsentUpdated', {
			detail: { consent: data, timestamp: new Date().toISOString() }
		});
		document.dispatchEvent(event);
	}

	function getAllCategories() {
		var all = {};
		categories.forEach(function (cat) {
			all[cat.slug] = true;
		});
		return all;
	}

	function autoOptOutConsent() {
		var all = getAllCategories();
		handleConsent('accept_all', all);
	}

	function getCookie(name) {
		var match = document.cookie.match(new RegExp('(^| )' + name + '=([^;]+)'));
		return match ? decodeURIComponent(match[2]) : null;
	}

	function serialize(obj) {
		var str = [];
		for (var p in obj) {
			if (obj.hasOwnProperty(p)) {
				str.push(encodeURIComponent(p) + '=' + encodeURIComponent(typeof obj[p] === 'object' ? JSON.stringify(obj[p]) : obj[p]));
			}
		}
		return str.join('&');
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', init);
	} else {
		init();
	}

	window.NSOLCookieConsent = {
		showBanner: showBanner,
		openPreferences: openPreferences,
		closePreferences: closePreferences,
		acceptAll: function () { handleConsent('accept_all', getAllCategories()); },
		declineAll: function () { handleConsent('decline_all', {}); },
		savePreferences: savePreferences,
		getConsent: function () {
			var c = getCookie('nsol_cookie_consent');
			return c ? JSON.parse(c) : null;
		},
		getCategories: function () { return categories; }
	};
})();
