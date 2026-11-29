/**
 * BIG-A — интерактив темы (без зависимостей).
 * Шапка, мобильное меню, модальные окна и формы заявок, анимации появления,
 * счётчики, параллакс, фильтр проектов, лайтбокс, слайдер писем, ленивая карта.
 */
(function () {
	'use strict';

	var doc = document;
	var root = doc.documentElement;
	var cfg = window.BIGA || { ajax: '', i18n: {} };
	var t = function (k) { return (cfg.i18n && cfg.i18n[k]) || ''; };
	var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	var $ = function (s, c) { return (c || doc).querySelector(s); };
	var $$ = function (s, c) { return Array.prototype.slice.call((c || doc).querySelectorAll(s)); };

	root.classList.add('js');
	window.BIGA_READY = true;

	/* Шапка: фон при прокрутке, скрытие при прокрутке вниз ---------------- */
	var header = $('[data-header]');
	var lastY = window.scrollY;
	var ticking = false;
	function onScroll() {
		var y = window.scrollY;
		if (header) {
			header.classList.toggle('is-scrolled', y > 24);
			var menuOpen = root.classList.contains('menu-open');
			header.classList.toggle('is-hidden', !menuOpen && y > 480 && y > lastY + 4);
			if (y < lastY - 4) header.classList.remove('is-hidden');
		}
		parallax(y);
		lastY = y;
		ticking = false;
	}
	window.addEventListener('scroll', function () {
		if (!ticking) { window.requestAnimationFrame(onScroll); ticking = true; }
	}, { passive: true });

	/* Параллакс фоновых изображений первого экрана ------------------------- */
	var parallaxEls = reduceMotion ? [] : $$('[data-parallax]');
	function parallax(y) {
		for (var i = 0; i < parallaxEls.length; i++) {
			var el = parallaxEls[i];
			var h = el.parentElement.offsetHeight;
			if (y < h * 1.2) el.style.transform = 'translate3d(0,' + (y * 0.18).toFixed(1) + 'px,0)';
		}
	}
	onScroll();

	/* Мобильное меню --------------------------------------------------------- */
	var burger = $('[data-menu-toggle]');
	var menu = $('[data-mobile-menu]');
	function setMenu(open) {
		if (!menu || !burger) return;
		burger.setAttribute('aria-expanded', String(open));
		root.classList.toggle('menu-open', open);
		if (open) {
			menu.hidden = false;
			window.requestAnimationFrame(function () { menu.classList.add('is-open'); });
			header && header.classList.add('is-scrolled');
		} else {
			menu.classList.remove('is-open');
			setTimeout(function () { if (!menu.classList.contains('is-open')) menu.hidden = true; }, 350);
			onScroll();
		}
	}
	if (burger) {
		burger.addEventListener('click', function () { setMenu(burger.getAttribute('aria-expanded') !== 'true'); });
		menu.addEventListener('click', function (e) { if (e.target.closest('a')) setMenu(false); });
		doc.addEventListener('keydown', function (e) { if (e.key === 'Escape' && root.classList.contains('menu-open')) { setMenu(false); burger.focus(); } });
		window.addEventListener('resize', function () { if (window.innerWidth > 1100 && root.classList.contains('menu-open')) setMenu(false); });
	}

	/* Модальные окна --------------------------------------------------------- */
	function openModal(name) {
		var dlg = $('[data-modal="' + name + '"]');
		if (!dlg || typeof dlg.showModal !== 'function') {
			var target = $('#lead');
			if (target) target.scrollIntoView({ behavior: 'smooth' });
			return;
		}
		if (root.classList.contains('menu-open')) setMenu(false);
		dlg.showModal();
		root.classList.add('modal-open');
		var first = $('input:not([type=hidden]):not([tabindex="-1"])', dlg);
		if (first && window.innerWidth > 720) setTimeout(function () { first.focus(); }, 60);
	}
	$$('[data-modal-open]').forEach(function (btn) {
		btn.addEventListener('click', function () { openModal(btn.getAttribute('data-modal-open')); });
	});
	$$('dialog[data-modal]').forEach(function (dlg) {
		dlg.addEventListener('close', function () { root.classList.remove('modal-open'); });
		dlg.addEventListener('click', function (e) {
			if (e.target === dlg || e.target.closest('[data-modal-close]')) dlg.close();
		});
	});

	/* Формы заявок ----------------------------------------------------------- */
	function formatPhone(v) {
		var d = v.replace(/\D/g, '');
		if (!d) return '';
		if (d[0] === '8') d = '7' + d.slice(1);
		if (d[0] !== '7') d = '7' + d;
		d = d.slice(0, 11);
		var out = '+7';
		if (d.length > 1) out += ' (' + d.slice(1, 4);
		if (d.length >= 4) out += ')';
		if (d.length > 4) out += ' ' + d.slice(4, 7);
		if (d.length > 7) out += '-' + d.slice(7, 9);
		if (d.length > 9) out += '-' + d.slice(9, 11);
		return out;
	}
	$$('[data-phone]').forEach(function (input) {
		input.addEventListener('input', function (e) {
			if (e.inputType && e.inputType.indexOf('delete') === 0) return;
			input.value = formatPhone(input.value);
		});
		input.addEventListener('blur', function () { if (input.value.replace(/\D/g, '').length > 1) input.value = formatPhone(input.value); });
	});

	function setError(form, name, message) {
		var el = form.elements[name];
		if (!el) return;
		var wrap = el.closest('.field, .check');
		if (!wrap) return;
		wrap.classList.add('is-invalid');
		var err = $('.field__error', wrap);
		if (!err && message) {
			err = doc.createElement('span');
			err.className = 'field__error';
			wrap.appendChild(err);
		}
		if (err) err.textContent = message;
		el.setAttribute('aria-invalid', 'true');
	}
	function clearErrors(form) {
		$$('.is-invalid', form).forEach(function (w) { w.classList.remove('is-invalid'); });
		$$('.field__error', form).forEach(function (e) { e.remove(); });
		$$('[aria-invalid]', form).forEach(function (e) { e.removeAttribute('aria-invalid'); });
	}

	$$('[data-lead-form]').forEach(function (form) {
		var status = $('.lead-form__status', form);
		var submit = $('button[type="submit"]', form);
		form.addEventListener('input', function (e) {
			var wrap = e.target.closest('.is-invalid');
			if (wrap) { wrap.classList.remove('is-invalid'); var er = $('.field__error', wrap); if (er) er.remove(); }
		});
		form.addEventListener('submit', function (e) {
			e.preventDefault();
			clearErrors(form);
			var name = form.elements.name.value.trim();
			var phone = form.elements.phone.value.replace(/\D/g, '');
			var bad = false;
			if (name.length < 2) { setError(form, 'name', t('name')); bad = true; }
			if (phone.length < 10) { setError(form, 'phone', t('phone')); bad = true; }
			if (form.elements.consent && !form.elements.consent.checked) { setError(form, 'consent', t('consent')); bad = true; }
			if (bad) { var inv = $('[aria-invalid]', form); if (inv) inv.focus(); return; }

			var label = submit.querySelector('span');
			var original = label.textContent;
			submit.disabled = true;
			label.textContent = t('sending');
			status.className = 'lead-form__status';
			status.textContent = '';

			fetch(cfg.ajax, { method: 'POST', body: new FormData(form), credentials: 'same-origin' })
				.then(function (r) { return r.json().catch(function () { return { ok: false }; }); })
				.then(function (res) {
					if (res && res.ok) {
						status.textContent = res.message || t('success');
						status.classList.add('is-ok');
						form.classList.add('is-sent');
						form.reset();
						if (window.dataLayer) window.dataLayer.push({ event: 'lead_sent', form: form.elements.form.value });
						if (typeof window.gtag === 'function') window.gtag('event', 'generate_lead', { form: form.elements.form.value });
						if (typeof window.ym === 'function' && window.BIGA_YM) window.ym(window.BIGA_YM, 'reachGoal', 'lead');
					} else {
						if (res && res.field) setError(form, res.field, res.message);
						status.textContent = (res && res.message) || t('error');
						status.classList.add('is-error');
					}
				})
				.catch(function () {
					status.textContent = t('error');
					status.classList.add('is-error');
				})
				.then(function () {
					submit.disabled = false;
					label.textContent = original;
				});
		});
	});

	/* Анимации появления и счётчики --------------------------------------- */
	function countUp(el) {
		var m = el.textContent.trim().match(/^(\D*)(\d+)(\D*)$/);
		if (!m || reduceMotion) return;
		var end = parseInt(m[2], 10);
		if (end < 5) return;
		var start = null;
		var dur = 1600;
		el.style.minWidth = el.offsetWidth + 'px';
		function step(ts) {
			if (!start) start = ts;
			var p = Math.min((ts - start) / dur, 1);
			var eased = 1 - Math.pow(2, -10 * p);
			el.textContent = m[1] + Math.round(end * (p === 1 ? 1 : eased)) + m[3];
			if (p < 1) window.requestAnimationFrame(step);
		}
		window.requestAnimationFrame(step);
	}
	var reveals = $$('[data-reveal]');
	var counters = $$('[data-count]');
	if ('IntersectionObserver' in window && !reduceMotion) {
		var io = new IntersectionObserver(function (entries) {
			entries.forEach(function (en) {
				if (!en.isIntersecting) return;
				en.target.classList.add('is-visible');
				$$('[data-count]', en.target).forEach(countUp);
				if (en.target.hasAttribute('data-count')) countUp(en.target);
				io.unobserve(en.target);
			});
		}, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });
		reveals.forEach(function (el) { io.observe(el); });
		counters.forEach(function (el) { if (!el.closest('[data-reveal]')) io.observe(el); });
	} else {
		reveals.forEach(function (el) { el.classList.add('is-visible'); });
	}

	/* Подсветка карточек преимуществ за курсором --------------------------- */
	$$('.why-card').forEach(function (card) {
		card.addEventListener('pointermove', function (e) {
			var r = card.getBoundingClientRect();
			card.style.setProperty('--mx', (e.clientX - r.left) + 'px');
			card.style.setProperty('--my', (e.clientY - r.top) + 'px');
		});
	});

	/* Превью фото услуги при наведении (только мышь, десктоп) --------------- */
	var previewBox = $('[data-preview-box]');
	if (previewBox && window.matchMedia('(hover: hover) and (pointer: fine)').matches && !reduceMotion) {
		var pimg = $('img', previewBox);
		var px = 0, py = 0, cx = 0, cy = 0, raf = null;
		var follow = function () {
			cx += (px - cx) * 0.18; cy += (py - cy) * 0.18;
			previewBox.style.left = cx + 'px';
			previewBox.style.top = cy + 'px';
			raf = Math.abs(px - cx) + Math.abs(py - cy) > 0.5 ? window.requestAnimationFrame(follow) : null;
		};
		$$('[data-preview]').forEach(function (link) {
			link.addEventListener('pointerenter', function (e) {
				if (window.innerWidth <= 960) return;
				pimg.src = link.getAttribute('data-preview');
				px = cx = e.clientX + 170; py = cy = e.clientY;
				follow();
				previewBox.classList.add('is-visible');
			});
			link.addEventListener('pointermove', function (e) {
				px = e.clientX + 170; py = e.clientY;
				if (!raf) raf = window.requestAnimationFrame(follow);
			});
			link.addEventListener('pointerleave', function () { previewBox.classList.remove('is-visible'); });
		});
	}

	/* Фильтр проектов --------------------------------------------------------- */
	var filters = $('[data-filters]');
	var grid = $('[data-filter-grid]');
	if (filters && grid) {
		filters.addEventListener('click', function (e) {
			var link = e.target.closest('[data-filter]');
			if (!link) return;
			e.preventDefault();
			var f = link.getAttribute('data-filter');
			$$('[data-filter]', filters).forEach(function (a) {
				var on = a === link;
				a.classList.toggle('is-active', on);
				if (on) a.setAttribute('aria-current', 'page'); else a.removeAttribute('aria-current');
			});
			$$('.project-card', grid).forEach(function (card) {
				var show = f === '*' || (' ' + card.getAttribute('data-cats') + ' ').indexOf(' ' + f + ' ') > -1;
				card.hidden = !show;
				if (show) { card.classList.remove('is-visible'); void card.offsetWidth; card.classList.add('is-visible'); }
			});
			if (window.history && window.history.replaceState) window.history.replaceState(null, '', link.href);
		});
	}

	/* Лайтбокс ------------------------------------------------------------------ */
	var lb = null;
	var lbItems = [];
	var lbIndex = 0;
	var lbReturn = null;
	function buildLightbox() {
		lb = doc.createElement('div');
		lb.className = 'lightbox';
		lb.setAttribute('role', 'dialog');
		lb.setAttribute('aria-modal', 'true');
		lb.hidden = true;
		lb.innerHTML =
			'<div class="lightbox__bar"><span class="lightbox__count"></span>' +
			'<button type="button" class="lightbox__close" aria-label="' + t('close') + '"><svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"><path d="M6 6l12 12M18 6 6 18"/></svg></button></div>' +
			'<div class="lightbox__stage"><img class="lightbox__img" alt="">' +
			'<button type="button" class="lightbox__nav lightbox__nav--prev" aria-label="' + t('prev') + '"><svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="m15 6-6 6 6 6"/></svg></button>' +
			'<button type="button" class="lightbox__nav lightbox__nav--next" aria-label="' + t('next') + '"><svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="m9 6 6 6-6 6"/></svg></button></div>' +
			'<p class="lightbox__caption"></p>';
		doc.body.appendChild(lb);
		$('.lightbox__close', lb).addEventListener('click', closeLightbox);
		$('.lightbox__nav--prev', lb).addEventListener('click', function () { showItem(lbIndex - 1); });
		$('.lightbox__nav--next', lb).addEventListener('click', function () { showItem(lbIndex + 1); });
		lb.addEventListener('click', function (e) { if (e.target.classList.contains('lightbox__stage')) closeLightbox(); });
		var sx = null;
		lb.addEventListener('pointerdown', function (e) { sx = e.clientX; });
		lb.addEventListener('pointerup', function (e) {
			if (sx === null) return;
			var dx = e.clientX - sx;
			if (Math.abs(dx) > 50) showItem(lbIndex + (dx < 0 ? 1 : -1));
			sx = null;
		});
		doc.addEventListener('keydown', function (e) {
			if (lb.hidden) return;
			if (e.key === 'Escape') closeLightbox();
			if (e.key === 'ArrowRight') showItem(lbIndex + 1);
			if (e.key === 'ArrowLeft') showItem(lbIndex - 1);
			if (e.key === 'Tab') {
				var f = $$('button', lb);
				var i = f.indexOf(doc.activeElement);
				e.preventDefault();
				f[(i + (e.shiftKey ? -1 : 1) + f.length) % f.length].focus();
			}
		});
	}
	function showItem(i) {
		if (!lbItems.length) return;
		lbIndex = (i + lbItems.length) % lbItems.length;
		var a = lbItems[lbIndex];
		var img = $('.lightbox__img', lb);
		img.classList.add('is-loading');
		var src = a.getAttribute('href');
		var pre = new Image();
		pre.onload = pre.onerror = function () {
			img.src = src;
			img.alt = a.getAttribute('data-caption') || '';
			img.classList.remove('is-loading');
		};
		pre.src = src;
		$('.lightbox__count', lb).textContent = (lbIndex + 1) + ' / ' + lbItems.length;
		$('.lightbox__caption', lb).textContent = a.getAttribute('data-caption') || '';
		var multi = lbItems.length > 1;
		$$('.lightbox__nav', lb).forEach(function (b) { b.hidden = !multi; });
		[1, -1].forEach(function (d) { var n = lbItems[(lbIndex + d + lbItems.length) % lbItems.length]; if (n) (new Image()).src = n.getAttribute('href'); });
	}
	function openLightbox(items, index) {
		if (!lb) buildLightbox();
		lbItems = items;
		lbReturn = doc.activeElement;
		lb.hidden = false;
		root.classList.add('modal-open');
		window.requestAnimationFrame(function () { lb.classList.add('is-open'); });
		showItem(index);
		$('.lightbox__close', lb).focus();
	}
	function closeLightbox() {
		lb.classList.remove('is-open');
		root.classList.remove('modal-open');
		setTimeout(function () { lb.hidden = true; }, 250);
		if (lbReturn) lbReturn.focus();
	}
	var IMG_RE = /\.(jpe?g|png|webp|gif)(\?.*)?$/i;
	var isImgLink = function (a) { return a.hasAttribute('data-lightbox') || IMG_RE.test(a.getAttribute('href') || ''); };
	doc.addEventListener('click', function (e) {
		var a = e.target.closest('a');
		if (!a || e.metaKey || e.ctrlKey || e.shiftKey) return;
		if (!a.hasAttribute('data-lightbox') && !(isImgLink(a) && a.closest('.prose, .wp-block-gallery'))) return;
		e.preventDefault();
		var group = a.closest('[data-lightbox-group]') || a.closest('.wp-block-gallery') || a.closest('.prose') || a.parentElement;
		var items = $$('a', group).filter(isImgLink);
		openLightbox(items.length ? items : [a], Math.max(0, items.indexOf(a)));
	});

	/* Слайдер писем ------------------------------------------------------------ */
	$$('[data-slider]').forEach(function (track) {
		var name = track.getAttribute('data-slider');
		var prev = $('[data-slider-prev="' + name + '"]');
		var next = $('[data-slider-next="' + name + '"]');
		var update = function () {
			if (prev) prev.disabled = track.scrollLeft < 8;
			if (next) next.disabled = track.scrollLeft + track.clientWidth > track.scrollWidth - 8;
		};
		var go = function (dir) { track.scrollBy({ left: dir * track.clientWidth * 0.8, behavior: reduceMotion ? 'auto' : 'smooth' }); };
		if (prev) prev.addEventListener('click', function () { go(-1); });
		if (next) next.addEventListener('click', function () { go(1); });
		track.addEventListener('scroll', update, { passive: true });
		window.addEventListener('resize', update);
		update();
	});

	/* Карта: загружается, когда доскроллили (или по клику) --------------------- */
	$$('[data-map]').forEach(function (box) {
		var load = function () {
			if (box.querySelector('iframe')) return;
			var f = doc.createElement('iframe');
			f.src = box.getAttribute('data-map');
			f.title = (box.querySelector('.map__address') || {}).textContent || 'Map';
			f.loading = 'lazy';
			f.allowFullscreen = true;
			f.referrerPolicy = 'no-referrer-when-downgrade';
			box.innerHTML = '';
			box.appendChild(f);
		};
		var btn = $('[data-map-load]', box);
		if (btn) btn.addEventListener('click', load);
		if ('IntersectionObserver' in window) {
			var mo = new IntersectionObserver(function (en) { if (en[0].isIntersecting) { load(); mo.disconnect(); } }, { rootMargin: '300px' });
			mo.observe(box);
		}
	});

	/* Наверх ------------------------------------------------------------------- */
	var toTop = $('[data-to-top]');
	if (toTop) toTop.addEventListener('click', function () { window.scrollTo({ top: 0, behavior: reduceMotion ? 'auto' : 'smooth' }); });
})();
