# `sb/delimiter` — SB Delimiter

> Mark the start and end of a content block.

- **slug:** `delimiter`  ·  **apiVersion:** 2  ·  **категория:** sb-blocks
- **PHP-класс:** `core/blocks/class-delimiter.php`
- **parent:** —  ·  **allowedBlocks:** —
- **assets:** editorScript=True, script=False, style=['wp-sb-frontend', 'file:./editor.css']
- ⚠️ **render:** `file:./render.php` — файл отсутствует в dist

## Supports

```json
{
  "html": false,
  "sb_uid": true
}
```

## Атрибуты (4)

### общие

| атрибут | тип | default | source |
|---|---|---|---|
| `align` | string | `left` | — |
| `color` | string | `` | — |
| `width` | number | `1` | — |
| `height` | number | `35` | — |

## Что делает PHP-рендер

**CSS-классы:** `sb-delimiter`

**Хелперы:** `CSS_Vars::add`
