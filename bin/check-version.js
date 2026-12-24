/**
 * Checks that style.css, readme.txt and the changelog agree on the version.
 * Pass a tag such as v1.2.0 to check that too, and --notes to print the changelog entry.
 */
const fs = require( 'node:fs' );
const path = require( 'node:path' );

const read = ( name ) => fs.readFileSync( path.join( __dirname, '..', name ), 'utf8' );
const fail = ( message ) => {
	console.error( message );
	process.exit( 1 );
};

const readme = read( 'readme.txt' );
const version = read( 'style.css' ).match( /^Version:\s*(\S+)/m )?.[ 1 ];
const stable = readme.match( /^Stable tag:\s*(\S+)/m )?.[ 1 ];
const args = process.argv.slice( 2 );
const tag = args.find( ( arg ) => ! arg.startsWith( '--' ) );

if ( ! version ) {
	fail( 'style.css has no Version header.' );
}
if ( version !== stable ) {
	fail( `style.css says ${ version } but the readme.txt stable tag is ${ stable }.` );
}
if ( tag && tag !== `v${ version }` ) {
	fail( `The tag is ${ tag } but the theme version is ${ version }.` );
}

const changelog = readme.split( /^== Changelog ==$/m )[ 1 ]?.split( /^== /m )[ 0 ] ?? '';
const entry = changelog
	.split( /^= /m )
	.find( ( part ) => part.startsWith( `${ version } =` ) );

if ( ! entry ) {
	fail( `readme.txt has no changelog entry for ${ version }.` );
}

console.log(
	args.includes( '--notes' )
		? entry.split( '\n' ).slice( 1 ).join( '\n' ).trim()
		: `Version ${ version } is consistent.`
);
