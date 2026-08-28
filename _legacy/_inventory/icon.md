# `sb/icon` — SB Icon

> Insert any icon from existing library or an SVG icon.

- **slug:** `icon`  ·  **apiVersion:** 2  ·  **категория:** sb-blocks
- **PHP-класс:** `core/blocks/class-icon.php`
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

## Атрибуты (16)

### общие

| атрибут | тип | default | source |
|---|---|---|---|
| `align` | string | `none` | — |
| `icon` | object | `{"name": "face-smile", "category": "regular"}` | — |
| `link` | string | `#` | — |
| `icon_size` | number | `42` | — |
| `icon_color` | string | `—` | — |
| `icon_color_hover` | string | `` | — |
| `icon_view_type` | string | `default` | — |
| `icon_background` | string | `` | — |
| `icon_background_hover` | string | `` | — |
| `icon_border` | string | `none` | — |
| `icon_border_width` | number | `1` | — |
| `icon_border_color` | string | `` | — |
| `icon_border_color_hover` | string | `` | — |
| `icon_border_radius` | number | `0` | — |
| `icon_padding` | number | `20` | — |
| `content_alignment` | string | `center` | — |

## Что делает PHP-рендер

**CSS-селекторы, для которых генерируются переменные:**

- `#uid.sb-icon_type-icon .sb-icon-wrapper .sb_icon`
- `#uid.sb-icon_type-icon.sb-icon_view_type-framed .sb-icon-wrapper .sb_icon`
- `#uid.sb-icon_type-icon.sb-icon_view_type-framed:hover .sb-icon-wrapper .sb_icon`
- `#uid.sb-icon_type-icon:hover .sb-icon-wrapper .sb_icon`

**CSS-классы:** `sb-content_alignment-`, `sb-icon-wrapper`, `sb-icon_container`, `sb-icon_link`, `sb-icon_type-icon`, `sb-icon_view_type-`

**Хелперы:** `CSS_Vars::add`, `Icons::getIcon`
