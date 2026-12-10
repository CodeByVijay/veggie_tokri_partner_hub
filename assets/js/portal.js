/**
 * Partner Hub Phase 2 — Creator Portal Interactions
 * Zero external CDNs; scroll-safe mobile More drawer; demo-only frontend logic.
 */
(function () {
    'use strict';

    const prefersReducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const data = window.PH_PORTAL_DATA || {};

    function safeFocusNoScroll(el) {
        if (!el || typeof el.focus !== 'function') return;
        try {
            el.focus({ preventScroll: true });
        } catch (err) {
            el.focus();
        }
    }

    function fallbackCopy(text) {
        const ta = document.createElement('textarea');
        ta.value = text;
        ta.setAttribute('readonly', '');
        ta.style.position = 'fixed';
        ta.style.opacity = '0';
        document.body.appendChild(ta);
        ta.select();
        try {
            document.execCommand('copy');
        } catch (err) {
            // Ignore clipboard fallback errors
        }
        document.body.removeChild(ta);
    }

    function copyTextWithFeedback(btn, text, customSuccessText) {
        if (!btn || !text) return;
        const labelEl = btn.querySelector('[data-copy-label]');
        const origText = labelEl ? labelEl.textContent : '';
        const successText = customSuccessText || 'Copied!';

        const apply = () => {
            btn.classList.add('is-copied');
            if (labelEl) labelEl.textContent = successText;
            window.setTimeout(() => {
                btn.classList.remove('is-copied');
                if (labelEl) labelEl.textContent = origText;
            }, 1600);
        };

        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(text).then(apply).catch(() => {
                fallbackCopy(text);
                apply();
            });
        } else {
            fallbackCopy(text);
            apply();
        }
    }

    function buildDemoQrSvg(seedText, sizePx) {
        const size = 21;
        let hash = 2166136261;
        for (let i = 0; i < seedText.length; i++) {
            hash ^= seedText.charCodeAt(i);
            hash = Math.imul(hash, 16777619);
        }

        function isFinder(r, c) {
            return (r < 7 && c < 7) || (r < 7 && c >= size - 7) || (r >= size - 7 && c < 7);
        }

        let rects = `<rect width="${size}" height="${size}" fill="#FFFFFF"/>`;
        const finders = [[1, 1], [size - 6, 1], [1, size - 6]];
        finders.forEach(([x, y]) => {
            rects += `<rect x="${x}" y="${y}" width="5" height="5" fill="#161329"/>`;
            rects += `<rect x="${x + 1}" y="${y + 1}" width="3" height="3" fill="#FFFFFF"/>`;
            rects += `<rect x="${x + 1.8}" y="${y + 1.8}" width="1.4" height="1.4" fill="#7545FF"/>`;
        });

        for (let r = 1; r < size - 1; r++) {
            for (let c = 1; c < size - 1; c++) {
                if (isFinder(r, c)) continue;
                hash ^= (r * 31 + c * 17);
                hash = Math.imul(hash, 16777619);
                if ((Math.abs(hash) % 10) < 5) {
                    const fill = ((r + c) % 5 === 0) ? '#7545FF' : '#161329';
                    rects += `<rect x="${c}" y="${r}" width="1" height="1" fill="${fill}"/>`;
                }
            }
        }

        const dim = sizePx || 72;
        return `<svg viewBox="0 0 ${size} ${size}" width="${dim}" height="${dim}" aria-hidden="true">${rects}</svg>`;
    }

    /* ----------------------------------------------------------------------
       1. Desktop Collapsible Sidebar
       ---------------------------------------------------------------------- */
    function initSidebar() {
        const sidebar = document.getElementById('phPortalSidebar');
        const toggle  = document.getElementById('phSidebarToggle');
        if (!sidebar || !toggle) return;

        try {
            if (window.localStorage.getItem('ph_portal_sidebar') === 'collapsed') {
                sidebar.classList.add('is-collapsed');
                toggle.setAttribute('aria-expanded', 'false');
            }
        } catch (err) {}

        toggle.addEventListener('click', () => {
            const collapsed = sidebar.classList.toggle('is-collapsed');
            toggle.setAttribute('aria-expanded', collapsed ? 'false' : 'true');
            try {
                window.localStorage.setItem('ph_portal_sidebar', collapsed ? 'collapsed' : 'expanded');
            } catch (err) {}
        });
    }

    /* ----------------------------------------------------------------------
       2. Mobile More Drawer (Scroll-Safe Position Lock & Restore)
       ---------------------------------------------------------------------- */
    function initMobileMoreDrawer() {
        const moreBtn  = document.getElementById('phPortalMoreBtn');
        const closeBtn = document.getElementById('phPortalMoreCloseBtn');
        const drawer   = document.getElementById('phPortalMoreDrawer');
        const backdrop = document.getElementById('phPortalMoreBackdrop');
        if (!moreBtn || !drawer || !backdrop) return;

        let isOpen = false;
        let lastFocusedEl = null;
        let savedScrollY = 0;

        function openMore() {
            if (isOpen) return;
            isOpen = true;
            lastFocusedEl = document.activeElement;
            savedScrollY = window.scrollY || window.pageYOffset || 0;

            backdrop.hidden = false;
            backdrop.setAttribute('aria-hidden', 'false');
            window.requestAnimationFrame(() => backdrop.classList.add('is-open'));

            drawer.classList.add('is-open');
            drawer.setAttribute('aria-hidden', 'false');
            moreBtn.setAttribute('aria-expanded', 'true');

            document.body.style.position = 'fixed';
            document.body.style.top = `-${savedScrollY}px`;
            document.body.style.left = '0';
            document.body.style.right = '0';
            document.body.style.width = '100%';
            document.body.classList.add('ph-drawer-open');

            window.requestAnimationFrame(() => {
                if (isOpen && closeBtn) safeFocusNoScroll(closeBtn);
            });
        }

        function closeMore(restoreFocus = true) {
            if (!isOpen) return;
            isOpen = false;

            backdrop.classList.remove('is-open');
            backdrop.setAttribute('aria-hidden', 'true');
            drawer.classList.remove('is-open');
            drawer.setAttribute('aria-hidden', 'true');
            moreBtn.setAttribute('aria-expanded', 'false');

            const htmlEl = document.documentElement;
            const prevBehavior = htmlEl.style.scrollBehavior;
            htmlEl.style.scrollBehavior = 'auto';

            document.body.classList.remove('ph-drawer-open');
            document.body.style.position = '';
            document.body.style.top = '';
            document.body.style.left = '';
            document.body.style.right = '';
            document.body.style.width = '';

            window.scrollTo(0, savedScrollY);
            window.requestAnimationFrame(() => {
                htmlEl.style.scrollBehavior = prevBehavior;
            });

            window.setTimeout(() => {
                if (!isOpen) backdrop.hidden = true;
            }, 300);

            if (restoreFocus && lastFocusedEl) {
                safeFocusNoScroll(lastFocusedEl);
            }
        }

        moreBtn.addEventListener('click', () => (isOpen ? closeMore(true) : openMore()));
        if (closeBtn) closeBtn.addEventListener('click', () => closeMore(true));
        backdrop.addEventListener('click', () => closeMore(true));

        document.addEventListener('keydown', (e) => {
            if (isOpen && e.key === 'Escape') {
                e.preventDefault();
                closeMore(true);
            }
        });
    }

    /* ----------------------------------------------------------------------
       3. Generic Copy & QR Pass Rendering (Coupons & Dashboard)
       ---------------------------------------------------------------------- */
    function initGlobalCopyAndQr() {
        document.querySelectorAll('[data-copy-value]').forEach((btn) => {
            btn.addEventListener('click', () => {
                copyTextWithFeedback(btn, btn.dataset.copyValue || '');
            });
        });

        document.querySelectorAll('[data-qr-seed]').forEach((wrap) => {
            const seed = wrap.dataset.qrSeed || 'partnerhub.demo';
            const size = parseInt(wrap.dataset.qrSize || '140', 10);
            wrap.innerHTML = buildDemoQrSvg(seed, size);
        });

        const downloadQrBtn = document.getElementById('phDownloadQrBtn');
        if (downloadQrBtn) {
            downloadQrBtn.addEventListener('click', () => {
                const seed = downloadQrBtn.dataset.qrSeed || 'partnerhub.demo';
                try {
                    const canvas = document.createElement('canvas');
                    canvas.width = 420;
                    canvas.height = 420;
                    const ctx = canvas.getContext('2d');
                    if (ctx) {
                        ctx.fillStyle = '#FFFFFF';
                        ctx.fillRect(0, 0, 420, 420);
                        ctx.fillStyle = '#161329';
                        ctx.fillRect(24, 24, 96, 96);
                        ctx.fillStyle = '#7545FF';
                        ctx.fillRect(300, 24, 96, 96);
                        ctx.fillStyle = '#161329';
                        ctx.fillRect(24, 300, 96, 96);
                        ctx.font = 'bold 20px sans-serif';
                        ctx.fillText(seed.slice(0, 26), 144, 220);
                        const a = document.createElement('a');
                        a.download = 'partner-hub-demo-qr.png';
                        a.href = canvas.toDataURL('image/png');
                        document.body.appendChild(a);
                        a.click();
                        document.body.removeChild(a);
                    }
                } catch (err) {}
                copyTextWithFeedback(downloadQrBtn, seed, 'Saved!');
            });
        }
    }

    /* ----------------------------------------------------------------------
       4. Dismissible 6-Step Onboarding Checklist
       ---------------------------------------------------------------------- */
    function initOnboarding() {
        const card = document.getElementById('phOnboardingCard');
        const restoreBtn = document.getElementById('phRestoreOnboardingBtn');
        const dismissBtn = document.getElementById('phDismissOnboardingBtn');
        const progressEl = document.getElementById('phOnboardProgressText');
        const barEl      = document.getElementById('phOnboardProgressBar');
        const checks     = Array.from(document.querySelectorAll('[data-onboard-check]'));

        if (!card || !checks.length) return;

        let savedState = { dismissed: false, done: {} };
        try {
            const raw = window.localStorage.getItem('ph_portal_onboard_v1');
            if (raw) savedState = Object.assign(savedState, JSON.parse(raw));
        } catch (err) {}

        function save() {
            try {
                window.localStorage.setItem('ph_portal_onboard_v1', JSON.stringify(savedState));
            } catch (err) {}
        }

        function updateProgress() {
            let doneCount = 0;
            checks.forEach((chk) => {
                const id = chk.dataset.onboardCheck;
                const isDone = !!savedState.done[id];
                chk.checked = isDone;
                const row = chk.closest('.ph-onboard-step');
                if (row) row.classList.toggle('is-done', isDone);
                if (isDone) doneCount++;
            });
            const pct = Math.round((doneCount / checks.length) * 100);
            if (progressEl) progressEl.textContent = `${doneCount} of ${checks.length} completed`;
            if (barEl) barEl.style.width = `${pct}%`;

            if (savedState.dismissed) {
                card.classList.add('d-none');
                if (restoreBtn) restoreBtn.classList.remove('d-none');
            } else {
                card.classList.remove('d-none');
                if (restoreBtn) restoreBtn.classList.add('d-none');
            }
        }

        checks.forEach((chk) => {
            chk.addEventListener('change', () => {
                savedState.done[chk.dataset.onboardCheck] = chk.checked;
                save();
                updateProgress();
            });
        });

        if (dismissBtn) {
            dismissBtn.addEventListener('click', () => {
                savedState.dismissed = true;
                save();
                updateProgress();
            });
        }
        if (restoreBtn) {
            restoreBtn.addEventListener('click', () => {
                savedState.dismissed = false;
                save();
                updateProgress();
            });
        }

        updateProgress();
    }

    /* ----------------------------------------------------------------------
       5. Marketing Studio 2.0 (Portal Priority Experience)
       ---------------------------------------------------------------------- */
    function initPortalStudio() {
        const studio = data.studio;
        if (!studio) return;

        const catBtns      = document.querySelectorAll('[data-studio-cat]');
        const campBtns     = document.querySelectorAll('[data-studio-campaign]');
        const varBtns      = document.querySelectorAll('[data-studio-variation]');
        const formatBtns   = document.querySelectorAll('[data-studio-format]');
        const langBtns     = document.querySelectorAll('[data-content-lang]');

        const mockupCard    = document.getElementById('studioMockupCard');
        const previewImg    = document.getElementById('studioPreviewImg');
        const posterTag     = document.getElementById('studioPosterTag');
        const previewCoupon = document.getElementById('studioPreviewCoupon');
        const previewHead   = document.getElementById('studioPreviewHeadline');
        const previewSub    = document.getElementById('studioPreviewSubline');
        const posterCta     = document.getElementById('studioPosterCta');
        const previewLink   = document.getElementById('studioPreviewLink');
        const posterQrWrap  = document.getElementById('studioPosterQr');
        const formatBadge   = document.getElementById('studioActiveFormatLabel');
        const formatSpec    = document.getElementById('studioActiveFormatSpec');
        const capMetaEl     = document.getElementById('studioCaptionMeta');
        const previewCap    = document.getElementById('studioPreviewCaption');
        const previewTags   = document.getElementById('studioPreviewHashtags');
        const metaAudience  = document.getElementById('studioCampaignAudience');
        const metaValidity  = document.getElementById('studioCampaignValidity');

        const downloadBtn    = document.getElementById('studioDownloadBtn');
        const copyCaptionBtn = document.getElementById('studioCopyCaptionBtn');
        const copyTagsBtn    = document.getElementById('studioCopyTagsBtn');
        const copyLinkBtn    = document.getElementById('studioCopyLinkBtn');
        const shareBtn       = document.getElementById('studioShareBtn');

        if (!mockupCard) return;

        const langLabels = { en: 'English', hi: 'Hindi', hinglish: 'Hinglish' };
        const state = {
            category: 'all',
            campaignId: studio.default_campaign || 'harvest_basket',
            variation: 'editorial',
            formatId: studio.default_format || 'ig_post',
            lang: studio.default_lang || 'en',
        };

        function findCampaign(id) {
            return (studio.campaigns || []).find((c) => c.id === id) || (studio.campaigns || [])[0];
        }

        function findFormat(id) {
            return (studio.formats || []).find((f) => f.id === id) || (studio.formats || [])[0];
        }

        function renderStudio(animate) {
            const camp = findCampaign(state.campaignId);
            const fmt  = findFormat(state.formatId);
            if (!camp || !fmt) return;

            const content   = (camp.content && (camp.content[state.lang] || camp.content.en)) || {};
            const coupon    = studio.coupon_code || 'KITCHEN10';
            const refLink   = studio.referral_link || 'https://partnerhub.demo/r/meera-creates';
            const shortLink = studio.short_link || 'partnerhub.demo/r/meera-creates';

            mockupCard.className = `ph-creative-mockup aspect-${fmt.aspect} var-${state.variation}`;

            if (previewImg && previewImg.getAttribute('src') !== camp.image) {
                previewImg.src = camp.image;
                previewImg.alt = camp.title;
            }
            if (posterTag) posterTag.textContent = content.tag || '';
            if (previewCoupon) previewCoupon.textContent = coupon;
            if (previewHead) previewHead.textContent = content.headline || camp.title;
            if (previewSub) previewSub.textContent = content.subline || '';
            if (posterCta) posterCta.textContent = content.cta || 'Shop Fresh';
            if (previewLink) previewLink.textContent = shortLink;
            if (posterQrWrap) posterQrWrap.innerHTML = buildDemoQrSvg(`${coupon}|${refLink}`, 38);

            if (formatBadge) formatBadge.textContent = fmt.label;
            if (formatSpec) formatSpec.textContent = fmt.spec;
            if (capMetaEl) capMetaEl.textContent = `${fmt.label} · ${langLabels[state.lang] || 'English'}`;
            if (metaAudience) metaAudience.textContent = camp.audience || '';
            if (metaValidity) metaValidity.textContent = camp.validity || '';

            if (previewCap) {
                previewCap.textContent = (content.caption || '')
                    .replace(/\{coupon\}/g, coupon)
                    .replace(/\{link\}/g, refLink);
            }
            if (previewTags) {
                previewTags.textContent = content.hashtags || '';
            }

            if (animate && window.gsap && !prefersReducedMotion) {
                window.gsap.fromTo(
                    mockupCard,
                    { scale: 0.96, opacity: 0.7 },
                    { scale: 1, opacity: 1, duration: 0.28, ease: 'power2.out', clearProps: 'transform,opacity' }
                );
            }
        }

        catBtns.forEach((btn) => {
            btn.addEventListener('click', () => {
                state.category = btn.dataset.studioCat || 'all';
                catBtns.forEach((b) => {
                    const active = b === btn;
                    b.classList.toggle('is-active', active);
                    b.setAttribute('aria-pressed', active ? 'true' : 'false');
                });
                let firstVisible = null;
                campBtns.forEach((cb) => {
                    const cats = (cb.dataset.campaignCats || '').split(',');
                    const show = state.category === 'all' || cats.includes(state.category);
                    cb.classList.toggle('d-none', !show);
                    if (show && !firstVisible) firstVisible = cb;
                });
                if (firstVisible) {
                    const currentBtn = document.querySelector(`[data-studio-campaign="${state.campaignId}"]`);
                    if (currentBtn && currentBtn.classList.contains('d-none')) {
                        firstVisible.click();
                    }
                }
            });
        });

        campBtns.forEach((btn) => {
            btn.addEventListener('click', () => {
                state.campaignId = btn.dataset.studioCampaign;
                campBtns.forEach((b) => {
                    const active = b === btn;
                    b.classList.toggle('is-active', active);
                    b.setAttribute('aria-pressed', active ? 'true' : 'false');
                });
                renderStudio(true);
            });
        });

        varBtns.forEach((btn) => {
            btn.addEventListener('click', () => {
                state.variation = btn.dataset.studioVariation || 'editorial';
                varBtns.forEach((b) => {
                    const active = b === btn;
                    b.classList.toggle('is-active', active);
                    b.setAttribute('aria-pressed', active ? 'true' : 'false');
                });
                renderStudio(true);
            });
        });

        formatBtns.forEach((btn) => {
            btn.addEventListener('click', () => {
                state.formatId = btn.dataset.studioFormat || 'ig_post';
                formatBtns.forEach((b) => {
                    const active = b === btn;
                    b.classList.toggle('is-active', active);
                    b.setAttribute('aria-pressed', active ? 'true' : 'false');
                });
                renderStudio(true);
            });
        });

        langBtns.forEach((btn) => {
            btn.addEventListener('click', () => {
                state.lang = btn.dataset.contentLang || 'en';
                langBtns.forEach((b) => {
                    const active = b === btn;
                    b.classList.toggle('is-active', active);
                    b.setAttribute('aria-pressed', active ? 'true' : 'false');
                });
                renderStudio(true);
            });
        });

        if (copyCaptionBtn && previewCap) {
            copyCaptionBtn.addEventListener('click', () => {
                copyTextWithFeedback(copyCaptionBtn, previewCap.textContent);
            });
        }
        if (copyTagsBtn && previewTags) {
            copyTagsBtn.addEventListener('click', () => {
                copyTextWithFeedback(copyTagsBtn, previewTags.textContent);
            });
        }
        if (copyLinkBtn) {
            copyLinkBtn.addEventListener('click', () => {
                copyTextWithFeedback(copyLinkBtn, studio.referral_link || '');
            });
        }
        if (shareBtn) {
            shareBtn.addEventListener('click', async () => {
                const camp = findCampaign(state.campaignId);
                const text = `${previewCap ? previewCap.textContent : ''}\n${previewTags ? previewTags.textContent : ''}`.trim();
                const url  = studio.referral_link || '';
                if (navigator.share) {
                    try {
                        await navigator.share({ title: camp ? camp.title : 'Fresh Offer', text, url });
                        return;
                    } catch (err) {}
                }
                copyTextWithFeedback(shareBtn, `${text}\n${url}`, 'Share Kit Copied!');
            });
        }
        if (downloadBtn) {
            downloadBtn.addEventListener('click', () => {
                const camp    = findCampaign(state.campaignId);
                const fmt     = findFormat(state.formatId);
                const content = (camp && camp.content && (camp.content[state.lang] || camp.content.en)) || {};
                const coupon  = studio.coupon_code || 'KITCHEN10';
                const shortLink = studio.short_link || 'partnerhub.demo/r/meera-creates';
                try {
                    const canvas = document.createElement('canvas');
                    canvas.width  = fmt ? fmt.w : 1080;
                    canvas.height = fmt ? fmt.h : 1080;
                    const ctx = canvas.getContext('2d');
                    if (ctx) {
                        const w = canvas.width;
                        const h = canvas.height;
                        const footerH = Math.round(h * 0.34);
                        const imgH    = h - footerH;

                        ctx.fillStyle = '#161329';
                        ctx.fillRect(0, 0, w, h);

                        if (previewImg && previewImg.complete && previewImg.naturalWidth > 0) {
                            const scale = Math.max(w / previewImg.naturalWidth, imgH / previewImg.naturalHeight);
                            const dw = previewImg.naturalWidth * scale;
                            const dh = previewImg.naturalHeight * scale;
                            ctx.drawImage(previewImg, (w - dw) / 2, (imgH - dh) / 2, dw, dh);
                        }

                        ctx.fillStyle = 'rgba(22, 19, 41, 0.85)';
                        ctx.fillRect(36, 36, 260, 52);
                        ctx.fillStyle = '#FFFFFF';
                        ctx.font = 'bold 24px sans-serif';
                        ctx.fillText(content.tag || 'Fresh Pick', 56, 70, 220);

                        ctx.fillStyle = '#D5FA62';
                        ctx.fillRect(w - 280, 36, 244, 52);
                        ctx.fillStyle = '#161329';
                        ctx.font = 'bold 24px sans-serif';
                        ctx.fillText(`Code: ${coupon}`, w - 260, 70);

                        ctx.fillStyle = state.variation === 'spotlight' ? '#4B22C8' : '#161329';
                        ctx.fillRect(0, imgH, w, footerH);

                        ctx.fillStyle = '#FFFFFF';
                        ctx.font = 'bold 42px sans-serif';
                        ctx.fillText(content.headline || camp.title, 44, imgH + 78, w - 88);

                        ctx.fillStyle = 'rgba(250, 247, 255, 0.88)';
                        ctx.font = '26px sans-serif';
                        ctx.fillText(content.subline || '', 44, imgH + 128, w - 200);

                        ctx.fillStyle = '#D5FA62';
                        ctx.font = 'bold 24px monospace';
                        ctx.fillText(`${content.cta || 'Shop'} · ${shortLink}`, 44, h - 52, w - 200);

                        const q = 110;
                        ctx.fillStyle = '#FFFFFF';
                        ctx.fillRect(w - q - 40, h - q - 40, q, q);
                        ctx.fillStyle = '#161329';
                        ctx.fillRect(w - q - 28, h - q - 28, 28, 28);
                        ctx.fillStyle = '#7545FF';
                        ctx.fillRect(w - 80, h - q - 28, 28, 28);
                        ctx.fillStyle = '#161329';
                        ctx.fillRect(w - q - 28, h - 80, 28, 28);

                        const link = document.createElement('a');
                        link.download = `creator-poster-${state.campaignId}-${state.formatId}-${state.lang}.png`;
                        link.href = canvas.toDataURL('image/png');
                        document.body.appendChild(link);
                        link.click();
                        document.body.removeChild(link);
                    }
                } catch (err) {}
                copyTextWithFeedback(downloadBtn, 'saved', 'Saved!');
            });
        }

        renderStudio(false);
    }

    /* ----------------------------------------------------------------------
       6. AI Marketing Tools (Guided Non-Chatbot Sample Generator)
       ---------------------------------------------------------------------- */
    function initAiTools() {
        const form = document.getElementById('phAiToolForm');
        if (!form) return;

        const toolBtns   = document.querySelectorAll('[data-ai-tool]');
        const prodEl     = document.getElementById('aiProductSelect');
        const objEl      = document.getElementById('aiObjectiveSelect');
        const audEl      = document.getElementById('aiAudienceSelect');
        const langEl     = document.getElementById('aiLanguageSelect');
        const platEl     = document.getElementById('aiPlatformSelect');
        const titleEl    = document.getElementById('aiOutputTitle');
        const bodyEl     = document.getElementById('aiOutputBody');
        const tagsEl     = document.getElementById('aiOutputHashtags');
        const copyOutBtn = document.getElementById('aiCopyOutputBtn');

        let activeTool = 'caption';

        function generateSample() {
            const productName = prodEl ? prodEl.options[prodEl.selectedIndex].text : 'Morning Harvest Veggie Basket';
            const audience    = audEl ? audEl.options[audEl.selectedIndex].text : 'Homemakers & Families';
            const platform    = platEl ? platEl.options[platEl.selectedIndex].text : 'Instagram';
            const lang        = langEl ? langEl.value : 'en';
            const obj         = objEl ? objEl.value : 'timesave';
            const code        = 'KITCHEN10';
            const link        = 'https://partnerhub.demo/r/meera-creates';

            const templates = {
                caption: {
                    en: `Busy week made easier with ${productName}! Tailored for ${audience} on ${platform} — apply code ${code} at checkout: ${link}`,
                    hi: `${productName} के साथ रोज़ाना की रसोई और भी आसान! ${audience} के लिए खास — कोड ${code} लगाएं: ${link}`,
                    hinglish: `${productName} ke saath daily cooking ab bilkul easy! ${audience} ke liye perfect pick — code ${code} try karein: ${link}`,
                },
                hook: {
                    en: `3 Hooks for ${platform}:\n1. "Stop spending 30 minutes chopping every evening — try this instead."\n2. "What arrived in my ${productName} box this morning (honest peek)."\n3. "Quick ${obj === 'perk' ? '10% savings' : 'time-saver'} tip for ${audience}!"`,
                    hi: `${platform} के लिए 3 हुक्स:\n1. "शाम को 30 मिनट सब्ज़ी काटने से बचें — यह आसान तरीका अपनाएं।"\n2. "आज सुबह मेरी ${productName} बास्केट में क्या आया, देखें।"\n3. "${audience} के लिए झटपट बचत और ताज़गी!"`,
                    hinglish: `${platform} ke liye 3 Hooks:\n1. "Roz shaam 30 min chopping band karo — yeh try karo."\n2. "Subah-subah mere ${productName} mein kya fresh aaya!"\n3. "${audience} ke liye simple kitchen upgrade!"`,
                },
                whatsapp: {
                    en: `Hi everyone! Sharing a fresh find I've been loving for quick home meals — ${productName}. If you'd like to try it, code ${code} gives buyer savings here: ${link}`,
                    hi: `नमस्ते! घर के ताज़ा खाने के लिए ${productName} बहुत काम का पैक है। अगर आप आज़माना चाहें तो कोड ${code} से छूट पा सकते हैं: ${link}`,
                    hinglish: `Hello everyone! Ghar ke daily meals ke liye ${productName} kaafi fresh aur time-saving hai. Try karna ho toh code ${code} se 10% save kar sakte hain: ${link}`,
                },
                reel_script: {
                    en: `[Text-Only Reel Script · 15s — Video rendering disabled]\n• 0–3s (Visual): Open fridge / counter with ${productName}.\n• 3–9s (Hook): "Zero chopping rush tonight — everything comes washed and ready."\n• 9–15s (CTA): Show cooked dish + text overlay: "Use code ${code} · Link in bio"`,
                    hi: `[केवल टेक्स्ट रील स्क्रिप्ट · 15 सेकंड]\n• 0–3s: काउंटर पर ${productName} दिखाएं।\n• 3–9s: "आज बिना सब्ज़ी काटे 10 मिनट में ताज़ा डिनर तैयार।"\n• 9–15s: तैयार डिश + टेक्स्ट: "कोड ${code} · लिंक बायो में"`,
                    hinglish: `[Text-Only Reel Script · 15s]\n• 0–3s: Counter pe ${productName} open karte hue dikhao.\n• 3–9s: "Aaj zero chopping rush — sab washed & ready milta hai."\n• 9–15s: Final dish + screen text: "Code ${code} · Link in bio"`,
                },
            };

            const toolLabel = document.querySelector(`[data-ai-tool="${activeTool}"] .ph-ai-tool-name`)?.textContent || 'Sample Output';
            const set = templates[activeTool] || {
                en: `Sample ${toolLabel} for ${productName} (${platform} · ${audience}):\n• Focus on fresh quality and zero-prep convenience.\n• Include your auto-assigned code ${code} and link ${link}.`,
                hi: `${productName} के लिए सैंपल ${toolLabel}:\n• ताज़गी और समय की बचत पर ध्यान दें।\n• अपना कोड ${code} और लिंक ${link} साथ जोड़ें।`,
                hinglish: `${productName} ke liye sample ${toolLabel}:\n• Fresh quality aur zero-prep time-saving highlight karein.\n• Apna code ${code} aur link ${link} zaroor add karein.`,
            };

            if (titleEl) titleEl.textContent = `${toolLabel} · Demo Preview`;
            if (bodyEl) bodyEl.textContent = set[lang] || set.en;
            if (tagsEl) tagsEl.textContent = '#FreshKitchen #ReadyToCook #HomeMeals #DailyFresh #SmartCooking';
        }

        toolBtns.forEach((btn) => {
            btn.addEventListener('click', () => {
                activeTool = btn.dataset.aiTool || 'caption';
                toolBtns.forEach((b) => {
                    const active = b === btn;
                    b.classList.toggle('is-active', active);
                    b.setAttribute('aria-pressed', active ? 'true' : 'false');
                });
                generateSample();
            });
        });

        form.addEventListener('submit', (e) => {
            e.preventDefault();
            generateSample();
        });

        [prodEl, objEl, audEl, langEl, platEl].forEach((el) => {
            if (el) el.addEventListener('change', generateSample);
        });

        if (copyOutBtn && bodyEl) {
            copyOutBtn.addEventListener('click', () => {
                const combined = `${bodyEl.textContent}\n\n${tagsEl ? tagsEl.textContent : ''}`.trim();
                copyTextWithFeedback(copyOutBtn, combined);
            });
        }

        generateSample();
    }

    /* ----------------------------------------------------------------------
       7. Sales & Analytics Zero-State + Illustrative Preview Toggles
       ---------------------------------------------------------------------- */
    function initSalesAndAnalytics() {
        const salesToggle = document.getElementById('phToggleSampleOrders');
        const emptyBox    = document.getElementById('phSalesEmptyState');
        const dataBox     = document.getElementById('phSalesDataWrap');
        const searchIn    = document.getElementById('phSalesSearch');
        const statusSel   = document.getElementById('phSalesStatusFilter');

        if (salesToggle && emptyBox && dataBox) {
            salesToggle.addEventListener('change', () => {
                const showSample = salesToggle.checked;
                emptyBox.classList.toggle('d-none', showSample);
                dataBox.classList.toggle('d-none', !showSample);
            });
        }

        function filterSalesRows() {
            const q = (searchIn ? searchIn.value : '').toLowerCase().trim();
            const st = (statusSel ? statusSel.value : 'all').toLowerCase();
            document.querySelectorAll('[data-sale-row]').forEach((row) => {
                const ref = (row.dataset.saleRef || '').toLowerCase();
                const rowSt = (row.dataset.saleStatus || '').toLowerCase();
                const match = (!q || ref.includes(q)) && (st === 'all' || rowSt === st);
                row.classList.toggle('d-none', !match);
            });
        }
        if (searchIn) searchIn.addEventListener('input', filterSalesRows);
        if (statusSel) statusSel.addEventListener('change', filterSalesRows);

        // Analytics Chart.js (honest 0-state default)
        const chartCanvas = document.getElementById('phAnalyticsChart');
        const analyticsToggle = document.getElementById('phToggleSampleAnalytics');
        if (chartCanvas && window.Chart) {
            const ctx = chartCanvas.getContext('2d');
            const zeroData = [0, 0, 0, 0, 0, 0, 0];
            const sampleData = [12, 19, 15, 28, 24, 35, 31];
            const chart = new window.Chart(ctx, {
                type: 'line',
                data: {
                    labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
                    datasets: [{
                        label: 'Referral Clicks',
                        data: zeroData,
                        borderColor: '#7545FF',
                        backgroundColor: 'rgba(117, 69, 255, 0.14)',
                        fill: true,
                        tension: 0.35,
                        borderWidth: 3,
                    }],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: { y: { beginAtZero: true, suggestedMax: 10 } },
                },
            });

            if (analyticsToggle) {
                analyticsToggle.addEventListener('change', () => {
                    const useSample = analyticsToggle.checked;
                    chart.data.datasets[0].data = useSample ? sampleData : zeroData;
                    chart.update(prefersReducedMotion ? 'none' : undefined);
                    const note = document.getElementById('phAnalyticsModeNote');
                    if (note) {
                        note.textContent = useSample
                            ? 'Showing illustrative sample click layout only — not your real traffic.'
                            : 'Zero-data state: real clicks appear here after your account goes live and shares are tracked.';
                    }
                });
            }
        }
    }

    /* ----------------------------------------------------------------------
       8. Notifications, Membership Toggle & Profile/Help Demo Forms
       ---------------------------------------------------------------------- */
    function initMiscPortalControls() {
        // Notification category filter + mark all read
        document.querySelectorAll('[data-notif-filter]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const cat = btn.dataset.notifFilter || 'all';
                document.querySelectorAll('[data-notif-filter]').forEach((b) => b.classList.toggle('is-active', b === btn));
                document.querySelectorAll('[data-notif-cat]').forEach((card) => {
                    const show = cat === 'all' || card.dataset.notifCat === cat;
                    card.classList.toggle('d-none', !show);
                });
            });
        });

        const markAllBtn = document.getElementById('phMarkAllReadBtn');
        if (markAllBtn) {
            markAllBtn.addEventListener('click', () => {
                document.querySelectorAll('.ph-notif-card.is-unread').forEach((el) => el.classList.remove('is-unread'));
                document.querySelectorAll('.ph-unread-badge').forEach((b) => b.classList.add('d-none'));
                markAllBtn.disabled = true;
                markAllBtn.textContent = 'All Marked Read (Demo)';
            });
        }

        // Membership Billing Switch
        document.querySelectorAll('[data-billing]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const mode = btn.dataset.billing || 'monthly';
                document.querySelectorAll('[data-billing]').forEach((b) => {
                    const active = b === btn;
                    b.classList.toggle('is-active', active);
                    b.setAttribute('aria-pressed', active ? 'true' : 'false');
                });
                document.querySelectorAll('[data-price-monthly]').forEach((el) => {
                    const raw = mode === 'quarterly' ? el.dataset.priceQuarterly : el.dataset.priceMonthly;
                    el.textContent = `₹${Number(raw).toLocaleString('en-IN')}`;
                });
                document.querySelectorAll('[data-period-monthly]').forEach((el) => {
                    el.textContent = mode === 'quarterly' ? el.dataset.periodQuarterly : el.dataset.periodMonthly;
                });
            });
        });

        // Demo-only forms (Profile, Support)
        document.querySelectorAll('[data-portal-demo-form]').forEach((form) => {
            form.addEventListener('submit', (e) => {
                e.preventDefault();
                if (!form.checkValidity()) {
                    form.classList.add('was-validated');
                    return;
                }
                const alertEl = form.querySelector('[data-demo-feedback]');
                if (alertEl) {
                    alertEl.classList.remove('d-none');
                }
            });
        });
    }

    document.addEventListener('DOMContentLoaded', () => {
        initSidebar();
        initMobileMoreDrawer();
        initGlobalCopyAndQr();
        initOnboarding();
        initPortalStudio();
        initAiTools();
        initSalesAndAnalytics();
        initMiscPortalControls();
    });
})();
