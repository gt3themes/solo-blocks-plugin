/**
 * Shared front-end package.
 *
 * Compiled once into `build/modules/interactivity.js` and imported by block view
 * modules as `@solo-blocks/interactivity`. Anything more than one interactive
 * block needs belongs here rather than in a block's own view module.
 *
 * This is a script module: it is loaded natively by the browser, only on pages
 * that actually contain an interactive block, and only once no matter how many
 * blocks import it.
 */

export { prefersReducedMotion } from './motion';
export { onceInView } from './intersection';
