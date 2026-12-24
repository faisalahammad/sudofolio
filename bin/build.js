/**
 * Builds dist/sudofolio and dist/sudofolio.zip with only the files that ship with the theme.
 */
const { zipSync } = require( 'fflate' );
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

const files = {};
const names = fs.readdirSync( target, { recursive: true } ).sort();
for ( const name of names ) {
	const file = path.join( target, name );
	if ( fs.statSync( file ).isFile() ) {
		files[ `sudofolio/${ name.split( path.sep ).join( '/' ) }` ] = fs.readFileSync( file );
	}
}
fs.writeFileSync( `${ target }.zip`, zipSync( files, { level: 9 } ) );

console.log( `Built dist/sudofolio.zip with ${ Object.keys( files ).length } files` );
