# Meridian WordPress Block Theme

[![Latest release](https://img.shields.io/github/v/release/wpgenius/meridian)](https://github.com/wpgenius/meridian/releases/latest)
[![CI](https://github.com/wpgenius/meridian/actions/workflows/ci.yml/badge.svg)](https://github.com/wpgenius/meridian/actions/workflows/ci.yml)
[![Release](https://github.com/wpgenius/meridian/actions/workflows/release.yml/badge.svg)](https://github.com/wpgenius/meridian/actions/workflows/release.yml)
[![License: GPL v2+](https://img.shields.io/badge/license-GPL--2.0--or--later-blue)](https://www.gnu.org/licenses/gpl-2.0.html)

A clean, professional personal brand block theme for thought leaders, coaches, and executives.

[![Live Preview](https://img.shields.io/badge/Live%20Preview-Try%20in%20Playground-3858e9?style=for-the-badge&logo=wordpress)](https://playground.wordpress.net/#%7B%22steps%22%3A%5B%7B%22step%22%3A%22installTheme%22%2C%22themeZipFile%22%3A%7B%22resource%22%3A%22url%22%2C%22url%22%3A%22https%3A%2F%2Fgithub.com%2Fwpgenius%2Fmeridian%2Freleases%2Flatest%2Fdownload%2Fmeridian.zip%22%7D%2C%22options%22%3A%7B%22activate%22%3Atrue%7D%7D%5D%7D)

## Features

- **Two-column layout** with a sticky profile sidebar (logo, site title, tagline, bio, social links)
- **7 block patterns** ready to use: Hero Bio, Expertise Grid, Experience Timeline, Talks & Speaking, Publications List, Volunteering, Work With Me CTA
- **Templates**: Blog, Single Post, Page, Archive, Search, 404 — plus Landing Page (no title), No Sidebar and Full Width page templates
- **Professional design system** — bundled Inter and DM Serif Display fonts, 8px spacing scale, full color ramps (primary, secondary, accent, success, warning, error + neutrals)
- **Full Site Editing** — works entirely in the WordPress Site Editor, no page builder required
- **Accessible** — core skip link, visible focus styles, AA-contrast text colors
- **Translation-ready** — includes `.pot` file in `/languages`

## Requirements

- WordPress 6.6 or higher
- PHP 7.4 or higher

## Installation

### From WordPress Admin

1. Go to **Appearance > Themes > Add New**
2. Search for **Meridian**
3. Click **Install** then **Activate**

### Manual / Development

**Option A — Clone directly into themes:**
```bash
git clone https://github.com/wpgenius/meridian.git wp-content/themes/meridian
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
  4. tags the commit and publishes a GitHub release with `meridian.zip`. That zip is what you upload to WordPress.org.
- **Changelog lines are the closed issues' titles**, prefixed by their type label (`security`, `enhancement`, `bug`/`fix`, `maintenance`). `changelog:skip` hides a dev-only issue's line; `release:skip` on a PR holds a change back until the next release.
- **Deploys are off.** The [Deploy workflow](.github/workflows/deploy.yml) runs only while the repo variable `DEPLOY_ENABLED` is `true`, to the target in `DEPLOY_METHOD` (`ftps` or `ssh`; the `wporg` method is for plugins only).

## Fonts

Fonts are bundled in `assets/fonts/` and registered through `fontFace` entries in `theme.json`, so no requests go to third-party font servers (a WordPress.org requirement).

| Font | Weights | Use |
|------|---------|-----|
| [Inter](https://github.com/rsms/inter) | Variable 100–900 | Body text, UI, navigation |
| [DM Serif Display](https://fonts.google.com/specimen/DM+Serif+Display) | 400, 400 italic | H1, H2 and post titles |

Both are SIL Open Font License 1.1; license texts sit next to the font files.

## Customization

All design tokens (colors, typography, spacing) are in `theme.json`. To customize:

1. Go to **Appearance > Editor**
2. Click the **Styles** icon (half-circle, top right)
3. Adjust colors, typography, and spacing globally

To edit the sidebar:

1. Go to **Appearance > Editor > Patterns > Template Parts > Sidebar**
2. Update your bio and social links (logo, title and tagline come from site settings)

## File Structure

```
meridian/                   ← repo root = the theme (https://github.com/wpgenius/meridian)
├── .docker/uploads.ini     # PHP upload config for Docker
├── .github/                # Workflows (CI, release, deploy, linked issue), scripts, issue forms, Playground blueprint
├── bin/setup-github.sh     # Applies the GitHub settings (labels, ruleset, deploy key)
├── assets/
│   ├── css/theme.css       # Styles theme.json can't express (front end + editor)
│   ├── fonts/              # Bundled Inter + DM Serif Display (OFL)
│   └── images/             # Avatar placeholder used in patterns
├── languages/meridian.pot  # Translation template (wp i18n make-pot)
├── parts/                  # header, footer, sidebar (footer/sidebar load hidden patterns)
├── patterns/
│   ├── hero-bio.php, expertise-grid.php, experience-timeline.php,
│   │   talks-grid.php, publications-list.php, volunteering.php,
│   │   call-to-action.php  # Inserter patterns
│   └── hidden-*.php        # Translatable template content (404, footer, loops…)
├── styles/                 # Style variations (none yet)
├── templates/              # index, single, page, archive, search, 404,
│                           # page-landing, no-sidebar, full-width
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
- [x] Unique `meridian_` prefix for PHP functions
- [x] No custom post types, blocks or shortcodes
- [x] `screenshot.png` at 1200×900, created from the theme itself
- [x] All patterns, templates and parts pass block validation
- [ ] Run the Theme Check plugin — resolve all errors/warnings
- [ ] Test with the Theme Unit Test data
- [ ] Confirm the name "Meridian" is free on WordPress.org
- [ ] Submit at https://wordpress.org/themes/upload/

## Changelog

See [CHANGELOG.md](CHANGELOG.md) for the full version history.

## License

Meridian is licensed under the [GNU General Public License v2 or later](https://www.gnu.org/licenses/gpl-2.0.html).

Inter and DM Serif Display fonts: SIL Open Font License 1.1 — see `assets/fonts/`.
