# `sb/countdown` — SB Countdown

> Create a live countdown timer with numeric values and time labels.

- **slug:** `countdown`  ·  **apiVersion:** 2  ·  **категория:** sb-blocks
- **PHP-класс:** `core/blocks/class-countdown.php`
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

## Атрибуты (12)

### общие

| атрибут | тип | default | source |
|---|---|---|---|
| `date` | string | `—` | — |
| `showMonths` | boolean | `True` | — |
| `showDays` | boolean | `True` | — |
| `showHours` | boolean | `True` | — |
| `showMinutes` | boolean | `True` | — |
| `showSeconds` | boolean | `True` | — |
| `contentAlignment` | string | `center` | — |
| `digitsTypography` | object | `{"fontSize": "50px", "lineHeight": "1em"}` | — |
| `digitsColor` | string | `—` | — |
| `descriptionTypography` | object | `—` | — |
| `descriptionColor` | string | `#7a7a7a` | — |
| `itemSpacing` | number | `30` | — |

## Что делает PHP-рендер

**CSS-селекторы, для которых генерируются переменные:**

- `#uid .countdown-amount`
- `#uid .countdown-period`
- `#uid .countdown-section`

**CSS-классы:** `sb-content-alignment-`

**Хелперы:** `CSS_Vars::add`, `CSS_Vars::render_typography`

**JSON-настройки во фронтенд (`dataSettings`):** да
