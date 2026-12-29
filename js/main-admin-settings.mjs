/**
 * SPDX-FileCopyrightText: 2026 Papooch
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

const APP_ID = 'custom_public_share_links'

const form = /** @type {HTMLFormElement} */ (document.getElementById('custom-public-share-links'))
const addressInput = /** @type {HTMLInputElement} */ (document.getElementById('custom-public-share-links-public-address'))
const qrCodesCheckbox = /** @type {HTMLInputElement} */ (document.getElementById('custom-public-share-links-qr-codes'))
const emailsCheckbox = /** @type {HTMLInputElement} */ (document.getElementById('custom-public-share-links-emails'))
const result = /** @type {HTMLElement} */ (document.getElementById('custom-public-share-links-result'))

form.addEventListener('submit', async (event) => {
	event.preventDefault()
	showResult('')
	try {
		addressInput.value = await saveSettings()
		showResult(window.t(APP_ID, 'Saved'))
	} catch (error) {
		showError(error instanceof Error ? error.message : String(error))
	}
})

/**
 * @return {Promise<string>} the saved address, without a trailing slash
 */
async function saveSettings() {
	const response = await fetch(window.OC.generateUrl('/apps/custom_public_share_links/settings'), {
		method: 'PUT',
		headers: {
			'Content-Type': 'application/json',
			requesttoken: window.OC.requestToken,
		},
		body: JSON.stringify({
			publicAddress: addressInput.value,
			rewriteQrCodes: qrCodesCheckbox.checked,
			rewriteEmails: emailsCheckbox.checked,
		}),
	})
	const answer = await response.json()
	if (!response.ok) {
		throw new Error(answer.message || window.t(APP_ID, 'The settings could not be saved.'))
	}
	return answer.publicAddress
}

/** @param {string} message */
function showResult(message) {
	result.classList.remove('custom-public-share-links-error')
	result.textContent = message
}

/** @param {string} message */
function showError(message) {
	result.classList.add('custom-public-share-links-error')
	result.textContent = message
}
