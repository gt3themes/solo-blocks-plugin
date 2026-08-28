# `sb/counter` — SB Counter

> Showcase your milestones with the animated number counter.

- **slug:** `counter`  ·  **apiVersion:** 2  ·  **категория:** sb-blocks
- **PHP-класс:** `core/blocks/class-counter.php`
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

## Атрибуты (32)

### общие

| атрибут | тип | default | source |
|---|---|---|---|
| `align` | string | `none` | — |
| `startNumber` | string | `1` | — |
| `endNumber` | string | `100` | — |
| `description` | string | `A smile is the universal welcome` | — |
| `duration` | string | `2` | — |
| `useEasing` | string | `—` | — |
| `prefix` | string | `—` | — |
| `suffix` | string | `—` | — |
| `separator_enabled` | boolean | `True` | — |
| `decimal` | number | `0` | — |
| `separator` | string | `,` | — |
| `decimal_point` | string | `.` | — |
| `show_icon` | boolean | `True` | — |
| `icon_position` | string | `top` | — |
| `icon_image` | string | `icon` | — |
| `icon` | object | `{"name": "face-smile", "category": "regular"}` | — |
| `image` | object | `{"width": "150", "height": "150"}` | — |
| `digits_typography` | object | `—` | — |
| `digits_color` | string | `—` | — |
| `description_typography` | object | `—` | — |
| `description_color` | string | `—` | — |
| `icon_size` | number | `42` | — |
| `icon_color` | string | `—` | — |
| `icon_view_type` | string | `default` | — |
| `icon_background` | string | `—` | — |
| `icon_border` | string | `none` | — |
| `icon_border_width` | number | `1` | — |
| `icon_border_color` | string | `—` | — |
| `icon_border_radius` | number | `0` | — |
| `icon_padding` | number | `20` | — |
| `content_alignment` | string | `center` | — |
| `icon_spacing` | number | `10` | — |

## Что делает PHP-рендер

**CSS-селекторы, для которых генерируются переменные:**

- `#uid .sb-counter_text`
- `#uid .sb-description`
- `#uid .sb-icon_container`
- `#uid.sb-icon_type-icon .sb-counter-wrapper .sb_icon`
- `#uid.sb-icon_type-icon.sb-icon_view_type-framed .sb-counter-wrapper .sb_icon`

**CSS-классы:** `sb-content_alignment-`, `sb-counter`, `sb-counter-wrapper`, `sb-counter_info_wrapper`, `sb-counter_prefix`, `sb-counter_suffix`, `sb-counter_text`, `sb-counter_text_wrap`, `sb-description`, `sb-hidden_end`, `sb-icon_container`, `sb-icon_position-`, `sb-icon_type-`, `sb-icon_view_type-`

**Хелперы:** `CSS_Vars::add`, `CSS_Vars::render_typography`, `Icons::getIcon`, `Image::getImage`

**JSON-настройки во фронтенд (`dataSettings`):** `options`
