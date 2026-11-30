# Medexos Surgical — Integrated WordPress Release & Staging Setup Guide

> **Release Version**: `2.0.1` · **Theme & Core Author**: Ali Zar · **Target**: WordPress Staging (do not deploy straight to live without completing the staging checklist and pending legal/asset items below).

---

## Release Deliverables

| Deliverable | Path | Purpose |
|---|---|---|
| Installable WordPress Theme ZIP | `dist/medexos-surgical.zip` | Medexos Surgical v2.0.1 theme with Appearance → Medexos Theme Options, Header/Footer Layout Manager, Footer Columns 1–4 + Catalogue Sidebar widgets, buying guides excluded from header/footer menus, bundled MU-plugin setup action, `medexos-homepage-hero-clean.png`, and Contact page staging visuals. |
| Standalone Medexos Core MU-Plugin ZIP | `dist/medexos-mu-plugins.zip` | Must-use loader (`medexos-mu-loader.php`) + `medexos-core/`: 10 custom Elementor Free widgets (including DOPPKON-aligned Contact hero card, Muhammad Omer portrait/intro with separate Medexos logo, and visual placeholder map/address layouts), Shared Layouts CPT, server-side 7-catalogue PDF delivery, Rank Math Free integration, and repeatable Existing-Site Updater. |
| WordPress Pages Import (WXR 1.2) | `dist/medexos-pages-import.xml` | Primary import containing all **22 published staging pages** (including published Legal Notice, Privacy Policy, and Terms & Conditions with explicit missing-detail notes), **9 Reusable Blocks**, and **2 Shared Layouts**, built with Medexos Elementor widgets + Rank Math metadata. |
| Theme Options JSON (Standalone) | `dist/medexos-theme-options.json` | Validated Theme Options payload for Appearance → Medexos Theme Options → Export / Import JSON (kept separate from Pages XML). |
| Reusable Blocks Bundle | `reusable-blocks/*.json` & `dist/medexos-reusable-blocks.zip` | 9 ready-to-insert editable block copies (`hero`, `about`, `for-professionals`, `b2b`, `catalogue-grid`, `catalogue-request`, `contact`, `header`, `footer`). |
| Canonical Catalogue URL Map | `dist/catalogue-links.json` | Exact 7-slug-to-approved-PDF URL mapping used server-side by email delivery. |
| Commercial Keyword Map | `KEYWORD-MAP.md` | One primary commercial keyword per catalogue/commercial page, supporting variants, and transparent `Unverified` volume/KD notes. |
| Page Inventory & Pending Items | `PAGE-MAP.md` | Full 22-page route map, Contact visual placeholder list, and legal details required before live launch. |

---

## Path A — Fresh WordPress Staging Installation

1. **Install Prerequisites**: Activate **Elementor (Free)** and **Rank Math SEO (Free)** (keep Rank Math Free as the sole SEO plugin).
2. **Install the Theme**: Go to **Appearance → Themes → Add New → Upload Theme**, upload `dist/medexos-surgical.zip`, and click **Activate**.
3. **Install Medexos Core (MU-Plugin)**:
   - *Option 1 (Admin UI if host allows file writes)*: Open **Appearance → Medexos MU Setup**, review the filesystem permission table, and click **Install Medexos MU-Plugin Now**.
   - *Option 2 (Manual / Managed Hosting)*: Upload and extract `dist/medexos-mu-plugins.zip` directly into `wp-content/mu-plugins/` so `wp-content/mu-plugins/medexos-mu-loader.php` and `wp-content/mu-plugins/medexos-core/` sit at the root of `mu-plugins/`. Confirm it appears under **Plugins → Must-Use**.
4. **Import All 22 Pages, 9 Reusable Blocks & 2 Shared Layouts**:
   - Go to **Tools → Import → WordPress → Run Importer** and upload `dist/medexos-pages-import.xml`.
   - Assign author, check **Download and import file attachments** if prompted, and complete import.
   - Open **Elementor → Tools → Regenerate CSS & Data** and click **Regenerate Files & Data**.
5. **Finalize Site Settings**:
   - **Settings → Reading**: Set **Your homepage displays** to **A static page** → Homepage: **Home**.
   - **Settings → Permalinks**: Set to **Post name** (`/%postname%/`) and save.
   - **Appearance → Medexos Theme Options**: Review Branding, Header, Contact/WhatsApp, Homepage Hero (`medexos-homepage-hero-clean.png` is pre-set), Footer, and Header & Footer Layouts (or import `dist/medexos-theme-options.json` via the Export / Import JSON tab).
   - **Appearance → Menus**: Optionally create a custom menu and assign it to **Primary navigation (Desktop)** (or leave unassigned to use the built-in Medexos dropdown menu).
   - **Appearance → Widgets**: Optionally populate **Footer Columns 1–4** and **Catalogue Sidebar** using the four native Medexos widgets (empty areas stay hidden automatically).

---

## Path B — Updating an Existing Medexos Site (Zero Duplicates)

1. **Back Up First**: Take a full database + `wp-content/` snapshot via your hosting panel or backup plugin before touching staging.
2. **Upgrade Theme & Medexos Core**:
   - Upload `dist/medexos-surgical.zip` under **Appearance → Themes → Add New → Upload Theme** (replace current with uploaded). Existing `medexos_theme_options` and Customizer `medexos_whatsapp_number` settings are preserved and migrated non-destructively.
   - Install/update `medexos-mu-plugins.zip` into `wp-content/mu-plugins/` (or use **Appearance → Medexos MU Setup**).
   - Deactivate any legacy standalone `medexos-catalogue-requests` or `medexos-seo` plugins once Medexos Core MU is active.
3. **Run the Repeatable Release Updater**:
   - Open **Tools → Medexos Release Updater** (or run `wp medexos update-site --dry-run --publish-legal` via WP-CLI).
   - Keep **Publish Legal Notice, Privacy Policy, and Terms and Conditions on staging if currently Draft** checked for this staging release (all other existing page statuses remain preserved).
   - Click **1. Preview Changes (Dry Run)** to inspect every slug match (`update_in_place` / `update_and_publish` vs. `create`) and confirm existing page IDs and URLs will be preserved.
   - Leave **Overwrite existing Rank Math SEO fields** unchecked to preserve administrator overrides.
   - Click **2. Apply In-Place Update Now**. The updater automatically saves a pre-update backup snapshot before modifying any page, resolves target-site media references without assuming source-site IDs, updates matched pages/blocks/layouts in place, and clears Elementor CSS cache.
   - **Idempotency**: Running the updater a second time updates in place with **zero duplicate pages, blocks, layouts, or media**.
4. **Rollback Procedure**:
   - For immediate page/meta rollback, click **Restore Pre-Update Snapshot (Rollback)** on **Tools → Medexos Release Updater** (or run `wp medexos update-site --rollback`).
   - For full site rollback, restore the hosting database + `wp-content/` backup taken in Step 1.

---

## Reusable Blocks vs. Shared Layouts

- **Reusable Blocks** (`Templates → Saved Templates` & `reusable-blocks/*.json`): Inserted into pages as **independent editable copies**. Editing a copy on one page does not alter other pages.
- **Shared Layouts** (`Medexos Layouts` CPT, assigned in **Appearance → Medexos Theme Options → Header & Footer Layouts**): Single source of truth for Global Header, Global Footer, and optional Home / Catalogue overrides. Editing a Shared Layout updates every assigned location automatically while enforcing strictly one header and one footer per page.

---

## WordPress Mail & SMTP Configuration (Catalogue Delivery)

1. Install an authenticated SMTP plugin (such as **WP Mail SMTP** or **FluentSMTP**) configured for `info@medexossurgical.com` with valid SPF, DKIM, and DMARC records on `medexossurgical.com`.
2. Open **Tools → Medexos Catalogue & SEO**:
   - Confirm the **Enquiry Recipient Email** (`info@medexossurgical.com`).
   - Verify all 7 server-side approved PDF URLs (read strictly on the server from the validated catalogue slug—visitor form input can never specify or override a PDF URL).
   - Run **3. Staging SMTP Delivery Test** and verify inbox delivery.
3. Built-in safeguards on catalogue and contact forms: WordPress nonce verification, hidden honeypot trap, HMAC-signed minimum submission elapsed check, IP-scoped transient rate limiting (60s), header-injection CR/LF stripping, and clear user-facing error / rate-limit / mail-failure notices.

---

## Staging Acceptance Checklist

- [ ] Install `dist/medexos-surgical.zip` and `dist/medexos-mu-plugins.zip` on staging; confirm `Author: Ali Zar` and zero fatal errors with Elementor both active and temporarily deactivated.
- [ ] Import `dist/medexos-pages-import.xml` (fresh site) or run **Tools → Medexos Release Updater** twice (existing site) and verify zero duplicate pages, blocks, or media.
- [ ] Open Home, Contact, Portfolio, and a Catalogue page in **Elementor Free** and confirm all **Medexos Surgical** custom widgets load cleanly with no missing widgets.
- [ ] Change a setting in **Appearance → Medexos Theme Options** (e.g., WhatsApp label or phone) and confirm global propagation across header, footer, and widgets; test JSON export/import round-trip.
- [ ] Test Shared Header / Footer assignment and verify strictly one header and one footer render on Home, Portfolio, and Catalogue pages.
- [ ] Inspect `<script type="application/ld+json">` and meta tags with **Rank Math Free** active; confirm no duplicate JSON-LD and no fabricated offers/ratings/certifications.
- [ ] Submit all 7 commercial catalogue request forms on staging and verify each requester receives the exact matching PDF URL from `dist/catalogue-links.json` and `info@medexossurgical.com` receives the separate enquiry alert.
