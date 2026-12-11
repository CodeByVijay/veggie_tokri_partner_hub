/* Partner Hub portal navigation and creative previews. */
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
        const previewHead   = document.getElementById('studioPreviewHeadline');
        const previewSub    = document.getElementById('studioPreviewSubline');
        const posterCta     = document.getElementById('studioPosterCta');
        const formatBadge   = document.getElementById('studioActiveFormatLabel');
        const formatSpec    = document.getElementById('studioActiveFormatSpec');
        const capMetaEl     = document.getElementById('studioCaptionMeta');
        const previewCap    = document.getElementById('studioPreviewCaption');
        const previewTags   = document.getElementById('studioPreviewHashtags');
        const metaAudience  = document.getElementById('studioCampaignAudience');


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

            mockupCard.className = `ph-creative-mockup aspect-${fmt.aspect} var-${state.variation}`;

            if (previewImg && previewImg.getAttribute('src') !== camp.image) {
                previewImg.src = camp.image;
                previewImg.alt = camp.title;
            }
            if (posterTag) posterTag.textContent = content.tag || '';
            if (previewHead) previewHead.textContent = content.headline || camp.title;
            if (previewSub) previewSub.textContent = content.subline || '';
            if (posterCta) posterCta.textContent = content.cta || 'Shop Fresh';

            if (formatBadge) formatBadge.textContent = fmt.label;
            if (formatSpec) formatSpec.textContent = fmt.spec;
            if (capMetaEl) capMetaEl.textContent = `${fmt.label} · ${langLabels[state.lang] || 'English'}`;
            if (metaAudience) metaAudience.textContent = camp.audience || '';

            if (previewCap) {
                previewCap.textContent = (content.caption || '')
                    .replace(/\{coupon\}/g, '[sample coupon]')
                    .replace(/\{link\}/g, '[sample link]');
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

        let activeTool = 'caption';

        function generateSample() {
            const productName = prodEl ? prodEl.options[prodEl.selectedIndex].text : 'Morning Harvest Veggie Basket';
            const audience    = audEl ? audEl.options[audEl.selectedIndex].text : 'Homemakers & Families';
            const platform    = platEl ? platEl.options[platEl.selectedIndex].text : 'Instagram';
            const lang        = langEl ? langEl.value : 'en';
            const obj         = objEl ? objEl.value : 'timesave';
            const code        = '[sample coupon]';
            const link        = '[sample link]';

            const templates = {
                caption: {
                    en: `Busy week made easier with ${productName}! Tailored for ${audience} on ${platform} — apply code ${code} at checkout: ${link}`,
                    hi: `${productName} के साथ रोज़ाना की रसोई और भी आसान! ${audience} के लिए खास — कोड ${code} लगाएं: ${link}`,
                    hinglish: `${productName} ke saath daily cooking ab bilkul easy! ${audience} ke liye perfect pick — code ${code} try karein: ${link}`,
                },
                hook: {
                    en: `3 Hooks for ${platform}:\n1. "Stop spending 30 minutes chopping every evening — try this instead."\n2. "What arrived in my ${productName} box this morning (honest peek)."\n3. "Quick ${obj === 'perk' ? 'savings' : 'time-saver'} tip for ${audience}!"`,
                    hi: `${platform} के लिए 3 हुक्स:\n1. "शाम को 30 मिनट सब्ज़ी काटने से बचें — यह आसान तरीका अपनाएं।"\n2. "आज सुबह मेरी ${productName} बास्केट में क्या आया, देखें।"\n3. "${audience} के लिए झटपट बचत और ताज़गी!"`,
                    hinglish: `${platform} ke liye 3 Hooks:\n1. "Roz shaam 30 min chopping band karo — yeh try karo."\n2. "Subah-subah mere ${productName} mein kya fresh aaya!"\n3. "${audience} ke liye simple kitchen upgrade!"`,
                },
                whatsapp: {
                    en: `Hi everyone! Sharing a fresh find I've been loving for quick home meals — ${productName}. If you'd like to try it, code ${code} gives buyer savings here: ${link}`,
                    hi: `नमस्ते! घर के ताज़ा खाने के लिए ${productName} बहुत काम का पैक है। अगर आप आज़माना चाहें तो कोड ${code} से छूट पा सकते हैं: ${link}`,
                    hinglish: `Hello everyone! Ghar ke daily meals ke liye ${productName} kaafi fresh aur time-saving hai. Try karna ho toh code ${code} se sample savings kar sakte hain: ${link}`,
                },
                reel_script: {
                    en: `[Text-Only Reel Script · 15s — Video rendering disabled]\n• 0–3s (Visual): Open fridge / counter with ${productName}.\n• 3–9s (Hook): "Zero chopping rush tonight — everything comes washed and ready."\n• 9–15s (CTA): Show cooked dish + text overlay: "Use code ${code} · Link in bio"`,
                    hi: `[केवल टेक्स्ट रील स्क्रिप्ट · 15 सेकंड]\n• 0–3s: काउंटर पर ${productName} दिखाएं।\n• 3–9s: "आज बिना सब्ज़ी काटे 10 मिनट में ताज़ा डिनर तैयार।"\n• 9–15s: तैयार डिश + टेक्स्ट: "कोड ${code} · लिंक बायो में"`,
                    hinglish: `[Text-Only Reel Script · 15s]\n• 0–3s: Counter pe ${productName} open karte hue dikhao.\n• 3–9s: "Aaj zero chopping rush — sab washed & ready milta hai."\n• 9–15s: Final dish + screen text: "Code ${code} · Link in bio"`,
                },
            };

            const toolLabel = document.querySelector(`[data-ai-tool="${activeTool}"] .ph-ai-tool-name`)?.textContent || 'Sample Output';
            const set = templates[activeTool] || {
                en: `Sample ${toolLabel} for ${productName} (${platform} · ${audience}):\n• Focus on fresh quality and zero-prep convenience.\n• Include a sample code ${code} and link ${link}.`,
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

        generateSample();
    }

    function fallbackCopy(text) {
        const ta = document.createElement('textarea');
        ta.value = text;
        ta.setAttribute('readonly', '');
        ta.style.position = 'fixed';
        ta.style.top = '0';
        ta.style.left = '-9999px';
        ta.style.opacity = '0';
        document.body.appendChild(ta);
        ta.focus();
        ta.select();
        try {
            ta.setSelectionRange(0, text.length);
        } catch (err) {}
        let ok = false;
        try {
            ok = document.execCommand('copy') === true;
        } catch (err) {
            ok = false;
        }
        document.body.removeChild(ta);
        return ok;
    }

    function initCopyButtons() {
        document.addEventListener('click', (e) => {
            const btn = e.target && e.target.closest ? e.target.closest('[data-copy-text]') : null;
            if (!btn) return;
            if (btn.disabled || btn.getAttribute('aria-disabled') === 'true') return;
            const text = btn.getAttribute('data-copy-text') || '';
            if (!text) return;

            const labelEl = btn.querySelector('[data-copy-label]') || btn.querySelector('span:last-child');
            const origText = labelEl ? labelEl.textContent : btn.textContent;
            const successMsg = btn.getAttribute('data-copy-success') || 'Copied!';
            const failMsg = 'Copy failed';

            const showFeedback = (msg, ok) => {
                btn.classList.toggle('is-copied', ok);
                if (labelEl) {
                    labelEl.textContent = msg;
                } else {
                    btn.textContent = msg;
                }
                window.setTimeout(() => {
                    btn.classList.remove('is-copied');
                    if (labelEl) {
                        labelEl.textContent = origText;
                    } else {
                        btn.textContent = origText;
                    }
                }, 1800);
            };

            if (navigator.clipboard && window.isSecureContext && typeof navigator.clipboard.writeText === 'function') {
                navigator.clipboard.writeText(text).then(() => {
                    showFeedback(successMsg, true);
                }).catch(() => {
                    const ok = fallbackCopy(text);
                    showFeedback(ok ? successMsg : failMsg, ok);
                });
            } else {
                const ok = fallbackCopy(text);
                showFeedback(ok ? successMsg : failMsg, ok);
            }
        });
    }

    document.addEventListener('DOMContentLoaded', () => {
        initCopyButtons();
        initSidebar();
        initMobileMoreDrawer();
        initPortalStudio();
        initAiTools();
    });
})();
