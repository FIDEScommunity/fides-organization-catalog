<?php
/**
 * Design-system integration for organizations (pilot).
 *
 * Data, labels and access rules for the pilot overview and detail page. The
 * rules mirror assets/organization-catalog.js (listing modal) so both views
 * show the same content for the same record and visitor.
 *
 * @package fides-organization-catalog
 */

if (! defined('ABSPATH')) {
    exit;
}

final class Fides_Organization_Design {

    public const STYLE_HANDLE  = 'fides-organization-design';
    public const SCRIPT_HANDLE = 'fides-organization-design';
    public const PAGE_SIZE     = 18;

    public const SORTS = array(
        'updatedAt' => 'Recently updated',
        'name'      => 'Name',
    );

    private const MONTHS = array('Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec');

    public const SECTOR_LABELS = array(
        'public_sector' => 'Public Sector',
        'finance'       => 'Finance',
        'trade'         => 'Trade',
        'supply_chain'  => 'Supply Chain',
        'manufacturing' => 'Manufacturing',
        'energy'        => 'Energy',
        'agriculture'   => 'Agriculture',
        'food'          => 'Food',
        'retail'        => 'Retail',
        'healthcare'    => 'Healthcare',
        'education'     => 'Education',
        'construction'  => 'Construction',
        'mobility'      => 'Mobility',
        'digital'       => 'Digital',
    );

    private const LEGACY_SECTORS = array(
        'government'    => 'public_sector',
        'finance'       => 'finance',
        'healthcare'    => 'healthcare',
        'education'     => 'education',
        'retail'        => 'retail',
        'travel'        => 'mobility',
        'hospitality'   => 'retail',
        'employment'    => 'digital',
        'telecom'       => 'digital',
        'utilities'     => 'energy',
        'insurance'     => 'finance',
        'real-estate'   => 'construction',
        'automotive'    => 'mobility',
        'entertainment' => 'retail',
        'other'         => 'digital',
    );

    public const ROLE_LABELS = array(
        'personal_wallet_provider'           => 'Personal Wallet Provider',
        'business_wallet_provider'           => 'Business Wallet Provider',
        'wallet_connector_provider'          => 'Wallet Connector Provider',
        'vc_type_authority'                  => 'VC Type Authority',
        'issuer'                             => 'Issuer',
        'relying_party'                      => 'Relying Party',
        'idv_provider'                       => 'IDV Provider',
        'kyb_provider'                       => 'KYB Provider',
        'system_integrator'                  => 'System Integrator',
        'consultancy'                        => 'Consultancy',
        'software_vendor'                    => 'Software Vendor',
        'business_registry'                  => 'Business Registry',
        'industry_association'               => 'Industry Association',
        'standards_development_organization' => 'Standards Development Organization (SDO)',
        'conformity_scheme_owner'            => 'Conformity Scheme Owner',
        'national_accreditation_body'        => 'National Accreditation Body (NAB)',
        'certification_body'                 => 'Certification Body (CB)',
        'conformity_assessment_body'         => 'Conformity Assessment Body (CAB)',
        'eudi_wallet_intermediary'           => 'EUDI Wallet Intermediary',
        'eidas_trust_service_provider'       => 'eIDAS Trust Service Provider',
        'trust_infrastructure_provider'      => 'Trust Infrastructure Provider',
        'interop_testbed_operator'           => 'Interop Testbed Operator',
    );

    public const CERTIFICATION_LABELS = array(
        'iso27001'   => 'ISO 27001',
        'iso27701'   => 'ISO 27701',
        'qtsp'       => 'QTSP (eIDAS)',
        'uidai_ovse' => 'UIDAI OVSE',
        'soc2'       => 'SOC 2',
        'diacc'      => 'DIACC Certified',
    );

    private const DIACC_LABELS = array(
        'digital_wallet'  => 'Digital Wallet',
        'verified_person' => 'Verified Person',
        'privacy'         => 'Privacy',
    );

    private const DIACC_ORDER = array('digital_wallet' => 0, 'verified_person' => 1, 'privacy' => 2);

    public const QTSP_SERVICE_LABELS = array(
        'Q_CERT_ESIG'           => 'Qualified electronic signature certificate',
        'Q_CERT_ESEAL'          => 'Qualified electronic seal certificate',
        'Q_TIMESTAMP'           => 'Qualified timestamp',
        'Q_ERDS'                => 'Qualified electronic registered delivery service',
        'Q_WAC'                 => 'Qualified website authentication certificate',
        'Q_EARCH'               => 'Qualified electronic archiving',
        'Q_VC'                  => 'Qualified validation service',
        'Q_PRES'                => 'Qualified preservation service',
        'Q_PRES_ESEAL'          => 'Qualified preservation service for electronic seals',
        'Q_PRES_ESIG'           => 'Qualified preservation service for electronic signatures',
        'Q_VAL_ESEAL'           => 'Qualified validation service for electronic seals',
        'Q_VAL_ESIG'            => 'Qualified validation service for electronic signatures',
        'Q_REM_MANAGE_Q_SEAL_CD' => 'Qualified management of remote seal creation devices',
        'Q_REM_MANAGE_Q_SIG_CD' => 'Qualified management of remote signature creation devices',
        'QEAA'                  => 'Qualified electronic attestation of attributes',
    );

    /** Identifier fields in display order; DID last as a separate technical identifier. */
    public const IDENTIFIER_FIELDS = array(
        'business_registration_number' => 'Business registration number',
        'vat_number'                   => 'VAT number',
        'lei'                          => 'LEI',
        'eori'                         => 'EORI',
        'euid'                         => 'EUID',
        'duns'                         => 'D-U-N-S',
        'gln'                          => 'GLN',
        'did'                          => 'DID',
    );

    private const COUNTRY_NAMES = array(
        'CZ' => 'Czech Republic',
        'EU' => 'European Union',
        'KR' => 'South Korea',
        'XK' => 'Kosovo',
        'TR' => 'Turkey',
        'VA' => 'Vatican City',
        'US' => 'United States',
        'GB' => 'United Kingdom',
    );

    private const NEWS_TRANSIENT = 'fides_org_design_pro_news';

    /** @var array<int, array<string, mixed>>|null */
    private static ?array $items = null;

    /** @var array<string, list<array<string, mixed>>>|null org id => linked use cases */
    private static ?array $use_cases = null;

    /** False when the active use-case source could not be read. */
    private static ?bool $use_cases_available = null;

    /** @var array<string, int>|null */
    private static ?array $connector_likes = null;

    /** @var array<string, mixed>|null */
    private static ?array $news = null;

    /** @var array<string, mixed>|null */
    private static ?array $access = null;

    /** Permalink of the pilot organization detail page, or '' when that page is absent. */
    private static ?string $pilot_detail_base = null;

    public static function bootstrap(): void {
        add_action('wp_enqueue_scripts', array(__CLASS__, 'register_assets'), 22);
        add_action('wp_enqueue_scripts', array(__CLASS__, 'enqueue_for_current_post'), 23);
        add_filter('get_canonical_url', array(__CLASS__, 'filter_canonical_url'), 10, 2);
        add_filter('wpseo_canonical', array(__CLASS__, 'filter_seo_canonical'), 20);
        add_filter('wpseo_opengraph_url', array(__CLASS__, 'filter_yoast_opengraph_url'), 100);
        add_filter('wp_robots', array(__CLASS__, 'filter_robots'), 20);
        add_filter('wpseo_robots', array(__CLASS__, 'filter_seo_robots'), 20);
        add_filter('wpseo_robots_array', array(__CLASS__, 'filter_robots'), 20);
        add_action('wp_head', array(__CLASS__, 'render_og_locale'), 100);
    }

    /** Drop per-request caches (tests switch fixtures and users between calls). */
    public static function flush_cache(): void {
        self::$items              = null;
        self::$use_cases          = null;
        self::$use_cases_available = null;
        self::$connector_likes    = null;
        self::$news               = null;
        self::$access             = null;
        self::$pilot_detail_base  = null;
    }

    /** True when the shared page chrome used by the connector shell is loaded. */
    public static function available(): bool {
        return class_exists('Fides_CX_Shell') && (class_exists('Fides_DS_Detail_Top') || class_exists('Fides_DS_Page_Header'));
    }

    public static function register_assets(): void {
        $css = FIDES_ORG_CATALOG_PATH . 'assets/organization-design.css';
        $js  = FIDES_ORG_CATALOG_PATH . 'assets/organization-design.js';
        // The shared "fides-cx" shell (fides-community-tools-tiles) carries the common styles and scripts.
        if (class_exists('Fides_CX_Shell')) {
            Fides_CX_Shell::register();
        }
        wp_register_style(
            self::STYLE_HANDLE,
            FIDES_ORG_CATALOG_URL . 'assets/organization-design.css',
            wp_style_is('fides-cx-shell', 'registered') ? array('fides-cx-shell') : array(),
            file_exists($css) ? (string) filemtime($css) : FIDES_ORG_CATALOG_VERSION
        );
        wp_register_script(
            self::SCRIPT_HANDLE,
            FIDES_ORG_CATALOG_URL . 'assets/organization-design.js',
            wp_script_is('fides-cx-shell', 'registered') ? array('fides-cx-shell') : array(),
            file_exists($js) ? (string) filemtime($js) : FIDES_ORG_CATALOG_VERSION,
            true
        );
    }

    /** Styles in <head> for pilot pages so the first paint has the final layout. */
    public static function enqueue_for_current_post(): void {
        if (! is_singular()) {
            return;
        }
        $post = get_post();
        if (! $post instanceof WP_Post) {
            return;
        }
        $content = (string) $post->post_content;
        if (has_shortcode($content, 'fides_organization_detail')
            || (has_shortcode($content, 'fides_organization_catalog') && strpos($content, 'design="pilot"') !== false)) {
            self::enqueue();
        }
    }

    public static function enqueue(): void {
        if (! wp_style_is(self::STYLE_HANDLE, 'registered')) {
            self::register_assets();
        }
        if (wp_script_is('fides-design-system', 'registered')) {
            wp_enqueue_script('fides-design-system');
        }
        // Shared shell first (its script also carries the shared REST config), then the organization files.
        if (class_exists('Fides_CX_Shell')) {
            Fides_CX_Shell::enqueue();
        }
        wp_enqueue_style(self::STYLE_HANDLE);
        wp_enqueue_script(self::SCRIPT_HANDLE);
    }

    /**
     * Canonical for a page with [fides_organization_detail]: the URL "Copy link" uses.
     *
     * @param string       $canonical_url
     * @param WP_Post|null $post
     * @return string
     */
    public static function filter_canonical_url($canonical_url, $post = null) {
        if (! $post instanceof WP_Post || ! has_shortcode((string) $post->post_content, 'fides_organization_detail')) {
            return self::with_overview_page($canonical_url);
        }
        $id = self::requested_id();
        if ($id === '' || self::find($id) === null) {
            // The empty template and an unknown record must not claim /organization-record/.
            return '';
        }
        return self::detail_url($id, (string) get_permalink($post));
    }

    /**
     * Yoast prints its own canonical. Keep the same empty or short address as WordPress core.
     *
     * @param string $canonical_url
     * @return string
     */
    public static function filter_seo_canonical($canonical_url) {
        if (! is_singular()) {
            return $canonical_url;
        }
        $post = get_post();
        return self::filter_canonical_url($canonical_url, $post instanceof WP_Post ? $post : null);
    }

    /** Yoast og:url of the overview follows the page number. */
    public static function filter_yoast_opengraph_url($url) {
        return self::with_overview_page($url);
    }

    /**
     * URL of an unfiltered follow-on overview page (?catalog_page=2), which is its own canonical. '' for page 1, for
     * filtered, searched or sorted URLs (they keep the plain overview) and on every other page. A page number past the
     * end shows the last page, so it points there.
     */
    public static function overview_paged_url(): string {
        if (! is_singular() || ! class_exists('Fides_CX_Shell')) {
            return '';
        }
        $post = get_post();
        if (! $post instanceof WP_Post
            || ! preg_match('/\[fides_organization_catalog\b[^\]]*\bdesign="pilot"/', (string) $post->post_content)
        ) {
            return '';
        }
        $plain = (string) get_permalink($post);
        $total = count(self::filter_items(self::items(), self::requested_state()));
        $url   = Fides_CX_Shell::overview_canonical_url($plain, 'catalog_page', (int) ceil($total / self::PAGE_SIZE));
        return $url === $plain ? '' : $url;
    }

    /** Swaps the plain address of the current page for its page number; a canonical an editor typed is left alone. */
    private static function with_overview_page($url) {
        $paged = self::overview_paged_url();
        if ($paged === '' || ! is_string($url) || $url === ''
            || untrailingslashit($url) !== untrailingslashit((string) get_permalink((int) get_queried_object_id()))) {
            return $url;
        }
        return $paged;
    }

    /**
     * Yoast robots string for the empty template and an unknown record.
     *
     * @param string $robots
     * @return string
     */
    public static function filter_seo_robots($robots) {
        $filtered = self::filter_robots(array());
        if (! empty($filtered['noindex'])) {
            return 'noindex, follow';
        }
        return $robots;
    }

    /**
     * Unknown record on the record page: noindex. Overview with filter, search, sort or page arguments: noindex
     * (the canonical stays the plain overview).
     *
     * @param array<string, bool|string> $robots
     * @return array<string, bool|string>
     */
    public static function filter_robots($robots) {
        if (! is_array($robots) || ! is_singular()) {
            return $robots;
        }
        $post = get_post();
        if (! $post instanceof WP_Post) {
            return $robots;
        }
        $content = (string) $post->post_content;
        if (has_shortcode($content, 'fides_organization_detail')) {
            $id = self::requested_id();
            if ($id === '' || self::find($id) === null) {
                $robots['noindex'] = true;
            }
        } elseif (has_shortcode($content, 'fides_organization_catalog') && class_exists('Fides_CX_Shell')) {
            $robots = Fides_CX_Shell::robots_for_overview($robots, strpos($content, 'design="pilot"') !== false);
        }
        return $robots;
    }

    /** og:locale of the page language on a record page; Yoast prints its own when it owns the Open Graph tags. */
    public static function render_og_locale(): void {
        if (defined('WPSEO_VERSION') || ! is_singular()) {
            return;
        }
        $post = get_post();
        if (! $post instanceof WP_Post || ! has_shortcode((string) $post->post_content, 'fides_organization_detail')) {
            return;
        }
        $id = self::requested_id();
        if ($id === '' || self::find($id) === null) {
            return;
        }
        $locale = (string) get_locale();
        if (preg_match('/^[a-z]{2,3}_[A-Z]{2}$/', $locale)) {
            echo '<meta property="og:locale" content="' . esc_attr($locale) . "\" />\n";
        }
    }

    /**
     * Published organizations: the shared catalog cache, else the bundled export.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function items(): array {
        if (self::$items !== null) {
            return self::$items;
        }
        $items = array();
        if (class_exists('Fides_Catalog_Source')) {
            $source = Fides_Catalog_Source::for('organization');
            if ($source) {
                $items = $source->all();
            }
        }
        if (empty($items)) {
            $path = FIDES_ORG_CATALOG_PATH . 'data/aggregated.json';
            $data = file_exists($path) ? json_decode((string) file_get_contents($path), true) : null;
            $items = is_array($data) && isset($data['organizations']) && is_array($data['organizations']) ? $data['organizations'] : array();
        }
        /** Filters the organizations used by the design views. */
        $items       = apply_filters('fides_organization_design_items', $items);
        self::$items = array_values(array_filter(is_array($items) ? $items : array(), static function ($item) {
            return is_array($item) && ! empty($item['id']) && ! empty($item['name']);
        }));
        return self::$items;
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function find(string $id): ?array {
        $id = trim($id);
        if ($id === '') {
            return null;
        }
        foreach (self::items() as $item) {
            if ((string) $item['id'] === $id) {
                return $item;
            }
        }
        return null;
    }

    /** Requested organization id from ?org= (validated), else the fallback. */
    public static function requested_id(string $fallback = ''): string {
        // /organization/{id}/ (rewrite query var) or ?org=.
        $candidates = array((string) get_query_var('org', ''));
        // phpcs:ignore WordPress.Security.NonceVerification.Recommended
        if (isset($_GET['org']) && is_string($_GET['org'])) {
            // phpcs:ignore WordPress.Security.NonceVerification.Recommended
            $candidates[] = (string) wp_unslash($_GET['org']);
        }
        foreach ($candidates as $candidate) {
            $id = trim(rawurldecode($candidate));
            if (preg_match('/^org:[A-Za-z0-9._~-]+$/', $id)) {
                return $id;
            }
            // The canonical address carries the id without its "org:" prefix: /organization/credenco/.
            if (preg_match('/^[A-Za-z0-9._~-]+$/', $id)) {
                return 'org:' . $id;
            }
        }
        return trim($fallback);
    }

    /** True when the pilot record page serves /organization/{slug}/ (then the short slug is the canonical form). */
    public static function short_share_urls(): bool {
        return self::pilot_detail_page_id() > 0;
    }

    /** Short address segment of an id: "org:credenco" becomes "credenco". */
    public static function slug_for(string $id): string {
        return preg_match('/^org:([A-Za-z0-9._~-]+)$/', $id, $m) ? $m[1] : $id;
    }

    /** Page ID of the pilot detail page ([fides_organization_detail] on a design pilot page), 0 when there is none. */
    public static function pilot_detail_page_id(): int {
        static $cached = null;
        if ($cached !== null) {
            return $cached;
        }
        $cached = 0;
        $posts = get_posts(array(
            'post_type'        => 'page',
            'post_status'      => 'publish',
            'posts_per_page'   => 20,
            's'                => 'fides_organization_detail',
            'meta_key'         => '_fides_design_pilot',
            'meta_value'       => '1',
            'suppress_filters' => true,
        ));
        foreach ($posts as $post) {
            if ($post instanceof WP_Post && has_shortcode((string) $post->post_content, 'fides_organization_detail')) {
                $cached = (int) $post->ID;
                break;
            }
        }
        return $cached;
    }

    /**
     * Learn base address (".../learn"): taken from the editorial link of the overview, so the pilot path
     * (/fides-design-pilot/learn) and the live path (/learn) both resolve; the plain /learn/ path otherwise.
     */
    public static function learn_base(): string {
        $learn = self::overview_learn_link();
        if (is_array($learn) && preg_match('#^(.*?)/learn/topics/ecosystem-roles/?$#', (string) ($learn['url'] ?? ''), $m)) {
            return untrailingslashit($m[1]) . '/learn';
        }
        return untrailingslashit(home_url('/learn'));
    }

    /**
     * Intro Learn more button. The editorial choice wins when its target is published.
     * Otherwise the published ecosystem-roles page of this site, including the pilot Learn tree.
     *
     * @return array{url:string, label:string}|null
     */
    public static function overview_learn_link(): ?array {
        if (class_exists('Fides_DS_Editorial_Links')) {
            $resolved = Fides_DS_Editorial_Links::resolved('organization-overview:roles');
            if (is_array($resolved) && trim((string) ($resolved['url'] ?? '')) !== '') {
                $label = trim((string) ($resolved['label'] ?? ''));
                $url   = (string) $resolved['url'];
                // The old topics page is replaced by the current Learn roles page.
                if (preg_match('#/topics/ecosystem-roles/?$#', $url) && strpos($url, '/learn/topics/ecosystem-roles') === false) {
                    $url = home_url('/learn/topics/ecosystem-roles/');
                }
                return array(
                    'url'   => $url,
                    'label' => $label !== '' ? $label : 'Learn more about organization roles',
                );
            }
        }
        $paths = array();
        if (function_exists('fides_design_review_prefix')) {
            $paths[] = trim((string) fides_design_review_prefix(), '/') . '/learn/topics/ecosystem-roles';
        }
        $paths[] = 'fides-design-pilot/learn/topics/ecosystem-roles';
        $paths[] = 'learn/topics/ecosystem-roles';
        foreach ($paths as $path) {
            $page = get_page_by_path($path);
            if ($page instanceof WP_Post && $page->post_status === 'publish') {
                return array(
                    'url'   => (string) get_permalink($page),
                    'label' => 'Learn more about organization roles',
                );
            }
        }
        return null;
    }

    /**
     * "Learn more" links of the overview and the record page: [title, URL].
     *
     * @return list<array{0:string, 1:string}>
     */
    public static function learn_links(): array {
        $base = self::learn_base();
        return array(
            array('How can an organization prepare a wallet use case?', $base . '/topics/for-businesses/how-can-an-organisation-prepare-a-wallet-use-case/'),
            array('Which roles can an organization have in the ecosystem?', $base . '/topics/ecosystem-roles/'),
            array('What do wallet providers and other service providers do?', $base . '/topics/ecosystem-roles/wallet-providers-and-other-service-providers/'),
        );
    }

    /** Compact "Learn more" block, the same markup as the wallet connector catalog (h2 on the overview, h3 inline on the record). */
    public static function learn_block(bool $inline = false): string {
        $tag   = $inline ? 'h3' : 'h2';
        $items = '';
        foreach (self::learn_links() as $link) {
            $items .= '<li><a class="fides-cx-learn__link" href="' . esc_url($link[1]) . '">' . esc_html($link[0]) . '</a></li>';
        }
        return '<aside class="fides-cx-learn' . ($inline ? ' fides-cx-learn--inline' : '') . '" aria-labelledby="fides-cx-learn-title">'
            . '<' . $tag . ' class="fides-cx-learn__title" id="fides-cx-learn-title">Learn more</' . $tag . '>'
            . '<ul class="fides-cx-learn__list">' . $items . '</ul></aside>';
    }

    /**
     * Overview address for Back and the breadcrumb of the Add and Update forms: the pilot page that holds
     * [fides_organization_catalog], else the classic listing path.
     */
    public static function overview_url(): string {
        static $cached = null;
        if ($cached !== null) {
            return $cached;
        }
        $cached = function_exists('fides_org_catalog_listing_path') ? home_url(fides_org_catalog_listing_path()) : home_url('/organizations/');
        $posts  = get_posts(array(
            'post_type'        => 'page',
            'post_status'      => 'publish',
            'posts_per_page'   => 20,
            's'                => 'fides_organization_catalog',
            'meta_key'         => '_fides_design_pilot',
            'meta_value'       => '1',
            'suppress_filters' => true,
        ));
        foreach ($posts as $post) {
            if ($post instanceof WP_Post && has_shortcode((string) $post->post_content, 'fides_organization_catalog')) {
                $cached = (string) get_permalink($post);
                break;
            }
        }
        $filtered = apply_filters('fides_organization_overview_url', $cached);
        if (is_string($filtered) && $filtered !== '') {
            $cached = $filtered;
        }
        return $cached;
    }

    /**
     * Pilot detail page permalink when a published page contains
     * [fides_organization_detail]. Empty string keeps callers on the classic
     * /organization/{id}/ route. A string from the
     * fides_organization_pilot_detail_base filter replaces the lookup.
     */
    public static function pilot_detail_base(): string {
        if (self::$pilot_detail_base !== null) {
            return self::$pilot_detail_base;
        }
        $filtered = apply_filters('fides_organization_pilot_detail_base', null);
        if (is_string($filtered)) {
            self::$pilot_detail_base = $filtered;
            return self::$pilot_detail_base;
        }
        self::$pilot_detail_base = '';
        $posts = get_posts(array(
            'post_type'        => 'page',
            'post_status'      => 'publish',
            'posts_per_page'   => 20,
            's'                => 'fides_organization_detail',
            'meta_key'         => '_fides_design_pilot',
            'meta_value'       => '1',
            'suppress_filters' => true,
        ));
        foreach ($posts as $post) {
            if ($post instanceof WP_Post && has_shortcode((string) $post->post_content, 'fides_organization_detail')) {
                self::$pilot_detail_base = (string) get_permalink($post);
                break;
            }
        }
        return self::$pilot_detail_base;
    }

    /**
     * Root-relative addresses from shortcode attributes ("/fides-design-pilot/organization/") go through home_url(), so the
     * Dutch (TranslatePress) site keeps visitors on /nl/ instead of sending them to the English page. Absolute
     * addresses and anything else stay as they are.
     */
    public static function local_url(string $url): string {
        $url = trim($url);
        return ($url !== '' && $url[0] === '/' && strpos($url, '//') !== 0) ? home_url($url) : $url;
    }

    /** Pilot detail page when configured, else the canonical share URL (opens the existing modal). */
    public static function detail_url(string $id, string $detail_base = ''): string {
        // Like /connector/{id}/: one canonical address per record, the same one production shares.
        return self::share_url($id);
    }

    /** Canonical share URL /organization/{id}/ (orgCanonicalUrl in the listing). */
    public static function share_url(string $id): string {
        $path = function_exists('fides_org_catalog_share_path') ? fides_org_catalog_share_path() : '/organization/';
        // With the pilot record page: /organization/credenco/. Without it the classic /organization/org%3Acredenco/ stays.
        $segment = self::short_share_urls() ? self::slug_for($id) : $id;
        return home_url(rtrim($path, '/') . '/' . rawurlencode($segment) . '/');
    }

    public static function tier_ui_enabled(): bool {
        return function_exists('fides_catalog_tier_ui_enabled') && fides_catalog_tier_ui_enabled();
    }

    /** Same shape as editAccess in the listing script config. */
    public static function edit_access(): array {
        if (self::$access === null) {
            self::$access = class_exists('Fides_Catalog_Org_Tier')
                ? (array) Fides_Catalog_Org_Tier::edit_access_for_user(get_current_user_id())
                : array(
                    'isLoggedIn'  => is_user_logged_in(),
                    'isAdmin'     => current_user_can('manage_options'),
                    'ownedOrgIds' => array(),
                    'proOrgIds'   => array(),
                );
        }
        return self::$access;
    }

    /** @return list<string> */
    private static function access_ids(string $key): array {
        $ids = self::edit_access()[ $key ] ?? array();
        return is_array($ids) ? array_map('strval', $ids) : array();
    }

    /** "Official Listing" badge: explicit catalogTier Pro only (buildCatalogListingHeaderBadgeHtml). */
    public static function is_official(array $org): bool {
        $tier = strtolower(trim((string) ($org['catalogTier'] ?? '')));
        return $tier !== '' && $tier !== 'gratis' && $tier !== 'community';
    }

    /** Pro for access rules: explicit tier, or a linked Pro account when the tier field is absent. */
    public static function is_pro(array $org): bool {
        if (! self::tier_ui_enabled()) {
            return false;
        }
        if (trim((string) ($org['catalogTier'] ?? '')) !== '') {
            return self::is_official($org);
        }
        return in_array((string) $org['id'], self::access_ids('proOrgIds'), true);
    }

    /** Full public fields: tier UI off, Official, curated full depth, or a full-listing account. */
    public static function has_full_content(array $org): bool {
        if (! self::tier_ui_enabled()) {
            return true;
        }
        return self::is_official($org)
            || strtolower((string) ($org['catalogListingDepth'] ?? '')) === 'full'
            || in_array((string) $org['id'], self::access_ids('fullOrgIds'), true);
    }

    /** Update form link for this visitor, '' when the existing access rule denies it. */
    public static function update_url(array $org): string {
        $access = self::edit_access();
        $id     = (string) $org['id'];
        if (! self::tier_ui_enabled()) {
            $allowed = ! empty($access['isAdmin']) || is_user_logged_in();
        } elseif (! empty($access['isAdmin'])) {
            $allowed = true;
        } elseif (! is_user_logged_in()) {
            $allowed = false;
        } else {
            $allowed = ! self::is_pro($org) || in_array($id, self::access_ids('ownedOrgIds'), true);
        }
        if (! $allowed || ! class_exists('Fides_Organization_Catalog')) {
            return '';
        }
        return add_query_arg('org', rawurlencode($id), Fides_Organization_Catalog::update_form_url());
    }

    /**
     * Sign-in route for guests, only where signing in alone grants the update
     * form under update_url(): never for Official/Pro listings.
     */
    public static function sign_in_update_url(array $org): string {
        if (is_user_logged_in() || self::is_pro($org) || ! class_exists('Fides_Organization_Catalog_Submission_Forms')) {
            return '';
        }
        return Fides_Organization_Catalog_Submission_Forms::form_login_url();
    }

    /**
     * Sign-in route for guests on Official/Pro listings, addressed to profile
     * managers only. Signing in grants nothing by itself: update_url() still
     * decides whether the signed-in account may edit.
     */
    public static function manager_sign_in_url(array $org): string {
        if (is_user_logged_in() || ! self::is_pro($org) || ! class_exists('Fides_Organization_Catalog_Submission_Forms')) {
            return '';
        }
        return Fides_Organization_Catalog_Submission_Forms::form_login_url();
    }

    /** "Manage your Official Listing" link for Community listings (renderOrganizationOfficialProfileCta). */
    public static function official_profile_url(array $org): string {
        if (! self::tier_ui_enabled() || self::is_pro($org) || ! class_exists('Fides_Organization_Catalog')
            || ! Fides_Organization_Catalog::official_profile_cta_setting()) {
            return '';
        }
        $plans = class_exists('Fides_Catalog_Org_Tier') ? Fides_Catalog_Org_Tier::plans_url() : home_url('/plans/');
        return add_query_arg(array('org' => rawurlencode((string) $org['id']), 'intent' => 'official-profile'), $plans);
    }

    public static function country_label(string $code): string {
        $code = strtoupper(trim($code));
        if ($code === '') {
            return '';
        }
        if (isset(self::COUNTRY_NAMES[ $code ])) {
            return self::COUNTRY_NAMES[ $code ];
        }
        if (function_exists('locale_get_display_region')) {
            $name = (string) locale_get_display_region('-' . $code, 'en');
            if ($name !== '' && strtoupper($name) !== $code) {
                return $name;
            }
        }
        return $code;
    }

    /** @return list<string> Canonical sector codes (orgSectorCodes). */
    public static function sector_codes(array $org): array {
        $codes = array();
        foreach ((array) ($org['sectors'] ?? array()) as $raw) {
            $code = is_string($raw) ? strtolower(trim($raw)) : '';
            if (! isset(self::SECTOR_LABELS[ $code ])) {
                $code = self::LEGACY_SECTORS[ $code ] ?? '';
            }
            if ($code !== '' && isset(self::SECTOR_LABELS[ $code ]) && ! in_array($code, $codes, true)) {
                $codes[] = $code;
            }
        }
        return $codes;
    }

    /** @return list<string> Alphabetical sector labels. */
    public static function sector_labels(array $org): array {
        $labels = array_map(static function ($code) {
            return self::SECTOR_LABELS[ $code ];
        }, self::sector_codes($org));
        natcasesort($labels);
        return array_values($labels);
    }

    /** @return list<string> Role codes (orgEcosystemRoleCodes, including its existing fallback). */
    public static function role_codes(array $org): array {
        $roles = isset($org['ecosystemRoles']) && is_array($org['ecosystemRoles']) ? $org['ecosystemRoles'] : array();
        if (! empty($org['ecosystemRoleCodes']) && is_array($org['ecosystemRoleCodes'])) {
            $codes = array_values(array_map('strval', $org['ecosystemRoleCodes']));
        } else {
            $map   = array(
                'personalWallets'  => 'personal_wallet_provider',
                'businessWallets'  => 'business_wallet_provider',
                'walletConnectors' => 'wallet_connector_provider',
                'credentialTypes'  => 'vc_type_authority',
                'issuers'          => 'issuer',
                'relyingParties'   => 'relying_party',
            );
            $codes = array();
            foreach ($map as $key => $code) {
                if (! empty($roles[ $key ])) {
                    $codes[] = $code;
                }
            }
        }
        // The crawler emits wallet_connector_provider only when that flag is on. A linked connector still makes the organization a provider.
        if (! empty($roles['walletConnectors']) && ! in_array('wallet_connector_provider', $codes, true)) {
            $codes[] = 'wallet_connector_provider';
        }
        return $codes;
    }

    /** @return list<string> Alphabetical role labels (orgEcosystemRoleLabels). */
    public static function role_labels(array $org): array {
        $labels = array_map(static function ($code) {
            return self::ROLE_LABELS[ $code ] ?? $code;
        }, self::role_codes($org));
        natcasesort($labels);
        return array_values(array_unique($labels));
    }

    public static function certification_label(string $code): string {
        return self::CERTIFICATION_LABELS[ $code ] ?? $code;
    }

    public static function qtsp_service_label(array $service): string {
        $code = trim((string) ($service['code'] ?? ''));
        if ($code !== '' && isset(self::QTSP_SERVICE_LABELS[ $code ])) {
            return self::QTSP_SERVICE_LABELS[ $code ];
        }
        $name = trim((string) ($service['name'] ?? ''));
        return $name !== '' ? $name : $code;
    }

    /** @return list<array{code:string, name:string}> sorted by code */
    public static function qtsp_services(array $certification): array {
        $list = isset($certification['details']['trustServices']) && is_array($certification['details']['trustServices'])
            ? $certification['details']['trustServices'] : array();
        $out = array();
        foreach ($list as $service) {
            if (is_array($service) && trim((string) ($service['code'] ?? '')) !== '') {
                $out[] = array('code' => trim((string) $service['code']), 'name' => trim((string) ($service['name'] ?? '')));
            }
        }
        usort($out, static function ($a, $b) {
            return strcmp($a['code'], $b['code']);
        });
        return $out;
    }

    /** @return list<array{component:string, loa:string, evidence:array<string, mixed>}> in canonical order */
    public static function diacc_components(array $certification): array {
        $list = isset($certification['details']['components']) && is_array($certification['details']['components'])
            ? $certification['details']['components'] : array();
        $out = array();
        foreach ($list as $component) {
            if (is_array($component) && trim((string) ($component['component'] ?? '')) !== '') {
                $out[] = array(
                    'component' => trim((string) $component['component']),
                    'loa'       => trim((string) ($component['loa'] ?? '')),
                    'evidence'  => isset($component['evidence']) && is_array($component['evidence']) ? $component['evidence'] : array(),
                );
            }
        }
        usort($out, static function ($a, $b) {
            return (self::DIACC_ORDER[ $a['component'] ] ?? 99) <=> (self::DIACC_ORDER[ $b['component'] ] ?? 99);
        });
        return $out;
    }

    /** "PCTF Digital Wallet Component at LOA3" (diaccComponentTitle). */
    public static function diacc_component_title(array $component): string {
        $key  = (string) $component['component'];
        $name = self::DIACC_LABELS[ $key ] ?? str_replace('_', ' ', $key);
        return 'PCTF ' . $name . ' Component' . ($component['loa'] !== '' ? ' at ' . $component['loa'] : '');
    }

    /** "12 Jul 2026" from the calendar date in an ISO timestamp. */
    public static function date_label(string $raw): string {
        if (! preg_match('/^(\d{4})-(\d{2})-(\d{2})/', $raw, $m)) {
            return '';
        }
        $month = (int) $m[2];
        return $month >= 1 && $month <= 12 ? (int) $m[3] . ' ' . self::MONTHS[ $month - 1 ] . ' ' . $m[1] : '';
    }

    public static function date_iso(string $raw): string {
        return preg_match('/^\d{4}-\d{2}-\d{2}/', $raw, $m) ? $m[0] : '';
    }

    /** "www.credenco.com" (orgWebsiteLabel). */
    public static function website_label(string $url): string {
        return (string) preg_replace(array('~^https?://~i', '~/$~'), '', trim($url));
    }

    /**
     * Published use cases that link this organization (links.organizations refId),
     * alphabetical by title: the same index as loadUseCaseIndex() in the listing.
     *
     * @return list<array<string, mixed>>
     */
    public static function use_cases_for(string $org_id): array {
        if (self::$use_cases === null) {
            self::$use_cases = array();
            $items = self::use_case_items();
            foreach ($items as $use_case) {
                $links = isset($use_case['links']['organizations']) && is_array($use_case['links']['organizations']) ? $use_case['links']['organizations'] : array();
                foreach ($links as $link) {
                    $ref = is_array($link) ? trim((string) ($link['refId'] ?? '')) : '';
                    if ($ref !== '' && ! isset(self::$use_cases[ $ref ][ (string) $use_case['id'] ])) {
                        self::$use_cases[ $ref ][ (string) $use_case['id'] ] = $use_case;
                    }
                }
            }
            $collator = class_exists('Collator') ? new Collator('en') : null;
            if ($collator) {
                $collator->setStrength(Collator::PRIMARY);
            }
            foreach (self::$use_cases as $ref => $list) {
                $list = array_values($list);
                usort($list, static function ($a, $b) use ($collator) {
                    $x = (string) ($a['title'] ?? $a['id']);
                    $y = (string) ($b['title'] ?? $b['id']);
                    return $collator ? (int) $collator->compare($x, $y) : strcasecmp($x, $y);
                });
                self::$use_cases[ $ref ] = $list;
            }
        }
        return self::$use_cases[ $org_id ] ?? array();
    }

    /** Linked use-case count per organization id (overview facts line). */
    public static function use_case_count(string $org_id): int {
        return count(self::use_cases_for($org_id));
    }

    /** True when the active use-case catalog could be read, including an empty catalog. */
    public static function use_case_source_ready(): bool {
        self::use_cases_for('');
        return self::$use_cases_available === true;
    }

    /**
     * Published use cases from the active catalog. The design class wins when that plugin is loaded.
     * Otherwise the shared catalog source, then the installed catalog file.
     *
     * @return list<array<string, mixed>>
     */
    private static function use_case_items(): array {
        if (class_exists('Fides_Use_Case_Design')) {
            self::$use_cases_available = true;
            return Fides_Use_Case_Design::items();
        }
        if (class_exists('Fides_Catalog_Source')) {
            $source = Fides_Catalog_Source::for('usecase');
            if ($source) {
                $items = $source->all();
                if (is_array($items) && $items !== array()) {
                    self::$use_cases_available = true;
                    return array_values(array_filter($items, 'is_array'));
                }
            }
        }
        $path = defined('WP_PLUGIN_DIR') ? WP_PLUGIN_DIR . '/fides-use-case-catalog/data/aggregated.json' : '';
        if ($path !== '' && is_readable($path)) {
            $data = json_decode((string) file_get_contents($path), true);
            if (is_array($data) && isset($data['useCases']) && is_array($data['useCases'])) {
                self::$use_cases_available = true;
                return array_values(array_filter($data['useCases'], 'is_array'));
            }
        }
        self::$use_cases_available = false;
        return array();
    }

    /**
     * Like count for a connector card, or null when the active catalog cannot provide one.
     */
    public static function connector_likes(string $id): ?int {
        if ($id === '') {
            return null;
        }
        if (class_exists('Fides_Connector_Design')) {
            return (int) Fides_Connector_Design::likes($id);
        }
        if (! class_exists('Fides_Catalog_Ratings') || ! method_exists('Fides_Catalog_Ratings', 'like_counts_for_ids')) {
            return null;
        }
        if (self::$connector_likes === null) {
            self::$connector_likes = array();
        }
        if (! array_key_exists($id, self::$connector_likes)) {
            $counts = Fides_Catalog_Ratings::like_counts_for_ids('connector', array($id));
            self::$connector_likes[ $id ] = is_array($counts) ? (int) ($counts[ $id ] ?? 0) : 0;
        }
        return (int) self::$connector_likes[ $id ];
    }

    /**
     * pro-news.json payload: the same file the listing loads (remote first,
     * bundled copy as fallback), cached for an hour.
     *
     * @return array<string, mixed>
     */
    public static function news_payload(): array {
        if (self::$news !== null) {
            return self::$news;
        }
        /** Filters the listing-news payload (tests inject fixtures here). */
        $payload = apply_filters('fides_organization_design_news_payload', null);
        if (! is_array($payload)) {
            $payload = get_transient(self::NEWS_TRANSIENT);
        }
        if (! is_array($payload)) {
            $payload  = null;
            $response = wp_remote_get('https://raw.githubusercontent.com/FIDEScommunity/fides-organization-catalog/main/data/pro-news.json', array('timeout' => 4));
            if (! is_wp_error($response) && (int) wp_remote_retrieve_response_code($response) === 200) {
                $decoded = json_decode((string) wp_remote_retrieve_body($response), true);
                $payload = is_array($decoded) && isset($decoded['organizations']) ? $decoded : null;
            }
            if ($payload === null) {
                $path    = FIDES_ORG_CATALOG_PATH . 'data/pro-news.json';
                $decoded = file_exists($path) ? json_decode((string) file_get_contents($path), true) : null;
                $payload = is_array($decoded) && isset($decoded['organizations']) ? $decoded : array();
            }
            set_transient(self::NEWS_TRANSIENT, $payload, HOUR_IN_SECONDS);
        }
        self::$news = $payload;
        return self::$news;
    }

    /**
     * Listing news for an organization: max 5 items with a title and http(s)
     * URL, none when listingNewsEnabled is false (listingNewsItems()).
     *
     * @return list<array{title:string, url:string, date:string, iso:string, source:string}>
     */
    public static function news_for(array $org): array {
        if (($org['listingNewsEnabled'] ?? null) === false) {
            return array();
        }
        $payload = self::news_payload();
        $entry   = $payload['organizations'][ (string) $org['id'] ] ?? array();
        $rows    = isset($entry['items']) && is_array($entry['items']) ? $entry['items'] : array();
        $out     = array();
        foreach ($rows as $row) {
            $title = is_array($row) ? trim((string) ($row['title'] ?? '')) : '';
            $url   = is_array($row) ? self::http_url((string) ($row['url'] ?? '')) : '';
            if ($title === '' || $url === '') {
                continue;
            }
            $kind   = (string) ($row['sourceKind'] ?? '');
            $source = trim((string) ($row['sourceLabel'] ?? ''));
            if ($source === '') {
                $source = $kind === 'github_release' ? 'GitHub release' : ($kind === 'press' ? 'Press' : '');
            }
            $out[] = array(
                'title'  => $title,
                'url'    => $url,
                'date'   => self::date_label((string) ($row['publishedAt'] ?? '')),
                'iso'    => self::date_iso((string) ($row['publishedAt'] ?? '')),
                'source' => $source,
            );
            if (count($out) === 5) {
                break;
            }
        }
        return $out;
    }

    /**
     * Data attributes with the editor-chosen Learn lines of the pilot overview (shared editorial links).
     * The roles line is for the role filter and introduction; the QTSP line is shown by the script only while a
     * QTSP certification filter is active. A context without an entry or a published target gives no attribute.
     */
    public static function learn_attributes(): string {
        if (! class_exists('Fides_DS_Editorial_Links')) {
            return '';
        }
        $out = '';
        foreach (array('Roles' => 'organization-overview:roles', 'Qtsp' => 'organization-overview:qtsp') as $name => $context) {
            $link = Fides_DS_Editorial_Links::resolved($context);
            if ($link === null) {
                continue;
            }
            $key  = strtolower($name);
            $out .= sprintf(
                ' data-learn-%1$s-url="%2$s" data-learn-%1$s-label="%3$s" data-learn-%1$s-text="%4$s"',
                $key,
                esc_attr($link['url']),
                esc_attr($link['label']),
                esc_attr($link['text'])
            );
        }
        return $out;
    }

    /**
     * Dark "Contribute" band closing the overview (Paper 20.3), the shared
     * use-case band with organization actions. Rendered next to the JS root
     * so the client-side overview never replaces it.
     */
    public static function contribute_band_html(string $add_url, string $update_url): string {
        $actions = array();
        if ($add_url !== '') {
            $actions[] = array('Add organization', $add_url);
        }
        if ($update_url !== '') {
            $actions[] = array('Update organization', $update_url);
        }
        return Fides_Use_Case_Design::contribute_band(array(
            'id'      => 'fides-org-contribute-title',
            'class'   => 'fides-org-contribute',
            'actions' => $actions,
            'text'    => 'Use the FIDES forms to submit an organization or request an update. A FIDES account is required. Submissions are reviewed before publication.',
            'note'    => 'We aggregate publicly available sources and information submitted by organizations themselves. FIDES Labs BV does not guarantee completeness, accuracy, or timeliness.',
            'data'    => 'https://github.com/FIDEScommunity/fides-organization-catalog',
            'email'   => 'catalog@fides.community',
        ));
    }

    /** Public http(s) URL, or '' for anything else. */
    public static function http_url($value): string {
        $url = is_string($value) ? trim($value) : '';
        if ($url === '' || ! preg_match('#^https?://#i', $url)) {
            return '';
        }
        return esc_url_raw($url);
    }

    /**
     * Outbound catalog link: add the organization-catalog UTM when the address has none.
     * Links that already carry utm_source, fides.community pages and mailto stay as they are.
     */
    public static function outbound_url(string $url): string {
        $url = self::http_url($url);
        if ($url === '' || stripos($url, 'mailto:') === 0) {
            return $url;
        }
        $host = (string) wp_parse_url($url, PHP_URL_HOST);
        if ($host === '' || preg_match('/(^|\.)fides\.community$/i', $host)) {
            return $url;
        }
        $query = (string) wp_parse_url($url, PHP_URL_QUERY);
        if ($query !== '' && preg_match('/(^|&)utm_source=/', $query)) {
            return $url;
        }
        return add_query_arg(array(
            'utm_source'   => 'fides.community',
            'utm_medium'   => 'referral',
            'utm_campaign' => 'organization_catalog',
        ), $url);
    }

    /** @return array{q:string, sort:string, view:string, page:int, filters:array<string, list<string>>} */
    public static function requested_state(): array {
        $get = static function (string $key): string {
            // phpcs:ignore WordPress.Security.NonceVerification.Recommended
            return isset($_GET[ $key ]) && is_string($_GET[ $key ]) ? trim((string) wp_unslash($_GET[ $key ])) : '';
        };
        $filters = array();
        foreach (array('role', 'country', 'sector', 'cert') as $group) {
            // phpcs:ignore WordPress.Security.NonceVerification.Recommended
            $raw = $_GET[ $group ] ?? '';
            if (is_array($raw)) {
                $parts = array();
                foreach ($raw as $value) {
                    if (is_string($value)) {
                        $parts[] = trim((string) wp_unslash($value));
                    }
                }
            } else {
                $raw = is_string($raw) ? trim((string) wp_unslash($raw)) : '';
                $parts = $raw === '' ? array() : array_map('trim', explode(',', $raw));
            }
            $filters[ $group ] = array_values(array_filter($parts, static function ($value) {
                return $value !== '';
            }));
        }
        $sort = $get('sort');
        $view = $get('view');
        $page = (int) $get('catalog_page');
        return array(
            'q'       => $get('q'),
            'sort'    => isset(self::SORTS[ $sort ]) ? $sort : 'updatedAt',
            'view'    => $view === 'list' ? 'list' : 'grid',
            'page'    => max(1, $page),
            'filters' => $filters,
        );
    }

    /** @param array<string, mixed> $state */
    public static function url_for(string $base, array $state): string {
        $args = array();
        if (($state['q'] ?? '') !== '') {
            $args['q'] = $state['q'];
        }
        foreach ((array) ($state['filters'] ?? array()) as $group => $values) {
            if ($values) {
                $args[ $group ] = implode(',', $values);
            }
        }
        if (($state['sort'] ?? 'updatedAt') !== 'updatedAt') {
            $args['sort'] = $state['sort'];
        }
        if (($state['view'] ?? 'grid') === 'list') {
            $args['view'] = 'list';
        }
        if ((int) ($state['page'] ?? 1) > 1) {
            $args['catalog_page'] = (int) $state['page'];
        }
        return $args ? add_query_arg($args, $base) : $base;
    }

    /** @param array<string, mixed> $state */
    public static function active_count(array $state): int {
        $n = 0;
        foreach ((array) ($state['filters'] ?? array()) as $values) {
            $n += count((array) $values);
        }
        return $n;
    }

    /**
     * @param list<array<string, mixed>> $items
     * @param array<string, mixed> $state
     * @return list<array<string, mixed>>
     */
    public static function filter_items(array $items, array $state): array {
        return array_values(array_filter($items, static function ($item) use ($state) {
            return self::matches($item, $state);
        }));
    }

    /** @param array<string, mixed> $item @param array<string, mixed> $state */
    public static function matches(array $item, array $state): bool {
        $q = strtolower(trim((string) ($state['q'] ?? '')));
        if ($q !== '') {
            $hay = strtolower(implode(' ', array(
                (string) ($item['name'] ?? ''),
                (string) ($item['legalName'] ?? ''),
                (string) ($item['description'] ?? ''),
                (string) ($item['id'] ?? ''),
                self::country_label((string) ($item['country'] ?? '')),
                implode(' ', self::role_labels($item)),
            )));
            if (strpos($hay, $q) === false) {
                return false;
            }
        }
        $filters = (array) ($state['filters'] ?? array());
        foreach (array('role' => self::role_codes($item), 'country' => array(strtoupper((string) ($item['country'] ?? ''))), 'sector' => self::sector_codes($item), 'cert' => self::cert_values($item)) as $group => $own) {
            $wanted = array_filter((array) ($filters[ $group ] ?? array()));
            if ($wanted && ! array_intersect($wanted, $own)) {
                return false;
            }
        }
        return true;
    }

    /** Parent certification codes plus qtsp:service and diacc:component values. @return list<string> */
    public static function cert_values(array $org): array {
        $out = array();
        foreach ((array) ($org['certifications'] ?? array()) as $cert) {
            if (! is_array($cert)) {
                continue;
            }
            $code = (string) ($cert['code'] ?? '');
            if ($code === '') {
                continue;
            }
            $out[] = $code;
            if ($code === 'qtsp') {
                foreach (self::qtsp_services($cert) as $service) {
                    $out[] = 'qtsp:' . $service['code'];
                }
            }
            if ($code === 'diacc') {
                foreach (self::diacc_components($cert) as $component) {
                    $key = (string) ($component['component'] ?? '');
                    if ($key !== '') {
                        $out[] = 'diacc:' . $key;
                    }
                }
            }
        }
        return array_values(array_unique($out));
    }

    /**
     * @param list<array<string, mixed>> $items
     * @param array<string, mixed> $state
     * @return list<array<string, mixed>>
     */
    public static function sort_items(array $items, array $state): array {
        $sort = (string) ($state['sort'] ?? 'updatedAt');
        usort($items, static function ($a, $b) use ($sort) {
            if ($sort === 'name') {
                return strcasecmp((string) $a['name'], (string) $b['name']);
            }
            $cmp = strcmp((string) ($b['updatedAt'] ?? ''), (string) ($a['updatedAt'] ?? ''));
            return $cmp !== 0 ? $cmp : strcasecmp((string) $a['name'], (string) $b['name']);
        });
        return $items;
    }

    /**
     * Checkbox options with counts that ignore the current group's own selection.
     *
     * @param list<array<string, mixed>> $items
     * @param array<string, mixed> $state
     * @return array<string, list<array{value:string, label:string, count:int}>>
     */
    public static function facets(array $items, array $state): array {
        $groups = array(
            'role'    => self::ROLE_LABELS,
            'country' => array(),
            'sector'  => self::SECTOR_LABELS,
            'cert'    => self::cert_option_labels(),
        );
        foreach ($items as $item) {
            $code = strtoupper((string) ($item['country'] ?? ''));
            if ($code !== '') {
                $groups['country'][ $code ] = self::country_label($code);
            }
        }
        $out = array();
        foreach ($groups as $group => $labels) {
            $probe = $state;
            $probe['filters'][ $group ] = array();
            $pool = self::filter_items($items, $probe);
            $counts = array();
            foreach ($pool as $item) {
                $values = $group === 'role' ? self::role_codes($item) : ($group === 'country' ? array(strtoupper((string) ($item['country'] ?? ''))) : ($group === 'sector' ? self::sector_codes($item) : self::cert_values($item)));
                foreach ($values as $value) {
                    if ($value !== '' && ($group !== 'role' && $group !== 'sector' && $group !== 'cert' || isset($labels[ $value ]) || $group === 'country')) {
                        $counts[ $value ] = ($counts[ $value ] ?? 0) + 1;
                    }
                }
            }
            $options = array();
            $keys = array_unique(array_merge(array_keys($counts), (array) ($state['filters'][ $group ] ?? array())));
            foreach ($keys as $value) {
                if ($group === 'role' && ! isset(self::ROLE_LABELS[ $value ])) {
                    continue;
                }
                if ($group === 'sector' && ! isset(self::SECTOR_LABELS[ $value ])) {
                    continue;
                }
                if ($group === 'cert' && ! isset($labels[ $value ]) && ! in_array($value, (array) ($state['filters']['cert'] ?? array()), true)) {
                    continue;
                }
                $label = $group === 'country' ? self::country_label($value) : ($labels[ $value ] ?? $value);
                $options[] = array('value' => $value, 'label' => $label, 'count' => (int) ($counts[ $value ] ?? 0));
            }
            usort($options, static function ($a, $b) {
                return strcasecmp($a['label'], $b['label']);
            });
            $out[ $group ] = $options;
        }
        return $out;
    }

    /** @return array<string, string> */
    public static function cert_option_labels(): array {
        $labels = self::CERTIFICATION_LABELS;
        foreach (self::QTSP_SERVICE_LABELS as $code => $label) {
            $labels[ 'qtsp:' . $code ] = 'QTSP · ' . $label;
        }
        foreach (self::DIACC_LABELS as $code => $label) {
            $labels[ 'diacc:' . $code ] = 'DIACC · ' . $label;
        }
        return $labels;
    }

    /**
     * KPI counts for the filtered list.
     *
     * @param list<array<string, mixed>> $items
     * @return array{organizations:int, issuers:int, walletProviders:int, relyingParties:int}
     */
    public static function metrics(array $items): array {
        $issuers = 0;
        $wallets = 0;
        $rps = 0;
        foreach ($items as $item) {
            $codes = self::role_codes($item);
            if (in_array('issuer', $codes, true)) {
                $issuers++;
            }
            if (array_intersect($codes, array('personal_wallet_provider', 'business_wallet_provider'))) {
                $wallets++;
            }
            if (in_array('relying_party', $codes, true)) {
                $rps++;
            }
        }
        return array(
            'organizations'   => count($items),
            'issuers'         => $issuers,
            'walletProviders' => $wallets,
            'relyingParties'  => $rps,
        );
    }

    /**
     * Local pilot or catalog detail URL when that catalog is loaded, otherwise empty.
     */
    public static function relation_href(string $key, string $id): string {
        if ($id === '') {
            return '';
        }
        if ($key === 'walletConnectors' && class_exists('Fides_Connector_Design')) {
            return Fides_Connector_Design::detail_url($id);
        }
        if (($key === 'personalWallets' || $key === 'businessWallets') && class_exists('Fides_Wallet_Design')) {
            return Fides_Wallet_Design::detail_url($id);
        }
        if ($key === 'issuers' && class_exists('Fides_Issuer_Design')) {
            return Fides_Issuer_Design::detail_url($id);
        }
        if ($key === 'relyingParties' && class_exists('Fides_RP_Design')) {
            return Fides_RP_Design::detail_url($id);
        }
        if ($key === 'credentialTypes' && class_exists('Fides_Credential_Design')) {
            return Fides_Credential_Design::detail_url($id);
        }
        return '';
    }

    /** Logo from the linked catalog record, when that catalog is loaded. */
    public static function relation_logo(string $key, string $id): string {
        $item = null;
        if ($key === 'walletConnectors' && class_exists('Fides_Connector_Design')) {
            $item = Fides_Connector_Design::find($id);
        } elseif (($key === 'personalWallets' || $key === 'businessWallets') && class_exists('Fides_Wallet_Design')) {
            $item = Fides_Wallet_Design::find($id);
        } elseif ($key === 'issuers' && class_exists('Fides_Issuer_Design')) {
            $item = Fides_Issuer_Design::find($id);
        } elseif ($key === 'relyingParties' && class_exists('Fides_RP_Design')) {
            $item = Fides_RP_Design::find($id);
        } elseif ($key === 'credentialTypes' && class_exists('Fides_Credential_Design')) {
            $item = Fides_Credential_Design::find($id);
        }
        if (! is_array($item)) {
            return '';
        }
        foreach (array('logo', 'logoUri') as $field) {
            $logo = self::http_url((string) ($item[ $field ] ?? ''));
            if ($logo !== '') {
                return $logo;
            }
        }
        $org_logo = is_array($item['organization'] ?? null) ? (string) ($item['organization']['logoUri'] ?? '') : '';
        return self::http_url($org_logo);
    }

    /**
     * Linked catalog rows that have a real destination.
     *
     * @return list<array{label:string, href:string, kind:string, logo:string}>
     */
    public static function linked_rows(array $org, string $key, string $kind, string $param, string $url_key): array {
        $roles = isset($org['ecosystemRoles']) && is_array($org['ecosystemRoles']) ? $org['ecosystemRoles'] : array();
        $urls  = class_exists('Fides_Organization_Catalog') ? Fides_Organization_Catalog::linked_catalog_urls() : array();
        $base  = rtrim((string) ($urls[ $url_key ] ?? ''), '/');
        $rows  = array();
        foreach ((array) ($roles[ $key ] ?? array()) as $entry) {
            if (! is_array($entry)) {
                continue;
            }
            $ref   = trim((string) ($entry['id'] ?? ''));
            $label = trim((string) ($entry['displayName'] ?? ''));
            $label = $label !== '' ? $label : $ref;
            $href  = self::relation_href($key, $ref);
            if ($href === '' && $base !== '') {
                $href = $base . '/?' . $param . '=' . rawurlencode($ref);
            }
            if ($label === '' || $ref === '' || $href === '') {
                continue;
            }
            // Only wallets and connectors carry a like count on their card; null means no count.
            $likes = null;
            if (($key === 'personalWallets' || $key === 'businessWallets') && class_exists('Fides_Wallet_Design')) {
                $likes = (int) Fides_Wallet_Design::likes($ref);
            } elseif ($key === 'walletConnectors') {
                $likes = self::connector_likes($ref);
            }
            $rows[] = array(
                'label' => $label,
                'href'  => $href,
                'kind'  => $kind,
                'logo'  => self::relation_logo($key, $ref),
                'likes' => $likes,
            );
        }
        return $rows;
    }
}
