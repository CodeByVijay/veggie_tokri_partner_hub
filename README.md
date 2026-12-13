# Partner Hub

An English-only, mobile-first creator & community partner frontend prototype for **Partner Hub**, built with Core PHP, local Bootstrap 5.3.8, local GSAP 3.12.7 + ScrollTrigger, local Chart.js 4.4.7, and local jQuery 3.7.1.

Phase 3 connects the creator account and portal to the shared MySQL database. The public site and Marketing Studio retain their sample previews. See [database setup and the Phase 4 handover](database/README.md).

---

## Project Structure

```text
Partner_Hub/
├── index.php                 # Main single-page landing website (11 storytelling sections)
├── login.php                 # Creator sign-in
├── register.php              # Creator registration
├── forgot-password.php       # Password reset request
├── reset-password.php        # Password reset
├── account-status.php        # Creator approval and access status
├── logout.php                # CSRF-protected sign-out
├── portal/                   # Protected creator workspace
├── database/                 # Private, numbered SQL migrations and admin handover
├── policy.php                # Legal & program policy draft previews
├── .htaccess                 # Apache 2.4 root security & directory rules
├── config/
│   ├── .htaccess             # Denies direct HTTP access
│   └── platform.php          # Centralized mock branding, palette, plans & preview data
├── includes/
│   ├── .htaccess             # Denies direct HTTP access
│   ├── auth_showcase.php     # Shared split-screen auth showcase
│   ├── footer.php            # Shared footer & deferred scripts
│   ├── functions.php         # Bootstrap, escaping, formatting & inline SVG helpers
│   ├── header.php            # Sticky responsive header & custom animated mobile drawer
│   └── sections/             # Modular single-page landing sections
├── languages/
│   ├── .htaccess             # Denies direct HTTP access
│   └── en.php                # Centralized English UI copy
├── assets/
│   ├── css/theme.css         # Mobile-first design system CSS variables & responsive rules
│   ├── fonts/                # Self-hosted Ubuntu Sans Variable, Noto Sans & LICENSES.txt
│   ├── images/               # Optimized WebP visuals & SVG favicon
│   ├── js/                   # main.js & auth.js
│   └── vendor/
│       ├── bootstrap/        # Bootstrap v5.3.8 CSS, JS bundle, maps, LICENSE.txt & VERSION.txt
│       ├── chartjs/          # Chart.js v4.4.7 UMD bundle, map, LICENSE.txt & VERSION.txt
│       ├── gsap/             # GSAP v3.12.7 + ScrollTrigger, LICENSE.txt & VERSION.txt
│       └── jquery/           # jQuery v3.7.1, LICENSE.txt & VERSION.txt
└── README.md
```

---

## Local Execution Instructions

### Option 1: Local Apache Subdirectory (`http://localhost/Partner_Hub/`)

1. Place the `Partner_Hub` folder inside your Apache web root (e.g., `/var/www/html/Partner_Hub`).
2. Ensure PHP 7.3+ / PHP 8.3+ is enabled for Apache and `AllowOverride All` is enabled on your web root (see **Security & Apache Requirements** below).
3. Open `http://localhost/Partner_Hub/` in your browser. No `/public/` path or build step is required.

### PHP Built-in Server

Use Apache for HTTP verification. PHP's built-in server ignores `.htaccess` and can serve private static files from the document root.

---

## Direct cPanel Deployment

No terminal commands, Composer installs, Node.js builds, or installation wizards are required on the server.

1. Create your subdomain in cPanel and point its document root directly to the folder where these files live (for example, `public_html/partnerhub` or `partner.example.com`).
2. Upload or pull all project files directly into that subdomain document root.
3. Verify PHP 8.3 is selected in **MultiPHP Manager**.
4. Open your subdomain URL — the homepage and all assets work directly from the root.

---

## Database Configuration

1. Review the [schema and execution instructions](database/README.md) and apply the numbered SQL files manually.
2. Copy `config/local.example.php` to the ignored `config/local.php`. Enter the database connection details and review the session settings.
3. Confirm the private directory checks and open `login.php` or `register.php`.

## Partner Hub Meta tracking

The Partner Hub uses its own Meta dataset `1881998369507184`. The shared Website worker continues to own CAPI delivery and encrypted token storage. Cookie Preferences apply to Partner Hub. The registration terms and email preferences are separate.

- Apply [migration 007](database/007_partner_cookie_consent.sql) after the shared 1.81.0 Partner tracking migration. It adds one Partner table and clears the previous account grants so creators can make a new explicit choice. The worker suppresses pending events tied to those old grants. Give the Partner Hub database account SELECT, INSERT and UPDATE on `partner_cookie_consents`, along with its existing outbox and creator permissions.
- Cookie Preferences records the policy version, timestamp and selected categories for 180 days. The host-only browser cookie contains a random lookup identifier. The portal verifies the corresponding database record and binds a marketing grant to the creator on eligible signup or an authenticated choice. Signing in on a different browser can require its own choice. Reject Optional and disabling Marketing in the dialog withdraw the applicable creator grant. The worker rechecks that grant before delivery.
- The Pixel loads only with Marketing enabled. The first eligible dashboard view claims recent approval and activation records using their CAPI IDs. These two browser events require a corresponding outbox entry and are eligible for 47 hours. Keep the Partner Hub database account's UPDATE permission on `meta_capi_events.browser_claimed_at` and SELECT on the columns used by the claim in `includes/meta_tracking.php`.
- `includes/meta_tracking.php` loads the existing shared Meta event class directly from the neighboring Website checkout. Set `meta_tracking_library` in private `config/local.php` when that library is deployed elsewhere.

---

## Frontend Asset & Dependency Policy (Mandatory for All Phases)

This project operates **100% free of external CDN dependencies**:

- **No External CDNs or Remote Imports:** Never link Bootstrap, Tailwind, jQuery, icon packs, Google Fonts, GSAP, Chart.js, Lottie, AOS, or external images from remote URLs or `@import` statements.
- **Local Vendor Inventory:**
  - `assets/vendor/bootstrap/` — **Bootstrap v5.3.8** (`bootstrap.min.css`, `bootstrap.min.css.map`, `bootstrap.bundle.min.js`, `bootstrap.bundle.min.js.map`, `LICENSE.txt`, `VERSION.txt`)
  - `assets/vendor/gsap/` — **GSAP v3.12.7** (`gsap.min.js`, `ScrollTrigger.min.js`, `LICENSE.txt`, `VERSION.txt`)
  - `assets/vendor/chartjs/` — **Chart.js v4.4.7** (`chart.umd.min.js`, `chart.umd.js.map`, `LICENSE.txt`, `VERSION.txt`)
  - `assets/vendor/jquery/` — **jQuery v3.7.1** (`jquery.min.js`, `LICENSE.txt`, `VERSION.txt`)
  - Icons and Creative Studio QR previews render via local inline SVGs (`ph_icon()` in `includes/functions.php` and `assets/js/main.js`).
- **Local Fonts & Imagery:** `UbuntuSans-Variable.ttf`, `NotoSans-Regular.ttf`, `NotoSans-Bold.ttf`, and `LICENSES.txt` live in `assets/fonts/`; all creator visuals, meal themes, and SVG assets live locally in `assets/images/`.

---

## Security & Apache Requirements

The root `.htaccess` and subfolder `.htaccess` files inside `config/`, `includes/`, `languages/`, and `database/`:

- Set `DirectoryIndex index.php` and `Options -Indexes -MultiViews` (disabling directory listings).
- Block direct HTTP access to `config/`, `includes/`, `languages/`, and `database/` (`RewriteRule` + `Require all denied`).
- Block direct HTTP access to dotfiles, `.sql`, `.log`, `.bak`, `.old`, `.orig`, `.swp`, `.env`, `.ini`, `.conf`, `.sh`, and `README.md`.
- Keep all public files inside `assets/` accessible with proper MIME types and cache headers.
- Every private PHP file checks `defined('PH_APP_ENTRY')` and responds with HTTP `403` if requested directly.

### If `.htaccess` Overrides Are Disabled (`AllowOverride None`)

```apache
<Directory /var/www/html/Partner_Hub>
    DirectoryIndex index.php
    Options -Indexes -MultiViews
    AllowOverride All
    Require all granted
</Directory>

<DirectoryMatch "^/var/www/html/Partner_Hub/(config|includes|languages|database)(/|$)">
    Require all denied
</DirectoryMatch>
```
