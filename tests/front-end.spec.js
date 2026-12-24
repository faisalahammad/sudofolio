const { test, expect } = require( '@playwright/test' );
const { AxeBuilder } = require( '@axe-core/playwright' );

// Name, path and a body class that proves the right page was served.
const pages = [
	[ 'home', '/', 'home' ],
	[ 'projects', '/category/projects/', 'category-projects' ],
	[ 'project', '/slowlane/', 'single-post' ],
	[ 'post', '/middle-post/', 'single-post' ],
	[ 'page', '/sample-page/', 'page' ],
	[ 'search', '/?s=post', 'search' ],
	[ 'not found', '/missing/', 'error404' ],
];

for ( const [ name, path, bodyClass ] of pages ) {
	test( `${ name } renders cleanly on phone and desktop`, async ( { page } ) => {
		const errors = [];
		page.on( 'pageerror', ( error ) => errors.push( error.message ) );

		for ( const width of [ 390, 1440 ] ) {
			await page.setViewportSize( { width, height: 900 } );
			const response = await page.goto( path );

			expect( response.status() ).toBe( name === 'not found' ? 404 : 200 );
			await expect( page.locator( 'body' ) ).toContainClass( bodyClass );
			await expect( page.locator( 'h1' ) ).toHaveCount( 1 );
			expect( await page.content() ).not.toMatch( /<b>(Warning|Notice|Deprecated|Fatal error)<\/b>/ );
			expect(
				await page.evaluate( () => document.documentElement.scrollWidth ),
				`no sideways scrolling at ${ width }px`
			).toBeLessThanOrEqual( width );
		}

		// Core's page list puts a list directly inside a list, in every block theme.
		const { violations } = await new AxeBuilder( { page } )
			.exclude( '.wp-block-navigation' )
			.analyze();
		expect( violations.map( ( { id, nodes } ) => `${ id }: ${ nodes[ 0 ].html }` ) ).toEqual( [] );
		expect( errors ).toEqual( [] );
	} );
}

test( 'projects stay out of the blog list and post navigation', async ( { page } ) => {
	await page.goto( '/missing/' );
	const list = page.locator( 'main .wp-block-post-title' );
	await expect( list.filter( { hasText: 'Last post' } ) ).toHaveCount( 1 );
	await expect( list.filter( { hasText: 'Ferry Times' } ) ).toHaveCount( 0 );

	await page.goto( '/middle-post/' );
	await expect( page.locator( 'main' ) ).toContainText( 'First post' );
	await expect( page.locator( 'main' ) ).toContainText( 'Last post' );
	await expect( page.locator( 'main' ) ).not.toContainText( 'Tailcoat' );
} );

test( 'mobile menu works with the keyboard', async ( { page } ) => {
	await page.setViewportSize( { width: 390, height: 800 } );
	await page.goto( '/' );
	const open = page.getByRole( 'button', { name: 'Open menu' } );
	const menu = page.locator( '.wp-block-navigation__responsive-container.is-menu-open' );

	await open.focus();
	await page.keyboard.press( 'Enter' );
	await expect( menu ).toBeVisible();
	await page.keyboard.press( 'Escape' );
	await expect( menu ).toHaveCount( 0 );
	await expect( open ).toBeFocused();
} );
