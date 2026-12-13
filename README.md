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

The Partner Hub sends only eligible events to its own Meta dataset `*************`. The existing Website worker owns delivery and token storage. The portal checks the creator's current grant before rendering the Pixel and displays no tracking preference forms. The terms and email preferences stay separate from Meta tracking.

- Existing creators use their current server-recorded Partner Hub grant. Anonymous visits and registrations without verified permission do not send Meta events.
- For new registrations, set `meta_signup_permission` in private `config/local.php` to a callable accepting the normalized email and mobile. It must return `null` unless the applicant has a current, independently verified grant for Partner Hub Meta measurement. An eligible decision returns `['grant_id' => $id, 'expires_at' => $unixSeconds]`, using the permission source's unique 32-character lowercase hex identifier and original expiry. The callable runs during registration, so keep its lookup bounded and make sure it verifies the applicant before returning an existing grant. The portal trusts neither incoming consent cookies nor registration form fields for this decision.
- Keep the authoritative permission source and the shared database synchronized. The source can report a withdrawal with `POST /meta-permission-withdrawal.php`, the private `meta_permission_webhook_secret` (at least 32 characters) in `Authorization: Bearer …`, and a JSON body containing `email` and `grant_id`. The source should revoke the grant in its own system before calling. A `204` acknowledges the withdrawal, including repeats. Retry a `503` until the shared record has been cleared. Subsequent browser renders and queued deliveries check that record.
- The Pixel can send PageView and one CompleteRegistration after an eligible signup. The first eligible dashboard view can also claim recent approval and activation outbox records. These browser events use the same IDs as CAPI. Approval and activation require a corresponding outbox record and aren't replayed after 47 hours. Allow the Partner Hub database account to update `meta_capi_events.browser_claimed_at` and select the columns used by the claim in `includes/meta_tracking.php` in addition to its existing grants.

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
