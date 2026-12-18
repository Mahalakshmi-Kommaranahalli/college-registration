/* global jQuery, window, document, FormData, FileReader, navigator */
(function ($) {
    'use strict';

    const $form = $('#application-form');
    const $formView = $('#form-view');
    const $receiptView = $('#receipt-view');
    const $alert = $('#form-alert');
    const $submitBtn = $('#btn-submit-form');
    const programsByLevel = (window.PORTAL_CONFIG && window.PORTAL_CONFIG.programsByLevel) || {};

    let toastTimer = null;

    function showToast(message) {
        const $toast = $('#toast');
        $toast.text(message).prop('hidden', false);
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => {
            $toast.prop('hidden', true);
        }, 2800);
    }

    function escapeHtml(value) {
        return $('<div>').text(value == null ? '' : String(value)).html();
    }

    function showAlert(message, type) {
        $alert
            .removeClass('alert-error alert-success')
            .addClass(type === 'success' ? 'alert-success' : 'alert-error')
            .text(message)
            .prop('hidden', false);
    }

    function clearAlert() {
        $alert.prop('hidden', true).text('');
    }

    function setFieldError(fieldName, message) {
        const $err = $(`[data-error-for="${fieldName}"]`);
        const $input = $form.find(`[name="${fieldName}"]`).first();
        const $group = $input.closest('.field-group, .declaration-box');

        if (message) {
            $err.text(message);
            $group.addClass('has-error');
        } else {
            $err.text('');
            $group.removeClass('has-error');
        }
    }

    function clearAllErrors() {
        $form.find('.field-error').text('');
        $form.find('.has-error').removeClass('has-error');
        clearAlert();
    }

    function calculateAgeFromIso(isoDate) {
        if (!/^\d{4}-\d{2}-\d{2}$/.test(isoDate)) return null;
        const parts = isoDate.split('-').map(Number);
        const dob = new Date(parts[0], parts[1] - 1, parts[2]);
        const today = new Date();
        if (dob > today) return null;
        let age = today.getFullYear() - dob.getFullYear();
        const m = today.getMonth() - dob.getMonth();
        if (m < 0 || (m === 0 && today.getDate() < dob.getDate())) {
            age -= 1;
        }
        return age;
    }

    // Mobile Nav Toggle
    $('#nav-toggle').on('click', function () {
        const $nav = $('#site-nav');
        const isOpen = $nav.toggleClass('open').hasClass('open');
        $(this).attr('aria-expanded', String(isOpen));
    });

    $('#site-nav a').on('click', function () {
        $('#site-nav').removeClass('open');
        $('#nav-toggle').attr('aria-expanded', 'false');
    });

    // DOB -> Auto Age Calculation
    $('#dob').on('change input', function () {
        const val = $(this).val();
        const $hint = $('#age-display');
        if (!val) {
            $hint.text('Age will be calculated automatically.');
            return;
        }
        const age = calculateAgeFromIso(val);
        if (age === null) {
            $hint.text('Date of birth cannot be in the future.');
        } else {
            $hint.text(`Calculated age: ${age} years`);
        }
    });

    // Photo Upload Preview & Validation
    $('#photo').on('change', function () {
        const file = this.files && this.files[0];
        const $thumb = $('#photo-thumb');
        const $removeBtn = $('#btn-remove-photo');

        setFieldError('photo', '');
        if (!file) {
            $thumb.html('<span>Photo</span>');
            $removeBtn.prop('hidden', true);
            return;
        }

        const validTypes = ['image/jpeg', 'image/png', 'image/webp'];
        if (!validTypes.includes(file.type)) {
            setFieldError('photo', 'Photograph must be a JPG, PNG, or WEBP image.');
            $(this).val('');
            $thumb.html('<span>Photo</span>');
            $removeBtn.prop('hidden', true);
            return;
        }

        if (file.size > 2 * 1024 * 1024) {
            setFieldError('photo', 'Photograph must be 2 MB or smaller.');
            $(this).val('');
            $thumb.html('<span>Photo</span>');
            $removeBtn.prop('hidden', true);
            return;
        }

        const reader = new FileReader();
        reader.onload = function (ev) {
            $thumb.html(`<img src="${ev.target.result}" alt="Preview">`);
            $removeBtn.prop('hidden', false);
        };
        reader.readAsDataURL(file);
    });

    $('#btn-remove-photo').on('click', function () {
        $('#photo').val('');
        $('#photo-thumb').html('<span>Photo</span>');
        $(this).prop('hidden', true);
        setFieldError('photo', '');
    });

    // Same as Current Address Toggle
    function syncPermanentAddress() {
        const same = $('#same_as_current').is(':checked');
        const $permWrap = $('#permanent-address-fields');

        if (same) {
            $('#permanent_address').val($('#current_address').val());
            $('#permanent_city').val($('#current_city').val());
            $('#permanent_state').val($('#current_state').val());
            $('#permanent_pincode').val($('#current_pincode').val());
            $permWrap.find('input, select, textarea').prop('disabled', true);
            $permWrap.css('opacity', '0.62');
            ['permanent_address', 'permanent_city', 'permanent_state', 'permanent_pincode'].forEach((f) => setFieldError(f, ''));
        } else {
            $permWrap.find('input, select, textarea').prop('disabled', false);
            $permWrap.css('opacity', '1');
        }
        updateProgress();
    }

    $('#same_as_current').on('change', syncPermanentAddress);
    $('#current_address, #current_city, #current_state, #current_pincode').on('input change', function () {
        if ($('#same_as_current').is(':checked')) {
            syncPermanentAddress();
        }
    });

    // Grading Scale Switch
    $('#score_type').on('change', function () {
        const type = $(this).val();
        const $score = $('#score');
        if (type === 'CGPA') {
            $score.attr({ max: '10', placeholder: 'e.g., 8.75' });
        } else {
            $score.attr({ max: '100', placeholder: 'e.g., 88.50' });
        }
        setFieldError('score', '');
    });

    // Dynamic Program Filter based on Level of Study
    $('#program_level').on('change', function () {
        const level = $(this).val();
        const $program = $('#program');
        const list = programsByLevel[level] || [];

        $program.empty();
        if (!level || list.length === 0) {
            $program.append('<option value="">— Select Level of Study First —</option>').prop('disabled', true);
        } else {
            $program.append('<option value="">— Select Preferred Program —</option>');
            list.forEach((name) => {
                $program.append($('<option>').val(name).text(name));
            });
            $program.prop('disabled', false);
        }
        setFieldError('program', '');
        updateProgress();
    });

    // Notes Character Counter
    $('#notes').on('input', function () {
        $('#notes-count').text(String($(this).val().length));
    });

    // Digital Signature Live Preview
    function updateSignaturePreview() {
        const val = $.trim($('#signature').val());
        const $prev = $('#signature-preview');
        if (val) {
            $prev.removeClass('empty').text(val);
        } else {
            $prev.addClass('empty').text('Your signature will appear here');
        }
    }
    $('#signature').on('input', updateSignaturePreview);
    updateSignaturePreview();

    // Quick-select program level from the Academic Offerings cards
    $('.btn-select-level').on('click', function () {
        const level = $(this).data('level');
        if (level) {
            if ($formView.is(':hidden')) {
                $receiptView.prop('hidden', true).empty();
                $formView.prop('hidden', false);
            }
            $('#program_level').val(level).trigger('change');
            $('html, body').animate({ scrollTop: $('#sec-program').offset().top - 100 }, 320, () => {
                $('#program').trigger('focus');
            });
            showToast(`Selected level: ${level}`);
        }
    });

    // Completion Progress Tracker
    const sectionRequiredFields = {
        'sec-personal': ['first_name', 'last_name', 'dob', 'gender', 'nationality', 'category'],
        'sec-contact': ['email', 'phone', 'current_address', 'current_city', 'current_state', 'current_pincode'],
        'sec-guardian': ['guardian_name', 'guardian_relation', 'guardian_phone'],
        'sec-academic': ['qualification', 'stream', 'institution', 'board', 'passing_year', 'score'],
        'sec-program': ['program_level', 'program', 'admission_quota', 'study_mode'],
        'sec-declaration': ['declaration', 'signature'],
    };

    function isFieldFilled(name) {
        const $el = $form.find(`[name="${name}"]`);
        if ($el.attr('type') === 'checkbox') {
            return $el.is(':checked');
        }
        return $.trim(String($el.val() || '')) !== '';
    }

    function updateProgress() {
        let total = 0;
        let filled = 0;

        Object.keys(sectionRequiredFields).forEach((secId) => {
            const fields = sectionRequiredFields[secId].slice();
            if (secId === 'sec-contact' && !$('#same_as_current').is(':checked')) {
                fields.push('permanent_address', 'permanent_city', 'permanent_state', 'permanent_pincode');
            }
            const secFilled = fields.filter(isFieldFilled).length;
            total += fields.length;
            filled += secFilled;

            const $navLink = $(`#section-nav-list a[data-section="${secId}"]`);
            if (secFilled === fields.length && fields.length > 0) {
                $navLink.addClass('completed');
            } else {
                $navLink.removeClass('completed');
            }
        });

        const pct = total > 0 ? Math.round((filled / total) * 100) : 0;
        $('#progress-percent').text(`${pct}%`);
        $('#progress-fill').css('width', `${pct}%`);
        $('#progress-bar-wrap').attr('aria-valuenow', String(pct));
    }

    $form.on('input change', 'input, select, textarea', function () {
        const name = $(this).attr('name');
        if (name) {
            setFieldError(name, '');
        }
        updateProgress();
    });
    updateProgress();

    // Highlight active section in sidebar while scrolling
    $(window).on('scroll', function () {
        if ($formView.is(':hidden')) return;
        const scrollTop = $(window).scrollTop() + 140;
        let currentId = 'sec-personal';
        $form.find('[data-track-section]').each(function () {
            if ($(this).offset().top <= scrollTop) {
                currentId = $(this).attr('data-track-section');
            }
        });
        $('#section-nav-list a').removeClass('active');
        $(`#section-nav-list a[data-section="${currentId}"]`).addClass('active');
    });

    // Client-side validation mirroring PHP rules
    function validateForm() {
        clearAllErrors();
        const errors = {};
        const val = (name) => $.trim(String($form.find(`[name="${name}"]`).val() || ''));

        if (val('first_name').length < 2) errors.first_name = 'Please enter your first name (minimum 2 characters).';
        if (!val('last_name')) errors.last_name = 'Please enter your last name / surname.';

        const dob = val('dob');
        if (!dob) {
            errors.dob = 'Please enter your date of birth.';
        } else {
            const age = calculateAgeFromIso(dob);
            if (age === null) errors.dob = 'Date of birth cannot be in the future.';
            else if (age < 14 || age > 90) errors.dob = 'Applicant age must be between 14 and 90 years.';
        }

        if (!val('gender')) errors.gender = 'Please select your gender.';
        if (val('nationality').length < 2) errors.nationality = 'Please enter your nationality.';
        if (!val('category')) errors.category = 'Please select a reservation category.';

        const email = val('email');
        if (!email || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
            errors.email = 'Please enter a valid email address.';
        }

        const phoneDigits = val('phone').replace(/\D/g, '');
        if (phoneDigits.length < 10 || phoneDigits.length > 15) {
            errors.phone = 'Please enter a valid mobile number (10–15 digits).';
        }

        const altPhone = val('alt_phone');
        if (altPhone) {
            const altDigits = altPhone.replace(/\D/g, '');
            if (altDigits.length < 10 || altDigits.length > 15) {
                errors.alt_phone = 'Alternate phone must contain 10–15 digits.';
            }
        }

        if (val('current_address').length < 8) errors.current_address = 'Please enter your complete current address.';
        if (!val('current_city')) errors.current_city = 'Please enter your city or town.';
        if (!val('current_state')) errors.current_state = 'Please select your state / province.';
        if (!/^[A-Za-z0-9\s-]{4,10}$/.test(val('current_pincode'))) errors.current_pincode = 'Please enter a valid postal / PIN code.';

        if (!$('#same_as_current').is(':checked')) {
            if (val('permanent_address').length < 8) errors.permanent_address = 'Please enter your permanent address.';
            if (!val('permanent_city')) errors.permanent_city = 'Please enter your permanent city.';
            if (!val('permanent_state')) errors.permanent_state = 'Please select your permanent state.';
            if (!/^[A-Za-z0-9\s-]{4,10}$/.test(val('permanent_pincode'))) errors.permanent_pincode = 'Please enter a valid permanent postal / PIN code.';
        }

        if (val('guardian_name').length < 2) errors.guardian_name = 'Please enter parent or guardian name.';
        if (!val('guardian_relation')) errors.guardian_relation = 'Please select relationship.';
        const gDigits = val('guardian_phone').replace(/\D/g, '');
        if (gDigits.length < 10 || gDigits.length > 15) errors.guardian_phone = 'Please enter a valid guardian mobile number.';

        if (!val('qualification')) errors.qualification = 'Please select your highest qualification.';
        if (!val('stream')) errors.stream = 'Please enter your stream / discipline.';
        if (val('institution').length < 3) errors.institution = 'Please enter your school / college name.';
        if (val('board').length < 2) errors.board = 'Please enter your board / university.';

        const year = parseInt(val('passing_year'), 10);
        const maxYear = new Date().getFullYear() + 1;
        if (!/^\d{4}$/.test(val('passing_year')) || year < 1980 || year > maxYear) {
            errors.passing_year = `Please enter a valid year (1980–${maxYear}).`;
        }

        const scoreType = val('score_type');
        const scoreStr = val('score');
        const scoreNum = parseFloat(scoreStr);
        if (scoreStr === '' || Number.isNaN(scoreNum)) {
            errors.score = 'Please enter your aggregate score.';
        } else if (scoreType === 'Percentage' && (scoreNum < 0 || scoreNum > 100)) {
            errors.score = 'Percentage must be between 0 and 100.';
        } else if (scoreType === 'CGPA' && (scoreNum < 0 || scoreNum > 10)) {
            errors.score = 'CGPA must be between 0.0 and 10.0.';
        }

        if (!val('program_level')) errors.program_level = 'Please select a level of study.';
        if (!val('program')) errors.program = 'Please select your preferred branch / specialization.';
        if (!val('admission_quota')) errors.admission_quota = 'Please select your admission quota.';
        if (!val('study_mode')) errors.study_mode = 'Please select an entry / study mode.';

        if (!$('#declaration').is(':checked')) errors.declaration = 'Please accept the applicant declaration.';
        if (val('signature').length < 2) errors.signature = 'Please type your full name as your digital signature.';

        applyValidationErrors(errors);
        return Object.keys(errors).length === 0;
    }

    function applyValidationErrors(errors) {
        const keys = Object.keys(errors);
        if (keys.length === 0) return;

        keys.forEach((field) => setFieldError(field, errors[field]));
        showAlert(`Please correct the ${keys.length} highlighted field${keys.length > 1 ? 's' : ''} below before submitting.`, 'error');

        const $firstTarget = $form.find(`[name="${keys[0]}"]`).first();
        if ($firstTarget.length) {
            $('html, body').animate({ scrollTop: $firstTarget.offset().top - 130 }, 280, () => {
                $firstTarget.trigger('focus');
            });
        }
    }

    // Modal Helpers
    function openModal(id) {
        $(`#${id}`).prop('hidden', false);
        $('body').css('overflow', 'hidden');
    }

    function closeModal(id) {
        $(`#${id}`).prop('hidden', true);
        if ($('.modal-overlay:not([hidden])').length === 0) {
            $('body').css('overflow', '');
        }
    }

    $(document).on('click', '[data-close-modal]', function () {
        closeModal($(this).data('close-modal'));
    });

    $('.modal-overlay').on('click', function (ev) {
        if (ev.target === this) {
            closeModal(this.id);
        }
    });

    $(document).on('keydown', function (ev) {
        if (ev.key === 'Escape') {
            $('.modal-overlay:not([hidden])').each(function () {
                closeModal(this.id);
            });
        }
    });

    // Pre-Submission Preview Modal
    $('#btn-preview-form').on('click', function () {
        if (!validateForm()) return;

        const val = (name) => $.trim(String($form.find(`[name="${name}"]`).val() || '')) || '—';
        const fullName = [val('first_name'), $.trim($('#middle_name').val()), val('last_name')].filter(Boolean).join(' ');
        const same = $('#same_as_current').is(':checked');
        const permSummary = same
            ? 'Same as Current Residential Address'
            : `${val('permanent_address')}, ${val('permanent_city')}, ${val('permanent_state')} – ${val('permanent_pincode')}`;
        const hostel = $form.find('input[name="hostel"]:checked').val() || 'No';
        const transport = $form.find('input[name="transport"]:checked').val() || 'No';
        const quotaLabel = $('#admission_quota option:selected').text() || val('admission_quota');

        const html = `
            <div class="preview-grid-section">
                <h3>Personal Details</h3>
                <dl class="preview-dl">
                    <div><dt>Full Name</dt><dd>${escapeHtml(fullName)}</dd></div>
                    <div><dt>Date of Birth</dt><dd>${escapeHtml(val('dob'))}</dd></div>
                    <div><dt>Gender / Category</dt><dd>${escapeHtml(val('gender'))} &bull; ${escapeHtml(val('category'))}</dd></div>
                    <div><dt>Nationality / Blood Group</dt><dd>${escapeHtml(val('nationality'))} &bull; ${escapeHtml(val('blood_group'))}</dd></div>
                </dl>
            </div>
            <div class="preview-grid-section">
                <h3>Contact &amp; Address</h3>
                <dl class="preview-dl">
                    <div><dt>Email</dt><dd>${escapeHtml(val('email'))}</dd></div>
                    <div><dt>Mobile</dt><dd>${escapeHtml(val('phone'))}</dd></div>
                    <div><dt>Current Address</dt><dd>${escapeHtml(val('current_address'))}, ${escapeHtml(val('current_city'))}, ${escapeHtml(val('current_state'))} – ${escapeHtml(val('current_pincode'))}</dd></div>
                    <div><dt>Permanent Address</dt><dd>${escapeHtml(permSummary)}</dd></div>
                </dl>
            </div>
            <div class="preview-grid-section">
                <h3>Guardian &amp; Academic Background</h3>
                <dl class="preview-dl">
                    <div><dt>Guardian</dt><dd>${escapeHtml(val('guardian_name'))} (${escapeHtml(val('guardian_relation'))})</dd></div>
                    <div><dt>Guardian Contact</dt><dd>${escapeHtml(val('guardian_phone'))}</dd></div>
                    <div><dt>Qualification</dt><dd>${escapeHtml(val('qualification'))} — ${escapeHtml(val('stream'))}</dd></div>
                    <div><dt>Institution &amp; Score</dt><dd>${escapeHtml(val('institution'))} (${escapeHtml(val('passing_year'))}) &bull; ${escapeHtml(val('score'))} ${escapeHtml(val('score_type'))}</dd></div>
                </dl>
            </div>
            <div class="preview-grid-section">
                <h3>Program, Quota &amp; Declaration</h3>
                <dl class="preview-dl">
                    <div><dt>Branch / Program</dt><dd>${escapeHtml(val('program'))}</dd></div>
                    <div><dt>Level / Mode</dt><dd>${escapeHtml(val('program_level'))} &bull; ${escapeHtml(val('study_mode'))}</dd></div>
                    <div><dt>Admission Quota</dt><dd>${escapeHtml(quotaLabel)}${$.trim($('#entrance_rank').val()) ? ' (Rank: ' + escapeHtml($.trim($('#entrance_rank').val())) + ')' : ''}</dd></div>
                    <div><dt>Hostel / Transport</dt><dd>Hostel: ${escapeHtml(hostel)} &bull; Bus: ${escapeHtml(transport)}</dd></div>
                    <div><dt>Digital Signature</dt><dd>${escapeHtml(val('signature'))}</dd></div>
                </dl>
            </div>
        `;

        $('#preview-modal-body').html(html);
        openModal('preview-modal');
    });

    $('#btn-confirm-submit').on('click', function () {
        closeModal('preview-modal');
        $form.trigger('submit');
    });

    // Helper: Display Official Receipt HTML
    function showReceipt(receiptHtml, referenceId) {
        $formView.prop('hidden', true);
        $receiptView.html(receiptHtml).prop('hidden', false);
        clearAlert();

        $('html, body').animate({ scrollTop: $('#application-section').offset().top - 90 }, 300);
        if (referenceId) {
            showToast(`Application ${referenceId} displayed.`);
        }
    }

    // Main Form AJAX Submission
    $form.on('submit', function (ev) {
        ev.preventDefault();

        if (!validateForm()) {
            return;
        }

        // Re-enable temporarily disabled fields? No, PHP reads same_as_current directly.
        const formData = new FormData(this);
        const $label = $submitBtn.find('.btn-label');
        const $spinner = $submitBtn.find('.btn-spinner');

        $submitBtn.prop('disabled', true);
        $label.text('Submitting Application…');
        $spinner.prop('hidden', false);

        $.ajax({
            url: $form.attr('action') || 'submit.php',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            headers: {
                Accept: 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
            },
        })
            .done(function (res) {
                if (res && res.ok && res.receipt_html) {
                    showReceipt(res.receipt_html, res.reference_id);
                } else {
                    showAlert((res && res.message) || 'Unexpected response from server.', 'error');
                }
            })
            .fail(function (xhr) {
                const json = xhr.responseJSON;
                if (json && json.errors && typeof json.errors === 'object') {
                    applyValidationErrors(json.errors);
                } else {
                    showAlert(
                        (json && json.message) || 'Could not submit application right now. Please check your connection and try again.',
                        'error'
                    );
                }
            })
            .always(function () {
                $submitBtn.prop('disabled', false);
                $label.text('Submit Official Application');
                $spinner.prop('hidden', true);
            });
    });

    // Reset Form Handler
    $form.on('reset', function () {
        setTimeout(() => {
            clearAllErrors();
            $('#photo-thumb').html('<span>Photo</span>');
            $('#btn-remove-photo').prop('hidden', true);
            $('#age-display').text('Age will be calculated automatically.');
            $('#notes-count').text('0');
            $('#program').empty().append('<option value="">— Select Level of Study First —</option>').prop('disabled', true);
            syncPermanentAddress();
            updateSignaturePreview();
            updateProgress();
        }, 0);
    });

    // Delegated Actions on Rendered Receipt
    $(document).on('click', '#btn-print-receipt', function () {
        window.print();
    });

    $(document).on('click', '#btn-new-application', function () {
        $receiptView.prop('hidden', true).empty();
        $formView.prop('hidden', false);
        $form.trigger('reset');
        $('html, body').animate({ scrollTop: $('#application-section').offset().top - 90 }, 260);
    });

    $(document).on('click', '.btn-copy-id', function () {
        const text = $(this).data('copy');
        if (!text) return;

        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(String(text)).then(() => {
                showToast(`Reference ID ${text} copied to clipboard.`);
            }).catch(() => {
                showToast(`Reference ID: ${text}`);
            });
        } else {
            showToast(`Reference ID: ${text}`);
        }
    });

    // Retrieve / Lookup Application Modal
    $('#btn-open-lookup, #btn-hero-lookup, #btn-footer-lookup').on('click', function () {
        $('#lookup-error').prop('hidden', true).text('');
        openModal('lookup-modal');
        setTimeout(() => $('#lookup_ref_id').trigger('focus'), 60);
    });

    $('#lookup-form').on('submit', function (ev) {
        ev.preventDefault();
        const refId = $.trim($('#lookup_ref_id').val()).toUpperCase();
        const email = $.trim($('#lookup_email').val());
        const $err = $('#lookup-error');
        const $btn = $('#btn-lookup-submit');

        $err.prop('hidden', true).text('');
        if (!refId || !email) {
            $err.text('Please enter both your Application Reference ID and Email Address.').prop('hidden', false);
            return;
        }

        $btn.prop('disabled', true).text('Searching…');
        $.ajax({
            url: 'lookup.php',
            method: 'POST',
            data: { reference_id: refId, email: email },
            dataType: 'json',
        })
            .done(function (res) {
                if (res && res.ok && res.receipt_html) {
                    closeModal('lookup-modal');
                    showReceipt(res.receipt_html, res.reference_id);
                } else {
                    $err.text((res && res.message) || 'Application not found.').prop('hidden', false);
                }
            })
            .fail(function (xhr) {
                const json = xhr.responseJSON;
                $err.text((json && json.message) || 'No matching application found.').prop('hidden', false);
            })
            .always(function () {
                $btn.prop('disabled', false).text('Retrieve Slip');
            });
    });
})(jQuery);
