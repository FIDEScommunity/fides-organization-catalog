// Source types (what contributors write in community-catalogs/**/organization-catalog.json)

import type { OrganizationEcosystemRoleCode } from '../lib/ecosystemRoleCodes.js';

export type { OrganizationEcosystemRoleCode } from '../lib/ecosystemRoleCodes.js';
export {
  ORGANIZATION_ECOSYSTEM_ROLE_CODES,
  ORGANIZATION_ECOSYSTEM_ROLE_LABELS,
} from '../lib/ecosystemRoleCodes.js';

/** Closed sector taxonomy (schema enum). */
export type OrganizationSectorCode =
  | 'public_sector'
  | 'finance'
  | 'trade'
  | 'supply_chain'
  | 'manufacturing'
  | 'energy'
  | 'agriculture'
  | 'food'
  | 'retail'
  | 'healthcare'
  | 'education'
  | 'construction'
  | 'mobility'
  | 'digital';

export const ORGANIZATION_SECTOR_CODES: readonly OrganizationSectorCode[] = [
  'public_sector',
  'finance',
  'trade',
  'supply_chain',
  'manufacturing',
  'energy',
  'agriculture',
  'food',
  'retail',
  'healthcare',
  'education',
  'construction',
  'mobility',
  'digital',
] as const;

export type CertificationCode = 'iso27001' | 'iso27701' | 'qtsp' | 'soc2' | 'diacc' | 'uidai_ovse';

export type CertificationEvidence =
  | { kind: 'url'; url: string; label?: string }
  | {
      kind: 'verifiable_credential';
      format: 'jwt_vc' | 'sd_jwt_vc' | 'ldp_vc' | 'other';
      credentialUri: string;
      notes?: string;
    };

export interface QtspTrustService {
  code: string;
  name?: string;
}

export interface QtspCertificationDetails {
  trustServices: QtspTrustService[];
}

/** DIACC PCTF certified component code (schema enum). */
export type DiaccComponentCode = 'digital_wallet' | 'verified_person' | 'privacy';

export interface DiaccCertifiedComponent {
  component: DiaccComponentCode;
  /** Level of Assurance as published by DIACC (e.g. "LOA3"). */
  loa?: string;
  evidence?: CertificationEvidence;
}

export interface DiaccCertificationDetails {
  components: DiaccCertifiedComponent[];
}

export type CertificationDetails = QtspCertificationDetails | DiaccCertificationDetails;

export interface OrganizationCertification {
  code: CertificationCode;
  evidence?: CertificationEvidence;
  details?: CertificationDetails;
}

/** Optional organization identifiers (at most one value per type). */
/** Promotional media (Pro tier in public export). */
export interface OrganizationMedia {
  videos?: string[];
  images?: string[];
}

export interface RecognitionItem {
  title: string;
  url?: string;
}

export interface OrganizationRecognitions {
  customerStories?: RecognitionItem[];
  awardsAndRecognitions?: RecognitionItem[];
}

export interface OrganizationIdentifiers {
  business_registration_number?: string;
  vat_number?: string;
  lei?: string;
  eori?: string;
  euid?: string;
  duns?: string;
  gln?: string;
  did?: string;
}

export interface SourceOrganization {
  id: string;
  name: string;
  /** At least one sector (schema-enforced). */
  sectors: OrganizationSectorCode[];
  legalName?: string;
  description?: string;
  identifiers?: OrganizationIdentifiers;
  website?: string;
  logo?: string;
  country?: string;
  certifications?: OrganizationCertification[];
  tags?: string[];
  /** Pro-only: customer-facing services; searchable in the Trust Explorer. */
  offerings?: string[];
  /** Community (free) or Pro; set on WordPress export. */
  catalogTier?: 'Community' | 'Pro' | string;
  /** Curated Community listings that keep full public fields. */
  catalogListingDepth?: 'full';
  /** Listed on fides.community/manifesto FIDES Supporters section */
  fidesManifestoSupporter?: boolean;
  /** Official/Pro only. False opts out of harvested Latest news. Omitted means allowed. */
  listingNewsEnabled?: boolean;
  /** Official/Pro only. Public https news page or RSS/Atom feed the weekly news agent reads. */
  newsSourceUrl?: string;
  contact?: {
    email?: string;
    bookMeetingUrl?: string;
  };
  /** Optional self-declared ecosystem roles (multi-select in forms). */
  ecosystemRoleCodes?: OrganizationEcosystemRoleCode[];
  /** Pro-only: promotional videos and images for the public listing modal. */
  media?: OrganizationMedia;
  /** Full-listing only: customer references and awards. */
  recognitions?: OrganizationRecognitions;
}

export interface SourceOrganizationCatalog {
  $schema: string;
  organization: SourceOrganization;
  lastUpdated?: string;
}

// Ecosystem reference (link to an item in another catalog)

export interface EcosystemRef {
  id: string;
  displayName: string;
  catalogUrl?: string;
}

// Enriched / aggregated types (what ends up in data/aggregated.json)

export type OrganizationSource = 'community-catalog' | 'did-endpoint' | 'vc';

export interface AggregatedOrganization {
  id: string;
  name: string;
  sectors: OrganizationSectorCode[];
  legalName?: string;
  description?: string;
  identifiers?: OrganizationIdentifiers;
  website?: string;
  logoUri?: string;
  country?: string;
  certifications?: OrganizationCertification[];
  tags?: string[];
  offerings?: string[];
  /** Community (free) or Pro; Pro-only fields present only when Pro. */
  catalogTier?: 'Community' | 'Pro' | string;
  /** Curated Community listings that keep full public fields. */
  catalogListingDepth?: 'full';
  fidesManifestoSupporter?: boolean;
  /** Official/Pro only. False opts out of harvested Latest news. Omitted means allowed. */
  listingNewsEnabled?: boolean;
  /** Official/Pro only. Public https news page or RSS/Atom feed the weekly news agent reads. */
  newsSourceUrl?: string;
  contact?: {
    email?: string;
    bookMeetingUrl?: string;
  };
  media?: OrganizationMedia;
  recognitions?: OrganizationRecognitions;

  source: OrganizationSource;
  /** Community catalog JSON path relative to repo root (POSIX-style slashes). */
  catalogUrl: string;

  ecosystemRoles: {
    issuers: EcosystemRef[];
    credentialTypes: EcosystemRef[];
    personalWallets: EcosystemRef[];
    businessWallets: EcosystemRef[];
    walletConnectors: EcosystemRef[];
    relyingParties: EcosystemRef[];
  };

  /** Declared in community-catalog JSON (form submissions). */
  declaredEcosystemRoleCodes?: OrganizationEcosystemRoleCode[];
  /** Declared + cross-catalog derived roles (deduped); used for filters and display. */
  ecosystemRoleCodes: OrganizationEcosystemRoleCode[];

  /** Present when org has a DID; profileAvailable set by crawler against public Blue Pages API */
  bluePages?: {
    did: string;
    profileAvailable?: boolean;
    checkedAt?: string;
  };

  firstSeenAt: string;
  updatedAt: string;
  fetchedAt: string;
}

export interface AggregatedStats {
  totalOrganizations: number;
  byCountry: Record<string, number>;
  withIssuers: number;
  withCredentialTypes: number;
  withWallets: number;
  withWalletConnectors: number;
  withRelyingParties: number;
  /** DIDs with a successful Blue Pages validations response (crawler) */
  withBluePagesProfile?: number;
}

export interface AggregatedOrganizationCatalog {
  schemaVersion: string;
  catalogType: 'organization';
  lastUpdated: string;
  organizations: AggregatedOrganization[];
  stats: AggregatedStats;
}

export interface OrganizationHistoryState {
  [orgId: string]: {
    firstSeenAt: string;
  };
}
