# Medexos Surgical — WordPress Theme, Must-Use Core Plugin & Elementor Templates

Author: **Ali Zar**  
Client: **Medexos Surgical Enterprises** (Head Marala Road, Kotli Loharan, Sialkot – 51220, Pakistan)

## Quality and pre-footer update

See the [v2.0.2 staging handoff](handoff/quality-prefooter-2.0.2/) for the pre-footer, the Quality section, and theme packaging instructions. The existing ZIPs in `dist/` remain the v2.0.1 release.

## Repository & Deliverable Structure (v2.0.1 Staging Release)

- `medexos-surgical/` — Installable WordPress theme (`Version 2.0.1`, `Author: Ali Zar`) with **Appearance -> Medexos Theme Options** (Branding, Header, Contact + legacy WhatsApp migration, Homepage Hero, Footer, Header & Footer Layout Manager, JSON Export/Import), Footer Columns 1–4, optional Catalogue Sidebar, 4 native WordPress widgets, buying guides excluded from header/footer menus, and explicit MU-plugin installer (**Appearance -> Medexos MU Setup**).
- `mu-plugins/` — Source for the **Medexos Core** must-use plugin (`Version 2.0.1`, `medexos-mu-loader.php` + `medexos-core/`), consolidating:
  - **10 custom Elementor Free widgets** in the `Medexos Surgical` category, including the DOPPKON-aligned Contact hero card, Muhammad Omer portrait-and-introduction section (with separate undistorted Medexos logo), and visual placeholder map/address layout
  - **Shared Layouts** (`medexos_layout` CPT) for global header/footer overrides vs. **Reusable Blocks** (`reusable-blocks/`) for editable page-level copies
  - **Repeatable Existing-Site Updater** (**Tools -> Medexos Release Updater** + WP-CLI `wp medexos update-site`) with slug matching, dry-run preview, target-site media resolution, optional staging legal publishing, and automatic backup/rollback
  - Server-side catalogue PDF delivery (`[medexos_catalogue id="..."]`) mapped strictly from validated slugs to the 7 approved URLs in `catalogue-links.json`
  - Structured Contact & Quotation form (`[medexos_contact_form]`) supporting `?enquiry=quote&catalogue=<slug>` pre-selection
  - Rank Math Free metadata sync and non-duplicate `rank_math/json_ld` schema enrichment (`Organization`, `ContactPage`, `CollectionPage`/`ItemList`, `ItemPage`/`DigitalDocument`)
- `dist/medexos-surgical.zip` — Clean installable WordPress theme ZIP (contains synced v2.0.1 `mu-bundle/`; excludes `preview/`).
- `dist/medexos-mu-plugins.zip` — Clean standalone must-use plugin ZIP (`medexos-mu-loader.php` + `medexos-core/` at ZIP root; excludes `preview/`).
- `dist/medexos-pages-import.xml` — WordPress WXR 1.2 XML import for fresh staging builds (all 22 pages published in staging including Legal Notice, Privacy Policy, and Terms & Conditions with explicit pending-item lists, plus 9 Elementor Reusable Blocks and 2 Shared Layouts).
- `dist/medexos-theme-options.json` — Default Theme Options export (separate from pages XML; includes `medexos-homepage-hero-clean.png` default and Instagram/LinkedIn links).
- `dist/medexos-reusable-blocks.zip` & `reusable-blocks/` — 9 individual Elementor Free reusable block JSON templates.
- `dist/catalogue-links.json` — Canonical 7 approved catalogue PDF URLs.
- `elementor-templates/` — 18 native Elementor Free JSON page templates (11 core site pages + 7 commercial catalogue pillar pages).
- `RELEASE-SETUP.md` — Complete staging runbook for both **Fresh Staging Builds** (WXR XML) and **Existing-Site Updates** (Release Updater / WP-CLI), plus Theme Options, Shared Layouts vs. Reusable Blocks, SMTP verification, and rollback steps.
- `KEYWORD-MAP.md` & `PAGE-MAP.md` — Commercial keyword map, 22-page architecture map, and pending live-launch items.
- `preview/` — Local AI Studio static multipage preview server and verification scripts (strictly outside installable packages).

---

## WordPress Staging Quick Start (See `RELEASE-SETUP.md` for Full Steps)

1. **Install Theme**: Upload `dist/medexos-surgical.zip` under **Appearance -> Themes -> Add New -> Upload Theme** and activate **Medexos Surgical** (`2.0.1`).
2. **Install Medexos Core MU-Plugin**: Run **Appearance -> Medexos MU Setup -> Install Medexos MU-Plugin Now** (or extract `dist/medexos-mu-plugins.zip` directly into `wp-content/mu-plugins/` on locked filesystems). Deactivate legacy standalone `medexos-catalogue-requests` / `medexos-seo` plugins once active in **Plugins -> Must-Use**.
3. **Choose Content Workflow**:
   - **Fresh Staging Site**: Import `dist/medexos-pages-import.xml` via **Tools -> Import -> WordPress**, then import `dist/medexos-theme-options.json` under **Appearance -> Medexos Theme Options -> Export / Import**, and set `Home` as the static front page.
   - **Existing WordPress Site**: Open **Tools -> Medexos Release Updater** (or run `wp medexos update-site --dry-run --publish-legal`), preview slug matches, and apply updates while preserving existing page IDs, URLs, Rank Math overrides, and Theme Options.
4. **Verify Staging Review Items Before Live Launch**: Confirm `medexos-homepage-hero-clean.png` (`1672×941`) and the Contact page assets (`muhammad-omer-portrait.png`, conceptual `medexos-factory-concept.png`, and unverified visual placeholder `medexos-map-placeholder.png` without a directions link) on desktop and mobile, replace the conceptual facility and unverified map once real photos/verified coordinates are supplied, and complete the missing legal fields listed on `/legal-notice/`, `/privacy-policy/`, and `/terms-and-conditions/`.

---

## SMTP Configuration & 7-Catalogue Staging Verification Checklist

Reliable WordPress email delivery (`wp_mail()`) requires authenticated SMTP — default PHP `mail()` frequently drops or spam-folders customer emails.

### 1. Configure SMTP on Staging
1. Install a lightweight WordPress SMTP plugin (e.g., **WP Mail SMTP** or **FluentSMTP**).
2. Authenticate using an approved `medexossurgical.com` mailbox or transactional SMTP provider (SPF, DKIM, and DMARC configured for `medexossurgical.com`).
3. Set the From Address to `info@medexossurgical.com` (or your authorized transactional sender on the same domain).
4. Open **Tools -> Medexos Catalogue & SEO** and click **Send Test Email to info@medexossurgical.com**. Confirm the test passes without a `wp_mail_failed` error.

### 2. Verify All 7 Catalogue Forms on Staging
For each of the 7 catalogue pages below, wait at least 3 seconds after page load, submit the **Request Catalogue** form using a test inbox, and confirm:
- Requester receives the email containing the **exact approved PDF link** and the PDF downloads cleanly (HTTP 200).
- `info@medexossurgical.com` receives the separate internal notification email.
- Submitting with an invalid email or failing SMTP produces a clear on-page error banner (`catalogue_status=mail_error`) rather than a silent success.
- Clicking **Request Quote** pre-selects `Request Quotation / Bulk Order` and the matching catalogue on `/contact/`.

| # | Catalogue Page Slug | Expected Approved PDF URL in Customer Email |
|---|---|---|
| 1 | `/orthopedic-spinal-instruments/` | `https://medexossurgical.com/wp-content/uploads/2026/11/Orthopedic-Spinal-Catalogue.pdf` |
| 2 | `/ophthalmic-instruments/` | `https://medexossurgical.com/wp-content/uploads/2026/11/Ophthalmic-Catalogue.pdf` |
| 3 | `/laryngoscopes/` | `https://medexossurgical.com/wp-content/uploads/2026/11/Laryngoscope-Catalogue.pdf` |
| 4 | `/liposuction-cannulas-accessories/` | `https://medexossurgical.com/wp-content/uploads/2026/11/Liposuction-Cannulas-Accessories-Catalogue.pdf` |
| 5 | `/plastic-surgery-instruments/` | `https://medexossurgical.com/wp-content/uploads/2026/11/Plastic-Surgery-Catalogue.pdf` |
| 6 | `/retractor-systems/` | `https://medexossurgical.com/wp-content/uploads/2026/11/Retractors-System-Catalogue.pdf` |
| 7 | `/veterinary-orthopedic-implants/` | `https://medexossurgical.com/wp-content/uploads/2026/11/Veterinary-Orthopedic-Implants.pdf` |

---

## Verification Boundary (AI Studio vs. WordPress Staging)

- **Verified in AI Studio**: Multipage HTML/CSS preview across all 22 routes (11 core site pages + 7 commercial catalogue pages + 4 buying guides), header utility strip (exact Instagram/LinkedIn URLs + Catalogue Downloads + WhatsApp CTA), all 18 Elementor Free JSON templates (unique IDs, Free-only widgets, valid links/images), exact 7 slug-to-PDF mappings against `catalogue-links.json`, JSON-LD hygiene, and clean installable ZIP packaging.
- **Requires WordPress Staging**: PHP runtime execution (PHP is not installed in AI Studio), theme activation, explicit MU-plugin installation & hosting permissions check, Elementor Free visual import & Media Library swaps, Rank Math live JSON-LD output validation (Rich Results Test), and live SMTP email delivery across all 7 catalogues plus the Contact form.
