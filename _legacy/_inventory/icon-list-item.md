# `sb/icon-list-item` — Item

> Use this block option to configure the list icon.

- **slug:** `icon-list-item`  ·  **apiVersion:** 2  ·  **категория:** sb-blocks
- **PHP-класс:** `core/blocks/class-icon-list-item.php`
- **parent:** ['sb/icon-list']  ·  **allowedBlocks:** —
- **assets:** editorScript=True, script=False, style=—

## Supports

```json
{
  "html": false,
  "sb_uid": true
}
```

## Атрибуты (11)

### общие

| атрибут | тип | default | source |
|---|---|---|---|
| `icon` | object | `{"name": "check", "category": "solid"}` | — |
| `text` | string | `Icon list item` | — |
| `iconSize` | number | `16` | — |
| `iconColor` | string | `—` | — |
| `iconViewType` | string | `default` | — |
| `iconBackground` | string | `` | — |
| `iconBorder` | string | `none` | — |
| `iconBorderWidth` | number | `1` | — |
| `iconBorderColor` | string | `` | — |
| `iconBorderRadius` | number | `0` | — |
| `iconPadding` | number | `20` | — |

## Что делает PHP-рендер

**CSS-селекторы, для которых генерируются переменные:**

- `#uid .sb-icon_container .sb_icon`
- `#uid.sb-icon_view_type-framed .sb-icon_container .sb_icon`

**CSS-классы:** `sb-icon-list-description`, `sb-icon_container`, `sb-icon_view_type-`

**Хелперы:** `CSS_Vars::add`, `Icons::getIcon`
