<?php
/**
 * Medexos Surgical Core — Verified Catalogue Registry, Approved PDF URLs,
 * Rank Math SEO Metadata, and Supporting Buying Guides.
 *
 * @package MedexosCore
 */

if (!defined('ABSPATH')) {
	exit;
}

/**
 * Returns verified Medexos Surgical Enterprises business details.
 *
 * @return array<string, mixed>
 */
function medexos_core_business_profile() {
	$opts = function_exists('medexos_get_theme_options') ? medexos_get_theme_options() : array();

	$phone       = !empty($opts['phone']) ? (string) $opts['phone'] : '+92 329 6324928';
	$phone_e164  = preg_replace('/[^0-9+]/', '', $phone);
	$whatsapp    = !empty($opts['whatsapp_number']) ? preg_replace('/[^0-9]/', '', (string) $opts['whatsapp_number']) : '923296324928';
	$email       = !empty($opts['email']) && is_email($opts['email']) ? (string) $opts['email'] : 'info@medexossurgical.com';
	$address     = !empty($opts['address']) ? (string) $opts['address'] : 'Head Marala Road, Kotli Loharan, Sialkot – 51220, Pakistan';
	$hours       = !empty($opts['opening_hours']) ? (string) $opts['opening_hours'] : '';
	$instagram   = isset($opts['instagram_url']) ? (string) $opts['instagram_url'] : 'https://www.instagram.com/medexossurgical/';
	$linkedin    = isset($opts['linkedin_url']) ? (string) $opts['linkedin_url'] : 'https://www.linkedin.com/company/medexos-surgical-enterprises/';
	$social      = array();

	if ($instagram !== '') {
		$social['instagram'] = $instagram;
	}
	if ($linkedin !== '') {
		$social['linkedin'] = $linkedin;
	}

	return array(
		'name'          => 'Medexos Surgical Enterprises',
		'short_name'    => 'Medexos Surgical',
		'url'           => home_url('/'),
		'email'         => $email,
		'phone'         => $phone,
		'phone_e164'    => $phone_e164 !== '' ? $phone_e164 : '+923296324928',
		'whatsapp'      => $whatsapp,
		'address_line'  => 'Head Marala Road, Kotli Loharan',
		'full_address'  => $address,
		'opening_hours' => $hours,
		'city'          => 'Sialkot',
		'postal_code'   => '51220',
		'country'       => 'Pakistan',
		'country_code'  => 'PK',
		'social'        => $social,
	);
}

/**
 * Returns the canonical server-side catalogue registry with exact approved PDF URLs.
 * Guarded with function_exists() to prevent fatal collisions if a legacy standalone
 * plugin remains active during migration.
 *
 * @return array<string, array<string, mixed>>
 */
if (!function_exists('medexos_catalogues')) {
	function medexos_catalogues() {
		return array(
			'orthopedic-spinal-instruments' => array(
				'title'           => 'Orthopedic Spinal Instruments',
				'short_title'     => 'Orthopedic Spinal',
				'pdf'             => 'Orthopedic-Spinal-Catalogue.pdf',
				'pdf_url'         => 'https://medexossurgical.com/wp-content/uploads/2026/11/Orthopedic-Spinal-Catalogue.pdf',
				'cover'           => 'covers/orthopedic-spinal-instruments.jpg',
				'pages_count'     => '13-page edition',
				'code_series'     => 'MRP / MRQ / MRE / MRG / 3003',
				'description'     => 'Kerrison bone punches, laminectomy punches, foramenotomy punches, and disc rongeurs across 18 cm, 20 cm, and 23 cm shafts.',
				'seo_title'       => 'Orthopedic Spinal Instruments Supplier & Catalogue | Medexos',
				'seo_description' => 'Request the Medexos orthopedic spinal instruments catalogue. Wholesale Kerrison rongeurs, laminectomy punches, and disc rongeurs for surgical distributors.',
				'focus_keyword'   => 'orthopedic spinal instruments supplier',
				'groups'          => array(
					'40° & 90° Upward-Cutting Kerrison Bone Punches (1.0 mm–6.0 mm bite, thin & standard footplate, hardcoated options)',
					'40° & 90° Downward-Cutting Kerrison Laminectomy Punches across 18 cm, 20 cm, and 23 cm shafts',
					'Cervical Thin-Footplate & Bone-Ejector Punches (9 mm jaw opening) plus Clean Wave laminectomy punches',
					'Curved Foramenotomy Punches (130° curved shaft, 40° jaw) and Ferris-Smith Kerrison & Spinal Disc Rongeurs',
				),
				'checklist'       => array(
					'Confirm cutting angle (40° or 90°, upward or downward cutting)',
					'Specify bite width (1.0 mm to 6.0 mm) and shaft length (18 cm, 20 cm, or 23 cm)',
					'Note footplate profile (standard vs. thin cervical) and finish (standard vs. hardcoated)',
					'List order quantities per reference code for written wholesale quotation',
				),
				'related_guides'  => array('orthopedic-spinal-and-retractor-buying-guide', 'surgical-instrument-buying-guide'),
			),
			'ophthalmic-instruments' => array(
				'title'           => 'Ophthalmic Instruments',
				'short_title'     => 'Ophthalmic',
				'pdf'             => 'Ophthalmic-Catalogue.pdf',
				'pdf_url'         => 'https://medexossurgical.com/wp-content/uploads/2026/11/Ophthalmic-Catalogue.pdf',
				'cover'           => 'covers/ophthalmic-instruments.jpg',
				'pages_count'     => '62-page edition',
				'code_series'     => 'MTA / MTB / MTC / MTD / MTP / MTN',
				'description'     => 'Titanium micro-ophthalmic forceps, capsulorhexis forceps, IOL forceps, prechoppers, Castroviejo and Barraquer needle holders, and conjunctiva scissors.',
				'seo_title'       => 'Titanium Ophthalmic Instruments Wholesale & Catalogue | Medexos',
				'seo_description' => 'Request the 62-page Medexos titanium ophthalmic instruments catalogue. Wholesale micro forceps, capsulorhexis, IOL forceps, and needle holders.',
				'focus_keyword'   => 'titanium ophthalmic instruments wholesale',
				'groups'          => array(
					'Titanium Tying & Toothed Forceps (Girard, Harms-Colibri, 0.10 mm–0.40 mm teeth, tying platforms for 10/0–11/0 suture)',
					'Corneal Suturing, Pierse Notched & Capsulorhexis Forceps (straight and curved 85 mm–115 mm shafts)',
					'Titanium IOL Forceps (with/without lock), Akahoshi & Nucleus Prechopper Forceps, Conjunctiva & Chalazion Forceps',
					'Titanium Needle Holders (Castroviejo, Barraquer, Troutman, Azar) and Titanium Conjunctiva Scissors',
				),
				'checklist'       => array(
					'Confirm titanium instrument code (MTA, MTB, MTC, MTD, MTP, or MTN series)',
					'Specify tip size (0.10 mm, 0.12 mm, 0.25 mm, 0.30 mm, or 0.40 mm) and shaft profile',
					'State locking preference (with lock vs. without lock) on needle holders and IOL forceps',
					'Specify tray/bulk packaging requirements and destination market documentation',
				),
				'related_guides'  => array('surgical-instrument-buying-guide', 'surgical-instrument-documentation-guide'),
			),
			'laryngoscopes' => array(
				'title'           => 'Laryngoscopes',
				'short_title'     => 'Laryngoscopes',
				'pdf'             => 'Laryngoscope-Catalogue.pdf',
				'pdf_url'         => 'https://medexossurgical.com/wp-content/uploads/2026/11/Laryngoscope-Catalogue.pdf',
				'cover'           => 'covers/laryngoscopes.jpg',
				'pages_count'     => '14-page edition',
				'code_series'     => 'MLY-100 to MLY-700',
				'description'     => 'AISI 304 stainless steel ISO 7376 compatible Macintosh, Miller, and McCoy Flexi-Tip laryngoscope blades, handles, and sets in LED, Halogen, and Fiber Optic.',
				'seo_title'       => 'Fiber Optic Laryngoscopes Supplier & Bulk Catalogue | Medexos',
				'seo_description' => 'Request the Medexos laryngoscopes catalogue. ISO 7376 compatible AISI 304 Macintosh, Miller, and McCoy Flexi-Tip blades, handles, and sets for bulk buyers.',
				'focus_keyword'   => 'fiber optic laryngoscopes supplier',
				'groups'          => array(
					'Macintosh Laryngoscopes — Standard (MLY-100) and Fiber Optic / Integrated Fiber Optic (MLY-200 / MLY-500), sizes 00–4',
					'Miller Laryngoscopes — Child/Infant Standard Illumination (MLY-300) and Adult Fiber Optic (MLY-400), sizes 00–3',
					'McCoy Flexi-Tip & Integrated Fiber Optic Laryngoscopes (MLY-600 / MLY-700) for difficult intubation, sizes 1–4',
					'Autoclavable Handles (Adult, Child, Stubby; 2.5V Halogen or LED; 3.5 mm fiber optic bundle) & Hard/Soft Case Sets',
				),
				'checklist'       => array(
					'Select blade geometry (Macintosh, Miller, or McCoy Flexi-Tip) and exact blade sizes (00 to 4)',
					'Confirm illumination system (Standard 2.5V Halogen/LED vs. 3.5 mm Fiber Optic / Integrated FO)',
					'Specify handle size (Adult, Child, or Stubby) and battery format (2 x AA)',
					'Indicate individual blade/handle replacements vs. boxed 3- or 4-blade sets for tender quoting',
				),
				'related_guides'  => array('surgical-instrument-buying-guide', 'surgical-instrument-distributor-guide'),
			),
			'liposuction-cannulas-accessories' => array(
				'title'           => 'Liposuction Cannulas & Accessories',
				'short_title'     => 'Liposuction Cannulas',
				'pdf'             => 'Liposuction-Cannulas-Accessories-Catalogue.pdf',
				'pdf_url'         => 'https://medexossurgical.com/wp-content/uploads/2026/11/Liposuction-Cannulas-Accessories-Catalogue.pdf',
				'cover'           => 'covers/liposuction-cannulas-accessories.jpg',
				'pages_count'     => '43-page edition',
				'code_series'     => 'MLC-01 to MLC-206+',
				'description'     => 'Infiltration cannulas, Stevens and Cobra style suction cannulas, power grip handles, and Luer Lock, Super Luer Lock, Threaded, and 60cc Smart Hub connectors.',
				'seo_title'       => 'Liposuction Cannulas Wholesale Supplier & Catalogue | Medexos',
				'seo_description' => 'Request the Medexos liposuction cannulas and accessories catalogue. Tumescent infiltrators, suction cannulas, handles, and hub connectors for distributors.',
				'focus_keyword'   => 'liposuction cannulas wholesale supplier',
				'groups'          => array(
					'Cannula Hub Connectors — Universal Luer Lock (including stainless steel), Super Luer Lock, Threaded Hub, and 60cc Smart Hub',
					'Liposuction Cannula Handles — Fixed power-grip handles, threaded-connector handles, and Luer Lock machine/hose handles',
					'Tumescent Infiltration Cannulas — Straight, angled, and bayonet infiltrators (1.0 mm–4.0 mm diameters, 4 cm–35 cm lengths)',
					'General Suction & Harvesting Cannulas — Stevens tapered multi-hole, Cobra Bibevel, Cobra Round Tip, and fat-harvesting patterns',
				),
				'checklist'       => array(
					'Match hub connection type to existing syringes or aspiration tubing (Luer Lock, Super Luer Lock, Threaded, or 60cc Smart Hub)',
					'Record cannula diameter (1.0 mm–4.0 mm) and working length (4 cm–35 cm) by MLC reference',
					'Confirm tip aggression and port pattern (tumescent spiral micro-holes, Stevens, Cobra Bibevel, or Cobra Round)',
					'Specify whether standalone cannulas, matching handles, or complete clinic sets are required',
				),
				'related_guides'  => array('surgical-instrument-buying-guide', 'surgical-instrument-distributor-guide'),
			),
			'plastic-surgery-instruments' => array(
				'title'           => 'Plastic Surgery Instruments',
				'short_title'     => 'Plastic Surgery',
				'pdf'             => 'Plastic-Surgery-Catalogue.pdf',
				'pdf_url'         => 'https://medexossurgical.com/wp-content/uploads/2026/11/Plastic-Surgery-Catalogue.pdf',
				'cover'           => 'covers/plastic-surgery-instruments.jpg',
				'pages_count'     => '135-page edition',
				'code_series'     => 'MPC / MPS / MPJ / MPAM / MPAN',
				'description'     => 'Comprehensive 135-page plastic and reconstructive catalogue featuring Standard, Supercut, Tungsten Carbide (TC), and Supercut Plus scissors, needle holders, forceps, rhinoplasty, and brow-lift sets.',
				'seo_title'       => 'Plastic Surgery Instruments Supplier & Catalogue | Medexos',
				'seo_description' => 'Request the 135-page Medexos plastic surgery instruments catalogue. Wholesale Supercut & TC scissors, rhinoplasty tools, needle holders, and forceps.',
				'focus_keyword'   => 'plastic surgery instruments supplier',
				'groups'          => array(
					'Dissecting & Undermining Scissors (pp. 01–24) — Iris, Stevens, Lexer, Knapp, Mayo, Metzenbaum, Kaye, Gorney, and blepharoplasty in Standard, Supercut, TC & Supercut Plus',
					'Needle Holders & Forceps (pp. 25–39+) — Crile-Wood, Mayo-Hegar, Neivert, Bozemann, Obwegeser-Gillies TC needle holders, tissue & hemostatic forceps',
					'Chisels, Elevators & Marking / Measuring Instruments (pp. 77–92) — Precision osteotomes, periosteal elevators, calipers, and markers',
					'Rhinoplasty & Brow Lift Instruments (pp. 93–110+) — Heymann, Fomon, Walter, Cottle, Converse, and Fanous cartilage & nasal surgery patterns',
				),
				'checklist'       => array(
					'Identify edge grade required on scissors (Standard, Supercut micro-serrated, Tungsten Carbide, or Supercut Plus)',
					'Record exact MPC/MPS/MPJ/MPAM/MPAN catalogue code, length (cm/in), and straight vs. curved blade',
					'Confirm jaw insert specification (TC vs. standard) on needle holders and wire-cutting scissors',
					'Group items by procedure tray (rhinoplasty, blepharoplasty, facelift, or general) for bulk quotation',
				),
				'related_guides'  => array('surgical-instrument-buying-guide', 'surgical-instrument-documentation-guide'),
			),
			'retractor-systems' => array(
				'title'           => 'Retractor Systems',
				'short_title'     => 'Retractor Systems',
				'pdf'             => 'Retractors-System-Catalogue.pdf',
				'pdf_url'         => 'https://medexossurgical.com/wp-content/uploads/2026/11/Retractors-System-Catalogue.pdf',
				'cover'           => 'covers/retractor-systems.jpg',
				'pages_count'     => '18-page edition',
				'code_series'     => 'Medexos Retractor Series',
				'description'     => 'Self-retaining surgical retractor frames, ratcheted spreader arms, articulated blade holders, and modular exposure components for specialist theatre setups.',
				'seo_title'       => 'Surgical Retractor Systems Supplier & Catalogue | Medexos',
				'seo_description' => 'Request the Medexos surgical retractor systems catalogue. Self-retaining frames, blades, clamps, and modular components for hospitals and distributors.',
				'focus_keyword'   => 'surgical retractor systems supplier',
				'groups'          => array(
					'Self-Retaining Retractor Frames & Ratcheted Spreaders — Rigid surgical exposure frames engineered for controlled retraction',
					'Articulated Blade Holders & Locking Clamps — Wing-nut and cam-lock blade carriers allowing angle and depth positioning',
					'Interchangeable Retractor Blades & Hooks — Procedure-specific blades for deep, narrow, and angled operative corridors',
					'Complete Theatre Retractor Sets & Spare Components — Full tray assemblies plus individually quotable replacement blades and locks',
				),
				'checklist'       => array(
					'Specify whether you need a complete retractor system set or replacement blades/clamps',
					'Confirm surgical specialty corridor (spinal, orthopedic, abdominal, or specialty exposure)',
					'Request written component compatibility confirmation when ordering parts for an existing frame',
					'Include required blade depths, widths, and total tray quantities in your quotation enquiry',
				),
				'related_guides'  => array('orthopedic-spinal-and-retractor-buying-guide', 'surgical-instrument-documentation-guide'),
			),
			'veterinary-orthopedic-implants' => array(
				'title'           => 'Veterinary Orthopedic Implants',
				'short_title'     => 'Veterinary Orthopedic',
				'pdf'             => 'Veterinary-Orthopedic-Implants.pdf',
				'pdf_url'         => 'https://medexossurgical.com/wp-content/uploads/2026/11/Veterinary-Orthopedic-Implants.pdf',
				'cover'           => 'covers/veterinary-orthopedic-implants.jpg',
				'pages_count'     => '18-page edition',
				'code_series'     => 'MI-TTAC / MI-TTAP / MI-STP / MI-CL',
				'description'     => 'Titanium TTA cages, plates and forks, break-off bone anchors, tubular and buttress fixation plates, angled blade plates, cervical plates, and cortical/cannulated screws.',
				'seo_title'       => 'Veterinary Orthopedic Implants Wholesale & Catalogue | Medexos',
				'seo_description' => 'Request the Medexos veterinary orthopedic implants catalogue. Titanium TTA cages, TTA plates, bone plates, and cortical/cannulated screws for vet distributors.',
				'focus_keyword'   => 'veterinary orthopedic implants wholesale',
				'groups'          => array(
					'Titanium TTA System — Standard & Cut-to-Length TTA Cages (for 2.4 mm screws), TTA & Long TTA Plates (2–6+ holes), TTA Forks, and Break-Off Bone Anchors',
					'Tubular & Special Fixation Plates — Semi-tubular (4.5/6.5 mm), quarter-tubular & adaptation mini-fragment (2.7 mm), spoon, cobra head, tibial, and buttress plates',
					'Angled Blade & DHS/DCS Implants — 95° condylar plates, 130° angled blade plates, lag screws (50 mm–145 mm), and Caspar cervical spine fixation plates',
					'Veterinary Bone Screws — 3.0 mm cannulated screws (8 mm–40 mm) and 3.5 mm cortical screws (8 mm–60 mm, 1.75 mm thread)',
				),
				'checklist'       => array(
					'Specify implant family by MI code prefix (MI-TTAC, MI-TTAP, MI-STP, MI-QTP, MI-CD, or MI-CL)',
					'Confirm hole count, left/right orientation, cage width/length, and matching screw diameter (2.4 mm, 2.7 mm, 3.0 mm, 3.5 mm, 4.5 mm, or 6.5 mm)',
					'Clarify material requirement (titanium vs. stainless steel) and whether matching instrumentation is needed',
					'Provide veterinary clinic or regional distributor forecast quantities for bulk pricing',
				),
				'related_guides'  => array('surgical-instrument-buying-guide', 'surgical-instrument-distributor-guide'),
			),
		);
	}
}

/**
 * Resolves a plugin asset URL (catalogue covers, guide stylesheet).
 *
 * @param string $path Relative asset path under assets/.
 * @return string
 */
if (!function_exists('medexos_asset_url')) {
	function medexos_asset_url($path) {
		return MEDEXOS_MU_CORE_URL . '/assets/' . ltrim((string) $path, '/');
	}
}

/**
 * Returns the server-approved PDF URL for a validated catalogue slug.
 * Never accepts or reads any URL from browser POST/GET input.
 *
 * @param string $slug Validated catalogue slug.
 * @return string Empty string if slug is unknown or unconfigured.
 */
function medexos_core_get_approved_pdf_url($slug) {
	$all  = medexos_catalogues();
	$slug = sanitize_key((string) $slug);

	if (!isset($all[$slug])) {
		return '';
	}

	// Administrators can select a replacement PDF without a server-side fetch.
	$override = trim((string) get_option('medexos_pdf_' . $slug, ''));
	$parts = wp_parse_url($override);
	if (filter_var($override, FILTER_VALIDATE_URL) && in_array($parts['scheme'] ?? '', array('https', 'http'), true) && !isset($parts['user'])) {
		return $override;
	}

	// The plugin registers the packaged PDF by filename without creating attachments.
	$pdf_file = basename($all[$slug]['pdf'] ?? '');
	if ($pdf_file !== '' && is_readable(MEDEXOS_MU_CORE_DIR . '/assets/pdf/' . $pdf_file)) {
		return medexos_asset_url('pdf/' . rawurlencode($pdf_file));
	}

	return (string) ($all[$slug]['pdf_url'] ?? '');
}

/** A single server-side convention maps approved catalogue keys to viewer pages. */
function medexos_core_catalogue_viewer_url($slug) {
	if (!isset(medexos_catalogues()[$slug])) {
		return '';
	}
	$viewer_slug = $slug . '-catalogue-viewer';
	$page = get_page_by_path($viewer_slug, OBJECT, 'page');
	if (!$page || $page->post_status !== 'publish' || $page->post_password ||
		get_post_meta($page->ID, '_medexos_release_slug', true) !== $viewer_slug) {
		return '';
	}

	return (string) get_permalink($page);
}

/**
 * Returns Rank Math SEO metadata for all 11 site pages, 7 commercial catalogue
 * pillar pages, and the 4 existing supporting buying guides.
 *
 * @return array<string, array<string, mixed>>
 */
function medexos_core_seo_registry() {
	$catalogues = medexos_catalogues();
	$pages      = array(
		'home' => array(
			'Surgical Instruments Supplier & Manufacturer | Medexos',
			'Explore seven Medexos surgical instrument catalogues for human healthcare and veterinary specialties. Request catalogues or B2B wholesale quotations directly.',
			'surgical instruments supplier',
		),
		'who-we-are' => array(
			'About Medexos Surgical Enterprises | Sialkot Manufacturer',
			'Learn about Medexos Surgical Enterprises in Sialkot, Pakistan—our surgical instrument portfolio, quality approach, and direct B2B and clinical support.',
			'Medexos Surgical Enterprises',
		),
		'for-professionals' => array(
			'Surgical Instruments for Healthcare Professionals | Medexos',
			'Browse Medexos surgical instrument catalogues by specialty for human and veterinary practice. Request item specifications, catalogues, or direct clinical support.',
			'surgical instruments for professionals',
		),
		'for-b2b-sales' => array(
			'B2B Surgical Instruments Wholesale & OEM Supply | Medexos',
			'Partner with Medexos Surgical for bulk wholesale orders, distributor catalogue supply, and custom specification enquiries across seven surgical ranges.',
			'B2B surgical instruments wholesale',
		),
		'b2b-partnerships' => array(
			'Surgical Instrument Distributor Partnerships | Medexos',
			'Start a commercial distribution partnership with Medexos Surgical Enterprises. Share your target markets, priority ranges, and volume forecasts for evaluation.',
			'surgical instrument distributor',
		),
		'quality' => array(
			'Surgical Instrument Quality & Documentation | Medexos',
			'Review Medexos quality practices, instrument material specifications, and how procurement teams request product documentation against quoted references.',
			'surgical instrument quality documentation',
		),
		'portfolio' => array(
			'Surgical Instrument Catalogues & Downloads | Medexos',
			'Browse and request all seven Medexos surgical instrument catalogues: orthopedic spinal, ophthalmic, laryngoscopes, liposuction, plastic surgery, retractors, and vet.',
			'surgical instrument catalogues',
		),
		'contact' => array(
			'Contact Medexos Surgical Enterprises | Request Quote',
			'Contact Medexos Surgical Enterprises in Sialkot by phone, email, WhatsApp, or enquiry form for catalogue requests, bulk orders, and commercial quotations.',
			'contact Medexos Surgical',
		),
		'legal-notice' => array(
			'Legal Notice | Medexos Surgical Enterprises',
			'Website publisher and legal notice details for Medexos Surgical Enterprises.',
			'Medexos legal notice',
		),
		'privacy-policy' => array(
			'Privacy Policy | Medexos Surgical Enterprises',
			'Privacy notice explaining how Medexos Surgical Enterprises handles website and catalogue enquiry details.',
			'Medexos privacy policy',
		),
		'terms-and-conditions' => array(
			'Terms and Conditions | Medexos Surgical Enterprises',
			'Commercial terms and conditions for enquiries and supply by Medexos Surgical Enterprises.',
			'Medexos terms and conditions',
		),
	);

	foreach ($catalogues as $slug => $item) {
		$pages[$slug] = array(
			$item['seo_title'],
			$item['seo_description'],
			$item['focus_keyword'],
		);
	}

	$guides = array(
		'surgical-instrument-buying-guide' => array(
			'Surgical Instrument Buying Guide',
			'Build a clearer surgical instrument enquiry by matching catalogue references, specifying variants, and requesting the documentation your team needs.',
			'surgical instrument buying guide',
			'A useful purchasing enquiry starts with a precise instrument reference. Use this guide to turn a general list into a request Medexos can review item by item.',
			array('Select the range', 'Record the exact reference', 'Confirm variants and quantities', 'Request a written quotation'),
			array(
				'Start with the relevant catalogue' => 'Separate your list by specialty. Ophthalmic instruments, laryngoscopes and retractor systems each have their own catalogue. Record the catalogue page and item code when available. If you have a reference from another supplier, share it as a reference and ask for a written comparison.',
				'Describe the variant'              => 'Capture dimensions, configuration and any packaging requirements that matter to your order. If your team supplied a photograph, include it alongside the written specification. Ask us to identify which details need confirmation before ordering.',
				'Make the quote easy to compare'    => 'Use one row per item and include quantities, destination and required delivery date. Ask the supplier to identify substitutions, exclusions and pending details on the quotation so your team can compare offers on the same basis.',
				'What if I only have an instrument name?' => 'Send the name and any available item code, image or dimensions. Ask for the closest catalogue reference and confirm the differences before approving an order.',
			),
			array(
				'portfolio'                   => 'Browse all seven instrument catalogues',
				'plastic-surgery-instruments' => 'Plastic Surgery Instruments catalogue',
				'ophthalmic-instruments'      => 'Ophthalmic Instruments catalogue',
				'for-professionals'           => 'Information for professionals',
				'contact'                     => 'Send a product enquiry',
			),
		),
		'orthopedic-spinal-and-retractor-buying-guide' => array(
			'Orthopedic Spinal & Retractor Buying Guide',
			'Prepare an orthopedic spinal or retractor enquiry with item references, component lists, and written confirmation of compatibility.',
			'spinal instruments procurement',
			'When ordering specialist instruments, write down exactly which components you need and ask your supplier to confirm the proposed configuration.',
			array('Choose a category', 'List components separately', 'Confirm compatibility', 'Approve the written specification'),
			array(
				'Choose the right starting point'            => 'Use the Orthopedic Spinal Instruments catalogue for spinal instrument enquiries. Use the Retractor Systems catalogue when you need a retractor system or want to ask about individual components.',
				'Separate complete sets from replacement parts' => 'State whether you are requesting a complete set, an individual item or a replacement component. For an existing system, include the model and component reference as well as any drawings or dimensions available.',
				'Request compatibility confirmation'         => 'A similar-looking fitting does not establish compatibility. Ask the supplier to confirm the exact range, variant and connection details in writing and have the proposed configuration reviewed by the responsible team.',
				'Can I request a component without ordering a whole set?' => 'Send the item reference and quantity and ask which components can be quoted individually. Availability depends on the specific item.',
			),
			array(
				'orthopedic-spinal-instruments' => 'Orthopedic Spinal Instruments catalogue',
				'retractor-systems'             => 'Retractor Systems catalogue',
				'portfolio'                     => 'View all seven catalogues',
				'contact'                       => 'Discuss your specification',
			),
		),
		'surgical-instrument-documentation-guide' => array(
			'Surgical Instrument Documentation Guide',
			'Create a product documentation checklist for a surgical instrument enquiry, including item identification, labelling and supporting records.',
			'surgical instrument documentation',
			'Help your quality and procurement teams review the same product information by requesting documentation against the exact item references in your quotation.',
			array('Identify the item', 'List required documents', 'Match records to the quotation', 'Record open questions'),
			array(
				'Identify the scope of your request'      => 'Share the catalogue reference, the quoted variant and the intended destination market. If the quotation includes multiple product families, identify which documents you need for each family rather than requesting a generic company pack.',
				'Ask for product-specific information'    => 'Where relevant, ask for the product specification, labelling or packaging details and any applicable instructions or supporting records. Ask which documents are available for the quoted item and which require a separate enquiry.',
				'Review document scope before approval'   => 'Check the product identification, issue date and stated scope against your procurement requirements. Have your responsible team review market-specific and institutional requirements before approving a purchase.',
				'How do I request updated documents?'     => 'Send the item reference and the document version or date you already have, then ask whether a newer version is available.',
			),
			array(
				'quality'                        => 'Quality and documentation enquiries',
				'portfolio'                      => 'Find your catalogue reference',
				'veterinary-orthopedic-implants' => 'Veterinary Orthopedic Implants catalogue',
				'contact'                        => 'Request product information',
			),
		),
		'surgical-instrument-distributor-guide' => array(
			'Surgical Instrument Distributor Guide',
			'Prepare a distribution enquiry with target instrument ranges, destination markets, volumes, and documentation requirements for Medexos.',
			'surgical instrument distributor guide',
			'A distribution enquiry is easier to review when it explains your market and priorities and identifies the instrument ranges you want to assess first.',
			array('Define the market', 'Shortlist the ranges', 'Share forecast quantities', 'Agree an evaluation plan'),
			array(
				'Describe your market and channels'         => 'Tell Medexos which markets you serve, the types of customers you supply, and the instrument categories you want to assess. For a market-specific request, include the destination and your documentation requirements at the outset.',
				'Start with an item-level shortlist'        => 'Choose a manageable range for the first discussion. Include item references and separate the quantities you want priced now from any estimates for future orders.',
				'Clarify priorities before comparing offers' => 'State whether your focus is product availability, packaging, technical information or the proposed ordering schedule. Ask for written confirmation of which requirements the supplier can meet for the shortlisted products.',
				'Where should I start if I need several ranges?' => 'Browse the catalogue overview, pick your priority categories, and send one enquiry identifying which items need an immediate response and which are for later evaluation.',
			),
			array(
				'for-b2b-sales'                    => 'B2B and sales enquiries',
				'b2b-partnerships'                 => 'Distribution partnerships',
				'laryngoscopes'                    => 'Laryngoscopes catalogue',
				'liposuction-cannulas-accessories' => 'Liposuction Cannulas & Accessories catalogue',
				'portfolio'                        => 'Browse all seven catalogues',
				'contact'                          => 'Contact Medexos',
			),
		),
	);

	return array(
		'pages'  => $pages,
		'guides' => $guides,
	);
}
