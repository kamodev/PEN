import wordpress from '@wordpress/eslint-plugin';
import globals from 'globals';

export default [
	...wordpress.configs.recommended,
	{
		// Theme scripts run directly in the browser, without a build step.
		files: [ 'assets/js/**/*.js' ],
		languageOptions: {
			ecmaVersion: 2020, // All browsers WordPress supports.
			sourceType: 'script',
			globals: { ...globals.browser, jQuery: 'readonly' },
		},
	},
	{
		files: [ 'tests/**/*.mjs' ],
		languageOptions: { globals: { ...globals.node } },
		rules: {
			'no-console': 'off',
			// page.evaluate() callbacks run inside the test browser.
			'@wordpress/no-global-active-element': 'off',
		},
	},
];
