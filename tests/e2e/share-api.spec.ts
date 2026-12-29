import { expect, test, type APIRequestContext } from '@playwright/test'
import {
	NEXTCLOUD, PUBLIC, connectAsAdmin, createShare, listShares, listSharesAsXml,
	removeConfigFile, saveSettings, shareLink, updateShare, uploadFile, writeConfigFile,
} from './nextcloud.ts'

let admin: APIRequestContext

test.beforeAll(async () => {
	admin = await connectAsAdmin()
})

test.describe('given a public address', () => {
	test('when an app creates, renames and lists a share link, then only its url changes', async () => {
		await saveSettings(admin, { publicAddress: PUBLIC })
		const fileName = await uploadFile(admin)
		const noteLikeAnUrlField = `"url":"${NEXTCLOUD}/s/abc" <url>${NEXTCLOUD}/s/abc</url>`

		const created = await createShare(admin, fileName, { note: noteLikeAnUrlField })
		expect(created.url).toMatch(shareLink(PUBLIC, created.token))

		const customToken = `holiday-${Date.now()}`
		const renamed = await updateShare(admin, created, { token: customToken })
		expect(renamed.url).toMatch(shareLink(PUBLIC, customToken))

		const listed = await listShares(admin, fileName)
		expect(listed).toEqual([expect.objectContaining({ url: renamed.url, note: noteLikeAnUrlField })])

		const listedAsXml = await listSharesAsXml(admin, fileName)
		expect(listedAsXml).toContain(`<url>${renamed.url}</url>`)
		expect(listedAsXml).toContain(`&lt;url&gt;${NEXTCLOUD}/s/abc&lt;/url&gt;`)
	})
})

test.describe('given no usable public address', () => {
	test.afterEach(() => {
		removeConfigFile()
	})

	test('when it is empty, then links stay as they are', async () => {
		await saveSettings(admin, { publicAddress: '' })
		const share = await createShare(admin, await uploadFile(admin))
		expect(share.url).toMatch(shareLink(NEXTCLOUD, share.token))
	})

	test('when config.php has an invalid one, then links stay as they are', async () => {
		await saveSettings(admin, { publicAddress: PUBLIC })
		writeConfigFile({ 'custom_public_share_links.public_address': 'share.example.com' })
		const share = await createShare(admin, await uploadFile(admin))
		expect(share.url).toMatch(shareLink(NEXTCLOUD, share.token))
	})
})
