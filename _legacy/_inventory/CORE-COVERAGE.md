# Что из 1.x уже умеет ядро WordPress 7.1

Проверено на живой установке WP 7.1: в ядре зарегистрировано **116 блоков**.
Многие из них появились уже после того, как писался Solo Blocks 1.0.1 (февраль
2024, WP 6.4) — в частности `core/accordion` и `core/tabs` (WP 6.9) и
`core/icon` (WP 7.0).

Легенда: **DROP** — ядро покрывает полностью, блок не нужен.
**PATTERN** — это композиция из блоков ядра, ей место в паттерне или вариации,
а не в отдельном блоке. **BUILD** — в ядре аналога нет, блок имеет смысл.

## DROP — покрыто ядром (15)

| 1.x | Чем закрыто в 7.1 | Комментарий |
|---|---|---|
| `sb/section` | `core/group` | Ядро покрывает всё: `background` с изображением и фокальной точкой, `spacing`, `typography`, `shadow`, `__experimentalBorder`, `dimensions.minHeight`, `position.sticky`, `layout` с вариациями row/stack/grid. Плюс то, чего у нас не было: `ariaLabel`, `allowedBlocks`, поведение writing-flow |
| `sb/column` | `core/column` | Один в один |
| `sb/group` | `core/group` | Дубль `sb/section` даже внутри 1.x |
| `sb/delimiter` | `core/separator` | |
| `sb/icon` | `core/icon` | Появился в WP 7.0 |
| `sb/accordion` | `core/accordion` | Полноценный блок на Interactivity API с view-модулем |
| `sb/accordion-item` | `core/accordion-item` + `-heading` + `-panel` | Ядро разбирает структуру мельче |
| `sb/toggle` | `core/details` / `core/accordion` | |
| `sb/toggle-item` | то же | |
| `sb/tabs` | `core/tabs` | Interactivity API, view-модуль |
| `sb/tabs-item` | `core/tab-panel` + `core/tab-list` | |
| `sb/recent-posts` | `core/query` | Query Loop гибче нашего `class-query.php` и работает с любым типом записи |
| `sb/search` | `core/search` | В 1.x он и так не был зарегистрирован |
| `sb/image-box` | `core/media-text` / `core/cover` | `media-text` даёт позицию медиа, `isStackedOnMobile`, focal point |
| `sb/button` | `core/button` / `core/buttons` | Единственное отличие 1.x — иконка внутри кнопки. Это вариация или `core/icon` рядом, а не свой блок |

## PATTERN — композиция, а не блок (4)

| 1.x | Из чего собирается |
|---|---|
| `sb/testimonial` | `core/group` + `core/image` + `core/quote` + `core/paragraph` |
| `sb/pricing-box` | `core/group` + `core/heading` + `core/list` + `core/buttons` |
| `sb/icon-box` | `core/group` + `core/icon` + `core/heading` + `core/paragraph` |
| `sb/alerts` | Вариация `core/group` со стилем и `core/icon` |

Паттерн даёт то же самое, редактируется свободнее и не требует поддержки кода.

## BUILD — в ядре аналога нет (6)

| 1.x | Почему остаётся |
|---|---|
| `sb/counter` | Анимированный счётчик с отсчётом при появлении в вьюпорте |
| `sb/countdown` | Обратный отсчёт до даты |
| `sb/typed` | Эффект печатающегося текста |
| `sb/content-slider` + `-item` | Слайдер произвольного контента. В ядре слайдеров нет вообще |
| `sb/image-carousel` + `-item` | `core/gallery` статична, карусели нет |
| `sb/icon-list` + `-item` | Спорно: `core/list` + `core/icon` близко, но списка с иконками как единицы нет |

## Что это значит

**28 блоков → примерно 6.** Из них четыре — анимационные (counter, countdown,
typed, slider), то есть ровно тот класс, который ядро не покрывает и вряд ли
будет. Все они ложатся на Interactivity API и общий пакет
`@solo-blocks/interactivity`.

Ценность плагина смещается с «свои контейнеры и свои табы» на «то, чего в ядре
нет» плюс набор паттернов. Это и меньше кода, и лучше для пользователя:
контент на `core/*` переживёт удаление плагина, а на `sb/*` — нет.

## Оговорки

- `core/icon` рендерится на сервере и хранит иконку в атрибуте `icon`. Набор
  иконок приходит из редактора. Прежде чем возвращать свой каталог из
  `_legacy/_parked/`, надо посмотреть, что именно предлагает ядро.
- Вариации `core/group` (row/stack/grid) регистрируются в JS, поэтому в
  PHP-реестре массив `variations` пуст. В редакторе они есть.
- `sb/icon-list` — единственный пункт, где я не уверен: решение зависит от того,
  насколько важен контроль над иконкой в каждом пункте.
