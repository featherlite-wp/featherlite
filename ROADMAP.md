# Featherlite roadmap

Featherlite is two pieces that live in this repo:

| Folder | Installs as | What it holds |
|---|---|---|
| `theme/` | `wp-content/themes/featherlite` | Block theme: `theme.json`, templates, template parts, patterns, block styles for core blocks |
| `plugin/` | `wp-content/plugins/featherlite-blocks` | **Featherlite Blocks**: custom blocks, block extensions, custom post types |

**Ground rules for every phase**

- Each block registers its own `style`, `viewScript` / `viewScriptModule` in `block.json`, so it loads only on pages that use it.
- Styles for core blocks live in `theme/assets/css/blocks/` and are registered with `wp_enqueue_block_style()`: same rule, loaded only when that core block is on the page.
- No jQuery and no icon fonts on the front end. Icons are inline SVG.
- Progressive enhancement: content is readable with JavaScript off.
- Respect `prefers-reduced-motion` in every animation.

## Phase 1: Foundation

- [x] Repo, licence, Docker dev environment (WordPress, database, WP-CLI, Node build)
- [x] Theme skeleton: `theme.json` (palette, fluid type, spacing, shadows, layout widths, button presets), base templates and header/footer parts
- [x] Page templates: blank, footer only, full width
- [x] Per-block asset loading for core block styles
- [x] Plugin skeleton with `@wordpress/scripts` build
- [x] First block, **Counter**, proving per-page loading of CSS and a JS module (411 B CSS + 989 B JS, only on pages that use it)
- [x] Emoji script and styles removed
- [ ] Translation-ready (`.pot`), RTL check

## Notes from Phase 1

- Core's Navigation block loads the Interactivity API and its own view script on every page (for the mobile overlay). Phase 6 decides whether to keep it or replace it with a lighter menu block.
- The 404 template's "Back to home" button links to `/`. Move it to a PHP pattern using `home_url()` so sub-directory installs work.

## Phase 2: Core block styles and extensions

- Block styles: callout, dropcap, quote, text styles (leader, subtitle, small, link-text), button styles (outline, line, text, video-play, sizes), divider styles, accordion styles, social icons, image hover/overlay, media & text variants
- Extensions on every block: responsive visibility, entrance animations
- Section extensions (Group/Cover/Columns): height, backgrounds (gradient, image, overlay, video), animated colour, parallax and fixed backgrounds, shape separators, section colour scheme, header skin per section, anchor IDs
- Column extensions: content position, equal height, expand background, column link, sticky column, per-breakpoint spacing, alignment and order

## Phase 3: Content blocks

Heading/Title, Slogan, Animated Text, Typed Text, Icon, Icon Box, Fancy Box, ~~Counter~~ (done), Progress Bar, Countdown, Pricing Table, Team Member, Video (privacy facade), Video Popup, Media Box, Split Content, Map (OpenStreetMap), Tabs, Modal/Popup, Menu, Social Share, Contact Form 7 styling, `[year]` / `[email]` / `[tel]` helpers, consent-aware embeds

## Phase 4: Media, sliders and lightbox

Shared slider engine and lightbox (both loaded only when used), masonry, Image Gallery, Image Carousel, Image Slider, Slider with Content, Flexible Carousel

## Phase 5: Content types and query blocks

Portfolio and Testimonial post types, Posts Grid (load more, filter), Posts Carousel, List Title, Portfolio Grid, Portfolio Carousel, Testimonials, Testimonial Carousel, blog and portfolio archive/single templates, related posts, post navigation, author box

## Phase 6: Header and navigation

Header layout patterns (default, split, logo on top, side, off-canvas), sticky header (simple, shrink, show on scroll up), transparent header with light/dark logos, mega menu, menu hover styles, off-canvas/mobile menu, header elements (search modal, socials, button, text), top bar, Safe Button panel, anchor menu and one-page dot navigation, breadcrumbs, back to top

## Phase 7: Page-level and site tools

Page title/hero area and hero patterns, per-page header and footer controls, layout modes (boxed, framed), sidebars, footer patterns, bottom bar area, search modal and search template, 404, coming soon / maintenance mode, code injection, image sizes, login branding, starter pattern library

## Phase 8: Release

GitHub release builds with auto-updates for client sites, WordPress.org packaging (theme and plugin submitted separately), Theme Check / Plugin Check passes

## Not planned (for now)

WooCommerce support (future), Revolution Slider, Elementor/WPBakery support, page transitions and splash intro, cookie-consent system (use a dedicated plugin; our embeds respect it)
