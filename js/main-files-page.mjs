/**
 * SPDX-FileCopyrightText: 2026 Papooch
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

// The entry point for the Files page. The other scripts only export functions and do nothing on
// their own. Every script has to be listed in LoadFilesPageScriptsListener.php too.

import { patchClipboardToRewriteLinks, patchPromptToRewriteLinks } from './rewrite-copied-links.mjs'
import { observePageToRewriteQrCodes } from './rewrite-qr-codes.mjs'

const { webRoot, publicAddress, shouldRewriteQrCodes } = window.OCP.InitialState.loadState('custom_public_share_links', 'files-page')

const addresses = {
	// Nextcloud builds links from the address in the browser's address bar, so this does the same.
	privateAddress: window.location.origin + webRoot,
	publicAddress,
}

// On plain HTTP, browsers have no clipboard and Nextcloud puts in a replacement on this event. Its
// listener was added first, so the replacement is there by the time this one runs.
window.addEventListener('DOMContentLoaded', () => {
	patchClipboardToRewriteLinks(addresses)
	patchPromptToRewriteLinks(addresses)
})

if (shouldRewriteQrCodes) {
	observePageToRewriteQrCodes(addresses)
}
