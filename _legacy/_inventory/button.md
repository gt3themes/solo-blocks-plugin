# `sb/button` — SB Button

> Create the stylish custom call to action button for your website.

- **slug:** `button`  ·  **apiVersion:** 2  ·  **категория:** sb-blocks
- **PHP-класс:** `core/blocks/class-button.php`
- **parent:** —  ·  **allowedBlocks:** —
- **assets:** editorScript=True, script=True, style=['wp-sb-frontend', 'file:./frontend.css']

## Supports

```json
{
  "html": false,
  "sb_uid": true,
  "sb_dimension": false
}
```

## Атрибуты (26)

### общие

| атрибут | тип | default | source |
|---|---|---|---|
| `align` | string | `none` | — |

### content

| атрибут | тип | default | source |
|---|---|---|---|
| `button_title` | string | `Button Title` | — |
| `link` | string | `#` | — |
| `button_size` | string | `normal` | — |
| `button_padding` | object | `—` | — |

### settings

| атрибут | тип | default | source |
|---|---|---|---|
| `button_alignment` | string | `left` | — |
| `show_icon` | boolean | `True` | — |
| `icon_position` | string | `left` | — |
| `icon_image` | string | `icon` | — |
| `btn_icon` | object | `{"name": "wordpress", "category": "brands"}` | — |
| `btn_image` | object | `—` | — |
| `backgroundControl` | object | `{"color": "#ffffff"}` | — |
| `backgroundControlHover` | object | `—` | — |
| `icon_size` | number | `42` | — |
| `icon_spacing` | number | `20` | — |
| `btn_typography` | object | `` | — |
| `buttonShadow` | object | `—` | — |
| `titleColor` | string | `#000000` | — |
| `iconColor` | string | `#000000` | — |
| `titleColorHover` | string | `—` | — |
| `iconColorHover` | string | `—` | — |
| `btn_border` | string | `solid` | — |
| `btn_border_width` | number | `1` | — |
| `btn_border_color` | string | `#000000` | — |
| `btn_border_color_hover` | string | `` | — |
| `btn_border_radius` | number | `0` | — |

## Что делает PHP-рендер

**CSS-селекторы, для которых генерируются переменные:**

- `#uid .sb-button`
- `#uid .sb-button:hover`
- `#uid .sb-icon_container`
- `#uid.has-sb-shadow .sb-button`
- `#uid.sb-button-size-custom .sb-button`
- `#uid.sb-icon_type-icon .sb-button:hover .sb-icon_container`
- `#uid.sb-icon_type-icon .sb-icon_container`

**CSS-классы:** `sb-button`, `sb-button-align-`, `sb-button-inner`, `sb-button-size-`, `sb-icon_container`, `sb-icon_position-`, `sb-icon_type-`, `sb-main_image`, `sb-shadow-inset`, `sb-title`

**Хелперы:** `CSS_Vars::add`, `CSS_Vars::render_background_vars`, `CSS_Vars::render_typography`, `Icons::getIcon`, `Image::getImage`
