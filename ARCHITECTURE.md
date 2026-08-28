# Architecture

Solo Blocks 2.0 targets WordPress 7.1, PHP 8.3, and evergreen browsers. There is
no compatibility layer for older environments and none for 1.x content.

## Layout

```
solo-blocks.php          Bootstrap: version gate, autoloader, Plugin::boot()
src/                     PHP, PSR-4 under the SoloBlocks\ namespace
  Plugin.php             Container: paths, shared instances, service list
  Assets.php             Registers the two shared bundles
  Requirements.php       Environment gate (loaded before the autoloader)
  Blocks/Registry.php    Registers every block from the build manifest
  Blocks/Category.php    Adds the inserter category
  Styles/                Style Engine collection for server-rendered blocks
  Media/                 SVG upload support and sanitiser
blocks/<slug>/           One directory per block: block.json, index.js, view.js…
packages/editor/         Shared editor code   → build/editor.js
packages/interactivity/  Shared front-end code → build/modules/interactivity.js
bin/                     Release checks
build/                   Generated. Never edited, never committed.
_legacy/                 Solo Blocks 1.0.1, kept for reference. Not shipped.
_legacy/_inventory/      Per-block breakdown of every 1.x option
_legacy/_parked/         Working code pulled out of scope, kept to restore later
```

## How a block is built

A block is **static by default**: `save()` writes real markup into post content,
so the front end serves cached HTML with no PHP running per block.

Reach for a `render.php` only when the markup genuinely depends on server state —
a post query, a search form, the current user. Shipping `render.php` next to
`block.json` is the entire opt-in; there is no PHP class hierarchy to join.

### Styling

In order of preference:

1. **Native block supports.** Declare them in `block.json` (`color`, `spacing`,
   `typography`, `__experimentalBorder`, `shadow`, `dimensions`). WordPress
   generates, scopes, and caches the CSS, and the block inherits `theme.json`
   presets and global styles for free.
2. **CSS custom properties on the wrapper.** For options core has no support for,
   `save()` writes `style={ toCustomProperties( { gap, columns } ) }` and the
   block's own stylesheet reads `var(--sb-gap)`. Nothing is generated on the
   server, so the markup caches like any other static content.
3. **`StyleRepository`.** Only for server-rendered blocks, where a value is not
   known until render time. Rules go through the Style Engine and print once.

There is no global CSS-variable accumulator. Responsive behaviour uses
`@container`, not viewport media queries — a block should react to the space it
is given, not to the size of the window.

### Behaviour

Front-end behaviour is an Interactivity API store in `view.js`, declared with
`"viewScriptModule": "file:./view.js"` and `"supports": { "interactivity": true }`.
Anything shared by more than one block belongs in `packages/interactivity/`.

No jQuery, no bundled animation or slider library, and no per-block runtime.

### Shared code

`packages/editor` and `packages/interactivity` are compiled once and referenced as
externals — see `webpack.config.js`. Import them by name:

```js
import { IconPicker, toCustomProperties } from '@solo-blocks/editor';
import { prefersReducedMotion } from '@solo-blocks/interactivity';
```

The build writes the right dependency into each block's `.asset.php`, so a block
never enqueues them itself.

## Conventions

- Block names keep the `sb/` prefix; directory name matches the slug.
- `apiVersion` is 3.
- `"category": "solo-blocks"`, `"textdomain": "solo-blocks"`.
- Attribute names are `camelCase`. 1.x mixed `snake_case` and `camelCase`; the
  rewrite does not.
- PHP is `declare( strict_types=1 )`, typed properties, constructor promotion,
  first-class callables for hook callbacks.

## Icons

The plugin bundles no icon catalogue. 1.x shipped all 2020 Font Awesome 6 Free
icons — 1.4 MB, and, as shipped, with none of the attribution CC BY 4.0 requires.

The working implementation is parked under `_legacy/_parked/`: the split
catalogue, a lazy `IconLibrary`, a cached REST controller with ETag revalidation,
and an editor picker that fetches one category at a time. Restore it when the
first icon block needs it, and decide then whether the whole Font Awesome set
earns its size. Whatever comes back **must** ship attribution with it.

## Fonts

The plugin ships no font catalogue and loads nothing from a third-party host.

WordPress already has this: the Font Library ships a `google-fonts` collection,
exposes `/wp/v2/font-collections` and `/wp/v2/font-families`, and **self-hosts**
whatever the user installs. Families from `theme.json` and the Font Library are
what the typography block support offers in the inspector.

So blocks declare `"typography"` in their `block.json` supports and get the
site's real font list for free — correctly scoped, cached by core, and with no
request to `fonts.googleapis.com` to explain to a European client. 1.x bundled a
156 KB catalogue and hot-linked Google's CDN; both are gone.

## Extension points

| Hook | Type | Purpose |
|---|---|---|
| `solo_blocks_services` | filter | Service classes the plugin boots |
| `solo_blocks_registered` | action | Fires after all blocks are registered |
| `solo_blocks_allow_svg_uploads` | filter | Opt in to SVG uploads (default off) |

## Releasing to WordPress.org

The plugin lives at https://plugins.svn.wordpress.org/solo-blocks/

Two things about that repository regularly bite people:

- **`/assets/` at the SVN root never reaches users.** It holds the banner, icon,
  and screenshots for the directory listing only. Anything users need goes in
  `trunk/`. If the plugin ever bundles data again, that is where it belongs.
- **`Stable tag` decides what users download**, not the newest tag. `npm run
  plugin-zip` runs `version:check` first so the five places that record the
  version cannot drift apart.

The zip contains only what ships: `build/`, `blocks/`, `packages/`, `src/`,
`languages/`, the plugin file, the readme, and the licence. It excludes
`vendor/` — there are no runtime Composer dependencies, and `src/autoload.php`
falls back to a built-in PSR-4 loader when `vendor/` is absent.

Directory guidelines require human-readable sources for anything we ship
minified. `blocks/` and `packages/` are those sources and they ship **inside the
plugin**, so compliance does not depend on an external mirror staying online.

## Translations

`languages/solo-blocks.pot` is generated, not edited by hand. Regenerate it after
changing any translatable string:

```bash
npm run build
wp i18n make-pot . languages/solo-blocks.pot --domain=solo-blocks \
  --exclude=_legacy,node_modules,vendor,build,bin
wp i18n make-json languages --no-purge
```

`make-pot` reads both PHP and the built JavaScript. `make-json` produces the
per-script JSON files `wp_set_script_translations()` looks for — without them,
strings inside the editor bundle stay untranslated even when the `.po` files are
complete.

## Commands

```bash
npm install && composer install   # once
npm run build                     # production build
npm start                         # watch mode
npm run lint:js && npm run lint:css
composer lint                     # phpcs
composer analyse                  # phpstan
npm run version:check             # the five version strings agree
npm run plugin-zip                # distributable zip
```
