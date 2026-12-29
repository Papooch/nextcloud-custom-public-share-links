/**
 * SPDX-FileCopyrightText: 2026 Papooch
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

// Nextcloud builds the links for its copy buttons in the browser, so they can only be rewritten here,
// on their way to the clipboard.

import { rewriteIfShareLink } from './rewrite-share-link.mjs'

/** @param {import('./rewrite-share-link.mjs').Addresses} addresses */
export function patchClipboardToRewriteLinks(addresses) {
	const clipboard = navigator.clipboard
	if (!clipboard) {
		return
	}
	const writeText = clipboard.writeText.bind(clipboard)
	clipboard.writeText = (text) => writeText(rewriteIfShareLink(text, addresses))
}

/**
 * When the browser refuses to copy, Nextcloud shows the link in a prompt to be copied by hand.
 *
 * @param {import('./rewrite-share-link.mjs').Addresses} addresses
 */
export function patchPromptToRewriteLinks(addresses) {
	const prompt = window.prompt.bind(window)
	window.prompt = (message, defaultText) => prompt(message, rewriteIfShareLink(defaultText, addresses))
}
