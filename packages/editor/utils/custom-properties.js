/**
 * Turns block attributes into CSS custom properties for the block wrapper.
 *
 * This is how a static block carries its settings to the front end: `save()`
 * writes the properties onto the wrapper element and the block's own stylesheet
 * consumes them. No CSS is generated on the server, so the markup caches like
 * any other static content.
 *
 * Entries whose value is `undefined`, `null`, or an empty string are dropped, so
 * a block can hand over its whole settings object and let unset options fall
 * through to the stylesheet's defaults.
 *
 * @param {Object<string, string|number|undefined|null>} values Property values keyed by name, without the `--sb-` prefix.
 * @param {string}                                       prefix Custom property prefix.
 * @return {Object<string, string>} Style object suitable for a `style` prop.
 *
 * @example
 * toCustomProperties( { gap: '20px', columns: 3, color: undefined } );
 * // → { '--sb-gap': '20px', '--sb-columns': '3' }
 */
export function toCustomProperties( values, prefix = '--sb-' ) {
	return Object.entries( values ?? {} ).reduce( ( style, [ key, value ] ) => {
		if ( value === undefined || value === null || value === '' ) {
			return style;
		}

		style[ `${ prefix }${ key }` ] = String( value );

		return style;
	}, {} );
}
