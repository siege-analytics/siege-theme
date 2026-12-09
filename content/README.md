# Page content for the native-block page templates

The seven custom page templates (`page-home`, `page-about`, `page-services`,
`page-contact`, `page-boundary-estimation`, `page-georgia-runoffs`,
`page-polling-ethnography`) are thin wrappers: header, `wp:post-content`,
footer. The page copy lives in WordPress page content, where it is editable in
the admin. Each page's copy is also available as a block pattern in `patterns/`.

The `.html` files here are those patterns rendered to plain block markup by
`bin/render-page-content.php`. They are the page content to load.

## Ship the theme and the content together

Before this change the templates held the visible copy and ignored page content,
so editing these pages in the admin changed nothing. After it, the pages render
only what is in their page content. Deploying the theme without loading the
content below would replace the current copy with whatever short text each page
holds in the database today.

Order on the live site, ideally on a staging copy first:

1. Load each content file into its page (table below).
2. Activate the updated theme in the same maintenance window.
3. Check every page on desktop and mobile.

Roll back by restoring the previous theme version and each page's earlier
revision (WordPress keeps page revisions).

## Page map

Page IDs are from the wordpress-siege source guide (as of 2026-07-18); confirm
before use.

| Content file | Page | ID | Template |
|---|---|---|---|
| `page-home.html` | Home | 154 | `page-home` |
| `page-services.html` | Services | 156 | `page-services` |
| `page-about.html` | About | 160 | `page-about` |
| `page-contact.html` | Contact | 162 | `page-contact` |
| `page-boundary-estimation.html` | Boundary estimation | 166 | `page-boundary-estimation` |
| `page-georgia-runoffs.html` | Georgia runoffs | 167 | `page-georgia-runoffs` |
| `page-polling-ethnography.html` | Polling as ethnography | 168 | `page-polling-ethnography` |

## Regenerating

```
php bin/render-page-content.php [site-url] [theme-url]
```

Defaults are `https://www.siegeanalytics.com` and
`https://www.siegeanalytics.com/wp-content/themes/siege-theme`. Regenerate
after editing any `patterns/page-*.php`.

## Known limits

- The contact `<form>` stays a single raw HTML block. A form cannot be built
  from text blocks; replace it with a form plugin block when one is chosen.
- Block markup was written by hand and has not been opened in the block editor.
  WordPress may offer to "attempt recovery" on a few blocks the first time.
