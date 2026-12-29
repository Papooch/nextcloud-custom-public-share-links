/**
 * SPDX-FileCopyrightText: 2026 Papooch
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

const SHARE_PATH = /^(?:\/index\.php)?\/s\/[A-Za-z0-9-]+(?:[/?#]\S*)?$/

/** @typedef {{ privateAddress: string, publicAddress: string }} Addresses both without a trailing slash */

/**
 * Returns the share link with the public address in front. Any text that is not exactly one share
 * link of this Nextcloud comes back unchanged.
 *
 * @template T
 * @param {T} text what is about to be copied or shown
 * @param {Addresses} addresses
 * @return {T | string}
 */
export function rewriteIfShareLink(text, { privateAddress, publicAddress }) {
	if (typeof text !== 'string' || !text.startsWith(privateAddress)) {
		return text
	}
	const path = text.slice(privateAddress.length)
	return SHARE_PATH.test(path) ? publicAddress + path : text
}
