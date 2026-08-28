# `sb/tabs` — SB Tabs

> Create informative and compact content blocks with nested tabs.

- **slug:** `tabs`  ·  **apiVersion:** 2  ·  **категория:** sb-blocks
- **PHP-класс:** `core/blocks/class-tabs.php`
- **parent:** —  ·  **allowedBlocks:** —
- **assets:** editorScript=True, script=True, style=['wp-sb-frontend', 'file:./frontend.css']

## Supports

```json
{
  "html": false,
  "sb_uid": true
}
```

## Атрибуты (17)

### общие

| атрибут | тип | default | source |
|---|---|---|---|
| `selectedItem` | string | `—` | — |
| `titleSize` | string | `div` | — |
| `titleAlignment` | string | `left` | — |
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
| `titleSpacing` | number | `0` | — |
| `disableTitleBorder` | boolean | `False` | — |
| `disableContentBorder` | boolean | `False` | — |

## Что делает PHP-рендер

**CSS-селекторы, для которых генерируются переменные:**

- `#uid .sb-tabs-content`
- `#uid .sb-tabs-item-title-wrapper`
- `#uid .sb-tabs-title-wrapper`
- `#uid .wp-block-sb-tabs-item`
- `#uid a.sb-tabs-title-wrapper`
- `#uid a.sb-tabs-title-wrapper.is-active-tab`

**CSS-классы:** `sb-disable-content-border-`, `sb-disable-title-border-`, `sb-tabs-content`, `sb-tabs-items`, `sb-title-alignment-`

**Хелперы:** `CSS_Vars::add`, `CSS_Vars::render_typography`

**JSON-настройки во фронтенд (`dataSettings`):** да
