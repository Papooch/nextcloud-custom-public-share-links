/**
 * SPDX-FileCopyrightText: 2026 Papooch
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

// Nextcloud builds the links for its copy buttons in the browser, so they can only be rewritten here,
// on their way to the clipboard.

import { addresses } from './addresses-from-server.mjs'
import { rewriteIfShareLink } from './rewrite-share-link.mjs'

// On plain HTTP, browsers have no clipboard and Nextcloud puts in a replacement on this event. Its
// listener was added first, so the replacement is there by the time this one runs.
window.addEventListener('DOMContentLoaded', () => {
	rewriteCopiedLinks()
	rewritePromptedLinks()
})

function rewriteCopiedLinks() {
	const clipboard = navigator.clipboard
	if (!clipboard) {
		return
	}
	const writeText = clipboard.writeText.bind(clipboard)
	clipboard.writeText = (text) => writeText(rewriteIfShareLink(text, addresses))
}

/** When the browser refuses to copy, Nextcloud shows the link in a prompt to be copied by hand. */
function rewritePromptedLinks() {
	const prompt = window.prompt.bind(window)
	window.prompt = (message, defaultText) => prompt(message, rewriteIfShareLink(defaultText, addresses))
}
