# `sb/pricing-box` — SB Pricing Box

> Create a simple price table with this flexible pricing box.

- **slug:** `pricing-box`  ·  **apiVersion:** 2  ·  **категория:** sb-blocks
- **PHP-класс:** `core/blocks/class-pricing-box.php`
- **parent:** —  ·  **allowedBlocks:** —
- **assets:** editorScript=True, script=True, style=['wp-sb-frontend', 'file:./frontend.css']

## Supports

```json
{
  "html": false,
  "align": false,
  "sb_uid": true,
  "sb_dimension": false,
  "sb_background": true,
  "sb_box_shadow": true
}
```

## Атрибуты (25)

### общие

| атрибут | тип | default | source |
|---|---|---|---|
| `align` | string | `none` | — |
| `contentAlignment` | string | `center` | — |
| `titleText` | string | `Starter` | — |
| `titleSize` | string | `h4` | — |
| `pricePrefix` | string | `$` | — |
| `priceCount` | string | `29` | — |
| `priceSuffix` | string | `/mo` | — |
| `titleTypography` | object | `—` | — |
| `pricePrefixTypography` | object | `{"fontSize": "50px", "lineHeight": "1em", "fontWeight": "700"}` | — |
| `priceCountTypography` | object | `{"fontSize": "50px", "lineHeight": "1em", "fontWeight": "700"}` | — |
| `priceSuffixTypography` | object | `{"fontSize": "1em", "lineHeight": "1em"}` | — |
| `titleColor` | string | `—` | — |
| `pricePrefixColor` | string | `—` | — |
| `priceCountColor` | string | `—` | — |
| `priceSuffixColor` | string | `#6c757d` | — |
| `verticalAlignment` | string | `middle` | — |
| `featured` | boolean | `True` | — |
| `featuredText` | string | `Most Popular` | — |
| `featuredColor` | string | `#ffffff` | — |
| `featuredBg` | string | `#0d6efd` | — |
| `featuredTypography` | object | `{"fontSize": "16px"}` | — |
| `border` | string | `solid` | — |
| `borderWidth` | number | `1` | — |
| `borderColor` | string | `#ebecee` | — |
| `borderRadius` | number | `0` | — |

## Что делает PHP-рендер

**CSS-селекторы, для которых генерируются переменные:**

- `#uid .sb-price-count`
- `#uid .sb-price-prefix`
- `#uid .sb-price-suffix`
- `#uid .sb-pricing-featured`
- `#uid .sb-pricing-title`

**CSS-классы:** `sb-content_alignment-`, `sb-price-block-wrap`, `sb-price-count`, `sb-price-prefix`, `sb-price-suffix`, `sb-pricing-box-wrapper`, `sb-pricing-featured`, `sb-pricing-title`, `sb-vertical_alignment-`

**Хелперы:** `CSS_Vars::add`, `CSS_Vars::render_typography`
