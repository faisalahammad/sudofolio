const { defineConfig } = require( '@playwright/test' );

const wp = process.env.WP_VERSION || 'latest';
const php = process.env.PHP_VERSION || '8.3';
const port = 9401;

module.exports = defineConfig( {
	testDir: './tests',
	workers: 1,
	timeout: 90_000,
	forbidOnly: !! process.env.CI,
	reporter: process.env.CI ? [ [ 'github' ], [ 'html', { open: 'never' } ] ] : 'list',
	use: {
		baseURL: `http://127.0.0.1:${ port }`,
		screenshot: 'only-on-failure',
		launchOptions: { executablePath: process.env.CHROME_PATH || undefined },
	},
	webServer: {
		command: `npx wp-playground-cli server --port=${ port } --wp=${ wp } --php=${ php } --mount=./dist/sudofolio:/wordpress/wp-content/themes/sudofolio --mount=./tests:/tests --blueprint=tests/blueprint.json`,
		url: `http://127.0.0.1:${ port }/first-post/`,
		timeout: 240_000,
		stdout: 'pipe',
	},
} );
