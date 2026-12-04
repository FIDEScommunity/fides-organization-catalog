# FIDES Organization Catalog

Centralized overview of organizations in the FIDES ecosystem and their roles across wallets, issuers, credentials, and relying parties.

## Contribute with your AI agent

You can add or edit a listing yourself, or let your AI coding agent (Cursor, Claude Code, Codex, Copilot) do it and open a pull request.

1. Fork this repository and open it in your agent.
2. Ask it, for example: *"Read `AGENTS.md` and add or edit a listing for Acme Identity (use your own organization name). Validate it and prepare a pull request."*
3. The agent follows [`AGENTS.md`](AGENTS.md): it edits only `community-catalogs/<slug>/organization-catalog.json`, validates against the schema, and writes the PR description with sources.
4. A maintainer reviews every pull request before it is merged.

Review what the agent wrote before you submit. You are responsible for the accuracy of the data.

> Listings managed through the FIDES WordPress forms are overwritten on sync, so change those through the form instead.

## Changelog

### 1.10.1

- Hide Contact footer on Community org modals when tier UI is on (matches wallet modal and Community listing badge).
- Deploy with fides-community-tools-tiles ≥ 1.8.5; sync `assets/lib/fides-catalog-ui.*` from tiles when releasing.

### 1.10.0

- Contact: `contact.email` replaces `contactUrl`; modal Contact button uses `mailto:` (shared `FidesCatalogUI`).
- WordPress submission form: public Contact email field (distinct from submitter review email).
- Ecosystem roles: EUDI Wallet Intermediary, eIDAS Trust Service Provider, Trust Infrastructure Provider.
- Deploy with fides-community-tools-tiles ≥ 1.8.4; sync `assets/lib/fides-catalog-ui.*` from tiles when releasing.

### 1.9.0

- Organization modal redesign: wallet-style hero with inline description; Pro-only media block (videos + images) in hero.
- Modal footer with Contact and Book a Meeting buttons (`contactUrl` / `bookMeetingUrl`) via shared `FidesCatalogUI`.
- WordPress submission form: contact URL fields, Pro media section, Offerings terminology, Certifications layout tweaks.
- Filter sidebar hides zero-count options unless currently selected.
- Schema, crawler, and public API updated for `media`, `ecosystemRoleCodes`, and contact v2.
- Deploy with fides-community-tools-tiles ≥ 1.8.2; sync `assets/lib/fides-catalog-ui.*` from tiles when releasing.
- Keep `fides_catalog_tier_ui_enabled` off until tier go-live (`docs/catalog-tier-go-live-checklist.md`).

### 1.8.1

- Honors master switch `fides_catalog_tier_ui_enabled` (Settings → FIDES Catalog SEO, default **off**). Until enabled: no Official badges/filter, website shown when present in JSON, legacy edit access for signed-in users.
- See `docs/catalog-tier-go-live-checklist.md` for go-live order.

### 1.8.0

- Mobile organization modal header: meta row (country · website) spans full width under action buttons; compact OFFICIAL badge; FIDES Supporter badge hidden on mobile.
- Website URL shown only for Pro/Official accounts (header and Organization details accordion); fixes non-Pro listings leaking website in details.
- Catalog tier / edit-access integration with fides-community-tools-tiles ≥ 1.7.8 (`Fides_Catalog_Org_Tier`, modal edit pencil gating).
- Asset enqueue versions aligned with plugin header via `FIDES_ORG_CATALOG_VERSION` (was stale `1.5.x` fallbacks).
- Deploy together with fides-community-tools-tiles ≥ 1.7.8; sync `assets/lib/fides-catalog-ui.*` from tiles when releasing.

### 1.5.0

- Certification filter is now two levels deep: under a parent certification (QTSP, DIACC) you can also filter on its sub-options — QTSP qualified trust services and DIACC PCTF components — with per-option result counts.
- Sub-options are collapsed by default behind a "Show N options" toggle and auto-expand when one is selected. Filter semantics: OR across families, and within a family the org must have the certification plus at least one selected sub-option (parent-only selects all).
- Readable labels for all QTSP trust service codes (no more raw `Q_*` codes) and long-label wrapping in the filter sidebar.

### 1.4.0

- Added a new `diacc` certification type (DIACC Certified under the Pan-Canadian Trust Framework). Modeled like QTSP: one "DIACC Certified" entry with certified PCTF components (`digital_wallet`, `verified_person`, `privacy`), each with optional Level of Assurance and its own proof link.
- Schema, TypeScript types, and crawler aggregation updated to carry `certifications[].details.components[]`.
- Catalog UI: DIACC badge on cards/list rows, and a certifications-accordion row where each component doubles as a proof button (shield icon + "Proof" + external-link).
- Linked DIACC certifications to Vaultie, FCT, Treefort, FraudFighter and Credivera.

### 1.3.8

- WordPress plugin version bump to `1.3.8`.
- KPI cards in the catalog UI now recalculate from the currently filtered/search result set.
- KPI values now update live during grid-only refreshes (search/filter), without introducing KPI quick-filter click behavior.

## The catalog is available as:

| Channel | URL |
|---------|-----|
| GitHub data | [`data/aggregated.json`](data/aggregated.json) |
| Public API | [See API docs](docs/API.md) |
| WordPress plugin | [`wordpress-plugin/`](wordpress-plugin/) |

## How it works

Organizations can be added or updated in two ways — **WordPress forms** (recommended on [fides.community](https://fides.community)) or **GitHub Pull Requests**. Both produce JSON under `community-catalogs/<org-slug>/`.

1. **Contributions** — submit/update forms with moderation, or direct PRs to `community-catalogs/`
2. **Crawler** — aggregates all sources, matches organizations against the wallet, issuer, credential, and RP catalogs, and writes `data/aggregated.json`
3. **WordPress plugin** — renders cards, filters, and a detail modal with the FIDES Ecosystem Explorer
4. **Serverless API** — query endpoint deployed on Vercel with OpenAPI and Swagger UI

## Add or Update Your Organization

### Option A — WordPress forms (recommended)

1. **Sign in** on [fides.community](https://fides.community) and open the organization **submit** or **update** form page.
2. Complete the form and submit. A maintainer reviews under **Tools → Catalog Submissions**.
3. After **Publish**, data syncs to this repo via GitHub Actions and the public catalog updates.

Shortcodes (site operators): `[fides_organization_submit_form]`, `[fides_organization_update_form]`. Configure the update form URL under **Settings → FIDES Organization Catalog** so the modal pencil links work.

**Governance:** [fides-community-tools-tiles/docs/CATALOG-SUBMISSION-GOVERNANCE.md](https://github.com/FIDEScommunity/fides-community-tools-tiles/blob/main/docs/CATALOG-SUBMISSION-GOVERNANCE.md) — §14 (CI), §15 (deploy).

**Pro listings:** linked WordPress accounts export richer fields (`catalogTier: Pro`). See [docs/catalog-tier-go-live-checklist.md](docs/catalog-tier-go-live-checklist.md).

Folder-level notes: [community-catalogs/README.md](community-catalogs/README.md).

### Option B — GitHub Pull Request

1. Fork this repository
2. Create `community-catalogs/<your-org>/organization-catalog.json` following the [schema](schemas/organization-catalog.schema.json):

```json
{
  "$schema": "https://fides.community/schemas/organization-catalog/v1",
  "organization": {
    "id": "org:your-org",
    "name": "Your Organization",
    "website": "https://example.com",
    "country": "NL"
  }
}
```

3. Submit a pull request — the **validate** workflow checks your JSON against the schema
4. After merge, the **crawl** workflow regenerates the aggregated data automatically

Verified **QTSP** entries are imported from the EU Trust List (`import-qtsp`) — do not overwrite them in PRs.
UIDAI **OVSE** registrations are imported from the public UIDAI list (`import-ovse`) — do not hand-edit those certification blocks.

### CI: validate and crawl

- **Validate** — runs on push/PR when catalog or schema files change; checks JSON Schema + runs unit tests
- **Crawl** — runs on push to `main`, daily at 06:00 UTC, and via manual dispatch; regenerates `data/aggregated.json` and commits
- **WP Submissions Sync** — imports published WordPress submissions into `community-catalogs/`, then crawls (see `.github/workflows/wp-submissions-sync.yml`)
- **QTSP Sync** — weekly import from the EU eIDAS Trust List
- **OVSE Sync** — monthly import of UIDAI Offline Verification Seeking Entities
- **Check links** — runs weekly (Monday 08:00 UTC); validates all website and logo URLs

## Seed from existing catalogs

To bootstrap `community-catalogs/` from existing FIDES catalogs (wallet, issuer, RP, credential):

```bash
npm run seed
```

This reads provider/organization data from sibling catalog repositories and generates one JSON file per unique organization. Existing files are not overwritten.

## Development

```bash
npm install
npm run validate    # Schema validation
npm test            # Unit tests
npm run crawl       # Regenerate aggregated data
npm run check-links # Validate URLs
npm run check:scaling # Payload growth gate check
```

### Wallet connector role code switch

The crawler always writes `ecosystemRoles.walletConnectors` and `stats.withWalletConnectors`.
The role code `wallet_connector_provider` in `ecosystemRoleCodes` is **opt-in** and **off by default**, because
plugin 1.18.x renders unknown role codes as raw strings. Enable it only once production runs plugin ≥ 1.19.0:

```bash
FIDES_INCLUDE_WALLET_CONNECTOR_ROLE_CODE=1 npm run crawl
```

In GitHub Actions, set the repository variable `FIDES_INCLUDE_WALLET_CONNECTOR_ROLE_CODE` to `1` (Settings → Secrets and variables → Actions → Variables); all crawl workflows pass it through.

### WordPress submissions sync (maintainers / local)

After an admin **publishes** a submission on utrecht-demo:

```bash
npm run wp-sync:local
```

This imports published entries from `http://utrecht-demo.local`, validates schema, rebuilds `aggregated.json`, and syncs the plugin folder to Local.

Dry-run only:

```bash
FIDES_CATALOG_SECRET=$(php scripts/read-wp-catalog-secret.php) npm run import-wp-submissions
```

Production CI uses `.github/workflows/wp-submissions-sync.yml` (`WP_EXPORT_URL` + `WP_INVALIDATE_SECRET`).

**Canonical docs:** `fides-community-tools-tiles/docs/CATALOG-SUBMISSION-GOVERNANCE.md` — §14 (CI workflow + pitfalls), §15 (production deploy), §16 (new catalog checklist).

## Deployment

Before production go-live for **Community / Pro** tier labels (`catalogTier`), read the [catalog tier go-live checklist](docs/catalog-tier-go-live-checklist.md). Missing `catalogTier` in JSON defaults to **Pro** behaviour until orgs are re-exported from WordPress and crawled.

## Performance scaling gate

Before large catalog imports/releases, run:

```bash
npm run check:scaling
npm run check:scaling -- --target-count=400
```

This reports current and projected payload size (raw + gzip) and classifies status as green/orange/red with a recommended next step.

For the full release protocol and migration triggers (when to move to server-side paging/filtering), see [`docs/performance-scaling-test-protocol.md`](docs/performance-scaling-test-protocol.md).

## Public API (v2)

The API is deployed on Vercel at the project's Vercel URL.

- `GET /api/public/organization` — List/search/filter organizations
- `GET /api/public/api-docs` — OpenAPI 3.1 spec (JSON)
- `/swagger.html` — Interactive Swagger UI

See [docs/API.md](docs/API.md) for the full API contract and design choices.

## Schema

See [`schemas/organization-catalog.schema.json`](schemas/organization-catalog.schema.json).

The ID convention is `org:<code>` where `<code>` matches the directory name in `community-catalogs/` (lowercase, alphanumeric + hyphens).

## Phased development

- **Phase 1** (done): Standalone catalog that *reads* from other catalogs. Organization data used to be inline in wallet, issuer, RP, and credential catalogs.
- **Phase 2** (done): Wallet, issuer, RP, and credential community catalogs reference this catalog via **`orgId`**; inline `organization` / `provider` blocks are no longer used there. Crawlers resolve display fields (name, logo, contact, etc.) from `data/aggregated.json` here.
- **Phase 3** (done): WordPress submission export → `import-wp-submissions` → community-catalogs → crawl.

## License

Apache-2.0
