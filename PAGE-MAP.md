# Medexos Surgical — Page Map & Architecture

## Verified Business Identity (from Medexos Official PDFs & Client Brief)

- **Company**: Medexos Surgical Enterprises (Owner: **Muhammad Omer**)
- **Address**: Head Marala Road, Kotli Loharan, Sialkot – 51220, Pakistan
- **Telephone / WhatsApp**: `+92 329 6324928` (`tel:+923296324928`, `https://wa.me/923296324928`)
- **Email**: `info@medexossurgical.com`
- **Top Header Social Links (Exact Two)**:
  - Instagram: `https://www.instagram.com/medexossurgical/`
  - LinkedIn: `https://www.linkedin.com/company/medexos-surgical-enterprises/`
- **Header & Footer Navigation**: Retains all core site and catalogue pages in their appropriate menus while excluding all four buying guides from both header and footer navigation (buying guide pages and contextual internal links remain intact).

---

## 1. Core 11-Page Site Structure (DOPPKON `/en/` Aligned)

| Medexos Slug | Page Title | DOPPKON Reference | Elementor Free JSON | Status | Rank Math Schema Enrichment |
|---|---|---|---|---|---|
| `/` | Home | `/en/` | `home.json` | Publish | `Organization` (`sameAs`, Sialkot `PostalAddress`, phone/email) |
| `/who-we-are/` | About Medexos | `/en/who-we-are/` | `who-we-are.json` | Publish | `Organization` |
| `/for-professionals/` | For Professionals | `/en/for-professionals/` | `for-professionals.json` | Publish | `Organization` |
| `/for-b2b-sales/` | For B2B / Sales | `/en/for-b2b-sales/` | `for-b2b-sales.json` | Publish | `Organization` |
| `/b2b-partnerships/` | B2B Partnerships | `/en/b2b-2/` | `b2b-partnerships.json` | Publish | `Organization` |
| `/quality/` | Quality | `/en/quality/` | `quality.json` | Publish | `Organization` |
| `/portfolio/` | Product Portfolio / Catalogues | `/en/portfolio/` | `portfolio.json` | Publish | `CollectionPage` + `ItemList` (7 catalogues) |
| `/contact/` | Contact | `/en/contact/` | `contact.json` | Publish | `ContactPage` + `Organization` |
| `/legal-notice/` | Legal Notice | `/en/legal-notice/` | `legal-notice.json` | **Publish (Staging)** | Complete statutory entity/tax/jurisdiction fields before live launch |
| `/privacy-policy/` | Privacy Policy | `/en/privacy-policy/` | `privacy-policy.json` | **Publish (Staging)** | Complete hosting, SMTP, retention & cookie disclosures before live launch |
| `/terms-and-conditions/` | Terms and Conditions | `/en/gtc/` | `terms-and-conditions.json` | **Publish (Staging)** | Complete payment, Incoterms, warranty & governing law before live launch |

---

## 2. Seven Commercial Catalogue Pillar Pages

Each commercial catalogue page preserves the exact WordPress slug from `catalogue-links.json`, includes its own Elementor Free JSON template (`elementor-templates/<slug>.json`), renders verified PDF product groupings, a 4-step procurement checklist, the `[medexos_catalogue id="<slug>"]` Request Catalogue form, and a separate **Request Quote** button (`/contact/?enquiry=quote&catalogue=<slug>`).

| Slug | Elementor Free JSON | Cover Image | Approved Server-Side PDF URL (`catalogue-links.json`) | Rank Math Schema |
|---|---|---|---|---|
| `/orthopedic-spinal-instruments/` | `orthopedic-spinal-instruments.json` | `orthopedic-spinal-instruments.jpg` | `https://medexossurgical.com/wp-content/uploads/2026/11/Orthopedic-Spinal-Catalogue.pdf` | `ItemPage` + `DigitalDocument` |
| `/ophthalmic-instruments/` | `ophthalmic-instruments.json` | `ophthalmic-instruments.jpg` | `https://medexossurgical.com/wp-content/uploads/2026/11/Ophthalmic-Catalogue.pdf` | `ItemPage` + `DigitalDocument` |
| `/laryngoscopes/` | `laryngoscopes.json` | `laryngoscopes.jpg` | `https://medexossurgical.com/wp-content/uploads/2026/11/Laryngoscope-Catalogue.pdf` | `ItemPage` + `DigitalDocument` |
| `/liposuction-cannulas-accessories/` | `liposuction-cannulas-accessories.json` | `liposuction-cannulas-accessories.jpg` | `https://medexossurgical.com/wp-content/uploads/2026/11/Liposuction-Cannulas-Accessories-Catalogue.pdf` | `ItemPage` + `DigitalDocument` |
| `/plastic-surgery-instruments/` | `plastic-surgery-instruments.json` | `plastic-surgery-instruments.jpg` | `https://medexossurgical.com/wp-content/uploads/2026/11/Plastic-Surgery-Catalogue.pdf` | `ItemPage` + `DigitalDocument` |
| `/retractor-systems/` | `retractor-systems.json` | `retractor-systems.jpg` | `https://medexossurgical.com/wp-content/uploads/2026/11/Retractors-System-Catalogue.pdf` | `ItemPage` + `DigitalDocument` |
| `/veterinary-orthopedic-implants/` | `veterinary-orthopedic-implants.json` | `veterinary-orthopedic-implants.jpg` | `https://medexossurgical.com/wp-content/uploads/2026/11/Veterinary-Orthopedic-Implants.pdf` | `ItemPage` + `DigitalDocument` |

---

## 3. Four Preserved Supporting Buying Guides (from WordPress XML)

| Slug | Title | Role |
|---|---|---|
| `/surgical-instrument-buying-guide/` | Surgical Instrument Buying Guide | Supporting guide for general & specialty quoting |
| `/orthopedic-spinal-and-retractor-buying-guide/` | Orthopedic Spinal & Retractor Buying Guide | Supporting guide for Orthopedic Spinal & Retractor Systems |
| `/surgical-instrument-documentation-guide/` | Surgical Instrument Documentation Guide | Supporting guide for Quality & compliance requests |
| `/surgical-instrument-distributor-guide/` | Surgical Instrument Distributor Guide | Supporting guide for B2B / Distributor onboarding |

---

## 4. Open Client Review Items & Staging Placeholders (Complete Before Live Launch)

1. **Homepage Hero Asset (Confirmed & Applied)**: `medexos-surgical/assets/medexos-homepage-hero-clean.png` (1672×941 clean landscape studio & elevation drawing visual) is applied across `elementor-templates/home.json`, `medexos-surgical/front-page.php`, Theme Options, and the homepage preview.
2. **Contact Page Visual Assets (from `handoff/contact-assets/`)**:
   - **Owner Portrait (`muhammad-omer-portrait.png`)**: Applied to the Muhammad Omer introduction section (`1254×1254`), while the authentic Medexos `logo.png` remains a separate, undistorted Elementor-editable element.
   - **Facility Concept (`medexos-factory-concept.png`)**: Applied to the Contact facility section (`1672×941`) and clearly captioned as a conceptual architectural visual rather than an actual premises photo.
   - **Map Visual Placeholder (`medexos-map-placeholder.png`)**: Applied to the Contact map section (`1225×1284`) with an explicit unverified-pin notice and no directions link until verified coordinates / Google Maps URL are confirmed.
3. **Three Published Staging Legal Pages — Missing Details to Complete Before Live Launch**:
   - **Legal Notice**: Legal entity structure, official registration number, tax/NTN/VAT/export registration numbers, regulatory/chamber identifiers (if applicable), and governing law / dispute notice.
   - **Privacy Policy**: Live hosting provider and country/region, authenticated SMTP provider, data retention periods, applicable data protection law(s) and rights procedure, and final cookie/analytics/Google Fonts disclosure.
   - **Terms and Conditions**: Quotation validity, payment milestones/currencies, Incoterms & shipping risk transfer, incoming inspection/claims/returns window, warranty/reprocessing exclusions, liability limits, and governing law/jurisdiction.
4. **Quality Certifications**: Only material and specification facts verified directly in Medexos's own PDFs appear on `/quality/`. Add ISO 13485 / CE / registration numbers only after supplying verified certificate copies.
