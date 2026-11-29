/* Poliklinik Walid, Concept 5 (v2). No libraries. Shared by index.html and international.html.
   Every effect is skipped under prefers-reduced-motion, and content stays visible if this file fails
   (the head script removes .js-motion after 3s). */
(function () {
	'use strict';
	var doc = document.documentElement;
	var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	var each = function (sel, fn, root) { Array.prototype.forEach.call((root || document).querySelectorAll(sel), fn); };

	/* Header shadow once the page scrolls; floating WhatsApp button appears after the hero. */
	var header = document.getElementById('header');
	var fab = document.querySelector('.fab');
	var hero = document.querySelector('.hero, .page-hero');
	if (fab) { doc.classList.add('js-fab'); }
	function onScroll() {
		if (header) { header.classList.toggle('is-scrolled', window.scrollY > 8); }
		if (fab) { fab.classList.toggle('is-on', window.scrollY > (hero ? hero.offsetHeight * 0.7 : 300)); }
	}
	window.addEventListener('scroll', onScroll, { passive: true });
	onScroll();

	/* Mobile menu. */
	var toggle = document.getElementById('navToggle');
	var nav = document.getElementById('nav');
	if (toggle && nav) {
		var setMenu = function (open) {
			toggle.setAttribute('aria-expanded', String(open));
			toggle.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
			nav.classList.toggle('is-open', open);
		};
		toggle.addEventListener('click', function () { setMenu(toggle.getAttribute('aria-expanded') !== 'true'); });
		nav.addEventListener('click', function (e) { if (e.target.closest('a')) { setMenu(false); } });
		document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && nav.classList.contains('is-open')) { setMenu(false); toggle.focus(); } });
		window.addEventListener('resize', function () { if (window.innerWidth > 900) { setMenu(false); } });

		/* Active nav link follows the section in view. */
		var links = Array.prototype.slice.call(nav.querySelectorAll('a[href^="#"]'));
		var targets = links.map(function (a) { return document.querySelector(a.getAttribute('href')); }).filter(Boolean);
		if ('IntersectionObserver' in window && targets.length) {
			var spy = new IntersectionObserver(function (entries) {
				entries.forEach(function (en) {
					if (!en.isIntersecting) { return; }
					links.forEach(function (a) { a.classList.toggle('is-active', a.getAttribute('href') === '#' + en.target.id); });
				});
			}, { rootMargin: '-45% 0px -50% 0px' });
			targets.forEach(function (t) { spy.observe(t); });
		}
	}

	/* Scroll reveals. */
	if (doc.classList.contains('js-motion')) {
		var io = new IntersectionObserver(function (entries) {
			entries.forEach(function (en) {
				if (en.isIntersecting) { en.target.classList.add('is-in'); io.unobserve(en.target); }
			});
		}, { rootMargin: '0px 0px -8% 0px', threshold: 0.06 });
		each('[data-reveal], [data-group]', function (el) { io.observe(el); });
		requestAnimationFrame(function () { requestAnimationFrame(function () { doc.classList.add('motion-ready'); }); });
	}

	/* Carousel: arrows, dots, keyboard, swipe (native scroll-snap), gentle autoplay that stops on interaction. */
	each('[data-carousel]', function (root) {
		var track = root.querySelector('.car-track');
		if (!track) { return; }
		var slides = Array.prototype.slice.call(track.children);
		var prev = root.querySelector('.car-prev');
		var next = root.querySelector('.car-next');
		var dotsWrap = root.querySelector('.car-dots');
		var timer = null, stopped = false;
		function stop() { stopped = true; clearInterval(timer); }
		function step() { return slides.length > 1 ? slides[1].offsetLeft - slides[0].offsetLeft : track.clientWidth; }
		function index() { return Math.round(track.scrollLeft / step()); }
		function maxIndex() { return Math.max(0, Math.round((track.scrollWidth - track.clientWidth) / step())); }
		function go(i) { track.scrollTo({ left: Math.max(0, Math.min(i, maxIndex())) * step(), behavior: reduce ? 'auto' : 'smooth' }); }
		var dots = slides.map(function (s, i) {
			var b = document.createElement('button');
			b.type = 'button';
			b.setAttribute('aria-label', 'Show promotion ' + (i + 1) + ' of ' + slides.length);
			b.addEventListener('click', function () { stop(); go(i); });
			if (dotsWrap) { dotsWrap.appendChild(b); }
			return b;
		});
		function sync() {
			var i = index(), m = maxIndex();
			dots.forEach(function (d, n) { d.setAttribute('aria-current', n === i ? 'true' : 'false'); d.hidden = n > m; });
			if (prev) { prev.disabled = i <= 0; }
			if (next) { next.disabled = i >= m; }
		}
		if (prev) { prev.addEventListener('click', function () { stop(); go(index() - 1); }); }
		if (next) { next.addEventListener('click', function () { stop(); go(index() + 1); }); }
		track.addEventListener('keydown', function (e) {
			if (e.key === 'ArrowRight') { e.preventDefault(); stop(); go(index() + 1); }
			if (e.key === 'ArrowLeft') { e.preventDefault(); stop(); go(index() - 1); }
		});
		var t;
		track.addEventListener('scroll', function () { clearTimeout(t); t = setTimeout(sync, 80); }, { passive: true });
		window.addEventListener('resize', sync);
		sync();

		var delay = parseInt(root.getAttribute('data-autoplay'), 10);
		function play() {
			if (stopped || reduce || !delay) { return; }
			clearInterval(timer);
			timer = setInterval(function () { go(index() >= maxIndex() ? 0 : index() + 1); }, delay);
		}
		root.addEventListener('mouseenter', function () { clearInterval(timer); });
		root.addEventListener('mouseleave', play);
		root.addEventListener('focusin', stop);
		track.addEventListener('pointerdown', stop);
		track.addEventListener('touchstart', stop, { passive: true });
		document.addEventListener('visibilitychange', function () { if (document.hidden) { clearInterval(timer); } else { play(); } });
		if ('IntersectionObserver' in window) {
			new IntersectionObserver(function (en) { if (en[0].isIntersecting) { play(); } else { clearInterval(timer); } }, { threshold: 0.4 }).observe(root);
		}
	});

	/* Marquee strips: duplicate the items once so the loop has no gap; speed is set in pixels per second. */
	each('[data-strip]', function (strip) {
		if (reduce) { return; }
		var list = strip.querySelector('.strip-track');
		if (!list) { return; }
		Array.prototype.slice.call(list.children).forEach(function (li) {
			var c = li.cloneNode(true);
			c.setAttribute('aria-hidden', 'true');
			each('img', function (im) { im.alt = ''; }, c);
			list.appendChild(c);
		});
		var start = function () {
			var half = list.scrollWidth / 2;
			strip.style.setProperty('--dur', Math.max(30, Math.round(half / 45)) + 's');
			strip.classList.add('is-running');
		};
		if (document.readyState === 'complete') { start(); } else { window.addEventListener('load', start); }
	});

	/* Branch map: hovering or focusing a branch lights up its pin, and the other way round. */
	var mapRoot = document.querySelector('.net');
	if (mapRoot) {
		var light = function (id, on) {
			each('[data-pin-id="' + id + '"]', function (el) { el.classList.toggle('is-hot', on); }, mapRoot);
			each('[data-pin="' + id + '"]', function (el) { el.classList.toggle('is-hot', on); }, mapRoot);
		};
		each('[data-pin]', function (row) {
			var id = row.getAttribute('data-pin');
			row.addEventListener('mouseenter', function () { light(id, true); });
			row.addEventListener('mouseleave', function () { light(id, false); });
			row.addEventListener('focusin', function () { light(id, true); });
			row.addEventListener('focusout', function () { light(id, false); });
		}, mapRoot);
		each('a.pin', function (pin) {
			var id = pin.getAttribute('data-pin-id');
			pin.addEventListener('mouseenter', function () { light(id, true); });
			pin.addEventListener('mouseleave', function () { light(id, false); });
			pin.addEventListener('focus', function () { light(id, true); });
			pin.addEventListener('blur', function () { light(id, false); });
		}, mapRoot);
	}

	/* Asset slots (about/contact heroes). The CSS panel always shows. A generated loop, if one is
	   approved and added later as <video data-src>, starts only after the page has loaded, never
	   under reduced motion (the poster stays), and has a visible pause button (WCAG 2.2.2). */
	each('.slot-plate', function (slot) {
		var video = slot.querySelector('video[data-src]');
		var btn = slot.querySelector('.slot-pause');
		if (!video) { if (btn) { btn.hidden = true; } return; }
		if (reduce) { if (btn) { btn.hidden = true; } return; }
		var start = function () {
			video.src = video.getAttribute('data-src');
			var p = video.play();
			if (p && p.catch) { p.catch(function () {}); }
			slot.classList.add('is-playing');
		};
		if (btn) {
			btn.addEventListener('click', function () {
				var paused = btn.getAttribute('aria-pressed') === 'true';
				if (paused) { video.play(); btn.setAttribute('aria-pressed', 'false'); btn.textContent = 'Pause animation'; }
				else { video.pause(); btn.setAttribute('aria-pressed', 'true'); btn.textContent = 'Play animation'; }
			});
		}
		if (document.readyState === 'complete') { start(); } else { window.addEventListener('load', start); }
	});
})();
