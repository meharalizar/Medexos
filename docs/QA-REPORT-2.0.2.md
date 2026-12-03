# Medexos Surgical 2.0.2 — Design Preservation, Root-Cause Fixes & QA Report

Test bed: local WordPress (latest) + SQLite, PHP 8.3, Elementor 4.4.2, Rank Math 1.0.283, headless Chromium (Playwright), theme + MU installed from the rebuilt ZIPs. Not production.

## 1. Comparison: AI Studio Baseline (`73404e6` / `2f14161`) vs QA Branch
Comparing `73404e6b1f47de3ea2bcd59b62599c06eeea2aff` (source) and `2f14161` (v2.0.1 release ZIPs) against the QA branch showed:
- All Doppkon-inspired visual styles, templates (`header.php`, `front-page.php`, `assets/reference-layout.css`), Elementor page templates, pages XML, reusable blocks, and theme options JSON remain identical to the AI Studio baseline.
- Only targeted compatibility/security/pre-footer changes exist:
  1. Renamed the 4 theme `WP_Widget` classes (`Medexos_Theme_Widget_*` in `medexos-surgical/inc/widgets.php`) to fix the reproduced fatal `Cannot declare class Medexos_Widget_Contact_Details` when Elementor is active.
  2. Hardened the single Medexos Core MU plugin (`mu-plugins/medexos-mu-loader.php`, `catalogue-requests.php`, `rank-math-seo.php`) so legacy `medexos-catalogue-requests` and `medexos-seo` plugins are not required.
  3. **Fixed the "Archives / Categories" homepage & footer bug** (see Section 2 below).
  4. Added the **logo-based Quality Standards & Memberships pre-footer strip** adapted to Medexos's navy (`#07466b`), white, and crimson red (`#a3192a`) palette, gated behind `"verified": false` until documentation/mark permissions are confirmed.

## 2. Root Cause of Homepage Showing "Archives" & "Categories" (Reproduced & Fixed)
Reproduced directly on local WordPress without overwriting any database content:
1. **WordPress default starter block widgets hijacking `medexos-footer-1` and `medexos-catalogue-sidebar`:** On theme activation/switch, WordPress automatically maps its built-in starter block widgets (`block-5` **Archives**, `block-6` **Categories**) into `medexos-footer-1`, and (`block-2` Search, `block-3` Recent Posts, `block-4` Recent Comments) into `medexos-catalogue-sidebar`. Because `medexos_render_footer_component()` checked `is_active_sidebar('medexos-footer-1')`, those starter blocks replaced the entire 4-column Medexos footer with "Archives" and "Categories", and added an unwanted blog sidebar to catalogue pages.
2. **Blank `<main>` when MU Core is inactive on an Elementor homepage:** If a site's static homepage was built with `medexos-*` Elementor widgets (`_elementor_data` contains `"widgetType":"medexos-`) and the MU plugin is temporarily inactive/removed, `medexos_uses_page_builder()` still returned `true`, causing Elementor to render an empty `<main>` — leaving only the header and the "Archives / Categories" footer visible.

**Fix (non-destructive — never overwrites or resets database content):**
- Added `medexos_sidebar_has_real_widgets()` in `medexos-surgical/functions.php` and used it in `medexos_render_footer_component()`, `page.php`, and `templates/elementor-full-width.php` so unmodified WordPress starter blocks (`wp:archives`, `wp:categories`, `wp:latest-posts`, `wp:latest-comments`, `wp:search`) are ignored while real user-added widgets still render normally.
- Updated `medexos_uses_page_builder()` so if `is_front_page()` relies on `medexos-*` Elementor widgets while `MEDEXOS_MU_CORE_LOADED` is not defined, it gracefully falls back to the complete Doppkon-inspired `front-page.php` instead of a blank `<main>`.

## 3. Quality Standards & Memberships (Logo-Based Pre-Footer)
- Built as a 6-card logo presentation (`ISO 9001`, `ISO 13485`, `CE Marking`, `SIMAP`, `SCCI`, `FDA / cGMP`) in Medexos's navy, white, and red palette, matching the Doppkon-inspired design system.
- Uses the supplied official European Commission CE artwork (`medexos-surgical/assets/credential-marks/ce-mark.png`, 1192×840) with official aspect ratio preserved (`1.419:1`, verified in Playwright across desktop/tablet/mobile).
- Uses clean Medexos-palette review badge SVGs for the other 5 items (without fabricating official ISO/FDA logos or certificate numbers). Approved issuing-body artwork dropped into `medexos-surgical/assets/approved-credential-marks/` automatically takes precedence.
- **Compliance gating:** Every item has `"verified": false` in `assets/quality-credentials.json`. Public visitors see none of the unverified claims; logged-in admins (`edit_theme_options`) see the full 6-card logo layout with a `"Pending verification"` label for staging review.

## 4. WordPress & Playwright Test Results
| Area | Result |
|---|---|
| PHP lint (all files), `npm run lint`, `npm run build` (`preview/verify.mjs`) | Passed |
| ZIP verification (`medexos-surgical.zip`, `medexos-mu-plugins.zip`, bundled vs standalone MU match) | Passed |
| Upgrade from v2.0.1 (`2f14161`) to v2.0.2; MU install/update; legacy plugins inactive | Passed (0 PHP log lines) |
| Homepage, Contact, Portfolio, Laryngoscopes: full Medexos 4-col footer (no "Archives"/"Categories"), no unwanted catalogue sidebar | Passed |
| Homepage fallback when MU plugin temporarily inactive | Passed (`front-page.php` renders full homepage, 3085 chars in `<main>`) |
| Logo-card pre-footer: hidden from public; 6 logo cards (HTTP 200, CE ratio `1.419` exact) visible to admin | Passed |
| Elementor Free editor loads Homepage with `Medexos Surgical` category + all 10 widgets, 0 JS errors | Passed |
| Desktop (`1440×900`), tablet (`768×1024`), mobile (`390×844`): 0 overflow, nav toggle & `Escape` close, 0 JS errors | Passed |
| All 7 catalogue forms + tamper test + mail-failure redacted log (local `pre_wp_mail` capture — **NOT real SMTP**) | Passed (local capture) |
| Contact & Quotation forms + mail-failure redacted log (local `pre_wp_mail` capture — **NOT real SMTP**) | Passed (local capture) |
| All 7 catalogue PDF URLs return HTTP 200 `application/pdf` | Passed |
| Rank Math front-end metadata & JSON-LD schema (1 block/page, 1 `Organization`, absolute `logo`, no duplicates) | Passed |
| Existing-site updater: dry run, update in place, repeat (0 duplicates, page IDs preserved), rollback | Passed |
| **Real SMTP email delivery & inbox link verification** | **Not run** (no staging SMTP account or test mailbox available) |
| **Staging Media Library upload references & full manual WCAG audit** | **Not run** |
