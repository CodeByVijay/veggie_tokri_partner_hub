/**
 * Partner Hub — Motion System & Interactive Experience (Phase 1)
 * Integrates local GSAP + ScrollTrigger, Chart.js 4, Persona Spotlight,
 * Marketing Studio preview, animated Earnings Calculator, and Pricing toggles.
 */

(function () {
    'use strict';

    const prefersReducedMotion = window.matchMedia &&
        window.matchMedia('(prefers-reduced-motion: reduce)').matches;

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

    function animateNumber(el, targetValue, formatter) {
        if (!el) return;
        const formatFn = formatter || formatInr;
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
        if (!btn || !text) return;
        const labelEl = btn.querySelector('[data-copy-label]');
        const originalText = labelEl ? labelEl.textContent : '';
        const copiedText = (data.labels && data.labels.copied) ? data.labels.copied : 'Copied!';

        const applySuccess = () => {
            btn.classList.add('is-copied');
            if (labelEl) labelEl.textContent = copiedText;
            window.setTimeout(() => {
                btn.classList.remove('is-copied');
                if (labelEl) labelEl.textContent = originalText;
            }, 1600);
        };

        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(text).then(applySuccess).catch(() => {
                fallbackCopy(text);
                applySuccess();
            });
        } else {
            fallbackCopy(text);
            applySuccess();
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
            // Ignore fallback error
        }
        document.body.removeChild(ta);
    }

    /* ----------------------------------------------------------------------
       1. Coordinated GSAP & ScrollTrigger Motion System
       ---------------------------------------------------------------------- */
    function initMotionSystem() {
        if (prefersReducedMotion || !window.gsap) return;
        const gsap = window.gsap;
        const ScrollTrigger = window.ScrollTrigger;
        if (ScrollTrigger) {
            gsap.registerPlugin(ScrollTrigger);
        }

        // Immediate Hero Entrance Choreography (no waiting wall)
        const heroStagger = document.querySelectorAll('[data-hero-stagger]');
        const heroStage = document.querySelector('[data-hero-stage]');
        const heroFloats = document.querySelectorAll('[data-hero-float]');

        if (heroStagger.length) {
            const tl = gsap.timeline({ defaults: { ease: 'power3.out', clearProps: 'transform,opacity' } });
            tl.from(heroStagger, {
                y: 22,
                opacity: 0,
                duration: 0.65,
                stagger: 0.08,
            });
            if (heroStage) {
                tl.from(heroStage, {
                    y: 24,
                    scale: 0.97,
                    opacity: 0,
                    duration: 0.72,
                }, '-=0.45');
            }
            if (heroFloats.length) {
                tl.from(heroFloats, {
                    y: 16,
                    opacity: 0,
                    duration: 0.52,
                    stagger: 0.1,
                }, '-=0.4');
            }
        }

        // Scroll-triggered section headers & blocks
        if (ScrollTrigger) {
            document.querySelectorAll('[data-reveal]').forEach((el) => {
                gsap.from(el, {
                    y: 26,
                    opacity: 0,
                    duration: 0.65,
                    ease: 'power2.out',
                    clearProps: 'transform,opacity',
                    scrollTrigger: {
                        trigger: el,
                        start: 'top 87%',
                        once: true,
                    },
                });
            });

            document.querySelectorAll('[data-stagger-group]').forEach((group) => {
                const children = group.querySelectorAll('[data-stagger-item]');
                if (!children.length) return;
                gsap.from(children, {
                    y: 24,
                    opacity: 0,
                    duration: 0.58,
                    stagger: 0.08,
                    ease: 'power2.out',
                    clearProps: 'transform,opacity',
                    scrollTrigger: {
                        trigger: group,
                        start: 'top 84%',
                        once: true,
                    },
                });
            });

            // Animated SVG Journey Path
            const journeyStroke = document.getElementById('phJourneyStroke');
            if (journeyStroke) {
                gsap.fromTo(
                    journeyStroke,
                    { strokeDashoffset: 960 },
                    {
                        strokeDashoffset: 0,
                        duration: 1.15,
                        ease: 'power2.out',
                        scrollTrigger: {
                            trigger: '#how-it-works',
                            start: 'top 76%',
                            once: true,
                        },
                    }
                );
            }

            // Desktop-only subtle parallax, ambient float, and magnetic CTAs
            const mm = gsap.matchMedia();
            mm.add('(min-width: 992px) and (hover: hover)', () => {
                // Subtle ambient float on hero UI cards
                if (heroFloats.length) {
                    gsap.to(heroFloats, {
                        y: -5,
                        duration: 3.4,
                        ease: 'sine.inOut',
                        yoyo: true,
                        repeat: -1,
                        stagger: 0.5,
                    });
                }

                // Gentle scroll parallax
                document.querySelectorAll('[data-parallax]').forEach((el) => {
                    const depth = Number(el.dataset.parallax || 0.1);
                    gsap.to(el, {
                        yPercent: depth * 40,
                        ease: 'none',
                        scrollTrigger: {
                            trigger: '.ph-hero',
                            start: 'top top',
                            end: 'bottom top',
                            scrub: 0.8,
                        },
                    });
                });

                // Subtle magnetic button pull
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
       2. Sticky Header, Scroll Spy & Offcanvas Auto-Close
       ---------------------------------------------------------------------- */
    function initHeaderAndScroll() {
        const header = document.getElementById('siteHeader');
        const navLinks = Array.from(document.querySelectorAll('.ph-nav-link[data-nav-target]'));
        const mobileNavEl = document.getElementById('phMobileNav');

        function onScroll() {
            if (header) {
                header.classList.toggle('is-scrolled', window.scrollY > 18);
            }
        }
        window.addEventListener('scroll', onScroll, { passive: true });
        onScroll();

        if (document.body.dataset.page === 'home' && navLinks.length && 'IntersectionObserver' in window) {
            const sectionToNav = {
                'home': 'home',
                'who-can-join': 'home',
                'how-it-works': 'how-it-works',
                'marketing-studio': 'marketing-studio',
                'benefits': 'benefits',
                'calculator': 'benefits',
                'dashboard-preview': 'benefits',
                'plans': 'plans',
                'trust': 'plans',
                'faq': 'faq',
                'final-cta': 'faq',
            };
            const sections = Object.keys(sectionToNav)
                .map((id) => document.getElementById(id))
                .filter(Boolean);

            const observer = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        const navTarget = sectionToNav[entry.target.id];
                        if (!navTarget) return;
                        navLinks.forEach((l) => {
                            l.classList.toggle('is-active', l.dataset.navTarget === navTarget);
                        });
                    }
                });
            }, { rootMargin: '-32% 0px -55% 0px', threshold: 0.01 });

            sections.forEach((sec) => observer.observe(sec));
        }

        if (mobileNavEl && window.bootstrap) {
            mobileNavEl.querySelectorAll('[data-mobile-nav]').forEach((link) => {
                link.addEventListener('click', () => {
                    const instance = window.bootstrap.Offcanvas.getInstance(mobileNavEl);
                    if (instance) instance.hide();
                });
            });
        }
    }

    /* ----------------------------------------------------------------------
       3. Who Can Join — Interactive Persona Spotlight
       ---------------------------------------------------------------------- */
    function initPersonaSpotlight() {
        const personas = data.personas;
        if (!personas) return;

        const tabBtns = document.querySelectorAll('[data-persona-btn]');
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

                const applyContent = () => {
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
                };

                if (window.gsap && !prefersReducedMotion && stageCopy && shareCard) {
                    window.gsap.fromTo([stageCopy, shareCard],
                        { opacity: 0.35, y: 8 },
                        { opacity: 1, y: 0, duration: 0.34, ease: 'power2.out', clearProps: 'transform,opacity' }
                    );
                }
                applyContent();
            });
        });
    }

    /* ----------------------------------------------------------------------
       4. Interactive Earnings Calculator
       ---------------------------------------------------------------------- */
    function initCalculator() {
        const ordersRange = document.getElementById('calcOrdersRange');
        const ordersInput = document.getElementById('calcOrdersInput');
        const aovRange    = document.getElementById('calcAovRange');
        const aovInput    = document.getElementById('calcAovInput');
        const rateRange   = document.getElementById('calcRateRange');
        const rateInput   = document.getElementById('calcRateInput');
        const planSelect  = document.getElementById('calcPlanSelect');

        if (!ordersRange || !aovRange || !rateRange) return;

        const outMonthlyComm  = document.getElementById('calcMonthlyCommission');
        const outMonthlySales = document.getElementById('calcMonthlySales');
        const outYearlyComm   = document.getElementById('calcYearlyCommission');
        const outFormula      = document.getElementById('calcFormulaText');
        const feeBox          = document.getElementById('calcFeeBreakdown');
        const outPlanFee      = document.getElementById('calcPlanFeeVal');
        const outNetMonthly   = document.getElementById('calcNetMonthlyVal');
        const outNetYearly    = document.getElementById('calcNetYearlyVal');
        const outRateBadge    = document.getElementById('calcRateHighlight');
        const ratioFill       = document.getElementById('calcRatioFill');

        function clampNum(val, min, max) {
            const num = Number(val);
            if (Number.isNaN(num)) return min;
            return Math.min(max, Math.max(min, num));
        }

        function updateCalculator() {
            const orders = clampNum(ordersInput.value, Number(ordersRange.min), Number(ordersRange.max));
            const aov    = clampNum(aovInput.value, Number(aovRange.min), Number(aovRange.max));
            const rate   = clampNum(rateInput.value, Number(rateRange.min), Number(rateRange.max));

            ordersRange.value = orders;
            aovRange.value    = aov;
            rateRange.value   = rate;

            const monthlySales = orders * aov;
            const monthlyComm  = Math.round(monthlySales * (rate / 100));
            const yearlyComm   = monthlyComm * 12;

            animateNumber(outMonthlySales, monthlySales, formatInr);
            animateNumber(outMonthlyComm, monthlyComm, formatInr);
            animateNumber(outYearlyComm, yearlyComm, formatInr);

            if (outRateBadge) outRateBadge.textContent = `${rate}%`;
            if (ratioFill) ratioFill.style.width = `${Math.min(100, Math.max(10, rate * 4.5))}%`;

            const selectedOpt = planSelect ? planSelect.options[planSelect.selectedIndex] : null;
            const monthlyFee  = selectedOpt ? Number(selectedOpt.dataset.fee || 0) : 0;

            if (feeBox) {
                if (monthlyFee > 0) {
                    feeBox.classList.remove('d-none');
                    const netMonthly = monthlyComm - monthlyFee;
                    const netYearly  = netMonthly * 12;
                    if (outPlanFee) outPlanFee.textContent = '-' + formatInr(monthlyFee);
                    animateNumber(outNetMonthly, netMonthly, formatInr);
                    animateNumber(outNetYearly, netYearly, formatInr);
                } else {
                    feeBox.classList.add('d-none');
                }
            }

            if (outFormula) {
                const prefix = (data.labels && data.labels.formula_prefix) ? data.labels.formula_prefix : 'Formula:';
                outFormula.textContent = `${prefix} ${orders} × ${formatInr(aov)} × ${rate}%`;
            }
        }

        function bindPair(rangeEl, numEl) {
            rangeEl.addEventListener('input', () => {
                numEl.value = rangeEl.value;
                updateCalculator();
            });
            numEl.addEventListener('input', () => {
                if (numEl.value === '') return;
                updateCalculator();
            });
            numEl.addEventListener('blur', () => {
                numEl.value = clampNum(numEl.value, Number(rangeEl.min), Number(rangeEl.max));
                updateCalculator();
            });
        }

        bindPair(ordersRange, ordersInput);
        bindPair(aovRange, aovInput);
        bindPair(rateRange, rateInput);

        if (planSelect) {
            planSelect.addEventListener('change', () => {
                const opt = planSelect.options[planSelect.selectedIndex];
                if (opt && opt.dataset.rate) {
                    rateInput.value = opt.dataset.rate;
                    rateRange.value = opt.dataset.rate;
                }
                updateCalculator();
            });
        }

        updateCalculator();
    }

    /* ----------------------------------------------------------------------
       5. Marketing Studio Preview & Deterministic QR Matrix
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
            rects += `<rect x="${x}" y="${y}" width="5" height="5" fill="#174D32"/>`;
            rects += `<rect x="${x + 1}" y="${y + 1}" width="3" height="3" fill="#FFFFFF"/>`;
            rects += `<rect x="${x + 1.8}" y="${y + 1.8}" width="1.4" height="1.4" fill="#174D32"/>`;
        });

        for (let r = 1; r < size - 1; r++) {
            for (let c = 1; c < size - 1; c++) {
                if (isFinder(r, c)) continue;
                hash ^= (r * 31 + c * 17);
                hash = Math.imul(hash, 16777619);
                if ((Math.abs(hash) % 10) < 5) {
                    rects += `<rect x="${c}" y="${r}" width="1" height="1" fill="#174D32"/>`;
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
        const couponInput  = document.getElementById('studioCouponInput');
        const slugInput    = document.getElementById('studioSlugInput');
        const presetBtns   = document.querySelectorAll('[data-coupon-preset]');
        const langBtns     = document.querySelectorAll('[data-studio-lang]');

        const mockupCard    = document.getElementById('studioMockupCard');
        const formatLabel   = document.getElementById('studioActiveFormatLabel');
        const capFormatLbl  = document.getElementById('studioCaptionFormatLabel');
        const devFormatTag  = document.getElementById('studioDeviceFormatTag');
        const devHandle     = document.getElementById('studioDeviceHandle');
        const previewImg    = document.getElementById('studioPreviewImg');
        const previewCoupon = document.getElementById('studioPreviewCoupon');
        const previewHead   = document.getElementById('studioPreviewHeadline');
        const previewSub    = document.getElementById('studioPreviewSubline');
        const previewLink   = document.getElementById('studioPreviewLink');
        const previewCap    = document.getElementById('studioPreviewCaption');
        const qrWrap        = document.getElementById('phStudioQr');
        const qrUrlEl       = document.getElementById('studioQrUrl');

        const copyCouponBtn  = document.getElementById('studioCopyCouponBtn');
        const copyLinkBtn    = document.getElementById('studioCopyLinkBtn');
        const copyCaptionBtn = document.getElementById('studioCopyCaptionBtn');

        if (!mockupCard || !couponInput || !slugInput) return;

        const state = {
            format: studioData.default_format || 'ig_post',
            creative: studioData.default_creative || 'veggie_box',
            coupon: studioData.default_coupon || 'KITCHEN10',
            slug: studioData.default_slug || 'meera-fresh',
            capLang: data.lang || 'en',
        };

        function cleanSlug(val) {
            const cleaned = (val || '').toLowerCase().replace(/[^a-z0-9-_]/g, '');
            return cleaned || studioData.default_slug || 'partner';
        }

        function cleanCoupon(val) {
            const cleaned = (val || '').toUpperCase().replace(/[^A-Z0-9]/g, '');
            return cleaned || studioData.default_coupon || 'FRESH10';
        }

        function renderStudio(animateTransition) {
            const fmt = studioData.formats[state.format];
            const cr  = studioData.creatives[state.creative];
            if (!fmt || !cr) return;

            const safeCoupon = cleanCoupon(state.coupon);
            const safeSlug   = cleanSlug(state.slug);
            const refLink    = `https://${data.domain || 'partnerhub.demo'}/r/${safeSlug}`;
            const isReel     = state.format === 'promo_reel';

            mockupCard.className = `ph-creative-mockup aspect-${fmt.aspect}${isReel ? ' is-reel' : ''}`;
            if (formatLabel) formatLabel.textContent = fmt.label;
            if (capFormatLbl) capFormatLbl.textContent = fmt.label;
            if (devFormatTag) devFormatTag.textContent = fmt.label;
            if (devHandle) devHandle.textContent = `@${safeSlug}`;

            if (previewImg && previewImg.getAttribute('src') !== cr.image) {
                previewImg.src = cr.image;
                previewImg.alt = cr.name;
            }
            if (previewCoupon) previewCoupon.textContent = safeCoupon;
            if (previewHead) previewHead.textContent = cr.headline;
            if (previewSub) previewSub.textContent = cr.subline;
            if (previewLink) previewLink.textContent = refLink;
            if (qrUrlEl) qrUrlEl.textContent = refLink;
            if (qrWrap) qrWrap.innerHTML = buildDemoQrSvg(`${safeCoupon}|${refLink}`);

            const tpl = state.capLang === 'hi' ? cr.caption_hi : cr.caption_en;
            if (previewCap && tpl) {
                previewCap.textContent = tpl
                    .replace(/\{coupon\}/g, safeCoupon)
                    .replace(/\{link\}/g, refLink);
            }

            if (animateTransition && window.gsap && !prefersReducedMotion) {
                window.gsap.fromTo(mockupCard,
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

        couponInput.addEventListener('input', () => {
            state.coupon = couponInput.value;
            renderStudio(false);
        });

        slugInput.addEventListener('input', () => {
            state.slug = slugInput.value;
            renderStudio(false);
        });

        presetBtns.forEach((btn) => {
            btn.addEventListener('click', () => {
                const code = btn.dataset.couponPreset || '';
                couponInput.value = code;
                state.coupon = code;
                renderStudio(true);
            });
        });

        langBtns.forEach((btn) => {
            btn.addEventListener('click', () => {
                state.capLang = btn.dataset.studioLang || 'en';
                langBtns.forEach((b) => b.classList.toggle('is-active', b === btn));
                renderStudio(false);
            });
        });

        if (copyCouponBtn) {
            copyCouponBtn.addEventListener('click', () => {
                copyTextWithFeedback(copyCouponBtn, cleanCoupon(state.coupon));
            });
        }
        if (copyLinkBtn) {
            copyLinkBtn.addEventListener('click', () => {
                const refLink = `https://${data.domain || 'partnerhub.demo'}/r/${cleanSlug(state.slug)}`;
                copyTextWithFeedback(copyLinkBtn, refLink);
            });
        }
        if (copyCaptionBtn && previewCap) {
            copyCaptionBtn.addEventListener('click', () => {
                copyTextWithFeedback(copyCaptionBtn, previewCap.textContent);
            });
        }

        renderStudio(false);
    }

    /* ----------------------------------------------------------------------
       6. Membership Billing Toggle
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
       7. Dashboard Preview & Chart.js Analytics
       ---------------------------------------------------------------------- */
    function initDashboardPreview() {
        if (!data.dashboard || !data.dashboard.periods) return;
        const periods = data.dashboard.periods;
        const periodBtns = document.querySelectorAll('[data-dash-period]');
        const canvas = document.getElementById('phDashboardChart');

        const elEarnings = document.getElementById('dashEarningsVal');
        const elSales    = document.getElementById('dashSalesVal');
        const elOrders   = document.getElementById('dashOrdersVal');
        const elClicks   = document.getElementById('dashClicksVal');
        const elPending  = document.getElementById('dashPendingVal');
        const elApproved = document.getElementById('dashApprovedVal');
        const elPayout   = document.getElementById('dashPayoutVal');
        const barPending = document.getElementById('dashPendingBar');
        const barApp     = document.getElementById('dashApprovedBar');
        const barPay     = document.getElementById('dashPayoutBar');

        let chartInstance = null;

        function renderChart(values, labels) {
            if (!canvas || !window.Chart) return;
            const ctx = canvas.getContext('2d');
            if (!ctx) return;

            const gradient = ctx.createLinearGradient(0, 0, 0, 230);
            gradient.addColorStop(0, 'rgba(67, 140, 69, 0.34)');
            gradient.addColorStop(1, 'rgba(67, 140, 69, 0.02)');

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
                        label: (data.labels && data.labels.chart_series) ? data.labels.chart_series : 'Commission',
                        data: values,
                        borderColor: '#174D32',
                        backgroundColor: gradient,
                        borderWidth: 3,
                        fill: true,
                        tension: 0.38,
                        pointBackgroundColor: '#F59E32',
                        pointBorderColor: '#174D32',
                        pointBorderWidth: 2,
                        pointRadius: 5,
                        pointHoverRadius: 7,
                    }],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    animation: prefersReducedMotion ? false : { duration: 480 },
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#0A2517',
                            titleColor: '#FFF7E8',
                            bodyColor: '#F59E32',
                            padding: 10,
                            cornerRadius: 8,
                            callbacks: {
                                label: (context) => ' ' + formatInr(context.parsed.y),
                            },
                        },
                    },
                    scales: {
                        x: {
                            grid: { display: false },
                            ticks: { color: '#496154', font: { weight: '600', size: 11 } },
                        },
                        y: {
                            beginAtZero: true,
                            grid: { color: 'rgba(23, 77, 50, 0.09)' },
                            ticks: {
                                color: '#496154',
                                font: { weight: '600', size: 11 },
                                callback: (v) => formatInr(v),
                            },
                        },
                    },
                },
            });
        }

        function applyPeriod(periodKey) {
            const p = periods[periodKey];
            if (!p) return;

            animateNumber(elEarnings, p.estimated_earnings, formatInr);
            animateNumber(elSales, p.generated_sales, formatInr);
            animateNumber(elOrders, p.eligible_orders, (n) => String(Math.round(n)));
            animateNumber(elClicks, p.referral_clicks, (n) => Math.round(n).toLocaleString('en-IN'));

            animateNumber(elPending, p.pending_amount, formatInr);
            animateNumber(elApproved, p.approved_amount, formatInr);
            animateNumber(elPayout, p.payout_ready, formatInr);

            const totalComm = Math.max(1, p.pending_amount + p.approved_amount);
            if (barPending) barPending.style.width = `${Math.round((p.pending_amount / totalComm) * 100)}%`;
            if (barApp) barApp.style.width = `${Math.round((p.approved_amount / totalComm) * 100)}%`;
            if (barPay) barPay.style.width = `${Math.min(100, Math.round((p.payout_ready / totalComm) * 100))}%`;

            const labels = data.lang === 'hi' ? p.labels_hi : p.labels_en;
            renderChart(p.chart, labels);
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

        document.querySelectorAll('[data-copy-text]').forEach((btn) => {
            btn.addEventListener('click', () => {
                copyTextWithFeedback(btn, btn.dataset.copyText);
            });
        });

        applyPeriod('30d');
    }

    /* ----------------------------------------------------------------------
       Bootstrap
       ---------------------------------------------------------------------- */
    document.addEventListener('DOMContentLoaded', () => {
        initHeaderAndScroll();
        initMotionSystem();
        initPersonaSpotlight();
        initCalculator();
        initMarketingStudio();
        initPlansToggle();
        initDashboardPreview();
    });
})();
