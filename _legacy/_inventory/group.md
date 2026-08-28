# `sb/group` — SB Group

> Gather blocks in a layout container.

- **slug:** `group`  ·  **apiVersion:** 2  ·  **категория:** sb-blocks
- **PHP-класс:** `core/blocks/class-group.php`
- **parent:** —  ·  **allowedBlocks:** —
- **assets:** editorScript=True, script=False, style=['wp-sb-frontend', 'file:./style-index.css']
- ⚠️ **render:** `file:./render.php` — файл отсутствует в dist

## Supports

```json
{
  "sb_uid": true,
  "__experimentalOnEnter": true,
  "__experimentalSettings": true,
  "spacing": {
    "blockGap": true,
    "padding": true,
    "__experimentalDefaultControls": {
      "padding": true
    }
  },
  "align": [
    "wide",
    "full"
  ],
  "anchor": true,
  "ariaLabel": true,
  "html": false,
  "__experimentalLayout": true
}
```

## Атрибуты (6)

### общие

| атрибут | тип | default | source |
|---|---|---|---|
| `tagName` | string | `div` | — |
| `tagNameTablet` | string | `div` | — |
| `tagNameMobile` | string | `div` | — |
| `templateLock` | ['string', 'boolean'] | `—` | — |
| `background` | object | `{"selectType": "color", "colorValue": "", "gradientValue": "", "mediaValue": {"contentPosition": "", "id": "", "useFeaturedImage": "", "dimRatio": "", "focalPoint": "", "hasParallax": "", "isDark": "", "isRepeated": "", "minHeight": "", "minHeightUnit": "", "alt": "", "allowedBlocks": "", "templateLock": ""}}` | — |
| `paddingDesktop` | object | `{"top": "", "left": "", "bottom": "", "right": ""}` | — |

## Что делает PHP-рендер
