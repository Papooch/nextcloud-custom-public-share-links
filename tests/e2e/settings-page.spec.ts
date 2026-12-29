import { expect, test, type APIRequestContext, type Page } from '@playwright/test'
import {
	PUBLIC, connectAsAdmin, createShare, logIn, removeConfigFile, saveSettings, shareLink, uploadFile, writeConfigFile,
} from './nextcloud.ts'

let admin: APIRequestContext

test.beforeAll(async () => {
	admin = await connectAsAdmin()
})

test.beforeEach(async () => {
	await saveSettings(admin, { url: 'https://saved.example.com' })
})

test.describe('given no settings in config.php', () => {
	test('when an admin saves, then valid settings are kept and a bad address is refused', async ({ page }) => {
		const { form, address } = await openSettings(page)

		await address.fill(`${PUBLIC}/`)
		await form.getByRole('button', { name: 'Save' }).click()
		await expect(form.getByRole('status')).toHaveText('Saved')

		await address.fill('share.example.com')
		await form.getByRole('button', { name: 'Save' }).click()
		await expect(form.getByRole('status')).toContainText('Enter an address such as')

		await page.reload()
		await expect(address).toHaveValue(PUBLIC)
	})
})

test.describe('given settings in config.php', () => {
	test.afterEach(() => {
		removeConfigFile()
	})

	test('when the page is opened, then they are read-only, and they win over the saved ones', async ({ page }) => {
		writeConfigFile({
			'custom_public_share_links.url': PUBLIC,
		})

		const { address } = await openSettings(page)
		await expect(address).toHaveValue(PUBLIC)
		await expect(address).not.toBeEditable()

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
	}
}
