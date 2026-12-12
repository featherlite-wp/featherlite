# Featherlite Child

A client theme on top of [Featherlite](https://github.com/featherlite-wp/featherlite). The parent theme updates itself from GitHub; everything specific to this site lives here and is never touched by those updates.

Make a renamed copy for a new client with `bin/new-child.sh "Client Name"` in the Featherlite repository.

## What goes where

| You want to change | Put it in |
|---|---|
| Brand colours, fonts, content widths | `theme.json` |
| A template (page, single post, 404…) | `templates/<name>.html`: copy it from the parent and edit |
| The header, footer or another part | `parts/<name>.html`: same name as the parent's part |
| Sections the client reuses | `patterns/<name>.php` |
| CSS for one block | `assets/css/blocks/<namespace>-<block>.css` |
| A few site-wide CSS rules | `style.css` |

Changes made in the Site Editor are stored in the database and win over theme files. To move them into the theme, use the Create Block Theme plugin, or copy the markup from the code editor.

## Colours

Keep the slugs (`base`, `contrast`, `primary`…) and change only the values: the parent's styles, block styles and patterns use those slugs. `base` is the page background, `contrast` the text colour, `primary` buttons and links, `accent` highlights.

## Fonts

The theme uses system fonts, so no font files load. To use a brand font, put the `.woff2` files in `assets/fonts/` and add a `fontFace` to the font in `theme.json`:

```json
{
	"slug": "heading",
	"name": "Headings",
	"fontFamily": "\"Brand Sans\", sans-serif",
	"fontFace": [
		{
			"fontFamily": "Brand Sans",
			"fontWeight": "400 700",
			"fontStyle": "normal",
			"fontDisplay": "swap",
			"src": [ "file:./assets/fonts/brand-sans.woff2" ]
		}
	]
}
```

Headings use the `heading` font and everything else uses `body`. Self-host fonts rather than loading them from Google, for speed and privacy.

## Patterns

A pattern file starts with a header. Use this theme's slug as the prefix and the category:

```php
<?php
/**
 * Title: Services
 * Slug: featherlite-child/services
 * Categories: featherlite-child
 */
?>
<!-- block markup copied from the editor's code view -->
```

## Block CSS

`assets/css/blocks/core-button.css` loads only on pages with a Button block, after the parent's CSS for that block. Blocks from Featherlite Blocks work the same way, for example `featherlite-counter.css`.
