(function () {
    'use strict';

    const banner = document.getElementById('ph-consent');
    const modal = document.getElementById('ph-consent-modal');
    if (!banner || !modal) return;

    const analytics = document.getElementById('ph-consent-analytics');
    const marketing = document.getElementById('ph-consent-marketing');
    const status = document.getElementById('ph-consent-save-status');
    const endpoint = banner.dataset.consentUrl;
    const syncKey = 'ph_cookie_consent_updated';
    let current = JSON.parse(banner.dataset.consentState);
    let saving = false;
    let revision = 0;
    let returnFocus = null;
    let paused = false;
    try {
        paused = localStorage.getItem(syncKey)?.startsWith('paused:') === true;
    } catch (_) {
        // The server still controls consent when cross-tab storage is unavailable.
    }

    function pixelAllowed() {
        return !paused && current.pixelAllowed === true;
    }

    function notifyPixel() {
        document.dispatchEvent(new CustomEvent('ph:consent-change', { detail: { pixelAllowed: pixelAllowed() } }));
    }

    function broadcast(mode) {
        try {
            localStorage.setItem(syncKey, mode + ':' + Date.now() + ':' + Math.random());
        } catch (_) {
            // This browser may block localStorage.
        }
    }

    function show(element) {
        element.hidden = false;
        requestAnimationFrame(() => element.classList.add('is-visible'));
    }

    function hide(element) {
        element.classList.remove('is-visible');
        element.hidden = true;
    }

    function refreshBanner() {
        if (modal.hidden && (!current.set || current.needsDecision)) show(banner);
        else hide(banner);
    }

    function updateSwitch(input, name) {
        const label = modal.querySelector('[data-consent-state="' + name + '"]');
        label.textContent = input.checked ? 'Enabled' : 'Disabled';
        label.classList.toggle('is-on', input.checked);
    }

    function openModal() {
        if (!modal.hidden) return;
        analytics.checked = current.analytics === true;
        marketing.checked = current.marketing === true && !paused;
        updateSwitch(analytics, 'analytics');
        updateSwitch(marketing, 'marketing');
        status.textContent = '';
        returnFocus = document.activeElement;
        hide(banner);
        show(modal);
        document.body.classList.add('ph-consent-modal-open');
        analytics.focus();
    }

    function closeModal() {
        hide(modal);
        document.body.classList.remove('ph-consent-modal-open');
        refreshBanner();
        if (returnFocus && !returnFocus.closest('[hidden]')) returnFocus.focus();
        returnFocus = null;
    }

    async function readResponse(response) {
        const data = await response.json().catch(() => null);
        if (!response.ok || !data) throw new Error(data?.error || 'Cookie preferences could not be saved. Please try again.');
        return data;
    }

    async function synchronize() {
        if (saving) return;
        const request = ++revision;
        try {
            const response = await fetch(endpoint, { credentials: 'same-origin', cache: 'no-store' });
            const data = await readResponse(response);
            if (request !== revision) return;
            current = data;
            refreshBanner();
            notifyPixel();
        } catch (_) {
            if (request !== revision) return;
            current.pixelAllowed = false;
            notifyPixel();
        }
    }

    async function save(allowAnalytics, allowMarketing) {
        if (saving) return;
        saving = true;
        ++revision;
        status.textContent = '';
        if (!allowMarketing) {
            paused = true;
            notifyPixel();
            broadcast('paused');
        }
        try {
            const response = await fetch(endpoint, {
                method: 'POST',
                credentials: 'same-origin',
                keepalive: true,
                body: new URLSearchParams({
                    csrf: banner.dataset.consentCsrf,
                    analytics: allowAnalytics ? '1' : '0',
                    marketing: allowMarketing ? '1' : '0',
                }),
            });
            current = await readResponse(response);
            paused = false;
            broadcast('saved');
            if (!modal.hidden) closeModal();
            else refreshBanner();
            notifyPixel();
        } catch (error) {
            const message = error instanceof Error ? error.message : 'Could not save preferences. Please try again.';
            openModal();
            status.textContent = message;
        } finally {
            saving = false;
        }
    }

    document.addEventListener('click', (event) => {
        const button = event.target.closest?.('[data-consent-accept],[data-consent-reject],[data-consent-save],[data-consent-manage],[data-consent-close]');
        if (!button) return;
        if (button.hasAttribute('data-consent-accept')) save(true, true);
        else if (button.hasAttribute('data-consent-reject')) save(false, false);
        else if (button.hasAttribute('data-consent-save')) save(analytics.checked, marketing.checked);
        else if (button.hasAttribute('data-consent-manage')) openModal();
        else closeModal();
    });

    analytics.addEventListener('change', () => updateSwitch(analytics, 'analytics'));
    marketing.addEventListener('change', () => updateSwitch(marketing, 'marketing'));

    document.addEventListener('keydown', (event) => {
        if (modal.hidden) return;
        if (event.key === 'Escape') {
            closeModal();
            return;
        }
        if (event.key !== 'Tab') return;
        const elements = modal.querySelectorAll('button:not(:disabled), input:not(:disabled), a[href]');
        const first = elements[0];
        const last = elements[elements.length - 1];
        if (event.shiftKey && document.activeElement === first) {
            event.preventDefault();
            last.focus();
        } else if (!event.shiftKey && document.activeElement === last) {
            event.preventDefault();
            first.focus();
        }
    });

    window.addEventListener('storage', (event) => {
        if (event.key !== syncKey) return;
        ++revision;
        paused = event.newValue?.startsWith('paused:') === true;
        current.pixelAllowed = false;
        notifyPixel();
        if (!paused) synchronize();
    });
    document.addEventListener('visibilitychange', () => {
        if (!document.hidden) synchronize();
    });
    window.addEventListener('pageshow', (event) => {
        if (event.persisted) synchronize();
    });

    window.PHCookieConsent = { pixelAllowed };
    refreshBanner();
})();
