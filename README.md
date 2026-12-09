# Medexos Surgical WordPress release

Medexos 2.0.10 ships a WordPress theme and one regular Core plugin with a dashboard demo importer. It includes the approved Medexos designs, 29 Elementor pages, reusable blocks, shared layouts, catalogue email delivery, contact and quotation forms, optional Rank Math integration and the existing-site updater.

## Install on staging

1. Upload [the theme ZIP](dist/medexos-surgical.zip) through **Appearance → Themes → Add New** and activate it.
2. Upload [the regular Core plugin ZIP](dist/medexos-core.zip) through **Plugins → Add New** and activate it. Activate Elementor Free.
3. Open **Appearance → Medexos Setup** and click **Import Demo**. On an existing site, take a backup and review the dry run first.
4. Review the site, configure your mail transport and verify inbox delivery before a live launch.

The [staging runbook](RELEASE-SETUP.md) covers the dashboard importer, preserving edits, legacy MU migration, shared layout editing, SMTP and rollback. The [catalogue verification report](docs/CONTENT-AND-QA-2.0.5.md) records the seven live PDFs and the source reference review.

## Development

Run `npm run dev` for the static development preview. Use `npm run release` to rebuild the installable ZIPs and generated Elementor data, then run `npm run lint` and `npm run build`. The dashboard importer uses the packaged release manifest. The WXR XML and Elementor JSON files in the repository are retained for exchange and maintenance workflows.
