// Medexos procurement guidance for individual catalogues and buying guides.
export const PROCUREMENT_CONTENT = {
	'orthopedic-spinal-instruments': ['Specify the bone punch or rongeur reference', [
		['Identify the cutting geometry', 'Record the catalogue code, bite width, shaft length and jaw angle. For Kerrison and laminectomy patterns, distinguish upward- and downward-cutting variants in the quotation list.'],
		['Distinguish footplate and ejector patterns', 'Use the catalogue’s distinct entries for thin-footplate cervical punches, Clean Wave ejector patterns and disc rongeurs. Send the reference for the exact variant, alongside any drawing or existing instrument code you want compared.', 'Read the spinal and retractor buying guide', '/orthopedic-spinal-and-retractor-buying-guide/'],
	]],
	'ophthalmic-instruments': ['Compare references by working tip', [
		['Describe the selected pattern', 'Start with the catalogue code and record details such as straight or curved form, tip dimensions and instrument length wherever the catalogue distinguishes them.'],
		['Keep variants on separate lines', 'The titanium ophthalmic catalogue groups instruments by pattern, including fine forceps, scissors and iris or lens manipulators. List the exact model and working-end details for each line, even where several instruments have a similar name.'],
	]],
	laryngoscopes: ['Confirm the blade and handle combination', [
		['Identify the complete combination', 'The PDF separates Macintosh, Miller, integrated Macintosh and McCoy Flexi-Tip entries. Specify the blade pattern and size, the handle reference and the lighting type. State whether you want an individual component or a set.'],
		['Check a replacement against your existing system', 'Supply the model and connector details of the equipment already in use. Ask for written confirmation of the proposed combination before ordering replacement components.'],
	]],
	'liposuction-cannulas-accessories': ['Write a cannula and accessories enquiry', [
		['Record shaft and tip details', 'Use the catalogue code and describe the required shaft length, diameter and port pattern. Keep different configurations on separate quotation lines.'],
		['Identify the connection', 'The contents distinguish connectors, handles and cannulas. If you are asking for more than one component, list the MLC code for each and state the equipment each connection must match. Ask for confirmation of that exact pairing.'],
	]],
	'plastic-surgery-instruments': ['Compare instruments within a pattern', [
		['Start with the catalogue illustration', 'Match the individual reference and note the working-end shape, length, curvature or finish that distinguishes the item on the catalogue page.'],
		['Describe your set line by line', 'Use each individual catalogue reference when preparing a set list. For example, record a nasal retractor separately from a flap retractor. Mark any proposed alternative and ask for confirmation of its shape and dimensions.'],
	]],
	'retractor-systems': ['Confirm system and blade references', [
		['Identify the assembly', 'For a rib spreader, record the pattern and the complete MSR code. Where a table offers aluminium and steel versions or different sizes, specify the listed variant. For a modular enquiry, list the frame and each required blade or accessory separately.'],
		['Check parts against the system you have', 'For a replacement or expansion, supply the system model and existing part code. Request written confirmation that the proposed parts match your configuration.'],
	]],
	'veterinary-orthopedic-implants': ['Prepare a veterinary implant enquiry', [
		['Send the plate and screw references together', 'Identify the plate family, such as the narrow or broad bone plate entry, and give the complete code and size. List the screw or matching accessory separately and ask for written confirmation of the exact combination.'],
		['Ask for documentation on the specific combination', 'Identify any matching instruments or accessories in the enquiry and ask which documents are available for the exact references and destination you are reviewing.'],
	]],
	'surgical-instrument-buying-guide': ['Keep a record your team can review', [
		['Use one line per variant', 'Keep a separate line for each length, working end and quantity, even when items share a similar name. Attach the page or figure if a table does not identify the variant clearly.'],
		['Record open questions', 'Mark any differences between your reference and the suggested catalogue item. Before approving the quote, check that the supplier has resolved those differences and that the stated finish, material and required documents match your list.'],
	]],
	'orthopedic-spinal-and-retractor-buying-guide': ['Keep instrument references and system components distinct', [
		['Record the rongeur as a complete reference', 'Include the bite, shaft, cutting direction and footplate pattern where applicable so the item can be compared against the catalogue.'],
		['List retractor components by system', 'Separate complete retractors from replacement parts. Use the full MSR reference and listed variant when available, and supply the existing frame or component details when a replacement must match.', 'Browse retractor systems', '/retractor-systems/'],
	]],
	'surgical-instrument-documentation-guide': ['Match documentation to the purchase line', [
		['Name the document you need', 'Tell the supplier whether the request concerns a declaration, a specification, a traceability record or packaging information. Include the item and destination for the requested document.'],
		['Record what has been confirmed', 'Record the document title, revision date and covered models. Before approval, compare the scope with the quotation line and destination. Ask which instructions apply to the quoted model if the file covers a broader product family.'],
	]],
	'surgical-instrument-distributor-guide': ['Separate initial demand from a repeat-order forecast', [
		['Make the trial order clear', 'List which items and quantities are for samples or an initial order, and specify the market and customers you intend to serve.'],
		['Discuss later requirements separately', 'Separate the forecast from the initial order, then specify the packaging, language, labelling and documentation requirements for the intended market. Ask which details can be confirmed for the catalogue item and which would need a separate feasibility review.', 'Discuss distribution', '/b2b-partnerships/'],
	]],
};

export function renderProcurementContent(slug, escape, arrowSvg = '') {
	const entry = PROCUREMENT_CONTENT[slug];
	if (!entry) return '';
	const [heading, cards] = entry;
	const articles = cards.map(([title, detail, label, url]) =>
		`<article class="spec-group-card"><h3>${escape(title)}</h3><p>${escape(detail)}</p>${url ? `<a class="card-link" href="${escape(url)}">${escape(label)}${arrowSvg ? ` ${arrowSvg}` : ''}</a>` : ''}</article>`
	).join('');
	return `<section class="subpage-section compact"><h2>${escape(heading)}</h2><div class="spec-group-grid">${articles}</div></section>`;
}
