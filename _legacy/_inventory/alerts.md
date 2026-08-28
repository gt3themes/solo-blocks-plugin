# `sb/alerts` — SB Alerts

> Add alert content box to display info, success, warning or error.

- **slug:** `alerts`  ·  **apiVersion:** 2  ·  **категория:** sb-blocks
- **PHP-класс:** `core/blocks/class-alerts.php`
- **parent:** —  ·  **allowedBlocks:** —
- **assets:** editorScript=True, script=True, style=['wp-sb-frontend', 'file:./frontend.css']

## Supports

```json
{
  "html": false,
  "align": false,
  "sb_uid": true,
  "sb_dimension": false
}
```

## Атрибуты (9)

### общие

| атрибут | тип | default | source |
|---|---|---|---|
| `align` | string | `none` | — |
| `content_alignment` | string | `left` | — |
| `blockType` | string | `success` | — |
| `textColor` | string | `—` | — |
| `bgColor` | string | `—` | — |
| `linkColor` | string | `—` | — |
| `blockTypography` | object | `—` | — |
| `highlight` | boolean | `False` | — |
| `highlightColor` | string | `—` | — |

## Что делает PHP-рендер

**CSS-селекторы, для которых генерируются переменные:**

- `#uid a`
- `#uid.sb-alert-has-highlight:before`

**CSS-классы:** `sb-alert-has-highlight`, `sb-alert-type-`, `sb-content_alignment-`

**Хелперы:** `CSS_Vars::add`, `CSS_Vars::render_typography`
