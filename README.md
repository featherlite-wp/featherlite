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
| `child/` | Child theme starter for client sites |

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

## Installing on a site

Download `featherlite.zip` and `featherlite-blocks.zip` from the [latest release](https://github.com/featherlite-wp/featherlite/releases/latest) and upload them in Appearance › Themes and Plugins › Add New.

For client work, install a child theme too and activate that:

```sh
bin/new-child.sh "Acme Studio"     # dist/acme-studio/ and dist/acme-studio.zip
```

The script sets the theme name, slug, text domain and PHP prefix. Brand colours and fonts go in the child's `theme.json`; its [README](child/README.md) explains where everything else goes. Parent updates never touch the child.

Sites installed from these zips get new releases in Dashboard › Updates like any other theme or plugin, and the auto-update toggle works. To switch this off:

```php
add_filter( 'featherlite_github_updates', '__return_false' );
```

## Releasing

```sh
bin/bump-version.sh 0.2.0      # sets the version in every header and readme
git commit -am "Release 0.2.0" && git tag v0.2.0 && git push --follow-tags
```

The tag starts the Release workflow, which builds the blocks, checks the versions match the tag and publishes four zips: the theme and plugin with GitHub updates, and `-wporg` versions without the updater for WordPress.org. `bin/package.sh` builds the same zips locally into `dist/`.

## Credits

- Icons: [Lucide](https://lucide.dev) (ISC licence) and [Font Awesome Free](https://fontawesome.com) brand icons (CC BY 4.0). They are bundled into the editor's icon picker at build time; chosen icons are saved as inline SVG.

## License

Featherlite is free software, licensed under the [GNU General Public License v2.0 or later](LICENSE).
