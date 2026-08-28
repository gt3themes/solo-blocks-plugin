# `sb/image-box` — SB Image Box

> Add the visual box that combines an image, headline and text.

- **slug:** `image-box`  ·  **apiVersion:** 2  ·  **категория:** sb-blocks
- **PHP-класс:** `core/blocks/class-image-box.php`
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

## Атрибуты (18)

### общие

| атрибут | тип | default | source |
|---|---|---|---|
| `align` | string | `none` | — |
| `show_icon` | boolean | `True` | — |
| `icon_position` | string | `top` | — |
| `image` | object | `{"id": -1, "width": "150", "height": "150"}` | — |
| `imageHover` | object | `{"width": "150", "height": "150"}` | — |
| `title_text` | string | `Image Box Heading` | — |
| `description_text` | string | `You live in the image you have of the world` | — |
| `link` | string | `#` | — |
| `title_size` | string | `h5` | — |
| `title_typography` | object | `—` | — |
| `title_color` | string | `` | — |
| `title_color_hover` | string | `` | — |
| `description_typography` | object | `—` | — |
| `description_color` | string | `` | — |
| `description_color_hover` | string | `` | — |
| `content_alignment` | string | `center` | — |
| `vertical_alignment` | string | `middle` | — |
| `icon_spacing` | number | `10` | — |

## Что делает PHP-рендер

**CSS-селекторы, для которых генерируются переменные:**

- `#uid .sb-description`
- `#uid .sb-icon_container`
- `#uid .sb-title`
- `#uid:hover .sb-description`
- `#uid:hover .sb-title`

**CSS-классы:** `sb-content_alignment-`, `sb-description`, `sb-icon_container`, `sb-icon_position-`, `sb-imagebox-wrapper`, `sb-imagebox_info_wrapper`, `sb-imagebox_link`, `sb-main_image`, `sb-title`, `sb-vertical_alignment-`

**Хелперы:** `CSS_Vars::add`, `CSS_Vars::render_typography`, `Image::getImage`
