// меню, слайдеры, лайтбокс, форма заказа и фильтр в превью
(function () {
	'use strict';

	// мобильное меню
	const navToggle = document.getElementById('nav-toggle');
	const mainNav = document.getElementById('main-nav');
	if (navToggle && mainNav) {
		navToggle.addEventListener('click', () => {
			const expanded = navToggle.getAttribute('aria-expanded') === 'true';
			navToggle.setAttribute('aria-expanded', String(!expanded));
			mainNav.classList.toggle('is-open', !expanded);
		});

		mainNav.querySelectorAll('a').forEach((link) => {
			link.addEventListener('click', () => {
				navToggle.setAttribute('aria-expanded', 'false');
				mainNav.classList.remove('is-open');
			});
		});

		document.addEventListener('keydown', (e) => {
			if (e.key === 'Escape' && mainNav.classList.contains('is-open')) {
				navToggle.setAttribute('aria-expanded', 'false');
				mainNav.classList.remove('is-open');
			}
		});
	}

	// слайдеры
	document.querySelectorAll('[data-slider]').forEach((slider) => {
		const slides = Array.from(slider.querySelectorAll('.hero-slide, .studio-slide'));
		if (slides.length <= 1) return;

		const prevBtn = slider.querySelector('[data-slider-prev]');
		const nextBtn = slider.querySelector('[data-slider-next]');
		const dotsWrap = slider.querySelector('[data-slider-dots]');
		const delay = Number(slider.getAttribute('data-autoplay')) || 5500;
		let current = 0;
		let timer = null;
		let touchStartX = 0;

		const dots = slides.map((_, idx) => {
			const btn = document.createElement('button');
			btn.type = 'button';
			btn.className = 'slider-dot' + (idx === 0 ? ' is-active' : '');
			btn.setAttribute('aria-label', `Слайд ${idx + 1}`);
			btn.addEventListener('click', () => goTo(idx, true));
			if (dotsWrap) dotsWrap.appendChild(btn);
			return btn;
		});

		function goTo(index, restart) {
			slides[current].classList.remove('is-active');
			if (dots[current]) dots[current].classList.remove('is-active');
			current = (index + slides.length) % slides.length;
			slides[current].classList.add('is-active');
			if (dots[current]) dots[current].classList.add('is-active');
			if (restart) startAutoplay();
		}

		function startAutoplay() {
			stopAutoplay();
			timer = window.setInterval(() => goTo(current + 1, false), delay);
		}

		function stopAutoplay() {
			if (timer) {
				window.clearInterval(timer);
				timer = null;
			}
		}

		if (prevBtn) prevBtn.addEventListener('click', () => goTo(current - 1, true));
		if (nextBtn) nextBtn.addEventListener('click', () => goTo(current + 1, true));

		slider.addEventListener('mouseenter', stopAutoplay);
		slider.addEventListener('mouseleave', startAutoplay);

		slider.addEventListener('touchstart', (e) => {
			touchStartX = e.changedTouches[0].screenX;
		}, { passive: true });

		slider.addEventListener('touchend', (e) => {
			const diff = e.changedTouches[0].screenX - touchStartX;
			if (Math.abs(diff) > 45) {
				goTo(diff < 0 ? current + 1 : current - 1, true);
			}
		}, { passive: true });

		startAutoplay();
	});

	// уведомления
	function showToast(message, type) {
		const toast = document.getElementById('sk-toast');
		if (!toast) return;
		toast.textContent = message;
		toast.className = 'toast' + (type ? ' is-' + type : '');
		toast.hidden = false;
		window.clearTimeout(toast._t);
		toast._t = window.setTimeout(() => {
			toast.hidden = true;
		}, 4500);
	}

	// лайтбокс
	const lightbox = document.getElementById('sk-lightbox');
	const lbImg = document.getElementById('sk-lightbox-img');
	const lbCaption = document.getElementById('sk-lightbox-caption');
	const lbClose = document.getElementById('sk-lightbox-close');

	if (lightbox && lbImg) {
		document.querySelectorAll('[data-lightbox-src]').forEach((item) => {
			item.addEventListener('click', () => {
				lbImg.src = item.getAttribute('data-lightbox-src');
				lbImg.alt = item.getAttribute('data-lightbox-caption') || '';
				if (lbCaption) lbCaption.textContent = item.getAttribute('data-lightbox-caption') || '';
				lightbox.hidden = false;
			});
		});

		const closeLb = () => {
			lightbox.hidden = true;
			lbImg.src = '';
		};

		if (lbClose) lbClose.addEventListener('click', closeLb);
		lightbox.addEventListener('click', (e) => {
			if (e.target === lightbox) closeLb();
		});
		document.addEventListener('keydown', (e) => {
			if (e.key === 'Escape' && !lightbox.hidden) closeLb();
		});
	}

	// запрещаем даты в прошлом
	const todayIso = new Date().toISOString().split('T')[0];
	document.querySelectorAll('input[type="date"][name="event_date"]').forEach((input) => {
		input.min = todayIso;
	});

	// отправка формы заказа
	document.querySelectorAll('[data-order-form]').forEach((form) => {
		const statusBox = form.querySelector('[data-form-status]');

		form.addEventListener('submit', async (e) => {
			e.preventDefault();
			const eventType = form.elements.event_type;
			const fullName = form.elements.full_name;
			const phone = form.elements.phone;
			const email = form.elements.email;
			const eventDate = form.elements.event_date;

			let valid = true;
			[eventType, fullName, phone, email, eventDate].forEach((el) => {
				const ok = el && el.value.trim() !== '';
				el.classList.toggle('is-invalid', !ok);
				if (!ok) valid = false;
			});

			const emailOk = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value.trim());
			if (!emailOk) {
				email.classList.add('is-invalid');
				valid = false;
			}

			if (!valid) {
				if (statusBox) {
					statusBox.textContent = 'Пожалуйста, заполните все обязательные поля и укажите корректный email.';
					statusBox.className = 'form-status is-error';
					statusBox.hidden = false;
				}
				return;
			}

			const submitBtn = form.querySelector('button[type="submit"]');
			if (submitBtn) submitBtn.disabled = true;

			try {
				if (window.StudioKissConfig && window.StudioKissConfig.ajaxUrl) {
					const payload = new FormData(form);
					payload.append('action', 'studiokiss_order');
					payload.append('nonce', window.StudioKissConfig.nonce);

					const res = await fetch(window.StudioKissConfig.ajaxUrl, {
						method: 'POST',
						body: payload,
					});
					const data = await res.json();
					if (!res.ok || !data.success) {
						throw new Error((data.data && data.data.message) || 'Ошибка отправки формы.');
					}
					const msg = data.data.message;
					if (statusBox) {
						statusBox.textContent = msg;
						statusBox.className = 'form-status is-success';
						statusBox.hidden = false;
					}
					showToast(msg, 'success');
				} else {
					// сохранение в localStorage для превью
					const orders = JSON.parse(localStorage.getItem('studiokiss_orders') || '[]');
					orders.unshift({
						event_type: eventType.value.trim(),
						full_name: fullName.value.trim(),
						phone: phone.value.trim(),
						email: email.value.trim(),
						event_date: eventDate.value,
						created_at: new Date().toLocaleString('ru-RU'),
					});
					localStorage.setItem('studiokiss_orders', JSON.stringify(orders));
					const msg = `Заявка на «${eventType.value}» (${eventDate.value}) принята! Мы свяжемся с вами в течение 30 минут.`;
					if (statusBox) {
						statusBox.textContent = msg;
						statusBox.className = 'form-status is-success';
						statusBox.hidden = false;
					}
					showToast('Заявка успешно отправлена!', 'success');
				}
				form.reset();
			} catch (err) {
				if (statusBox) {
					statusBox.textContent = err.message;
					statusBox.className = 'form-status is-error';
					statusBox.hidden = false;
				}
				showToast(err.message, 'error');
			} finally {
				if (submitBtn) submitBtn.disabled = false;
			}
		});
	});
})();
