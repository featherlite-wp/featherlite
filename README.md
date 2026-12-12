# Featherlite

A lightweight WordPress block theme. Each page loads only the CSS and JavaScript that its blocks actually use.

> **Status:** early development. Not ready for production yet.

## Goals

- **Block theme (Full Site Editing).** Header, footer and templates are edited in the Site Editor; colours, typography and spacing come from `theme.json`.
- **Pay only for what you use.** Every block ships its own styles and scripts through `block.json`, so WordPress enqueues them only on pages that contain that block. A text-only page should need almost no CSS and no JavaScript.
- **No jQuery** on the front end. Inline SVG icons instead of icon fonts.
- **Theme + companion plugin.** The theme handles design and templates. **Featherlite Blocks** (plugin) holds the custom blocks and content types, so your content survives a theme switch.
- **Child-theme friendly.** Site-specific work belongs in a child theme.

## Requirements

- WordPress 6.6 or later
- PHP 7.4 or later

## Repository layout

| Folder | Installs as |
|---|---|
| `theme/` | `wp-content/themes/featherlite` |
| `plugin/` | `wp-content/plugins/featherlite-blocks` (Featherlite Blocks) |

See [ROADMAP.md](ROADMAP.md) for what is built and what is next.

## Development

Only Docker is needed; Node runs inside a container.

```sh
docker compose up -d                                  # WordPress on http://localhost:8088
docker compose run --rm node npm install              # first time only
docker compose run --rm node npm run build            # build blocks
docker compose run --rm node npm start                # rebuild on change
docker compose run --rm cli wp theme activate featherlite
docker compose run --rm cli wp plugin activate featherlite-blocks
```

## Credits

- Icons: [Lucide](https://lucide.dev) (ISC licence) and [Font Awesome Free](https://fontawesome.com) brand icons (CC BY 4.0). They are bundled into the editor's icon picker at build time; chosen icons are saved as inline SVG.

## License

Featherlite is free software, licensed under the [GNU General Public License v2.0 or later](LICENSE).
