=== Solo Blocks ===
Contributors: soloblocks
Tags: blocks, block editor, gutenberg, page builder, interactivity
Requires at least: 7.1
Tested up to: 7.1
Requires PHP: 8.3
Stable tag: 2.0.0
License: GPLv3 or later
License URI: https://www.gnu.org/licenses/gpl-3.0.html

Custom blocks for the WordPress block editor, built on the Interactivity API.

== Description ==

Solo Blocks adds a set of design-focused blocks to the WordPress block editor.

Version 2.0 is a complete rewrite. Blocks save static markup and drive their
behaviour through the WordPress Interactivity API. Styling runs through native
block supports and the Style Engine, so blocks inherit your theme's colours,
spacing and typography from theme.json instead of fighting them.

The plugin ships no jQuery, no front-end framework, no bundled slider or
animation library, and no third-party assets of any kind.

= Privacy =

Solo Blocks makes no external network requests. It embeds no analytics, loads no
remote fonts, and calls no third-party API — on the front end or in the editor.

Fonts come from WordPress's own Font Library, which self-hosts whatever you
install, so no visitor data reaches a font CDN.

= Source code =

The compiled JavaScript in `build/` is generated from the human-readable sources
shipped alongside it, in `blocks/` and `packages/`. Nothing in this plugin is
distributed only in minified form.

The full history is public in the plugin's Subversion repository:
https://plugins.svn.wordpress.org/solo-blocks/

To rebuild the compiled files from the bundled sources:

`npm install && npm run build`

== Installation ==

1. Upload the plugin to `wp-content/plugins/solo-blocks`, or install it from the
   Plugins screen.
2. Activate it.

== Frequently Asked Questions ==

= What are the requirements? =

WordPress 7.1 or newer, PHP 8.3 or newer, and an evergreen browser. Version 2.0
drops support for older environments deliberately rather than shipping polyfills.

= Can I upgrade from 1.x? =

No. Version 2.0 is a rewrite with no compatibility layer for 1.x content. Keep
1.x installed on existing sites until you have rebuilt their content.

= Does it allow SVG uploads? =

Not by default. SVG is an executable document format, so uploads stay disabled
until a site explicitly opts in through the `solo_blocks_allow_svg_uploads`
filter. Even then, uploads are limited to users who can post unfiltered HTML, and
every file is sanitised against an allow-list before it is stored.

== Changelog ==

= 2.0.0 =
* Rewritten from scratch for WordPress 7.1 and PHP 8.3.
* Blocks now save static markup and use the Interactivity API.
* Styling moved to native block supports and the Style Engine.
* Fonts now come from the WordPress Font Library; the bundled Google Fonts
  catalogue and its requests to fonts.googleapis.com are gone.
* SVG uploads are opt-in, capability-gated, and sanitised against an allow-list.
* The bundled Font Awesome catalogue was removed; icon support will return with
  the blocks that need it.

= 1.0.1 =
* Updated: Content slider and carousel controls.
* Improved: PHP 8.3 compatibility.
* Fixed: Minor bug fixes.

= 1.0.0 =
* Release.
