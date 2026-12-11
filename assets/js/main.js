/**
 * Partner Hub V4 — Motion System, Mobile Drawer & Interactive Studio
 * Local-only JS: GSAP 3 + ScrollTrigger, Chart.js 4 (non-financial engagement preview),
 * Persona Spotlight, Creative Studio Workbench, and Accessible Navigation Drawer.
 */

(function () {
    'use strict';

    const prefersReducedMotion = Boolean(
        window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches
    );

    const data = window.PH_DATA || {};
    const currencySymbol = data.currency || '₹';

    function formatInr(amount) {
        const negative = amount < 0;
        const num = Math.round(Math.abs(amount));
        const str = String(num);
        let formatted = str;
        if (str.length > 3) {
            const last3 = str.slice(-3);
            const rest = str.slice(0, -3).replace(/\B(?=(\d{2})+(?!\d))/g, ',');
            formatted = rest + ',' + last3;
        }
        return (negative ? '-' : '') + currencySymbol + formatted;
    }

    function formatCount(n) {
        return Math.round(n).toLocaleString('en-IN');
    }

    function animateNumber(el, targetValue, formatter) {
        if (!el) return;
        const formatFn = formatter || formatCount;
        const prev = Number(el.dataset.numVal);
        el.dataset.numVal = String(targetValue);

        if (prefersReducedMotion || Number.isNaN(prev)) {
            el.textContent = formatFn(targetValue);
            return;
        }

        if (window.gsap) {
            const counter = { val: prev };
            window.gsap.to(counter, {
                val: targetValue,
                duration: 0.34,
                ease: 'power2.out',
                overwrite: 'auto',
                onUpdate: () => {
                    el.textContent = formatFn(counter.val);
                },
                onComplete: () => {
                    el.textContent = formatFn(targetValue);
                },
            });
            return;
        }

        el.textContent = formatFn(targetValue);
    }

    function copyTextWithFeedback(btn, text) {
        if (!btn || !text || btn.disabled || btn.getAttribute('aria-disabled') === 'true') return;
        const labelEl = btn.querySelector('[data-copy-label]') || btn.querySelector('span:last-child');
        const originalText = labelEl ? labelEl.textContent : '';
        const copiedText = btn.getAttribute('data-copy-success') || ((data.labels && data.labels.copied) ? data.labels.copied : 'Copied!');

        const applyFeedback = (msg, ok) => {
            btn.classList.toggle('is-copied', ok);
            if (labelEl) labelEl.textContent = msg;
            window.setTimeout(() => {
                btn.classList.remove('is-copied');
                if (labelEl) labelEl.textContent = originalText;
            }, 1600);
        };

        if (navigator.clipboard && window.isSecureContext && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(text).then(() => applyFeedback(copiedText, true)).catch(() => {
                const ok = fallbackCopy(text);
                applyFeedback(ok ? copiedText : 'Copy failed', ok);
            });
        } else {
            const ok = fallbackCopy(text);
            applyFeedback(ok ? copiedText : 'Copy failed', ok);
        }
    }

    function fallbackCopy(text) {
        const ta = document.createElement('textarea');
        ta.value = text;
        ta.setAttribute('readonly', '');
        ta.style.position = 'fixed';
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

    /* ----------------------------------------------------------------------
       1. Accessible Animated Mobile Navigation Drawer & Sticky Header Spy
       ---------------------------------------------------------------------- */
    function initHeaderAndDrawer() {
        const header    = document.getElementById('siteHeader');
        const menuBtn   = document.getElementById('phMenuBtn');
        const closeBtn  = document.getElementById('phMenuCloseBtn');
        const drawer    = document.getElementById('phMobileNav');
        const backdrop  = document.getElementById('phMobileBackdrop');
        const navLinks  = Array.from(document.querySelectorAll('.ph-nav-link[data-nav-target]'));
        const drawerLinks = Array.from(document.querySelectorAll('.ph-drawer-link[data-nav-target]'));

        function onScroll() {
            if (header) {
                header.classList.toggle('is-scrolled', window.scrollY > 16);
            }
        }
        window.addEventListener('scroll', onScroll, { passive: true });
        onScroll();

        function setActiveNav(navTarget) {
            navLinks.forEach((l) => l.classList.toggle('is-active', l.dataset.navTarget === navTarget));
            drawerLinks.forEach((l) => l.classList.toggle('is-active', l.dataset.navTarget === navTarget));
        }

        // Active Section Spy & Deterministic Anchor Navigation across Desktop & Mobile
        const sectionToNav = {
            'home': 'home',
            'who-can-join': 'who-can-join',
            'how-it-works': 'how-it-works',
            'marketing-studio': 'marketing-studio',
            'share-your-way': 'benefits',
            'benefits': 'benefits',
            'dashboard-preview': 'benefits',
            'plans': 'plans',
            'trust': 'plans',
            'faq': 'faq',
            'final-cta': 'faq',
        };
        let manualNavTarget = null;
        let manualNavTimer = null;

        function getHeaderOffset() {
            return header ? Math.ceil(header.getBoundingClientRect().height) + 12 : 88;
        }

        function scrollToSection(targetId, updateHistory) {
            const targetEl = targetId ? document.getElementById(targetId) : null;
            if (!targetEl) return false;
            const navTarget = sectionToNav[targetId] || targetId;
            setActiveNav(navTarget);

            manualNavTarget = navTarget;
            if (manualNavTimer) clearTimeout(manualNavTimer);
            manualNavTimer = setTimeout(() => {
                manualNavTarget = null;
            }, prefersReducedMotion ? 100 : 950);

            const targetTop = Math.max(0, Math.round(targetEl.getBoundingClientRect().top + window.scrollY - getHeaderOffset()));
            window.scrollTo({
                top: targetTop,
                behavior: prefersReducedMotion ? 'auto' : 'smooth',
            });

            if (updateHistory && window.history && typeof window.history.pushState === 'function') {
                const nextHash = '#' + targetId;
                if (window.location.hash !== nextHash) {
                    window.history.pushState(null, '', nextHash);
                }
            }
            return true;
        }

        if (document.body.dataset.page === 'home') {
            const sections = Object.keys(sectionToNav)
                .map((id) => document.getElementById(id))
                .filter(Boolean);

            let scrollRaf = null;
            function syncActiveNavOnScroll() {
                scrollRaf = null;
                if (manualNavTarget) {
                    setActiveNav(manualNavTarget);
                    return;
                }
                const scrollY = window.scrollY || window.pageYOffset || 0;
                if (scrollY < 40) {
                    setActiveNav('home');
                    return;
                }
                if (scrollY + window.innerHeight >= document.documentElement.scrollHeight - 40) {
                    setActiveNav('faq');
                    return;
                }

                const triggerLine = Math.max(getHeaderOffset() + 60, Math.round(window.innerHeight * 0.32));
                let activeTarget = 'home';
                for (let i = 0; i < sections.length; i += 1) {
                    const sec = sections[i];
                    if (sec.offsetParent === null) continue;
                    const rect = sec.getBoundingClientRect();
                    if (rect.top <= triggerLine) {
                        activeTarget = sectionToNav[sec.id] || activeTarget;
                    }
                }
                setActiveNav(activeTarget);
            }

            window.addEventListener('scroll', () => {
                if (!scrollRaf) {
                    scrollRaf = window.requestAnimationFrame(syncActiveNavOnScroll);
                }
            }, { passive: true });
            window.addEventListener('resize', () => {
                if (!scrollRaf) {
                    scrollRaf = window.requestAnimationFrame(syncActiveNavOnScroll);
                }
            }, { passive: true });

            // Desktop nav & brand hash links
            document.querySelectorAll('.ph-nav-link[data-nav-target], .ph-brand-link').forEach((link) => {
                link.addEventListener('click', (e) => {
                    const href = link.getAttribute('href') || '';
                    const hashIdx = href.indexOf('#');
                    const targetId = hashIdx !== -1 ? href.slice(hashIdx + 1) : '';
                    if (targetId && scrollToSection(targetId, true)) {
                        e.preventDefault();
                    }
                });
            });

            // Handle initial hash URL, refresh, and browser back/forward
            function handleHashNavigation() {
                const rawHash = window.location.hash ? window.location.hash.slice(1) : '';
                if (rawHash && document.getElementById(rawHash)) {
                    scrollToSection(rawHash, false);
                } else {
                    syncActiveNavOnScroll();
                }
            }

            window.addEventListener('hashchange', handleHashNavigation);
            window.addEventListener('popstate', handleHashNavigation);
            if (window.location.hash && document.getElementById(window.location.hash.slice(1))) {
                window.requestAnimationFrame(() => scrollToSection(window.location.hash.slice(1), false));
            } else {
                syncActiveNavOnScroll();
            }
        }

        // Custom Drawer Controller (Scroll-Safe Lock & Restore)
        if (!menuBtn || !drawer || !backdrop) return;

        let isOpen = false;
        let lastFocusedEl = null;
        let savedScrollY = 0;

        function safeFocusNoScroll(el) {
            if (!el || typeof el.focus !== 'function') return;
            try {
                el.focus({ preventScroll: true });
            } catch (err) {
                el.focus();
            }
        }

        function getFocusableEls() {
            return Array.from(
                drawer.querySelectorAll('a[href], button:not([disabled]), [tabindex]:not([tabindex="-1"])')
            ).filter((el) => el.offsetParent !== null);
        }

        function openDrawer() {
            if (isOpen) return;
            isOpen = true;
            lastFocusedEl = document.activeElement;
            savedScrollY = window.scrollY || window.pageYOffset || 0;

            backdrop.hidden = false;
            backdrop.setAttribute('aria-hidden', 'false');
            window.requestAnimationFrame(() => backdrop.classList.add('is-open'));

            drawer.classList.add('is-open');
            drawer.setAttribute('aria-hidden', 'false');
            menuBtn.classList.add('is-open');
            menuBtn.setAttribute('aria-expanded', 'true');

            document.body.style.position = 'fixed';
            document.body.style.top = `-${savedScrollY}px`;
            document.body.style.left = '0';
            document.body.style.right = '0';
            document.body.style.width = '100%';
            document.body.classList.add('ph-drawer-open');

            if (window.gsap && !prefersReducedMotion) {
                const items = drawer.querySelectorAll('.ph-drawer-item');
                window.gsap.fromTo(
                    items,
                    { x: 22, opacity: 0 },
                    { x: 0, opacity: 1, duration: 0.34, stagger: 0.045, ease: 'power2.out', clearProps: 'transform,opacity' }
                );
            }

            window.requestAnimationFrame(() => {
                if (isOpen && closeBtn) safeFocusNoScroll(closeBtn);
            });
        }

        function closeDrawer(restoreFocus = true) {
            if (!isOpen) return;
            isOpen = false;

            backdrop.classList.remove('is-open');
            backdrop.setAttribute('aria-hidden', 'true');
            drawer.classList.remove('is-open');
            drawer.setAttribute('aria-hidden', 'true');
            menuBtn.classList.remove('is-open');
            menuBtn.setAttribute('aria-expanded', 'false');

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

        menuBtn.addEventListener('click', () => {
            if (isOpen) closeDrawer(true);
            else openDrawer();
        });

        if (closeBtn) {
            closeBtn.addEventListener('click', () => closeDrawer(true));
        }

        backdrop.addEventListener('click', () => closeDrawer(true));

        drawer.querySelectorAll('[data-mobile-nav]').forEach((link) => {
            link.addEventListener('click', (e) => {
                const href = link.getAttribute('href') || '';
                const hashIdx = href.indexOf('#');
                const targetId = hashIdx !== -1 ? href.slice(hashIdx + 1) : '';
                const targetEl = targetId ? document.getElementById(targetId) : null;

                if (targetEl && document.body.dataset.page === 'home') {
                    e.preventDefault();
                    closeDrawer(false);
                    scrollToSection(targetId, true);
                } else {
                    closeDrawer(false);
                }
            });
        });

        document.addEventListener('keydown', (e) => {
            if (!isOpen) return;
            if (e.key === 'Escape') {
                e.preventDefault();
                closeDrawer(true);
                return;
            }
            if (e.key === 'Tab') {
                const focusables = getFocusableEls();
                if (!focusables.length) return;
                const first = focusables[0];
                const last = focusables[focusables.length - 1];
                if (e.shiftKey && document.activeElement === first) {
                    e.preventDefault();
                    last.focus();
                } else if (!e.shiftKey && document.activeElement === last) {
                    e.preventDefault();
                    first.focus();
                }
            }
        });
    }

    /* ----------------------------------------------------------------------
       2. Section-Tailored GSAP & ScrollTrigger Choreography
       ---------------------------------------------------------------------- */
    function initMotionSystem() {
        if (prefersReducedMotion || !window.gsap) return;
        const gsap = window.gsap;
        const ScrollTrigger = window.ScrollTrigger;
        if (ScrollTrigger) {
            gsap.registerPlugin(ScrollTrigger);
        }

        // Section 1: Kinetic Masked Headline Lines + Visual Stage Assembly
        const heroLines  = document.querySelectorAll('[data-hero-line]');
        const heroFades  = document.querySelectorAll('[data-hero-fade]');
        const heroStage  = document.querySelector('[data-hero-stage]');
        const heroFloats = document.querySelectorAll('[data-hero-float]');

        if (heroLines.length || heroFades.length) {
            const tl = gsap.timeline({ defaults: { ease: 'power3.out', clearProps: 'transform,opacity' } });
            if (heroLines.length) {
                tl.from(heroLines, {
                    yPercent: 108,
                    duration: 0.72,
                    stagger: 0.1,
                });
            }
            if (heroFades.length) {
                tl.from(heroFades, {
                    y: 18,
                    opacity: 0,
                    duration: 0.56,
                    stagger: 0.08,
                }, '-=0.45');
            }
            if (heroStage) {
                tl.from(heroStage, {
                    y: 22,
                    scale: 0.965,
                    opacity: 0,
                    duration: 0.72,
                }, '-=0.5');
            }
            if (heroFloats.length) {
                tl.from(heroFloats, {
                    y: 16,
                    opacity: 0,
                    duration: 0.48,
                    stagger: 0.12,
                }, '-=0.38');
            }
        }

        if (ScrollTrigger) {
            // Section headers & distinct non-uniform scroll entrances
            document.querySelectorAll('[data-reveal]').forEach((el) => {
                gsap.from(el, {
                    y: 22,
                    opacity: 0,
                    duration: 0.62,
                    ease: 'power2.out',
                    clearProps: 'transform,opacity',
                    scrollTrigger: {
                        trigger: el,
                        start: 'top 88%',
                        once: true,
                    },
                });
            });

            // Staggered item groups with subtle scale personality
            document.querySelectorAll('[data-stagger-group]').forEach((group) => {
                const children = group.querySelectorAll('[data-stagger-item]');
                if (!children.length) return;
                gsap.from(children, {
                    y: 24,
                    scale: 0.97,
                    opacity: 0,
                    duration: 0.56,
                    stagger: 0.075,
                    ease: 'power2.out',
                    clearProps: 'transform,opacity',
                    scrollTrigger: {
                        trigger: group,
                        start: 'top 85%',
                        once: true,
                    },
                });
            });

            // Section 3: Animated SVG Ribbon Path
            const journeyStroke = document.getElementById('phJourneyStroke');
            if (journeyStroke) {
                gsap.fromTo(
                    journeyStroke,
                    { strokeDashoffset: 960 },
                    {
                        strokeDashoffset: 0,
                        duration: 1.2,
                        ease: 'power2.out',
                        scrollTrigger: {
                            trigger: '#how-it-works',
                            start: 'top 76%',
                            once: true,
                        },
                    }
                );
            }

            // Desktop-only subtle parallax, ambient orbit/float, and magnetic buttons
            const mm = gsap.matchMedia();
            mm.add('(min-width: 992px) and (hover: hover)', () => {
                if (heroFloats.length) {
                    gsap.to(heroFloats, {
                        y: -5,
                        duration: 3.3,
                        ease: 'sine.inOut',
                        yoyo: true,
                        repeat: -1,
                        stagger: 0.55,
                    });
                }

                const orbitSvg = document.querySelector('.ph-hero-orbit-svg');
                if (orbitSvg) {
                    gsap.to(orbitSvg, {
                        rotation: 360,
                        duration: 60,
                        repeat: -1,
                        ease: 'none',
                    });
                }

                document.querySelectorAll('[data-parallax]').forEach((el) => {
                    const depth = Number(el.dataset.parallax || 0.1);
                    gsap.to(el, {
                        yPercent: depth * 36,
                        ease: 'none',
                        scrollTrigger: {
                            trigger: '.ph-hero',
                            start: 'top top',
                            end: 'bottom top',
                            scrub: 0.8,
                        },
                    });
                });

                document.querySelectorAll('.ph-magnetic').forEach((btn) => {
                    btn.addEventListener('mousemove', (e) => {
                        const rect = btn.getBoundingClientRect();
                        const dx = (e.clientX - (rect.left + rect.width / 2)) * 0.14;
                        const dy = (e.clientY - (rect.top + rect.height / 2)) * 0.18;
                        gsap.to(btn, { x: dx, y: dy, duration: 0.25, ease: 'power2.out' });
                    });
                    btn.addEventListener('mouseleave', () => {
                        gsap.to(btn, { x: 0, y: 0, duration: 0.45, ease: 'elastic.out(1, 0.5)' });
                    });
                });
            });

            window.addEventListener('load', () => {
                ScrollTrigger.refresh();
            });
        }
    }

    /* ----------------------------------------------------------------------
       3. Made for People Like You — Interactive Personality Stage
       ---------------------------------------------------------------------- */
    function initPersonaSpotlight() {
        const personas = data.personas;
        if (!personas) return;

        const tabBtns   = document.querySelectorAll('[data-persona-btn]');
        const showcase  = document.getElementById('personaShowcase');
        const stageCopy = document.getElementById('personaStageCopy');
        const shareCard = document.getElementById('personaShareCard');
        const elChannel = document.getElementById('personaChannelText');
        const elTitle   = document.getElementById('personaTitle');
        const elDesc    = document.getElementById('personaDesc');
        const elImg     = document.getElementById('personaImg');
        const elSChan   = document.getElementById('personaShareChannel');
        const elQuote   = document.getElementById('personaSamplePost');
        const elCode    = document.getElementById('personaSampleCode');

        if (!tabBtns.length || !elTitle) return;

        tabBtns.forEach((btn) => {
            btn.addEventListener('click', () => {
                const pid = btn.dataset.personaBtn;
                const item = personas[pid];
                if (!item) return;

                tabBtns.forEach((b) => {
                    const active = b === btn;
                    b.classList.toggle('is-active', active);
                    b.setAttribute('aria-selected', active ? 'true' : 'false');
                });

                if (showcase) {
                    showcase.classList.remove('tone-violet', 'tone-coral', 'tone-lime');
                    if (item.tone) showcase.classList.add('tone-' + item.tone);
                }

                if (elChannel) elChannel.textContent = item.channel;
                if (elTitle) elTitle.textContent = item.title;
                if (elDesc) elDesc.textContent = item.desc;
                if (elImg) {
                    elImg.src = item.image;
                    elImg.alt = item.title;
                }
                if (elSChan) elSChan.textContent = item.channel;
                if (elQuote) elQuote.textContent = item.sample_post;
                if (elCode) elCode.textContent = item.sample_code;

                if (window.gsap && !prefersReducedMotion && stageCopy && shareCard) {
                    window.gsap.fromTo(
                        [stageCopy, shareCard],
                        { opacity: 0.35, y: 8 },
                        { opacity: 1, y: 0, duration: 0.34, ease: 'power2.out', clearProps: 'transform,opacity' }
                    );
                }
            });
        });
    }

    /* ----------------------------------------------------------------------
       4. Personal Creative Studio & Deterministic QR Generator
       ---------------------------------------------------------------------- */
    function buildDemoQrSvg(seedText) {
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

        return `<svg viewBox="0 0 ${size} ${size}" width="72" height="72" aria-hidden="true">${rects}</svg>`;
    }

    function initMarketingStudio() {
        const studioData = data.studio;
        if (!studioData) return;

        const formatBtns   = document.querySelectorAll('[data-studio-format]');
        const creativeBtns = document.querySelectorAll('[data-studio-creative]');
        const langBtns     = document.querySelectorAll('[data-content-lang]');

        const mockupCard     = document.getElementById('studioMockupCard');
        const formatLabel    = document.getElementById('studioActiveFormatLabel');
        const capFormatLbl   = document.getElementById('studioCaptionFormatLabel');
        const capLangLbl     = document.getElementById('studioCaptionLangLabel');
        const previewImg     = document.getElementById('studioPreviewImg');
        const posterTag      = document.getElementById('studioPosterTag');
        const previewCoupon  = document.getElementById('studioPreviewCoupon');
        const previewHead    = document.getElementById('studioPreviewHeadline');
        const previewSub     = document.getElementById('studioPreviewSubline');
        const posterCta      = document.getElementById('studioPosterCta');
        const previewLink    = document.getElementById('studioPreviewLink');
        const previewCap     = document.getElementById('studioPreviewCaption');
        const previewTags    = document.getElementById('studioPreviewHashtags');
        const qrWrap         = document.getElementById('phStudioQr');
        const posterQrWrap   = document.getElementById('studioPosterQr');
        const qrUrlEl        = document.getElementById('studioQrUrl');

        const copyLinkBtn    = document.getElementById('studioCopyLinkBtn');
        const copyCaptionBtn = document.getElementById('studioCopyCaptionBtn');
        const downloadBtn    = document.getElementById('studioDownloadBtn');
        const shareBtn       = document.getElementById('studioShareBtn');

        if (!mockupCard) return;

        const langNames = { en: 'English', hi: 'Hindi', hinglish: 'Hinglish' };
        const state = {
            format: studioData.default_format || 'ig_post',
            creative: studioData.default_creative || 'veggie_box',
            contentLang: studioData.default_content_lang || 'en',
            coupon: studioData.default_coupon || 'KITCHEN10',
            slug: studioData.default_slug || 'meera-creates',
        };

        function getActiveContent() {
            const cr = studioData.creatives[state.creative];
            if (!cr || !cr.content) return null;
            return cr.content[state.contentLang] || cr.content.en || null;
        }

        function renderStudio(animateTransition) {
            const fmt     = studioData.formats[state.format];
            const cr      = studioData.creatives[state.creative];
            const content = getActiveContent();
            if (!fmt || !cr || !content) return;

            const safeCoupon = state.coupon;
            const safeSlug   = state.slug;
            const shortLink  = `${data.domain || 'partnerhub.demo'}/r/${safeSlug}`;
            const refLink    = `https://${shortLink}`;

            mockupCard.className = `ph-creative-mockup aspect-${fmt.aspect}`;
            if (formatLabel) formatLabel.textContent = fmt.label;
            if (capFormatLbl) capFormatLbl.textContent = fmt.label;
            if (capLangLbl) capLangLbl.textContent = langNames[state.contentLang] || 'English';

            if (previewImg && previewImg.getAttribute('src') !== cr.image) {
                previewImg.src = cr.image;
                previewImg.alt = cr.name;
            }
            if (posterTag) posterTag.textContent = content.tag || cr.category || '';
            if (previewCoupon) previewCoupon.textContent = safeCoupon;
            if (previewHead) previewHead.textContent = content.headline || '';
            if (previewSub) previewSub.textContent = content.subline || '';
            if (posterCta) posterCta.textContent = content.cta || '';
            if (previewLink) previewLink.textContent = shortLink;
            if (qrUrlEl) qrUrlEl.textContent = refLink;

            const qrSvgMarkup = buildDemoQrSvg(`${safeCoupon}|${refLink}`);
            if (qrWrap) qrWrap.innerHTML = qrSvgMarkup;
            if (posterQrWrap) posterQrWrap.innerHTML = qrSvgMarkup;

            const rawCaption = content.caption || '';
            if (previewCap && rawCaption) {
                previewCap.textContent = rawCaption
                    .replace(/\{coupon\}/g, safeCoupon)
                    .replace(/\{link\}/g, refLink);
            }
            if (previewTags) {
                previewTags.textContent = content.hashtags || '';
            }

            if (animateTransition && window.gsap && !prefersReducedMotion) {
                window.gsap.fromTo(
                    mockupCard,
                    { scale: 0.96, opacity: 0.65 },
                    { scale: 1, opacity: 1, duration: 0.32, ease: 'power2.out', clearProps: 'transform,opacity' }
                );
            }
        }

        formatBtns.forEach((btn) => {
            btn.addEventListener('click', () => {
                state.format = btn.dataset.studioFormat;
                formatBtns.forEach((b) => {
                    const active = b === btn;
                    b.classList.toggle('is-active', active);
                    b.setAttribute('aria-pressed', active ? 'true' : 'false');
                });
                renderStudio(true);
            });
        });

        creativeBtns.forEach((btn) => {
            btn.addEventListener('click', () => {
                state.creative = btn.dataset.studioCreative;
                creativeBtns.forEach((b) => {
                    const active = b === btn;
                    b.classList.toggle('is-active', active);
                    b.setAttribute('aria-pressed', active ? 'true' : 'false');
                });
                renderStudio(true);
            });
        });

        langBtns.forEach((btn) => {
            btn.addEventListener('click', () => {
                state.contentLang = btn.dataset.contentLang || 'en';
                langBtns.forEach((b) => {
                    const active = b === btn;
                    b.classList.toggle('is-active', active);
                    b.setAttribute('aria-pressed', active ? 'true' : 'false');
                });
                renderStudio(true);
            });
        });

        if (copyLinkBtn) {
            copyLinkBtn.addEventListener('click', () => {
                const refLink = `https://${data.domain || 'partnerhub.demo'}/r/${state.slug}`;
                copyTextWithFeedback(copyLinkBtn, refLink);
            });
        }
        if (copyCaptionBtn && previewCap) {
            copyCaptionBtn.addEventListener('click', () => {
                const tags = previewTags ? previewTags.textContent.trim() : '';
                const combined = tags ? `${previewCap.textContent}\n\n${tags}` : previewCap.textContent;
                copyTextWithFeedback(copyCaptionBtn, combined);
            });
        }
        if (shareBtn) {
            shareBtn.addEventListener('click', async () => {
                const content = getActiveContent();
                const refLink = `https://${data.domain || 'partnerhub.demo'}/r/${state.slug}`;
                const shareText = previewCap ? `${previewCap.textContent}\n${previewTags ? previewTags.textContent : ''}` : refLink;
                if (navigator.share) {
                    try {
                        await navigator.share({
                            title: content ? content.headline : 'Fresh Produce Offer',
                            text: shareText,
                            url: refLink,
                        });
                        return;
                    } catch (err) {
                        // Fall through to copy feedback if user cancels or headless blocks Web Share
                    }
                }
                const labelEl = shareBtn.querySelector('[data-copy-label]');
                const origText = labelEl ? labelEl.textContent : '';
                copyTextWithFeedback(shareBtn, shareText);
                if (labelEl && studioData.share_copied_label) {
                    labelEl.textContent = studioData.share_copied_label;
                    window.setTimeout(() => {
                        labelEl.textContent = origText;
                    }, 1600);
                }
            });
        }
        if (downloadBtn) {
            downloadBtn.addEventListener('click', () => {
                exportDemoPosterPng();
            });
        }

        function exportDemoPosterPng() {
            const fmt     = studioData.formats[state.format];
            const cr      = studioData.creatives[state.creative];
            const content = getActiveContent();
            if (!fmt || !cr || !content) return;

            const safeCoupon = state.coupon;
            const safeSlug   = state.slug;
            const shortLink  = `${data.domain || 'partnerhub.demo'}/r/${safeSlug}`;

            const dims = {
                vertical: { w: 720, h: 1080 },
                feed:     { w: 960, h: 760 },
                card:     { w: 800, h: 800 },
                square:   { w: 840, h: 920 },
            }[fmt.aspect] || { w: 840, h: 920 };

            try {
                const canvas = document.createElement('canvas');
                canvas.width = dims.w;
                canvas.height = dims.h;
                const ctx = canvas.getContext('2d');
                if (!ctx) return;

                const footerH = Math.round(dims.h * 0.34);
                const imgH    = dims.h - footerH;

                ctx.fillStyle = '#161329';
                ctx.fillRect(0, 0, dims.w, dims.h);

                if (previewImg && previewImg.complete && previewImg.naturalWidth > 0) {
                    const iw = previewImg.naturalWidth;
                    const ih = previewImg.naturalHeight;
                    const scale = Math.max(dims.w / iw, imgH / ih);
                    const dw = iw * scale;
                    const dh = ih * scale;
                    ctx.drawImage(previewImg, (dims.w - dw) / 2, (imgH - dh) / 2, dw, dh);
                }

                // Product ad tag & promo code badge
                ctx.fillStyle = 'rgba(22, 19, 41, 0.85)';
                ctx.fillRect(28, 28, 210, 42);
                ctx.fillStyle = '#FFFFFF';
                ctx.font = 'bold 19px sans-serif';
                ctx.fillText(content.tag || cr.category || 'Fresh Offer', 44, 56, 180);

                ctx.fillStyle = '#D5FA62';
                ctx.fillRect(dims.w - 246, 28, 218, 42);
                ctx.fillStyle = '#161329';
                ctx.font = 'bold 20px sans-serif';
                ctx.fillText(`Code: ${safeCoupon}`, dims.w - 230, 56);

                // Branded Product Ad Footer Band
                const grad = ctx.createLinearGradient(0, imgH, dims.w, dims.h);
                grad.addColorStop(0, '#161329');
                grad.addColorStop(1, '#261E52');
                ctx.fillStyle = grad;
                ctx.fillRect(0, imgH, dims.w, footerH);

                ctx.fillStyle = '#FFFFFF';
                ctx.font = 'bold 34px sans-serif';
                ctx.fillText(content.headline || cr.name, 36, imgH + 62, dims.w - 72);

                ctx.fillStyle = 'rgba(250, 247, 255, 0.88)';
                ctx.font = '21px sans-serif';
                ctx.fillText(content.subline || '', 36, imgH + 104, dims.w - 170);

                ctx.fillStyle = '#D5FA62';
                ctx.font = 'bold 20px monospace';
                ctx.fillText(`${content.cta || 'Shop'} · ${shortLink}`, 36, dims.h - 42, dims.w - 170);

                const qx = dims.w - 122;
                const qy = dims.h - 122;
                ctx.fillStyle = '#FFFFFF';
                ctx.fillRect(qx, qy, 88, 88);
                ctx.fillStyle = '#161329';
                ctx.fillRect(qx + 8, qy + 8, 22, 22);
                ctx.fillStyle = '#7545FF';
                ctx.fillRect(qx + 58, qy + 8, 22, 22);
                ctx.fillStyle = '#161329';
                ctx.fillRect(qx + 8, qy + 58, 22, 22);
                ctx.fillRect(qx + 42, qy + 42, 16, 16);

                const link = document.createElement('a');
                link.download = `campaign-${state.format}-${state.contentLang}-${safeSlug}.png`;
                link.href = canvas.toDataURL('image/png');
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            } catch (err) {
                // Fallback visual feedback
            }

            const labelEl = downloadBtn.querySelector('[data-copy-label]');
            const origText = labelEl ? labelEl.textContent : '';
            const savedText = downloadBtn.dataset.savedLabel || 'Saved!';
            downloadBtn.classList.add('is-copied');
            if (labelEl) labelEl.textContent = savedText;
            window.setTimeout(() => {
                downloadBtn.classList.remove('is-copied');
                if (labelEl) labelEl.textContent = origText;
            }, 1600);
        }

        renderStudio(false);
    }

    /* ----------------------------------------------------------------------
       5. Your Growth, Your Way — Non-Financial Activity Workspace & Chart.js
       ---------------------------------------------------------------------- */
    function initDashboardPreview() {
        if (!data.dashboard || !data.dashboard.periods) return;
        const periods    = data.dashboard.periods;
        const periodBtns = document.querySelectorAll('[data-dash-period]');
        const canvas     = document.getElementById('phDashboardChart');

        const elTaps      = document.getElementById('dashTapsVal');
        const elShares    = document.getElementById('dashSharesVal');
        const elCampaigns = document.getElementById('dashCampaignsVal');
        const elStreak    = document.getElementById('dashStreakVal');

        let chartInstance = null;

        function renderChart(values, labels) {
            if (!canvas || !window.Chart) return;
            const ctx = canvas.getContext('2d');
            if (!ctx) return;

            const gradient = ctx.createLinearGradient(0, 0, 0, 220);
            gradient.addColorStop(0, 'rgba(117, 69, 255, 0.34)');
            gradient.addColorStop(1, 'rgba(255, 119, 109, 0.03)');

            if (chartInstance) {
                chartInstance.data.labels = labels;
                chartInstance.data.datasets[0].data = values;
                chartInstance.update(prefersReducedMotion ? 'none' : undefined);
                return;
            }

            chartInstance = new window.Chart(ctx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Referral Taps & Shares (Demo)',
                        data: values,
                        borderColor: '#7545FF',
                        backgroundColor: gradient,
                        borderWidth: 3,
                        fill: true,
                        tension: 0.4,
                        pointBackgroundColor: '#D5FA62',
                        pointBorderColor: '#161329',
                        pointBorderWidth: 2,
                        pointRadius: 5,
                        pointHoverRadius: 7,
                    }],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    animation: prefersReducedMotion ? false : { duration: 460 },
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#161329',
                            titleColor: '#FAF7FF',
                            bodyColor: '#D5FA62',
                            padding: 10,
                            cornerRadius: 8,
                            callbacks: {
                                label: (context) => ` ${formatCount(context.parsed.y)} activity interactions`,
                            },
                        },
                    },
                    scales: {
                        x: {
                            grid: { display: false },
                            ticks: { color: '#565078', font: { weight: '600', size: 11 } },
                        },
                        y: {
                            beginAtZero: true,
                            grid: { color: 'rgba(117, 69, 255, 0.09)' },
                            ticks: {
                                color: '#565078',
                                font: { weight: '600', size: 11 },
                            },
                        },
                    },
                },
            });
        }

        function applyPeriod(periodKey) {
            const p = periods[periodKey];
            if (!p) return;

            animateNumber(elTaps, p.referral_taps, formatCount);
            animateNumber(elShares, p.creative_shares, formatCount);
            animateNumber(elCampaigns, p.campaign_joins, formatCount);
            animateNumber(elStreak, p.active_streak, formatCount);

            renderChart(p.engagement_series, p.labels);
        }

        periodBtns.forEach((btn) => {
            btn.addEventListener('click', () => {
                const key = btn.dataset.dashPeriod;
                periodBtns.forEach((b) => {
                    const active = b === btn;
                    b.classList.toggle('is-active', active);
                    b.setAttribute('aria-pressed', active ? 'true' : 'false');
                });
                applyPeriod(key);
            });
        });

        applyPeriod('30d');
    }

    /* ----------------------------------------------------------------------
       6. Membership Billing Toggle (Starter Free + Optional Paid Comparison)
       ---------------------------------------------------------------------- */
    function initPlansToggle() {
        const toggleBtns = document.querySelectorAll('.ph-billing-btn[data-billing]');
        if (!toggleBtns.length) return;

        const priceEls  = document.querySelectorAll('[data-price-monthly]');
        const periodEls = document.querySelectorAll('[data-period-monthly]');

        toggleBtns.forEach((btn) => {
            btn.addEventListener('click', () => {
                const billing = btn.dataset.billing;
                toggleBtns.forEach((b) => {
                    const active = b === btn;
                    b.classList.toggle('is-active', active);
                    b.setAttribute('aria-pressed', active ? 'true' : 'false');
                });

                priceEls.forEach((el) => {
                    const target = Number(billing === 'quarterly' ? el.dataset.priceQuarterly : el.dataset.priceMonthly);
                    animateNumber(el, target, formatInr);
                });

                periodEls.forEach((el) => {
                    el.textContent = billing === 'quarterly' ? el.dataset.periodQuarterly : el.dataset.periodMonthly;
                });
            });
        });
    }

    /* ----------------------------------------------------------------------
       Bootstrap
       ---------------------------------------------------------------------- */
    document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('[data-copy-text]').forEach((btn) => {
            btn.addEventListener('click', () => {
                copyTextWithFeedback(btn, btn.dataset.copyText);
            });
        });
        initHeaderAndDrawer();
        initMotionSystem();
        initPersonaSpotlight();
        initMarketingStudio();
        initDashboardPreview();
        initPlansToggle();
    });
})();
