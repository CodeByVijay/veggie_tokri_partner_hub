/**
 * Partner Hub — Frontend-Only Auth & Password Strength UX (Phase 1)
 * Uses local jQuery cleanly for form validation, password toggles,
 * password strength indicator, and non-submitting demo confirmation states.
 */

(function ($) {
    'use strict';

    if (!$) return;

    const msgs = window.PH_AUTH_MESSAGES || {};
    const valMsgs = msgs.validation || {};

    function setFieldError($input, message) {
        const $group = $input.closest('.input-group');
        const $container = $group.length ? $group.parent() : $input.parent();
        const $feedback = $container.find('.invalid-feedback');

        if (message) {
            $input.addClass('is-invalid').removeClass('is-valid');
            $feedback.text(message).show();
        } else {
            $input.removeClass('is-invalid').addClass('is-valid');
            $feedback.text('').hide();
        }
    }

    function clearFormValidation($form) {
        $form.find('.is-invalid, .is-valid').removeClass('is-invalid is-valid');
        $form.find('.invalid-feedback').text('').hide();
    }

    function evaluatePasswordStrength(pass) {
        if (!pass || pass.length < 8) {
            return { score: 0, pct: pass ? 20 : 0, color: '#DC3545' };
        }
        let score = 1;
        if (pass.length >= 10) score++;
        if (/[A-Z]/.test(pass) && /[a-z]/.test(pass)) score++;
        if (/\d/.test(pass)) score++;
        if (/[^A-Za-z0-9]/.test(pass)) score++;

        const clamped = Math.min(4, score);
        const pctMap = [20, 40, 62, 82, 100];
        const colorMap = ['#DC3545', '#E67E22', '#F59E32', '#438C45', '#174D32'];
        return {
            score: clamped,
            pct: pctMap[clamped],
            color: colorMap[clamped],
        };
    }

    $(function () {
        // Password show / hide toggle
        $(document).on('click', '[data-toggle-password]', function () {
            const $btn = $(this);
            const targetSelector = $btn.data('toggle-password');
            const $input = $(targetSelector);
            if (!$input.length) return;

            const isPassword = $input.attr('type') === 'password';
            $input.attr('type', isPassword ? 'text' : 'password');
            $btn.find('[data-eye-open]').toggleClass('d-none', isPassword);
            $btn.find('[data-eye-closed]').toggleClass('d-none', !isPassword);
            $btn.attr('aria-label', isPassword ? (msgs.hide_password || 'Hide password') : (msgs.show_password || 'Show password'));
        });

        // Password strength indicator
        $('[data-strength-target]').on('input', function () {
            const $input = $(this);
            const $wrap = $($input.data('strength-target'));
            if (!$wrap.length) return;

            const val = $input.val() || '';
            const res = evaluatePasswordStrength(val);
            const levels = msgs.strength_levels || ['Too short', 'Weak', 'Fair', 'Good', 'Strong'];

            $wrap.find('[data-strength-bar]').css({
                width: res.pct + '%',
                backgroundColor: res.color,
            });
            $wrap.find('[data-strength-text]').text(val ? (levels[res.score] || levels[0]) : '—');
        });

        // Demo form validation & submission simulation (zero data storage/transmission)
        $('[data-demo-auth]').on('submit', function (e) {
            e.preventDefault();
            const $form = $(this);
            const mode = $form.data('demo-auth');
            let valid = true;

            const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;
            const mobilePattern = /^\d{10}$/;

            function checkEmail($el) {
                const v = $.trim($el.val());
                if (!v) {
                    setFieldError($el, valMsgs.required || 'Required.');
                    valid = false;
                } else if (!emailPattern.test(v)) {
                    setFieldError($el, valMsgs.invalid_email || 'Invalid email.');
                    valid = false;
                } else {
                    setFieldError($el, '');
                }
            }

            if (mode === 'login') {
                checkEmail($('#loginEmail'));
                const $pass = $('#loginPassword');
                if (!($pass.val() || '').trim()) {
                    setFieldError($pass, valMsgs.required || 'Required.');
                    valid = false;
                } else if ($pass.val().length < 8) {
                    setFieldError($pass, valMsgs.password_min || 'Minimum 8 characters.');
                    valid = false;
                } else {
                    setFieldError($pass, '');
                }
            } else if (mode === 'forgot') {
                checkEmail($('#forgotEmail'));
            } else if (mode === 'reset') {
                const $p1 = $('#resetPassword');
                const $p2 = $('#resetConfirmPassword');
                if (($p1.val() || '').length < 8) {
                    setFieldError($p1, valMsgs.password_min || 'Minimum 8 characters.');
                    valid = false;
                } else {
                    setFieldError($p1, '');
                }
                if (!$p2.val() || $p2.val() !== $p1.val()) {
                    setFieldError($p2, valMsgs.password_mismatch || 'Passwords do not match.');
                    valid = false;
                } else {
                    setFieldError($p2, '');
                }
            } else if (mode === 'register') {
                const $name = $('#regName');
                if (!$.trim($name.val())) {
                    setFieldError($name, valMsgs.required || 'Required.');
                    valid = false;
                } else {
                    setFieldError($name, '');
                }

                const $mobile = $('#regMobile');
                const digits = ($mobile.val() || '').replace(/\D/g, '');
                if (!digits) {
                    setFieldError($mobile, valMsgs.required || 'Required.');
                    valid = false;
                } else if (!mobilePattern.test(digits)) {
                    setFieldError($mobile, valMsgs.invalid_mobile || 'Invalid 10-digit number.');
                    valid = false;
                } else {
                    setFieldError($mobile, '');
                }

                checkEmail($('#regEmail'));

                const $city = $('#regCity');
                if (!$.trim($city.val())) {
                    setFieldError($city, valMsgs.required || 'Required.');
                    valid = false;
                } else {
                    setFieldError($city, '');
                }

                const $cat = $('#regCategory');
                if (!$cat.val()) {
                    setFieldError($cat, valMsgs.category_required || 'Please choose a category.');
                    valid = false;
                } else {
                    setFieldError($cat, '');
                }

                const $p1 = $('#regPassword');
                const $p2 = $('#regConfirmPassword');
                if (($p1.val() || '').length < 8) {
                    setFieldError($p1, valMsgs.password_min || 'Minimum 8 characters.');
                    valid = false;
                } else {
                    setFieldError($p1, '');
                }
                if (!$p2.val() || $p2.val() !== $p1.val()) {
                    setFieldError($p2, valMsgs.password_mismatch || 'Passwords do not match.');
                    valid = false;
                } else {
                    setFieldError($p2, '');
                }

                const $terms = $('#regTerms');
                if (!$terms.is(':checked')) {
                    $terms.addClass('is-invalid');
                    $terms.closest('.form-check').find('.invalid-feedback').text(valMsgs.terms_required || 'Required.').show();
                    valid = false;
                } else {
                    $terms.removeClass('is-invalid');
                    $terms.closest('.form-check').find('.invalid-feedback').text('').hide();
                }
            }

            if (!valid) {
                const $firstInvalid = $form.find('.is-invalid').first();
                if ($firstInvalid.length) $firstInvalid.trigger('focus');
                return;
            }

            // Simulate loading state in frontend demo mode
            const $btn = $form.find('[data-submit-btn]');
            $btn.prop('disabled', true);
            $btn.find('[data-spinner]').removeClass('d-none');
            if (msgs.submitting_text) {
                $btn.find('[data-btn-text]').text(msgs.submitting_text);
            }

            window.setTimeout(() => {
                $btn.prop('disabled', false);
                $btn.find('[data-spinner]').addClass('d-none');
                if (msgs.submit_text) {
                    $btn.find('[data-btn-text]').text(msgs.submit_text);
                }
                $form.addClass('d-none');
                const $success = $('#phAuthSuccessBox').removeClass('d-none');
                const reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                if (window.gsap && !reduced && $success.length) {
                    window.gsap.fromTo($success[0], { opacity: 0, y: 14 }, { opacity: 1, y: 0, duration: 0.38, ease: 'power2.out' });
                }
            }, 420);
        });

        // Reset demo form state
        $(document).on('click', '[data-demo-reset]', function () {
            const $form = $('[data-demo-auth]');
            if (!$form.length) return;
            $form[0].reset();
            clearFormValidation($form);
            $('[data-strength-bar]').css('width', '0%');
            $('[data-strength-text]').text('—');
            $('#phAuthSuccessBox').addClass('d-none');
            $form.removeClass('d-none');
        });
    });
})(window.jQuery);
