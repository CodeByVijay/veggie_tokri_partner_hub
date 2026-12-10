# Partner Hub Phase 3 database and admin handover

## Compatibility and audit evidence

Phase 3 adds InnoDB tables using `utf8mb4_unicode_ci`, matching the existing business tables. Target MySQL 8.0.16 or newer with strict SQL mode and PDO MySQL. MySQL 8.0.16 is the minimum for enforcing the schema's `CHECK` constraints. The scripts create only `partner_` tables and use foreign keys only within that namespace. Partner Hub persists times in UTC. The existing application's PDO session uses `+05:30`.

The previous Partner Hub pre-development audit was recovered from the earlier conversation. Targeted verification covered the existing PDO connection settings, customer mobile and OTP registration with hashed OTP credentials, admin email/password authentication and auth epoch, shared storefront/admin cookie, role and permission joins, settings and migration version, SMTP and notification queue, and commerce key relationships. The configured loopback database reports MySQL 8.4.13, InnoDB business tables with `utf8mb4_unicode_ci`, and `settings.schema_version = 1.53.0-customer-last-selected-address`. The current installer targets `1.65.0-admin-payment-pending-notification`. The server's database default collation is `utf8mb4_0900_ai_ci`. Production metadata requires its own verification before cross-application foreign keys or changes to existing tables are considered.

Relevant existing code includes `includes/database.php`, `includes/auth.php`, `includes/security.php`, `includes/admin/guard.php`, `includes/permissions.php`, `includes/install.php`, and `includes/notifications/` under the main application root.

## Manual execution

1. Have the project owner review the scripts and select a verified database. An isolated local integration database may be used after the owner approves schema writes. Inspect `SELECT VERSION(), @@sql_mode, @@collation_database;` and list existing Partner Hub objects with `SELECT TABLE_NAME FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE() AND LEFT(TABLE_NAME, 8) = 'partner_';`. The initial execution expects no matching tables.
2. Run the following with a schema owner account against the selected database. The client prompts for the password for each file. Use MySQL's SQL tab or import feature in the same file order if using a GUI.

   ```bash
   cd /var/www/html/Partner_Hub
   (
       set -e
       partner_sql_host=127.0.0.1
       partner_sql_user=REPLACE_WITH_SCHEMA_USER
       partner_sql_db=REPLACE_WITH_DATABASE_NAME
       for partner_sql_file in \
           database/001_partner_accounts.sql \
           database/002_partner_authentication.sql \
           database/003_partner_membership_foundation.sql \
           database/004_partner_feature_permissions.sql \
           database/005_partner_platform_settings.sql \
           database/006_partner_defaults.sql
       do
           mysql --host="$partner_sql_host" --user="$partner_sql_user" --password \
               --database="$partner_sql_db" < "$partner_sql_file"
       done
   )
   ```

3. Record the applied files. DDL commits separately in MySQL. If a file fails, inspect the tables already created and reconcile the remaining statements before continuing. A name collision or structure error is a stop condition. The seed transaction can be rolled back as a unit on failure by closing the failed client connection. The scripts intentionally surface duplicate objects and settings.
4. Copy `config/local.example.php` to `config/local.php` and enter the owner-provided credentials for the selected database. Grant the runtime account only the access it uses on the Partner Hub tables. It reads membership, feature, and settings tables. It selects, inserts, and updates creator accounts and profiles, and selects, inserts, updates, and deletes reset and throttle records. The schema owner applies DDL separately. Ensure the PHP user can read the private configuration and write its dedicated session directory. Optional session settings cover inactivity, absolute lifetime, cookie security behind a trusted TLS proxy, and a private session save path. Mirror the required PHP extensions on CLI and web.
5. Verify that Apache returns 403 for `database/`, a numbered SQL file, the database README, `config/`, `includes/`, and `languages/`. The parent Apache configuration can enable `AllowOverride All` for the Partner Hub directory, or directly deny those directories in the virtual host. The localhost system Apache currently ignores overrides. The database directory on this checkout was set to mode `0700` as a local safeguard, which Git does not carry across checkouts. Use Apache denial on any deployment and keep credential files readable only to the PHP runtime and their owner.

## Schema files and tables

| File | Purpose |
| --- | --- |
| `001_partner_accounts.sql` | `partner_creators` stores unique normalized email/mobile, credential hash, session version, account status, and consent. `partner_creator_profiles` stores contact-facing profile and preferences. |
| `002_partner_authentication.sql` | `partner_password_resets` stores the current hashed token per creator with expiry. `partner_auth_limits` provides database-backed fixed-window rate limits. Both support authentication without customer or admin credential sharing. |
| `003_partner_membership_foundation.sql` | `partner_membership_plans` is a plan catalog. `partner_creator_memberships` stores one current assignment per creator with start and optional end timestamps. Assignment periods can vary. |
| `004_partner_feature_permissions.sql` | `partner_features` sets global modes. `partner_plan_features` and `partner_creator_features` store plan and creator rules. Depends on files 001 and 003. |
| `005_partner_platform_settings.sql` | `partner_settings` contains Partner Hub-specific settings, independent of the existing application's schema version and operational configuration. |
| `006_partner_defaults.sql` | Seeds pending manual review, the provisional terms version, and feature modes. Depends on files 004 and 005. |

No commercial values or plan assignments are seeded. The owner should review the draft registration terms and privacy copy and set the corresponding production terms version before accepting live applications.

## Accounts and feature access

Registration normalizes email to lowercase and Indian mobile numbers to `+91` format. Account and profile inserts are atomic. Duplicate email or mobile is rejected by unique indexes and reported through a generic form message. Registration consumes a form token and uses IP-based throttling. The configured initial status is `pending`. The explicit `active` setting affects new registrations and records their activation timestamp. Keep manual review until the owner approves an automatic approval policy. Creator email or mobile ownership verification is a future workflow, and the current profile leaves both identifiers read-only.

Creators sign in with email and password. Status-only sessions support a pending, rejected, suspended, or disabled account screen. The active portal checks the current database status and credential version on every request. The application regenerates IDs on authentication and password changes, uses a separately named and stored session, and enforces idle and absolute limits. Logout requires POST and a valid CSRF token. Account writes use the session creator ID. Password changes require current password verification and revoke other sessions and outstanding reset links.

The Phase 4 status write should use a transaction with an account row lock, enforce the following transitions and record the acting admin and reason. Increment `auth_version` on status changes, revoke reset credentials when access is revoked, update `status_updated_at`, and set `approved_at` on approval.

| From | Permitted next status |
| --- | --- |
| Pending | Active, rejected, disabled |
| Active | Suspended, disabled |
| Rejected | Pending, disabled |
| Suspended | Active, disabled |
| Disabled | Pending, after explicit re-review |

Feature evaluation requires an active creator. The global mode is evaluated first. A global disable wins. An explicit creator allow or deny overrides the active membership plan rule for globally enabled features. Missing rules deny access. A live implementation is also required. Phase 3 supplies sample Studio layouts and globally controlled AI text previews. Rendering modes remain disabled at the database and PHP layers.

## Password reset delivery

The forgot-password form gives a generic response and applies IP and email throttling. Reset delivery is off until an approved adapter is configured. Once enabled, the endpoint generates a 256-bit token, stores its SHA-256 hash with an expiry, and sends a canonical HTTPS link using the private adapter. The fragment carries the token from the email to the page without placing it in the HTTP URL. JavaScript moves it to the form POST and removes it from the address bar. The application never renders the token back. Reset consumes the credential transactionally, replaces the password hash and revokes earlier sessions.

The existing notification subsystem has a MySQL queue, templates, SMTP configuration and a mailer. Its queue persists payloads and its runtime is coupled to the existing application's bootstrap. Do not copy its SMTP stack, load its full bootstrap in Partner Hub, or enqueue a plaintext reset URL. The owner-approved integration needs a reviewed transactional mail adapter compatible with the hosting PHP runtime. If using the existing SMTP backend, bootstrap only the transport and its verified dependencies in the adapter or use a reviewed integration boundary. Ensure delivery and failure timing do not identify valid accounts and that queue records, transport logs, and error reporting redact the link.

The optional `config/reset-mailer.php` is ignored by Git. It is loaded only if reset delivery is enabled in `config/local.php` and `base_url` is the canonical HTTPS app URL. It must return a callable taking `(string $email, string $link, int $ttlSeconds): bool` and return `true` when the message is accepted. Guard the file with `PH_APP_ENTRY`. Never send development mail without owner approval.

## Existing tables and Phase 4 work

No existing application table is written by Phase 3. Reuse these existing records and infrastructure when their integrations are implemented.

| Existing area | Verified relationship or integration point |
| --- | --- |
| `admin_users`, `admin_roles`, `admin_permissions`, `admin_user_roles`, `admin_role_permissions`, `admin_audit_logs` | Use the existing admin authentication and `AdminGuard`/`Permissions` checks. The local admin ID is `INT UNSIGNED`. Check audit payload and retention requirements before using the existing log or adding partner-specific history. |
| `customers`, `orders`, `order_items`, `coupons`, `coupon_usages` | The customer, order and line IDs are `BIGINT UNSIGNED`. Coupon IDs are `INT UNSIGNED`. Local usage has a coupon FK and order/customer relationship fields. Use existing identities and order records when adding a partner assignment and attribution model. |
| `payments`, `payment_webhook_events`, `payment_refunds`, `refund_requests`, `refund_request_items` | Payments reference orders. Payment refunds reference payments and can reference refund requests. Refund-request items reference order lines. Verify both schema capabilities and gateway capture evidence before calculating earnings. |
| `settings`, `notification_queue`, `notification_templates` | Keep the original schema marker and settings intact. Reuse verified delivery infrastructure after agreeing on creator recipient handling, sensitive payload storage and notification preferences. |

1. Add creator applications, account approvals, membership, feature, and settings screens under the existing admin entry point. Add granular permissions for viewing applications, changing status, managing memberships, managing features, and managing settings through the existing role system. Apply permission and CSRF checks on every mutation. Reuse admin audit logging with actor, creator, before/after values, reason and timestamp. Keep administrative reasons private.
2. Decide creator contact verification and re-review rules. Decide plan catalog, billing terms, price/currency, subscription state and history before adding purchase or renewal tables. Keep membership optional for account creation. Reject rendering permission changes in the admin workflow.
3. Define coupon assignments, referral public identifiers, and attribution. The prior audit found a gap between coupon capacity checks in checkout and enforcement after gateway capture. Revisit reservation or equivalent reconciliation before linking creator promos to checkout.
4. Review the audited Cashfree payment verification gap before attribution can create financial value. Require independently verified capture status, amount, currency and idempotent processing. Define immutable per-line discount and commission attribution plus refund allocation. The audit found that aggregate discounts and refund request totals alone were insufficient for precise partial reversals.
5. Design approved campaigns and asset versions, a commission/earnings ledger, payout requests and reconciliation, reward definitions and progress, creator notifications, and any dedicated administrative audit history only after their rules are approved. Use fixed-precision amounts and explicit currencies for any financial schema. Agree on order eligibility, discounts, rates, rounding, refund reversals and payout limits with the owner.

## Implementation and verification

| Files | Changes |
| --- | --- |
| `config/database.php`, `config/local.example.php` | Private PDO setup and a credential-free example. |
| `includes/auth.php`, `includes/creator_account.php`, `includes/password_reset.php` | Session validation, throttling, creator writes, and password recovery. |
| `register.php`, `login.php`, `forgot-password.php`, `reset-password.php`, `account-status.php`, `logout.php` | Account forms, approval status, and sign-out. Shared feedback and errors live in `includes/auth_feedback.php` and `includes/auth_problem.php`. |
| `portal/`, `includes/portal/`, `config/portal.php` | Protected routes, real creator identity and preferences, membership display, feature modes, and preview or empty states. |
| `includes/header.php`, `assets/js/auth.js`, `assets/js/portal.js`, `languages/` | Form and preview interactions, reset referrer protection, and account copy. |
| `database/`, `.gitignore`, `.htaccess`, `README.md` | Numbered schema and defaults, private directory protection, credential exclusions, and setup instructions. |

PHP lint passed on 7.3 and 8.3. JavaScript syntax checks passed. Browser smoke on localhost covered public page rendering, client password controls, invalid registration and reflected output escaping, rejected CSRF, safe database failure, and anonymous portal redirects. An isolated PHP 8.3 browser fixture covered all authenticated templates, account-status restrictions, session rotation and expiry, version revocation, logout, session-scoped profile reads, stored-value escaping, mobile navigation, and the Studio and AI previews. Standalone checks covered password hashing, email/mobile normalization and feature precedence. Apache HTTP denial passed with the checked-in rules in an isolated loopback instance and with the local directory safeguard on system Apache.

Database-dependent checks await manual schema application on an approved isolated target. These include successful and concurrent registration, normalized duplicate conflicts, actual valid and invalid database-backed login, throttle persistence, profile and password writes, unauthorized update attempts against a second creator, SQL injection inputs on database-backed routes, and reset issuance, expiration, and replay. End-to-end reset delivery also requires an approved adapter and mail test. The tested main-application storefront, customer login and admin login returned HTTP 500 on localhost. Apache loads PHP 7.3, which fails to parse typed properties in the existing `includes/admin/customer_cart_read.php`; the same file passes lint on PHP 8.3. Full main-application regression remains unverified.
