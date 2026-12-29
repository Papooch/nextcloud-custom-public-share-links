/**
 * SPDX-FileCopyrightText: 2026 Papooch
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

// Provided by LoadFilesPageScriptsListener.php. Nextcloud builds links from the address in the browser's
// address bar, so that part comes from the page and not from the server.
const { webRoot, publicAddress } = window.OCP.InitialState.loadState('custom_public_share_links', 'addresses')

export const addresses = {
	nextcloudAddress: window.location.origin + webRoot,
	publicAddress,
}
