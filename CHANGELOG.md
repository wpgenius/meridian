# Changelog

All notable changes to the Shaili WordPress block theme are documented here.

The format follows [Keep a Changelog](https://keepachangelog.com/en/1.1.0/).
Versions correspond to tags in this repository and to releases on WordPress.org.

---

## [Unreleased]

### Renamed to Shaili
- The theme is now called Shaili (slug `shaili`): WordPress.org reported that another theme called "Meridian" from outside the directory is active on 400+ sites. The text domain, translation file, function, class, handle and pattern prefixes all changed from meridian to shaili
- The GitHub repository moved to wpgenius/shaili, so the release zip is shaili.zip with a shaili/ folder (old URLs redirect)
- The sidebar website link shows the site's own address instead of example.com

### Pattern links
- Pattern buttons and links no longer point to "#": the call and subscribe buttons open an email, "See recent work" goes to /work/, "All posts" goes to the posts page, and the demo publication titles are plain text

### WordPress.org submission audit
- Pages show their comments and comment form when comments are open (all three page templates)
- Accessibility: reader-pane post titles are no longer headings, the sidebar menu has an accessible name, the colour toggle keeps one name and uses aria-pressed for its state, and the muted text colour meets WCAG AA contrast on every background
- Right-to-left languages: quotes, the sidebar sub-menu indent, the current menu item marker, the reader list label and the next-post link are mirrored
- The colour toggle shows the sun icon when the site follows a dark system setting
- readme.txt: tested up to WordPress 7.2, attribution for the social icon shapes, FAQ entries for the sidebar menu and the colour preference stored in the browser

### Menu fixes (#43–#45)
- Tablet: the top bar keeps the menu button, so a long menu no longer cuts off the site name or pushes the colour toggle down (#43)
- Menu links to social sites (X, Facebook, Instagram, LinkedIn, GitHub, YouTube, Bluesky and more) show that site's icon; a `shaili-icon-NAME` class adds the same icons anywhere (#44)
- New Sidebar menu location; with no menu assigned, the sidebar lists the site's pages instead of copying a random classic menu (#45)

### Theme Unit Test fixes (#37–#41)
- Classic content: aligned images float and centre, captions fit the column, shortcode galleries use their column count, preformatted text and embeds no longer widen the page (#37)
- Previous/next post links wrap long words (#38)
- Post lists: a long category list wraps instead of widening the page (#39)
- Post lists: the date links to the post, so posts without a title can still be opened (#40)
- Posts split with page breaks show page links below the content (#41)

### Redesign (#24–#35)
- New design system: warm paper palette, Fraunces + Inter (bundled), fluid type scale, 8px spacing scale (#24)
- Sidebar-as-header layout: full-height sticky sidebar, scrolling content, footer at the end (#25)
- Sidebar content: logo, name, tagline, availability card, call to action, icon menu, contact links and boxed social icons (#26)
- Light and dark mode: follows the system setting, with a toggle that remembers the visitor's choice (#27)
- Mobile: compact top bar with a menu button; details move below the content (#28)
- Home page pattern and its sections: hero, services, toolkit, highlights, testimonial, recent posts, next step (#29)
- Work, Speaking and Now page patterns with outcomes, talks, topics and now-list sections (#30)
- Newsletter card pattern that styles plugin forms to match (#31)
- Writing list: compact rows with date and category (#32)
- Three-pane reader for posts with the current post highlighted, plus a two-pane "Single post without post list" template (#33)
- Minimal footer (#34)
- New screenshot, readme, translation template and Playground demo (#35)
- Removed the old header part, No Sidebar and Full Width templates, DM Serif Display and the avatar placeholder

### WordPress.org readiness (#8)
- Fonts are now bundled in `assets/fonts/` instead of loading from `fonts.gstatic.com`; the old DM Serif Display URLs returned 404
- Patterns use file-header registration and translatable strings; demo content replaced with generic placeholders; hidden patterns hold template text
- Fixed font-size presets (`--3xl` → `--3-xl`), which left H1/H2/H3 and post titles unstyled
- Replaced `front-page.html` (blank when the homepage shows latest posts) with a selectable "Landing Page (no title)" template
- Blog index query now inherits the main query; removed hard-coded `theme` attributes, nested `<header>`/`<footer>` elements and static layout classes that broke block validation
- Merged `global.css` and `editor.css` into `assets/css/theme.css`, removed every `!important`, switched to logical properties for RTL
- Raised "Requires at least" to 6.6 (needed for `theme.json` v3), "Tested up to" 7.1; `left-sidebar` tag replaces `right-sidebar`; dropped `accessibility-ready`
- Added `screenshot.png` and an original avatar placeholder; text colors raised to AA contrast
- Removed unneeded theme supports, renamed the PHP prefix to `shaili_`, and regenerated `languages/shaili.pot`

### Added
- `templates/front-page.html` — dedicated static front page template using the 30/70 sidebar layout
- Blueprint demo content: auto-creates a Home page with all profile patterns and sets it as the static front page on WordPress Playground
- `setSiteOptions` step in Playground blueprint sets site title and tagline automatically

### Changed
- `parts/sidebar.html` — replaced static placeholder image and hardcoded "Your Name" / tagline text with `wp:site-logo`, `wp:site-title`, and `wp:site-tagline` blocks so the sidebar reflects real site settings
- Font loading modernized: removed PHP `wp_enqueue_style` Google Fonts call; fonts are now declared exclusively via `theme.json` `fontFace` entries (the WordPress 6.x block theme standard — no PHP required)

---

## [1.0.0] — 2024-11-01

### Added
- Initial release
- Two-column layout with sticky sidebar (profile photo, bio, social links, newsletter opt-in)
- Seven block patterns: Hero Bio, Expertise Grid, Experience Timeline, Talks & Speaking, Publications List, Volunteering, and Newsletter CTA
- Professional color system: primary blue, secondary teal, accent, success, warning, error ramps plus full neutral scale
- Fluid typography: Inter (400/500/600/700) and DM Serif Display (400/400i) via Google Fonts CDN
- Eight page templates: Index (blog feed), Single Post, Page, Archive, Search, 404, No Sidebar, Full Width
- Template parts: Header (sticky, with logo and navigation), Footer (three-column with social links and newsletter form), Sidebar
- `theme.json` version 3 with full design token system (colors, font families, font sizes, spacing, border, shadows)
- Accessibility: skip links, visible focus indicators, `screen-reader-text` utility, WCAG AA color contrast throughout
- RTL language support
- Translation-ready with `.pot` file in `/languages`
- WordPress Playground live preview via `.github/blueprints/playground.json`
- GitHub Actions release workflow — builds and publishes a clean theme zip on version tag push
- Docker Compose local development environment

[Unreleased]: https://github.com/wpgenius/shaili/compare/v1.0.0...HEAD
[1.0.0]: https://github.com/wpgenius/shaili/releases/tag/v1.0.0
