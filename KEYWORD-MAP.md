# Medexos Surgical — Commercial Keyword Map

## Research Scope & Metric Transparency

- **Data Sources**: Medexos Surgical Enterprises official catalogue PDFs (all 7 editions listed in `catalogue-links.json`), `medexos-wordpress-reference.xml`, and surgical instrument industry terminology review (`gerati.com`, `rudischhauser.com`).
- **Target Market**: Global English B2B surgical instrument buyers, medical distributors, hospital/clinic procurement teams, and veterinary orthopedic buyers.
- **Prepared Date**: 2026-11-30
- **Search Volume & Keyword Difficulty (KD)**: Marked **Unverified** below because no live paid keyword database (Ahrefs, Semrush, Google Keyword Planner) was connected in this workspace. Validate volumes and regional competition inside Google Search Console / Keyword Planner after indexing on staging/production.
- **Anti-Cannibalization Rule**: Each commercial catalogue page owns **one unique transactional primary focus keyword** targeting buyer/supplier intent (`supplier`, `wholesale`, `distributor`, `bulk`, `catalogue`, `quotation`). The four existing informational buying guides remain **supporting content** that internally links up to the commercial pillar pages.

---

## 1. Seven Commercial Catalogue Pillar Pages

| Slug | Primary Focus Keyword (Rank Math) | Intent | Related Transactional & Specification Terms | Search Volume / KD | Approved PDF Link |
|---|---|---|---|---|---|
| `/orthopedic-spinal-instruments/` | `orthopedic spinal instruments supplier` | Commercial / B2B | Kerrison bone punch wholesale, laminectomy punch supplier, spinal disc rongeur bulk order, cervical thin-footplate Kerrison catalogue, foramenotomy punch quotation | **Unverified** | `Orthopedic-Spinal-Catalogue.pdf` |
| `/ophthalmic-instruments/` | `titanium ophthalmic instruments wholesale` | Commercial / B2B | titanium ophthalmic forceps supplier, capsulorhexis forceps distributor, IOL forceps bulk order, Castroviejo needle holder titanium catalogue, micro ophthalmic instruments quotation | **Unverified** | `Ophthalmic-Catalogue.pdf` |
| `/laryngoscopes/` | `fiber optic laryngoscopes supplier` | Commercial / B2B | ISO 7376 laryngoscope wholesale, Macintosh Miller laryngoscope bulk order, McCoy Flexi-Tip laryngoscope distributor, AISI 304 laryngoscope sets catalogue, airway laryngoscope quotation | **Unverified** | `Laryngoscope-Catalogue.pdf` |
| `/liposuction-cannulas-accessories/` | `liposuction cannulas wholesale supplier` | Commercial / B2B | tumescent infiltration cannula supplier, Luer Lock liposuction cannula distributor, Stevens Cobra suction cannula bulk order, 60cc Smart Hub cannula catalogue, aesthetic surgery cannula quotation | **Unverified** | `Liposuction-Cannulas-Accessories-Catalogue.pdf` |
| `/plastic-surgery-instruments/` | `plastic surgery instruments supplier` | Commercial / B2B | Supercut TC dissecting scissors wholesale, rhinoplasty instruments distributor, Tungsten Carbide needle holders bulk order, blepharoplasty facelift instruments catalogue, reconstructive surgery quotation | **Unverified** | `Plastic-Surgery-Catalogue.pdf` |
| `/retractor-systems/` | `surgical retractor systems supplier` | Commercial / B2B | self-retaining retractor frames wholesale, modular surgical retractor blades distributor, ratcheted spreader retractor bulk order, replacement retractor clamps catalogue, theatre retractor quotation | **Unverified** | `Retractors-System-Catalogue.pdf` |
| `/veterinary-orthopedic-implants/` | `veterinary orthopedic implants wholesale` | Commercial / B2B | titanium TTA cages supplier, veterinary TTA plates distributor, veterinary bone plates bulk order, 3.0 mm cannulated 3.5 mm cortical vet screws catalogue, veterinary orthopedic quotation | **Unverified** | `Veterinary-Orthopedic-Implants.pdf` |

---

## 2. Core Commercial & Brand Pages

| Slug | Primary Focus Keyword (Rank Math) | Intent | Supporting Terms | Volume / KD |
|---|---|---|---|---|
| `/` (Home) | `surgical instruments supplier` | Commercial / Brand | surgical instruments manufacturer Sialkot, human and veterinary surgical instruments, surgical catalogues wholesale | **Unverified** |
| `/who-we-are/` | `Medexos Surgical Enterprises` | Brand / Trust | Sialkot surgical instrument manufacturer, Medexos Surgical Pakistan, surgical instrumentation partner | **Unverified** |
| `/for-professionals/` | `surgical instruments for professionals` | Commercial / Clinical | clinical surgical instrument catalogues, specialist surgical instruments human veterinary, request instrument specifications | **Unverified** |
| `/for-b2b-sales/` | `B2B surgical instruments wholesale` | Commercial / B2B | bulk surgical instruments supply, OEM surgical instruments enquiries, hospital tender instrument supplier | **Unverified** |
| `/b2b-partnerships/` | `surgical instrument distributor` | Commercial / Partner | surgical instrument distribution partnership, regional medical distributor supplier, wholesale surgical partner | **Unverified** |
| `/quality/` | `surgical instrument quality documentation` | Commercial Investigation | surgical instrument material specifications, item-level product documentation, compatibility confirmation | **Unverified** |
| `/portfolio/` | `surgical instrument catalogues` | Commercial / Hub | surgical instrument catalogue downloads, request surgical PDF catalogues, seven specialty instrument catalogues | **Unverified** |
| `/contact/` | `contact Medexos Surgical` | Transactional | request surgical instrument quotation, Medexos Sialkot contact, WhatsApp surgical enquiry | **Unverified** |

> **Draft Legal Pages**: `/legal-notice/`, `/privacy-policy/`, and `/terms-and-conditions/` remain **Draft** until legal review is completed and are excluded from commercial keyword targeting.

---

## 3. Four Supporting Informational Buying Guides (Preserved from XML)

These four guides are retained as **supporting content** (not competing commercial pillars) and pass internal links to the 7 catalogue pillar pages and B2B pages.

| Guide Slug | Supporting Focus Keyword | Intent | Primary Commercial Pages Supported | Volume / KD |
|---|---|---|---|---|
| `/surgical-instrument-buying-guide/` | `surgical instrument buying guide` | Informational / Pre-Quote | `/portfolio/`, `/plastic-surgery-instruments/`, `/ophthalmic-instruments/`, `/for-professionals/`, `/contact/` | **Unverified** |
| `/orthopedic-spinal-and-retractor-buying-guide/` | `spinal instruments procurement` | Informational / Pre-Quote | `/orthopedic-spinal-instruments/`, `/retractor-systems/`, `/portfolio/`, `/contact/` | **Unverified** |
| `/surgical-instrument-documentation-guide/` | `surgical instrument documentation` | Informational / Compliance | `/quality/`, `/veterinary-orthopedic-implants/`, `/ophthalmic-instruments/`, `/contact/` | **Unverified** |
| `/surgical-instrument-distributor-guide/` | `surgical instrument distributor guide` | Informational / B2B Prep | `/for-b2b-sales/`, `/b2b-partnerships/`, `/laryngoscopes/`, `/liposuction-cannulas-accessories/`, `/contact/` | **Unverified** |

---

## 4. Rank Math Free Implementation Notes

- **Single SEO Plugin**: Keep **Rank Math SEO (Free)** as the only active SEO plugin. The Medexos Core must-use plugin populates `rank_math_title`, `rank_math_description`, and `rank_math_focus_keyword` via **Tools -> Medexos Catalogue & SEO** and enriches Rank Math's built-in JSON-LD via `rank_math/json_ld` without printing duplicate `<script type="application/ld+json">` tags.
- **Zero Fabricated Schema**: No `AggregateRating`, `Review`, `Offer`/price, or unverified certification claims are emitted anywhere in JSON-LD or page copy.
