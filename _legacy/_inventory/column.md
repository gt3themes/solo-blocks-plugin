# `sb/column` — SB Column

> A single column within a columns block.

- **slug:** `column`  ·  **apiVersion:** 2  ·  **категория:** sb-blocks
- **PHP-класс:** `core/blocks/class-column.php`
- **parent:** ['sb/section']  ·  **allowedBlocks:** —
- **assets:** editorScript=True, script=False, style=['wp-sb-frontend', 'file:./style-index.css']
- ⚠️ **render:** `file:./render.php` — файл отсутствует в dist

## Supports

```json
{
  "sb_uid": true,
  "sb_background": true,
  "sb_dimension": true,
  "sb_typography": true,
  "sb_box_shadow": true,
  "color": {
    "text": true,
    "background": false
  },
  "anchor": true,
  "reusable": false,
  "html": false,
  "spacing": false,
  "__experimentalBorder": {
    "color": true,
    "style": true,
    "width": true,
    "radius": true,
    "__experimentalDefaultControls": {
      "color": true,
      "style": true,
      "width": true,
      "radius": true
    }
  },
  "__experimentalLayout": true
}
```

## Атрибуты (4)

### общие

| атрибут | тип | default | source |
|---|---|---|---|
| `verticalAlignment` | string | `top` | — |
| `width` | string | `25` | — |
| `allowedBlocks` | array | `—` | — |
| `templateLock` | ['string', 'boolean'] | `—` | — |

## Что делает PHP-рендер

**Хелперы:** `CSS_Vars::set`
