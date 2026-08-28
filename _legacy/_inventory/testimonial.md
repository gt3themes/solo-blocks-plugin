# `sb/testimonial` — SB Testimonial

> Add a customer's feedback text, the title, position, and avatar.

- **slug:** `testimonial`  ·  **apiVersion:** 2  ·  **категория:** sb-blocks
- **PHP-класс:** `core/blocks/class-testimonial.php`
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
| `image` | object | `{"id": -1}` | — |
| `description` | string | `Add a customer's feedback text` | — |
| `name` | string | `The title` | — |
| `company` | string | `Position` | — |
| `descriptionTypography` | object | `—` | — |
| `nameTypography` | object | `—` | — |
| `companyTypography` | object | `—` | — |
| `contentAlignment` | string | `left` | — |
| `imagePosition` | string | `left` | — |
| `authorImageAlignment` | string | `top` | — |
| `imageSize` | number | `70` | — |
| `imageSpacing` | number | `20` | — |
| `imageRadius` | number | `50` | — |
| `verticalAlignment` | string | `top` | — |
| `descriptionColor` | string | `—` | — |
| `nameColor` | string | `—` | — |
| `companyColor` | string | `—` | — |

## Что делает PHP-рендер

**CSS-селекторы, для которых генерируются переменные:**

- `#uid .sb-testimonial-author`
- `#uid .sb-testimonial-description`
- `#uid .sb-testimonial-image`
- `#uid .sb-testimonial-position`
- `#uid.sb-image-position-bottom .sb-testimonial-author-block`

**CSS-классы:** `sb-content_alignment-`, `sb-image-position-`, `sb-image_alignment-`, `sb-main_image`, `sb-testimonial-author`, `sb-testimonial-author-block`, `sb-testimonial-author-wrapper`, `sb-testimonial-description`, `sb-testimonial-image`, `sb-testimonial-position`, `sb-testimonial-text-wrapper`, `sb-vertical_alignment-`

**Хелперы:** `CSS_Vars::add`, `CSS_Vars::render_typography`, `Image::getImage`
