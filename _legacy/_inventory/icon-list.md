# `sb/icon-list` — SB Icon List

> Create visually appealing lists with customizable icons.

- **slug:** `icon-list`  ·  **apiVersion:** 2  ·  **категория:** sb-blocks
- **PHP-класс:** `core/blocks/class-icon-list.php`
- **parent:** —  ·  **allowedBlocks:** —
- **assets:** editorScript=True, script=True, style=['wp-sb-frontend', 'file:./frontend.css']

## Supports

```json
{
  "html": false,
  "align": false,
  "sb_uid": true,
  "sb_dimension": true
}
```

## Атрибуты (6)

### общие

| атрибут | тип | default | source |
|---|---|---|---|
| `align` | string | `none` | — |
| `contentAlignment` | string | `left` | — |
| `itemSpacing` | number | `0` | — |
| `iconSpacing` | number | `10` | — |
| `verticalAlignment` | string | `middle` | — |
| `descriptionTypography` | object | `—` | — |

## Что делает PHP-рендер

**CSS-селекторы, для которых генерируются переменные:**

- `#uid .sb-icon-list-description`
- `#uid .wp-block-sb-icon-list-item`
- `#uid .wp-block-sb-icon-list-item .sb-icon_container`

**CSS-классы:** `sb-content_alignment-`, `sb-icon-list-wrapper`, `sb-vertical_alignment-`

**Хелперы:** `CSS_Vars::add`, `CSS_Vars::render_typography`
