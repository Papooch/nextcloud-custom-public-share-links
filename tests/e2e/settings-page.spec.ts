import { expect, test, type APIRequestContext, type Page } from '@playwright/test'
import {
	PUBLIC, connectAsAdmin, createShare, logIn, removeConfigFile, saveSettings, shareLink, uploadFile, writeConfigFile,
} from './nextcloud.ts'

// Firefox, because it is the browser that scrolls to a focused checkbox even when that is off-screen.
test.use({ browserName: 'firefox', permissions: [], launchOptions: {} })

let admin: APIRequestContext

test.beforeAll(async () => {
	admin = await connectAsAdmin()
})

test.beforeEach(async () => {
	await saveSettings(admin, { publicAddress: 'https://saved.example.com' })
})

test.describe('given no settings in config.php', () => {
	test('when an admin saves, then the page stays in view, valid settings are kept and a bad address is refused', async ({ page }) => {
		const { form, address, qrCode, emails } = await openSettings(page)

		await address.fill(`${PUBLIC}/`)
		await form.getByText('Rewrite public share links in QR codes').click()
		await expect(address).toBeInViewport()
		await form.getByRole('button', { name: 'Save' }).click()
		await expect(form.getByRole('status')).toHaveText('Saved')

		await address.fill('share.example.com')
		await form.getByRole('button', { name: 'Save' }).click()
		await expect(form.getByRole('status')).toContainText('Enter an address such as')

		await page.reload()
		await expect(address).toHaveValue(PUBLIC)
		await expect(qrCode).toBeChecked()
		await expect(emails).not.toBeChecked()
	})
})

test.describe('given settings in config.php', () => {
	test.afterEach(() => {
		removeConfigFile()
	})

	test('when the page is opened, then they are read-only, and they win over the saved ones', async ({ page }) => {
		writeConfigFile({
			'custom_public_share_links.public_address': PUBLIC,
			'custom_public_share_links.rewrite_qr_codes': true,
			'custom_public_share_links.rewrite_emails': false,
		})

		const { address, qrCode, emails } = await openSettings(page)
		await expect(address).toHaveValue(PUBLIC)
		await expect(address).not.toBeEditable()
		await expect(qrCode).toBeChecked()
		await expect(qrCode).toBeDisabled()
		await expect(emails).not.toBeChecked()
		await expect(emails).toBeDisabled()

		const share = await createShare(admin, await uploadFile(admin))
		expect(share.url).toMatch(shareLink(PUBLIC, share.token))
	})
})

async function openSettings(page: Page) {
	await logIn(page)
	await page.goto('/index.php/settings/admin/sharing')
	const form = page.locator('#custom-public-share-links')
	return {
		form,
		address: form.getByRole('textbox', { name: 'Public address' }),
		qrCode: form.getByLabel('Rewrite public share links in QR codes'),
		emails: form.getByLabel('Rewrite public share links in emails'),
	}
}
