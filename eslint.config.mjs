/**
 * Linting configuration.
 *
 * Extends the @wordpress/scripts flat config and keeps the linter away from
 * generated output and from the 1.x source kept under _legacy for reference.
 */

import { createRequire } from 'node:module';

const require = createRequire( import.meta.url );
const defaultConfig = require( '@wordpress/scripts/config/eslint.config.cjs' );

export default [
	{
		ignores: [ 'build/**', 'vendor/**', 'node_modules/**', '_legacy/**' ],
	},
	...( Array.isArray( defaultConfig ) ? defaultConfig : [ defaultConfig ] ),
];
