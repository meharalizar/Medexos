/**
 * Canonical Medexos Surgical business profile, 7 commercial catalogues
 * (matching catalogue-links.json & mu-plugins/medexos-core/catalogue-data.php),
 * and 4 preserved supporting buying guides.
 */

export const BUSINESS = {
	name: 'Medexos Surgical Enterprises',
	shortName: 'Medexos Surgical',
	siteUrl: 'https://medexossurgical.com',
	email: 'info@medexossurgical.com',
	phone: '+92 329 6324928',
	phoneHref: 'tel:+923296324928',
	whatsappNumber: '923296324928',
	whatsappUrl: 'https://wa.me/923296324928',
	addressLine: 'Head Marala Road, Kotli Loharan',
	city: 'Sialkot',
	postalCode: '51220',
	country: 'Pakistan',
	fullAddress: 'Head Marala Road, Kotli Loharan, Sialkot – 51220, Pakistan',
	mapsSearchUrl:
		'https://www.google.com/maps/search/?api=1&query=Head+Marala+Road+Kotli+Loharan+Sialkot+51220+Pakistan',
	social: {
		instagram: 'https://www.instagram.com/medexossurgical/',
		linkedin: 'https://www.linkedin.com/company/medexos-surgical-enterprises/',
	},
};

export const CATALOGUES = [
	{
		slug: 'orthopedic-spinal-instruments',
		title: 'Orthopedic Spinal Instruments',
		shortTitle: 'Orthopedic Spinal',
		templateFile: 'orthopedic-spinal-instruments.json',
		pdfFile: 'Orthopedic-Spinal-Catalogue.pdf',
		pdfUrl: 'https://medexossurgical.com/wp-content/uploads/2026/11/Orthopedic-Spinal-Catalogue.pdf',
		coverFile: 'orthopedic-spinal-instruments.jpg',
		editionMeta: '13-page edition',
		codeSeries: 'MRP / MRQ / MRE / MRG / 3003',
		focusKeyword: 'orthopedic spinal instruments supplier',
		seoTitle: 'Orthopedic Spinal Instruments Supplier & Catalogue | Medexos',
		seoDescription:
			'Request the Medexos orthopedic spinal instruments catalogue. Wholesale Kerrison rongeurs, laminectomy punches, and disc rongeurs for surgical distributors.',
		summary:
			'Kerrison bone punches, cervical laminectomy punches, 130° curved foramenotomy punches, and Ferris-Smith spinal disc rongeurs across 18 cm, 20 cm, and 23 cm shafts.',
		commercialIntro:
			'Medexos Surgical Enterprises supplies orthopedic and neuro-spinal bone punches engineered for consistent bite geometry, clean bone resection, and repeat theatre use. Distributors, hospital purchasing teams, and spine specialists can inspect the complete 13-page catalogue covering standard and thin-footplate Kerrison rongeurs, Clean Wave ejector punches, and intervertebral disc rongeurs before submitting bulk or OEM quotation requests.',
		groups: [
			{
				code: 'MRP / MRQ Series',
				title: '40° & 90° Upward-Cutting Kerrison Bone Punches',
				detail:
					'Available in 1.0 mm to 6.0 mm bite widths across 18 cm, 20 cm, and 23 cm working shafts, with standard or thin footplate profiles and hardcoated finishes.',
			},
			{
				code: 'MRQ / MRE Series',
				title: '40° & 90° Downward-Cutting Laminectomy Punches',
				detail:
					'Configured for posterior spinal decompression with balanced spring tension, ergonomic grip alignment, and clear reference coding for reorder accuracy.',
			},
			{
				code: 'MRE / MRG Series',
				title: 'Cervical Thin-Footplate & Clean Wave Ejector Punches',
				detail:
					'Thin cervical footplates and 9 mm jaw-opening bone-ejector designs plus Clean Wave laminectomy punches built to keep the working shaft clear during procedures.',
			},
			{
				code: '3003 / Ferris-Smith Series',
				title: '130° Curved Foramenotomy Punches & Spinal Disc Rongeurs',
				detail:
					'130° curved shaft foramenotomy punches with 40° jaws alongside Ferris-Smith Kerrison and intervertebral disc rongeurs for lumbar and cervical access.',
			},
		],
		checklist: [
			{
				step: '01',
				title: 'Confirm cutting angle',
				detail: 'Specify 40° or 90° jaw orientation and upward-cutting vs. downward-cutting action.',
			},
			{
				step: '02',
				title: 'Select bite & shaft length',
				detail: 'Record exact bite width (1.0 mm–6.0 mm) and working length (18 cm, 20 cm, or 23 cm).',
			},
			{
				step: '03',
				title: 'Specify footplate & finish',
				detail: 'Note standard vs. thin cervical footplate, bone ejector, and standard vs. hardcoated finish.',
			},
			{
				step: '04',
				title: 'Request wholesale quote',
				detail: 'Send itemized reference codes and quantities to receive written distributor pricing.',
			},
		],
		relatedGuides: ['orthopedic-spinal-and-retractor-buying-guide', 'surgical-instrument-buying-guide'],
		relatedCatalogues: ['retractor-systems', 'veterinary-orthopedic-implants'],
	},
	{
		slug: 'ophthalmic-instruments',
		title: 'Ophthalmic Instruments',
		shortTitle: 'Ophthalmic',
		templateFile: 'ophthalmic-instruments.json',
		pdfFile: 'Ophthalmic-Catalogue.pdf',
		pdfUrl: 'https://medexossurgical.com/wp-content/uploads/2026/11/Ophthalmic-Catalogue.pdf',
		coverFile: 'ophthalmic-instruments.jpg',
		editionMeta: '62-page edition',
		codeSeries: 'MTA / MTB / MTC / MTD / MTP / MTN',
		focusKeyword: 'titanium ophthalmic instruments wholesale',
		seoTitle: 'Titanium Ophthalmic Instruments Wholesale & Catalogue | Medexos',
		seoDescription:
			'Request the 62-page Medexos titanium ophthalmic instruments catalogue. Wholesale micro forceps, capsulorhexis, IOL forceps, and needle holders.',
		summary:
			'Titanium micro-ophthalmic tying and toothed forceps, corneal suturing and capsulorhexis forceps, IOL forceps, prechoppers, Castroviejo and Barraquer needle holders, and conjunctiva scissors.',
		commercialIntro:
			'Our 62-page Ophthalmic Instruments catalogue focuses on lightweight titanium microsurgery instruments manufactured for delicate anterior and posterior segment handling. Eye clinics, surgical distributors, and wholesale buyers can review exact tip dimensions (0.10 mm to 0.40 mm), suture platform specs (10/0–11/0), and locking configurations across MTA through MTN product families.',
		groups: [
			{
				code: 'MTA / MTB Series',
				title: 'Titanium Tying & Toothed Micro Forceps',
				detail:
					'Girard, Harms-Colibri, and straight/curved tying forceps with 0.10 mm–0.40 mm teeth and precision tying platforms engineered for 10/0 and 11/0 micro-sutures.',
			},
			{
				code: 'MTC / MTD Series',
				title: 'Corneal, Pierse Notched & Capsulorhexis Forceps',
				detail:
					'Polack and Pierse corneal forceps plus straight and curved capsulorhexis forceps across 85 mm–115 mm shafts for controlled continuous curvilinear capsulorhexis.',
			},
			{
				code: 'MTP Series',
				title: 'IOL Forceps, Prechoppers & Oculoplastic Forceps',
				detail:
					'Titanium IOL folding/insertion forceps (with or without lock), Akahoshi and nucleus prechoppers, Fechtner conjunctiva, chalazion, and jewelers forceps.',
			},
			{
				code: 'MTN Series',
				title: 'Titanium Micro Needle Holders & Conjunctiva Scissors',
				detail:
					'Castroviejo, Barraquer, Troutman, and Azar titanium needle holders (straight or curved, with or without catch) paired with titanium conjunctiva scissors.',
			},
		],
		checklist: [
			{
				step: '01',
				title: 'Record titanium code prefix',
				detail: 'Reference exact MTA, MTB, MTC, MTD, MTP, or MTN item codes from the 62-page catalogue.',
			},
			{
				step: '02',
				title: 'Verify tip & tooth size',
				detail: 'Confirm tip dimensions (0.10 mm, 0.12 mm, 0.25 mm, 0.30 mm, or 0.40 mm) and shaft geometry.',
			},
			{
				step: '03',
				title: 'Confirm lock mechanism',
				detail: 'State whether needle holders and IOL forceps should be supplied with lock or without lock.',
			},
			{
				step: '04',
				title: 'Confirm bulk packaging',
				detail: 'Indicate tray sets vs. individual units and target market documentation for quoting.',
			},
		],
		relatedGuides: ['surgical-instrument-buying-guide', 'surgical-instrument-documentation-guide'],
		relatedCatalogues: ['plastic-surgery-instruments', 'laryngoscopes'],
	},
	{
		slug: 'laryngoscopes',
		title: 'Laryngoscopes',
		shortTitle: 'Laryngoscopes',
		templateFile: 'laryngoscopes.json',
		pdfFile: 'Laryngoscope-Catalogue.pdf',
		pdfUrl: 'https://medexossurgical.com/wp-content/uploads/2026/11/Laryngoscope-Catalogue.pdf',
		coverFile: 'laryngoscopes.jpg',
		editionMeta: 'Diagnostic & Airway edition',
		codeSeries: 'MLY-100 to MLY-700',
		focusKeyword: 'fiber optic laryngoscopes supplier',
		seoTitle: 'Fiber Optic Laryngoscopes Supplier & Bulk Catalogue | Medexos',
		seoDescription:
			'Request the Medexos laryngoscopes catalogue. ISO 7376 compatible AISI 304 Macintosh, Miller, and McCoy Flexi-Tip blades, handles, and sets for bulk buyers.',
		summary:
			'AISI 304 stainless steel ISO 7376 compatible Macintosh, Miller, and McCoy Flexi-Tip laryngoscope blades, autoclavable LED/Halogen/Fiber Optic handles, and 3- or 4-blade sets.',
		commercialIntro:
			'Medexos manufactures reusable AISI 304 stainless steel laryngoscopes built to ISO 7376 handle-to-blade compatibility for anesthesia departments, EMS tenders, and medical equipment distributors. The catalogue organizes conventional 2.5V Halogen/LED and 3.5 mm Fiber Optic Macintosh, Miller, and McCoy Flexi-Tip blades alongside Adult, Child, and Stubby 2x AA battery handles and cased sets.',
		groups: [
			{
				code: 'MLY-100 / 200 / 500',
				title: 'Macintosh Blades (Standard, Fiber Optic & Integrated FO)',
				detail:
					'Autoclavable AISI 304 curved Macintosh blades across sizes 00 to 4 in conventional lamp, removable 3.5 mm fiber optic, and integrated fiber optic configurations.',
			},
			{
				code: 'MLY-300 / MLY-400',
				title: 'Miller Straight Blades (Infant/Child & Adult FO)',
				detail:
					'Pediatric and adult straight Miller blades (sizes 00 to 3) available in standard illumination (MLY-300) and fiber optic (MLY-400) profiles.',
			},
			{
				code: 'MLY-600 / MLY-700',
				title: 'McCoy Flexi-Tip Difficult Intubation Blades',
				detail:
					'Hinged lever-controlled Flexi-Tip blades in sizes 1 to 4 with removable or integrated fiber optic light transmission for challenging airway visualization.',
			},
			{
				code: 'Handles & Sets',
				title: 'Autoclavable Handles & 3- or 4-Blade Cased Sets',
				detail:
					'ISO 7376 compatible Adult, Child, and Stubby 2x AA handles (2.5V Halogen or LED) supplied individually or packed in hard and soft carry-case sets.',
			},
		],
		checklist: [
			{
				step: '01',
				title: 'Select blade geometry',
				detail: 'Choose Macintosh, Miller, or McCoy Flexi-Tip profiles and required sizes (00 through 4).',
			},
			{
				step: '02',
				title: 'Confirm illumination',
				detail: 'Specify conventional 2.5V Halogen/LED vs. 3.5 mm removable or integrated Fiber Optic.',
			},
			{
				step: '03',
				title: 'Match handle format',
				detail: 'Select Adult, Child, or Stubby 2x AA handles with ISO 7376 green-spec or standard fitting.',
			},
			{
				step: '04',
				title: 'Specify sets or spares',
				detail: 'Clarify 3- or 4-blade hard/soft case sets vs. bulk spare blades for tender quotation.',
			},
		],
		relatedGuides: ['surgical-instrument-buying-guide', 'surgical-instrument-distributor-guide'],
		relatedCatalogues: ['retractor-systems', 'ophthalmic-instruments'],
	},
	{
		slug: 'liposuction-cannulas-accessories',
		title: 'Liposuction Cannulas & Accessories',
		shortTitle: 'Liposuction Cannulas',
		templateFile: 'liposuction-cannulas-accessories.json',
		pdfFile: 'Liposuction-Cannulas-Accessories-Catalogue.pdf',
		pdfUrl: 'https://medexossurgical.com/wp-content/uploads/2026/11/Liposuction-Cannulas-Accessories-Catalogue.pdf',
		coverFile: 'liposuction-cannulas-accessories.jpg',
		editionMeta: '38-page edition',
		codeSeries: 'MLC-01 to MLC-206+',
		focusKeyword: 'liposuction cannulas wholesale supplier',
		seoTitle: 'Liposuction Cannulas Wholesale Supplier & Catalogue | Medexos',
		seoDescription:
			'Request the Medexos liposuction cannulas and accessories catalogue. Tumescent infiltrators, suction cannulas, handles, and hub connectors for distributors.',
		summary:
			'Tumescent infiltration cannulas, Stevens and Cobra suction/harvesting cannulas, fixed power-grip and threaded handles, and Luer Lock, Super Luer Lock, Threaded, and 60cc Smart Hub connectors.',
		commercialIntro:
			'Spanning 38 pages of MLC-series reference codes, the Medexos Liposuction Cannulas & Accessories catalogue supports aesthetic surgery clinics, body-contouring suppliers, and medical distributors. Buyers can match exact cannula diameters (1.0 mm to 4.0 mm), working lengths (4 cm to 35 cm), port geometries, and hub systems—including Luer Lock, Super Luer Lock, Threaded Hub, and 60cc Smart Hub connectors.',
		groups: [
			{
				code: 'Hub Systems',
				title: 'Luer Lock, Super Luer Lock, Threaded & 60cc Smart Hubs',
				detail:
					'Four hub connector interfaces—including stainless steel Luer Lock and 60cc syringe-compatible Smart Hubs—for seamless clinic tubing and syringe integration.',
			},
			{
				code: 'MLC Handles',
				title: 'Fixed Power-Grip, Threaded & Luer Lock Handles',
				detail:
					'Ergonomic fixed power-grip handles alongside detachable threaded-hub and Luer Lock machine/hose handles engineered for balanced aspiration control.',
			},
			{
				code: 'Infiltration Series',
				title: 'Straight, Angled & Bayonet Tumescent Infiltrators',
				detail:
					'Multi-hole spiral infiltration cannulas from 1.0 mm to 4.0 mm diameters and 4 cm to 35 cm lengths for even tumescent fluid dispersion.',
			},
			{
				code: 'Suction & Harvesting',
				title: 'Stevens, Cobra Bibevel & Cobra Round Tip Cannulas',
				detail:
					'Tapered multi-hole Stevens cannulas, aggressive Cobra Bibevel tips, and Cobra Round Tip harvesting cannulas for general suction and fat grafting workflows.',
			},
		],
		checklist: [
			{
				step: '01',
				title: 'Match hub connector',
				detail: 'Confirm Luer Lock, Super Luer Lock, Threaded Hub, or 60cc Smart Hub compatibility.',
			},
			{
				step: '02',
				title: 'Specify diameter & length',
				detail: 'Record cannula outer diameter (1.0 mm–4.0 mm) and working length (4 cm–35 cm) by MLC code.',
			},
			{
				step: '03',
				title: 'Select tip & port pattern',
				detail: 'Choose tumescent spiral infiltrator, Stevens multi-hole, Cobra Bibevel, or Cobra Round Tip.',
			},
			{
				step: '04',
				title: 'Bundle handles & sets',
				detail: 'Indicate standalone cannulas, matching handles, or complete clinic trays for wholesale pricing.',
			},
		],
		relatedGuides: ['surgical-instrument-buying-guide', 'surgical-instrument-distributor-guide'],
		relatedCatalogues: ['plastic-surgery-instruments', 'retractor-systems'],
	},
	{
		slug: 'plastic-surgery-instruments',
		title: 'Plastic Surgery Instruments',
		shortTitle: 'Plastic Surgery',
		templateFile: 'plastic-surgery-instruments.json',
		pdfFile: 'Plastic-Surgery-Catalogue.pdf',
		pdfUrl: 'https://medexossurgical.com/wp-content/uploads/2026/11/Plastic-Surgery-Catalogue.pdf',
		coverFile: 'plastic-surgery-instruments.jpg',
		editionMeta: '135-page edition',
		codeSeries: 'MPC / MPS / MPJ / MPAM / MPAN',
		focusKeyword: 'plastic surgery instruments supplier',
		seoTitle: 'Plastic Surgery Instruments Supplier & Catalogue | Medexos',
		seoDescription:
			'Request the 135-page Medexos plastic surgery instruments catalogue. Wholesale Supercut & TC scissors, rhinoplasty tools, needle holders, and forceps.',
		summary:
			'Comprehensive 135-page plastic and reconstructive surgery catalogue covering Standard, Supercut, Tungsten Carbide (TC), and Supercut Plus scissors, TC needle holders, forceps, osteotomes, and rhinoplasty/brow-lift instruments.',
		commercialIntro:
			'Our flagship 135-page Plastic Surgery Instruments catalogue covers aesthetic, reconstructive, oculoplastic, and nasal procedures with full MPC, MPS, MPJ, MPAM, and MPAN code tables. Distributors and aesthetic surgery buyers can specify scissor edge grades (Standard, Supercut, Tungsten Carbide, and Supercut Plus), TC needle holder jaws, and complete rhinoplasty or blepharoplasty tray configurations.',
		groups: [
			{
				code: 'Pages 01–24 · MPC / MPS',
				title: 'Dissecting & Undermining Scissors (Standard, Supercut, TC, Supercut Plus)',
				detail:
					'Iris, Stevens, Lexer, Knapp, Mayo, Metzenbaum, Kaye facelift, Gorney, and blepharoplasty scissors across four cutting-edge performance tiers.',
			},
			{
				code: 'Pages 25–39+ · MPJ Series',
				title: 'Tungsten Carbide Needle Holders, Forceps & Hemostats',
				detail:
					'Crile-Wood, Mayo-Hegar, Neivert, Bozemann, and Obwegeser-Gillies TC needle holders alongside fine plastic tissue, dressing, and hemostatic forceps.',
			},
			{
				code: 'Pages 77–92 · MPAM Series',
				title: 'Chisels, Elevators & Marking / Measuring Instruments',
				detail:
					'Precision osteotomes, gouges, periosteal elevators, calipers, rulers, and surgical marking instruments for reconstructive symmetry.',
			},
			{
				code: 'Pages 93–110+ · MPAN Series',
				title: 'Rhinoplasty & Brow Lift Specialist Instruments',
				detail:
					'Heymann nasal scissors, Fomon, Walter, Cottle, Converse, and Fanous rhinoplasty rasps, retractors, specula, and brow-lift dissectors.',
			},
		],
		checklist: [
			{
				step: '01',
				title: 'Specify scissor edge tier',
				detail: 'Choose Standard, Supercut micro-serrated, Tungsten Carbide (TC), or Supercut Plus blades.',
			},
			{
				step: '02',
				title: 'Record item code & length',
				detail: 'List MPC/MPS/MPJ/MPAM/MPAN codes with length (cm/in) and straight vs. curved profile.',
			},
			{
				step: '03',
				title: 'Verify TC jaw inserts',
				detail: 'Confirm serrated vs. smooth Tungsten Carbide inserts on needle holders and wire cutters.',
			},
			{
				step: '04',
				title: 'Group by procedure tray',
				detail: 'Organize rhinoplasty, facelift, or blepharoplasty quantities for fast bulk quotation.',
			},
		],
		relatedGuides: ['surgical-instrument-buying-guide', 'surgical-instrument-documentation-guide'],
		relatedCatalogues: ['liposuction-cannulas-accessories', 'ophthalmic-instruments'],
	},
	{
		slug: 'retractor-systems',
		title: 'Retractor Systems',
		shortTitle: 'Retractor Systems',
		templateFile: 'retractor-systems.json',
		pdfFile: 'Retractors-System-Catalogue.pdf',
		pdfUrl: 'https://medexossurgical.com/wp-content/uploads/2026/11/Retractors-System-Catalogue.pdf',
		coverFile: 'retractor-systems.jpg',
		editionMeta: '18-page edition',
		codeSeries: 'Medexos Retractor Series',
		focusKeyword: 'surgical retractor systems supplier',
		seoTitle: 'Surgical Retractor Systems Supplier & Catalogue | Medexos',
		seoDescription:
			'Request the Medexos surgical retractor systems catalogue. Self-retaining frames, blades, clamps, and modular components for hospitals and distributors.',
		summary:
			'Self-retaining surgical retractor frames, ratcheted spreader arms, articulated wing-nut and cam-lock blade holders, interchangeable blades, and complete theatre sets or spare parts.',
		commercialIntro:
			'The 18-page Medexos Retractor Systems catalogue presents visual assemblies of our self-retaining frames, ratcheted spreaders, articulated blade carriers, and modular blades for hospital operating rooms and B2B surgical suppliers. Whether you are equipping a new surgical suite or sourcing replacement blades and locking mechanisms, our team verifies mechanical compatibility in writing before order confirmation.',
		groups: [
			{
				code: 'Exposure Frames',
				title: 'Self-Retaining Retractor Frames & Ratcheted Spreaders',
				detail:
					'Rigid self-retaining retractor bodies and precision ratcheted spreader arms providing stable hands-free exposure across operative fields.',
			},
			{
				code: 'Locking Hardware',
				title: 'Articulated Wing-Nut & Cam-Lock Blade Holders',
				detail:
					'Adjustable blade holders and locking clamps enabling controlled angle, tilt, and depth positioning without slipping under tissue tension.',
			},
			{
				code: 'Modular Blades',
				title: 'Interchangeable Retractor Blades & Hooks',
				detail:
					'Procedure-adapted blades in varied depths, widths, and tip profiles to accommodate deep, narrow, or angled surgical corridors.',
			},
			{
				code: 'Sets & Spares',
				title: 'Complete Theatre Sets & Replacement Components',
				detail:
					'Order complete configured retractor sets or request individual replacement blades, clamps, and racks after compatibility confirmation.',
			},
		],
		checklist: [
			{
				step: '01',
				title: 'Define set vs. spare parts',
				detail: 'Indicate whether you need a complete retractor system tray or replacement components.',
			},
			{
				step: '02',
				title: 'Specify surgical corridor',
				detail: 'Share the clinical discipline (spinal, orthopedic, abdominal, or specialty exposure).',
			},
			{
				step: '03',
				title: 'Confirm fitting compatibility',
				detail: 'Request written compatibility verification when matching blades to an existing frame.',
			},
			{
				step: '04',
				title: 'Submit blade & set counts',
				detail: 'Provide target blade widths/depths and tray quantities for commercial quotation.',
			},
		],
		relatedGuides: ['orthopedic-spinal-and-retractor-buying-guide', 'surgical-instrument-documentation-guide'],
		relatedCatalogues: ['orthopedic-spinal-instruments', 'laryngoscopes'],
	},
	{
		slug: 'veterinary-orthopedic-implants',
		title: 'Veterinary Orthopedic Implants',
		shortTitle: 'Veterinary Orthopedic',
		templateFile: 'veterinary-orthopedic-implants.json',
		pdfFile: 'Veterinary-Orthopedic-Implants.pdf',
		pdfUrl: 'https://medexossurgical.com/wp-content/uploads/2026/11/Veterinary-Orthopedic-Implants.pdf',
		coverFile: 'veterinary-orthopedic-implants.jpg',
		editionMeta: '18-page edition',
		codeSeries: 'MI-TTAC / MI-TTAP / MI-STP / MI-CL',
		focusKeyword: 'veterinary orthopedic implants wholesale',
		seoTitle: 'Veterinary Orthopedic Implants Wholesale & Catalogue | Medexos',
		seoDescription:
			'Request the Medexos veterinary orthopedic implants catalogue. Titanium TTA cages, TTA plates, bone plates, and cortical/cannulated screws for vet distributors.',
		summary:
			'Titanium Standard and Cut-to-Length TTA cages, TTA plates and forks, break-off bone anchors, tubular, buttress and angled blade plates, Caspar cervical plates, and 3.0 mm/3.5 mm bone screws.',
		commercialIntro:
			'Built for veterinary orthopedic distributors, referral hospitals, and bulk implant buyers, our 18-page Veterinary Orthopedic Implants catalogue documents MI-coded titanium TTA reconstruction systems, fracture fixation plates, angled blade implants, and matching bone screws. Review every hole count, left/right contour, and screw thread specification before requesting wholesale or clinic stock pricing.',
		groups: [
			{
				code: 'MI-TTAC / MI-TTAP',
				title: 'Titanium TTA Cages, Plates, Forks & Bone Anchors',
				detail:
					'Standard and Cut-to-Length Titanium TTA Cages (for 2.4 mm screws), TTA & Long TTA Plates (2–6+ holes), TTA Forks, and 2.7 mm Break-Off Bone Anchors.',
			},
			{
				code: 'MI-STP / MI-QTP',
				title: 'Tubular, Adaptation & Specialty Fixation Plates',
				detail:
					'Semi-tubular (4.5/6.5 mm), quarter-tubular & 2.7 mm adaptation mini-fragment plates, plus spoon, cobra head, buttress, and distal/proximal tibia plates.',
			},
			{
				code: 'MI-CD / Blade / Spine',
				title: '95°/130° Angled Blade Plates, DHS/DCS & Cervical Plates',
				detail:
					'95° condylar and 130° angled blade plates, DHS/DCS lag screws (50 mm–145 mm), and Caspar cervical spine fixation plates.',
			},
			{
				code: 'MI-CL / Cortical Screws',
				title: '3.0 mm Cannulated & 3.5 mm Cortical Bone Screws',
				detail:
					'3.0 mm cannulated screws (8 mm–40 mm lengths) and 3.5 mm cortical bone screws (8 mm–60 mm, 1.75 mm thread pitch) matched to plate systems.',
			},
		],
		checklist: [
			{
				step: '01',
				title: 'List MI implant codes',
				detail: 'Reference exact MI-TTAC, MI-TTAP, MI-STP, MI-QTP, MI-CD, or MI-CL catalogue codes.',
			},
			{
				step: '02',
				title: 'Confirm sizing & orientation',
				detail: 'Verify hole count, left/right anatomy, cage size, and matching screw diameter (2.4–6.5 mm).',
			},
			{
				step: '03',
				title: 'State material & tooling',
				detail: 'Specify titanium vs. stainless steel requirements and whether drill guides/drivers are needed.',
			},
			{
				step: '04',
				title: 'Share distributor forecast',
				detail: 'Provide initial stock quantities and repeat order cadence for wholesale quotations.',
			},
		],
		relatedGuides: ['surgical-instrument-buying-guide', 'surgical-instrument-distributor-guide'],
		relatedCatalogues: ['orthopedic-spinal-instruments', 'retractor-systems'],
	},
];

export const CATALOGUE_BY_SLUG = Object.fromEntries(CATALOGUES.map((c) => [c.slug, c]));

export const SUPPORTING_GUIDES = [
	{
		slug: 'surgical-instrument-buying-guide',
		title: 'Surgical Instrument Buying Guide',
		seoTitle: 'Surgical Instrument Buying Guide | Medexos Surgical',
		seoDescription:
			'Build a clearer surgical instrument enquiry by matching catalogue references, specifying variants, and requesting the documentation your team needs.',
		focusKeyword: 'surgical instrument buying guide',
		intro:
			'A useful purchasing enquiry starts with a precise instrument reference. Use this guide to turn a general list into a request Medexos can review item by item.',
		steps: [
			'Select the range',
			'Record the exact reference',
			'Confirm variants and quantities',
			'Request a written quotation',
		],
		sections: [
			{
				heading: 'Start with the relevant catalogue',
				body: 'Separate your list by specialty. Ophthalmic instruments, laryngoscopes, and retractor systems each have their own catalogue. Record the catalogue page and item code when available. If you have a reference from another supplier, share it as a reference and ask for a written comparison.',
			},
			{
				heading: 'Describe the variant',
				body: 'Capture dimensions, configuration, and any packaging requirements that matter to your order. If your team supplied a photograph, include it alongside the written specification. Ask us to identify which details need confirmation before ordering.',
			},
			{
				heading: 'Make the quote easy to compare',
				body: 'Use one row per item and include quantities, destination, and required delivery date. Ask the supplier to identify substitutions, exclusions, and pending details on the quotation so your team can compare offers on the same basis.',
			},
			{
				heading: 'What if I only have an instrument name?',
				body: 'Send the name and any available item code, image, or dimensions. Ask for the closest catalogue reference and confirm the differences before approving an order.',
			},
		],
		relatedLinks: [
			{ href: '/portfolio/', label: 'Browse all seven instrument catalogues' },
			{ href: '/plastic-surgery-instruments/', label: 'Plastic Surgery Instruments catalogue' },
			{ href: '/ophthalmic-instruments/', label: 'Ophthalmic Instruments catalogue' },
			{ href: '/for-professionals/', label: 'Information for professionals' },
			{ href: '/contact/', label: 'Send a product enquiry' },
		],
	},
	{
		slug: 'orthopedic-spinal-and-retractor-buying-guide',
		title: 'Orthopedic Spinal & Retractor Buying Guide',
		seoTitle: 'Orthopedic Spinal & Retractor Buying Guide | Medexos',
		seoDescription:
			'Prepare an orthopedic spinal or retractor enquiry with item references, component lists, and written confirmation of compatibility.',
		focusKeyword: 'spinal instruments procurement',
		intro:
			'When ordering specialist instruments, write down exactly which components you need and ask your supplier to confirm the proposed configuration.',
		steps: [
			'Choose a category',
			'List components separately',
			'Confirm compatibility',
			'Approve the written specification',
		],
		sections: [
			{
				heading: 'Choose the right starting point',
				body: 'Use the Orthopedic Spinal Instruments catalogue for Kerrison rongeurs, laminectomy punches, and spinal disc rongeurs. Use the Retractor Systems catalogue when you need a self-retaining retractor system or want to ask about individual blades and holders.',
			},
			{
				heading: 'Separate complete sets from replacement parts',
				body: 'State whether you are requesting a complete set, an individual item, or a replacement component. For an existing system, include the model and component reference as well as any drawings or dimensions available.',
			},
			{
				heading: 'Request compatibility confirmation',
				body: 'A similar-looking fitting does not establish compatibility. Ask the supplier to confirm the exact range, variant, and connection details in writing and have the proposed configuration reviewed by the responsible clinical or procurement team.',
			},
			{
				heading: 'Can I request a component without ordering a whole set?',
				body: 'Send the item reference and quantity and ask which components can be quoted individually. Availability depends on the specific item.',
			},
		],
		relatedLinks: [
			{ href: '/orthopedic-spinal-instruments/', label: 'Orthopedic Spinal Instruments catalogue' },
			{ href: '/retractor-systems/', label: 'Retractor Systems catalogue' },
			{ href: '/portfolio/', label: 'View all seven catalogues' },
			{ href: '/contact/', label: 'Discuss your specification' },
		],
	},
	{
		slug: 'surgical-instrument-documentation-guide',
		title: 'Surgical Instrument Documentation Guide',
		seoTitle: 'Surgical Instrument Documentation Guide | Medexos',
		seoDescription:
			'Create a product documentation checklist for a surgical instrument enquiry, including item identification, labelling and supporting records.',
		focusKeyword: 'surgical instrument documentation',
		intro:
			'Help your quality and procurement teams review the same product information by requesting documentation against the exact item references in your quotation.',
		steps: [
			'Identify the item',
			'List required documents',
			'Match records to the quotation',
			'Record open questions',
		],
		sections: [
			{
				heading: 'Identify the scope of your request',
				body: 'Share the catalogue reference, the quoted variant, and the intended destination market. If the quotation includes multiple product families, identify which documents you need for each family rather than requesting a generic company pack.',
			},
			{
				heading: 'Ask for product-specific information',
				body: 'Where relevant, ask for the product specification, labelling or packaging details, and any applicable instructions or supporting records. Ask which documents are available for the quoted item and which require a separate enquiry.',
			},
			{
				heading: 'Review document scope before approval',
				body: 'Check the product identification, issue date, and stated scope against your procurement requirements. Have your responsible team review market-specific and institutional requirements before approving a purchase.',
			},
			{
				heading: 'How do I request updated documents?',
				body: 'Send the item reference and the document version or date you already have, then ask whether a newer version is available.',
			},
		],
		relatedLinks: [
			{ href: '/quality/', label: 'Quality and documentation enquiries' },
			{ href: '/portfolio/', label: 'Find your catalogue reference' },
			{ href: '/veterinary-orthopedic-implants/', label: 'Veterinary Orthopedic Implants catalogue' },
			{ href: '/contact/', label: 'Request product information' },
		],
	},
	{
		slug: 'surgical-instrument-distributor-guide',
		title: 'Surgical Instrument Distributor Guide',
		seoTitle: 'Surgical Instrument Distributor Guide | Medexos',
		seoDescription:
			'Prepare a distribution enquiry with target instrument ranges, destination markets, volumes, and documentation requirements for Medexos.',
		focusKeyword: 'surgical instrument distributor guide',
		intro:
			'A distribution enquiry is easier to review when it explains your market and priorities and identifies the instrument ranges you want to assess first.',
		steps: [
			'Define the market',
			'Shortlist the ranges',
			'Share forecast quantities',
			'Agree an evaluation plan',
		],
		sections: [
			{
				heading: 'Describe your market and channels',
				body: 'Tell Medexos which markets you serve, the types of customers you supply, and the instrument categories you want to assess. For a market-specific request, include the destination and your documentation requirements at the outset.',
			},
			{
				heading: 'Start with an item-level shortlist',
				body: 'Choose a manageable range for the first discussion. Include item references and separate the quantities you want priced now from any estimates for future orders.',
			},
			{
				heading: 'Clarify priorities before comparing offers',
				body: 'State whether your focus is product availability, packaging, technical information, or the proposed ordering schedule. Ask for written confirmation of which requirements the supplier can meet for the shortlisted products.',
			},
			{
				heading: 'Where should I start if I need several ranges?',
				body: 'Browse the catalogue overview, pick your priority categories, and send one enquiry identifying which items need an immediate response and which are for later evaluation.',
			},
		],
		relatedLinks: [
			{ href: '/for-b2b-sales/', label: 'B2B and sales enquiries' },
			{ href: '/b2b-partnerships/', label: 'Distribution partnerships' },
			{ href: '/laryngoscopes/', label: 'Laryngoscopes catalogue' },
			{ href: '/liposuction-cannulas-accessories/', label: 'Liposuction Cannulas & Accessories catalogue' },
			{ href: '/portfolio/', label: 'Browse all seven catalogues' },
			{ href: '/contact/', label: 'Contact Medexos' },
		],
	},
];
