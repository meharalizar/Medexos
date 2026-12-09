# Medexos Surgical 2.0.10 staging setup

The two installable packages are [Medexos Surgical](dist/medexos-surgical.zip) and [Medexos Core](dist/medexos-core.zip). Core is a regular WordPress plugin. Elementor Free is required for the editable demo. Rank Math Free is optional and activates the SEO integration.

## Fresh WordPress site

1. In **Appearance → Themes → Add New → Upload Theme**, upload `medexos-surgical.zip` and activate it.
2. In **Plugins → Add New → Upload Plugin**, upload `medexos-core.zip` and activate it. Install and activate **Elementor Website Builder (Free)**.
3. Open **Appearance → Medexos Setup**. Review the preview and choose **Dry run** to see the page and layout plan.
4. Click **Import Demo** and keep the screen open until it finishes. If the page closes or a request fails, return to Medexos Setup and click **Resume import**. The importer saves its progress after each record and resumes using the original replacement choice.
5. Use **View website** to check the demo. Setup installs 29 pages, nine reusable blocks, three shared layouts, primary and footer menus, a static homepage and the privacy page on a fresh WordPress installation. Forms and media references come from the packaged demo. Images are served from the installed theme and plugin, so installation creates no extra Media Library attachments.
6. Set up transactional SMTP and test receipt before using public forms. Review the legal text and replace the document placeholders before any live launch.

The regular Core ZIP contains all seven PDFs and the PDF.js viewer. Allow at least 32 MiB per uploaded file and a larger POST limit, with a writable WordPress upload and install directory. The shared host must serve static PDF, JavaScript module (.mjs) and WASM assets from the plugin directory. If WordPress displays an upload-size or file permission error, use your hosting panel or hosting support to adjust the limit or permissions.

## Existing site and legacy plugin migration

1. Make a full database and files backup on staging. Keep copies of the installed theme and old plugin files.
2. Use the same dashboard upload screens to upload the 2.0.10 theme and regular Core ZIPs. Confirm WordPress’s replacement prompt for each installed package and verify both remain active. Keep Elementor Free active. Have the host remove the old Medexos MU loader from the must-use plugin directory after taking the backup. Deactivate the legacy Medexos Catalogue Requests and Medexos SEO under **Plugins**, if present. Install or activate the regular Core ZIP. Core displays a notice and leaves conflicting plugins in place until an administrator resolves the conflict.
3. Run **Appearance → Medexos Setup → Dry run** with replacement unchecked. The importer keeps populated pages, Elementor data, shared layouts, menus, homepage settings, recipient settings, and editorial changes by default. It creates missing demo records. The default also keeps already-imported form widget settings. Existing site menu assignments and theme options stay under administrator control.
4. To bring selected changes into an edited site, import into a separate staging copy and copy the desired Elementor containers into the existing pages. To replace the matching editorial layouts in bulk, use a backed-up staging copy, select **Replace content and Elementor layouts of matching records in place**, run the dry run, then explicitly confirm the import. Matching posts retain their IDs, slugs, and existing publication status. Review all content before publication.
5. **Tools → Medexos Release Updater** remains available for page and layout updates with its own dry run and rollback. It does not assign site menus or homepage settings.

### Upgrading an imported 2.0.9 site

Installing 2.0.10 updates the theme styles and plugin code. The default import preserves the Elementor content already saved in WordPress. To apply the restored demo layouts to populated pages and shared layouts, import into a separate staging copy and copy the sections you need. The **Replace content and Elementor layouts of matching records in place** option replaces existing Elementor edits on matching pages and shared layouts while retaining their IDs and slugs. Back up first and use **Roll back demo** to recover the previous saved records if you need to undo that import.

## Header and footer editing

- Open **Appearance → Medexos Setup → Edit Header / Edit Footer** for the published layouts assigned globally. **Edit Quality Layout** opens the shared Quality cards. The layout selectors and optional Home and catalogue overrides are under **Appearance → Medexos Theme Options → Header & Footer Layouts**.
- In Elementor, the header widget controls the navigation selection, top bar, social icons, catalogue and WhatsApp buttons, sticky behavior, background colours, plus responsive logo width, bar padding and menu typography. Theme Options controls the actual logo files, global palette, global fonts, contact values and button details. Widget settings override the corresponding Theme Options toggles on an assigned layout.
- Use **Appearance → Menus** to edit the primary and footer links, and optionally assign a separate mobile menu. Use **Appearance → Widgets** for custom footer columns. The Elementor footer widget controls default column count, summary, copyright, contact visibility, background, responsive column spacing and link typography.
- The shared layouts are editable Elementor Free containers with Medexos header/footer widgets. Their internal navigation and footer markup remains widget-driven. Arbitrary drag-and-drop editing of individual header rows, per-breakpoint element reordering, and the Flatsome UX Builder are outside this release.

## Quality artwork

Open **Appearance → Medexos Setup → Edit Quality Layout**. Each card has its own Elementor Image widget. Select it, choose a file from Media Library and update the page. On an existing site, the default import keeps your assigned layout and its images. Copy the revised image widgets from a fresh staging import or replace them directly in the assigned layout.

The release uses the supplied CE artwork and sourced SIMAP and SCCI graphics. ISO 9001, ISO 13485 and FDA / cGMP use editorial illustrations.

The supplied ISO 9001 and ISO 13485 graphics use ISO organization branding and do not name an issuing certification body. The project handoff calls for the certification body's permitted artwork. The supplied FDA/cGMP artwork says “Crafted in our FDA Registered Facility.” The project documentation does not verify that claim for a named Medexos facility. The imported layout therefore retains the editorial illustrations for all three cards. To replace them, use the assigned layout once you have the current certificates and mark-use terms, or verifiable facility registration details and wording suitable for the documented status.

## Forms and mail

Contact and quotation share the editable **Medexos Enquiry & Quotation Form** widget. Catalogue request pages contain the **Medexos Request Catalogue Form** widget with the correct range selected. The importer creates a separate published viewer page for each range. On existing sites, run the default import after the upgrade to add any missing viewer pages before visitors request catalogues. Viewer pages are excluded from the demo menus. The enquiry recipient is configurable in **Tools → Medexos Catalogue & SEO**. Enter an authorized address and save. The same screen lets administrators edit the visitor email subject prefix, introduction, link label and individual PDF URL overrides. Blank overrides use the packaged files. A cross-origin override that does not permit inline access can still be opened using the viewer’s fallback link. Edit the form heading, introduction and submit label or the viewer height and PDF link label in Elementor. SMTP credentials belong in the host's secure SMTP plugin settings.

Use an authenticated WordPress mail transport and an authorized From address. Submit a staging test for each catalogue and verify that the visitor receives the approved clickable viewer-page link with zero attachments and that Medexos receives the separate notification. Test both general and catalogue-related quotation enquiries and check the relevant inboxes. Local mail capture checks message construction and WordPress-level failure handling.

Viewer pages and their PDFs have public, shareable URLs. The request form emails the viewer address, and it does not grant or restrict access.

## Rollback

Use **Appearance → Medexos Setup → Roll back demo** to restore the most recent demo run's saved pages and settings and move newly created demo pages to Trash. It removes the menus created for that run. Back up later edits before rolling back. For changes made through **Tools → Medexos Release Updater**, use that screen's snapshot rollback instead. Restore the full hosting snapshot when reverting files or changes outside the recorded demo run.
