# Medexos 2.0.4 content and staging notes

The release continues `repair/medexos-wordpress` from `053a94d4865252242cb599acd9845779fb9b6281`. The Cloud proxy denied access to GERATI, RUDIS CHHAUSER, DOPPKON and the live Medexos website. The content below uses the approved AI Studio release at `73404e6`, Medexos catalogue and guide data, the archived WordPress reference and the project handoffs. No information was taken from the inaccessible websites.

## Pages expanded

| Page | Topic and project reference |
| --- | --- |
| Home | Selecting a range and submitting a quote request, from the AI Studio catalogue navigation and enquiry flow |
| Who We Are | Sialkot enquiry desk and reviewing exact item specifications, from the approved About and Contact material |
| For Professionals | Building a procurement list and confirming compatibility, from the buying guides and catalogue checklists |
| For B2B Sales | Wholesale quote inputs and questions about packaging and private label, from the B2B page and enquiry flow |
| B2B Partnerships | Target markets, trial orders and repeat requirements, from the partnership page and distributor guide |
| Quality | Requesting documents by item and checking their scope, from the documentation guide and Quality handoff |
| Portfolio | Selecting the correct catalogue edition and keeping page references with item codes, from the catalogue index and buying guide |
| Contact | Routing catalogue, wholesale and partnership enquiries, from the Contact handoff and existing enquiry form |
| Orthopedic Spinal Instruments | Cutting geometry, footplates and ejector variants, from the orthopedic spinal catalogue |
| Ophthalmic Instruments | Tip geometry and instrument patterns, from the ophthalmic catalogue |
| Laryngoscopes | Blade and handle pairing and illumination configuration, from the laryngoscope catalogue |
| Liposuction Cannulas & Accessories | Shaft, port and hub details, from the cannula catalogue |
| Plastic Surgery Instruments | Working ends and quoting instruments line by line, from the plastic surgery catalogue |
| Retractor Systems | Frame, blade and accessory references, from the retractor catalogue and buying guide |
| Veterinary Orthopedic Implants | Plate and screw references and related documentation, from the veterinary catalogue |
| Surgical Instrument Buying Guide | Recording variants and unresolved questions, from the approved buying guide |
| Orthopedic Spinal and Retractor Buying Guide | Keeping individual and system references distinct, from the approved buying guide and the two related catalogues |
| Surgical Instrument Documentation Guide | Matching documents and revisions to individual products, from the approved documentation guide |
| Surgical Instrument Distributor Guide | Separating trial orders from forecasts, from the approved distributor guide |

The Legal Notice, Privacy Policy and Terms and Conditions retain their existing wording and incomplete legal information. Their headings and text now use separate Elementor Free widgets.

## Contact and Quality

The Contact page retains the approved split-card layout, separate Muhammad Omer portrait and Medexos logo, conceptual factory artwork, unverified map and Medexos enquiry form. The phone, email and office address now appear as separate editable icon rows. A confirmed premises photo and verified map coordinates remain outstanding.

The shared Quality layout retains six editable cards. CE, SIMAP and SCCI use the previously supplied or sourced artwork. ISO 9001, ISO 13485 and FDA / cGMP still use artwork placeholders. All six document images on the Quality page remain placeholders for actual Medexos documents. Verify permissions and product scope before publishing any marks or documents.

## Staging an existing site

Follow [the installation and rollback runbook](../RELEASE-SETUP.md). For a staging copy with editorial changes, run the updater with its defaults so populated page content, Elementor data, shared layouts and options are preserved. To apply the new material, open a clean staging import, then copy the desired new Elementor containers into the corresponding existing pages. Review the new content alongside existing edits before saving. You can also use the bundled page templates as a source for individual containers. Replace all matched layouts only when the staging copy has been backed up and the dry run and replacement have been reviewed.

## Validation

- Local WordPress 6.9.4, PHP 8.3, Elementor Free 3.35.0 and Rank Math Free 1.0.218. Both legacy Medexos plugins were installed and inactive.
- All 22 pages rendered meaningful Elementor content and loaded their images. The 19 expanded pages contained their new headings, and the Contact and Quality assets were verified. Browser checks covered Home, Contact, Quality and Laryngoscopes at desktop, tablet and mobile widths.
- In Elementor, individual heading, image and button edits survived saving and appeared on the public frontend. Edits to the assigned header, footer and Quality layouts propagated on multiple pages. The QA edits were restored.
- All seven catalogue forms passed local capture for the submitted recipient, exact mapped clickable PDF URL, zero attachments, separate notification, invalid input and simulated sending failure. The capture also confirmed that an arbitrary URL submitted with the form was ignored. Contact and quotation passed local success, invalid-input and failure checks.
- The updater dry run, explicit replacement, repeat and rollback ran on the disposable WordPress copy. Rollback removed the new Contact content, reapplying brought it back, and the page IDs and count were unchanged. Default repeat updated no populated content.
- PHP lint, the project lint and the release verifier passed. The standalone MU ZIP and the bundled MU copy match the source byte for byte.
- The local browser checks used the available fonts because external requests were blocked. Actual delivery to a test inbox and downloading the live PDFs remain unverified. The local mail capture did not send email.
