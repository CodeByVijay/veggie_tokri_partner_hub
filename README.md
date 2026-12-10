# Partner Hub — Phase 1 Public Frontend

A responsive, bilingual (English & Hindi) public frontend prototype for **Partner Hub**, a digital affiliate and creator partnership platform focused on fresh vegetables and ready-to-cook food essentials.

> **Phase 1 Scope Note:** This repository contains only the public frontend UI, centralized mock configuration, and client-side interactive previews. No database connectivity, authentication backend, payment processing, or real coupon/commission generation is implemented in this phase.

---

## Project Structure

```text
Partner_Hub/
├── index.php                 # Main single-page landing website
├── login.php                 # Demo Login UI
├── register.php              # Demo Registration UI
├── forgot-password.php       # Demo Forgot Password UI
├── reset-password.php        # Demo Reset Password UI
├── policy.php                # Legal & program policy draft previews
├── .htaccess                 # Apache 2.4 root security & directory rules
├── config/
│   ├── .htaccess             # Denies direct HTTP access
│   └── platform.php          # Centralized mock branding, colors, plans & preview data
├── includes/
│   ├── .htaccess             # Denies direct HTTP access
│   ├── auth_showcase.php     # Shared split-screen auth showcase
│   ├── footer.php            # Shared footer & deferred scripts
│   ├── functions.php         # Bootstrap, escaping, i18n, formatting & inline SVG helpers
│   ├── header.php            # Sticky responsive header, language switch & offcanvas menu
│   └── sections/             # Modular single-page landing sections
├── languages/
│   ├── .htaccess             # Denies direct HTTP access
│   ├── en.php                # English strings
│   └── hi.php                # Natural Hindi strings
├── assets/
│   ├── css/theme.css         # Design system CSS variables & responsive rules
│   ├── fonts/                # Self-hosted Ubuntu Sans, Noto Sans, Noto Sans Devanagari & LICENSES.txt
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
2. Ensure PHP 8.3+ is enabled for Apache and `AllowOverride All` is enabled on your web root (see **Apache Configuration** below).
3. Open `http://localhost/Partner_Hub/` in your browser. No `/public/` path or build step is required.

### Option 2: PHP Built-in Server (Quick Local Preview)

Requires PHP 8.3 or newer (`php -v`). From the project root:

```bash
php -S 127.0.0.1:8080
```

Then open `http://127.0.0.1:8080/` in your browser. *(Note: PHP's built-in development server does not process `.htaccess` files; private PHP files are still protected by the `PH_APP_ENTRY` guard.)*

---

## Direct cPanel Deployment

No terminal commands, Composer installs, Node.js builds, or installation wizards are required on the server.

1. Create your subdomain in cPanel and point its document root directly to the folder where these files live (for example, `public_html/partnerhub` or `partner.example.com`).
2. Upload or pull all project files directly into that subdomain document root.
3. Verify PHP 8.3+ is selected in **MultiPHP Manager**.
4. Open your subdomain URL — the homepage and all assets work directly from the root.

---

## Future Database Configuration (Phase 2+)

When database integration is added in a later phase:

- Place manual MySQL credentials in `config/database.php` (pointing to the existing shared MySQL database).
- Do not create an automated database installer or setup wizard.
- All files inside `config/` are blocked over HTTP by `.htaccess` and guarded via `PH_APP_ENTRY`.

---

## Frontend Asset & Dependency Policy (Mandatory for All Phases)

This project operates **100% free of external CDN dependencies**:

- **No External CDNs or Remote Imports:** Never link Bootstrap, Tailwind, jQuery, icon packs, Google Fonts, GSAP, Chart.js, Lottie, AOS, or external images from remote URLs or `@import` statements.
- **Local Vendor Inventory (Currently Used):**
  - `assets/vendor/bootstrap/` — **Bootstrap v5.3.8** (`bootstrap.min.css`, `bootstrap.min.css.map`, `bootstrap.bundle.min.js`, `bootstrap.bundle.min.js.map`, `LICENSE.txt`, `VERSION.txt`)
  - `assets/vendor/gsap/` — **GSAP v3.12.7** (`gsap.min.js`, `ScrollTrigger.min.js`, `LICENSE.txt`, `VERSION.txt`)
  - `assets/vendor/chartjs/` — **Chart.js v4.4.7** (`chart.umd.min.js`, `chart.umd.js.map`, `LICENSE.txt`, `VERSION.txt`)
  - `assets/vendor/jquery/` — **jQuery v3.7.1** (`jquery.min.js`, `LICENSE.txt`, `VERSION.txt`)
  - Icons and Marketing Studio QR previews are rendered with lightweight inline SVGs (`ph_icon()` in `includes/functions.php` and `assets/js/main.js`).
- **Local Fonts & Imagery:** English (`UbuntuSans-Variable.ttf`, `NotoSans-Regular.ttf`, `NotoSans-Bold.ttf`) and Hindi (`NotoSansDevanagari-Regular.ttf`, `NotoSansDevanagari-Bold.ttf`) fonts live in `assets/fonts/` alongside `LICENSES.txt`; all product and lifestyle visuals live locally in `assets/images/` as WebP/SVG assets.
- **Rules for Future Phases (Tailwind / Chart.js / GSAP / Icons):**
  - Only add vendor folders under `assets/vendor/` for libraries actually used, always preserving `LICENSE.txt` and `VERSION.txt`.
  - If Tailwind CSS is added later, compile it offline during development with Preflight disabled/isolated so Bootstrap styles remain intact, and commit/upload only the compiled CSS under `assets/vendor/tailwind/` — never use the Tailwind CDN script or require Node.js/npm on the cPanel/Apache server.

---

## Security & Apache Requirements

The root `.htaccess` and subfolder `.htaccess` files inside `config/`, `includes/`, and `languages/`:

- Set `DirectoryIndex index.php` and `Options -Indexes -MultiViews` (disabling directory listings).
- Block direct HTTP access to `config/`, `includes/`, and `languages/` (`RewriteRule` + `Require all denied`).
- Block direct HTTP access to dotfiles, `.sql`, `.log`, `.bak`, `.old`, `.orig`, `.swp`, `.env`, `.ini`, `.conf`, `.sh`, and `README.md`.
- Keep all public files inside `assets/` accessible with proper MIME types and cache headers.
- Additionally, every private PHP file checks `defined('PH_APP_ENTRY')` and responds with HTTP `403` if requested directly.

### If `.htaccess` Overrides Are Disabled (`AllowOverride None`)

If your local Apache virtual host has `AllowOverride None`, `.htaccess` rules will be ignored by Apache. Either:

1. Enable overrides in your Apache VirtualHost / directory config (`AllowOverride All` and enable `mod_rewrite` + `mod_headers` + `mod_expires`), **or**
2. Copy the rules below into your Apache `<VirtualHost>` or `<Directory>` configuration block:

```apache
<Directory /var/www/html/Partner_Hub>
    DirectoryIndex index.php
    Options -Indexes -MultiViews
    AllowOverride All
    Require all granted
</Directory>

<DirectoryMatch "^/var/www/html/Partner_Hub/(config|includes|languages)">
    Require all denied
</DirectoryMatch>
```
