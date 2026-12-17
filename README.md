# Shaili WordPress Block Theme

[![Latest release](https://img.shields.io/github/v/release/wpgenius/meridian)](https://github.com/wpgenius/meridian/releases/latest)
[![CI](https://github.com/wpgenius/meridian/actions/workflows/ci.yml/badge.svg)](https://github.com/wpgenius/meridian/actions/workflows/ci.yml)
[![Release](https://github.com/wpgenius/meridian/actions/workflows/release.yml/badge.svg)](https://github.com/wpgenius/meridian/actions/workflows/release.yml)
[![License: GPL v2+](https://img.shields.io/badge/license-GPL--2.0--or--later-blue)](https://www.gnu.org/licenses/gpl-2.0.html)

A minimal personal brand block theme with the site header as a sidebar, for consultants, coaches, speakers and writers.

[![Live Preview](https://img.shields.io/badge/Live%20Preview-Try%20in%20Playground-3858e9?style=for-the-badge&logo=wordpress)](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/wpgenius/meridian/main/.github/blueprints/playground.json)

## Features

- **Sidebar as header**: a full-height sticky sidebar with your photo, name, tagline, an availability card, a call to action, an icon menu and contact links. The content scrolls beside it; the footer sits at the end.
- **Light and dark mode**: follows the visitor's system setting, with a sidebar toggle that remembers the choice (no flash on load).
- **Mobile**: a slim top bar with a menu button; your details move below the content.
- **Three-pane reader** for posts: sidebar, recent-post list with the current post highlighted, and the post. "Single post without post list" is the two-pane alternative.
- **Page patterns** offered when you create a page: Home, Work (outcomes), Speaking and Now.
- **Section patterns**: hero, services, toolkit tags, community highlights, testimonial, recent posts, next step, newsletter card, outcomes, talks, speaking topics, experience timeline, publications, page intro and an availability card.
- **Block styles**: Eyebrow, Pill and Badge (paragraph), Card and Rows (group), Dash (list), Dashed (separator), Boxed (social icons).
- **Menu icons** via CSS classes such as `shaili-icon-home` on a menu item, button or paragraph.
- **Templates**: Blog, Single Post, Page, Archive, Search, 404, plus *Page without title*, *Wide page* and *Single post without post list*.
- **Accessible**: core skip link, visible focus styles, AA-contrast colours in both modes, a real `<button>` for the colour toggle with `aria-pressed`.
- **Translation-ready**: all text lives in patterns; `.pot` file in `/languages`.

## Requirements

- WordPress 6.6 or higher
- PHP 7.4 or higher

## Installation

### From WordPress Admin

1. Go to **Appearance > Themes > Add New**
2. Search for **Shaili**
3. Click **Install** then **Activate**

### Manual / Development

**Option A — Clone directly into themes:**
```bash
git clone https://github.com/wpgenius/meridian.git wp-content/themes/shaili
```

**Option B — Docker (recommended for local dev):**
```bash
git clone https://github.com/wpgenius/meridian.git
cd meridian
cp .env.example .env   # local database settings; edit if needed
docker compose up -d
```
WordPress runs at `http://localhost:8080`. The repo root mounts live into the container as the theme — no restart needed when you edit theme files.

Activate the theme from **Appearance > Themes** in either case.

## How changes ship

```
issue  →  branch  →  pull request (Closes #N)  →  squash merge to main  →  automatic release  →  deploy (if enabled)
```

- **`main` is protected.** Changes go through pull requests, merged with squash. Repository admins can still bypass the rules.
- **Every PR closes an issue.** The *Linked issue* check fails a PR whose description has no `Closes #N`. One request with several changes = one issue per change, delivered in one PR.
- **CI** runs on every PR and must pass before merging: PHP 7.4–8.5 syntax, PHPCS (WordPress Coding Standards and PHPCompatibility), PHPStan and CSS lint.
- **Releases are automatic.** On each merge to `main`, the [Release workflow](.github/workflows/release.yml):
  1. releases only if the theme zip would change (everything [`.distignore`](.distignore) doesn't exclude, compared with the last release). Docs, CI and config changes don't release;
  2. bumps the version: patch by default, or minor/major with the `release:minor` / `release:major` label on the PR;
  3. writes the new version into `style.css` and a changelog entry into `readme.txt`, and commits that to `main`;
  4. tags the commit and publishes a GitHub release with `shaili.zip`. That zip is what you upload to WordPress.org.
- **Changelog lines are the closed issues' titles**, prefixed by their type label (`security`, `enhancement`, `bug`/`fix`, `maintenance`). `changelog:skip` hides a dev-only issue's line; `release:skip` on a PR holds a change back until the next release.
- **Deploys are off.** The [Deploy workflow](.github/workflows/deploy.yml) runs only while the repo variable `DEPLOY_ENABLED` is `true`, to the target in `DEPLOY_METHOD` (`ftps` or `ssh`; the `wporg` method is for plugins only).

## Fonts

Fonts are bundled in `assets/fonts/` and registered through `fontFace` entries in `theme.json`, so no requests go to third-party font servers (a WordPress.org requirement).

| Font | Weights | Use |
|------|---------|-----|
| [Fraunces](https://github.com/undercasetype/Fraunces) | Variable 100–900, optical size, regular + italic | Headings, site title, post titles, quotes |
| [Inter](https://github.com/rsms/inter) | Variable 100–900 | Body text, UI, navigation |

Both are SIL Open Font License 1.1; license texts sit next to the font files.

## Customization

All design tokens (colors, typography, spacing) are in `theme.json`. To customize:

1. Go to **Appearance > Editor**
2. Click the **Styles** icon (half-circle, top right)
3. Adjust colors, typography, and spacing globally

To edit the sidebar:

1. Go to **Appearance > Editor > Patterns > Template Parts > Sidebar (site header)**
2. Edit the availability card, button, contact links and social icons (photo, name and tagline come from the Site Logo, Site Title and Tagline settings)

Dark mode colours are in `assets/css/dark.css`; they override the `theme.json` palette when dark mode is active.

## File Structure

```
meridian/                 ← repo root = the theme "shaili" (https://github.com/wpgenius/meridian)
├── .docker/uploads.ini     # PHP upload config for Docker
├── .github/                # Workflows (CI, release, deploy, linked issue), scripts, issue forms, Playground blueprint
├── bin/setup-github.sh     # Applies the GitHub settings (labels, ruleset, deploy key)
├── assets/
│   ├── css/theme.css       # Layout shell, block styles and icons (front end + editor)
│   ├── css/dark.css        # Dark palette (front end only)
│   ├── css/editor.css      # Editor-only tweaks
│   ├── fonts/              # Bundled Fraunces + Inter (OFL)
│   └── js/theme.js         # Colour mode toggle
├── languages/shaili.pot  # Translation template (wp i18n make-pot)
├── parts/                  # sidebar (site header), footer, post-list (reader pane)
├── patterns/
│   ├── page-*.php          # Full pages: home, work, speaking, now
│   ├── *.php               # Section patterns (hero, services, outcomes, talks…)
│   └── hidden-*.php        # Translatable template content (sidebar, footer, loops…)
├── styles/                 # Style variations (none yet)
├── templates/              # index, single, single-wide, page, page-wide, page-landing,
│                           # archive, search, 404
├── composer.json, package.json  # Dev tools: PHPCS, PHPStan, stylelint
├── functions.php
├── phpcs.xml.dist, phpstan.neon.dist
├── readme.txt              # WordPress.org readme
├── screenshot.png          # Theme preview (1200×900)
├── style.css               # Theme header
└── theme.json              # Design tokens and block styles
```

## WordPress.org Submission Checklist

- [x] GPLv2 or later license; all bundled assets GPL-compatible
- [x] `readme.txt` in WordPress.org format with Resources section
- [x] `theme.json` version 3 (requires WordPress 6.6)
- [x] Fonts bundled locally — no third-party requests
- [x] All user-facing strings translatable; template text lives in patterns
- [x] Unique `shaili_` prefix for PHP functions
- [x] No custom post types, blocks or shortcodes (icons and the colour toggle use classes on core blocks)
- [x] `screenshot.png` at 1200×900, created from the theme itself
- [x] All patterns, templates and parts pass block validation
- [x] Run the Theme Check plugin — resolve all errors/warnings
- [x] Test with the Theme Unit Test data
- [x] Confirm the name "Shaili" is free on WordPress.org (renamed from "Meridian", which collided with a theme from outside WordPress.org)
- [ ] Submit at https://wordpress.org/themes/upload/

## Changelog

See [CHANGELOG.md](CHANGELOG.md) for the full version history.

## License

Shaili is licensed under the [GNU General Public License v2 or later](https://www.gnu.org/licenses/gpl-2.0.html).

Fraunces and Inter fonts: SIL Open Font License 1.1 — see `assets/fonts/`.
