/**
 * Shared editor package.
 *
 * Everything a block's `edit` component needs that is not part of
 * `@wordpress/*` lives here. It is compiled once into `build/editor.js` and
 * exposed as `window.soloBlocks.editor`, so blocks depend on it as a script
 * handle instead of inlining a private copy.
 *
 * Import it from a block as:
 *
 *     import { toCustomProperties } from '@solo-blocks/editor';
 */

export { toCustomProperties } from './utils/custom-properties';
