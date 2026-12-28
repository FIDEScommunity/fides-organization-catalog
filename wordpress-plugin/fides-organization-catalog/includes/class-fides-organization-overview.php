<?php
/**
 * Server-rendered organization overview for the design pilot.
 *
 * Same shell as the wallet connector overview: GET form, sidebar filters from 1024px,
 * full-screen filter panel and sort sheet below that. The classic shortcode stays in place
 * when design="pilot" is absent.
 *
 * @package fides-organization-catalog
 */

if (! defined('ABSPATH')) {
    exit;
}

final class Fides_Organization_Overview {

    private const ICON_SEARCH  = '<svg aria-hidden="true" focusable="false" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>';
    private const ICON_CHEVRON = '<svg aria-hidden="true" focusable="false" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>';
    private const ICON_RIGHT  = '<svg aria-hidden="true" focusable="false" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>';
    private const ICON_X       = '<svg aria-hidden="true" focusable="false" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>';
    private const ICON_GRID    = '<svg aria-hidden="true" focusable="false" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>';
    private const ICON_LIST    = '<svg aria-hidden="true" focusable="false" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/></svg>';
    private const ICON_CHECK   = '<svg aria-hidden="true" focusable="false" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>';

    private const GROUPS = array(
        'role'    => 'Ecosystem Role',
        'country' => 'Country',
        'sector'  => 'Sector',
        'cert'    => 'Certification',
    );

    /**
     * @param array<string, string> $atts
     */
    public static function render(array $atts): string {
        $items   = Fides_Organization_Design::items();
        $state   = Fides_Organization_Design::requested_state();
        $base    = self::base_url();
        $title   = trim((string) ($atts['title'] ?? '')) ?: 'Organizations';
        $detail  = trim((string) ($atts['detail_url'] ?? ''));
        $add     = Fides_Organization_Design::local_url(trim((string) ($atts['add_url'] ?? '')));
        $update  = class_exists('Fides_Organization_Catalog') ? Fides_Organization_Catalog::update_form_url() : '';
        if (class_exists('Fides_Catalog_Closing')) {
            Fides_Catalog_Closing::register('organizations', array(
                'title'       => 'Add or update a listing',
                'about_title' => 'About this catalog',
            ));
            $closing_actions = array();
            if ($add !== '') {
                $closing_actions[] = array('url' => $add, 'label' => 'Add an organization', 'form' => '1');
            }
            if ($update !== '') {
                $closing_actions[] = array('url' => $update, 'label' => 'Update an organization', 'form' => '1');
            }
            Fides_Catalog_Closing::set_actions('organizations', $closing_actions);
        }
        $filtered = Fides_Organization_Design::sort_items(Fides_Organization_Design::filter_items($items, $state), $state);
        $total   = count($filtered);
        $pages   = max(1, (int) ceil($total / Fides_Organization_Design::PAGE_SIZE));
        $page    = min($state['page'], $pages);
        $visible = array_slice($filtered, ($page - 1) * Fides_Organization_Design::PAGE_SIZE, Fides_Organization_Design::PAGE_SIZE);
        $facets  = $items ? Fides_Organization_Design::facets($items, $state) : array();
        $blank   = $state;
        $blank['q'] = '';
        $blank['filters'] = array('role' => array(), 'country' => array(), 'sector' => array(), 'cert' => array());
        $universe = $items ? Fides_Organization_Design::facets($items, $blank) : array();
        $active  = Fides_Organization_Design::active_count($state);
        $metrics = Fides_Organization_Design::metrics($filtered);
        $clear   = $state;
        $clear['filters'] = array('role' => array(), 'country' => array(), 'sector' => array(), 'cert' => array());
        $clear['page'] = 1;
        $clear_url = Fides_Organization_Design::url_for($base, $clear);
        $ask     = has_action('fides_assistant_enqueue_headless') !== false;
        $explorer = class_exists('Fides_DS_Site_Shell') ? Fides_DS_Site_Shell::url('/ecosystem-explorer/') : home_url('/ecosystem-explorer/');
        $intro_attr = trim((string) ($atts['intro'] ?? ''));
        $body    = trim((string) ($atts['content'] ?? ''));
        // The editor-chosen Learn link (shared editorial links); no link without a published target.
        $learn   = Fides_Organization_Design::overview_learn_link();

        ob_start();
        ?>
<div class="fides-ds fides-cx fides-cx-overview" data-cx-overview>
  <div class="fides-ds-page fides-cx__page">
    <?php
    echo class_exists('Fides_DS_Page_Header') ? Fides_DS_Page_Header::crumbs(array( // phpcs:ignore WordPress.Security.EscapeOutput
        array('label' => 'Ecosystem Explorer', 'url' => $explorer),
        array('label' => $title, 'url' => ''),
    ), 'fides-cx-crumbs') : '';
    ?>
    <header class="fides-cx-intro">
      <h1 class="fides-cx-title"><?php echo esc_html($title); ?></h1>
      <div class="fides-cx-intro__row">
        <div class="fides-cx-intro__text">
          <div class="fides-cx-intro__full fides-cx-wide-only">
            <?php if ($body !== '') : ?>
              <?php echo wp_kses_post(wpautop(do_shortcode(shortcode_unautop($body)))); ?>
            <?php else : ?>
            <p>The Organizations catalog lists the providers, issuers, relying parties and other organizations in the FIDES ecosystem. Open a listing to see its offerings, news, linked catalog records and certifications.</p>
            <?php endif; ?>
            <details class="fides-cx-tiers">
              <summary><span>What is the difference between Community and Official Listings?</span><?php echo self::ICON_CHEVRON; // phpcs:ignore WordPress.Security.EscapeOutput ?></summary>
              <p>Official listings are managed by the organization through a linked FIDES account. Only that organization can update them.</p>
              <p>Community listings are contributed from public sources. Anyone with a FIDES Community account can suggest an update, and every submission is reviewed before publication.</p>
            </details>
          </div>
          <?php if ($intro_attr !== '') : ?>
            <p class="fides-cx-intro__lead fides-cx-narrow-only"><?php echo esc_html($intro_attr); ?></p>
          <?php endif; ?>
          <?php if ($learn !== null) : ?>
            <a class="fides-cx-intro__more fides-cx-narrow-only" href="<?php echo esc_url($learn['url']); ?>" aria-label="<?php echo esc_attr($learn['label']); ?>"><span><?php esc_html_e('Learn more', 'fides-organization-catalog'); ?></span> <span aria-hidden="true">→</span></a>
          <?php endif; ?>
        </div>
        <div class="fides-cx-intro__actions fides-cx-wide-only">
          <?php if ($learn !== null) : ?>
            <a class="fides-cx-btn fides-cx-btn--outline fides-cx-learn-link" href="<?php echo esc_url($learn['url']); ?>" aria-label="<?php echo esc_attr($learn['label']); ?>"><span><?php esc_html_e('Learn more', 'fides-organization-catalog'); ?></span> <span aria-hidden="true">→</span></a>
          <?php endif; ?>
          <?php if ($add !== '') : ?>
            <a class="fides-cx-btn fides-cx-btn--outline" href="<?php echo esc_url($add); ?>"><span>Add</span><span class="fides-ds-visually-hidden"> an organization</span> <span aria-hidden="true">→</span></a>
          <?php endif; ?>
          <?php if ($update !== '') : ?>
            <a class="fides-cx-btn fides-cx-btn--outline" href="<?php echo esc_url($update); ?>"><span>Update</span><span class="fides-ds-visually-hidden"> an organization</span> <span aria-hidden="true">→</span></a>
          <?php endif; ?>
        </div>
      </div>
    </header>

    <?php if (! $items) : ?>
      <div class="fides-cx-state fides-cx-state--error" role="status">
        <h2 class="fides-cx-state__title">The organization catalog could not be loaded right now.</h2>
        <p>Please try again in a few minutes.</p>
      </div>
    <?php else : ?>
    <form class="fides-cx-panel" method="get" action="<?php echo esc_url($base); ?>" data-cx-form>
      <button type="submit" class="fides-ds-visually-hidden" tabindex="-1">Search</button>
      <input type="hidden" name="view" value="<?php echo esc_attr($state['view']); ?>" data-cx-view-input<?php echo $state['view'] === 'list' ? '' : ' disabled'; ?>>
      <aside class="fides-cx-filters" id="fides-cx-filters" aria-labelledby="fides-cx-filters-title" data-cx-filters>
        <div class="fides-cx-filters__head">
          <h2 class="fides-cx-filters__title" id="fides-cx-filters-title">Filters</h2>
          <span class="fides-cx-badge" data-cx-active-badge<?php echo $active > 0 ? '' : ' hidden'; ?>><span data-no-translation><?php echo esc_html((string) $active); ?></span><span class="fides-ds-visually-hidden"> active</span></span>
          <a class="fides-cx-clear fides-cx-wide-only" href="<?php echo esc_url($clear_url); ?>" data-cx-clear<?php echo $active > 0 ? '' : ' hidden'; ?>><span aria-hidden="true">×</span> <span>Clear</span><span class="fides-ds-visually-hidden"> filters</span></a>
          <button type="button" class="fides-cx-filters__close fides-cx-narrow-only" data-cx-close aria-label="Close filters"><?php echo self::ICON_X; // phpcs:ignore WordPress.Security.EscapeOutput ?></button>
        </div>
        <div class="fides-cx-filters__body">
          <?php echo self::groups_html($universe, $facets, $state); // phpcs:ignore WordPress.Security.EscapeOutput ?>
        </div>
        <div class="fides-cx-filters__foot fides-cx-narrow-only">
          <button type="button" class="fides-cx-btn fides-cx-btn--outline" data-cx-clear-draft>Clear all</button>
          <button type="submit" class="fides-cx-btn fides-cx-btn--primary" data-cx-apply>
            <span>Show</span> <span data-cx-draft-count data-no-translation><?php echo esc_html((string) $total); ?></span>
            <span data-cx-word-one<?php echo $total === 1 ? '' : ' hidden'; ?>>result</span><span data-cx-word-many<?php echo $total === 1 ? ' hidden' : ''; ?>>results</span>
          </button>
        </div>
        <noscript><button type="submit" class="fides-cx-btn fides-cx-btn--primary fides-cx-noscript-apply">Apply filters</button></noscript>
      </aside>

      <div class="fides-cx-results">
        <div class="fides-cx-controls">
          <div class="fides-cx-toolbar">
            <div class="fides-cx-search" role="search">
              <label class="fides-ds-visually-hidden" for="fides-cx-search-input">Search organizations</label>
              <span class="fides-cx-search__icon"><?php echo self::ICON_SEARCH; // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
              <input id="fides-cx-search-input" class="fides-cx-search__input" type="search" name="q" value="<?php echo esc_attr($state['q']); ?>" placeholder="Search organizations" autocomplete="off">
            </div>
            <?php if ($ask) : ?>
              <span class="fides-cx-or fides-cx-wide-only" aria-hidden="true">or</span>
              <button class="fides-cx-btn fides-cx-btn--primary fides-cx-toolbar__ask" type="button" data-cx-ask-fides="search" data-cx-ask-placeholder="<?php echo esc_attr(Fides_CX_Shell::translated('Ask anything about organizations…')); ?>">Ask FIDES</button>
            <?php endif; ?>
            <label class="fides-cx-sort fides-cx-wide-only" for="fides-cx-sort-select">
              <span>Sort by:</span>
              <select id="fides-cx-sort-select" name="sort" data-cx-sort>
                <?php foreach (Fides_Organization_Design::SORTS as $value => $label) : ?>
                  <option value="<?php echo esc_attr($value); ?>"<?php selected($state['sort'], $value); ?>><?php echo esc_html($label); ?></option>
                <?php endforeach; ?>
              </select>
            </label>
            <div class="fides-cx-views fides-cx-wide-only" role="group" aria-label="View">
              <button type="button" class="fides-cx-view" data-cx-view="grid" aria-pressed="<?php echo $state['view'] === 'grid' ? 'true' : 'false'; ?>"><?php echo self::ICON_GRID; // phpcs:ignore WordPress.Security.EscapeOutput ?><span class="fides-ds-visually-hidden">Card view</span></button>
              <button type="button" class="fides-cx-view" data-cx-view="list" aria-pressed="<?php echo $state['view'] === 'list' ? 'true' : 'false'; ?>"><?php echo self::ICON_LIST; // phpcs:ignore WordPress.Security.EscapeOutput ?><span class="fides-ds-visually-hidden">List view</span></button>
            </div>
          </div>
          <div class="fides-cx-mobilebar fides-cx-narrow-only">
            <button type="button" class="fides-cx-mobilebar__filters" data-cx-open aria-controls="fides-cx-filters" aria-expanded="false" aria-haspopup="dialog">
              <span>Filters</span>
              <span data-cx-swap="mobile-active"><?php if ($active > 0) : ?><span aria-hidden="true">·</span> <span data-no-translation><?php echo esc_html((string) $active); ?></span><span class="fides-ds-visually-hidden"> active</span><?php endif; ?></span>
              <?php echo self::ICON_CHEVRON; // phpcs:ignore WordPress.Security.EscapeOutput ?>
            </button>
            <button type="button" class="fides-cx-mobilebar__sort" data-cx-sort-open aria-controls="fides-cx-sort-sheet" aria-expanded="false" aria-haspopup="dialog">
              <span class="fides-ds-visually-hidden">Sort by: </span><span data-cx-swap="mobile-sort"><?php echo esc_html(Fides_Organization_Design::SORTS[ $state['sort'] ]); ?></span><?php echo self::ICON_CHEVRON; // phpcs:ignore WordPress.Security.EscapeOutput ?>
            </button>
          </div>
          <?php $chips = self::chips($base, $state); ?>
          <ul class="fides-cx-chips" aria-label="Active filters" data-cx-swap="chips"<?php echo $chips ? '' : ' hidden'; ?>>
            <?php foreach ($chips as $chip) : ?>
              <li><a class="fides-cx-chip" href="<?php echo esc_url($chip['href']); ?>" data-cx-chip="<?php echo esc_attr($chip['key']); ?>"><span><?php echo $chip['html']; // phpcs:ignore WordPress.Security.EscapeOutput ?></span><span aria-hidden="true" class="fides-cx-chip__x">×</span><span class="fides-ds-visually-hidden"> (remove filter)</span></a></li>
            <?php endforeach; ?>
          </ul>
          <h2 class="fides-cx-count" id="fides-cx-count" tabindex="-1" data-cx-count data-cx-swap="count">
            <span data-no-translation><?php echo esc_html((string) $total); ?></span> <span><?php echo $total === 1 ? 'organization' : 'organizations'; ?></span>
          </h2>
        </div>

        <div class="fides-cx-kpiblock fides-cx-wide-only">
          <ul class="fides-cx-kpis">
            <li><span class="fides-cx-kpis__value" data-no-translation data-cx-kpi="organizations"><?php echo esc_html((string) $metrics['organizations']); ?></span><span class="fides-cx-kpis__label">Organizations</span></li>
            <li><span class="fides-cx-kpis__value" data-no-translation data-cx-kpi="issuers"><?php echo esc_html((string) $metrics['issuers']); ?></span><span class="fides-cx-kpis__label">Issuers</span></li>
            <li><span class="fides-cx-kpis__value" data-no-translation data-cx-kpi="walletProviders"><?php echo esc_html((string) $metrics['walletProviders']); ?></span><span class="fides-cx-kpis__label">Wallet Providers</span></li>
            <li><span class="fides-cx-kpis__value" data-no-translation data-cx-kpi="relyingParties"><?php echo esc_html((string) $metrics['relyingParties']); ?></span><span class="fides-cx-kpis__label">Relying Parties</span></li>
          </ul>
        </div>

        <div class="fides-cx-list" data-cx-swap="list">
        <?php if ($visible) : ?>
          <ul class="fides-cx-cards<?php echo $state['view'] === 'list' ? ' fides-cx-cards--list' : ''; ?>">
            <?php if ($state['view'] === 'list') : ?>
              <li class="fides-cx-cards__head" aria-hidden="true"><span></span><span>Name</span><span>Country</span><span>Roles</span></li>
            <?php endif; ?>
            <?php foreach ($visible as $index => $item) : ?>
              <li><?php echo self::card($item, $detail, $index < 6); // phpcs:ignore WordPress.Security.EscapeOutput ?></li>
            <?php endforeach; ?>
          </ul>
          <div class="fides-cx-pager">
            <p class="fides-cx-range"><span>Showing</span> <span data-no-translation><?php echo esc_html(((($page - 1) * Fides_Organization_Design::PAGE_SIZE) + 1) . '–' . (($page - 1) * Fides_Organization_Design::PAGE_SIZE + count($visible))); ?></span> <span>of</span> <span data-no-translation><?php echo esc_html((string) $total); ?></span></p>
            <?php echo self::pagination($base, $state, $page, $pages); // phpcs:ignore WordPress.Security.EscapeOutput ?>
          </div>
        <?php else : ?>
          <div class="fides-cx-state" role="status">
            <h3 class="fides-cx-state__title">No organizations match your search and filters.</h3>
            <p>Try another search term or remove a filter.</p>
            <?php if ($active > 0 || $state['q'] !== '') : ?>
              <p><a class="fides-cx-btn fides-cx-btn--outline" href="<?php echo esc_url(Fides_Organization_Design::url_for($base, array('q' => '', 'sort' => $state['sort'], 'view' => $state['view'], 'page' => 1, 'filters' => array()))); ?>" data-cx-reset>Clear search and filters</a></p>
            <?php endif; ?>
          </div>
        <?php endif; ?>
        </div>
      </div>
    </form>
    <p class="fides-ds-visually-hidden" data-cx-live aria-live="polite"></p>
    <div class="fides-cx-sheet" id="fides-cx-sort-sheet" role="dialog" aria-modal="true" aria-labelledby="fides-cx-sort-title" hidden data-cx-sort-sheet>
      <div class="fides-cx-sheet__panel">
        <div class="fides-cx-sheet__head">
          <h2 class="fides-cx-sheet__title" id="fides-cx-sort-title">Sort by</h2>
          <button type="button" class="fides-cx-filters__close" data-cx-sort-close aria-label="Close sort options"><?php echo self::ICON_X; // phpcs:ignore WordPress.Security.EscapeOutput ?></button>
        </div>
        <ul class="fides-cx-sheet__options" data-cx-swap="sheet">
          <?php foreach (Fides_Organization_Design::SORTS as $value => $label) : ?>
            <?php
            $sorted = $state;
            $sorted['sort'] = $value;
            $sorted['page'] = 1;
            $current = $state['sort'] === $value;
            ?>
            <li><a class="fides-cx-sheet__option<?php echo $current ? ' is-current' : ''; ?>" href="<?php echo esc_url(Fides_Organization_Design::url_for($base, $sorted)); ?>" data-cx-sort-option="<?php echo esc_attr($value); ?>"<?php echo $current ? ' aria-current="true"' : ''; ?>><span><?php echo esc_html($label); ?></span><?php echo $current ? self::ICON_CHECK : ''; // phpcs:ignore WordPress.Security.EscapeOutput ?></a></li>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>
    <?php echo self::client_templates($items, $detail); // phpcs:ignore WordPress.Security.EscapeOutput ?>
    <script type="application/json" data-cx-index><?php echo wp_json_encode(self::index($items)); // phpcs:ignore WordPress.Security.EscapeOutput ?></script>
    <?php endif; ?>

    <?php echo Fides_Organization_Design::learn_block(); // phpcs:ignore WordPress.Security.EscapeOutput ?>

    <?php if (($add !== '' || $update !== '') && ! (class_exists('Fides_Catalog_Closing') && Fides_Catalog_Closing::replaces('contribute', 'organizations'))) : ?>
      <section class="fides-cx-contribute" aria-labelledby="fides-cx-contribute-title">
        <h2 class="fides-cx-contribute__title" id="fides-cx-contribute-title">Add or update a listing</h2>
        <p>Help keep the Organizations catalog up to date. You can submit an organization or suggest changes to an existing listing. You need a FIDES Community account. Submissions are reviewed before publication.</p>
        <p>The catalog combines publicly available sources and information submitted by organizations themselves. FIDES Labs BV does not guarantee completeness, accuracy, or timeliness of the information shown.</p>
        <p>Logged-in users can also use Edit in an organization’s detail view.</p>
        <p>Advanced contributors may still update data via the <a href="https://github.com/FIDEScommunity/fides-organization-catalog">public GitHub repository</a>. For questions or entries you cannot submit through the form, contact <a href="mailto:catalog@fides.community">catalog@fides.community</a>.</p>
        <?php if ($add !== '' || $update !== '') : ?><p class="fides-cx-contribute__note fides-cx-narrow-only">To add or update a listing, please use a desktop or laptop.</p><?php endif; ?>
        <div class="fides-cx-contribute__actions">
          <?php if ($add !== '') : ?><a class="fides-cx-btn fides-cx-btn--outline fides-cx-wide-only" href="<?php echo esc_url($add); ?>"><span>Add an organization</span> <span aria-hidden="true">→</span></a><?php endif; ?>
          <?php if ($update !== '') : ?><a class="fides-cx-btn fides-cx-btn--outline fides-cx-wide-only" href="<?php echo esc_url($update); ?>"><span>Update an organization</span> <span aria-hidden="true">→</span></a><?php endif; ?>
        </div>
      </section>
    <?php endif; ?>
  </div>
</div>
        <?php
        return (string) ob_get_clean();
    }

    /** Logo image, or initials when the record has no usable image. */
    public static function logo_html(array $item, bool $eager = false): string {
        $logo = Fides_Organization_Design::http_url((string) ($item['logoUri'] ?? ''));
        if ($logo === '') {
            $logo = Fides_Organization_Design::http_url((string) ($item['logo'] ?? ''));
        }
        $name = (string) ($item['name'] ?? '');
        $initials = strtoupper(implode('', array_map(static function ($word) {
            return mb_substr($word, 0, 1);
        }, array_slice(preg_split('/[\s\-]+/', trim(preg_replace('/\([^)]*\)/', '', $name))) ?: array(), 0, 2))));
        $fallback = '<span class="fides-cx-logo-fallback" aria-hidden="true"' . ($logo !== '' ? ' hidden' : '') . '>' . esc_html($initials !== '' ? $initials : '?') . '</span>';
        if ($logo === '') {
            return $fallback;
        }
        return '<img src="' . esc_url($logo) . '" alt="" loading="' . ($eager ? 'eager' : 'lazy') . '" decoding="async" data-cx-logo>' . $fallback;
    }

    /**
     * Every option that exists in the catalog stays in the form, so a later filter can reveal it without a reload.
     * The count is the current result set; a zero that is not selected starts hidden.
     *
     * @param array<string, list<array{value:string, label:string, count:int}>> $universe
     * @param array<string, list<array{value:string, label:string, count:int}>> $facets
     * @param array<string, mixed> $state
     */
    private static function groups_html(array $universe, array $facets, array $state): string {
        $html = '';
        foreach (self::GROUPS as $group => $label) {
            $options = $universe[ $group ] ?? array();
            if (! $options) {
                continue;
            }
            $counts = array();
            foreach ($facets[ $group ] ?? array() as $current) {
                $counts[ $current['value'] ] = (int) $current['count'];
            }
            $selected = (array) ($state['filters'][ $group ] ?? array());
            $open = (bool) $selected;
            // The group head wrapper carries the shared panel inset and divider line, as in the other catalogs.
            $html .= '<div class="fides-cx-grouphead"><details class="fides-cx-group"' . ($open ? ' open' : '') . ' data-cx-group="' . esc_attr($group) . '">'
                . '<summary class="fides-cx-group__title"><span>' . esc_html($label) . '</span>'
                . '<span class="fides-cx-group__dot"' . ($selected ? '' : ' hidden') . ' aria-hidden="true"></span>' . self::ICON_CHEVRON . '</summary>'
                . '<fieldset class="fides-cx-group__options"><legend class="fides-ds-visually-hidden">' . esc_html($label) . '</legend>';
            // Certification sub options (qtsp:service, diacc:component) sit in a disclosure under their parent.
            $children = array();
            $parents = array();
            foreach ($options as $option) {
                $split = strpos($option['value'], ':');
                if ($group === 'cert' && $split !== false) {
                    $children[ substr($option['value'], 0, $split) ][] = $option;
                } else {
                    $parents[] = $option;
                }
            }
            $option_html = static function (array $option, bool $sub) use ($group, $counts, $selected): string {
                $count = $counts[ $option['value'] ] ?? 0;
                $checked = in_array($option['value'], $selected, true);
                $label = $sub ? preg_replace('/^[^·]+·\s*/u', '', $option['label']) : $option['label'];
                return '<label class="fides-cx-option' . ($sub ? ' fides-cx-option--sub' : '') . '"' . ($count === 0 && ! $checked ? ' hidden' : '') . '>'
                    . '<input type="checkbox" name="' . esc_attr($group) . '[]" value="' . esc_attr($option['value']) . '"' . checked($checked, true, false) . ' data-cx-filter="' . esc_attr($group) . '" data-cx-label="' . esc_attr($option['label']) . '">'
                    . '<span class="fides-cx-option__label">' . esc_html($label) . '</span>'
                    . '<span class="fides-cx-option__count" data-cx-option-count><span data-no-translation>' . esc_html((string) $count) . '</span></span>'
                    . '</label>';
            };
            foreach ($parents as $option) {
                $html .= $option_html($option, false);
                $kids = $children[ $option['value'] ] ?? array();
                if ($kids) {
                    $open_kids = (bool) array_filter($kids, static function (array $kid) use ($selected): bool {
                        return in_array($kid['value'], $selected, true);
                    });
                    $html .= '<details class="fides-cx-suboptions" data-cx-suboptions' . ($open_kids ? ' open' : '') . '>'
                        . '<summary class="fides-cx-suboptions__toggle">' . self::ICON_CHEVRON
                        . '<span data-cx-sub-show>Show <span data-cx-sub-count data-no-translation></span> options</span>'
                        . '<span data-cx-sub-hide>Hide <span data-cx-sub-count data-no-translation></span> options</span></summary>'
                        . '<div class="fides-cx-suboptions__list">';
                    foreach ($kids as $kid) {
                        $html .= $option_html($kid, true);
                    }
                    $html .= '</div></details>';
                }
            }
            $html .= '</fieldset></details></div>';
        }
        return $html;
    }

    /** @param array<string, mixed> $state @return list<array{html:string, href:string, key:string}> */
    private static function chips(string $base, array $state): array {
        $chips = array();
        $labels = Fides_Organization_Design::cert_option_labels();
        foreach ((array) $state['filters'] as $group => $values) {
            foreach ($values as $value) {
                $next = $state;
                $next['page'] = 1;
                $next['filters'][ $group ] = array_values(array_diff($values, array($value)));
                if ($group === 'role') {
                    $name = Fides_Organization_Design::ROLE_LABELS[ $value ] ?? $value;
                } elseif ($group === 'country') {
                    $name = Fides_Organization_Design::country_label($value);
                } elseif ($group === 'sector') {
                    $name = Fides_Organization_Design::SECTOR_LABELS[ $value ] ?? $value;
                } else {
                    $name = $labels[ $value ] ?? $value;
                }
                $chips[] = array(
                    'html' => '<span>' . esc_html(self::GROUPS[ $group ] ?? $group) . '</span>: <span>' . esc_html($name) . '</span>',
                    'href' => Fides_Organization_Design::url_for($base, $next),
                    'key'  => $group . ':' . $value,
                );
            }
        }
        return $chips;
    }

    private static function card(array $item, string $detail, bool $eager): string {
        $id = (string) $item['id'];
        $name = (string) $item['name'];
        $country = Fides_Organization_Design::country_label((string) ($item['country'] ?? ''));
        $roles = array_slice(Fides_Organization_Design::role_labels($item), 0, 3);
        return '<article class="fides-cx-card" data-org-id="' . esc_attr($id) . '">'
            . '<div class="fides-cx-card__logo">' . self::logo_html($item, $eager) . '</div>'
            . '<div class="fides-cx-card__body">'
            . '<h3 class="fides-cx-card__title"><a class="fides-cx-card__link" href="' . esc_url(Fides_Organization_Design::detail_url($id, $detail)) . '">' . esc_html($name) . '</a></h3>'
            . ($country !== '' ? '<p class="fides-cx-card__provider">' . esc_html($country) . '</p>' : '')
            . ($roles ? '<p class="fides-cx-card__meta fides-cx-wide-only">' . esc_html(implode(' · ', $roles)) . '</p>' : '')
            . '</div>'
            . '</article>';
    }

    /** @param array<string, mixed> $state */
    private static function pagination(string $base, array $state, int $page, int $pages): string {
        if ($pages < 2) {
            return '';
        }
        $link = static function (int $target) use ($base, $state): string {
            $next = $state;
            $next['page'] = $target;
            return Fides_Organization_Design::url_for($base, $next);
        };
        $html = '<nav class="fides-cx-pagination" aria-label="Catalog pages"><ul>';
        if ($page > 1) {
            $html .= '<li><a class="fides-cx-pagination__edge" href="' . esc_url($link($page - 1)) . '" rel="prev"><span aria-hidden="true">←</span> <span>Previous</span></a></li>';
        }
        $numbers = array_unique(array_filter(array(1, $page - 1, $page, $page + 1, $pages), static function ($n) use ($pages) {
            return $n >= 1 && $n <= $pages;
        }));
        sort($numbers);
        $last = 0;
        foreach ($numbers as $n) {
            if ($last && $n > $last + 1) {
                $html .= '<li class="fides-cx-pagination__gap" aria-hidden="true">…</li>';
            }
            $html .= $n === $page
                ? '<li><span class="fides-cx-pagination__page is-current" aria-current="page" data-no-translation>' . $n . '</span></li>'
                : '<li><a class="fides-cx-pagination__page" href="' . esc_url($link($n)) . '" data-no-translation>' . $n . '</a></li>';
            $last = $n;
        }
        if ($page < $pages) {
            $html .= '<li><a class="fides-cx-pagination__edge" href="' . esc_url($link($page + 1)) . '" rel="next"><span>Next</span> <span aria-hidden="true">→</span></a></li>';
        }
        return $html . '</ul></nav>';
    }

    /**
     * Every organization, so filters, search, sort and paging can update in the browser.
     *
     * @param list<array<string, mixed>> $items
     * @return array{pageSize:int, items:list<array<string, mixed>>}
     */
    private static function index(array $items): array {
        $ranks = array();
        foreach (array_keys(Fides_Organization_Design::SORTS) as $sort) {
            foreach (Fides_Organization_Design::sort_items($items, array('sort' => $sort)) as $position => $item) {
                $ranks[ (string) $item['id'] ][ $sort ] = $position;
            }
        }
        $rows = array();
        foreach ($items as $item) {
            $id = (string) ($item['id'] ?? '');
            if ($id === '') {
                continue;
            }
            $codes = Fides_Organization_Design::role_codes($item);
            $rows[] = array(
                'role'    => $codes,
                'country' => array(strtoupper((string) ($item['country'] ?? ''))),
                'sector'  => Fides_Organization_Design::sector_codes($item),
                'cert'    => Fides_Organization_Design::cert_values($item),
                'hay'     => strtolower(implode(' ', array(
                    (string) ($item['name'] ?? ''),
                    (string) ($item['legalName'] ?? ''),
                    (string) ($item['description'] ?? ''),
                    $id,
                    Fides_Organization_Design::country_label((string) ($item['country'] ?? '')),
                    implode(' ', Fides_Organization_Design::role_labels($item)),
                ))),
                '_'       => array(
                    'id'     => $id,
                    'rank'   => $ranks[ $id ] ?? array('updatedAt' => 0, 'name' => 0),
                    'issuer' => in_array('issuer', $codes, true),
                    'wallet' => (bool) array_intersect($codes, array('personal_wallet_provider', 'business_wallet_provider')),
                    'rp'     => in_array('relying_party', $codes, true),
                ),
            );
        }
        return array(
            'pageSize' => Fides_Organization_Design::PAGE_SIZE,
            'items'    => $rows,
        );
    }

    /** Card markup for every organization, cloned by the browser when a filter changes. */
    private static function client_templates(array $items, string $detail): string {
        $cards = '';
        foreach ($items as $item) {
            if (! is_array($item) || empty($item['id'])) {
                continue;
            }
            $cards .= '<li data-cx-card="' . esc_attr((string) $item['id']) . '">' . self::card($item, $detail, false) . '</li>';
        }
        return '<template data-cx-cards>' . $cards . '</template>'
            . '<template data-cx-parts>'
            . '<span data-cx-part="one">organization</span><span data-cx-part="many">organizations</span>'
            . '<li class="fides-cx-cards__head" aria-hidden="true" data-cx-part="head"><span></span><span>Name</span><span>Country</span><span>Roles</span></li>'
            . '<span data-cx-part="showing">Showing</span><span data-cx-part="of">of</span>'
            . '<span data-cx-part="prev"><span aria-hidden="true">←</span> <span>Previous</span></span>'
            . '<span data-cx-part="next"><span>Next</span> <span aria-hidden="true">→</span></span>'
            . '<span data-cx-part="pages">Catalog pages</span>'
            . '<div data-cx-part="empty"><h3 class="fides-cx-state__title">No organizations match your search and filters.</h3><p>Try another search term or remove a filter.</p></div>'
            . '<a class="fides-cx-btn fides-cx-btn--outline" data-cx-part="reset">Clear search and filters</a>'
            . '<span data-cx-part="remove"> (remove filter)</span>'
            . '</template>';
    }

    private static function base_url(): string {
        $uri  = isset($_SERVER['REQUEST_URI']) ? (string) wp_unslash($_SERVER['REQUEST_URI']) : '/';
        $path = (string) strtok($uri, '?');
        return $path !== '' ? $path : '/';
    }
}
