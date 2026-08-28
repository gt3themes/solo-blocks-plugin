# Опись legacy-блоков Solo Blocks 1.0.1

Сгенерировано автоматически из `_legacy/dist/blocks/*/block.json` + `_legacy/core/blocks/class-*.php`.

| блок | название | атрибутов | PHP-рендер | зарегистрирован | родитель | frontend JS |
|---|---|---|---|---|---|---|
| [`accordion`](accordion.md) | SB Accordion | 16 | ✅ | ✅ | — | ✅ |
| [`accordion-item`](accordion-item.md) | SB Accordion Item | 2 | ✅ | ✅ | sb/accordion | — |
| [`alerts`](alerts.md) | SB Alerts | 9 | ✅ | ✅ | — | ✅ |
| [`button`](button.md) | SB Button | 28 | ✅ | ✅ | — | ✅ |
| [`column`](column.md) | SB Column | 4 | ✅ | ✅ | sb/section | — |
| [`content-slider`](content-slider.md) | SB Content Slider | 15 | ✅ | ✅ | — | ✅ |
| [`content-slider-item`](content-slider-item.md) | Slide | 0 | ✅ | ✅ | sb/content-slider | — |
| [`countdown`](countdown.md) | SB Countdown | 12 | ✅ | ✅ | — | ✅ |
| [`counter`](counter.md) | SB Counter | 32 | ✅ | ✅ | — | ✅ |
| [`delimiter`](delimiter.md) | SB Delimiter | 4 | ✅ | ✅ | — | — |
| [`group`](group.md) | SB Group | 6 | ✅ | ✅ | — | — |
| [`icon`](icon.md) | SB Icon | 16 | ✅ | ✅ | — | ✅ |
| [`icon-box`](icon-box.md) | SB Icon Box | 30 | ✅ | ✅ | — | ✅ |
| [`icon-list`](icon-list.md) | SB Icon List | 6 | ✅ | ✅ | — | ✅ |
| [`icon-list-item`](icon-list-item.md) | Item | 11 | ✅ | ✅ | sb/icon-list | — |
| [`image-box`](image-box.md) | SB Image Box | 18 | ✅ | ✅ | — | ✅ |
| [`image-carousel`](image-carousel.md) | SB Image Carousel | 20 | ✅ | ✅ | — | ✅ |
| [`image-carousel-item`](image-carousel-item.md) | Image | 2 | ✅ | ✅ | sb/image-carousel | — |
| [`pricing-box`](pricing-box.md) | SB Pricing Box | 25 | ✅ | ✅ | — | ✅ |
| [`recent-posts`](recent-posts.md) | SB Recent Posts | 17 | ✅ | ✅ | — | ✅ |
| [`search`](search.md) | SB search | 0 | ✅ | ❌ | — | — |
| [`section`](section.md) | SB Section | 5 | ✅ | ✅ | — | ✅ |
| [`tabs`](tabs.md) | SB Tabs | 17 | ✅ | ✅ | — | ✅ |
| [`tabs-item`](tabs-item.md) | Tab Item | 1 | ✅ | ✅ | sb/tabs | — |
| [`testimonial`](testimonial.md) | SB Testimonial | 17 | ✅ | ✅ | — | ✅ |
| [`toggle`](toggle.md) | SB Toggle | 16 | ✅ | ✅ | — | — |
| [`toggle-item`](toggle-item.md) | SB Toggle Item | 3 | ✅ | ✅ | sb/toggle | ✅ |
| [`typed`](typed.md) | SB Typing Text | 20 | ✅ | ✅ | — | ✅ |

**Итого:** 28 блоков в dist, 28 с серверным рендером.

## Порядок регистрации в legacy `Blocks::$blocks`

- `section`
- `column`
- `group`
- `delimiter`
- `		"logo  [ЗАКОММЕНТИРОВАН]`
- `		"login  [ЗАКОММЕНТИРОВАН]`
- `		"burger-sidebar  [ЗАКОММЕНТИРОВАН]`
- `counter`
- `button`
- `image-box`
- `icon-box`
- `image-carousel`
- `image-carousel-item`
- `testimonial`
- `icon`
- `alerts`
- `content-slider`
- `content-slider-item`
- `accordion`
- `accordion-item`
- `toggle`
- `toggle-item`
- `icon-list`
- `icon-list-item`
- `recent-posts`
- `tabs`
- `tabs-item`
- `pricing-box`
- `countdown`
- `typed`