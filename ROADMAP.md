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

**Theme block styles** (CSS per block, loaded only where that block is used)
- [x] Paragraph: lead, subtitle, small print, boxed drop cap (core already has a plain drop cap)
- [x] Heading: line before, line under
- [x] Group: callout, card
- [x] Quote: large
- [x] Button: outline (refined), underline, text with arrow. Size, radius and shadow use core controls
- [x] Separator: double, dashed, short accent
- [x] Details: accordion and card styles. One-open-at-a-time uses the block's own "Name" setting (no JS)
- [x] Image: zoom on hover, grayscale to colour, caption on image. Lightbox uses core "Expand on click"
- [x] Media & Text: overlapping card
- [x] Section colour styles for Group, Columns, Column and Cover: Dark, Soft, Primary (theme.json section styles)

**Plugin extensions** (settings stored in the block comment, applied at render time)
- [x] Every block: hide on mobile / tablet / desktop (with an editor hint), animate on scroll (fade, fade up/down/left/right, zoom in/out, longer distance, delay, duration)
- [x] Group and Cover: shape dividers top and bottom (wave, curve, curve inward, asymmetric curve, tilt, triangle, arrow, round split, torn edge; colour, height, flip), animated two-colour background
- [x] Cover: scroll parallax, vertical or horizontal, with CSS scroll-driven animation (no JavaScript)
- [x] Column: sticky with offset, whole-column link, order on mobile, background extended to the screen edge
- [x] Columns: reverse order when stacked on mobile
- [x] Page templates: post content is full-width aware, so full-width blocks reach the screen edge

**Already covered by WordPress core** (no extra code): section width (wide/full alignment), min-height, Group background image and gradient, Cover overlay and self-hosted background video, section colours for text/links/headings, anchors, shadows and radius, button spacing, spacer, social icon styles.

**Moved to later phases**
- YouTube/Vimeo background video → Phase 3, with the privacy-friendly Video block
- Video-play button style → Phase 3 (Video Popup)
- Header colour switching per section → Phase 6 (header)
- Per-device text alignment and spacing: fluid spacing presets cover most cases; revisit if needed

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
