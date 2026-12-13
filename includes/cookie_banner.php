<?php
declare(strict_types=1);

if (!defined('PH_APP_ENTRY')) {
    http_response_code(403);
    exit;
}

/** @var string $consentPrefix */
/** @var array $cookieState */
$consentPrivacyUrl = $consentPrefix . 'policy.php?section=privacy#policy-privacy';
$consentBrandName = 'Veggie Tokri Partner Hub';
?>
<div id="ph-consent" class="ph-consent<?= $consentPrefix !== '' ? ' ph-consent--portal' : '' ?>"
     data-consent-state="<?= e(json_encode($cookieState, JSON_THROW_ON_ERROR)) ?>"
     data-consent-url="<?= e($consentPrefix . 'cookie-consent.php') ?>"
     data-consent-csrf="<?= e(ph_csrf_token()) ?>" hidden>
    <div class="ph-consent__card" role="region" aria-labelledby="ph-consent-title">
        <div class="ph-consent__accent-bar" aria-hidden="true"></div>
        <div class="ph-consent__top">
            <div class="ph-consent__icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2.8 4.8 6v5.6c0 4.6 3.1 8.3 7.2 9.6 4.1-1.3 7.2-5 7.2-9.6V6L12 2.8z"/><path d="m9.2 12.1 2.1 2.1 4-4.1"/></svg>
            </div>
            <div class="ph-consent__body">
                <div class="ph-consent__kicker"><?= e($consentBrandName) ?></div>
                <h2 class="ph-consent__title" id="ph-consent-title">Your privacy matters</h2>
                <p class="ph-consent__text">We use essential cookies to keep sign-in and your Partner Hub account working. With your permission, we use analytics and marketing cookies to understand visits and measure recruitment. <a class="ph-consent__link ph-consent-focusable" href="<?= e($consentPrivacyUrl) ?>">Privacy Policy</a></p>
            </div>
        </div>
        <div class="ph-consent__actions">
            <button type="button" class="ph-consent__btn ph-consent__btn--primary ph-consent-focusable" data-consent-accept>Accept All</button>
            <button type="button" class="ph-consent__btn ph-consent__btn--secondary ph-consent-focusable" data-consent-reject>Reject Optional</button>
            <button type="button" class="ph-consent__btn ph-consent__btn--link ph-consent-focusable" data-consent-manage>Manage Preferences</button>
        </div>
    </div>
</div>

<div id="ph-consent-modal" class="ph-consent-modal" hidden>
    <div class="ph-consent-modal__backdrop" data-consent-close></div>
    <div class="ph-consent-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="ph-consent-modal-title">
        <div class="ph-consent-modal__head">
            <div class="ph-consent-modal__brand-wrap">
                <div class="ph-consent-modal__shield" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2.8 4.8 6v5.6c0 4.6 3.1 8.3 7.2 9.6 4.1-1.3 7.2-5 7.2-9.6V6L12 2.8z"/><path d="m9.2 12.1 2.1 2.1 4-4.1"/></svg>
                </div>
                <div class="ph-consent-modal__title-group">
                    <span class="ph-consent-modal__brand"><?= e($consentBrandName) ?></span>
                    <h2 class="ph-consent-modal__title" id="ph-consent-modal-title">Cookie Preferences</h2>
                </div>
            </div>
            <button type="button" class="ph-consent-modal__close ph-consent-focusable" data-consent-close aria-label="Close cookie preferences">
                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M6 6l12 12M18 6 6 18"/></svg>
            </button>
        </div>

        <div class="ph-consent-modal__body">
            <p class="ph-consent-modal__intro">Manage your cookie settings below. Essential cookies remain active so your account works securely. Read our <a class="ph-consent__link ph-consent-focusable" href="<?= e($consentPrivacyUrl) ?>">Privacy Policy</a>.</p>

            <div class="ph-consent-cats">
                <div class="ph-consent-cat ph-consent-cat--essential">
                    <div class="ph-consent-cat__info">
                        <div class="ph-consent-cat__head">
                            <span class="ph-consent-cat__name">Essential Cookies</span>
                            <span class="ph-consent-cat__locked">
                                <svg viewBox="0 0 24 24" width="11" height="11" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                                Required
                            </span>
                        </div>
                        <span class="ph-consent-cat__desc">Required for sign-in, session management and website security.</span>
                    </div>
                    <div class="ph-consent-cat__control">
                        <label class="ph-consent-switch ph-consent-switch--locked" aria-label="Essential cookies (always enabled)">
                            <input type="checkbox" id="ph-consent-essential" checked disabled aria-disabled="true" tabindex="-1">
                            <span class="ph-consent-switch__track" aria-hidden="true"></span>
                        </label>
                        <span class="ph-consent-cat__state is-on">Always On</span>
                    </div>
                </div>

                <div class="ph-consent-cat">
                    <div class="ph-consent-cat__info">
                        <label class="ph-consent-cat__name" for="ph-consent-analytics">Analytics Cookies</label>
                        <span class="ph-consent-cat__desc">Help us understand how people use Partner Hub.</span>
                    </div>
                    <div class="ph-consent-cat__control">
                        <label class="ph-consent-switch">
                            <input type="checkbox" id="ph-consent-analytics" data-consent-pref="analytics">
                            <span class="ph-consent-switch__track" aria-hidden="true"></span>
                            <span class="ph-consent-sr-only">Allow analytics cookies</span>
                        </label>
                        <span class="ph-consent-cat__state" data-consent-state="analytics">Disabled</span>
                    </div>
                </div>

                <div class="ph-consent-cat">
                    <div class="ph-consent-cat__info">
                        <label class="ph-consent-cat__name" for="ph-consent-marketing">Marketing &amp; Advertising Cookies</label>
                        <span class="ph-consent-cat__desc">Help measure recruitment campaigns, including registration, approval and activation.</span>
                    </div>
                    <div class="ph-consent-cat__control">
                        <label class="ph-consent-switch">
                            <input type="checkbox" id="ph-consent-marketing" data-consent-pref="marketing">
                            <span class="ph-consent-switch__track" aria-hidden="true"></span>
                            <span class="ph-consent-sr-only">Allow marketing cookies</span>
                        </label>
                        <span class="ph-consent-cat__state" data-consent-state="marketing">Disabled</span>
                    </div>
                </div>
            </div>

            <p id="ph-consent-save-status" class="ph-consent-modal__status" role="status"></p>
        </div>

        <div class="ph-consent-modal__actions">
            <button type="button" class="ph-consent__btn ph-consent__btn--secondary ph-consent-focusable" data-consent-reject>Reject Optional</button>
            <button type="button" class="ph-consent__btn ph-consent__btn--soft ph-consent-focusable" data-consent-save>Save My Preferences</button>
            <button type="button" class="ph-consent__btn ph-consent__btn--primary ph-consent-focusable" data-consent-accept>Accept All</button>
        </div>
    </div>
</div>
