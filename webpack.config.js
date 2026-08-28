/**
 * Build configuration.
 *
 * Extends the @wordpress/scripts default so that, alongside the per-block
 * bundles, two pieces of shared code are emitted once and reused everywhere:
 *
 *   @solo-blocks/editor         editor-only React components and hooks, emitted as
 *                               a classic script and consumed through a global,
 *                               the way WordPress ships its own packages.
 *   @solo-blocks/interactivity  front-end helpers, emitted as a script module and
 *                               imported by block view modules.
 *
 * Without this, every block would inline its own copy of the shared code.
 */

const path = require( 'path' );
const defaultConfig = require( '@wordpress/scripts/config/webpack.config' );
const DependencyExtractionWebpackPlugin = require( '@wordpress/dependency-extraction-webpack-plugin' );

const EDITOR_HANDLE = 'solo-blocks-editor';
const EDITOR_REQUEST = '@solo-blocks/editor';
const INTERACTIVITY_REQUEST = '@solo-blocks/interactivity';

const alias = {
	[ EDITOR_REQUEST ]: path.resolve( __dirname, 'packages/editor' ),
	[ INTERACTIVITY_REQUEST ]: path.resolve( __dirname, 'packages/interactivity' ),
};

/**
 * Replaces the dependency-extraction plugin with one that also knows about our
 * shared packages, so blocks reference them as externals rather than bundling them.
 *
 * @param {Object[]} plugins Existing plugin instances.
 * @return {Object[]} Patched plugin instances.
 */
const withSharedExternals = ( plugins ) =>
	plugins.map( ( plugin ) => {
		if ( plugin.constructor.name !== 'DependencyExtractionWebpackPlugin' ) {
			return plugin;
		}

		return new DependencyExtractionWebpackPlugin( {
			...plugin.options,
			requestToExternal: ( request ) =>
				request === EDITOR_REQUEST ? [ 'soloBlocks', 'editor' ] : undefined,
			requestToHandle: ( request ) =>
				request === EDITOR_REQUEST ? EDITOR_HANDLE : undefined,
			requestToExternalModule: ( request ) =>
				request === INTERACTIVITY_REQUEST ? INTERACTIVITY_REQUEST : undefined,
		} );
	} );

module.exports = ( ...args ) => {
	const base = typeof defaultConfig === 'function' ? defaultConfig( ...args ) : defaultConfig;
	const configs = Array.isArray( base ) ? base : [ base ];

	return configs.map( ( config ) => {
		// wp-scripts emits two unnamed configs under --experimental-modules; the
		// script-module one is the one configured to output ES modules.
		const isModuleBuild = Boolean(
			config.output?.module || config.experiments?.outputModule
		);

		// `library` is set per entry, not on `output` — otherwise every block
		// bundle would also try to publish itself onto the same global.
		const sharedEntry = isModuleBuild
			? {
					'modules/interactivity': {
						import: path.resolve( __dirname, 'packages/interactivity/index.js' ),
					},
			  }
			: {
					editor: {
						import: path.resolve( __dirname, 'packages/editor/index.js' ),
						library: { name: [ 'soloBlocks', 'editor' ], type: 'window' },
					},
			  };

		return {
			...config,
			// Per-entry `library` is only honoured when the type is enabled here;
			// setting it on `output` instead would apply it to every block bundle.
			output: isModuleBuild
				? config.output
				: {
						...config.output,
						enabledLibraryTypes: [
							...( config.output?.enabledLibraryTypes ?? [] ),
							'window',
						],
				  },
			resolve: {
				...config.resolve,
				alias: { ...config.resolve?.alias, ...alias },
			},
			plugins: withSharedExternals( config.plugins ?? [] ),
			// wp-scripts resolves entries asynchronously when globbing block sources.
			entry: async ( ...entryArgs ) => {
				const existing =
					typeof config.entry === 'function'
						? await config.entry( ...entryArgs )
						: config.entry;

				return { ...existing, ...sharedEntry };
			},
		};
	} );
};
