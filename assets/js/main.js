/**
 * Fresh Consultant theme interactions.
 */
(function () {
	'use strict';

	var doc = document;
	var body = doc.body;
	var header = doc.getElementById('masthead');
	var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	/* ------------------------------------------------------------------
	 * Header state
	 * ------------------------------------------------------------------ */
	function updateHeader() {
		if (!header) {
			return;
		}
		header.classList.toggle('is-scrolled', window.scrollY > 24);
	}

	updateHeader();
	window.addEventListener('scroll', updateHeader, { passive: true });

	/* ------------------------------------------------------------------
	 * Mobile navigation
	 * ------------------------------------------------------------------ */
	var nav = doc.getElementById('site-navigation');
	var navToggle = doc.querySelector('.js-nav-toggle');
	var navClose = doc.querySelector('.js-nav-close');
	var backdrop = doc.querySelector('.nav-backdrop');

	function openNav() {
		if (!nav || !navToggle) {
			return;
		}
		nav.classList.add('is-open');
		navToggle.setAttribute('aria-expanded', 'true');
		body.classList.add('nav-open');
		if (backdrop) {
			backdrop.hidden = false;
		}
		if (navClose) {
			navClose.focus();
		}
	}

	function closeNav(returnFocus) {
		if (!nav || !navToggle) {
			return;
		}
		nav.classList.remove('is-open');
		navToggle.setAttribute('aria-expanded', 'false');
		body.classList.remove('nav-open');
		if (backdrop) {
			backdrop.hidden = true;
		}
		if (returnFocus) {
			navToggle.focus();
		}
	}

	if (navToggle) {
		navToggle.addEventListener('click', function () {
			if (nav.classList.contains('is-open')) {
				closeNav(true);
			} else {
				openNav();
			}
		});
	}

	if (navClose) {
		navClose.addEventListener('click', function () {
			closeNav(true);
		});
	}

	if (backdrop) {
		backdrop.addEventListener('click', function () {
			closeNav(true);
		});
	}

	if (nav) {
		nav.addEventListener('click', function (event) {
			var link = event.target.closest('a');
			if (link && nav.classList.contains('is-open')) {
				closeNav(false);
			}
		});
	}

	window.addEventListener('resize', function () {
		if (window.innerWidth > 991) {
			closeNav(false);
		}
	});

	/* ------------------------------------------------------------------
	 * Header search
	 * ------------------------------------------------------------------ */
	var searchToggle = doc.querySelector('.js-search-toggle');
	var searchPanel = doc.getElementById('header-search');
	var searchInput = doc.getElementById('header-search-input');

	function closeSearch(returnFocus) {
		if (!searchPanel || !searchToggle) {
			return;
		}
		searchPanel.hidden = true;
		searchToggle.setAttribute('aria-expanded', 'false');
		if (returnFocus) {
			searchToggle.focus();
		}
	}

	if (searchToggle && searchPanel) {
		searchToggle.addEventListener('click', function () {
			var isOpen = !searchPanel.hidden;
			if (isOpen) {
				closeSearch(true);
			} else {
				searchPanel.hidden = false;
				searchToggle.setAttribute('aria-expanded', 'true');
				if (searchInput) {
					searchInput.focus();
				}
			}
		});
	}

	doc.addEventListener('keydown', function (event) {
		if (event.key !== 'Escape') {
			return;
		}
		if (nav && nav.classList.contains('is-open')) {
			closeNav(true);
		}
		if (searchPanel && !searchPanel.hidden) {
			closeSearch(true);
		}
	});

	doc.addEventListener('click', function (event) {
		if (!searchPanel || searchPanel.hidden) {
			return;
		}
		if (!event.target.closest('.site-header')) {
			closeSearch(false);
		}
	});

	/* ------------------------------------------------------------------
	 * Accordion: one module open at a time
	 * ------------------------------------------------------------------ */
	var accordions = doc.querySelectorAll('.accordion');
	accordions.forEach(function (accordion) {
		var items = accordion.querySelectorAll('details');
		items.forEach(function (item) {
			item.addEventListener('toggle', function () {
				if (!item.open) {
					return;
				}
				items.forEach(function (other) {
					if (other !== item) {
						other.open = false;
					}
				});
			});
		});
	});

	/* ------------------------------------------------------------------
	 * Homepage client-side pagination
	 * ------------------------------------------------------------------ */
	doc.querySelectorAll('[data-paginated]').forEach(function (grid) {
		var cards = Array.prototype.slice.call(grid.querySelectorAll('.training-card'));
		var perPage = parseInt(grid.getAttribute('data-per-page'), 10) || 12;
		var pages = Math.ceil(cards.length / perPage);
		var target = doc.querySelector('[data-pagination-target="' + grid.id + '"]');

		grid.classList.add('is-ready');

		if (!target || pages < 2) {
			return;
		}

		target.setAttribute('role', 'navigation');

		function showPage(page, shouldScroll) {
			cards.forEach(function (card, index) {
				var cardPage = Math.floor(index / perPage) + 1;
				card.hidden = cardPage !== page;
			});

			target.querySelectorAll('button').forEach(function (button, index) {
				var active = index + 1 === page;
				button.classList.toggle('is-active', active);
				if (active) {
					button.setAttribute('aria-current', 'page');
				} else {
					button.removeAttribute('aria-current');
				}
			});

			if (shouldScroll && !reduceMotion) {
				var top = grid.getBoundingClientRect().top + window.scrollY - 100;
				window.scrollTo({ top: top, behavior: 'smooth' });
			}
		}

		for (var i = 0; i < pages; i++) {
			var button = doc.createElement('button');
			button.type = 'button';
			button.className = 'pill-pagination__btn';
			button.textContent = String(i + 1);
			button.setAttribute('aria-label', 'Halaman ' + (i + 1) + ' dari ' + pages);

			button.addEventListener(
				'click',
				(function (pageNumber) {
					return function () {
						showPage(pageNumber, true);
					};
				})(i + 1)
			);

			target.appendChild(button);
		}

		showPage(1, false);
	});

	/* ------------------------------------------------------------------
	 * Scroll reveal
	 * ------------------------------------------------------------------ */
	if (!reduceMotion && 'IntersectionObserver' in window) {
		var revealItems = doc.querySelectorAll('.section__head, .content-block, .summary-card, .post-card');
		var observer = new IntersectionObserver(
			function (entries) {
				entries.forEach(function (entry) {
					if (entry.isIntersecting) {
						entry.target.classList.add('is-visible');
						observer.unobserve(entry.target);
					}
				});
			},
			{ rootMargin: '0px 0px -40px 0px', threshold: 0.08 }
		);

		revealItems.forEach(function (item) {
			item.classList.add('reveal');
			observer.observe(item);
		});
	}

	/* ------------------------------------------------------------------
	 * Registration wizard
	 * ------------------------------------------------------------------ */
	var form = doc.getElementById('registration-form');

	if (!form) {
		return;
	}

	var steps = Array.prototype.slice.call(form.querySelectorAll('.form-step'));
	var progress = doc.getElementById('wizard-progress');
	var segments = progress ? Array.prototype.slice.call(progress.querySelectorAll('.wizard-progress__segment')) : [];
	var stepNames = ['Kebutuhan Pelatihan', 'Data Peserta', 'Konfirmasi'];
	var stepLabel = progress ? progress.querySelector('.js-step-label') : null;
	var stepName = progress ? progress.querySelector('.js-step-name') : null;
	var formAlert = doc.getElementById('form-alert');
	var submitButton = form.querySelector('.js-submit');
	var successPanel = doc.getElementById('registration-success');
	var successReference = doc.getElementById('success-reference');
	var currentStep = 1;
	var submitting = false;
	var strings = (window.FC && FC.strings) || {};

	var fields = {
		judul: doc.getElementById('judul'),
		jumlah: doc.getElementById('jumlah'),
		perusahaan: doc.getElementById('perusahaan'),
		nama: doc.getElementById('nama'),
		email: doc.getElementById('email'),
		telepon: doc.getElementById('telepon'),
		kota: doc.getElementById('kota'),
		setuju: doc.getElementById('setuju')
	};

	var stepByField = {
		judul: 1,
		jumlah: 1,
		perusahaan: 1,
		nama: 2,
		email: 2,
		telepon: 2,
		kota: 2,
		setuju: 3
	};

	function updateProgress(step) {
		if (progress) {
			progress.setAttribute('data-current', String(step));
		}
		if (stepLabel) {
			stepLabel.textContent = 'Langkah ' + step + ' dari 3';
		}
		if (stepName) {
			stepName.textContent = stepNames[step - 1];
		}

		segments.forEach(function (segment, index) {
			segment.classList.toggle('is-active', index < step);
		});

		if (progress) {
			progress.querySelectorAll('.wizard-progress__labels span').forEach(function (label, index) {
				label.classList.toggle('is-current', index === step - 1);
			});
		}
	}

	function setStep(step, moveFocus) {
		currentStep = Math.min(3, Math.max(1, step));

		steps.forEach(function (item, index) {
			var active = index + 1 === currentStep;
			item.classList.toggle('is-active', active);
			item.hidden = !active;
		});

		updateProgress(currentStep);

		if (3 === currentStep) {
			updateSummary();
		}

		if (moveFocus) {
			var firstField = steps[currentStep - 1].querySelector('input:not([type="hidden"]):not([type="checkbox"]), textarea, input[type="checkbox"], button');
			if (firstField) {
				firstField.focus({ preventScroll: true });
			}
			var card = form.closest('.registration-card') || form;
			var top = card.getBoundingClientRect().top + window.scrollY - 96;
			window.scrollTo({ top: Math.max(0, top), behavior: reduceMotion ? 'auto' : 'smooth' });
		}
	}

	function errorElement(field) {
		return doc.getElementById(field.id + '-error');
	}

	function setError(field, message) {
		var wrapper = field.closest('.form-field');
		if (wrapper) {
			wrapper.classList.add('has-error');
		}
		field.setAttribute('aria-invalid', 'true');
		var error = errorElement(field);
		if (error) {
			error.textContent = message;
		}
	}

	function clearError(field) {
		var wrapper = field.closest('.form-field');
		if (wrapper) {
			wrapper.classList.remove('has-error');
		}
		field.removeAttribute('aria-invalid');
		var error = errorElement(field);
		if (error) {
			error.textContent = '';
		}
	}

	function clearAllErrors() {
		Object.keys(fields).forEach(function (key) {
			if (fields[key]) {
				clearError(fields[key]);
			}
		});
		if (formAlert) {
			formAlert.hidden = true;
			formAlert.textContent = '';
		}
	}

	function validateStep(step) {
		var errors = [];

		function fail(fieldName, message) {
			var field = fields[fieldName];
			if (field) {
				setError(field, message);
				errors.push({ field: field, step: stepByField[fieldName] || step });
			}
		}

		if (step === 1) {
			if (!fields.judul.value.trim()) {
				fail('judul', strings.required || 'Kolom ini wajib diisi.');
			}
			var jumlah = parseInt(fields.jumlah.value, 10);
			if (!fields.jumlah.value || isNaN(jumlah) || jumlah < 1 || jumlah > 500) {
				fail('jumlah', strings.participants || 'Jumlah peserta harus antara 1 dan 500.');
			}
			if (!fields.perusahaan.value.trim()) {
				fail('perusahaan', strings.required || 'Kolom ini wajib diisi.');
			}
		}

		if (step === 2) {
			if (!fields.nama.value.trim()) {
				fail('nama', strings.required || 'Kolom ini wajib diisi.');
			}
			if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(fields.email.value.trim())) {
				fail('email', strings.email || 'Masukkan alamat email yang valid.');
			}
			var digits = fields.telepon.value.replace(/\D/g, '');
			if (digits.length < 9 || digits.length > 15) {
				fail('telepon', strings.phone || 'Masukkan nomor telepon yang valid (9–15 digit).');
			}
		}

		if (step === 3 && !fields.setuju.checked) {
			fail('setuju', strings.required || 'Kolom ini wajib diisi.');
		}

		if (errors.length) {
			errors[0].field.focus({ preventScroll: true });
			var card = form.closest('.registration-card') || form;
			var top = card.getBoundingClientRect().top + window.scrollY - 96;
			window.scrollTo({ top: Math.max(0, top), behavior: reduceMotion ? 'auto' : 'smooth' });
			return false;
		}

		return true;
	}

	function validateAll() {
		clearAllErrors();
		var valid = true;
		var firstBadStep = 0;

		[1, 2, 3].forEach(function (step) {
			if (!validateStep(step)) {
				valid = false;
				if (!firstBadStep) {
					firstBadStep = step;
				}
			}
		});

		if (!valid && firstBadStep) {
			setStep(firstBadStep, true);
		}

		return valid;
	}

	function updateSummary() {
		var values = {
			'confirm-judul': fields.judul.value.trim() || '—',
			'confirm-jumlah': fields.jumlah.value ? fields.jumlah.value + ' peserta' : '—',
			'confirm-perusahaan': fields.perusahaan.value.trim() || '—',
			'confirm-nama': fields.nama.value.trim() || '—',
			'confirm-email': fields.email.value.trim() || '—',
			'confirm-telepon': fields.telepon.value.trim() || '—'
		};

		Object.keys(values).forEach(function (id) {
			var element = doc.getElementById(id);
			if (element) {
				element.textContent = values[id];
			}
		});
	}

	function showSuccess(data) {
		if (formAlert) {
			formAlert.hidden = true;
		}

		var card = form.closest('.registration-card');
		if (card) {
			card.hidden = true;
		}

		if (successPanel) {
			successPanel.hidden = false;
			if (successReference) {
				successReference.textContent = data.reference || '—';
			}
			var heading = successPanel.querySelector('h1');
			if (heading) {
				heading.setAttribute('tabindex', '-1');
				heading.focus({ preventScroll: true });
			}
			successPanel.scrollIntoView({ behavior: reduceMotion ? 'auto' : 'smooth', block: 'center' });
		}
	}

	function showAlert(message) {
		if (!formAlert) {
			return;
		}
		formAlert.textContent = message;
		formAlert.hidden = false;
	}

	function handleServerErrors(data) {
		var errors = data && data.errors ? data.errors : null;
		var firstStep = 0;

		if (errors) {
			Object.keys(errors).forEach(function (key) {
				var field = fields[key];
				if (!field) {
					return;
				}
				setError(field, errors[key]);
				if (!firstStep && stepByField[key]) {
					firstStep = stepByField[key];
				}
			});
		}

		showAlert((data && data.message) || strings.genericError || 'Pendaftaran gagal dikirim. Silakan coba lagi.');

		if (firstStep) {
			setStep(firstStep, true);
		}
	}

	Object.keys(fields).forEach(function (key) {
		var field = fields[key];
		if (!field) {
			return;
		}
		field.addEventListener('input', function () {
			clearError(field);
		});
		field.addEventListener('change', function () {
			clearError(field);
		});
	});

	form.querySelectorAll('.js-next').forEach(function (button) {
		button.addEventListener('click', function () {
			if (!validateStep(currentStep)) {
				return;
			}
			clearAllErrors();
			setStep(parseInt(button.getAttribute('data-next'), 10) || currentStep + 1, true);
		});
	});

	form.querySelectorAll('.js-back').forEach(function (button) {
		button.addEventListener('click', function () {
			clearAllErrors();
			setStep(parseInt(button.getAttribute('data-back'), 10) || currentStep - 1, true);
		});
	});

	form.addEventListener('submit', function (event) {
		event.preventDefault();

		if (submitting) {
			return;
		}

		if (!validateAll()) {
			showAlert('Periksa kembali kolom yang ditandai sebelum mengirim pendaftaran.');
			return;
		}

		updateSummary();
		submitting = true;
		form.setAttribute('aria-busy', 'true');

		if (submitButton) {
			submitButton.disabled = true;
			submitButton.classList.add('is-loading');
			submitButton.setAttribute('data-label', submitButton.innerHTML);
			submitButton.innerHTML = strings.sending || 'Mengirim…';
		}

		var ajaxUrl = (window.FC && FC.ajaxUrl) || (form.getAttribute('action') || '');
		var payload = new FormData(form);
		payload.set('action', 'fc_registration');

		fetch(ajaxUrl, {
			method: 'POST',
			body: payload,
			credentials: 'same-origin'
		})
			.then(function (response) {
				return response.json();
			})
			.then(function (response) {
				if (response && response.success) {
					showSuccess(response.data || {});
					return;
				}

				submitting = false;
				form.removeAttribute('aria-busy');
				if (submitButton) {
					submitButton.disabled = false;
					submitButton.classList.remove('is-loading');
					submitButton.innerHTML = submitButton.getAttribute('data-label') || 'Kirim Pendaftaran';
				}
				handleServerErrors(response && response.data ? response.data : {});
			})
			.catch(function () {
				submitting = false;
				form.removeAttribute('aria-busy');
				if (submitButton) {
					submitButton.disabled = false;
					submitButton.classList.remove('is-loading');
					submitButton.innerHTML = submitButton.getAttribute('data-label') || 'Kirim Pendaftaran';
				}
				showAlert(strings.genericError || 'Pendaftaran gagal dikirim. Silakan coba lagi.');
			});
	});

	setStep(1, false);
})();
