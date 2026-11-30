import ci from '@jlbelanger/ci/eslint';
import { defineConfig } from 'eslint/config';
import react from '@jlbelanger/ci/eslint-react';

export default defineConfig([
	{
		ignores: ['build/**/*'],
	},
	...ci,
	...react,
	{
		files: ['cypress/**/*'],
		rules: {
			'no-warning-comments': 0,
		},
	},
	{
		files: ['**/*.jsx'],
		rules: {
			'@eslint-react/immutability': 0,
		},
	},
	{
		files: ['**/*.jsx'],
		rules: {
			'@eslint-react/use-state': 0,
			'@eslint-react/set-state-in-effect': 0,
			'@eslint-react/web-api-no-leaked-event-listener': 0,
		},
	},
]);
