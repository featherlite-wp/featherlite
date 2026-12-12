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
- [x] Translation-ready (`.pot`), RTL check (done in Phase 8)

## Notes from Phase 1

- Core's Navigation block loads the Interactivity API and its own view script on every page (for the mobile overlay). Decided in Phase 6: keep it and extend it.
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
- Header colour switching per section → Phase 7 (page-level header controls)
- Per-device text alignment and spacing: fluid spacing presets cover most cases; revisit if needed

## Phase 3: Content blocks

**New blocks** (each loads its own CSS/JS only where used)
- [x] Icon: 2,506 Lucide icons + 609 brand icons, or custom SVG; shape, hover, link. Icons are saved as inline SVG, so no icon font loads
- [x] Icon Box: icon above/beside the text, icon colours and shape, whole-box link, hover effects
- [x] Typed Text: types through a list of words; full sentence for screen readers
- [x] Progress Bar: fills in view; striped/rounded; ARIA progressbar
- [x] Countdown: site time zone, live, message when finished
- [x] Tabs: keyboard support, hash links, find-in-page opens hidden tabs, nesting, three styles, vertical layout
- [x] Modal: native `<dialog>`; opens from its button, any link to its anchor, or automatically (optionally once per visitor)
- [x] Video (privacy-friendly): YouTube no-cookie / Vimeo dnt / file; nothing loads before play; in page or popup (covers Video Popup)
- [x] Map: OpenStreetMap or Google, no API key, editor address search, grayscale, click-to-load consent
- [x] Social Share: plain links for 9 networks + email, copy link and the device share menu
- [x] (Counter was done in Phase 1)

**Options added to existing blocks**
- [x] Animation: "Reveal word by word" for headings and paragraphs (covers Animated Text)
- [x] Cover/Group: YouTube, Vimeo or file background video (loads after the page; off on phones by default; never with reduced motion)
- [x] List styles: check marks, arrows, no bullets

**Patterns** (core blocks + theme styles, so they cost nothing extra)
- [x] Section title (covers Heading/Title), Slogan with buttons, Pricing table, Team members, Fancy boxes, Media boxes, Split content
- [x] Plugin patterns: Feature grid with icon boxes, Statistics row

**Integrations**
- [x] Contact Form 7: its CSS/JS load only on pages with a form; Featherlite form styling
- [x] `[year]`, `[email]` (spam-protected), `[tel]` shortcodes, also in template parts such as the footer

**Fixes found along the way**
- [x] Parent `style.css` now loads correctly when a child theme is active
- [x] Authors (without full HTML rights) can save icons: safe SVG drawing tags are allowed in post content

**Covered by core instead**: Menu element (core Navigation block, vertical layout).

**Notes**
- Video thumbnails: without a custom cover image, YouTube's thumbnail loads from YouTube's image server (setting per block)
- Background videos contact YouTube/Vimeo when they load; a consent integration can come with Phase 7 (cookie notice)

## Phase 4: Media, sliders and lightbox

**Shared engines** (no libraries; each loads only on pages that use it)
- [x] Slider engine (about 3 KB of JS gzipped): native CSS scroll-snap, so slides swipe even before JavaScript loads. Slides per view per device, arrows (inside or outside), dots, loop, slide or fade, autoplay that pauses on hover/focus/hidden tab, has a pause button and stays off with reduced motion. Keyboard arrows, ARIA carousel roles, right-to-left support
- [x] Lightbox (about 2 KB of JS gzipped): native `<dialog>`, previous/next, keyboard, swipe, caption, counter, preloads neighbours; uses the largest image from `srcset`

**Gallery options** (core Gallery block; saved content stays plain core markup)
- [x] Layouts: grid with columns per device, masonry (CSS columns), carousel, slider (covers Image Gallery, Image Carousel, Image Slider)
- [x] Image shape for carousels and sliders, hover effects (zoom, grayscale to colour, lift, captions on hover), lightbox. Images linked to another page keep their link

**New block**
- [x] Carousel (covers Flexible Carousel): every slide can hold any blocks; testimonials, logos, cards

**Options added to existing blocks**
- [x] Query Loop: "Show the posts as a carousel" (covers Slider with Content, and Posts / Portfolio / Testimonial carousels once those content types exist in Phase 5)

**Notes**
- The editor shows carousels and sliders as a grid or scrollable row; the moving slider appears on the site
- Core Image "Expand on click" still works for single images; the Gallery lightbox adds browsing between images

## Phase 5: Content types and query blocks

**Content types** (in the plugin, so content stays if the theme changes)
- [x] Portfolio: Category and Field taxonomies; client, date and link in a "Project details" sidebar panel; custom order; addresses can be changed under Settings > Permalinks
- [x] Testimonials: name, quote, photo, role, company, star rating, categories, custom order; not public pages (shown through blocks); photo and rating columns in the admin list

**Query Loop add-ons** (Posts Grid, Portfolio Grid, Blog; core Query Loop with extra settings)
- [x] Card styles: card with border, text over image, text over image on hover, list with image beside text. Whole card links to the post
- [x] Hover effects (zoom, grayscale to colour, lift), columns per device, masonry
- [x] Category filter (buttons, pills or underline): plain links that work without JavaScript; with it, results change in place and are announced to screen readers
- [x] Load more button or infinite scroll: built on the Pagination block, which stays as the no-JavaScript fallback; focus moves to the first new post
- [x] Related posts: items sharing a category with the post being viewed
- [x] Carousels (Posts / Portfolio / Testimonial) use the Phase 4 slider engine

**New blocks**
- [x] Testimonials: grid, masonry or carousel; 5 designs (card, large quote mark, speech bubble, centred, minimal); photo, role and star rating optional
- [x] List Title: large post or project titles; hovering shows the image following the cursor or beside the list; hidden on touch screens
- [x] Project Details: client, date, link, categories and fields; empty details are left out

**Templates**
- [x] Blog home and archives: card grid, 3/2/1 columns; archive descriptions
- [x] Single post: sharing, author box, previous/next with labels, related posts
- [x] Single project (from the plugin, any block theme can override it): details and sharing in a sticky sidebar, previous/next, "All projects" link, related projects
- [x] Portfolio archive, category and field pages: category pills and a project grid, 12 per page

**Theme styles**: Categories "Pills", Post Author "Author box", clearer previous/next links.

**Patterns**: Posts grid with filter and load more, Posts list, Posts masonry with infinite scroll, Posts carousel, Portfolio grid with filter, Portfolio masonry, Portfolio carousel, Testimonials grid, Testimonial carousel, Project list with hover images.

**Notes**
- The filter is for custom queries; archive templates (which follow the page) use category links instead
- Masonry reads top to bottom in each column
- Strings inside theme HTML templates ("Blog", "Related posts") moved into patterns in Phase 8, so they are translatable

## Phase 6: Header and navigation

**Header layouts** (template parts, chosen per template or swapped in the Site Editor)
- [x] Default, split (menu either side of the logo), logo on top, top bar + header, off-canvas (menu button only), side header (fixed left column on desktop, normal header on tablet and mobile)
- [x] Header elements use core blocks: Site Logo, Navigation, Social Icons, Buttons, Paragraph; the top bar hides on mobile with the visibility extension

**Header behaviour** (Group block with the "header" tag › Header behaviour panel)
- [x] Sticky: simple, shrink on scroll, hide on scroll down / show on scroll up. Gets a background and shadow once scrolled; in-page links stop below it
- [x] Transparent header over the first section: "Transparent header" page template; light or dark text; white logo filter or a separate light logo
- [x] CSS and JS load only when a header uses them

**Navigation** (core Navigation block, extended)
- [x] Menu hover styles: underline, strike-through, pill. Sub-menus get a card look and a short fade/slide
- [x] Mobile menu as a side panel (right or left, width) or a drop-down from the top, with a backdrop
- [x] Mega Menu block inside Navigation: its panel is a synced pattern (edit it like any content); site, full or custom width; opens on hover or click; Escape and focus handling; becomes an accordion in the mobile menu. Starter pattern "Mega menu: link columns"

**Header tools**
- [x] Search Popup block: icon button that opens a full-screen search (native dialog), optionally limited to one post type
- [x] Safe Button: Modal block can open as a side panel (left or right) from a floating corner button with an icon
- [x] Back to Top block: appears after scrolling, circle or square, respects reduced motion; in the footer by default

**In-page navigation**
- [x] Section Navigation block: sticky bar of links or side dots for one-page sites. Builds itself from the page's sections with an anchor (or links chosen by hand); highlights the section in view
- [x] Breadcrumbs: core block, styled, added to single, archive and project templates. Adds BreadcrumbList structured data unless Yoast, Rank Math or AIOSEO is active

**Decisions**
- Keep core Navigation (its overlay, accessibility and Site Editor support are worth the Interactivity API script) and extend it instead of shipping a separate menu block.
- Header colour switching per section (header changes colour over dark sections): moved to Phase 7 with the page-level header controls.

## Phase 7: Page-level and site tools

**Page settings** (editor sidebar panel on every page, post and project; stored in one meta field)
- [x] Header: pick another header layout or none, show it over the first section with light or dark text, use a different menu, hide the top bar
- [x] Title: default, coloured band, featured-image hero (with breadcrumbs and a scroll-down arrow), or hidden. Hide breadcrumbs
- [x] Footer: pick another footer or none; bottom bar (a synced pattern above the footer) per page or site-wide
- [x] Layout mode and text width (narrow for reading, wide) per page; sidebar content per page
- [x] Header colour switching per section: Group and Cover › "Header over this section" makes a sticky header transparent with light or dark text while that section is under it
- [x] Logo options: logo once scrolled, logo on phones, custom logo link (plus the light logo from Phase 6)

**Templates and parts**
- [x] Title area parts: default, coloured band, featured image
- [x] Sidebar: page templates with the sidebar on the right or left, post template with a sidebar; sticky sidebar that stays below a sticky header; width and gap in theme.json (`custom.sidebar`); custom sidebars are template parts named "Sidebar …"
- [x] Footer parts: columns on dark, centred; "Reveal footer" group style
- [x] 404 built from a pattern (big number, search, home link that works in sub-folder installs)
- [x] Search results as a card grid with a styled "nothing found" message

**Settings › Featherlite**
- [x] Layout mode: stretched, boxed (width), framed (colour)
- [x] Coming soon / maintenance mode: pick a page (shown without header and footer) or a built-in message; maintenance returns 503 with Retry-After; editors still see the site; admin bar reminder
- [x] Code before `</head>`, after `<body>` and before `</body>` (only for users who may add unfiltered HTML). Custom CSS uses core Additional CSS
- [x] Login page branding: site logo or icon, link to the site, theme colours

**Patterns** (starter library, now 36 Featherlite patterns)
- [x] Heroes: image with centred text, text beside an image, large statement, full-screen slider, video popup
- [x] Questions and answers, contact details, coming soon page
- [x] Sidebar and footer widgets: recent posts, categories, about, contact info, links, latest projects
- [x] Image sizes for grids: landscape, portrait, square, wide

**Fixed along the way**
- Closed mega menu panels took up space and could make pages scroll sideways (Phase 6)

## Phase 8: Release

**Updates and releases**
- [x] Updates from GitHub releases: the theme and plugin show new versions in Dashboard › Updates, with "View details" (release notes) and the auto-update toggle. One cached API call every six hours; off with the `featherlite_github_updates` filter
- [x] Release workflow: pushing a tag `vX.Y.Z` builds the blocks, checks every version matches the tag and publishes the zips
- [x] `bin/bump-version.sh` (sets all versions), `bin/package.sh` (builds the zips locally), CI that lints PHP on 7.4 and builds on every push

**WordPress.org**
- [x] Separate `-wporg` zips without the updater (WordPress.org does not allow self-updaters)
- [x] Plugin readme, theme readme with features and credits, 1200×900 theme screenshot
- [x] Theme Check: no errors or warnings
- [x] Plugin Check: no errors; block template variables prefixed, wrapper output escaped, Tested up to 7.2
- [x] First release, v0.1.0, published from the workflow (2026-12-12)
- [ ] Submit the theme and plugin (manual step on wordpress.org)

**Translation and RTL**
- [x] Strings in templates and parts moved into hidden patterns so they can be translated
- [x] `.pot` files for the theme (260 strings) and the plugin (790 strings); editor script translations
- [x] `wpml-config.xml`: portfolio and testimonial types, taxonomies and fields
- [x] RTL check: layouts mirror; list-title hover and widget list fixed

**Notes**
- Plugin Check still warns about `post__not_in` in the related-posts query; it is limited to a few IDs and is fine
- Outline buttons now turn light on dark Cover blocks, and content starts at the very top under a transparent header

## After 0.1.0

**Child theme starter** (`child/`)
- [x] Starter child theme: brand colours, body and heading fonts and content widths in `theme.json`; empty templates, parts and patterns folders that override the parent's files
- [x] Per-block CSS in the child (`assets/css/blocks/core-button.css`) loads only with that block, after the parent's; child `style.css` loads only when it has rules
- [x] `bin/new-child.sh "Client Name"` makes a renamed copy (name, slug, text domain, PHP prefix) and a zip
- [x] Starter included in releases as `featherlite-child.zip` (from the next release)

## Not planned (for now)

WooCommerce support (future), Revolution Slider, Elementor/WPBakery support, page transitions and splash intro, cookie-consent system (use a dedicated plugin; our embeds respect it)
