import { defineConfig } from '@playwright/test'

export default defineConfig({
	testDir: 'tests/e2e',
	// All tests change the settings of the same Nextcloud.
	workers: 1,
	// Lets --shard split the tests evenly; each shard has a Nextcloud of its own.
	fullyParallel: true,
	timeout: 45_000,
	forbidOnly: Boolean(process.env.CI),
	reporter: 'list',
	use: {
		baseURL: 'http://localhost',
		locale: 'en-US',
		viewport: { width: 1400, height: 900 },
		screenshot: 'only-on-failure',
	},
})
