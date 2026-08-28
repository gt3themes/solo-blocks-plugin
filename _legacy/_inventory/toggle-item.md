# `sb/toggle-item` — SB Toggle Item

> Example block scaffolded with Create Block tool.

- **slug:** `toggle-item`  ·  **apiVersion:** 2  ·  **категория:** sb-blocks
- **PHP-класс:** `core/blocks/class-toggle-item.php`
- **parent:** ['sb/toggle']  ·  **allowedBlocks:** —
- **assets:** editorScript=True, script=True, style=['wp-sb-frontend', 'jquery-ui', 'file:./frontend.css']

## Supports

```json
{
  "html": false
}
```

## Атрибуты (3)

### общие

| атрибут | тип | default | source |
|---|---|---|---|
| `title` | string | `—` | — |
| `icon` | object | `—` | — |
| `initialOpen` | boolean | `False` | — |

## Что делает PHP-рендер

**CSS-классы:** `sb-toggle-icon`, `sb-toggle-item-active`, `sb-toggle-item-content`, `sb-toggle-item-title`, `sb-toggle-title-wrap`, `sb-toggle-title-wrapper`

**Хелперы:** `Icons::getIcon`
