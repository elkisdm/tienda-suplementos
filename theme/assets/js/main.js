/**
 * Main JavaScript file
 */

(function() {
	'use strict';

	// Mobile menu toggle
	const menuToggle = document.querySelector('.menu-toggle');
	const primaryMenu = document.querySelector('#primary-menu');

	if (menuToggle && primaryMenu) {
		menuToggle.addEventListener('click', function() {
			primaryMenu.classList.toggle('active');
			menuToggle.setAttribute('aria-expanded', 
				menuToggle.getAttribute('aria-expanded') === 'true' ? 'false' : 'true'
			);
		});
	}

	// Smooth scroll
	document.querySelectorAll('a[href^="#"]').forEach(anchor => {
		anchor.addEventListener('click', function (e) {
			const href = this.getAttribute('href');
			if (href !== '#' && href.length > 1) {
				e.preventDefault();
				const target = document.querySelector(href);
				if (target) {
					target.scrollIntoView({
						behavior: 'smooth',
						block: 'start'
					});
				}
			}
		});
	});

})();

