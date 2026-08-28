# Blocks

One directory per block. The directory name is the block slug, and the block is
registered as `sb/<slug>`.

```
blocks/button/
  block.json      apiVersion 3, category "solo-blocks", textdomain "solo-blocks"
  index.js        registerBlockType — edit + save
  edit.js         editor component
  save.js         static markup written into post content
  view.js         Interactivity API store  ("viewScriptModule": "file:./view.js")
  style.scss      front-end styles, reading the wrapper's custom properties
  editor.scss     editor-only styles
  render.php      ONLY when the markup depends on server state
```

Nothing here needs registering by hand: `npm run build` writes every block into
`build/blocks-manifest.php`, and `SoloBlocks\Blocks\Registry` registers the whole
collection in one call.

See `../ARCHITECTURE.md` for the styling and behaviour rules, and
`../_legacy/_inventory/` for what each 1.x block used to offer.
