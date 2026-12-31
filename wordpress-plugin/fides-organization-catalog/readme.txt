=== FIDES Organization Catalog ===
Contributors: fidescommunity
Requires at least: 5.0
Tested up to: 6.7
Stable tag: 1.20.4
License: Apache-2.0
License URI: https://www.apache.org/licenses/LICENSE-2.0

Interactive organization catalog with filters, ecosystem explorer, and SSR/SEO when fides-community-tools-tiles is active.

== Description ==

Displays the FIDES Organization Catalog — organizations in the global digital identity and verifiable credentials ecosystem.

Organizations add and update their listing on fides.community via WordPress submission forms (recommended), or contribute JSON via GitHub Pull Requests. Published data syncs to the community catalog repository.

**Submission forms (logged-in users, requires fides-community-tools-tiles):**

* `[fides_organization_submit_form]` — add a new organization (moderated before publish)
* `[fides_organization_update_form]` — suggest changes (`?org=` pre-selects from modal pencil)

Configure the update form page URL under **Settings → FIDES Organization Catalog**.

**Catalog shortcode:** `[fides_organization_catalog]`

**Homepage showcase shortcode:** `[fides_organization_showcase]`

Renders a server-side carousel of organizations connected to documented use
cases. Supports `cards`, `catalog_url`, and `show_profile_cta` attributes.

= 1.18.6 =
* Redeploy marker for TS11 credential alias resolution; align FIDES_ORG_CATALOG_VERSION with the plugin header (tiles ≥ 1.13.32).

= 1.18.5 =
* Sync shared catalog UI for credential attestation-type alias resolution (tiles ≥ 1.13.32).

== Changelog ==

= 1.20.4 =
* Overview pagination: an unfiltered follow-on page (?catalog_page=2) is indexable and has its own canonical and og:url. Search, filter and sort addresses stay noindex. Needs FIDES Community Tools Tiles 1.13.90.

= 1.20.3 =
* Logged-out Add and Update forms show a compact sign-in card with a visible heading and button.

= 1.20.2 =
* Below 1024px the overview hides Add an organization and Update an organization and shows a short note to use a desktop or laptop. Contribute buttons stay on one row when they fit and otherwise stack at the same width.

= 1.20.1 =
* The overview hides its generated Add or update card when the page has [fides_catalog_contribute catalog="organizations"].

= 1.20.0 =
* Add and update forms use H2 for Overview, Find an organization and the accordion sections. The hidden Media heading is gone.
* On a narrow screen the overview shows the same Learn more destination as on desktop.

= 1.20.0-pilot.7 =
* Add and update forms: the breadcrumb is one horizontal line again on themes that number lists.

= 1.20.0-pilot.6 =
* Filter groups on the overview have the same side inset and divider lines as the other catalogs. Checkboxes and counts no longer sit against the panel edges on desktop.

= 1.20.0-pilot.5 =
* Organization records show linked use cases from the active use-case catalog when the new use-case design class is not loaded.
* The overview Learn more button uses the editorial link when present, otherwise the published ecosystem-roles page of this site.
* Connector cards show like counts from the shared ratings table when the connector design class is not loaded. Organizations still have no likes.

= 1.20.0-pilot.4 =
* The overview keeps the catalog data note, the GitHub contribution line and catalog@fides.community next to Add and Update.
* Linked issuer, connector and relying party pages use this site's catalog when no catalog URL is saved.
* An unknown organization shows a clear H1 and no canonical to the record template. The empty template stays noindex.

= 1.20.0-pilot.3 =
* Organization overview, record and forms use the 1440px frame of the wallet views. The theme content width no longer narrows those pages.
* Add and Update show one H1 in every state, including signed out.

= 1.20.0-pilot.2 =
* Organizations can no longer be liked: the like button and like counts for organizations are gone from the record page and overview cards. Stored rating data is kept.
* Wallet and connector cards on the record page show their like counts.

= 1.20.0-pilot.1 =
* Design pilot: `[fides_organization_catalog design="pilot"]` and `[fides_organization_detail]` render the connector shell (filters, KPIs, About / Offerings / News / Ecosystem / Certifications). The classic catalog stays in place without `design="pilot"`. Forms are unchanged. Blue Pages is not shown on the new page. Contact, book a meeting and claim stay at the bottom.
* Design pilot: with the pilot record page the canonical address is `/organization/{slug}/` (id without `org:`). `/organization/org%3A{slug}/` and `?org=` answer 301 to it. Without the pilot page the classic address stays.
* Design pilot: Add and Update forms use the connector form layout (same fields, rules and requests). Learn more block between Offerings and News and below the overview. Contact and Book a meeting sit in the actions row; the claim band shows for listings that are not official.

= 1.19.2 =
* Sync shared catalog UI (tiles 1.13.76): outbound links in the modal now carry utm_source=fides.community, utm_medium=referral and utm_campaign=<type>_catalog so receiving sites can see FIDES as the source. Links that already have a utm_source, links to fides.community and mailto links are left alone. Set window.fidesCatalogOutboundUtm = false to switch it off.

= 1.19.1 =
* Derive the Wallet Connector Provider role (filter, facets, role chips) from `ecosystemRoles.walletConnectors` when the aggregate omits `wallet_connector_provider` in `ecosystemRoleCodes`.
* The crawler emits that role code only when `FIDES_INCLUDE_WALLET_CONNECTOR_ROLE_CODE=1` (default off, safe for plugin 1.18.x).

= 1.19.0 =
* Add Wallet Connector Catalog relationships, provider roles, filters, and connector deeplinks.

= 1.18.9 =
* Remove the Official accounts only quick filter. Official and Community badges stay.
* Keep `?cert=`, `?sector=`, and `?country=` when WordPress canonicalizes the listing URL.

= 1.18.8 =
* Open the catalog with `?cert=qtsp` (or another certification code) so that filter is selected.

= 1.18.7 =
* Sync shared catalog UI so full listing fields stay visible when open listing fields is on. Community and Official badges are unchanged (tiles ≥ 1.13.33).

= 1.18.4 =
* Make the shared mobile filter drawer modal and keyboard-accessible (tiles ≥ 1.13.31).

= 1.18.3 =
* New organization forms preview the Pro media fields in a disabled state.

= 1.18.2 =
* Community update forms show the Latest news checkbox locked, so visitors can see the Official listing benefit.

= 1.18.1 =
* Official listings can opt out of harvested Latest news with a form checkbox (default on). Community listings do not see this option.

= 1.18.0 =
* Official listings can show a Latest news accordion in the detail modal, filled from a weekly harvested `pro-news.json` sidecar.

= 1.17.2 =
* Prevent WordPress theme link styles from underlining organization names and country metadata on catalog cards.

= 1.17.1 =
* Open the organization detail modal for direct `/organization/{id}/` links while preserving the server-rendered detail page for crawlers and visitors without JavaScript.

= 1.17.0 =
* Catalog cards are real `<a href="/organization/{id}/">` links (open in a new tab works; left-click still opens the modal).
* Listing pagination uses stable `?catalog_page=` URLs instead of a Load more button.
* Direct detail URLs keep the item H1 and content visible after JavaScript rendering.

= 1.16.0 =
* List view shows use-case, issuer, and wallet counts (use cases first) instead of relying parties.
* Default listing sort is use-case count (then A–Z); Last updated remains available.
* Organization modal share matches use cases: LinkedIn plus copy, using a crawlable `/organization/{id}/` URL instead of `?org=` (LinkedIn ignores listing query strings).
* Organization detail URLs emit `{name} - FIDES Trust Explorer` and the logo (or a branded 1200×627 card) as Open Graph title/image for LinkedIn.

= 1.15.0 =
* Client-side “Show more” on the organization listing so the catalog stays usable as the list grows.
* Filter and badge for UIDAI OVSE (Aadhaar offline verification) registrations imported from the UIDAI public register.

= 1.14.40 =
* Full and Pro organization listings can publish customer stories and awards with an optional public link; recognitions appear in the modal and SSR detail fallback (requires tiles ≥ 1.13.23 for tier enforcement).

= 1.14.39 =
* Mobile org modal: icon-only listing badge so names stay readable; close the overlay immediately when opening another org, ignore taps during the close animation, and unbind Escape so the X keeps working after several opens (tiles ≥ 1.13.22).

= 1.14.38 =
* Align organization cards, detail opens, and external provider links with the shared analytics identity and outbound contracts, including Matomo outlink deduplication (tiles ≥ 1.13.21).

= 1.14.37 =
* Sync shared modal UI: Use cases accordion scroll arrows overlay cards on narrow screens (tiles ≥ 1.13.18).

= 1.14.36 =
* Sync shared modal UI: Use cases accordion scrolls horizontally when more than two cases are linked (tiles ≥ 1.13.17).

= 1.14.35 =
* Sync shared modal UI: Use cases accordion uses a two-column layout on narrow screens; a single linked case spans the full row (tiles ≥ 1.13.15).

= 1.14.34 =
* Ensure signed-out, unavailable, and linked-owner-only submission notices load the organization form styles and remain readable on light backgrounds.

= 1.14.33 =
* Add an Official listing claim request to the organization update form, using the submitter's organization email address for follow-up.
* Keep claim requests in WordPress review metadata only; they are excluded from catalog diffs and GitHub exports (requires tiles ≥ 1.13.11 for admin handling and claim-only publication protection).

= 1.14.32 =
* Full Community organizations now expose website, tags, offerings, media and contact details in the modal while retaining the Community badge.
* SSR website and offerings visibility now follows full listing depth instead of Official status.

= 1.14.31 =
* Full Community listings unlock all organization form fields without showing an Official badge (requires tiles ≥ 1.13.7).

= 1.14.30 =
* Use-case cards include Matomo Use Case Click ({orgId}|{useCaseId}).

= 1.14.29 =
* Use-case cards use the shared modal UI helper/CSS (still open by default).

= 1.14.28 =
* Matomo funnel: Official Listing CTA Event Name is org_id|plans|listing_type;
  Modal Open includes from:usecase:{id} when opened via use-case attribution.

= 1.14.27 =
* Clarify the Community modal profile CTA: keep “Is this your organisation?”,
  sharpen the supporting copy, and link to “Manage your Official Listing”.

= 1.14.26 =
* Do not stretch a single use-case card across the full modal width.

= 1.14.25 =
* Wire Matomo click tracking for Organization Showcase (cards, view all, find CTA).

= 1.14.24 =
* Use-case scroll arrows: filled blue when active for clearer affordance.

= 1.14.23 =
* Softer use-case card/nav hover (no clipped focus ring in the scroll row).

= 1.14.22 =
* Use-case scroll arrows sit left/right of the cards (no extra bottom row).

= 1.14.21 =
* Use-case cards: clearer scroll affordance (larger peek, “More use cases”, nav arrows).

= 1.14.20 =
* Use-case cards: peek + fade when more than 3 so horizontal scroll is obvious.

= 1.14.19 =
* Organisation modal: Use cases as similar-style cards; horizontal scroll when more than 3.

= 1.14.18 =
* Organisation modal: open the Use cases accordion by default when linked use cases exist.

= 1.14.17 =
* Official badge requires explicit `catalogTier: Pro`. Curated Community
  listings can keep full fields via `catalogListingDepth: full` (tiles ≥ 1.10.0).

= 1.14.16 =
* After sign-in, Back from the logged-in page reloads a stale guest catalog
  snapshot so the like star sees the session (needs tiles ≥ 1.9.23).

= 1.14.15 =
* Sync shared catalog UI: after magic-link sign-in, Back reloads a cached
  logged-out page so the like star sees the new session.

= 1.14.14 =
* Organization modal website and contact links send provider slugs in Matomo
  Event Name (`credenco|website|www.credenco.com`).

= 1.14.13 =
* Switch only the Active users KPI to its compact label before the full text
  starts wrapping, while retaining the longer organization and official labels.

= 1.14.12 =
* Use consistent sentence-case capitalization for compact showcase KPI labels.

= 1.14.11 =
* Always spell out Organisations in the showcase KPI bar and stack KPI labels
  below their counts on very narrow phones.

= 1.14.10 =
* Balance the compact mobile KPI row and present the organization link as a
  tighter, visually separated footer.

= 1.14.9 =
* Hide the full Active users label reliably on phones and prevent the compact
  KPI row from overflowing narrow mobile viewports.

= 1.14.8 =
* Give Active users room to wrap in the showcase toolbar and keep the Explore
  link from crowding the KPI row on mid-width layouts.

= 1.14.7 =
* Keep full KPI labels (Organisations, Official Listings, Active users…) until
  phone widths; only use short labels below 560px.

= 1.14.6 =
* Store organization submission descriptions as plain text so ampersands are
  not double-escaped as &amp; in the catalog modal.

= 1.14.5 =
* Capitalize Organisations, keep “in the FIDES Explorer” only on Active users,
  and switch to compact KPI labels earlier for responsive layouts.

= 1.14.4 =
* Show “organisations in the FIDES Explorer”, add an active-users counter from
  WordPress accounts, and keep the three KPIs compact on mobile.

= 1.14.3 =
* After GitHub fails, use a 12-hour browser cache and the WP last-known-good aggregated feed before the bundled plugin snapshot.

= 1.14.2 =
* Show a dismissible notice when GitHub catalog data is unreachable and the plugin snapshot is used.

= 1.14.1 =
* Improve mobile showcase readability with larger organization names,
  metadata, role chips, controls, and profile CTA text. Desktop styling is unchanged.

= 1.14.0 =
* Add an “or Ask FIDES” button beside organization search when FIDES Assistant
  0.6.1 or newer is active.
* Reuse the headless assistant modal, prefill the current search without
  submitting it, and show an organization-specific chat placeholder.

= 1.13.2 =
* Clarify the homepage showcase CTA copy, say “mapped in the FIDES Explorer”,
  and keep mobile KPIs on one compact line.

= 1.13.1 =
* Exclude FIDES Labs from the rotating homepage organization showcase while
  retaining it in the full catalog and catalog statistics.

= 1.13.0 =
* Add a WordPress setting to show or hide the “Is this your organisation?”
  action at the bottom of Community organization modals.
* Take ownership of `[fides_organization_showcase]`, including its server-side
  data loading, daily rotation, responsive styling and carousel behavior.

= 1.12.3 =
* Present the Pro Plan action as a quiet text link instead of a prominent
  full-width modal button.

= 1.12.2 =
* Refer to the paid offering as a “Pro Plan” in the Community modal action.

= 1.12.1 =
* Rename the Community modal action to “Manage your profile with FIDES Pro” so
  it describes the service without implying FIDES endorsement or verification.
* Keep the internal Plans journey in the current browser window.

= 1.12.0 =
* Add a contextual “Get an official profile” action to Community organization
  modals. The action passes organization context to the FIDES Plans page
  without presenting the existing update form as a claim workflow.

= 1.11.3 =
* Mobile filters: keep the drawer open when expanding groups or selecting options; keep body scroll lock in sync (shared FidesCatalogUI.createMobileFiltersController from tiles ≥ 1.8.28).

= 1.11.2 =
* Ecosystem roles: add Interop Testbed Operator (`interop_testbed_operator`).

= 1.11.1 =
* List view: show country flag instead of globe icon (tooltip still shows country name).

= 1.11.0 =
* Organization detail modal: add a Use cases accordion (directly below About) listing the use cases the organization is involved in, derived at runtime from the use case catalog via `links.organizations[].refId`.
* Use case rows show inline like (★) counts using the shared ratings API, matching the ecosystem role accordions (requires the `usecase` rateable type from fides-use-case-catalog).
* Settings: add "Use case catalog page URL" (option `fides_org_catalog_use_case_catalog_url`, shortcode attribute `use_case_catalog_url`) used for the ?usecase=… links in the Use cases accordion.

= 1.10.12 =
* Ecosystem roles: add Trust Infrastructure Provider (`trust_infrastructure_provider`).

= 1.10.11 =
* Mobile KPI cards: keep 2×2 grid with inline value + label (aligned with wallet catalog); remove narrow-screen single-column override.

= 1.10.10 =
* Organization form: keep Pro plan badge static when tier is Pro; refresh plan tier on form reset.
* Pro organization updates: allow linked owner or site administrator to suggest updates (copy + form behaviour).

= 1.10.9 =
* Organization detail modal: restore subtle Last updated footer above the contact footer; dates use the browser locale (bundled fides-catalog-ui from tiles ≥ 1.8.20).

= 1.10.8 =
* Card and modal country row: globe icon size and spacing match use-case catalog (15px, 0.375rem gap).

= 1.10.7 =
* Grid card header: globe icon + country name instead of flag (use-case catalog style). Synced fides-catalog-ui from tiles ≥ 1.8.18.

= 1.10.6 =
* Pro listing edit: pencil/update form only for linked owner or WP admin (catalogTier Pro). Synced modal library edit-access checks.

= 1.10.5 =
* Fix Pro plan field badges on Community listings (linked badge again). Requires tiles ≥ 1.8.7 for form tier from published catalogTier.

= 1.10.4 =
* Submission form: static Pro plan field badges for linked Pro accounts on submit/update forms (requires tiles ≥ 1.8.6 for `userOwnsProOrg`).

= 1.10.3 =
* Submission form: show Pro plan badge on Pro-only field labels for Pro accounts too (static badge, no plans link).

= 1.10.2 =
* Fix organization catalog render crash (infinite recursion in orgCatalogTierIsPro vs orgCatalogTierIsCommunity when catalogTier is set).

= 1.10.1 =
* Hide Contact footer on Community org modals when tier UI is on (align with wallet modal and listing badge).
* Requires fides-community-tools-tiles ≥ 1.8.5 (sync `assets/lib/fides-catalog-ui.*` from tiles when releasing).

= 1.10.0 =
* Contact: `contact.email` replaces `contactUrl`; modal Contact button opens mailto (shared FidesCatalogUI).
* Submission form: public Contact email field (separate from submitter review email).
* Ecosystem roles: EUDI Wallet Intermediary, eIDAS Trust Service Provider.
* Requires fides-community-tools-tiles ≥ 1.8.4 (sync `assets/lib/fides-catalog-ui.*` from tiles when releasing).

= 1.9.0 =
* Organization modal: wallet-style hero with description; Pro-only media gallery (YouTube/Vimeo + images).
* Modal footer Contact and Book a Meeting buttons via `contact.contactUrl` and `contact.bookMeetingUrl` (shared FidesCatalogUI).
* Submission form: contact URLs, Pro media uploads, Offerings label (was Services), Certifications section layout.
* Filter sidebar hides options with zero results (selected options stay visible).
* Schema: `media`, `ecosystemRoleCodes`, contact v2 fields; crawler and API pass-through updated.
* Requires fides-community-tools-tiles ≥ 1.8.2 (sync `assets/lib/fides-catalog-ui.*` from tiles when releasing).

= 1.8.1 =
* Respects master switch `fides_catalog_tier_ui_enabled` from fides-community-tools-tiles (default off): tier UI hidden until go-live.
* Passes `tierUiEnabled` to catalog JS; website and Official treatment follow switch.

= 1.8.0 =
* Mobile modal header layout, Pro-only website visibility, catalog tier edit access — see repository README.md §1.8.0.
* Requires fides-community-tools-tiles ≥ 1.7.8 for org tier helpers and shared modal CSS baseline.
