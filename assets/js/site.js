(function () {
	'use strict';

	var header = document.querySelector('.site-header');
	var toggle = document.querySelector('.menu-toggle');
	var navigation = document.querySelector('.primary-navigation');
	var overlay = document.querySelector('[data-nav-overlay]');
	var langSwitch = document.querySelector('[data-lang-switch]');
	var backToTop = document.querySelector('[data-back-to-top]');
	var reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	function setScrollUiState() {
		var scrolled = window.scrollY > 50;
		if (header) {
			header.classList.toggle('is-scrolled', scrolled);
		}
		if (backToTop) {
			backToTop.classList.toggle('is-visible', scrolled);
		}
	}

	function closeNavigation() {
		if (!toggle || !navigation) {
			return;
		}
		toggle.setAttribute('aria-expanded', 'false');
		toggle.setAttribute('aria-label', 'فتح القائمة');
		navigation.classList.remove('is-open');
		if (overlay) {
			overlay.classList.remove('is-active');
		}
		document.body.classList.remove('nav-open');
	}

	function openNavigation() {
		if (!toggle || !navigation) {
			return;
		}
		toggle.setAttribute('aria-expanded', 'true');
		toggle.setAttribute('aria-label', 'إغلاق القائمة');
		navigation.classList.add('is-open');
		if (overlay) {
			overlay.classList.add('is-active');
		}
		document.body.classList.add('nav-open');
	}

	setScrollUiState();
	window.addEventListener('scroll', setScrollUiState, { passive: true });

	if (toggle && navigation) {
		toggle.addEventListener('click', function () {
			var isOpen = toggle.getAttribute('aria-expanded') === 'true';
			if (isOpen) {
				closeNavigation();
			} else {
				openNavigation();
			}
		});

		navigation.addEventListener('click', function (event) {
			if (event.target.closest('a')) {
				closeNavigation();
			}
		});

		document.addEventListener('keydown', function (event) {
			if (event.key === 'Escape') {
				closeNavigation();
			}
		});
	}

	if (overlay) {
		overlay.addEventListener('click', closeNavigation);
	}

	if (backToTop) {
		backToTop.addEventListener('click', function () {
			window.scrollTo({
				top: 0,
				behavior: reducedMotion ? 'auto' : 'smooth'
			});
		});
	}

	if (langSwitch) {
		langSwitch.addEventListener('click', function () {
			var root = document.documentElement;
			var isArabic = root.getAttribute('lang') !== 'en';
			if (isArabic) {
				root.setAttribute('lang', 'en');
				root.setAttribute('dir', 'ltr');
				langSwitch.textContent = 'AR';
				langSwitch.setAttribute('aria-label', 'التبديل إلى العربية');
			} else {
				root.setAttribute('lang', 'ar');
				root.setAttribute('dir', 'rtl');
				langSwitch.textContent = 'EN';
				langSwitch.setAttribute('aria-label', 'Switch to English');
			}
		});
	}

	var slider = document.querySelector('[data-hero-slider]');

	if (slider) {
		var slides = slider.querySelectorAll('[data-hero-slide]');
		var indicators = slider.querySelectorAll('[data-hero-indicator]');
		var previousButton = slider.querySelector('[data-hero-previous]');
		var nextButton = slider.querySelector('[data-hero-next]');
		var activeIndex = 0;
		var rotationTimer = null;
		var isHovered = false;
		var hasFocus = false;

		function showSlide(index) {
			slides[activeIndex].classList.remove('is-active');
			indicators[activeIndex].classList.remove('is-active');
			indicators[activeIndex].setAttribute('aria-current', 'false');
			activeIndex = (index + slides.length) % slides.length;
			slides[activeIndex].classList.add('is-active');
			indicators[activeIndex].classList.add('is-active');
			indicators[activeIndex].setAttribute('aria-current', 'true');
		}

		function stopRotation() {
			if (rotationTimer) {
				window.clearInterval(rotationTimer);
				rotationTimer = null;
			}
		}

		function startRotation() {
			stopRotation();
			if (!reducedMotion && !isHovered && !hasFocus && slides.length > 1) {
				rotationTimer = window.setInterval(function () {
					showSlide(activeIndex + 1);
				}, 5000);
			}
		}

		if (previousButton) {
			previousButton.addEventListener('click', function () {
				showSlide(activeIndex - 1);
				startRotation();
			});
		}
		if (nextButton) {
			nextButton.addEventListener('click', function () {
				showSlide(activeIndex + 1);
				startRotation();
			});
		}
		indicators.forEach(function (indicator, index) {
			indicator.addEventListener('click', function () {
				showSlide(index);
				startRotation();
			});
		});
		slider.addEventListener('mouseenter', function () {
			isHovered = true;
			stopRotation();
		});
		slider.addEventListener('mouseleave', function () {
			isHovered = false;
			startRotation();
		});
		slider.addEventListener('focusin', function () {
			hasFocus = true;
			stopRotation();
		});
		slider.addEventListener('focusout', function (event) {
			if (!slider.contains(event.relatedTarget)) {
				hasFocus = false;
				startRotation();
			}
		});

		if (!reducedMotion) {
			startRotation();
		}
	}

	var contactForm = document.querySelector('[data-contact-form]');
	var contactNotice = document.querySelector('[data-contact-notice]');

	if (contactForm && contactNotice) {
		contactForm.addEventListener('submit', function (event) {
			event.preventDefault();

			var formData = new FormData(contactForm);
			var name = formData.get('contact_name');
			var email = formData.get('contact_email');
			var message = formData.get('contact_message');
			var subject = encodeURIComponent('رسالة جديدة من ' + name);
			var body = encodeURIComponent('الاسم: ' + name + '\nالبريد الإلكتروني: ' + email + '\n\n' + message);

			contactNotice.textContent = 'سيتم فتح تطبيق البريد الإلكتروني لديك لإكمال إرسال الرسالة إلى info@cseyp.com.';
			contactNotice.hidden = false;
			window.location.href = 'mailto:info@cseyp.com?subject=' + subject + '&body=' + body;
		});
	}
}());
