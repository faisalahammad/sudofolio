/**
 * Copies only the files that ship with the theme to dist/sudofolio.
 */
const fs = require( 'node:fs' );
const path = require( 'node:path' );

const root = path.join( __dirname, '..' );
const target = path.join( root, 'dist', 'sudofolio' );

const shipped = [
	'LICENSE',
	'assets',
	'functions.php',
	'inc',
	'parts',
	'patterns',
	'readme.txt',
	'screenshot.png',
	'style.css',
	'styles',
	'templates',
	'theme.json',
];

fs.rmSync( target, { recursive: true, force: true } );
fs.mkdirSync( target, { recursive: true } );

for ( const name of shipped ) {
	fs.cpSync( path.join( root, name ), path.join( target, name ), {
		recursive: true,
		filter: ( file ) => file === root || ! path.basename( file ).startsWith( '.' ),
	} );
}

console.log( 'Built dist/sudofolio' );
