# Medexos 2.0.5 reference and catalogue checks

## Reference review

| Reference | What informed this release |
| --- | --- |
| [GERATI product range](https://www.gerati.com/products/laryngoscopes/) and [catalogue page](https://www.gerati.com/catalogue/) | Distinguishing complete sets, blades, handles and accessories. Medexos now calls out the patterns in its own laryngoscope PDF and makes the range-specific catalogue path clearer. |
| [GERATI manufacturing and company](https://www.gerati.com/about-us/), [quality](https://www.gerati.com/products/laryngoscopes/quality-compliance/) and [OEM enquiries](https://www.gerati.com/products/laryngoscopes/oem-private-label/) | Separating changes to an instrument from marking and packaging requests, and requesting documentation by model and destination. Medexos copy asks buyers to identify what they need and asks for feasibility confirmation. |
| [RUDIS CHHAUSER spine](https://rudischhauser.com/produkte/spine/instrumente/), [downloads](https://rudischhauser.com/downloads/) and [contact](https://rudischhauser.com/kontakt/) | Instrument families, finish and variant selection, document scope, and a clear enquiry route. The Medexos buying guides and Contact copy use these topics with the Medexos catalogue references and form flow. |
| [DOPPKON homepage](https://www.doppkon.de/), [Contact](https://www.doppkon.de/kontakt/) and [Quality](https://www.doppkon.de/qualitaet/) | Compared the two-panel homepage and contact layouts, pale background, photo placement and documentation hierarchy against the approved Medexos design. The existing Medexos colours, page layouts and supplied contact assets remain in use, alongside the six editable Quality cards and document placeholders. |

The revised procurement sections appear on Home, Who We Are, For Professionals, For B2B Sales, B2B Partnerships, Quality, Portfolio, Contact, all seven catalogue pages and all four buying guides. New internal links lead to the catalogue index, quote form and relevant buying or documentation guides. The headings, body text and links are separate Elementor Free widgets. The legal pages and shared layout data are unchanged from 2.0.4.

## Live PDF checks

All seven URLs returned HTTP 200 with `application/pdf`. Each response parsed as a PDF, and the downloaded content was checked against its intended form.

| Form | Approved PDF | Pages in PDF | Identifying content |
| --- | --- | ---: | --- |
| Orthopedic spinal instruments | [Orthopedic-Spinal-Catalogue.pdf](https://medexossurgical.com/wp-content/uploads/2026/11/Orthopedic-Spinal-Catalogue.pdf) | 13 | Kerrison bone punches, Clean Wave laminectomy punches and disc rongeurs |
| Ophthalmic instruments | [Ophthalmic-Catalogue.pdf](https://medexossurgical.com/wp-content/uploads/2026/11/Ophthalmic-Catalogue.pdf) | 62 | Titanium ophthalmic and microsurgical instruments |
| Laryngoscopes | [Laryngoscope-Catalogue.pdf](https://medexossurgical.com/wp-content/uploads/2026/11/Laryngoscope-Catalogue.pdf) | 14 | Macintosh, Miller, integrated Macintosh and McCoy Flexi-Tip entries |
| Liposuction cannulas and accessories | [Liposuction-Cannulas-Accessories-Catalogue.pdf](https://medexossurgical.com/wp-content/uploads/2026/11/Liposuction-Cannulas-Accessories-Catalogue.pdf) | 43 | MLC cannulas, handles and connector groups |
| Plastic surgery instruments | [Plastic-Surgery-Catalogue.pdf](https://medexossurgical.com/wp-content/uploads/2026/11/Plastic-Surgery-Catalogue.pdf) | 135 | Plastic surgery instruments, including nasal and flap retractors |
| Retractor systems | [Retractors-System-Catalogue.pdf](https://medexossurgical.com/wp-content/uploads/2026/11/Retractors-System-Catalogue.pdf) | 18 | Visually checked the image-based pages showing branded rib spreaders and aluminium and steel MSR variants |
| Veterinary orthopedic implants | [Veterinary-Orthopedic-Implants.pdf](https://medexossurgical.com/wp-content/uploads/2026/11/Veterinary-Orthopedic-Implants.pdf) | 18 | Veterinary implant catalogue with narrow and broad bone plates and screw entries |

The release corrects the liposuction label from 38 to 43 PDF pages and adds the verified 14-page label to laryngoscopes. The approved URLs and the single Medexos Core mail handler remain in place.

## Local release checks

- WordPress rendered all 22 pages with their images. The 19 revised pages contained the updated copy and links.
- Home, Contact, Quality and Laryngoscopes passed desktop, tablet and mobile checks. The menu opened and closed at mobile width.
- The existing staging updater dry run preserved populated content by default. An explicit replacement installed the revised content on the disposable WordPress copy.
- All seven forms passed local capture for the supplied recipient, exact clickable PDF URL, zero attachments, a separate internal notification, invalid input and simulated send failure. The contact and quotation form checks also passed.
- The build and lint checks passed, including equality of the packaged and bundled MU plugin. Actual delivery to a real test inbox was outside the local capture test.
