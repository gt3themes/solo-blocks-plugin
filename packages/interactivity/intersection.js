/**
 * Runs a callback the first time an element scrolls into view.
 *
 * Counters, typing text, and anything else that animates on entry share this
 * instead of each block shipping its own observer. The observer disconnects
 * itself after firing, so there is nothing to clean up on the common path.
 *
 * @param {Element}  element Element to watch.
 * @param {Function} onEnter Called once, when the element becomes visible.
 * @param {Object}   options IntersectionObserver options.
 * @return {Function} Disconnects the observer, for the case where the element
 *                    is removed before it ever becomes visible.
 */
export function onceInView( element, onEnter, options = { threshold: 0.25 } ) {
	if ( ! element ) {
		return () => {};
	}

	const observer = new window.IntersectionObserver( ( entries ) => {
		for ( const entry of entries ) {
			if ( entry.isIntersecting ) {
				observer.disconnect();
				onEnter( entry );
			}
		}
	}, options );

	observer.observe( element );

	return () => observer.disconnect();
}
