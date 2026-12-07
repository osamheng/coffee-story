(function () {
	'use strict';

	var toggle = document.querySelector('.menu-toggle');
	var navigation = document.querySelector('.primary-navigation');

	if (toggle && navigation) {
		function closeNavigation() {
			toggle.setAttribute('aria-expanded', 'false');
			navigation.classList.remove('is-open');
		}

		toggle.addEventListener('click', function () {
			var isOpen = toggle.getAttribute('aria-expanded') === 'true';
			toggle.setAttribute('aria-expanded', String(!isOpen));
			navigation.classList.toggle('is-open', !isOpen);
		});

		navigation.addEventListener('click', closeNavigation);
		document.addEventListener('click', function (event) {
			if (!navigation.contains(event.target) && !toggle.contains(event.target)) {
				closeNavigation();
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
		var reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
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

		function pauseForHover() {
			isHovered = true;
			stopRotation();
		}

		function resumeAfterHover() {
			isHovered = false;
			startRotation();
		}

		function pauseForFocus() {
			hasFocus = true;
			stopRotation();
		}

		function resumeAfterFocus(event) {
			if (!slider.contains(event.relatedTarget)) {
				hasFocus = false;
				startRotation();
			}
		}

		previousButton.addEventListener('click', function () {
			showSlide(activeIndex - 1);
			startRotation();
		});
		nextButton.addEventListener('click', function () {
			showSlide(activeIndex + 1);
			startRotation();
		});
		indicators.forEach(function (indicator, index) {
			indicator.addEventListener('click', function () {
				showSlide(index);
				startRotation();
			});
		});
		slider.addEventListener('mouseenter', pauseForHover);
		slider.addEventListener('mouseleave', resumeAfterHover);
		slider.addEventListener('focusin', pauseForFocus);
		slider.addEventListener('focusout', resumeAfterFocus);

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
