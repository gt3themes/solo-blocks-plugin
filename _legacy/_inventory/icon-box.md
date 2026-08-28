# `sb/icon-box` — SB Icon Box

> Add the visual box that combines an icon, headline and text.

- **slug:** `icon-box`  ·  **apiVersion:** 2  ·  **категория:** sb-blocks
- **PHP-класс:** `core/blocks/class-icon-box.php`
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

## Атрибуты (30)

### общие

| атрибут | тип | default | source |
|---|---|---|---|
| `align` | string | `none` | — |
| `show_icon` | boolean | `True` | — |
| `icon_position` | string | `top` | — |
| `icon` | object | `{"name": "face-smile", "category": "regular"}` | — |
| `iconHover` | object | `—` | — |
| `title_text` | string | `Icon Box Heading` | — |
| `description_text` | string | `Somewhere, something incredible is waiting to be known` | — |
| `link` | string | `#` | — |
| `title_size` | string | `h5` | — |
| `title_typography` | object | `—` | — |
| `title_color` | string | `` | — |
| `title_color_hover` | string | `` | — |
| `description_typography` | object | `—` | — |
| `description_color` | string | `` | — |
| `description_color_hover` | string | `` | — |
| `icon_size` | number | `42` | — |
| `icon_spacing` | number | `10` | — |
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
| `vertical_alignment` | string | `middle` | — |

## Что делает PHP-рендер

**CSS-селекторы, для которых генерируются переменные:**

- `#uid .sb-description`
- `#uid .sb-icon_container`
- `#uid .sb-title`
- `#uid.sb-icon_type-icon .sb-iconbox-wrapper .sb_icon`
- `#uid.sb-icon_type-icon.sb-icon_view_type-framed .sb-iconbox-wrapper .sb_icon`
- `#uid.sb-icon_type-icon.sb-icon_view_type-framed:hover .sb-iconbox-wrapper .sb_icon`
- `#uid.sb-icon_type-icon:hover .sb-iconbox-wrapper .sb_icon`
- `#uid:hover .sb-description`
- `#uid:hover .sb-title`

**CSS-классы:** `sb-content_alignment-`, `sb-description`, `sb-icon_container`, `sb-icon_position-`, `sb-icon_type-icon`, `sb-icon_view_type-`, `sb-iconbox-wrapper`, `sb-iconbox_info_wrapper`, `sb-iconbox_link`, `sb-title`, `sb-vertical_alignment-`

**Хелперы:** `CSS_Vars::add`, `CSS_Vars::render_typography`, `Icons::getIcon`
