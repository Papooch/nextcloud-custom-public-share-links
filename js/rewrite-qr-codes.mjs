/**
 * SPDX-FileCopyrightText: 2026 Papooch
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

// Used only when the admin has switched on QR codes, because it relies on Nextcloud internals.

import { rewriteIfShareLink } from './rewrite-share-link.mjs'

const QR_CODE_IMAGE = '.qr-code-dialog__img'

let isFailureLogged = false

/**
 * Nextcloud sets its own link again whenever it redraws the dialog, so every change is checked.
 *
 * @param {import('./rewrite-share-link.mjs').Addresses} addresses
 */
export function observePageToRewriteQrCodes(addresses) {
	new MutationObserver(() => rewriteQrCode(addresses)).observe(document.documentElement, {
		childList: true,
		subtree: true,
		attributes: true,
		attributeFilter: ['src'],
	})
}

/**
 * Nextcloud has no public way to change the QR code, so this sets the link inside its Vue
 * component, which then draws the code again.
 *
 * @param {import('./rewrite-share-link.mjs').Addresses} addresses
 */
function rewriteQrCode(addresses) {
	const image = document.querySelector(QR_CODE_IMAGE)
	if (!image) {
		return
	}
	const component = image.__vue__
	if (typeof component?.value !== 'string') {
		logFailureOnce()
		return
	}
	const publicLink = rewriteIfShareLink(component.value, addresses)
	if (publicLink !== component.value) {
		component.value = publicLink
	}
}

function logFailureOnce() {
	if (!isFailureLogged) {
		isFailureLogged = true
		console.warn('custom_public_share_links: this Nextcloud version draws QR codes differently, so they keep the private address')
	}
}
