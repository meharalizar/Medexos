# Medexos Surgical 2.0.2 — QA report, install / upgrade / rollback

Test bed: local WordPress (latest) + SQLite, PHP 8.3, Elementor 4.4.2, Rank Math 1.0.283, headless Chromium (Playwright), theme + MU installed from the rebuilt ZIPs. Not production.

## Critical error: reproduced, root cause confirmed
**Symptom reproduced** with the shipped v2.0.1 theme + v2.0.1 MU core + Elementor active (fresh XML import): every front-end page returned HTTP 500 "critical error". Log:

    PHP Fatal error: Cannot declare class Medexos_Widget_Contact_Details, because the name is already in use
    in .../mu-plugins/medexos-core/elementor/widgets/widget-contact-details.php on line 23

Cause: the theme (`inc/widgets.php`) declared a `WP_Widget` class with the same name as the Elementor widget class in Medexos Core. **Fixed** by renaming the four theme classes to `Medexos_Theme_Widget_*` (widget IDs unchanged, so saved widgets survive). Re-test: all 24 pages HTTP 200, empty PHP log.

Whether this is the exact error you saw after uploading via Plugins is **not confirmed** (no log from you); it is the only reproduced fatal on the upload path with Elementor active, and the secondary one below also fits.

**Second reproduced fatal:** legacy plugin `medexos-catalogue-requests` + Medexos Core → `Cannot redeclare medexos_catalogues()`. Fixed (legacy plugin now stands down; PHP hoists top-level functions so declarations moved to `legacy-core.php`). Re-tested: activates with core loaded, no fatal.

**Preventive hardening (not a reproduced error):** `medexos-mu-loader.php` now checks PHP version, folder and file presence, duplicate load; shows an admin notice instead of fataling. Tested: loader-only upload → site 200, no fatal.

## Catalogue, Contact & Quotation Form Fixes (v2.0.2 QA pass)
- **Unconditional redacted mail-failure logging:** `catalogue-requests.php` previously logged mail errors only when `WP_DEBUG` was true (missing failures on staging/production) and did not log contact form mail failures. Added `medexos_core_log_mail_failure()` to log both catalogue and contact/quote mail failures unconditionally while redacting email addresses (`[redacted-email]`) so private visitor data is never written to logs.
- **Sender display name:** Added temporary `wp_mail_from_name` filter (`medexos_core_mail_from_name()`) so default `"WordPress"` sender names become `"Medexos Surgical Enterprises"` without breaking SMTP plugins or SPF/DKIM.
- **Per-catalogue rate limit & failure cleanup:** Scoped catalogue rate-limiting to `cat_<slug>` so legitimate buyers requesting multiple specialty catalogues in one session are not blocked, and cleared the transient if mail sending fails so they can retry.
- **Contact/quote validation:** Whitelisted `enquiry_type` (`general`, `quote`, `distributor`, `documentation`), enforced `name` max length (100), and captured `wp_mail_failed`.
- **Rank Math `Organization.logo` URL:** Normalized relative logo paths (e.g. `/wp-content/...`) to absolute URLs via `home_url()` in `rank-math-seo.php`.
- **Theme ZIP hygiene:** Excluded legacy `medexos-homepage-hero.jpg` from `dist/medexos-surgical.zip` (`node preview/verify.mjs` passes).

## Install-mode matrix (after fix, all HTTP 200, no fatals)
A core ZIP uploaded via Plugins, B + legacy plugin, C plugin + MU copy both, D MU + legacy plugin, E loader without medexos-core, Elementor + Rank Math deactivated.

## Tests
| Area | Result |
|---|---|
| PHP lint (all files), `npm run lint`, `npm run build` (`preview/verify.mjs`) | Passed |
| Theme install/activate; upgrade 2.0.1 → 2.0.2 | Passed |
| MU install from ZIP, loading, safe-failure | Passed |
| Fresh XML import (22 pages, 9 reusable blocks, 2 shared layouts) | Passed |
| Theme Options JSON import (`dist/medexos-theme-options.json`) | Passed |
| All 22 pages render (HTTP 200, 1 header, 1 footer, 0 broken local assets) | Passed |
| Buying Guides excluded from header and footer menus | Passed |
| 7 catalogue forms (local `pre_wp_mail` capture — NOT real SMTP): visitor email + Medexos internal email, From name, subject, body, and exact approved PDF URL verified for all 7 slugs | Passed (local capture) |
| Catalogue tamper resistance: extra `pdf_url`/`url` POST fields ignored; invalid slug rejected with `catalogue_status=error` and 0 emails sent | Passed |
| Catalogue & Contact mail failure handling: shows `mail_error` banner (never `sent`), logs failure with redacted `[redacted-email]`, clears rate-limit | Passed |
| Contact & Quotation forms (`/contact/` and `/contact/?enquiry=quote&catalogue=orthopedic-spinal-instruments`): pre-selection, submission, captured email verified | Passed (local capture) |
| 7 catalogue PDF URLs return HTTP 200 `application/pdf` | Passed (PDF contents not visually inspected) |
| Elementor Free editor loads on Homepage with Medexos Surgical category, all 10 custom widgets registered, 0 JS errors | Passed |
| Desktop (1440×900), tablet (768×1024), mobile (390×844) navigation (toggle, Escape close, 0 horizontal overflow, 0 JS errors) | Passed |
| Rank Math front-end metadata & JSON-LD schema: 1 `<script type="application/ld+json">` per page, 1 `Organization` node (no duplicates), absolute logo URL, `ContactPage` / `CollectionPage`+`ItemList` / `ItemPage`+`DigitalDocument` verified | Passed |
| Updater: dry run, run, repeat (no duplicate posts: 25 before/after), rollback | Passed |
| Pre-footer: hidden from visitors, shown with "Pending verification" to admins | Passed |
| **Real SMTP email delivery & inbox link verification** | **Not run** (no staging SMTP account or test mailbox available) |
| **Full manual WCAG accessibility audit** | **Not run** (basic ARIA/keyboard Escape tested only) |
| **Media references on real staging uploads** | **Not run** (local theme/MU assets verified; staging Media Library uploads untested) |

## Findings still open
- 11 pages (About, For Professionals, B2B, Quality, Portfolio, 4 guides…) have **no `<h1>`** — SEO/accessibility; needs content decision.
- Fresh WP default Privacy Policy page makes imported page slug `privacy-policy-2`; delete the default page before import.
- Legal pages contain placeholders (see `PAGE-MAP.md`) — company registration, legal entity, address/VAT, data controller, governing law, retention periods needed.
- Factory image is conceptual and map is unverified — unchanged, still labelled.

## Quality / pre-footer (needs your review)
Integrated from the v2.0.2 handoff: footer hook, `inc/prefooter-credentials.php`, `assets/quality-credentials.json`, CSS. **Changed from the handoff:** every item has `"verified": false` and is hidden from visitors until you set it to `true`, because no certificates, membership proof or mark-usage permission exist in the repo (`PAGE-MAP.md` already says add ISO/CE only with verified certificate copies). CE artwork ZIP is **not** added to the theme: CE marking needs a Declaration of Conformity/Notified Body scope and correct proportions; no seal images are bundled. FDA/cGMP is text-only and says "not FDA approval". The handoff Quality-page list content was **not** inserted into the pages XML (same unverified claims).

## Install
1. Back up site. 2. Appearance → Themes → Upload `medexos-surgical.zip` → activate.
3. Core: preferred — Appearance → Medexos MU Setup, or extract `medexos-mu-plugins.zip` into `wp-content/mu-plugins/` (loader file + `medexos-core/` at top level). Uploading via Plugins → Add New now works safely but MU is recommended.
4. Delete legacy plugins `Medexos Catalogue Requests` and `Medexos SEO` if present.
5. Fresh site: delete default Privacy page, import `medexos-pages-import.xml`, then Theme Options → Import `medexos-theme-options.json`.

## Upgrade (existing site, staging first)
Upload the theme ZIP (replace), replace the MU files, then Medexos updater → Dry run → Run. Safe to repeat.

## Rollback
Updater page → Rollback restores page snapshots. Theme: re-upload 2.0.1 ZIP. MU: restore the previous `mu-plugins` files. Emergency (white screen): rename `wp-content/mu-plugins/medexos-mu-loader.php`, or switch theme folder name via FTP.
