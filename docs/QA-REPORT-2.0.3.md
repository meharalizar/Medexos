# Medexos 2.0.3 staging QA

The repair is based on `qa/v2.0.2-restore-design-and-logo-strip` at `5907f77`. The visual comparison used the checked-out AI Studio baseline at `73404e6`, the v2.0.1 release packages at `2f14161`, and the project handoffs from November 30 and December 3. The cloud proxy denied direct access to the Doppkon site.

## Confirmed causes and repairs

- With the v2.0.1 theme and Elementor, an unreadable MU directory left the imported home page's Elementor containers empty. WordPress also placed its starter Archives and Categories widgets into the footer. Making the old MU directory readable exposed the duplicate `Medexos_Widget_Contact_Details` class fatal. The repair retains the QA branch's class rename and starter-widget filtering. It also checks for actual Elementor content before selecting the builder homepage.
- The QA release stored much of the site as page-sized or section-sized custom widgets. The new import, updater manifest, page templates and reusable blocks use native Elementor Free containers, Heading, Text Editor, Image and Button widgets for editorial content. The catalogue request widget, contact form shortcode widget, and shared navigation and footer still use Medexos Core for dynamic behavior. Earlier Medexos widgets are retained for existing pages.
- The editable Quality template and the theme's site-wide Quality strip were separate. The import and updater now create a published shared Quality layout used by the theme. The theme keeps a built-in Quality strip for use before the layout is installed or while Elementor is inactive.
- The catalogue mail handler required a DNS-dependent URL check before it would send the server-approved link. With WordPress unable to resolve the PDF host, it reported a mail error before attempting delivery. The trusted map works without an outbound lookup. Administrator URL overrides still require a syntactically valid HTTP(S) URL.
- The updater used to replace all matched editorial content on its default path and took its backup after writing. It now preserves populated pages, blocks, and layouts by default, records existing post state before editing, and tracks new posts for rollback. A full template replacement is an explicit staging choice.

## Verification

| Check | Result |
| --- | --- |
| v2.0.1 upgrade, fresh WXR import, theme and MU activation | Passed on WordPress 6.9.4, PHP 8.3 and MariaDB 10.11 with Elementor Free 3.35.0. Both legacy Medexos plugins were inactive. |
| Every page | All 22 routes returned 200, rendered meaningful Elementor content, and loaded the images on the local WordPress install. |
| Elementor save and frontend | Saved independent edits to a homepage heading, image and button, checked the frontend in a separate browser session, and restored the originals. |
| Shared layouts | Assigned the header and footer globally. Saved changes to the header, footer, and Quality cards in Elementor and verified each on multiple routes, then restored the originals. |
| Responsive navigation | Checked Home, Contact, Quality and Laryngoscopes at 1440, 768 and 390 px. Verified no horizontal overflow, mobile menu toggle and Escape dismissal. |
| Catalogue, contact and quotation | All seven approved mappings, separate Medexos notifications, contact and quotation passed success, invalid-input and simulated failure checks using local WordPress mail capture. An extra submitted PDF URL was ignored. |
| Rank Math | With Rank Math Free 1.0.218, verified descriptions and one enriched JSON-LD graph on Home, Contact, Portfolio and Laryngoscopes. The GitHub development snapshot reported missing classes after registration and was replaced for QA. Elementor reported upstream notices when its remote API could not be reached. |
| Existing-site updater | Tested dry run, explicit replacement, repeat and rollback on a local v2.0.1 site. Upgraded pages retained their IDs. The default repeat preserved populated content and settings. |
| Release verification | PHP lint, `npm run lint`, and `npm run build` passed. Both packaged MU copies match the source byte for byte. |
| Live SMTP, test inboxes and public PDFs | Unverified. No authorized staging mail configuration or inbox was provided, and the cloud proxy denied access to the PDF host. |

## Quality artwork and documents

The six shared cards use the supplied European Commission CE PNG and the sourced SIMAP and SCCI artwork already in the QA branch. ISO 9001, ISO 13485 and FDA / cGMP use neutral logo placeholders. The six document images on the Quality page are placeholders for ISO 9001, ISO 13485, applicable CE declarations, SIMAP membership, SCCI membership and FDA / cGMP supporting documentation. Confirm artwork usage and applicable product scope before publishing. The contact facility visual remains conceptual and the map has no verified directions.

Use [the staging runbook](../RELEASE-SETUP.md) for installation, editorial migration, authenticated mail testing and rollback.
