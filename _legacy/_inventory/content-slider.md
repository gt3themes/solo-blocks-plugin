# `sb/content-slider` — SB Content Slider

> Add any content block inside this multipurpose content slider.

- **slug:** `content-slider`  ·  **apiVersion:** 2  ·  **категория:** sb-blocks
- **PHP-класс:** `core/blocks/class-content-slider.php`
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

## Атрибуты (15)

### общие

| атрибут | тип | default | source |
|---|---|---|---|
| `align` | string | `center` | — |
| `carouselPerView` | number | `1` | — |
| `carouselPerViewTablet` | number | `1` | — |
| `carouselPerViewMobile` | number | `1` | — |
| `carouselFocusAt` | string | `—` | — |
| `carouselGap` | string | `10` | — |
| `carouselAutoplay` | string | `—` | — |
| `carouselAnimationDuration` | string | `400` | — |
| `carouselArrows` | boolean | `True` | — |
| `carouselDots` | boolean | `True` | — |
| `verticalAlignment` | string | `middle` | — |
| `animationEffect` | string | `slide` | — |
| `carouselHeight` | string | `400px` | — |
| `carouselHeightTablet` | string | `—` | — |
| `carouselHeightMobile` | string | `—` | — |

## Что делает PHP-рендер

**CSS-классы:** `sb-carousel-bullets`, `sb-carousel-effect-`, `sb-image-vertical_alignment-`

**JSON-настройки во фронтенд (`dataSettings`):** да
