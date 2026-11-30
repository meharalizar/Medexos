(function () {
	// 1. Catalogue PDF Request Form (Preview Mode)
	var catForm = document.querySelector('[data-preview-catalogue-form]');
	var catNotice = document.querySelector('[data-preview-catalogue-notice]');

	if (catForm && catNotice) {
		catForm.addEventListener('submit', function (event) {
			event.preventDefault();

			if (!catForm.checkValidity()) {
				catForm.reportValidity();
				return;
			}

			var nameInput = catForm.querySelector('#m-name');
			var emailInput = catForm.querySelector('#m-email');
			var title = catForm.getAttribute('data-catalogue-title') || 'Medexos catalogue';
			var slug = catForm.getAttribute('data-catalogue-slug') || '';
			var pdfUrl = catForm.getAttribute('data-approved-pdf-url') || '';
			var requester = nameInput && nameInput.value ? nameInput.value.trim() : 'there';
			var email = emailInput && emailInput.value ? emailInput.value.trim() : 'your email address';

			catNotice.textContent =
				'Preview confirmation: "' +
				title +
				'" (slug: ' +
				slug +
				') request validated for ' +
				requester +
				' (' +
				email +
				'). Server-mapped PDF URL: ' +
				pdfUrl +
				'. No email is sent in the static preview; on WordPress staging this submits via admin-post.php (medexos_request) and emails the approved link to the requester plus a separate notification to info@medexossurgical.com.';
			catNotice.hidden = false;
			catNotice.focus();
			catForm.reset();
		});
	}

	// 2. Contact / Quote Request Form (Preview Mode + Query Pre-Selection)
	var contactForm = document.querySelector('[data-preview-contact-form]');
	var contactNotice = document.querySelector('[data-preview-contact-notice]');

	if (contactForm) {
		var params = new URLSearchParams(window.location.search);
		var enquiryParam = params.get('enquiry');
		var catalogueParam = params.get('catalogue');
		var typeSelect = contactForm.querySelector('#mc-type');
		var catSelect = contactForm.querySelector('#mc-catalogue');

		if (enquiryParam && typeSelect) {
			for (var i = 0; i < typeSelect.options.length; i += 1) {
				if (typeSelect.options[i].value === enquiryParam) {
					typeSelect.value = enquiryParam;
					break;
				}
			}
		}

		if (catalogueParam && catSelect) {
			for (var j = 0; j < catSelect.options.length; j += 1) {
				if (catSelect.options[j].value === catalogueParam) {
					catSelect.value = catalogueParam;
					break;
				}
			}
		}

		if (contactNotice) {
			contactForm.addEventListener('submit', function (event) {
				event.preventDefault();

				if (!contactForm.checkValidity()) {
					contactForm.reportValidity();
					return;
				}

				var cName = contactForm.querySelector('#mc-name');
				var cEmail = contactForm.querySelector('#mc-email');
				var sender = cName && cName.value ? cName.value.trim() : 'your team';
				var email = cEmail && cEmail.value ? cEmail.value.trim() : '';
				var selectedType = typeSelect ? typeSelect.options[typeSelect.selectedIndex].text : 'Enquiry';

				contactNotice.textContent =
					'Preview confirmation: ' +
					selectedType +
					' validated for ' +
					sender +
					' (' +
					email +
					'). No email is sent in the static preview; on WordPress staging this submits via admin-post.php (medexos_contact_submit) and delivers to info@medexossurgical.com.';
				contactNotice.hidden = false;
				contactNotice.focus();
				contactForm.reset();
			});
		}
	}
})();
