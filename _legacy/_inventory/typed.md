# `sb/typed` — SB Typing Text

> Create typewriter animated text that will catch users' attention.

- **slug:** `typed`  ·  **apiVersion:** 2  ·  **категория:** sb-blocks
- **PHP-класс:** `core/blocks/class-typed.php`
- **parent:** —  ·  **allowedBlocks:** —
- **assets:** editorScript=True, script=True, style=['wp-sb-frontend', 'file:./frontend.css']

## Supports

```json
{
  "html": false,
  "sb_uid": true
}
```

## Атрибуты (20)

### общие

| атрибут | тип | default | source |
|---|---|---|---|
| `strings` | array | `["Lorem ipsum dolor sit amet", "Consectetur adipiscing elit", "Vivamus est ante"]` | — |
| `prefixText` | string | `` | — |
| `suffixText` | string | `` | — |
| `typeSpeed` | number | `50` | — |
| `startDelay` | string | `0` | — |
| `backSpeed` | number | `30` | — |
| `smartBackspace` | boolean | `False` | — |
| `backDelay` | string | `700` | — |
| `loop` | boolean | `True` | — |
| `loopCount` | string | `1` | — |
| `showCursor` | boolean | `True` | — |
| `cursorChar` | string | `\|` | — |
| `fadeOut` | boolean | `False` | — |
| `contentAlignment` | string | `left` | — |
| `stringTypography` | object | `—` | — |
| `stringColor` | string | `—` | — |
| `prefixTypography` | object | `—` | — |
| `prefixColor` | string | `—` | — |
| `suffixTypography` | object | `—` | — |
| `suffixColor` | string | `—` | — |

## Что делает PHP-рендер

**CSS-селекторы, для которых генерируются переменные:**

- `#uid .sb-typing-effect-prefix`
- `#uid .sb-typing-effect-strings`
- `#uid .sb-typing-effect-suffix`
- `#uid .typed-cursor`

**CSS-классы:** `sb-content-alignment-`, `sb-typing-effect-holder`, `sb-typing-effect-prefix`, `sb-typing-effect-strings`, `sb-typing-effect-suffix`

**Хелперы:** `CSS_Vars::add`, `CSS_Vars::render_typography`

**JSON-настройки во фронтенд (`dataSettings`):** да
