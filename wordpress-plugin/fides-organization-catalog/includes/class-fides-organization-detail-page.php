<?php
/**
 * Organization record page for the design pilot.
 *
 * Header matches the approved connector page: Back, breadcrumb, listing tier, Visit website,
 * Edit from 1024px, Ask FIDES and Share. Sections follow the organization artboards.
 * Contact, book a meeting and claim stay at the bottom. Blue Pages is not rendered here.
 *
 * @package fides-organization-catalog
 */

if (! defined('ABSPATH')) {
    exit;
}

final class Fides_Organization_Detail_Page {

    private const NOT_PROVIDED = 'Not provided';

    private const ICON_EDIT     = '<svg aria-hidden="true" focusable="false" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z"/></svg>';
    private const ICON_MAIL     = '<svg class="fides-cx-btn__icon" aria-hidden="true" focusable="false" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>';
    private const ICON_CALENDAR = '<svg class="fides-cx-btn__icon" aria-hidden="true" focusable="false" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 11h18"/></svg>';
    private const ICON_SHARE    = '<svg aria-hidden="true" focusable="false" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><line x1="8.59" x2="15.42" y1="13.51" y2="17.49"/><line x1="15.41" x2="8.59" y1="6.51" y2="10.49"/></svg>';
    private const ICON_LINKEDIN = '<svg aria-hidden="true" focusable="false" width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M20.45 20.45h-3.55v-5.57c0-1.33-.03-3.04-1.85-3.04-1.85 0-2.13 1.45-2.13 2.94v5.67H9.36V9h3.41v1.56h.05c.47-.9 1.63-1.85 3.36-1.85 3.59 0 4.26 2.36 4.26 5.43v6.31zM5.34 7.43a2.06 2.06 0 1 1 0-4.12 2.06 2.06 0 1 1 0 4.12zM7.11 20.45H3.56V9h3.55v11.45zM22.23 0H1.77C.79 0 0 .77 0 1.73v20.54C0 23.23.79 24 1.77 24h20.46c.98 0 1.77-.77 1.77-1.73V1.73C24 .77 23.21 0 22.23 0z"/></svg>';
    private const ICON_LINK     = '<svg aria-hidden="true" focusable="false" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>';
    private const ICON_IMAGE    = '<svg class="fides-cx-media__icon" viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true" focusable="false"><rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="9" cy="10" r="2"/><path d="m21 16-5-5-9 9"/></svg>';

    /**
     * @param array<string, string> $atts
     */
    public static function render(array $atts): string {
        $fallback = trim((string) ($atts['id'] ?? ''));
        $id = Fides_Organization_Design::requested_id($fallback);
        $item = $id !== '' ? Fides_Organization_Design::find($id) : null;
        $listing = Fides_Organization_Design::local_url(trim((string) ($atts['listing_url'] ?? '')));
        if ($listing === '') {
            $listing = function_exists('fides_org_catalog_listing_path') ? home_url(fides_org_catalog_listing_path()) : home_url('/organizations/');
        }
        if ($item === null) {
            return '<div class="fides-ds fides-cx"><div class="fides-ds-page fides-cx__page"><div class="fides-cx-state fides-cx-state--missing"><h1 class="fides-cx-state__title">This organization is not in the catalog.</h1><p><a class="fides-cx-btn fides-cx-btn--outline" href="' . esc_url($listing) . '">Back to organizations</a></p></div></div></div>';
        }

        $name = (string) $item['name'];
        $country = Fides_Organization_Design::country_label((string) ($item['country'] ?? ''));
        $page_url = Fides_Organization_Design::detail_url((string) $item['id'], (string) get_permalink());
        $website = Fides_Organization_Design::http_url((string) ($item['website'] ?? ''));
        $update = Fides_Organization_Design::update_url($item);
        $ask = has_action('fides_assistant_enqueue_headless') !== false;
        if ($ask) {
            // Ask FIDES needs the headless assistant loaded on the record page too (as on the connector record page).
            do_action('fides_assistant_enqueue_headless');
        }
        $explorer = class_exists('Fides_DS_Site_Shell') ? Fides_DS_Site_Shell::url('/ecosystem-explorer/') : home_url('/ecosystem-explorer/');
        $use_case_base = trim((string) ($atts['use_case_detail_url'] ?? ''));
        $offerings = self::offering_products($item);
        $offering_text = self::offering_text($item);
        $news = Fides_Organization_Design::news_for($item);
        $ecosystem = self::ecosystem($item);
        $use_cases = self::use_cases($item, $use_case_base);
        $use_case_source_ready = Fides_Organization_Design::use_case_source_ready();
        $certs = self::certifications($item);
        // Matomo attributes, same contract as the classic modal: the organization is its own provider.
        $analytics = Fides_CX_Shell::analytics_attrs('organization', (string) $item['id'], $name, (string) preg_replace('/^org:/i', '', (string) $item['id']), $name);
        $sections = array(
            'about'          => 'About',
            'offerings'      => 'Offerings',
            'news'           => 'News',
            'ecosystem'      => 'Ecosystem',
            'certifications' => 'Certifications',
            'recognitions'   => 'Recognitions',
        );

        ob_start();
        ?>
<div class="fides-ds fides-cx fides-cx-detail" data-org-id="<?php echo esc_attr((string) $item['id']); ?>"<?php echo $analytics; // phpcs:ignore WordPress.Security.EscapeOutput ?>>
  <div class="fides-ds-page fides-cx__page">
    <?php
    if (class_exists('Fides_DS_Detail_Top')) {
        echo Fides_DS_Detail_Top::render(array( // phpcs:ignore WordPress.Security.EscapeOutput
            'back_url'     => $listing,
            'back_label'   => 'Back',
            'back_attrs'   => array('data-fides-ds-back' => 'organization', 'data-fides-ds-back-id' => (string) $item['id']),
            'crumbs'       => array(array('Ecosystem Explorer', $explorer), array('Organizations', $listing), array($name, '')),
            'page_header'  => true,
            'return_label' => 'Back to results',
        ));
    }
    ?>
    <header class="fides-cx-hero">
      <div class="fides-cx-hero__identity">
        <h1 class="fides-cx-hero__title fides-ssr-detail__name"><?php echo esc_html($name); ?></h1>
        <?php if ($country !== '') : ?><p class="fides-cx-hero__provider"><?php echo esc_html($country); ?></p><?php endif; ?>
        <?php echo self::tier_html($item); // phpcs:ignore WordPress.Security.EscapeOutput ?>
      </div>
      <div class="fides-cx-hero__side">
        <div class="fides-cx-hero__logo"><?php echo Fides_Organization_Overview::logo_html($item, true); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
      </div>
    </header>
    <div class="fides-cx-actionsrow">
      <?php if ($website !== '') : ?>
        <a class="fides-cx-btn fides-cx-btn--primary" href="<?php echo esc_url(Fides_Organization_Design::outbound_url($website)); ?>" rel="noopener" target="_blank"<?php echo $analytics !== '' ? ' data-sales-track="org-link" data-link-type="website" data-matomo-ignore="1"' . $analytics : ''; // phpcs:ignore WordPress.Security.EscapeOutput ?>><span>Visit website</span> <span aria-hidden="true">↗</span><span class="fides-ds-visually-hidden"> (opens in a new tab)</span></a>
      <?php endif; ?>
      <?php echo self::contact_buttons_html($item, $name); // phpcs:ignore WordPress.Security.EscapeOutput ?>
      <?php if ($update !== '') : ?>
        <a class="fides-cx-btn fides-cx-btn--outline fides-cx-edit" href="<?php echo esc_url($update); ?>" data-cx-edit><?php echo self::ICON_EDIT; // phpcs:ignore WordPress.Security.EscapeOutput ?><span>Edit</span><span class="fides-ds-visually-hidden"> this listing</span></a>
      <?php endif; ?>
      <div class="fides-cx-actionsrow__end">
        <?php if ($ask) : ?>
          <button type="button" class="fides-cx-btn fides-cx-btn--primary fides-cx-ask" data-cx-ask-fides="record" data-cx-ask-prefill="<?php echo esc_attr(sprintf(Fides_CX_Shell::translated('What services does %s offer?'), $name)); ?>" data-cx-ask-placeholder="<?php echo esc_attr(Fides_CX_Shell::translated('Ask anything about organizations…')); ?>"><span>Ask FIDES</span><span class="fides-ds-visually-hidden"> about this organization</span></button>
        <?php endif; ?>
        <?php echo self::share_html($page_url); // phpcs:ignore WordPress.Security.EscapeOutput ?>
      </div>
    </div>

    <nav class="fides-cx-tabs" aria-label="On this page" data-cx-tabs>
      <ul>
        <?php $first = true; foreach ($sections as $anchor => $title) : ?>
          <li><a href="#<?php echo esc_attr($anchor); ?>"<?php echo $first ? ' aria-current="true"' : ''; ?>><?php echo esc_html($title); ?></a></li>
        <?php $first = false; endforeach; ?>
      </ul>
    </nav>

    <div class="fides-cx-detail__body">
      <section class="fides-cx-section" id="about" aria-labelledby="about-title">
        <h2 class="fides-cx-h2" id="about-title">About</h2>
        <?php echo self::about_html($item); // phpcs:ignore WordPress.Security.EscapeOutput ?>
      </section>

      <section class="fides-cx-section" id="offerings" aria-labelledby="offerings-title">
        <h2 class="fides-cx-h2" id="offerings-title"><?php echo self::counted_title('Offerings', count($offering_text) + count($offerings), true); // phpcs:ignore WordPress.Security.EscapeOutput ?></h2>
        <?php if (! $offering_text && ! $offerings) : ?>
          <p class="fides-cx-wallets-empty">No offerings listed yet.</p>
        <?php else : ?>
          <?php echo self::relation_list($offerings, 'offerings', true); // phpcs:ignore WordPress.Security.EscapeOutput ?>
          <?php if ($offering_text) : ?>
            <div class="fides-cx-meta">
              <p><strong><?php echo $offerings ? 'Other offerings:' : 'Offerings:'; ?></strong> <?php echo esc_html(implode(' · ', $offering_text)); ?></p>
            </div>
          <?php endif; ?>
        <?php endif; ?>
      </section>

      <?php echo Fides_Organization_Design::learn_block(); // phpcs:ignore WordPress.Security.EscapeOutput ?>

      <section class="fides-cx-section" id="news" aria-labelledby="news-title">
        <h2 class="fides-cx-h2" id="news-title"><?php echo self::counted_title('News', count($news), true); // phpcs:ignore WordPress.Security.EscapeOutput ?></h2>
        <?php if (! $news) : ?>
          <p class="fides-cx-wallets-empty">No news listed yet.</p>
        <?php else : ?>
          <ul class="fides-cx-news" data-cx-wallets>
            <?php foreach ($news as $row) : ?>
              <li>
                <a class="fides-cx-wallet fides-relation-card fides-cx-news__card" href="<?php echo esc_url(Fides_Organization_Design::outbound_url($row['url'])); ?>" rel="noopener" target="_blank">
                  <span class="fides-cx-wallet__text">
                    <?php if ($row['date'] !== '' || $row['source'] !== '') : ?>
                      <span class="fides-cx-news__meta"><?php echo esc_html(trim($row['date'] . ($row['source'] !== '' ? ' · ' . $row['source'] : ''))); ?></span>
                    <?php endif; ?>
                    <span class="fides-cx-wallet__name fides-relation-card__title fides-cx-news__title"><?php echo esc_html($row['title']); ?></span>
                  </span>
                  <span class="fides-cx-wallet__arrow fides-relation-card__arrow" aria-hidden="true">→</span>
                  <span class="fides-ds-visually-hidden"> (opens in a new tab)</span>
                </a>
              </li>
            <?php endforeach; ?>
          </ul>
          <?php echo self::more_button(count($news), 'news items'); // phpcs:ignore WordPress.Security.EscapeOutput ?>
        <?php endif; ?>
      </section>

      <section class="fides-cx-section" id="ecosystem" aria-labelledby="ecosystem-title">
        <h2 class="fides-cx-h2" id="ecosystem-title">Ecosystem</h2>
        <?php if (! $ecosystem && ! $use_cases && $use_case_source_ready) : ?>
          <p class="fides-cx-wallets-empty">No linked ecosystem entries yet.</p>
        <?php else : ?>
          <?php if ($ecosystem) : ?>
            <div class="fides-cx-eco">
              <?php foreach ($ecosystem as $group) : ?>
                <div class="fides-cx-eco__group">
                  <h3 class="fides-cx-h3"><?php echo self::counted_title($group['label'], count($group['items'])); // phpcs:ignore WordPress.Security.EscapeOutput ?></h3>
                  <?php echo self::relation_list($group['items'], strtolower($group['label'])); // phpcs:ignore WordPress.Security.EscapeOutput ?>
                </div>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
          <?php if ($use_cases) : ?>
            <h3 class="fides-cx-h3"><?php echo self::counted_title('Use cases', count($use_cases)); // phpcs:ignore WordPress.Security.EscapeOutput ?></h3>
            <?php echo self::use_cases_html($use_cases); // phpcs:ignore WordPress.Security.EscapeOutput ?>
          <?php elseif (! $use_case_source_ready) : ?>
            <h3 class="fides-cx-h3">Use cases</h3>
            <p class="fides-cx-wallets-empty">Use cases could not be loaded right now.</p>
          <?php elseif (! $ecosystem) : ?>
            <p class="fides-cx-wallets-empty">No linked ecosystem entries yet.</p>
          <?php endif; ?>
        <?php endif; ?>
      </section>

      <div class="fides-cx-bottom">
      <section class="fides-cx-section" id="certifications" aria-labelledby="certifications-title">
        <h2 class="fides-cx-h2" id="certifications-title"><?php echo self::counted_title('Certifications', count($certs), true); // phpcs:ignore WordPress.Security.EscapeOutput ?></h2>
        <?php if (! $certs) : ?>
          <p class="fides-cx-wallets-empty">No certifications listed yet.</p>
        <?php else : ?>
          <div class="fides-cx-certs" role="table" aria-label="Certifications">
            <div class="fides-cx-cert fides-cx-cert--head" role="row"><div class="fides-cx-cert__name" role="columnheader">Certification</div><div class="fides-cx-cert__proof" role="columnheader">Proof</div></div>
            <?php echo implode('', $certs); // phpcs:ignore WordPress.Security.EscapeOutput ?>
          </div>
        <?php endif; ?>
      </section>

      <?php echo self::recognitions_html($item); // phpcs:ignore WordPress.Security.EscapeOutput ?>
      </div>

      <?php echo self::closing_html($item, $name); // phpcs:ignore WordPress.Security.EscapeOutput ?>
    </div>
    <?php echo class_exists('Fides_DS_Glossary') ? Fides_DS_Glossary::templates() : ''; // phpcs:ignore WordPress.Security.EscapeOutput ?>
  </div>
</div>
        <?php
        return (string) ob_get_clean();
    }

    /** @param array<string, mixed> $item */
    private static function tier_html(array $item): string {
        if (! Fides_Organization_Design::tier_ui_enabled()) {
            return '';
        }
        $official = Fides_Organization_Design::is_official($item);
        $label = $official ? 'Official Listing' : 'Community Listing';
        $text = $official
            ? 'The organization manages this listing and keeps it up to date.'
            : 'The FIDES community contributed this listing from public sources. The organization has not claimed it yet, so some details may be missing or out of date.';
        $info = '';
        if (class_exists('Fides_DS_Glossary') && method_exists('Fides_DS_Glossary', 'template_id')) {
            $id = Fides_DS_Glossary::template_id('org-tier-' . ($official ? 'official' : 'community'));
            $info = '<button type="button" class="fides-cx-info" data-fides-ds-term="' . esc_attr($id) . '" aria-haspopup="dialog" aria-label="' . esc_attr(Fides_CX_Shell::translated('What does ' . $label . ' mean?')) . '">'
                . '<svg viewBox="0 0 16 16" width="14" height="14" aria-hidden="true" focusable="false"><circle cx="8" cy="8" r="6.5" fill="none" stroke="currentColor" stroke-width="1.3"/><path d="M8 7v4.2M8 4.6v.1" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg></button>'
                . '<template id="' . esc_attr($id) . '" data-fides-ds-term-title="' . esc_attr($label) . '"><p>' . esc_html($text) . '</p></template>';
        }
        return '<p class="fides-cx-tier fides-cx-tier--' . ($official ? 'official' : 'community') . ' fides-cx-hero__tier"><span class="fides-cx-tier__badge">' . esc_html($label) . '</span>' . $info . '</p>';
    }

    private static function share_html(string $page_url): string {
        $shared = add_query_arg(array(
            'utm_source'   => 'linkedin',
            'utm_medium'   => 'social',
            'utm_campaign' => 'organization_share',
        ), $page_url);
        $linkedin = 'https://www.linkedin.com/sharing/share-offsite/?url=' . rawurlencode($shared);
        return '<div class="fides-cx-share" data-cx-share>'
            . '<button type="button" class="fides-cx-share__btn" aria-haspopup="menu" aria-expanded="false" aria-controls="fides-cx-share-menu" data-cx-share-url="' . esc_url($page_url) . '">'
            . self::ICON_SHARE . '<span class="fides-ds-visually-hidden">Share</span></button>'
            . '<div class="fides-cx-share__menu" id="fides-cx-share-menu" role="menu" hidden>'
            . '<p class="fides-cx-share__title">Share this organization</p>'
            . '<a class="fides-cx-share__option" role="menuitem" href="' . esc_url($linkedin) . '" target="_blank" rel="noopener noreferrer">' . self::ICON_LINKEDIN . '<span>Share on LinkedIn</span></a>'
            . '<button type="button" class="fides-cx-share__option" role="menuitem" data-cx-share-copy><span data-cx-share-copy-text>Copy link</span></button>'
            . '</div></div>';
    }

    /** @param array<string, mixed> $item */
    private static function about_html(array $item): string {
        $description = trim((string) ($item['description'] ?? ''));
        $text = $description !== ''
            ? '<div class="fides-cx-desc" data-cx-desc><div class="fides-cx-desc__body fides-ds-prose" id="fides-cx-desc-body">' . self::paragraphs($description) . '</div>'
                . '<button type="button" class="fides-cx-desc__toggle" aria-controls="fides-cx-desc-body" aria-expanded="false" data-cx-desc-toggle hidden><span data-cx-desc-more>Show more</span><span data-cx-desc-less hidden>Show less</span><span class="fides-ds-visually-hidden"> of the description</span></button></div>'
            : '<p class="fides-cx-muted">No description provided yet.</p>';

        $ids = isset($item['identifiers']) && is_array($item['identifiers']) ? $item['identifiers'] : array();
        $legal = trim((string) ($item['legalName'] ?? ''));
        $sectors = array_map(static function ($code) {
            return Fides_Organization_Design::SECTOR_LABELS[ $code ] ?? $code;
        }, Fides_Organization_Design::sector_codes($item));
        $details = array();
        if ($legal !== '') {
            $details['Legal name'] = $legal;
        }
        $details['Country'] = Fides_Organization_Design::country_label((string) ($item['country'] ?? ''));
        $details['Sector'] = implode(' · ', $sectors);
        $details['FIDES Manifesto Supporter'] = ! empty($item['fidesManifestoSupporter']) ? 'Yes' : 'No';
        // Only identifiers that were entered. Without any, three placeholders keep the block recognisable on wide screens.
        $identifiers = array();
        foreach (array('business_registration_number' => 'Registration no.', 'vat_number' => 'VAT number', 'lei' => 'LEI', 'eori' => 'EORI', 'euid' => 'EUID', 'duns' => 'D-U-N-S', 'gln' => 'GLN', 'did' => 'DID') as $key => $label) {
            $value = trim((string) ($ids[ $key ] ?? ''));
            if ($value !== '') {
                $identifiers[ $label ] = $value;
            }
        }
        $placeholders = ! $identifiers;
        if ($placeholders) {
            $identifiers = array('Registration no.' => '', 'VAT number' => '', 'LEI' => '');
        }
        $html = '<div class="fides-cx-about"><div class="fides-cx-about__text">' . $text . '</div>' . self::media_html($item) . '</div>';
        $html .= '<div class="fides-cx-specs fides-cx-specs--org"><section class="fides-cx-spec"><h3 class="fides-cx-spec__title">Organization details</h3><dl class="fides-cx-spec__rows">';
        foreach ($details as $label => $value) {
            $html .= self::row($label, $value);
        }
        $html .= '</dl></section><section class="fides-cx-spec' . ($placeholders ? ' fides-cx-wide-only' : '') . '"><h3 class="fides-cx-spec__title">Business identifiers</h3><dl class="fides-cx-spec__rows">';
        foreach ($identifiers as $label => $value) {
            $html .= self::row($label, $value);
        }
        $html .= '</dl></section></div>';

        // Tags: one quiet line, as on the use case record page (no heading, no chips).
        $tags = isset($item['tags']) && is_array($item['tags']) ? array_values(array_filter(array_map('strval', $item['tags']))) : array();
        if ($tags) {
            $html .= '<div class="fides-cx-meta"><p><strong>Tags:</strong> ' . esc_html(implode(' · ', $tags)) . '</p></div>';
        }

        return $html;
    }

    /** @param array<string, mixed> $item */
    private static function recognitions_html(array $item): string {
        $recognitions = isset($item['recognitions']) && is_array($item['recognitions']) ? $item['recognitions'] : array();
        $groups = array('awardsAndRecognitions' => 'Awards & recognitions', 'customerStories' => 'Customer stories');
        $body = '';
        $count = 0;
        foreach ($groups as $key => $label) {
            $cards = '';
            foreach ((array) ($recognitions[ $key ] ?? array()) as $entry) {
                if (! is_array($entry) || trim((string) ($entry['title'] ?? '')) === '') {
                    continue;
                }
                $title = trim((string) $entry['title']);
                $url = Fides_Organization_Design::http_url((string) ($entry['url'] ?? ''));
                $count++;
                $cards .= '<li class="fides-cx-recognition">' . ($url !== ''
                    ? '<a href="' . esc_url(Fides_Organization_Design::outbound_url($url)) . '" rel="noopener" target="_blank"><span>' . esc_html($title) . '</span> <span class="fides-cx-recognition__arrow" aria-hidden="true">↗</span><span class="fides-ds-visually-hidden"> (opens in a new tab)</span></a>'
                    : '<span>' . esc_html($title) . '</span>') . '</li>';
            }
            if ($cards !== '') {
                $body .= '<h3 class="fides-cx-recognitions__title">' . esc_html($label) . '</h3><ul class="fides-cx-recognitions">' . $cards . '</ul>';
            }
        }
        $html = '<section class="fides-cx-section" id="recognitions" aria-labelledby="recognitions-title">'
            . '<h2 class="fides-cx-h2" id="recognitions-title">' . self::counted_title('Recognitions', $count, true) . '</h2>';
        $html .= $body !== '' ? $body : '<p class="fides-cx-wallets-empty">No customer stories or recognitions listed yet.</p>';
        return $html . '</section>';
    }

    private static function row(string $label, string $value): string {
        $shown = $value !== '' ? esc_html($value) : '<span class="fides-cx-muted">' . esc_html(self::NOT_PROVIDED) . '</span>';
        return '<div class="fides-cx-spec__row"><dt>' . esc_html($label) . '</dt><dd>' . $shown . '</dd></div>';
    }

    private static function paragraphs(string $text): string {
        $parts = preg_split("/\n\s*\n/", $text) ?: array($text);
        $html = '';
        foreach ($parts as $part) {
            $part = trim($part);
            if ($part !== '') {
                $html .= '<p>' . esc_html($part) . '</p>';
            }
        }
        return $html;
    }

    /**
     * Description sits beside media. Real images and videos use the shared gallery; an empty record keeps the
     * same frame so the two columns do not collapse.
     *
     * @param array<string, mixed> $item
     */
    private static function media_html(array $item): string {
        $media = isset($item['media']) && is_array($item['media']) ? $item['media'] : array();
        $images = array();
        foreach ((array) ($media['images'] ?? array()) as $url) {
            $url = Fides_Organization_Design::http_url((string) $url);
            if ($url !== '') {
                $images[] = $url;
            }
        }
        $images = array_values(array_unique($images));
        $videos = array();
        foreach ((array) ($media['videos'] ?? array()) as $row) {
            $url = is_array($row) ? (string) ($row['url'] ?? '') : (string) $row;
            if (class_exists('Fides_DS_Gallery')) {
                $video = Fides_DS_Gallery::video($url, is_array($row) ? (string) ($row['provider'] ?? '') : null);
                if ($video !== null && ! isset($videos[ $video['url'] ])) {
                    $videos[ $video['url'] ] = $video;
                }
            }
        }
        $videos = array_values($videos);
        if (class_exists('Fides_DS_Gallery') && ($images || $videos)) {
            $items = Fides_DS_Gallery::items($images, $videos);
            $title = Fides_DS_Gallery::title(count($images), count($videos));
            $tiles = '';
            foreach ($items as $index => $entry) {
                $tiles .= '<li><a class="fides-ds-gallery__thumb fides-cx-tile" href="' . esc_url(Fides_Organization_Design::outbound_url($entry['url'])) . '" data-kind="' . esc_attr($entry['kind']) . '"'
                    . ' data-label="' . esc_attr($entry['label']) . '" data-poster="' . esc_url($entry['poster']) . '"'
                    . ' data-embed="' . esc_url($entry['embed']) . '" data-provider="' . esc_attr($entry['provider']) . '"'
                    . ($index === 0 ? ' aria-current="true"' : '') . '>'
                    . '<span class="fides-ds-gallery__thumb-media">' . ($entry['poster'] !== '' ? '<img src="' . esc_url($entry['poster']) . '" alt="" loading="lazy" decoding="async">' : '') . '</span>'
                    . '<span class="fides-ds-visually-hidden">Show ' . esc_html($entry['label']) . '</span></a></li>';
            }
            for ($i = count($items); $i < 3; $i++) {
                $tiles .= '<li class="fides-cx-tile fides-cx-tile--empty" aria-hidden="true">' . self::ICON_IMAGE . '</li>';
            }
            return '<div class="fides-cx-media" role="group" aria-label="' . esc_attr($title) . '">'
                . '<div class="fides-ds-gallery fides-cx-gallery" data-fides-ds-gallery>'
                . '<div class="fides-ds-gallery__stage" aria-live="polite">' . Fides_DS_Gallery::stage_html($items[0]) . '</div>'
                . '<ul class="fides-ds-gallery__strip fides-cx-tiles" aria-label="' . esc_attr($title) . '">' . $tiles . '</ul></div></div>';
        }
        // Same empty state as the connector page: the framed message plus three neutral placeholder tiles.
        $tiles = '';
        for ($i = 0; $i < 3; $i++) {
            $tiles .= '<li class="fides-cx-tile fides-cx-tile--empty" aria-hidden="true">' . self::ICON_IMAGE . '</li>';
        }
        return '<div class="fides-cx-media fides-cx-wide-only" role="group" aria-label="Media"><div class="fides-cx-gallery"><div class="fides-cx-media__empty">'
            . self::ICON_IMAGE . '<p>No videos or images provided yet.</p></div>'
            . '<ul class="fides-ds-gallery__strip fides-cx-tiles" aria-hidden="true">' . $tiles . '</ul></div></div>';
    }

    /**
     * @param list<array<string, mixed>> $rows
     */
    private static function relation_list(array $rows, string $noun, bool $all_on_narrow = false): string {
        if (! $rows) {
            return '';
        }
        $html = '<ul class="fides-cx-wallets' . ($all_on_narrow ? ' fides-cx-wallets--all-narrow' : '') . '" data-cx-wallets>';
        foreach ($rows as $row) {
            $html .= '<li>' . self::relation_card($row) . '</li>';
        }
        $html .= '</ul>';
        return $html . self::more_button(count($rows), $noun);
    }

    private static function more_button(int $count, string $noun): string {
        if ($count <= 2) {
            return '';
        }
        return '<button type="button" class="fides-cx-wallets-more" data-cx-wallets-more hidden aria-expanded="false">'
            . '<span data-cx-wallets-more-label>View all&nbsp;<span data-no-translation>' . esc_html((string) $count) . '</span>&nbsp;' . esc_html($noun) . '&nbsp;<span aria-hidden="true">→</span></span>'
            . '<span data-cx-wallets-less-label hidden>View less</span></button>';
    }

    /** Heading with the number behind it, as on the connector page ("Compatible wallets · 5"). */
    private static function counted_title(string $label, int $count, bool $hide_zero = false): string {
        if ($hide_zero && $count < 1) {
            return esc_html($label);
        }
        return '<span>' . esc_html($label) . '</span> <span aria-hidden="true">·</span> <span data-no-translation>' . esc_html((string) $count) . '</span>';
    }

    /** @param array<string, mixed> $row */
    private static function relation_card(array $row): string {
        $label = (string) ($row['label'] ?? '');
        $meta = (string) ($row['meta'] ?? $row['kind'] ?? '');
        $logo = (string) ($row['logo'] ?? '');
        $initial = $label !== '' ? mb_strtoupper(mb_substr($label, 0, 1)) : '?';
        $mark = $logo !== ''
            ? '<img src="' . esc_url($logo) . '" alt="" loading="lazy" decoding="async" data-cx-logo><span class="fides-cx-logo-fallback" aria-hidden="true" hidden>' . esc_html($initial) . '</span>'
            : '<span class="fides-cx-logo-fallback" aria-hidden="true">' . esc_html($initial) . '</span>';
        $like = isset($row['likes']) && class_exists('Fides_CX_Shell') ? Fides_CX_Shell::relation_likes((int) $row['likes']) : '';
        return '<a class="fides-cx-wallet fides-relation-card" href="' . esc_url((string) ($row['href'] ?? '')) . '">'
            . '<span class="fides-cx-wallet__logo">' . $mark . '</span>'
            . '<span class="fides-cx-wallet__text"><span class="fides-cx-wallet__name fides-relation-card__title">' . esc_html($label) . '</span>'
            . ($meta !== '' ? '<span class="fides-cx-wallet__provider">' . esc_html($meta) . '</span>' : '')
            . '</span>' . $like . '<span class="fides-cx-wallet__arrow fides-relation-card__arrow" aria-hidden="true">→</span></a>';
    }

    /** @return list<string> */
    private static function offering_text(array $item): array {
        $raw = $item['offerings'] ?? array();
        if (! is_array($raw)) {
            return array();
        }
        $out = array();
        foreach ($raw as $line) {
            $line = trim((string) $line);
            if ($line !== '') {
                $out[] = $line;
            }
        }
        return $out;
    }

    /** @return list<array{label:string, href:string, kind:string}> */
    private static function offering_products(array $item): array {
        return array_merge(
            Fides_Organization_Design::linked_rows($item, 'personalWallets', 'Personal wallet', 'wallet', 'walletCatalogUrl'),
            Fides_Organization_Design::linked_rows($item, 'businessWallets', 'Business wallet', 'wallet', 'walletCatalogUrl'),
            Fides_Organization_Design::linked_rows($item, 'walletConnectors', 'Wallet connector', 'connector', 'connectorCatalogUrl')
        );
    }

    /**
     * @return list<array{label:string, items:list<array{label:string, href:string, meta:string}>}>
     */
    private static function ecosystem(array $item): array {
        $groups = array();
        $map = array(
            array('Relying parties', 'relyingParties', 'Relying party', 'rp', 'rpCatalogUrl'),
            array('Issuers', 'issuers', 'Issuer', 'issuer', 'issuerCatalogUrl'),
            array('Credential types', 'credentialTypes', 'Credential type', 'credential', 'credentialCatalogUrl'),
        );
        foreach ($map as $spec) {
            $rows = Fides_Organization_Design::linked_rows($item, $spec[1], $spec[2], $spec[3], $spec[4]);
            if ($rows) {
                $items = array();
                foreach ($rows as $row) {
                    $items[] = array('label' => $row['label'], 'href' => $row['href'], 'meta' => $row['kind'], 'logo' => $row['logo'] ?? '');
                }
                $groups[] = array('label' => $spec[0], 'items' => $items);
            }
        }
        return $groups;
    }

    /** Existing use-case detail route: the design catalog when loaded, otherwise the active catalog share path. */
    private static function use_case_href(string $id, string $use_case_base): string {
        if ($id === '') {
            return '';
        }
        if (class_exists('Fides_Use_Case_Design')) {
            return Fides_Use_Case_Design::detail_url($id, $use_case_base);
        }
        if (function_exists('fides_use_case_catalog_share_path')) {
            return home_url(fides_use_case_catalog_share_path() . rawurlencode($id) . '/');
        }
        $urls = class_exists('Fides_Organization_Catalog') ? Fides_Organization_Catalog::linked_catalog_urls() : array();
        $base = rtrim((string) ($urls['useCaseCatalogUrl'] ?? ''), '/');
        return $base !== '' ? $base . '/?usecase=' . rawurlencode($id) : '';
    }

    /** @param array<string, mixed> $use_case */
    private static function use_case_country(array $use_case): string {
        if (class_exists('Fides_Use_Case_Design')) {
            return Fides_Use_Case_Design::country_label($use_case);
        }
        $code = trim((string) ($use_case['country'] ?? ''));
        if ($code === '') {
            return '';
        }
        if (function_exists('fides_use_case_catalog_country_display_name')) {
            return (string) fides_use_case_catalog_country_display_name($code);
        }
        return Fides_Organization_Design::country_label($code);
    }

    /** @param array<string, mixed> $use_case */
    private static function use_case_sector(array $use_case): string {
        if (class_exists('Fides_Use_Case_Design')) {
            return Fides_Use_Case_Design::sector_label($use_case);
        }
        $sector = trim((string) ($use_case['sector'] ?? ''));
        if ($sector === '') {
            return '';
        }
        if (function_exists('fides_use_case_catalog_sector_label')) {
            return (string) fides_use_case_catalog_sector_label($sector);
        }
        return Fides_Organization_Design::SECTOR_LABELS[ $sector ] ?? $sector;
    }

    /** @param array<string, mixed> $use_case */
    private static function use_case_image(array $use_case): string {
        if (class_exists('Fides_Use_Case_Design')) {
            return Fides_Use_Case_Design::image_url($use_case);
        }
        $image = trim((string) ($use_case['imageUrl'] ?? ''));
        if ($image !== '') {
            return $image;
        }
        $video = isset($use_case['video']) && is_array($use_case['video']) ? $use_case['video'] : array();
        if (! empty($video['url']) && (($video['provider'] ?? '') === 'youtube') && function_exists('fides_use_case_catalog_youtube_thumbnail_url')) {
            return (string) fides_use_case_catalog_youtube_thumbnail_url((string) $video['url']);
        }
        return '';
    }

    /**
     * Use cases as the large cards from the organization artboard: cover, summary,
     * country, production deployment and sector.
     *
     * @return list<array{title:string, href:string, summary:string, image:string, country:string, flag:string, deployment:string, sector:string}>
     */
    private static function use_cases(array $item, string $use_case_base): array {
        $cards = array();
        foreach (Fides_Organization_Design::use_cases_for((string) $item['id']) as $use_case) {
            if (! is_array($use_case) || empty($use_case['id'])) {
                continue;
            }
            $href = self::use_case_href((string) $use_case['id'], $use_case_base);
            if ($href === '') {
                continue;
            }
            $country = self::use_case_country($use_case);
            $sector = self::use_case_sector($use_case);
            $image = Fides_Organization_Design::http_url(self::use_case_image($use_case));
            $deployed = strtolower(trim((string) ($use_case['productionDeployment'] ?? '')));
            $summary = str_replace("\r\n", "\n", trim((string) ($use_case['summary'] ?? '')));
            $parts = preg_split("/\n\s*\n/", $summary) ?: array();
            $summary = trim((string) preg_replace('/\s+/u', ' ', (string) ($parts[0] ?? '')));
            $code = strtoupper(trim((string) ($use_case['country'] ?? '')));
            $cards[] = array(
                'title'      => (string) ($use_case['title'] ?? $use_case['id']),
                'href'       => $href,
                'summary'    => $summary,
                'image'      => $image,
                'country'    => $country,
                'flag'       => self::flag($code),
                'deployment' => $deployed === 'yes' ? 'Yes' : ($deployed === 'no' ? 'No' : ''),
                'sector'     => $sector,
            );
        }
        return $cards;
    }

    /** @param list<array{title:string, href:string, summary:string, image:string, country:string, flag:string, deployment:string, sector:string}> $cards */
    private static function use_cases_html(array $cards): string {
        $html = '';
        foreach ($cards as $card) {
            $media = $card['image'] !== ''
                ? '<img src="' . esc_url($card['image']) . '" alt="" loading="lazy" decoding="async">'
                : '<span>No cover image available</span>';
            $flag = $card['flag'] !== '' ? '<span aria-hidden="true">' . esc_html($card['flag']) . ' </span>' : '';
            $html .= '<li><a class="fides-cx-usecase" href="' . esc_url($card['href']) . '">'
                . '<span class="fides-cx-usecase__media">' . $media . '</span>'
                . '<span class="fides-cx-usecase__body"><span class="fides-cx-usecase__title">' . esc_html($card['title']) . '</span>'
                . ($card['summary'] !== '' ? '<span class="fides-cx-usecase__summary">' . esc_html($card['summary']) . '</span>' : '')
                . '</span><span class="fides-cx-usecase__facts">'
                . self::use_case_fact($flag . 'Country', $card['country'])
                . self::use_case_fact('Production deployment', $card['deployment'])
                . self::use_case_fact('Sector', $card['sector'])
                . '</span><span class="fides-cx-usecase__cta">View use case <span aria-hidden="true">→</span></span></a></li>';
        }
        return Fides_CX_Shell::slider($html, 'Use cases', 'fides-cx-slider--usecases');
    }

    private static function use_case_fact(string $label, string $value): string {
        $shown = $value !== '' ? esc_html($value) : '<span class="fides-cx-muted">' . esc_html(self::NOT_PROVIDED) . '</span>';
        return '<span class="fides-cx-usecase__fact"><span class="fides-cx-usecase__fact-label">' . $label . '</span><span class="fides-cx-usecase__fact-value">' . $shown . '</span></span>';
    }

    /** Regional-indicator flag for an ISO alpha-2 code. EU and other codes stay unmarked. */
    private static function flag(string $code): string {
        if (! preg_match('/^[A-Z]{2}$/', $code)) {
            return '';
        }
        $flag = '';
        foreach (str_split($code) as $char) {
            $flag .= mb_chr(127397 + ord($char), 'UTF-8');
        }
        return $flag;
    }

    /** @return list<string> */
    private static function certifications(array $item): array {
        $lines = array();
        foreach ((array) ($item['certifications'] ?? array()) as $cert) {
            if (! is_array($cert) || ! is_string($cert['code'] ?? null)) {
                continue;
            }
            $code = $cert['code'];
            $subs = array();
            if ($code === 'qtsp') {
                foreach (Fides_Organization_Design::qtsp_services($cert) as $service) {
                    $subs[] = Fides_Organization_Design::qtsp_service_label($service);
                }
            } elseif ($code === 'diacc') {
                foreach (Fides_Organization_Design::diacc_components($cert) as $component) {
                    $subs[] = Fides_Organization_Design::diacc_component_title($component);
                }
            }
            $html = '<div class="fides-cx-cert" role="row"><div class="fides-cx-cert__name" role="cell"><span class="fides-cx-cert__title">' . esc_html(Fides_Organization_Design::certification_label($code)) . '</span>';
            if ($subs) {
                $html .= '<ul class="fides-cx-cert__subs">';
                foreach ($subs as $sub) {
                    $html .= '<li>' . esc_html($sub) . '</li>';
                }
                $html .= '</ul>';
            }
            $html .= '</div>';
            $evidence = isset($cert['evidence']) && is_array($cert['evidence']) ? $cert['evidence'] : array();
            $href = '';
            $label = 'Proof';
            if (($evidence['kind'] ?? '') === 'url') {
                $href = Fides_Organization_Design::http_url((string) ($evidence['url'] ?? ''));
                $label = trim((string) ($evidence['label'] ?? '')) ?: 'Proof';
            } elseif (($evidence['kind'] ?? '') === 'verifiable_credential') {
                $href = Fides_Organization_Design::http_url((string) ($evidence['credentialUri'] ?? ''));
                $label = 'View credential';
            }
            $html .= '<div class="fides-cx-cert__proof" role="cell">'
                . ($href !== ''
                    ? '<a href="' . esc_url(Fides_Organization_Design::outbound_url($href)) . '" rel="noopener" target="_blank">' . esc_html($label) . ' <span aria-hidden="true">↗</span><span class="fides-ds-visually-hidden"> (opens in a new tab)</span></a>'
                    : '<span class="fides-cx-cert__none" aria-label="No proof provided">-</span>')
                . '</div>';
            $lines[] = $html . '</div>';
        }
        return $lines;
    }

    /** Contact and Book a meeting buttons for the actions row, only when the listing publishes them. */
    private static function contact_buttons_html(array $item, string $name): string {
        $contact = isset($item['contact']) && is_array($item['contact']) ? $item['contact'] : array();
        $email   = trim((string) ($contact['email'] ?? ''));
        $email   = is_email($email) ? $email : '';
        $meeting = Fides_Organization_Design::http_url((string) ($contact['bookMeetingUrl'] ?? ''));
        $html    = '';
        // Same Matomo contract as the classic modal: both buttons are link type "contact" of the organization itself.
        $track   = Fides_CX_Shell::analytics_attrs('organization', (string) $item['id'], $name, (string) preg_replace('/^org:/i', '', (string) $item['id']), $name);
        $track   = $track !== '' ? ' data-sales-track="org-link" data-link-type="contact" data-matomo-ignore="1"' . $track : '';
        if ($email !== '') {
            $html .= '<a class="fides-cx-btn fides-cx-btn--outline" href="' . esc_url('mailto:' . $email) . '"' . $track . '>' . self::ICON_MAIL . '<span class="fides-cx-btn__label">Contact</span><span class="fides-ds-visually-hidden"> ' . esc_html($name) . ' by email</span></a>';
        }
        if ($meeting !== '') {
            $html .= '<a class="fides-cx-btn fides-cx-btn--outline" href="' . esc_url(Fides_Organization_Design::outbound_url($meeting)) . '" rel="noopener" target="_blank"' . $track . '>' . self::ICON_CALENDAR . '<span class="fides-cx-btn__label">Book a meeting <span aria-hidden="true">↗</span></span><span class="fides-ds-visually-hidden"> (opens in a new tab)</span></a>';
        }
        return $html;
    }

    /** @param array<string, mixed> $item */
    private static function closing_html(array $item, string $name): string {
        // Only unofficial listings get a closing band: owners can claim the listing. Contact and Edit live in the actions row.
        $claim = Fides_Organization_Design::official_profile_url($item);
        if ($claim === '' || Fides_Organization_Design::is_pro($item)) {
            return '';
        }
        return '<section class="fides-cx-closing" id="contact" aria-labelledby="contact-title"><h2 class="fides-ds-visually-hidden" id="contact-title">Claim this listing</h2>'
            . '<div class="fides-cx-owner"><div class="fides-cx-owner__text"><p class="fides-cx-owner__title">Is this your organisation?</p><p class="fides-cx-owner__sub">Claim this listing to manage your organisation information and keep your ecosystem presence up to date.</p></div>'
            . '<a class="fides-cx-owner__link" href="' . esc_url($claim) . '">Claim this organization <span aria-hidden="true">→</span></a></div></section>';
    }
}
