import assert from 'node:assert/strict';
import { readFileSync } from 'node:fs';
import { join } from 'node:path';
import { describe, it } from 'node:test';

import Ajv2020 from 'ajv/dist/2020.js';
import addFormats from 'ajv-formats';

const schema = JSON.parse(
  readFileSync(join(process.cwd(), 'schemas', 'organization-catalog.schema.json'), 'utf8'),
);
const ajv = new Ajv2020({ allErrors: true });
addFormats(ajv);
const validate = ajv.compile(schema);

function catalogWithRecognitions(recognitions: unknown) {
  return {
    $schema: 'https://fides.community/schemas/organization-catalog/v1',
    organization: {
      id: 'org:example',
      name: 'Example',
      sectors: ['digital'],
      recognitions,
    },
  };
}

describe('organization certification schema', () => {
  it('accepts uidai_ovse with URL evidence and no details', () => {
    const valid = validate({
      $schema: 'https://fides.community/schemas/organization-catalog/v1',
      organization: {
        id: 'org:example-ovse',
        name: 'Example OVSE',
        sectors: ['digital'],
        country: 'IN',
        certifications: [
          {
            code: 'uidai_ovse',
            evidence: {
              kind: 'url',
              url: 'https://uidai.gov.in/en/ovse',
              label: 'UIDAI registered Offline Verification Seeking Entity',
            },
          },
        ],
      },
    });
    assert.equal(valid, true, JSON.stringify(validate.errors));
  });
});

describe('organization recognition schema', () => {
  it('accepts customer stories and awards with optional links', () => {
    const valid = validate(
      catalogWithRecognitions({
        customerStories: [{ title: 'National pilot', url: 'https://example.com/story' }],
        awardsAndRecognitions: [{ title: 'Global Digital Trust Award 2026' }],
      }),
    );
    assert.equal(valid, true, JSON.stringify(validate.errors));
  });

  it('rejects free-form certifications in organization recognitions', () => {
    const valid = validate(
      catalogWithRecognitions({
        certifications: [{ title: 'Free-form certificate' }],
      }),
    );
    assert.equal(valid, false);
  });

  it('requires at least one supported recognition item', () => {
    assert.equal(validate(catalogWithRecognitions({})), false);
    assert.equal(validate(catalogWithRecognitions({ customerStories: [] })), false);
  });
});

describe('organization newsSourceUrl schema', () => {
  const withNews = (newsSourceUrl: unknown) => ({
    $schema: 'https://fides.community/schemas/organization-catalog/v1',
    organization: { id: 'org:example', name: 'Example', sectors: ['digital'], newsSourceUrl },
  });

  it('accepts an https news page or feed', () => {
    assert.equal(validate(withNews('https://example.org/news')), true);
    assert.equal(validate(withNews('https://example.org/feed.xml')), true);
  });

  it('rejects http and non-URL values', () => {
    assert.equal(validate(withNews('http://example.org/news')), false);
    assert.equal(validate(withNews('not a url')), false);
  });
});
