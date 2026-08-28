#!/usr/bin/env node
/**
 * Verifies the plugin version is identical everywhere it is written down.
 *
 * WordPress.org reads `Stable tag` from readme.txt and the `Version` header from
 * the plugin file. If those disagree — or disagree with what the code reports —
 * the release either serves the wrong files or is rejected outright. Cheap to
 * check, expensive to notice after a deploy.
 */

import { readFileSync } from 'node:fs';

const read = ( path ) => readFileSync( new URL( `../${ path }`, import.meta.url ), 'utf8' );

const sources = [
	{
		label: 'solo-blocks.php · Version header',
		value: read( 'solo-blocks.php' ).match( /^\s*\*\s*Version:\s*(.+)$/m )?.[ 1 ],
	},
	{
		label: 'readme.txt · Stable tag',
		value: read( 'readme.txt' ).match( /^Stable tag:\s*(.+)$/m )?.[ 1 ],
	},
	{
		label: 'src/Plugin.php · VERSION',
		value: read( 'src/Plugin.php' ).match( /const string VERSION\s*=\s*'([^']+)'/ )?.[ 1 ],
	},
	{
		label: 'package.json · version',
		value: JSON.parse( read( 'package.json' ) ).version,
	},
	{
		label: 'composer.json · version',
		value: JSON.parse( read( 'composer.json' ) ).version,
	},
].map( ( source ) => ( { ...source, value: source.value?.trim() } ) );

const missing = sources.filter( ( source ) => ! source.value );
const versions = new Set( sources.map( ( source ) => source.value ) );

for ( const { label, value } of sources ) {
	// eslint-disable-next-line no-console
	console.log( `  ${ ( value ?? 'NOT FOUND' ).padEnd( 12 ) } ${ label }` );
}

if ( missing.length || versions.size !== 1 ) {
	// eslint-disable-next-line no-console
	console.error( '\n✖ Versions disagree. Make them match before releasing.' );
	process.exit( 1 );
}

// eslint-disable-next-line no-console
console.log( `\n✔ All five agree on ${ [ ...versions ][ 0 ] }.` );
