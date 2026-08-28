# `sb/recent-posts` — SB Recent Posts

> Display the most recent posts to see what’s new on your blog.

- **slug:** `recent-posts`  ·  **apiVersion:** 2  ·  **категория:** sb-blocks
- **PHP-класс:** `core/blocks/class-recent-posts.php`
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
| `align` | string | `none` | — |
| `postType` | string | `post` | — |
| `query` | object | `{"perPage": 12, "pages": 0, "offset": 0, "postType": "post", "order": "desc", "orderBy": "date", "author": "", "search": "", "exclude": [], "sticky": "", "inherit": true, "taxQuery": null, "parents": []}` | — |
| `showFeaturedImage` | boolean | `True` | — |
| `imageProportion` | string | `original` | — |
| `imageSize` | string | `full` | — |
| `postCategories` | boolean | `True` | — |
| `postAuthor` | boolean | `True` | — |
| `postDate` | boolean | `True` | — |
| `postComments` | boolean | `True` | — |
| `itemsPerLine` | string | `1` | — |
| `spacingBetweenItems` | number | `30` | — |
| `displayExcerpt` | boolean | `True` | — |
| `excerptLength` | number | `20` | — |
| `showMoreButtonEnable` | boolean | `True` | — |
| `showMoreButtonTitle` | string | `Read More` | — |
| `titleTag` | string | `h2` | — |

## Что делает PHP-рендер

**CSS-селекторы, для которых генерируются переменные:**

- `#uid.sb-items-perline1 .sb-post-item`

**CSS-классы:** `sb-author`, `sb-categories`, `sb-category`, `sb-comments`, `sb-content`, `sb-date`, `sb-image-proportion-`, `sb-items-perline`, `sb-post-breadcrumbs`, `sb-post-image`, `sb-post-item`, `sb-post-title`, `sb-read-more`

**Хелперы:** `CSS_Vars::add`
