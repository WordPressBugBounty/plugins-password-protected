/* global ppMarketing, jQuery */
(function ($) {
	'use strict';

	var lightboxState = {
		items: [],
		index: 0,
	};

	function copyText(text) {
		if (navigator.clipboard && navigator.clipboard.writeText) {
			return navigator.clipboard.writeText(text);
		}

		var $temp = $('<textarea readonly style="position:absolute;left:-9999px;"></textarea>');
		$temp.val(text);
		$('body').append($temp);
		$temp[0].select();
		try {
			document.execCommand('copy');
			return Promise.resolve();
		} catch (e) {
			return Promise.reject(e);
		} finally {
			$temp.remove();
		}
	}

	function iconUrl(name) {
		return (ppMarketing.iconsBase || '') + name + '.svg';
	}

	function ensureLightbox() {
		var $box = $('#pp-promo-lightbox');
		if ($box.length) {
			return $box;
		}

		$box = $(
			'<div id="pp-promo-lightbox" class="pp-promo-lightbox" role="dialog" aria-modal="true" hidden>' +
				'<div class="pp-promo-lightbox__shell">' +
					'<button type="button" class="pp-promo-lightbox__nav pp-promo-lightbox__nav--prev" aria-label="' +
						(ppMarketing.i18n.prev || 'Previous') +
					'">‹</button>' +
					'<div class="pp-promo-lightbox__panel">' +
						'<button type="button" class="pp-promo-lightbox__close" aria-label="' +
							(ppMarketing.i18n.close || 'Close') +
						'">' +
							'<img src="' +
							iconUrl('close') +
							'" alt="" width="14" height="14" />' +
						'</button>' +
						'<img class="pp-promo-lightbox__img" alt="" />' +
					'</div>' +
					'<button type="button" class="pp-promo-lightbox__nav pp-promo-lightbox__nav--next" aria-label="' +
						(ppMarketing.i18n.next || 'Next') +
					'">›</button>' +
					'<div class="pp-promo-lightbox__meta">' +
						'<p class="pp-promo-lightbox__caption"></p>' +
						'<p class="pp-promo-lightbox__counter"></p>' +
						'<div class="pp-promo-lightbox__thumbs"></div>' +
					'</div>' +
				'</div>' +
			'</div>'
		);
		$('body').append($box);
		return $box;
	}

	function formatCounter(index, total, caption) {
		var n = index + 1;
		if (caption) {
			return n + ' / ' + total + '  ·  ' + caption;
		}
		return n + ' / ' + total;
	}

	function renderLightbox() {
		var $box = ensureLightbox();
		var items = lightboxState.items;
		var index = lightboxState.index;
		if (!items.length) {
			return;
		}

		var item = items[index];
		var total = items.length;
		var caption = item.caption || '';

		$box.find('.pp-promo-lightbox__img').attr('src', item.src).attr('alt', caption || ppMarketing.i18n.enlarge);
		$box.find('.pp-promo-lightbox__caption').text(caption);
		$box.find('.pp-promo-lightbox__counter').text(formatCounter(index, total, ''));

		$box.find('.pp-promo-lightbox__nav--prev').prop('disabled', index <= 0 || total < 2);
		$box.find('.pp-promo-lightbox__nav--next').prop('disabled', index >= total - 1 || total < 2);

		var $thumbs = $box.find('.pp-promo-lightbox__thumbs').empty();
		if (total > 1) {
			items.forEach(function (thumbItem, thumbIndex) {
				if (thumbIndex === index) {
					return;
				}
				var $thumb = $(
					'<button type="button" class="pp-promo-lightbox__thumb" data-pp-lightbox-index="' +
						thumbIndex +
						'"></button>'
				);
				$thumb.append($('<img />').attr('src', thumbItem.src).attr('alt', thumbItem.caption || ''));
				$thumbs.append($thumb);
			});
		}
	}

	function openLightbox(items, index) {
		lightboxState.items = items || [];
		lightboxState.index = Math.max(0, Math.min(index || 0, lightboxState.items.length - 1));
		var $box = ensureLightbox();
		renderLightbox();
		$box.removeAttr('hidden').addClass('is-open');
		$('body').addClass('pp-promo-lightbox-open');
	}

	function closeLightbox() {
		$('#pp-promo-lightbox').removeClass('is-open').attr('hidden', 'hidden');
		$('body').removeClass('pp-promo-lightbox-open');
	}

	function stepLightbox(delta) {
		var next = lightboxState.index + delta;
		if (next < 0 || next >= lightboxState.items.length) {
			return;
		}
		lightboxState.index = next;
		renderLightbox();
	}

	function parseGallery($trigger) {
		var $screen = $trigger.closest('.pp-promo-screen');
		var raw = $screen.attr('data-pp-promo-gallery');
		if (raw) {
			try {
				var parsed = JSON.parse(raw);
				if (Array.isArray(parsed) && parsed.length) {
					return parsed;
				}
			} catch (e) {
				/* fall through */
			}
		}

		var items = [];
		$screen.find('.pp-promo-screen__shot-trigger').each(function () {
			var src = $(this).attr('data-pp-promo-image');
			if (src) {
				items.push({
					src: src,
					caption: $(this).attr('data-pp-promo-caption') || '',
				});
			}
		});
		return items;
	}

	$(document).on('click', '.pp-promo-screen__shot-trigger', function (e) {
		e.preventDefault();
		var $btn = $(this);
		var items = parseGallery($btn);
		var index = parseInt($btn.attr('data-pp-promo-index'), 10);
		if (isNaN(index)) {
			index = 0;
		}
		if (!items.length) {
			var src = $btn.attr('data-pp-promo-image');
			if (src) {
				items = [{ src: src, caption: $btn.attr('data-pp-promo-caption') || '' }];
				index = 0;
			}
		}
		if (items.length) {
			openLightbox(items, index);
		}
	});

	$(document).on('click', '.pp-promo-lightbox__close', function (e) {
		e.preventDefault();
		e.stopPropagation();
		closeLightbox();
	});

	$(document).on('click', '.pp-promo-lightbox__nav--prev', function (e) {
		e.preventDefault();
		e.stopPropagation();
		stepLightbox(-1);
	});

	$(document).on('click', '.pp-promo-lightbox__nav--next', function (e) {
		e.preventDefault();
		e.stopPropagation();
		stepLightbox(1);
	});

	$(document).on('click', '.pp-promo-lightbox__thumb', function (e) {
		e.preventDefault();
		e.stopPropagation();
		var index = parseInt($(this).attr('data-pp-lightbox-index'), 10);
		if (!isNaN(index)) {
			lightboxState.index = index;
			renderLightbox();
		}
	});

	$(document).on('click', '.pp-promo-lightbox', function (e) {
		if (e.target === this) {
			closeLightbox();
		}
	});

	$(document).on('keydown', function (e) {
		if (!$('#pp-promo-lightbox').hasClass('is-open')) {
			return;
		}
		if (e.key === 'Escape') {
			closeLightbox();
		} else if (e.key === 'ArrowLeft') {
			stepLightbox(-1);
		} else if (e.key === 'ArrowRight') {
			stepLightbox(1);
		}
	});

	$(document).on('click', '.pp-marketing-copy', function () {
		var targetId = $(this).data('ppCopyTarget');
		var $el = $('#' + targetId);
		if (!$el.length) {
			return;
		}
		var $btn = $(this);
		var $label = $btn.find('.pp-marketing-sidebar__cookie-value');
		copyText($el.text())
			.then(function () {
				if ($label.length) {
					var original = $label.text();
					$label.text(ppMarketing.i18n.copied);
					setTimeout(function () {
						$label.text(original);
					}, 1500);
					return;
				}
				var originalText = $btn.text();
				$btn.text(ppMarketing.i18n.copied);
				setTimeout(function () {
					$btn.text(originalText);
				}, 1500);
			})
			.catch(function () {
				window.alert(ppMarketing.i18n.copyFailed);
			});
	});

	$(document).on('click', '[data-pp-post-smtp-install]', function () {
		var $btn = $(this);
		var $wrap = $btn.closest('.pp-marketing-sidebar--post-smtp');
		var $label = $btn.find('span').first();
		var original = $label.length ? $label.text() : $btn.text();
		var isInactive = $wrap.data('ppPostSmtpState') === 'inactive';
		var $badge = $wrap.find('.pp-marketing-sidebar__post-smtp-badge');
		var $desc = $wrap.find('.pp-marketing-sidebar__post-smtp-desc');

		$btn.prop('disabled', true).addClass('is-loading');
		$wrap.attr('data-pp-post-smtp-state', isInactive ? 'activating' : 'installing');
		if ($label.length) {
			$label.text(isInactive ? ppMarketing.i18n.activating : ppMarketing.i18n.installing);
		} else {
			$btn.text(isInactive ? ppMarketing.i18n.activating : ppMarketing.i18n.installing);
		}

		$.post(ppMarketing.ajaxUrl, {
			action: 'pp_post_smtp_install',
			nonce: ppMarketing.nonce,
		})
			.done(function (response) {
				if (response && response.success) {
					var adminUrl =
						(response.data && response.data.admin_url) ||
						ppMarketing.postSmtpAdminUrl ||
						'#';
					$badge
						.removeClass('is-installed')
						.addClass('is-active')
						.text(ppMarketing.i18n.activeBadge || 'Active');
					if ($desc.length) {
						$desc.text(ppMarketing.i18n.activeDesc || '');
					}
					$wrap.attr('data-pp-post-smtp-state', 'active');
					$btn.replaceWith(
						'<a class="pp-marketing-post-smtp-install pp-marketing-post-smtp-cta" href="' +
							adminUrl +
							'">' +
							'<img src="' +
							iconUrl('btn-arrow-right') +
							'" alt="" width="14" height="14" aria-hidden="true" />' +
							'<span>' +
							(ppMarketing.i18n.goToPostSmtp || 'Go to Post SMTP') +
							'</span>' +
							'</a>'
					);
				} else {
					$btn.prop('disabled', false).removeClass('is-loading');
					$wrap.attr('data-pp-post-smtp-state', isInactive ? 'inactive' : 'missing');
					if ($label.length) {
						$label.text(original);
					} else {
						$btn.text(original);
					}
					window.alert((response && response.data && response.data.message) || ppMarketing.i18n.installError);
				}
			})
			.fail(function () {
				$btn.prop('disabled', false).removeClass('is-loading');
				$wrap.attr('data-pp-post-smtp-state', isInactive ? 'inactive' : 'missing');
				if ($label.length) {
					$label.text(original);
				} else {
					$btn.text(original);
				}
				window.alert(ppMarketing.i18n.installError);
			});
	});

	$(document).on('click', '[data-pp-post-smtp-dismiss]', function () {
		var $card = $(this).closest('.pp-marketing-sidebar--post-smtp');
		$.post(ppMarketing.ajaxUrl, {
			action: 'pp_post_smtp_dismiss',
			nonce: ppMarketing.nonce,
		});
		$card.fadeOut(200, function () {
			$(this).remove();
		});
	});
})(jQuery);
