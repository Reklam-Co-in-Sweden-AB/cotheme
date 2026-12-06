/**
 * CoTheme: Navigation för grunddesignens header
 *
 * - Fäller ihop huvudmenyn bakom en knapp på smala skärmar. Utan JavaScript
 *   visas menyn öppen, eftersom klassen is-enhanced aldrig läggs till.
 * - Esc och klick på en länk stänger menyn, och fokus går tillbaka till knappen.
 * - Headern får klassen is-scrolled när sidan har rullats, för en diskret skugga.
 */
(function () {
	'use strict';

	var header = document.querySelector('.cotheme-header--modern');
	if (!header) {
		return;
	}

	var toggle = header.querySelector('.cotheme-menu-toggle');
	var nav = header.querySelector('.cotheme-nav');

	// Menyknappen behövs bara om det finns en meny att fälla ihop.
	if (toggle && nav && nav.querySelector('a')) {
		header.classList.add('is-enhanced');
		toggle.hidden = false;

		var setOpen = function (open) {
			header.classList.toggle('is-open', open);
			toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
		};

		toggle.addEventListener('click', function () {
			setOpen(toggle.getAttribute('aria-expanded') !== 'true');
		});

		document.addEventListener('keydown', function (event) {
			if (event.key === 'Escape' && header.classList.contains('is-open')) {
				setOpen(false);
				toggle.focus();
			}
		});

		nav.addEventListener('click', function (event) {
			if (event.target.closest('a')) {
				setOpen(false);
			}
		});

		// Stäng mobilmenyn om fönstret blir brett nog för den vanliga menyn.
		var wide = window.matchMedia('(min-width: 901px)');
		var onWide = function () {
			if (wide.matches) {
				setOpen(false);
			}
		};
		if (wide.addEventListener) {
			wide.addEventListener('change', onWide);
		}
	}

	// Skugga under headern när sidan har rullats.
	var ticking = false;
	var onScroll = function () {
		if (ticking) {
			return;
		}
		ticking = true;
		window.requestAnimationFrame(function () {
			header.classList.toggle('is-scrolled', window.scrollY > 8);
			ticking = false;
		});
	};
	window.addEventListener('scroll', onScroll, { passive: true });
	onScroll();
})();
