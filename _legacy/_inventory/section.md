# `sb/section` — SB Section

> Display content in multiple columns, with blocks added to each column.

- **slug:** `section`  ·  **apiVersion:** 2  ·  **категория:** sb-blocks
- **PHP-класс:** `core/blocks/class-section.php`
- **parent:** —  ·  **allowedBlocks:** —
- **assets:** editorScript=True, script=True, style=['wp-sb-frontend', 'file:./frontend.css']
- ⚠️ **render:** `file:./render.php` — файл отсутствует в dist

## Supports

```json
{
  "sb_uid": true,
  "sb_background": true,
  "sb_dimension": true,
  "sb_typography": true,
  "sb_box_shadow": true,
  "align": [
    "wide",
    "full"
  ],
  "color": {
    "text": true,
    "background": false
  },
  "html": false,
  "spacing": false,
  "__experimentalLayout": {
    "allowSwitching": false,
    "allowInheriting": false,
    "allowEditing": false,
    "default": {
      "type": "flex",
      "flexWrap": "nowrap"
    }
  },
  "__experimentalBorder": {
    "color": true,
    "radius": true,
    "style": true,
    "width": true,
    "__experimentalDefaultControls": {
      "color": true,
      "radius": true,
      "style": true,
      "width": true
    }
  }
}
```

## Атрибуты (5)

### общие

| атрибут | тип | default | source |
|---|---|---|---|
| `verticalAlignment` | string | `` | — |
| `isStackedOnMobile` | boolean | `True` | — |
| `maxWidth` | string | `650` | — |
| `boxShadow` | object | `—` | — |
| `layout` | object | `{"type": "flex", "flexWrap": "nowrap"}` | — |

## Что делает PHP-рендер
