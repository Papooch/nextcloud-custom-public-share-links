/** The parts of Nextcloud's browser API that the app's scripts use. */
interface Window {
	OCP: { InitialState: { loadState(appId: string, key: string): { webRoot: string, publicAddress: string, shouldRewriteQrCodes: boolean } } }
	OC: { generateUrl(path: string): string, requestToken: string }
	t(appId: string, text: string): string
}

/** Set by Vue 2 on the root element of each of its components. */
interface Element {
	__vue__?: { value?: unknown }
}
