# `sb/accordion` — SB Accordion

> Build vertically collapsing accordions with any content.

- **slug:** `accordion`  ·  **apiVersion:** 2  ·  **категория:** sb-blocks
- **PHP-класс:** `core/blocks/class-accordion.php`
- **parent:** —  ·  **allowedBlocks:** —
- **assets:** editorScript=True, script=True, style=['wp-sb-frontend', 'jquery-ui', 'file:./frontend.css']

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

- `#uid .sb-accordion-item-content`
- `#uid .sb-accordion-item-title`
- `#uid .sb-accordion-title-wrap`
- `#uid .wp-block-sb-accordion-item`
- `#uid .wp-block-sb-accordion-item .sb-accordion-item-content`
- `#uid .wp-block-sb-accordion-item .sb-accordion-item-title.ui-accordion-header-active`
- `#uid .wp-block-sb-accordion-item:first-of-type`
- `#uid .wp-block-sb-accordion-item:last-of-type`

**CSS-классы:** `sb-accordion-items`, `sb-icon-position-`

**Хелперы:** `CSS_Vars::add`, `CSS_Vars::render_typography`
