# `sb/image-carousel` — SB Image Carousel

> Create a slideshow for cycling through a selected set of images.

- **slug:** `image-carousel`  ·  **apiVersion:** 2  ·  **категория:** sb-blocks
- **PHP-класс:** `core/blocks/class-image-carousel.php`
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

## Атрибуты (20)

### общие

| атрибут | тип | default | source |
|---|---|---|---|
| `align` | string | `center` | — |
| `imageSize` | string | `medium_large` | — |
| `carouselPerView` | number | `3` | — |
| `carouselPerViewTablet` | number | `3` | — |
| `carouselPerViewMobile` | number | `2` | — |
| `carouselCenterMode` | boolean | `—` | — |
| `carouselFocusAt` | string | `—` | — |
| `carouselGap` | string | `10` | — |
| `carouselAutoplay` | string | `—` | — |
| `carouselAnimationDuration` | string | `400` | — |
| `carouselPeek` | string | `0` | — |
| `carouselArrows` | boolean | `True` | — |
| `carouselDots` | boolean | `True` | — |
| `imgFit` | string | `cover` | — |
| `verticalAlignment` | string | `middle` | — |
| `animationEffect` | string | `slide` | — |
| `lightbox` | boolean | `True` | — |
| `carouselHeight` | string | `400px` | — |
| `carouselHeightTablet` | string | `—` | — |
| `carouselHeightMobile` | string | `—` | — |

## Что делает PHP-рендер

**CSS-селекторы, для которых генерируются переменные:**

- `#uid .glide__slides`

**CSS-классы:** `sb-carousel-bullets`, `sb-carousel-effect-`, `sb-carousel-fit-`, `sb-image-vertical_alignment-`

**Хелперы:** `CSS_Vars::add`

**JSON-настройки во фронтенд (`dataSettings`):** да
