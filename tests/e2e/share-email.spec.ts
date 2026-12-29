import { randomUUID } from 'node:crypto'
import { expect, test, type APIRequestContext } from '@playwright/test'
import { NEXTCLOUD, PUBLIC, SHARE_TYPE, connectAsAdmin, createShare, readEmailTo, saveSettings, uploadFile } from './nextcloud.ts'

let admin: APIRequestContext

test.beforeAll(async () => {
	admin = await connectAsAdmin()
})

test.describe('given a public address', () => {
	for (const { rewriteEmails, expectedAddress, otherAddress } of [
		{ rewriteEmails: false, expectedAddress: NEXTCLOUD, otherAddress: PUBLIC },
		{ rewriteEmails: true, expectedAddress: PUBLIC, otherAddress: NEXTCLOUD },
	]) {
		test(`when a share is emailed with rewriteEmails=${rewriteEmails}, then its links start with ${expectedAddress}`, async () => {
			await saveSettings(admin, { publicAddress: PUBLIC, rewriteEmails })
			const recipient = `${randomUUID()}@example.com`

			const share = await createShare(admin, await uploadFile(admin), { shareType: SHARE_TYPE.email, shareWith: recipient })

			const email = await readEmailTo(admin, recipient)
			for (const body of [email.Text, email.HTML]) {
				expect(body).toMatch(linkIn(expectedAddress, share.token))
				expect(body).not.toMatch(linkIn(otherAddress, share.token))
			}
		})
	}
})

function linkIn(address: string, token: string): RegExp {
	return new RegExp(`${RegExp.escape(address)}(/index\\.php)?/s/${token}`)
}
