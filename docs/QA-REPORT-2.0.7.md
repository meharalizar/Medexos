# Medexos 2.0.7 catalogue viewer release

## PDF provenance

There were no PDF copies in the Git checkout or handoff ZIPs at the start of this task. The seven original PDFs are from the approved Medexos URLs recorded in [the 2.0.5 verification report](CONTENT-AND-QA-2.0.5.md). The environment retained those downloads from the earlier successful review. Each retained PDF parsed successfully and matched the previously inspected catalogue. All seven live source URLs returned HTTP 404 on recheck. The release includes the original verified downloads.

| Catalogue | Packaged file | PDF pages |
| --- | --- | ---: |
| Orthopedic Spinal Instruments | Orthopedic-Spinal-Catalogue.pdf | 13 |
| Ophthalmic Instruments | Ophthalmic-Catalogue.pdf | 62 |
| Laryngoscopes | Laryngoscope-Catalogue.pdf | 14 |
| Liposuction Cannulas & Accessories | Liposuction-Cannulas-Accessories-Catalogue.pdf | 43 |
| Plastic Surgery Instruments | Plastic-Surgery-Catalogue.pdf | 135 |
| Retractor Systems | Retractors-System-Catalogue.pdf | 18 |
| Veterinary Orthopedic Implants | Veterinary-Orthopedic-Implants.pdf | 18 |

The importer resolves the catalogues from the installed plugin files. The importer creates no PDF attachments or Media Library duplicates. The admin PDF overrides take precedence and are never changed by an import. Visitor emails link to the corresponding published viewer, and the internal desk receives a separate notification. The viewer and PDF links are public and shareable.

The inline viewer uses the pinned browser build of Mozilla PDF.js 6.5.438 from the official [pdfjs-dist package](https://www.npmjs.com/package/pdfjs-dist/v/6.5.438). Distribution licenses are included alongside the vendor files.

## WordPress checks

- Installed the final theme and regular Core ZIPs through the WordPress dashboard, activated Elementor Free and ran Import Demo. All 29 demo pages were published. A repeat preserved posts, settings, menus and the attachment count. The viewer pages were absent from the main menu.
- Upgraded a separate 2.0.6 WordPress copy and ran the default dashboard import. Verified preservation of the existing request page ID, URL, Elementor data, menu locations and menu item counts. An existing PDF selection survived import, and a distinct override URL was used by its viewer. The completed run was a no-op on repeat.
- Tested all seven viewers at desktop and mobile Chromium viewport sizes. Each rendered its first PDF page on canvas. The fallback URL returned HTTP 200 and byte-for-byte matched the corresponding packaged PDF. Previous and Next were exercised on the laryngoscopes viewer at both widths.
- All seven request forms passed with local mail capture for the visitor address, exact viewer link, zero attachments, separate Medexos notification, invalid input and simulated failure. The edited email link label appeared in the captures. Arbitrary submitted URL or recipient values were ignored. Contact and quotation regression checks also passed.
- Project lint and package verification passed. Real SMTP and native mobile browsers were outside this local QA run.
