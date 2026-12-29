import { expect, test, type APIRequestContext, type Page } from '@playwright/test'
import jsQR from 'jsqr'
import { PNG } from 'pngjs'
import {
	NEXTCLOUD, PUBLIC, connectAsAdmin, createFolder, createShare, logIn, openSharingTab,
	removeConfigFile, saveSettings, shareLink, uploadFile, writeConfigFile, type Share,
} from './nextcloud.ts'

const PLAIN_HTTP_NEXTCLOUD = 'http://nextcloud.test'
const NEXTCLOUD_IN_SUBFOLDER = `${NEXTCLOUD}/nextcloud`

let admin: APIRequestContext

test.beforeAll(async () => {
	admin = await connectAsAdmin()
})

test.describe('given a public address', () => {
	test.beforeEach(async () => {
		await saveSettings(admin, { publicAddress: PUBLIC })
	})

	test('when a link is copied, then it is public, while the QR code and other copied text are not', async ({ page }) => {
		const share = await openShareInFiles(page)

		await copyPublicLink(page)
		await expect.poll(() => readClipboard(page)).toMatch(shareLink(PUBLIC, share.token))

		const internalLink = `${NEXTCLOUD}/index.php/f/1`
		await page.evaluate((text) => navigator.clipboard.writeText(text), internalLink)
		expect(await readClipboard(page)).toBe(internalLink)

		await openQrCode(page)
		await expect.poll(() => readQrCode(page)).toMatch(shareLink(NEXTCLOUD, share.token))
	})

	test('when a link is copied on plain HTTP, then it is public', async ({ page }) => {
		const share = await openShareInFiles(page, PLAIN_HTTP_NEXTCLOUD)

		await copyPublicLink(page)

		// Scripts can't read the clipboard on plain HTTP, but a user can paste from it.
		const searchBox = page.getByRole('searchbox', { name: 'Search here' })
		await searchBox.focus()
		await page.keyboard.press('Control+V')
		await expect(searchBox).toHaveValue(shareLink(PUBLIC, share.token))
	})

	test('when a file request is created, then its copied link is public', async ({ page }) => {
		const folderName = await createFolder(admin)
		await logIn(page)
		await page.goto(`/index.php/apps/files/files?dir=/${folderName}`)

		await createFileRequest(page)

		await expect.poll(() => readClipboard(page)).toContain(`${PUBLIC}/`)
	})

	test('when Files is opened, then browsers can tell each script from the one before an update', async ({ page }) => {
		const scripts: URL[] = []
		page.on('request', (request) => {
			const url = new URL(request.url())
			if (url.pathname.includes('/custom_public_share_links/js/')) {
				scripts.push(url)
			}
		})

		await openShareInFiles(page)

		await expect.poll(() => scripts.map((url) => url.pathname.split('/').at(-1))).toContain('rewrite-qr-codes.mjs')
		expect(scripts.filter((url) => !url.searchParams.has('v')).map(String)).toEqual([])
	})

	test.describe('and Nextcloud in a subfolder', () => {
		test.beforeEach(() => {
			writeConfigFile({ overwritewebroot: '/nextcloud' })
		})

		test.afterEach(() => {
			removeConfigFile()
		})

		test('when a link is copied or read by an app, then the subfolder is gone too', async ({ page }) => {
			const share = await openShareInFiles(page, NEXTCLOUD_IN_SUBFOLDER)
			expect(share.url).toMatch(shareLink(PUBLIC, share.token))

			await copyPublicLink(page)
			await expect.poll(() => readClipboard(page)).toMatch(shareLink(PUBLIC, share.token))
		})
	})
})

test.describe('given a public address that is used in QR codes', () => {
	test('when a QR code is shown, then it holds the public link', async ({ page }) => {
		await saveSettings(admin, { publicAddress: PUBLIC, rewriteQrCodes: true })
		const share = await openShareInFiles(page)

		await openQrCode(page)

		await expect.poll(() => readQrCode(page)).toMatch(shareLink(PUBLIC, share.token))
	})
})

test.describe('given no public address', () => {
	test('when a link is copied, then it is the link of this Nextcloud', async ({ page }) => {
		await saveSettings(admin, { publicAddress: '' })
		const share = await openShareInFiles(page)

		await copyPublicLink(page)

		await expect.poll(() => readClipboard(page)).toMatch(shareLink(NEXTCLOUD, share.token))
	})
})

async function openShareInFiles(page: Page, privateAddress = NEXTCLOUD): Promise<Share> {
	const fileName = await uploadFile(admin)
	const share = await createShare(admin, fileName)
	await logIn(page, privateAddress)
	await openSharingTab(page, fileName, privateAddress)
	return share
}

async function copyPublicLink(page: Page): Promise<void> {
	await page.getByRole('button', { name: 'Copy public link' }).first().click()
}

async function createFileRequest(page: Page): Promise<void> {
	await page.getByRole('button', { name: 'New', exact: true }).first().click()
	await page.getByRole('menuitem', { name: 'Create file request' }).click()
	const dialog = page.getByRole('dialog', { name: /file request/i })
	const continueButton = dialog.locator('[data-cy-file-request-dialog-controls="next"]')
	await dialog.locator('input[name=label]').fill('Photos')
	await continueButton.click()
	await expect(dialog.getByText('When should the request expire?')).toBeVisible()
	await continueButton.click()
	await dialog.getByRole('button', { name: 'Copy', exact: true }).click()
}

async function openQrCode(page: Page): Promise<void> {
	await page.getByRole('button', { name: 'Actions for' }).first().click()
	await page.getByRole('menuitem', { name: 'Generate QR code' }).click()
}

async function readClipboard(page: Page): Promise<string> {
	return page.evaluate(() => navigator.clipboard.readText())
}

async function readQrCode(page: Page): Promise<string> {
	const dataUrl = await page.locator('.qr-code-dialog__img').getAttribute('src') ?? ''
	const image = PNG.sync.read(Buffer.from(dataUrl.split(',')[1] ?? '', 'base64'))
	return jsQR.default(new Uint8ClampedArray(image.data), image.width, image.height)?.data ?? ''
}
