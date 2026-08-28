/**
 * Whether the visitor asked for reduced motion.
 *
 * Read at call time rather than cached, so a change to the OS setting takes
 * effect without a reload.
 *
 * @return {boolean} True when animations should be suppressed.
 */
export function prefersReducedMotion() {
	return window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
}
