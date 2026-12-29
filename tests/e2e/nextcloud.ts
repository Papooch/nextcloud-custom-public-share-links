import { randomUUID } from 'node:crypto'
import { rmSync, writeFileSync } from 'node:fs'
import { expect, request, type APIRequestContext, type Page } from '@playwright/test'

export const NEXTCLOUD = 'http://localhost'
export const PUBLIC = 'https://share.example.com'

const ADMIN = 'admin'
const ADMIN_PASSWORD = process.env.ADMIN_PASSWORD ?? ''
const SHARES_PATH = '/ocs/v2.php/apps/files_sharing/api/v1/shares'
const CONFIG_FILE = '/nextcloud/config/e2e.config.php'
const MAILPIT = 'http://localhost:8025'

export const SHARE_TYPE = { link: 3, email: 4 }

export type Settings = { publicAddress: string, rewriteQrCodes: boolean, rewriteEmails: boolean }
export type Share = { id: string, token: string, url?: string, note: string }
type Email = { Text: string, HTML: string }

/** A share link with this address in front, with or without index.php. */
export function shareLink(address: string, token: string): RegExp {
	return new RegExp(`^${RegExp.escape(address)}(/index\\.php)?/s/${RegExp.escape(token)}$`)
}

export async function connectAsAdmin(): Promise<APIRequestContext> {
	const credentials = Buffer.from(`${ADMIN}:${ADMIN_PASSWORD}`).toString('base64')
	return request.newContext({
		baseURL: NEXTCLOUD,
		extraHTTPHeaders: { Authorization: `Basic ${credentials}`, 'OCS-APIRequest': 'true' },
	})
}

export async function saveSettings(admin: APIRequestContext, settings: Partial<Settings>): Promise<void> {
	const response = await admin.put('/index.php/apps/custom_public_share_links/settings', {
		data: { publicAddress: '', rewriteQrCodes: false, rewriteEmails: false, ...settings },
	})
	expect(response.status(), await response.text()).toBe(200)
}

/** Values here win over the settings page, as they do in config.php. */
export function writeConfigFile(values: Record<string, string | boolean>): void {
	writeFileSync(CONFIG_FILE, `<?php $CONFIG = json_decode('${JSON.stringify(values)}', true);`)
}

export function removeConfigFile(): void {
	rmSync(CONFIG_FILE, { force: true })
}

/** Uploads a file with a unique name, so that each test has its own. */
export async function uploadFile(admin: APIRequestContext): Promise<string> {
	const fileName = `${randomUUID()}.txt`
	const response = await admin.put(`/remote.php/dav/files/${ADMIN}/${fileName}`, { data: 'hello' })
	expect(response.status()).toBe(201)
	return fileName
}

export async function createFolder(admin: APIRequestContext): Promise<string> {
	const folderName = randomUUID()
	const response = await admin.fetch(`/remote.php/dav/files/${ADMIN}/${folderName}`, { method: 'MKCOL' })
	expect(response.status()).toBe(201)
	return folderName
}

export async function createShare(
	admin: APIRequestContext,
	fileName: string,
	options: Record<string, string | number> = {},
): Promise<Share> {
	const response = await admin.post(`${SHARES_PATH}?format=json`, {
		data: { path: `/${fileName}`, shareType: SHARE_TYPE.link, ...options },
	})
	return readShareApiAnswer<Share>(response)
}

export async function updateShare(admin: APIRequestContext, share: Share, changes: Record<string, string>): Promise<Share> {
	const response = await admin.put(`${SHARES_PATH}/${share.id}?format=json`, { data: changes })
	return readShareApiAnswer<Share>(response)
}

export async function listShares(admin: APIRequestContext, fileName: string): Promise<Share[]> {
	const response = await admin.get(SHARES_PATH, { params: { format: 'json', path: `/${fileName}` } })
	return readShareApiAnswer<Share[]>(response)
}

export async function listSharesAsXml(admin: APIRequestContext, fileName: string): Promise<string> {
	const response = await admin.get(SHARES_PATH, { params: { path: `/${fileName}` } })
	return response.text()
}

async function readShareApiAnswer<Answer>(response: Awaited<ReturnType<APIRequestContext['get']>>): Promise<Answer> {
	expect(response.status(), await response.text()).toBe(200)
	const answer = await response.json() as { ocs: { data: Answer } }
	return answer.ocs.data
}

export async function readEmailTo(admin: APIRequestContext, recipient: string): Promise<Email> {
	let messageId = ''
	await expect.poll(async () => {
		const found = await admin.get(`${MAILPIT}/api/v1/search`, { params: { query: `to:${recipient}` } })
		const { messages } = await found.json() as { messages: { ID: string }[] }
		messageId = messages[0]?.ID ?? ''
		return messageId
	}).not.toBe('')
	const message = await admin.get(`${MAILPIT}/api/v1/message/${messageId}`)
	return await message.json() as Email
}

export async function logIn(page: Page, privateAddress = NEXTCLOUD): Promise<void> {
	await page.goto(`${privateAddress}/index.php/login`)
	await page.locator('input[name=user]').fill(ADMIN)
	await page.locator('input[name=password]').fill(ADMIN_PASSWORD)
	await page.locator('button[type=submit]').click()
	await page.waitForURL((url) => !url.pathname.includes('/login'), { waitUntil: 'commit' })
}

export async function openSharingTab(page: Page, fileName: string, privateAddress = NEXTCLOUD): Promise<void> {
	await page.goto(`${privateAddress}/index.php/apps/files/files`)
	const row = page.locator(`[data-cy-files-list-row-name="${fileName}"]`)
	await row.locator('[data-cy-files-list-row-actions] button[aria-label="Actions"]').click()
	await page.locator('[data-cy-files-list-row-action="details"] button').click()
	await page.getByRole('tab', { name: 'Sharing' }).click()
}
