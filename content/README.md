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

1. **Compare before loading.** For each page, read its current raw content and
   its live front end, and confirm the content file here keeps every visible
   string. The files were checked against the saved live front end of
   2026-12-08 (see "Parity check" below). Pages can change after that date, and
   the live Home page holds content the repo templates never had (the third
   case study), so never load a content file on trust.
2. Back up each page's current content (WordPress also keeps revisions).
3. Load each content file into its page (table below).
4. Activate the updated theme in the same maintenance window.
5. Check every page on desktop and mobile.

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

## Parity check (visible text only)

Each content file's visible text was compared word for word with the `<main>`
region of the saved public front end of the live page (export of 2026-12-08).
Result: all seven pages match. Home matches after the "Polling as Ethnography"
case study was added; the first version of this branch omitted it and would have
removed it from the live page. Two pages showed spacing-only differences from the
text extractor (Boundary estimation step numbers, Georgia runoffs "Before After"),
not differences in the copy.

This checks visible words only. It does not check links, image files, alt text,
colors or layout. Do a visual comparison on staging.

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
