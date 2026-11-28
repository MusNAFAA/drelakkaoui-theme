/* Dr El Akkaoui — interactions minimales, sans dépendance. */
(function () {
	'use strict';

	// Menu mobile.
	var toggle = document.querySelector('.menu-toggle');
	var nav = document.getElementById('menu-principal');
	if (toggle && nav) {
		toggle.addEventListener('click', function () {
			var open = nav.classList.toggle('is-open');
			toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
		});
		nav.addEventListener('click', function (e) {
			if (e.target.closest('a')) {
				nav.classList.remove('is-open');
				toggle.setAttribute('aria-expanded', 'false');
			}
		});
	}

	// Lecteur YouTube : l'iframe n'est chargée qu'au clic (vie privée et performance).
	document.addEventListener('click', function (e) {
		var btn = e.target.closest('button.yt[data-yt]');
		if (!btn) { return; }
		var id = btn.getAttribute('data-yt');
		if (!/^[A-Za-z0-9_-]{11}$/.test(id)) { return; }
		var wrap = document.createElement('div');
		wrap.className = 'yt';
		var f = document.createElement('iframe');
		f.src = 'https://www.youtube-nocookie.com/embed/' + id + '?autoplay=1&rel=0';
		f.title = btn.getAttribute('aria-label') || 'YouTube';
		f.allow = 'accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture';
		f.allowFullscreen = true;
		wrap.appendChild(f);
		btn.replaceWith(wrap);
		f.focus();
	});
	// Mesure des appels au cabinet (objectif principal du site), si la balise Google est active.
	document.addEventListener('click', function (e) {
		var a = e.target.closest('a[href^="tel:"]');
		if (a && typeof window.gtag === 'function') {
			window.gtag('event', 'appel_cabinet', { link_url: a.getAttribute('href'), page_location: location.href });
		}
		var w = e.target.closest('a[href^="https://wa.me/"]');
		if (w && typeof window.gtag === 'function') {
			window.gtag('event', 'whatsapp_cabinet', { page_location: location.href });
		}
	});
})();
