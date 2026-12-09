# Medexos 2.0.6 demo installer QA

Tested on disposable WordPress 6.9.4, PHP 8.3 and MariaDB 10.11 with Elementor Free 3.35.0. The 2.0.5 approved content and layouts were the base.

| Area | Result |
| --- | --- |
| WordPress ZIP upload | Uploaded and activated the theme, regular Core and Elementor through the dashboard. With Elementor inactive, Medexos Setup showed the missing dependency. |
| Dashboard import | Ran Import Demo on the disposable site. The completed install assigned Home, both menus and the shared header/footer. All 22 pages, nine reusable blocks and three shared layouts were available. Images rendered from the installed packages. |
| Interrupted run and repeat | Stopped after the first imported record, reloaded the screen and resumed. Repeated a completed run after changing a form label. The post IDs, menu items, settings and edited form label were preserved. |
| Rollback and existing-site update | Used dashboard rollback on the test import and confirmed the imported Contact route was removed. Reimported with the permalink fix and verified the route was restored. On a separate existing copy, tested updater dry run, default preservation, explicit replacement, unchanged contact page ID, and restoration of the original page and Elementor data. |
| Elementor editing | Saved a heading, button and image and checked the restored frontend. Saved header, footer and Quality changes and verified propagation across multiple pages. The edit links in Medexos Setup opened the assigned layouts. |
| Responsive | All 22 WordPress pages rendered meaningful Elementor content with their images. Home, Contact, Quality and a catalogue page passed desktop, tablet and mobile checks, including visible menu open and close on mobile. |
| Catalogue and enquiry forms | Local capture confirmed each catalogue link, the visitor and configured internal recipients, separate notifications, zero attachments, invalid input and simulated mail failure. General and catalogue-related quotation enquiries also passed. |
| Legacy conflict guard | Installed the regular Core with the old MU loader present, then tested with both legacy plugins active after moving the old MU files aside on the test copy. Regular Core stood down in both cases. The old plugins stayed active until deliberately deactivated for the migration test. |
| Packaging | Release, lint and package verification passed. The theme ZIP excludes the previous MU bundle and the installable Core ZIP uses a regular WordPress plugin header. |
| Live delivery | Real inbox delivery and SMTP were not tested. The disposable review site uses a local-only mail capture fixture to avoid sending messages externally. |

The authenticated WordPress dashboard remains separate from the public frontend. The review copy is open in shared Chromium on the Cloud desktop. This environment has no configured HTTP preview for the WordPress port.
