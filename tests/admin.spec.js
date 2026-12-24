const { test, expect } = require( '@playwright/test' );

test.beforeEach( async ( { page } ) => {
	await page.goto( '/wp-login.php' );
	await page.locator( '#user_login' ).fill( 'admin' );
	await page.locator( '#user_pass' ).fill( 'password' );
	await page.locator( '#wp-submit' ).click();
	await expect( page.locator( '#wpadminbar' ) ).toBeAttached();
} );

test( 'passes Theme Check', async ( { page } ) => {
	await page.goto( '/wp-admin/themes.php?page=themecheck' );
	await page.locator( 'select[name="themename"]' ).selectOption( 'sudofolio' );
	await page.locator( '.wrap form input[type="submit"]' ).first().click();
	await expect( page.locator( '.tc-box, .tc-result' ).first() ).toBeAttached( { timeout: 60_000 } );

	const problems = page.locator( '.tc-result li' ).filter( { hasText: /REQUIRED|WARNING/ } );
	expect( await problems.allInnerTexts() ).toEqual( [] );
	await expect( page.locator( '.wrap' ) ).toContainText( 'passed the tests' );
} );

test( 'patterns, templates and parts are valid in the editor', async ( { page } ) => {
	await page.goto( '/wp-admin/post-new.php?post_type=page' );
	await page.waitForFunction( () => window.wp?.blocks?.getBlockTypes().length > 50 );

	const result = await page.evaluate( async () => {
		const get = ( path ) => window.wp.apiFetch( { path } );
		const patterns = await get( '/wp/v2/block-patterns/patterns' );
		const templates = await get( '/wp/v2/templates?per_page=100' );
		const parts = await get( '/wp/v2/template-parts?per_page=100' );
		const items = [
			...patterns
				.filter( ( { name } ) => name.startsWith( 'sudofolio/' ) )
				.map( ( { name, content } ) => [ name, content ] ),
			...[ ...templates, ...parts ]
				.filter( ( { theme } ) => theme === 'sudofolio' )
				.map( ( { id, content } ) => [ id, content.raw ] ),
		];

		const invalid = [];
		const visit = ( name, blocks ) =>
			blocks.forEach( ( block ) => {
				if ( ! block.isValid || block.name === 'core/missing' ) {
					invalid.push( `${ name }: ${ block.name }` );
				}
				visit( name, block.innerBlocks );
			} );
		items.forEach( ( [ name, content ] ) => visit( name, window.wp.blocks.parse( content ) ) );

		return { checked: items.length, invalid };
	} );

	expect( result.checked ).toBeGreaterThan( 30 );
	expect( result.invalid ).toEqual( [] );
} );
