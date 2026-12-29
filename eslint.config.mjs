import js from '@eslint/js'
import globals from 'globals'
import typescript from 'typescript-eslint'

export default [
	{ ignores: ['vendor/', 'build/', 'handoff/', 'test-results/', '.claude/'] },
	js.configs.recommended,
	...typescript.configs.recommended,
	{
		files: ['js/**/*.mjs'],
		languageOptions: { globals: globals.browser },
	},
	{
		rules: {
			curly: 'error',
			eqeqeq: 'error',
			'no-restricted-exports': ['error', { restrictDefaultExports: { direct: true } }],
		},
	},
	{
		files: ['*.config.*'],
		rules: { 'no-restricted-exports': 'off' },
	},
]
