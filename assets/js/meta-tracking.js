(function () {
    'use strict';

    const { metaPixel: id, metaView: pageView, metaRegistration: registration,
        metaApproved: approved, metaActivated: activated } = document.currentScript.dataset;
    if (location.origin !== 'https://partner.veggietokri.com' || id !== '1881998369507184') return;

    const pending = [
        ['trackSingle', 'CompleteRegistration', registration],
        ['trackSingleCustom', 'PartnerApproved', approved],
        ['trackSingleCustom', 'PartnerActivated', activated],
    ];
    let initialized = false;
    let granted = false;
    let pageViewSent = false;
    let ownPixel = null;

    function loadPixel() {
        if (window.fbq) return;
        const pixel = window.fbq = function () {
            if (pixel.callMethod) pixel.callMethod.apply(pixel, arguments);
            else pixel.queue.push(arguments);
        };
        ownPixel = pixel;
        window._fbq = pixel;
        pixel.queue = [];
        pixel.push = pixel;
        pixel.loaded = true;
        pixel.version = '2.0';
        const script = document.createElement('script');
        script.async = true;
        script.src = 'https://connect.facebook.net/en_US/fbevents.js';
        script.referrerPolicy = 'no-referrer';
        document.head.appendChild(script);
    }

    function update(allowed) {
        if (!allowed) {
            if (granted) {
                // Drop calls queued before the SDK loaded if permission was withdrawn.
                if (ownPixel && !ownPixel.callMethod) {
                    ownPixel.queue.length = 0;
                    initialized = false;
                }
                window.fbq('consent', 'revoke');
                granted = false;
            }
            pending.length = 0;
            return;
        }

        loadPixel();
        if (!granted) window.fbq('consent', 'grant');
        granted = true;
        if (!initialized) {
            window.fbq('set', 'autoConfig', false, id);
            window.fbq('init', id);
            initialized = true;
        }
        if (pageView === '1' && !pageViewSent) {
            window.fbq('trackSingle', id, 'PageView');
            pageViewSent = true;
        }
        pending.splice(0).forEach(([command, name, eventId]) => {
            if (eventId) window.fbq(command, id, name, {}, { eventID: eventId });
        });
    }

    document.addEventListener('ph:consent-change', (event) => update(event.detail.pixelAllowed === true));
    update(window.PHCookieConsent?.pixelAllowed() === true);
})();
