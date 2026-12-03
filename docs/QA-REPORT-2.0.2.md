# Medexos Surgical 2.0.2 — QA report, install / upgrade / rollback

Test bed: WordPress (latest) + SQLite, PHP 8.3, Elementor 4.4.2, Rank Math 1.0.283, theme + MU installed from the rebuilt ZIPs. Not production.

## Critical error: reproduced, root cause confirmed
**Symptom reproduced** with the shipped v2.0.1 theme + v2.0.1 MU core + Elementor active (fresh XML import): every front-end page returned HTTP 500 "critical error". Log:

    PHP Fatal error: Cannot declare class Medexos_Widget_Contact_Details, because the name is already in use
    in .../mu-plugins/medexos-core/elementor/widgets/widget-contact-details.php on line 23

Cause: the theme (`inc/widgets.php`) declared a `WP_Widget` class with the same name as the Elementor widget class in Medexos Core. **Fixed** by renaming the four theme classes to `Medexos_Theme_Widget_*` (widget IDs unchanged, so saved widgets survive). Re-test: all 24 pages HTTP 200, empty PHP log.

Whether this is the exact error you saw after uploading via Plugins is **not confirmed** (no log from you); it is the only reproduced fatal on the upload path with Elementor active, and the secondary one below also fits.

**Second reproduced fatal:** legacy plugin `medexos-catalogue-requests` + Medexos Core → `Cannot redeclare medexos_catalogues()`. Fixed (legacy plugin now stands down; PHP hoists top-level functions so declarations moved to `legacy-core.php`). Re-tested: activates with core loaded, no fatal.

**Preventive hardening (not a reproduced error):** `medexos-mu-loader.php` now checks PHP version, folder and file presence, duplicate load; shows an admin notice instead of fataling. Tested: loader-only upload → site 200, no fatal.

## Install-mode matrix (after fix, all HTTP 200, no fatals)
A core ZIP uploaded via Plugins, B + legacy plugin, C plugin + MU copy both, D MU + legacy plugin, E loader without medexos-core, Elementor + Rank Math deactivated.

## Tests
| Area | Result |
|---|---|
| PHP lint (all files), `npm run lint`, `npm run build` | Passed |
| Theme install/activate; upgrade 2.0.1 → 2.0.2 | Passed |
| MU install from ZIP, loading, safe-failure | Passed |
| Fresh XML import (22 pages, blocks, layouts) | Passed |
| All 22 pages render (200, 1 header, 1 footer) | Passed |
| 7 catalogue forms → requester + admin mail (mail captured via `pre_wp_mail`, not real SMTP) with the correct PDF per slug | Passed |
| 7 catalogue PDF URLs return 200 `application/pdf` | Passed (file content not checked) |
| Updater: dry run, run, repeat (no duplicate posts: 25 before/after), rollback | Passed |
| Pre-footer: hidden from visitors, shown with "Pending verification" to admins | Passed |
| Rank Math meta stored on pages | Passed |
| Rank Math front-end schema / duplicate schema | **Not run** (Rank Math setup wizard not completed; no JSON-LD emitted) |
| Elementor editor and widget panel | **Not run** (needs browser) |
| Desktop/tablet/mobile navigation, responsive, accessibility audit | **Not run** (needs browser) |
| Contact form submit, quotation form | **Not run** (rendered only) |
| Real SMTP / email deliverability | **Not run** (needs SMTP credentials / test mailbox) |
| Theme options JSON import | **Not run** |
| Media references on real uploads | **Not run** |

## Findings still open
- 11 pages (About, For Professionals, B2B, Quality, Portfolio, 4 guides…) have **no `<h1>`** — SEO/accessibility; needs content decision.
- Fresh WP default Privacy Policy page makes imported page slug `privacy-policy-2`; delete the default page before import.
- Legal pages contain placeholders (see PAGE-MAP.md) — company registration, legal entity, address/VAT, data-controller, governing law, retention periods needed.
- Factory image is conceptual and map is unverified — unchanged, still labelled.
- "Buying Guides" menu exclusion lives in theme menu code; not re-verified in a browser.

## Quality / pre-footer (needs your review)
Integrated from the v2.0.2 handoff: footer hook, `inc/prefooter-credentials.php`, `assets/quality-credentials.json`, CSS. **Changed from the handoff:** every item has `"verified": false` and is hidden from visitors until you set it to `true`, because no certificates, membership proof or mark-usage permission exist in the repo (PAGE-MAP.md already says add ISO/CE only with verified certificate copies). CE artwork ZIP is **not** added to the theme: CE marking needs a Declaration of Conformity/Notified Body scope and correct proportions; no seal images are bundled. FDA/cGMP is text-only and says "not FDA approval". The handoff Quality-page list content was **not** inserted into the pages XML (same unverified claims).

## Install
1. Back up site. 2. Appearance → Themes → Upload `medexos-surgical.zip` → activate.
3. Core: preferred — Appearance → Medexos MU Setup, or extract `medexos-mu-plugins.zip` into `wp-content/mu-plugins/` (loader file + `medexos-core/` at top level). Uploading via Plugins → Add New now works safely but MU is recommended.
4. Delete legacy plugins `Medexos Catalogue Requests` and `Medexos SEO` if present.
5. Fresh site: delete default Privacy page, import `medexos-pages-import.xml`, then Theme Options → Import `medexos-theme-options.json`.

## Upgrade (existing site, staging first)
Upload the theme ZIP (replace), replace the MU files, then Medexos updater → Dry run → Run. Safe to repeat.

## Rollback
Updater page → Rollback restores page snapshots. Theme: re-upload 2.0.1 ZIP. MU: restore the previous `mu-plugins` files. Emergency (white screen): rename `wp-content/mu-plugins/medexos-mu-loader.php`, or switch theme folder name via FTP.
