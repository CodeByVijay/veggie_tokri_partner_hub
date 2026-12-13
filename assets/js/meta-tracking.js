(function () {
    'use strict';

    const { metaPixel: id, metaView: pageView, metaRegistration: registration,
        metaApproved: approved, metaActivated: activated } = document.currentScript.dataset;
    if (location.origin !== 'https://partner.veggietokri.com' || id !== '1881998369507184'
        || (pageView !== '1' && !registration && !approved && !activated)) return;

    if (!window.fbq) {
        const pixel = window.fbq = function () {
            if (pixel.callMethod) pixel.callMethod.apply(pixel, arguments);
            else pixel.queue.push(arguments);
        };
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

    window.fbq('consent', 'grant');
    window.fbq('set', 'autoConfig', false, id);
    window.fbq('init', id);
    if (pageView === '1') window.fbq('trackSingle', id, 'PageView');
    if (registration) window.fbq('trackSingle', id, 'CompleteRegistration', {}, { eventID: registration });
    if (approved) window.fbq('trackSingleCustom', id, 'PartnerApproved', {}, { eventID: approved });
    if (activated) window.fbq('trackSingleCustom', id, 'PartnerActivated', {}, { eventID: activated });
})();
