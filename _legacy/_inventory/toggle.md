# `sb/toggle` — SB Toggle

> Build vertically collapsing toggles with any content.

- **slug:** `toggle`  ·  **apiVersion:** 2  ·  **категория:** sb-blocks
- **PHP-класс:** `core/blocks/class-toggle.php`
- **parent:** —  ·  **allowedBlocks:** —
- **assets:** editorScript=True, script=False, style=—

## Supports

```json
{
  "html": false,
  "align": true,
  "sb_uid": true
}
```

## Атрибуты (16)

### общие

| атрибут | тип | default | source |
|---|---|---|---|
| `selectedItem` | string | `—` | — |
| `initialOpen` | number | `0` | — |
| `iconPosition` | string | `blockRight` | — |
| `titleSize` | string | `div` | — |
| `titleTypography` | object | `—` | — |
| `contentTypography` | object | `—` | — |
| `titleColor` | string | `—` | — |
| `titleBgColor` | string | `—` | — |
| `titleColorActive` | string | `#0c63e4` | — |
| `titleBgColorActive` | string | `#e7f1ff` | — |
| `contentColor` | string | `—` | — |
| `border` | string | `solid` | — |
| `borderWidth` | number | `1` | — |
| `borderColor` | string | `#dddddd` | — |
| `borderRadius` | number | `3` | — |
| `enableActive` | boolean | `True` | — |

## Что делает PHP-рендер

**CSS-селекторы, для которых генерируются переменные:**

- `#uid .sb-toggle-item-content`
- `#uid .sb-toggle-item-title`
- `#uid .sb-toggle-title-wrap`
- `#uid .wp-block-sb-toggle-item`
- `#uid .wp-block-sb-toggle-item .sb-toggle-item-content`
- `#uid .wp-block-sb-toggle-item.sb-toggle-item-active .sb-toggle-item-title`
- `#uid .wp-block-sb-toggle-item:first-of-type`
- `#uid .wp-block-sb-toggle-item:last-of-type`

**CSS-классы:** `sb-icon-position-`, `sb-toggle-items`

**Хелперы:** `CSS_Vars::add`, `CSS_Vars::render_typography`
