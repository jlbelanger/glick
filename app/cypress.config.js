import { defineConfig } from 'cypress';
import expose from './cypress.env.json';

export default defineConfig({
	e2e: {
		baseUrl: 'http://localhost:3000',
		experimentalRunAllSpecs: true,
	},
	expose,
});
