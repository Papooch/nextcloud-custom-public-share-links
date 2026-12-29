import assert from 'node:assert/strict'
import { describe, it } from 'node:test'
import { rewriteIfShareLink } from '../../js/rewrite-share-link.mjs'

const NEXTCLOUD = 'https://cloud.lan:8443/nextcloud'
const PUBLIC = 'https://share.example.com'
const addresses = { nextcloudAddress: NEXTCLOUD, publicAddress: PUBLIC }

describe('given a share link', () => {
	for (const path of ['/s/AbC123', '/index.php/s/holiday-photos', '/s/AbC123?dir=/a#b']) {
		it(`then only its address changes: ${path}`, () => {
			assert.equal(rewriteIfShareLink(NEXTCLOUD + path, addresses), PUBLIC + path)
		})
	}
})

describe('given anything else', () => {
	const otherTexts = {
		'an internal link': `${NEXTCLOUD}/f/123`,
		'a path that starts alike': `${NEXTCLOUD}/s/abc_def`,
		'a share link with text after it': `${NEXTCLOUD}/s/AbC123 is the link`,
		'a share link with text before it': `See ${NEXTCLOUD}/s/AbC123`,
		'a share link of another server': 'https://cloud.lan/nextcloud/s/AbC123',
		'no text': undefined,
	}
	for (const [description, text] of Object.entries(otherTexts)) {
		it(`then nothing changes: ${description}`, () => {
			assert.equal(rewriteIfShareLink(text, addresses), text)
		})
	}
})
