<?php
/**
 * Plugin Name: FIDES Organization Catalog
 * Description: Displays the FIDES Community Organization Catalog with filters, search, and ecosystem explorer. When the master fides_catalog_ssr_enabled flag (provided by FIDES Community Tools Tiles ≥ 1.6.3) is enabled, the plugin also emits a server-rendered listing fallback, per-deeplink SEO meta tags and an Organization JSON-LD payload so organization detail URLs become indexable by search engines.
 * Version: 1.20.0-pilot.4
 * Author: FIDES Community
 * License: Apache-2.0
 * Text Domain: fides-organization-catalog
 */

if (!defined('ABSPATH')) exit;

define('FIDES_ORG_CATALOG_VERSION', '1.20.0-pilot.4');
define('FIDES_ORG_CATALOG_PATH', plugin_dir_path(__FILE__));
define('FIDES_ORG_CATALOG_URL', plugin_dir_url(__FILE__));
/** Bump this when share rewrite rules change so existing sites flush once. */
define('FIDES_ORG_CATALOG_SHARE_REWRITE_VERSION', '1.20.0-pilot.3');

/** @var string Option group for Settings → FIDES Org Catalog */
const FIDES_ORG_CATALOG_SETTINGS_GROUP = 'fides_org_catalog_settings';

require_once plugin_dir_path(__FILE__) . 'includes/organization-share-url.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-fides-organization-catalog-ssr.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-fides-organization-catalog-media-normalizer.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-fides-organization-catalog-recognitions-normalizer.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-fides-organization-catalog-submission-adapter.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-fides-organization-catalog-submission-forms.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-fides-organization-showcase.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-fides-organization-design.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-fides-organization-overview.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-fides-organization-detail-page.php';
Fides_Organization_Catalog_SSR::bootstrap();
Fides_Organization_Design::bootstrap();
Fides_Organization_Catalog_Submission_Adapter::bootstrap();
Fides_Organization_Catalog_Submission_Forms::bootstrap();
Fides_Organization_Showcase::bootstrap();

/**
 * Sanitize optional URL: empty string allowed (means “use default behavior”).
 *
 * @param mixed $value Raw option value.
 * @return string
 */
function fides_org_catalog_sanitize_optional_url($value) {
    $value = is_string($value) ? trim($value) : '';
    if ($value === '') {
        return '';
    }
    return esc_url_raw($value);
}

class Fides_Organization_Catalog {

    private static $instance = null;
    private $plugin_url;

    const DEFAULT_UPDATE_FORM_PATH = '/organizations-update/';

    public static function get_instance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        $this->plugin_url = plugin_dir_url(__FILE__);
        add_shortcode('fides_organization_catalog', [$this, 'render_shortcode']);
        add_shortcode('fides_organization_detail', [$this, 'render_detail_shortcode']);
        add_action('wp_enqueue_scripts', [$this, 'register_assets']);
        add_action('rest_api_init', [$this, 'register_rest_routes']);
        add_action('admin_menu', [$this, 'register_admin_menu']);
        add_action('admin_init', [$this, 'register_plugin_settings']);
    }

    public function register_admin_menu() {
        add_options_page(
            'FIDES Organization Catalog Settings',
            'FIDES Org Catalog',
            'manage_options',
            'fides-organization-catalog',
            [$this, 'render_settings_page']
        );
    }

    public function register_plugin_settings() {
        register_setting(FIDES_ORG_CATALOG_SETTINGS_GROUP, 'fides_org_catalog_github_data_url', [
            'type'              => 'string',
            'default'           => 'https://raw.githubusercontent.com/FIDEScommunity/fides-organization-catalog/main/data/aggregated.json',
            'sanitize_callback' => 'esc_url_raw',
        ]);
        register_setting(FIDES_ORG_CATALOG_SETTINGS_GROUP, 'fides_org_catalog_issuer_catalog_url', [
            'type'              => 'string',
            'default'           => 'https://fides.community/ecosystem-explorer/issuer-catalog/',
            'sanitize_callback' => 'esc_url_raw',
        ]);
        register_setting(FIDES_ORG_CATALOG_SETTINGS_GROUP, 'fides_org_catalog_credential_catalog_url', [
            'type'              => 'string',
            'default'           => 'https://fides.community/ecosystem-explorer/credential-catalog/',
            'sanitize_callback' => 'esc_url_raw',
        ]);
        register_setting(FIDES_ORG_CATALOG_SETTINGS_GROUP, 'fides_org_catalog_wallet_catalog_url', [
            'type'              => 'string',
            'default'           => 'https://fides.community/community-tools/personal-wallets/',
            'sanitize_callback' => 'esc_url_raw',
        ]);
        register_setting(FIDES_ORG_CATALOG_SETTINGS_GROUP, 'fides_org_catalog_rp_catalog_url', [
            'type'              => 'string',
            'default'           => 'https://fides.community/ecosystem-explorer/relying-party-catalog/',
            'sanitize_callback' => 'esc_url_raw',
        ]);
        register_setting(FIDES_ORG_CATALOG_SETTINGS_GROUP, 'fides_org_catalog_use_case_catalog_url', [
            'type'              => 'string',
            'default'           => 'https://fides.community/ecosystem-explorer/use-cases/',
            'sanitize_callback' => 'esc_url_raw',
        ]);
        register_setting(FIDES_ORG_CATALOG_SETTINGS_GROUP, 'fides_org_catalog_blue_pages_profile_base_url', [
            'type'              => 'string',
            'default'           => '',
            'sanitize_callback' => 'fides_org_catalog_sanitize_optional_url',
        ]);
        register_setting(FIDES_ORG_CATALOG_SETTINGS_GROUP, 'fides_org_catalog_update_form_url', [
            'type'              => 'string',
            'default'           => '',
            'sanitize_callback' => 'fides_org_catalog_sanitize_optional_url',
        ]);
        register_setting(FIDES_ORG_CATALOG_SETTINGS_GROUP, 'fides_org_catalog_show_official_profile_cta', [
            'type'              => 'boolean',
            'default'           => true,
            'sanitize_callback' => 'rest_sanitize_boolean',
        ]);
    }

    private function official_profile_cta_enabled() {
        $enabled = rest_sanitize_boolean(
            get_option('fides_org_catalog_show_official_profile_cta', true)
        );
        return (bool) apply_filters('fides_org_catalog_show_official_profile_cta', $enabled);
    }

    public function render_settings_page() {
        if (!current_user_can('manage_options')) {
            return;
        }
        ?>
        <div class="wrap">
            <h1><?php echo esc_html__('FIDES Organization Catalog', 'fides-organization-catalog'); ?></h1>
            <form method="post" action="options.php">
                <?php settings_fields(FIDES_ORG_CATALOG_SETTINGS_GROUP); ?>
                <h2 class="title"><?php echo esc_html__('Catalog URLs', 'fides-organization-catalog'); ?></h2>
                <p class="description">
                    <?php echo esc_html__('Defaults are used for the organization catalog shortcode. Shortcode attributes (e.g. credential_catalog_url="…") override these values on that page.', 'fides-organization-catalog'); ?>
                </p>
                <table class="form-table" role="presentation">
                    <tr>
                        <th scope="row">
                            <label for="fides_org_catalog_github_data_url"><?php echo esc_html__('Aggregated JSON URL', 'fides-organization-catalog'); ?></label>
                        </th>
                        <td>
                            <input type="url" class="large-text code" id="fides_org_catalog_github_data_url" name="fides_org_catalog_github_data_url"
                                   value="<?php echo esc_attr(get_option('fides_org_catalog_github_data_url', 'https://raw.githubusercontent.com/FIDEScommunity/fides-organization-catalog/main/data/aggregated.json')); ?>">
                            <p class="description"><?php echo esc_html__('Source URL for organization catalog data (aggregated.json).', 'fides-organization-catalog'); ?></p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">
                            <label for="fides_org_catalog_issuer_catalog_url"><?php echo esc_html__('Issuer catalog page URL', 'fides-organization-catalog'); ?></label>
                        </th>
                        <td>
                            <input type="url" class="large-text code" id="fides_org_catalog_issuer_catalog_url" name="fides_org_catalog_issuer_catalog_url"
                                   value="<?php echo esc_attr(get_option('fides_org_catalog_issuer_catalog_url', 'https://fides.community/ecosystem-explorer/issuer-catalog/')); ?>">
                            <p class="description"><?php echo esc_html__('Page with the issuer catalog shortcode (modal deep links).', 'fides-organization-catalog'); ?></p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">
                            <label for="fides_org_catalog_credential_catalog_url"><?php echo esc_html__('Credential catalog page URL', 'fides-organization-catalog'); ?></label>
                        </th>
                        <td>
                            <input type="url" class="large-text code" id="fides_org_catalog_credential_catalog_url" name="fides_org_catalog_credential_catalog_url"
                                   value="<?php echo esc_attr(get_option('fides_org_catalog_credential_catalog_url', 'https://fides.community/ecosystem-explorer/credential-catalog/')); ?>">
                            <p class="description"><?php echo esc_html__('Page with the credential catalog shortcode. Used for ?credential=cred:… links from the organization modal.', 'fides-organization-catalog'); ?></p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">
                            <label for="fides_org_catalog_wallet_catalog_url"><?php echo esc_html__('Wallet catalog page URL', 'fides-organization-catalog'); ?></label>
                        </th>
                        <td>
                            <input type="url" class="large-text code" id="fides_org_catalog_wallet_catalog_url" name="fides_org_catalog_wallet_catalog_url"
                                   value="<?php echo esc_attr(get_option('fides_org_catalog_wallet_catalog_url', 'https://fides.community/community-tools/personal-wallets/')); ?>">
                            <p class="description"><?php echo esc_html__('Personal wallets catalog page (modal deep links).', 'fides-organization-catalog'); ?></p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">
                            <label for="fides_org_catalog_rp_catalog_url"><?php echo esc_html__('Relying party catalog page URL', 'fides-organization-catalog'); ?></label>
                        </th>
                        <td>
                            <input type="url" class="large-text code" id="fides_org_catalog_rp_catalog_url" name="fides_org_catalog_rp_catalog_url"
                                   value="<?php echo esc_attr(get_option('fides_org_catalog_rp_catalog_url', 'https://fides.community/ecosystem-explorer/relying-party-catalog/')); ?>">
                            <p class="description"><?php echo esc_html__('Page with the RP catalog shortcode (modal deep links).', 'fides-organization-catalog'); ?></p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">
                            <label for="fides_org_catalog_use_case_catalog_url"><?php echo esc_html__('Use case catalog page URL', 'fides-organization-catalog'); ?></label>
                        </th>
                        <td>
                            <input type="url" class="large-text code" id="fides_org_catalog_use_case_catalog_url" name="fides_org_catalog_use_case_catalog_url"
                                   value="<?php echo esc_attr(get_option('fides_org_catalog_use_case_catalog_url', 'https://fides.community/ecosystem-explorer/use-cases/')); ?>">
                            <p class="description"><?php echo esc_html__('Page with the use case catalog shortcode. Used for ?usecase=… links in the Use cases accordion of the organization modal.', 'fides-organization-catalog'); ?></p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">
                            <label for="fides_org_catalog_blue_pages_profile_base_url"><?php echo esc_html__('Blue Pages profile base URL', 'fides-organization-catalog'); ?></label>
                        </th>
                        <td>
                            <input type="url" class="large-text code" id="fides_org_catalog_blue_pages_profile_base_url" name="fides_org_catalog_blue_pages_profile_base_url"
                                   value="<?php echo esc_attr(get_option('fides_org_catalog_blue_pages_profile_base_url', '')); ?>"
                                   placeholder="<?php echo esc_attr(home_url('/community-tools/blue-pages')); ?>">
                            <p class="description"><?php echo esc_html__('Optional. Leave empty to use this site’s /community-tools/blue-pages path. Used for “Open full profile” in the modal.', 'fides-organization-catalog'); ?></p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">
                            <label for="fides_org_catalog_update_form_url"><?php echo esc_html__('Organization update form page URL', 'fides-organization-catalog'); ?></label>
                        </th>
                        <td>
                            <input type="url" class="large-text code" id="fides_org_catalog_update_form_url" name="fides_org_catalog_update_form_url"
                                   value="<?php echo esc_attr(get_option('fides_org_catalog_update_form_url', '')); ?>"
                                   placeholder="<?php echo esc_attr(home_url(self::DEFAULT_UPDATE_FORM_PATH)); ?>">
                            <p class="description"><?php echo esc_html__('Page with [fides_organization_update_form]. Logged-in users see a “Suggest an update” icon in the organization modal linking here with ?org= pre-filled.', 'fides-organization-catalog'); ?></p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><?php echo esc_html__('Community profile action', 'fides-organization-catalog'); ?></th>
                        <td>
                            <input type="hidden" name="fides_org_catalog_show_official_profile_cta" value="0">
                            <label for="fides_org_catalog_show_official_profile_cta">
                                <input type="checkbox" id="fides_org_catalog_show_official_profile_cta"
                                       name="fides_org_catalog_show_official_profile_cta" value="1"
                                       <?php checked($this->official_profile_cta_enabled()); ?>>
                                <?php echo esc_html__('Show “Is this your organisation?” at the bottom of Community organization modals', 'fides-organization-catalog'); ?>
                            </label>
                            <p class="description">
                                <?php echo esc_html__('Links visitors to the Pro Plan page so they can manage their Official Listing.', 'fides-organization-catalog'); ?>
                            </p>
                        </td>
                    </tr>
                </table>
                <?php submit_button(); ?>
            </form>
        </div>
        <?php
    }

    /**
     * Public REST proxy for Blue Pages validations (avoids browser CORS).
     * GET fides-org-catalog/v1/blue-pages?did=did%3Aweb%3A...
     */
    public function register_rest_routes() {
        register_rest_route('fides-org-catalog/v1', '/blue-pages', [
            'methods'             => 'GET',
            'callback'            => [$this, 'rest_blue_pages_validations'],
            'permission_callback' => '__return_true',
            'args'                => [
                'did' => [
                    'required'          => true,
                    'type'              => 'string',
                    'sanitize_callback' => 'sanitize_text_field',
                ],
            ],
        ]);
    }

    /**
     * Resolve Blue Pages API base URL (shared with fides-blue-pages when active).
     */
    private function get_blue_pages_api_base() {
        $default = 'https://bluepages.fides.community/api/public/did';
        if (class_exists('BluePages_Fides_Plugin')) {
            $default = BluePages_Fides_Plugin::get_api_url();
        }
        return apply_filters('fides_org_catalog_blue_pages_api_url', $default);
    }

    /**
     * Map raw Blue Pages / gateway errors to short, public-safe copy (no Java stack traces).
     *
     * @param string $message   Raw upstream message.
     * @param int    $http_code HTTP status from upstream, or 0 if unknown.
     */
    private function sanitize_blue_pages_client_error_message($message, $http_code = 0) {
        $message = is_string($message) ? trim($message) : '';
        $lower   = strtolower($message);

        if (strpos($lower, 'illegalargumentexception') !== false
            || strpos($lower, 'java.lang.') !== false
            || strpos($lower, 'nosuchelementexception') !== false
            || strpos($lower, 'nullpointerexception') !== false) {
            return 'This DID is not registered in Blue Pages yet. Verified credentials will appear after the organization completes Blue Pages registration.';
        }

        if ($http_code === 404 || (strpos($lower, 'not found') !== false && strpos($lower, 'did') !== false)) {
            return 'This DID was not found in Blue Pages.';
        }

        if ($http_code >= 500 || strpos($lower, 'internal server error') !== false) {
            return 'Blue Pages could not load this profile. The DID may not be registered yet.';
        }

        if ($message === '' || $message === 'Upstream error') {
            return 'This DID is not registered in Blue Pages yet, or the profile could not be loaded.';
        }

        if (strlen($message) > 200 || strpos($message, '<') !== false || strpos($message, "\n") !== false) {
            return 'Blue Pages could not load this profile.';
        }

        return $message;
    }

    /**
     * @param WP_REST_Request $request
     * @return WP_REST_Response|WP_Error
     */
    public function rest_blue_pages_validations($request) {
        $did = (string) $request->get_param('did');
        $did = trim($did);

        if ($did === '' || strlen($did) > 768) {
            return new WP_REST_Response([
                'ok'    => false,
                'error' => 'Invalid DID parameter.',
            ], 400);
        }

        if (stripos($did, 'did:') !== 0) {
            return new WP_REST_Response([
                'ok'    => false,
                'error' => 'Only did: identifiers are allowed.',
            ], 400);
        }

        if (preg_match('#\s#', $did)) {
            return new WP_REST_Response([
                'ok'    => false,
                'error' => 'Invalid DID format.',
            ], 400);
        }

        $base = rtrim($this->get_blue_pages_api_base(), '/');
        $url  = $base . '/' . rawurlencode($did) . '/validations';

        $response = wp_remote_get($url, [
            'timeout' => 20,
            'headers' => [
                'Accept' => 'application/json',
            ],
        ]);

        if (is_wp_error($response)) {
            $err = $response->get_error_message();
            return new WP_REST_Response([
                'ok'    => false,
                'error' => $this->sanitize_blue_pages_client_error_message($err, 0),
            ], 200);
        }

        $code = (int) wp_remote_retrieve_response_code($response);
        $body = wp_remote_retrieve_body($response);
        $json = json_decode($body, true);

        if ($code >= 400) {
            $raw = '';
            if (is_array($json)) {
                $raw = (string) ($json['message'] ?? $json['title'] ?? $json['error'] ?? '');
            }
            if ($raw === '') {
                $raw = 'Upstream error';
            }
            $msg = $this->sanitize_blue_pages_client_error_message($raw, $code);
            return new WP_REST_Response([
                'ok'       => false,
                'error'    => $msg,
                'httpCode' => $code,
            ], 200);
        }

        if (!is_array($json)) {
            return new WP_REST_Response([
                'ok'    => false,
                'error' => $this->sanitize_blue_pages_client_error_message('Invalid JSON from Blue Pages API.', $code),
            ], 200);
        }

        return new WP_REST_Response([
            'ok'        => true,
            'data'      => $json,
            'fetchedAt' => gmdate('c'),
        ], 200);
    }

    public function register_assets() {
        $plugin_dir = plugin_dir_path(__FILE__);
        $ui_lib_css_path = $plugin_dir . 'assets/lib/fides-catalog-ui.css';
        $ui_lib_js_path = $plugin_dir . 'assets/lib/fides-catalog-ui.js';
        $ui_lib_css_version = file_exists($ui_lib_css_path) ? filemtime($ui_lib_css_path) : FIDES_ORG_CATALOG_VERSION;
        $ui_lib_js_version = file_exists($ui_lib_js_path) ? filemtime($ui_lib_js_path) : FIDES_ORG_CATALOG_VERSION;

        wp_register_style(
            'fides-organization-catalog',
            $this->plugin_url . 'assets/style.css',
            [],
            FIDES_ORG_CATALOG_VERSION
        );
        wp_register_style(
            'fides-organization-catalog-ui-lib',
            $this->plugin_url . 'assets/lib/fides-catalog-ui.css',
            array('fides-organization-catalog'),
            $ui_lib_css_version
        );
        wp_register_script(
            'fides-organization-catalog-ui-lib',
            $this->plugin_url . 'assets/lib/fides-catalog-ui.js',
            [],
            $ui_lib_js_version,
            true
        );
        wp_register_script(
            'fides-organization-catalog',
            $this->plugin_url . 'assets/organization-catalog.js',
            array('fides-organization-catalog-ui-lib'),
            FIDES_ORG_CATALOG_VERSION,
            true
        );

        // Base config on register (same pattern as wallet catalog) so tierUiEnabled is
        // always present before organization-catalog.js runs, even when the script is
        // enqueued outside the listing shortcode (e.g. catalog map modal).
        wp_localize_script(
            'fides-organization-catalog',
            'fidesOrganizationCatalog',
            $this->catalog_script_config()
        );
    }

    /**
     * JavaScript config for organization-catalog.js (shortcode attrs may override).
     *
     * @param array<string, mixed> $overrides Keys merged over defaults.
     * @return array<string, mixed>
     */
    private function catalog_script_config(array $overrides = []) {
        $update_opt = trim((string) get_option('fides_org_catalog_update_form_url', ''));
        $update_form_url = $update_opt !== ''
            ? esc_url_raw($update_opt)
            : home_url(self::DEFAULT_UPDATE_FORM_PATH);

        $bp_opt = trim((string) get_option('fides_org_catalog_blue_pages_profile_base_url', ''));
        $bp_profile_base = $bp_opt !== ''
            ? trailingslashit(esc_url_raw($bp_opt))
            : trailingslashit(home_url('/community-tools/blue-pages'));

        $aggregated_path = plugin_dir_path(__FILE__) . 'data/aggregated.json';
        $aggregated_version = file_exists($aggregated_path) ? (string) filemtime($aggregated_path) : '';
        $pro_news_path = plugin_dir_path(__FILE__) . 'data/pro-news.json';
        $pro_news_version = file_exists($pro_news_path) ? (string) filemtime($pro_news_path) : '';

        $base = [
            'pluginUrl'               => $this->plugin_url,
            'githubDataUrl'           => get_option(
                'fides_org_catalog_github_data_url',
                'https://raw.githubusercontent.com/FIDEScommunity/fides-organization-catalog/main/data/aggregated.json'
            ),
            'proNewsDataUrl'          => 'https://raw.githubusercontent.com/FIDEScommunity/fides-organization-catalog/main/data/pro-news.json',
            'cacheDataUrl'            => rest_url('fides-catalog/v1/aggregated/organization'),
            'aggregatedDataVersion'     => $aggregated_version,
            'proNewsDataVersion'        => $pro_news_version,
            'issuerCatalogUrl'        => self::catalog_page_url(
                'fides_org_catalog_issuer_catalog_url',
                '/ecosystem-explorer/issuer-catalog/',
                'https://fides.community/ecosystem-explorer/issuer-catalog/'
            ),
            'credentialCatalogUrl'      => self::catalog_page_url(
                'fides_org_catalog_credential_catalog_url',
                '/ecosystem-explorer/credential-catalog/',
                'https://fides.community/ecosystem-explorer/credential-catalog/'
            ),
            'walletCatalogUrl'          => self::catalog_page_url(
                'fides_org_catalog_wallet_catalog_url',
                '/community-tools/personal-wallets/',
                'https://fides.community/community-tools/personal-wallets/'
            ),
            'connectorCatalogUrl'       => self::catalog_page_url(
                'fides_org_catalog_connector_catalog_url',
                '/ecosystem-explorer/wallet-connectors/',
                'https://fides.community/ecosystem-explorer/wallet-connectors/'
            ),
            'rpCatalogUrl'              => self::catalog_page_url(
                'fides_org_catalog_rp_catalog_url',
                '/ecosystem-explorer/relying-party-catalog/',
                'https://fides.community/ecosystem-explorer/relying-party-catalog/'
            ),
            'useCaseCatalogUrl'         => self::catalog_page_url(
                'fides_org_catalog_use_case_catalog_url',
                '/ecosystem-explorer/use-cases/',
                'https://fides.community/ecosystem-explorer/use-cases/'
            ),
            'useCaseAggregatedDataUrl'  => get_option(
                'fides_org_catalog_use_case_aggregated_url',
                'https://raw.githubusercontent.com/FIDEScommunity/fides-use-case-catalog/main/data/aggregated.json'
            ),
            'bluePagesRestUrl'          => rest_url('fides-org-catalog/v1/blue-pages'),
            'bluePagesProfileBaseUrl'   => $bp_profile_base,
            'ratingsApiBase'            => rest_url('fides-catalog/v1/ratings'),
            'updateFormUrl'             => $update_form_url,
            'plansUrl'                  => class_exists('Fides_Catalog_Org_Tier')
                ? Fides_Catalog_Org_Tier::plans_url()
                : home_url('/plans/'),
            'showOfficialProfileCta'    => $this->official_profile_cta_enabled(),
            'isLoggedIn'                => is_user_logged_in(),
            'editAccess'                => class_exists('Fides_Catalog_Org_Tier')
                ? Fides_Catalog_Org_Tier::edit_access_for_user(get_current_user_id())
                : [
                    'isLoggedIn'  => is_user_logged_in(),
                    'isAdmin'     => current_user_can('manage_options'),
                    'ownedOrgIds' => [],
                    'proOrgIds'   => [],
                ],
            'tierUiEnabled'             => function_exists('fides_catalog_tier_ui_enabled') && fides_catalog_tier_ui_enabled(),
            'askFidesAvailable'         => has_action('fides_assistant_enqueue_headless') !== false,
            'askFidesPlaceholder'       => __('Ask anything about organizations…', 'fides-organization-catalog'),
            'sharePath'                 => fides_org_catalog_share_path(),
            'listingPath'               => fides_org_catalog_listing_path(),
        ];

        return array_merge($base, $overrides);
    }

    /**
     * Linked catalog pages from Settings → FIDES Org Catalog.
     *
     * @return array{issuerCatalogUrl:string, credentialCatalogUrl:string, walletCatalogUrl:string, connectorCatalogUrl:string, rpCatalogUrl:string, useCaseCatalogUrl:string}
     */
    public static function linked_catalog_urls(): array {
        return [
            'issuerCatalogUrl'     => self::catalog_page_url('fides_org_catalog_issuer_catalog_url', '/ecosystem-explorer/issuer-catalog/', 'https://fides.community/ecosystem-explorer/issuer-catalog/'),
            'credentialCatalogUrl' => self::catalog_page_url('fides_org_catalog_credential_catalog_url', '/ecosystem-explorer/credential-catalog/', 'https://fides.community/ecosystem-explorer/credential-catalog/'),
            'walletCatalogUrl'     => self::catalog_page_url('fides_org_catalog_wallet_catalog_url', '/community-tools/personal-wallets/', 'https://fides.community/community-tools/personal-wallets/'),
            'connectorCatalogUrl'  => self::catalog_page_url('fides_org_catalog_connector_catalog_url', '/ecosystem-explorer/wallet-connectors/', 'https://fides.community/ecosystem-explorer/wallet-connectors/'),
            'rpCatalogUrl'         => self::catalog_page_url('fides_org_catalog_rp_catalog_url', '/ecosystem-explorer/relying-party-catalog/', 'https://fides.community/ecosystem-explorer/relying-party-catalog/'),
            'useCaseCatalogUrl'    => self::catalog_page_url('fides_org_catalog_use_case_catalog_url', '/ecosystem-explorer/use-cases/', 'https://fides.community/ecosystem-explorer/use-cases/'),
        ];
    }

    /**
     * A saved catalog page wins. Otherwise use this site's published catalog page.
     * When that page is absent, keep the production address. Design-review record links
     * still prefer the local detail URL when that catalog plugin is loaded.
     */
    public static function catalog_page_url(string $option, string $path, string $production): string {
        static $cache = [];
        $key = $option . '|' . $path;
        if (isset($cache[$key])) {
            return $cache[$key];
        }
        $saved = trim((string) get_option($option, ''));
        if ($saved !== '') {
            return $cache[$key] = $saved;
        }
        $page = get_page_by_path(trim($path, '/'));
        if ($page instanceof WP_Post && $page->post_status === 'publish') {
            return $cache[$key] = home_url($path);
        }
        return $cache[$key] = $production;
    }

    /** Page with [fides_organization_update_form]: settings option, else the site default. */
    public static function update_form_url(): string {
        $update_opt = trim((string) get_option('fides_org_catalog_update_form_url', ''));
        return $update_opt !== '' ? esc_url_raw($update_opt) : home_url(self::DEFAULT_UPDATE_FORM_PATH);
    }

    public static function official_profile_cta_setting(): bool {
        return self::get_instance()->official_profile_cta_enabled();
    }

    public function render_detail_shortcode($atts) {
        $atts = shortcode_atts([
            'id' => '',
            'listing_url' => '',
            'use_case_detail_url' => '',
        ], $atts, 'fides_organization_detail');
        Fides_Organization_Design::enqueue();
        return Fides_Organization_Detail_Page::render($atts);
    }

    public function render_shortcode($atts, $content = null) {
        $atts = shortcode_atts([
            'design' => '',
            'title' => '',
            'intro' => '',
            'detail_url' => '',
            'add_url' => '',
            'listing_url' => '',
            'show_filters' => 'true',
            'show_search'  => 'true',
            'columns'      => '3',
            'theme'        => 'fides',
            'github_data_url' => get_option(
                'fides_org_catalog_github_data_url',
                'https://raw.githubusercontent.com/FIDEScommunity/fides-organization-catalog/main/data/aggregated.json'
            ),
            'issuer_catalog_url' => self::catalog_page_url(
                'fides_org_catalog_issuer_catalog_url',
                '/ecosystem-explorer/issuer-catalog/',
                'https://fides.community/ecosystem-explorer/issuer-catalog/'
            ),
            'credential_catalog_url' => self::catalog_page_url(
                'fides_org_catalog_credential_catalog_url',
                '/ecosystem-explorer/credential-catalog/',
                'https://fides.community/ecosystem-explorer/credential-catalog/'
            ),
            'wallet_catalog_url' => self::catalog_page_url(
                'fides_org_catalog_wallet_catalog_url',
                '/community-tools/personal-wallets/',
                'https://fides.community/community-tools/personal-wallets/'
            ),
            'connector_catalog_url' => self::catalog_page_url(
                'fides_org_catalog_connector_catalog_url',
                '/ecosystem-explorer/wallet-connectors/',
                'https://fides.community/ecosystem-explorer/wallet-connectors/'
            ),
            'rp_catalog_url' => self::catalog_page_url(
                'fides_org_catalog_rp_catalog_url',
                '/ecosystem-explorer/relying-party-catalog/',
                'https://fides.community/ecosystem-explorer/relying-party-catalog/'
            ),
            'use_case_catalog_url' => self::catalog_page_url(
                'fides_org_catalog_use_case_catalog_url',
                '/ecosystem-explorer/use-cases/',
                'https://fides.community/ecosystem-explorer/use-cases/'
            ),
            /** Base URL for “Open full profile” (trailing slash optional). Empty = settings option or home_url('/community-tools/blue-pages/'). */
            'blue_pages_profile_base_url' => '',
            /** Page with [fides_organization_update_form]. Empty = settings option or site default. */
            'update_form_url' => '',
        ], $atts, 'fides_organization_catalog');

        if (($atts['design'] ?? '') === 'pilot') {
            Fides_Organization_Design::enqueue();
            if (has_action('fides_assistant_enqueue_headless') !== false) {
                do_action('fides_assistant_enqueue_headless');
            }
            $atts['content'] = is_string($content) ? $content : '';
            return Fides_Organization_Overview::render($atts);
        }

        wp_enqueue_style('fides-organization-catalog');
        wp_enqueue_style('fides-organization-catalog-ui-lib');
        if (has_action('fides_assistant_enqueue_headless') !== false) {
            do_action('fides_assistant_enqueue_headless');
        }
        wp_enqueue_script('fides-organization-catalog');

        $bp_shortcode = trim((string) $atts['blue_pages_profile_base_url']);
        if ($bp_shortcode !== '') {
            $bp_profile_base = trailingslashit(esc_url_raw($bp_shortcode));
        } else {
            $bp_opt = trim((string) get_option('fides_org_catalog_blue_pages_profile_base_url', ''));
            if ($bp_opt !== '') {
                $bp_profile_base = trailingslashit(esc_url_raw($bp_opt));
            } else {
                $bp_profile_base = trailingslashit(home_url('/community-tools/blue-pages'));
            }
        }

        $update_shortcode = trim((string) $atts['update_form_url']);
        if ($update_shortcode !== '') {
            $update_form_url = esc_url_raw($update_shortcode);
        } else {
            $update_opt = trim((string) get_option('fides_org_catalog_update_form_url', ''));
            if ($update_opt !== '') {
                $update_form_url = esc_url_raw($update_opt);
            } else {
                $update_form_url = home_url(self::DEFAULT_UPDATE_FORM_PATH);
            }
        }

        wp_localize_script(
            'fides-organization-catalog',
            'fidesOrganizationCatalog',
            $this->catalog_script_config([
                'githubDataUrl'           => $atts['github_data_url'],
                'issuerCatalogUrl'        => $atts['issuer_catalog_url'],
                'credentialCatalogUrl'    => $atts['credential_catalog_url'],
                'walletCatalogUrl'        => $atts['wallet_catalog_url'],
                'connectorCatalogUrl'     => $atts['connector_catalog_url'],
                'rpCatalogUrl'            => $atts['rp_catalog_url'],
                'useCaseCatalogUrl'       => $atts['use_case_catalog_url'],
                'bluePagesProfileBaseUrl' => $bp_profile_base,
                'updateFormUrl'           => $update_form_url,
            ])
        );

        $initial_html = '';
        if (class_exists('Fides_Organization_Catalog_SSR')) {
            $initial_html = Fides_Organization_Catalog_SSR::build_initial_html(array(
                'show_filters' => $atts['show_filters'],
                'show_search'  => $atts['show_search'],
                'columns'      => $atts['columns'],
                'theme'        => $atts['theme'],
            ));
        }
        if ($initial_html === '') {
            $initial_html = '<p>Loading Organization Catalog…</p>';
        }

        return sprintf(
            '<div id="fides-org-catalog-root" data-show-filters="%s" data-show-search="%s" data-columns="%s" data-theme="%s">%s</div>',
            esc_attr($atts['show_filters']),
            esc_attr($atts['show_search']),
            esc_attr($atts['columns']),
            esc_attr($atts['theme']),
            $initial_html
        );
    }
}

/**
 * @param array<int, string> $vars
 * @return array<int, string>
 */
function fides_org_catalog_share_query_vars(array $vars): array {
    foreach (array('org', 'cert', 'sector', 'country', 'role', 'catalog_page') as $key) {
        $vars[] = $key;
    }
    return $vars;
}

/**
 * Keep listing filter parameters when WordPress builds a canonical redirect.
 *
 * @param string|false $redirect_url Computed canonical URL, or false.
 * @return string|false
 */
function fides_org_catalog_preserve_filter_query($redirect_url) {
    foreach (array('cert', 'sector', 'country', 'role', 'catalog_page') as $key) {
        // phpcs:ignore WordPress.Security.NonceVerification.Recommended
        if (isset($_GET[$key]) && (string) wp_unslash($_GET[$key]) !== '') {
            return false;
        }
    }
    return $redirect_url;
}

function fides_org_catalog_listing_page_id(): int {
    $path = trim(fides_org_catalog_listing_path(), '/');
    if ($path === '') {
        return 0;
    }
    $page = get_page_by_path($path);
    if ($page instanceof WP_Post) {
        return (int) $page->ID;
    }
    $segments = explode('/', $path);
    $leaf = end($segments);
    if (is_string($leaf) && $leaf !== '') {
        $page = get_page_by_path($leaf);
        if ($page instanceof WP_Post) {
            return (int) $page->ID;
        }
    }
    return 0;
}

function fides_org_catalog_register_share_rewrites(): void {
    // The design pilot detail page, when one exists, serves /organization/{id}/ like /connector/{id}/ does.
    $page_id = class_exists('Fides_Organization_Design') ? Fides_Organization_Design::pilot_detail_page_id() : 0;
    if ($page_id < 1) {
        $page_id = fides_org_catalog_listing_page_id();
    }
    if ($page_id < 1) {
        return;
    }
    $share = trim(fides_org_catalog_share_path(), '/');
    if ($share === '') {
        return;
    }
    add_rewrite_rule(
        '^' . preg_quote($share, '/') . '/([^/]+)/?$',
        'index.php?page_id=' . $page_id . '&org=$matches[1]',
        'top'
    );
}

function fides_org_catalog_maybe_flush_share_rewrites(): void {
    if (get_option('fides_org_catalog_share_rewrite') === FIDES_ORG_CATALOG_SHARE_REWRITE_VERSION) {
        return;
    }
    if (fides_org_catalog_listing_page_id() < 1) {
        return;
    }
    fides_org_catalog_register_share_rewrites();
    flush_rewrite_rules(false);
    update_option('fides_org_catalog_share_rewrite', FIDES_ORG_CATALOG_SHARE_REWRITE_VERSION);
}

/**
 * LinkedIn ignores ?org= on the listing page. Send those listing URLs to
 * the unique path. Update/submit forms also use ?org= and must not redirect.
 */
function fides_org_catalog_redirect_query_share_urls(): void {
    if (is_admin() || wp_doing_ajax() || (function_exists('wp_is_json_request') && wp_is_json_request())) {
        return;
    }
    if (isset($_SERVER['REQUEST_METHOD']) && strtoupper((string) $_SERVER['REQUEST_METHOD']) !== 'GET') {
        return;
    }
    // phpcs:ignore WordPress.Security.NonceVerification.Recommended
    if (empty($_GET['org'])) {
        return;
    }
    $request_uri = isset($_SERVER['REQUEST_URI']) ? wp_unslash((string) $_SERVER['REQUEST_URI']) : '';
    $path = wp_parse_url($request_uri, PHP_URL_PATH);
    $detail_page = class_exists('Fides_Organization_Design') ? Fides_Organization_Design::pilot_detail_page_id() : 0;
    $on_detail = $detail_page > 0 && is_page($detail_page);
    if (! $on_detail && ! fides_org_catalog_is_listing_request_path(is_string($path) ? $path : '')) {
        return;
    }
    $share = fides_org_catalog_share_path();
    if (is_string($path) && str_starts_with(trailingslashit($path), $share)) {
        return;
    }
    // phpcs:ignore WordPress.Security.NonceVerification.Recommended
    $id = sanitize_text_field(wp_unslash((string) $_GET['org']));
    if ($id === '' || strpos($id, '/') !== false) {
        return;
    }
    // On the pilot record page the short address is canonical (/organization/credenco/).
    if (class_exists('Fides_Organization_Design') && Fides_Organization_Design::short_share_urls()) {
        $requested = Fides_Organization_Design::requested_id($id);
        if (Fides_Organization_Design::find($requested) === null) {
            // An unknown record answers 404 directly, not a redirect to an address that then answers 404.
            status_header(404);
            nocache_headers();
            return;
        }
        wp_safe_redirect(Fides_Organization_Design::share_url($requested), 301);
        exit;
    }
    wp_safe_redirect(home_url($share . rawurlencode($id) . '/'), 301);
    exit;
}

/**
 * /organization/org%3Acredenco/ (the long form) answers 301 to /organization/credenco/ on the pilot record page, so
 * gathered links, bookmarks and search results keep working while one address is canonical.
 */
function fides_org_catalog_canonical_detail_redirect(): void {
    if (is_admin() || wp_doing_ajax() || ! class_exists('Fides_Organization_Design')) {
        return;
    }
    if (isset($_SERVER['REQUEST_METHOD']) && strtoupper((string) $_SERVER['REQUEST_METHOD']) !== 'GET') {
        return;
    }
    $detail_page = Fides_Organization_Design::pilot_detail_page_id();
    if ($detail_page < 1 || ! is_page($detail_page) || (string) get_query_var('org', '') === '') {
        return;
    }
    $request_uri = isset($_SERVER['REQUEST_URI']) ? wp_unslash((string) $_SERVER['REQUEST_URI']) : '';
    $path        = (string) wp_parse_url($request_uri, PHP_URL_PATH);
    $segments    = explode('/', trim($path, '/'));
    $last        = rawurldecode((string) end($segments));
    $id          = Fides_Organization_Design::requested_id();
    if ($id === '' || Fides_Organization_Design::find($id) === null) {
        return;
    }
    if ($last === Fides_Organization_Design::slug_for($id)) {
        return;
    }
    $query = (string) wp_parse_url($request_uri, PHP_URL_QUERY);
    $url   = Fides_Organization_Design::share_url($id) . ($query !== '' ? '?' . $query : '');
    wp_safe_redirect($url, 301);
    exit;
}

add_action('init', 'fides_org_catalog_register_share_rewrites', 6);
add_action('init', 'fides_org_catalog_maybe_flush_share_rewrites', 20);
add_filter('query_vars', 'fides_org_catalog_share_query_vars');
add_filter('redirect_canonical', 'fides_org_catalog_preserve_filter_query', 10, 1);
add_action('template_redirect', 'fides_org_catalog_redirect_query_share_urls', 1);
add_action('template_redirect', 'fides_org_catalog_canonical_detail_redirect', 1);

/** An unknown id on /organization/{id}/ answers 404 on the pilot detail page, like /connector/{id}/. */
function fides_org_catalog_detail_route_status(): void {
    if (! class_exists('Fides_Organization_Design')) {
        return;
    }
    $detail_page = Fides_Organization_Design::pilot_detail_page_id();
    if ($detail_page < 1 || ! is_page($detail_page) || (string) get_query_var('org', '') === '') {
        return;
    }
    $id = Fides_Organization_Design::requested_id();
    if ($id === '' || Fides_Organization_Design::find($id) === null) {
        status_header(404);
        nocache_headers();
    }
}
add_action('template_redirect', 'fides_org_catalog_detail_route_status', 2);

/** Sitemap, canonical and structured-data addresses of the shared catalog core follow the same short address. */
add_filter('fides_catalog_detail_url_for', static function ($url, $type, $item) {
    if ($type === 'organization' && is_array($item) && ! empty($item['id']) && class_exists('Fides_Organization_Design') && Fides_Organization_Design::short_share_urls()) {
        return Fides_Organization_Design::share_url((string) $item['id']);
    }
    return $url;
}, 10, 3);

/**
 * /organization/credenco/ carries the slug, the stored id is org:credenco. Without this lookup the shared SEO core finds
 * no record on the short address and prints no title, description, Open Graph or JSON-LD for it.
 */
add_filter('fides_catalog_find_item_fallback', static function ($item, $id, $type) {
    if ($item !== null || $type !== 'organization' || ! is_string($id) || ! preg_match('/^[A-Za-z0-9._~-]+$/', $id) || ! class_exists('Fides_Organization_Design')) {
        return $item;
    }
    return Fides_Organization_Design::find('org:' . $id);
}, 10, 3);

/**
 * Organization overview, record and forms use the same 1440px frame as the wallet views.
 * The theme content width would otherwise keep those pages narrower.
 */
function fides_org_catalog_is_organization_view(string $content): bool {
    return has_shortcode($content, 'fides_organization_detail')
        || has_shortcode($content, 'fides_organization_submit_form')
        || has_shortcode($content, 'fides_organization_update_form')
        || (has_shortcode($content, 'fides_organization_catalog') && strpos($content, 'design="pilot"') !== false);
}

add_filter('body_class', static function (array $classes): array {
    $post = is_singular() ? get_post() : null;
    if ($post instanceof WP_Post && fides_org_catalog_is_organization_view((string) $post->post_content)) {
        $classes[] = 'fides-organization-view';
    }
    return $classes;
});

add_action('wp_head', static function (): void {
    $post = is_singular() ? get_post() : null;
    if (! $post instanceof WP_Post || ! fides_org_catalog_is_organization_view((string) $post->post_content)) {
        return;
    }
    echo '<style id="fides-organization-view">'
        . 'body.fides-organization-view main#main{display:flow-root;background:var(--theme-palette-color-5,#fff)}'
        . 'body.fides-organization-view main#main .entry-content>.wp-block-stackable-spacer:first-child{margin-top:0;margin-bottom:0;'
        . 'background:var(--theme-palette-color-1,#0a6ef3);box-shadow:0 0 0 100vmax var(--theme-palette-color-1,#0a6ef3);clip-path:inset(0 -100vmax)}'
        . 'body.fides-organization-view .entry-content>:is(.fides-ds.fides-cx,.fides-org-submission-root,.fides-org-form-intro,.fides-use-case-card)'
        . '{max-width:none!important;width:auto!important;margin-inline:0!important}'
        . 'body.fides-organization-view .fides-org-form-intro{max-width:1440px;margin-inline:auto;padding:28px var(--fides-ds-space-6,32px) 0}'
        . "</style>\n";
}, 100);

Fides_Organization_Catalog::get_instance();
