/* CSRF: attach token to all same-origin admin AJAX + form submits. */
function pjCsrfToken(){var m=document.querySelector('meta[name="csrf-token"]');return m?m.getAttribute("content"):"";}
 
(function(){
	if (typeof jQuery === 'undefined') { return; }
	jQuery.ajaxPrefilter(function (options) {
		if (options.crossDomain) { return; }
		var t = pjCsrfToken(); if (!t) { return; }
		options.headers = options.headers || {};
		options.headers['X-CSRF-Token'] = t;
	});
 
	function pjAttachCsrf(form) {
		var m = (form.getAttribute('method') || 'get').toLowerCase();
		if (m !== 'post') { return; }
		var t = pjCsrfToken();
 
		if (t && !form.querySelector('input[name="csrf_token"]')) {
			var i = document.createElement('input');
			i.type = 'hidden'; i.name = 'csrf_token'; i.value = t;
			form.appendChild(i);
		}
	}
 
	jQuery(document).on('submit', 'form', function () { pjAttachCsrf(this); });
 
	/* jQuery Validate (and other code) call the native HTMLFormElement.submit(),
	   which does NOT fire the delegated 'submit' handler above. Wrap it so the
	   CSRF token is still injected on programmatic submits. */
 
	if (window.HTMLFormElement && HTMLFormElement.prototype && !HTMLFormElement.prototype.__pjCsrfWrapped) {
		var pjNativeSubmit = HTMLFormElement.prototype.submit;
 
		HTMLFormElement.prototype.submit = function () {
			try { pjAttachCsrf(this); } catch (e) {}
			return pjNativeSubmit.apply(this, arguments);
		};
 
		HTMLFormElement.prototype.__pjCsrfWrapped = true;
	}
})();

var vrApp = vrApp || {};
(function ($, undefined) {
	$(function () {
		$(".pj-table tbody tr").hover(
			function () {
				$(this).addClass("pj-table-row-hover");
			}, 
			function () {
				$(this).removeClass("pj-table-row-hover");
			}
		);
		$(".pj-button").hover(
			function () {
				$(this).addClass("pj-button-hover");
			}, 
			function () {
				$(this).removeClass("pj-button-hover");
			}
		);
		$(".pj-checkbox").hover(
				function () {
					$(this).addClass("pj-checkbox-hover");
				}, 
				function () {
					$(this).removeClass("pj-checkbox-hover");
				}
			);
		$("#content").on("click", ".notice-close", function (e) {
			if (e && e.preventDefault) {
				e.preventDefault();
			}
			$(this).closest(".notice-box").fadeOut();
			return false;
		});
		
		$("html").on("click", "*", function (e) {
			if ($(this).hasClass("dropdown-toggle")) {
				$(this).toggleClass("dropdown-closed").siblings("ul").toggle();
				e.preventDefault();
				return false;
			}

			$(".dropdown-nav")
				.find(".dropdown-toggle").addClass("dropdown-closed")
				.end()
				.find("ul").hide();
		});
	});
})(jQuery);
/* White-space validation: spaces-only values are never valid; meaningful inner spaces are untouched. */
(function ($) {
	if (!$) { return; }
	var WS = '[\\s\\u00A0\\u1680\\u180E\\u2000-\\u200F\\u2028-\\u202F\\u205F-\\u2064\\u3000\\uFEFF]';
	var reTrim = new RegExp('^' + WS + '+|' + WS + '+$', 'g');
	function blankMsg() { var m = document.querySelector('meta[name="vr-blank-msg"]'); return m ? m.getAttribute('content') : ''; }
	function isTextField(el) {
		var t = (el.type || '').toLowerCase();
		return el.nodeName === 'TEXTAREA' ? !$(el).hasClass('mceEditor') : (el.nodeName === 'INPUT' && /^(text|email|tel|url|search)$/.test(t));
	}
	$(function () {
		if ($.validator) {
			var req = $.validator.methods.required;
			$.validator.methods.required = function (value, element, param) {
				if (element.nodeName.toLowerCase() !== 'select' && !this.checkable(element) && typeof value === 'string') { value = value.replace(reTrim, ''); }
				return req.call(this, value, element, param);
			};
			$.validator.addMethod('notblank', function (value, element) {
				return this.optional(element) && value.length === 0 ? true : (value.length === 0 || value.replace(reTrim, '').length > 0);
			}, function () { return blankMsg(); });
			$.validator.addClassRules('vr-text', { notblank: true });
		}
		$(document).on('focusin', 'input[type=text],input[type=email],input[type=tel],input[type=url],input[type=search],textarea', function () {
			if (isTextField(this) && !$(this).hasClass('no-vr-text')) { $(this).addClass('vr-text'); }
		});
	});
	$(document).on('blur', 'input,textarea', function () {
		if (!isTextField(this) || $(this).hasClass('no-vr-text')) { return; }
		var v = this.value, t = v.replace(reTrim, '');
		if (t.length > 0 && t !== v) { this.value = t; }
	});
	$(document).on('submit', 'form', function () {
		$(this).find('input,textarea').each(function () {
			if (!isTextField(this) || $(this).hasClass('no-vr-text')) { return; }
			var t = this.value.replace(reTrim, '');
			if (t.length > 0 && t !== this.value) { this.value = t; }
		});
	});
})(window.jQuery_1_8_2 || window.jQuery);
