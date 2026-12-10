/* Partner Hub form feedback and password controls. */

(function ($) {
    'use strict';

    if (!$) return;

    const msgs = window.PH_AUTH_MESSAGES || {};

    function evaluatePasswordStrength(pass) {
        if (!pass || pass.length < 8) {
            return { score: 0, pct: pass ? 20 : 0, color: '#C9342B' };
        }
        let score = 1;
        if (pass.length >= 10) score++;
        if (/[A-Z]/.test(pass) && /[a-z]/.test(pass)) score++;
        if (/\d/.test(pass)) score++;
        if (/[^A-Za-z0-9]/.test(pass)) score++;

        const clamped = Math.min(4, score);
        const pctMap = [20, 42, 65, 84, 100];
        const colorMap = ['#C9342B', '#FF776D', '#7545FF', '#5B2BE8', '#1F7A3E'];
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

        // Password strength bar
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

        // The fragment is supplied by the email and stays out of HTTP request URLs.
        const resetInput = document.getElementById('phResetToken');
        const fragment = window.location.hash.match(/^#token=([a-f0-9]{64})$/);
        if (resetInput && fragment) {
            resetInput.value = fragment[1];
            window.history.replaceState(null, '', window.location.pathname);
        }

        $('[data-auth-form]').on('submit', function () {
            const $button = $(this).find('[data-submit-btn]');
            $button.prop('disabled', true);
            $button.find('[data-spinner]').removeClass('d-none');
            $button.find('[data-btn-text]').text(msgs.submitting_text || 'Submitting…');
        });

        $(window).on('pageshow', function (event) {
            if (!event.originalEvent || !event.originalEvent.persisted) return;
            const $button = $('[data-auth-form] [data-submit-btn]');
            $button.prop('disabled', false);
            $button.find('[data-spinner]').addClass('d-none');
            $button.find('[data-btn-text]').text(msgs.submit_text);
        });
    });
})(window.jQuery);
