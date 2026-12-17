=== Shaili ===
Contributors: mkrndmane
Requires at least: 6.6
Tested up to: 7.2
Requires PHP: 7.4
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A minimal personal brand block theme with the site header as a sidebar.

== Description ==

Shaili is a block theme for personal brand websites: consultants, coaches, speakers, writers and independent professionals.

The site header is a full-height sticky sidebar on the left. It holds your photo, name and tagline, an availability card, a call-to-action button, an icon menu and your contact links. Your content scrolls beside it in a calm reading column, and the footer sits at the end. On phones the sidebar becomes a slim bar with a menu button, and your details move below the content.

Features:

* Light and dark mode. Dark mode follows the visitor's system setting, and a small toggle in the sidebar lets them switch and remembers the choice.
* A three-pane reader for blog posts: the sidebar, a list of recent posts with the current one highlighted, and the post.
* Ready-made pages you can pick when you create a page: Home, Work (case studies), Speaking and Now.
* Section patterns: hero, services, toolkit tags, community highlights, testimonial, recent posts, next step, newsletter card, outcomes, talks, speaking topics, experience timeline and publications.
* Block styles: Eyebrow and Pill and Badge for paragraphs, Card and Rows for groups, Dash for lists, Dashed for separators, Boxed for social icons.
* Menu icons: add a class such as shaili-icon-home to a menu item (see the FAQ).

Templates: Blog, Single Post (with post list), Page, Archive, Search and 404, plus "Page without title", "Wide page" and "Single post without post list".

Fonts (Fraunces and Inter) are bundled with the theme, so no requests are made to third-party font servers.

== Installation ==

1. In your admin panel, go to Appearance > Themes and click Add New Theme.
2. Search for Shaili, then click Install and Activate.
3. Go to Appearance > Editor to customize your site.

== Frequently Asked Questions ==

= Does this theme require any plugins? =

No. Shaili works with WordPress core blocks and the Site Editor only.

= How do I build the home page? =

Go to Pages > Add New. In the pattern picker choose "Home page" (or insert it from the "Shaili: Pages" category). In the page settings pick the "Page without title" template, publish, then set the page as your homepage under Settings > Reading. The Work, Speaking and Now pages work the same way.

= How do I edit the sidebar? =

Go to Appearance > Editor > Patterns > Template Parts > Sidebar (site header). Your photo, name and tagline come from the Site Logo, Site Title and Tagline settings. The availability card, button, contact links and social icons can be edited directly. To remove the colour mode toggle, delete its button.

= How do I add icons to menu items? =

Select a menu item in the Navigation block, open Advanced and add one of these classes: shaili-icon-home, shaili-icon-work, shaili-icon-speaking, shaili-icon-writing, shaili-icon-now, shaili-icon-about, shaili-icon-mail, shaili-icon-globe, shaili-icon-location, shaili-icon-calendar, shaili-icon-chat, shaili-icon-arrow or shaili-icon-external. The same classes work on Buttons and Paragraphs.

Menu links to X (Twitter), Facebook, Instagram, LinkedIn, GitHub, YouTube, Bluesky, Mastodon (mastodon.social), Threads, TikTok, Dribbble, Behance, Medium and WordPress.org show that site's icon automatically. Their classes (for example shaili-icon-github) work on Buttons and Paragraphs too.

= Which menu does the sidebar show? =

A menu you create in Appearance > Editor > Navigation. If you have none yet, the sidebar uses the classic menu assigned to the "Sidebar menu" location under Appearance > Menus, and otherwise lists your pages.

= Does this theme collect any data? =

No. The theme makes no requests to other sites and sets no cookies. When a visitor uses the colour mode toggle, their choice (light or dark) is saved in their own browser's local storage so the next page uses it; it is never sent to the server.

= Where do the pattern buttons link? =

So that every link works on a new site, the "Book a discovery call" and "Subscribe" buttons open an email to hello@example.com, "See recent work" goes to /work/ (the address of a page built with the "Work page" pattern) and "All posts" goes to your posts page. Replace hello@example.com with your own address, or point the buttons at your booking or signup page, in the Site Editor or the block editor.

= How do I add a newsletter form? =

Insert the "Newsletter card" pattern and replace its button with the form block from your newsletter plugin. The card styles the email field and button to match.

= How do I change the colors and fonts? =

Go to Appearance > Editor > Styles. Dark mode uses its own palette; it is in assets/css/dark.css.

== Changelog ==

= 1.2.3 - 2026-12-17 =

* Fix: Rename the theme to Shaili (name collision on WordPress.org)
* Fix: Sidebar website link points to example.com

= 1.2.2 - 2026-12-15 =

* Fix: Placeholder # links in patterns

= 1.2.1 - 2026-12-15 =

* Fix: Show comments on pages
* Fix: Reader list titles break the heading order
* Fix: Muted text colour fails contrast on the sidebar
* Fix: Mirror quotes, menu and post links in right-to-left languages
* Fix: Give the sidebar menu an accessible name
* Fix: Colour toggle announces a contradictory state
* Fix: Colour toggle shows the moon icon in system dark mode
* Maintenance: Tested up to WordPress 7.2
* Credit the social icon shapes in readme.txt
* FAQ: sidebar menu, social icons and stored data

= 1.2.0 - 2026-12-15 =

* Enhancement: Show icons for social links in the menu
* Fix: Tablet top bar breaks when the menu has several links
* Fix: Sidebar menu picks a random classic menu instead of the site's pages

= 1.1.1 - 2026-12-15 =

* Fix: Style classic content: image alignment, captions, shortcode galleries, preformatted text and embeds
* Fix: Wrap long words in previous/next post links
* Fix: Post lists overflow when a post has many categories
* Fix: Posts without a title cannot be opened from post lists
* Fix: Show page links for posts split with page breaks

= 1.1.0 - 2026-12-14 =

* Enhancement: Adopt the new design system: warm palette, Fraunces + Inter, buttons and tags
* Enhancement: Sidebar as header: full-height sticky left sidebar with a scrolling content column
* Enhancement: Sidebar content: profile, availability card, CTA, icon navigation, contacts, social, newsletter
* Enhancement: Dark mode that follows the OS, with a visitor toggle
* Enhancement: Mobile: compact top bar with a menu button
* Enhancement: Home page patterns in the new style
* Enhancement: Page patterns: Work / Outcomes, Speaking, Now
* Enhancement: Newsletter sign-up card pattern
* Enhancement: Writing: blog index and archives as a clean post list
* Enhancement: Single post: 3-pane reader template, with a 2-pane alternative
* Enhancement: Minimal footer in the content column
* Enhancement: Refresh theme assets for submission: screenshot, readme, translations, Playground demo

= 1.0.0 - 2026-12-12 =
* Initial release.

== Copyright ==

Shaili WordPress Theme, (C) 2024-2026 mkrndmane
Shaili is distributed under the terms of the GNU GPL.

This program is free software: you can redistribute it and/or modify
it under the terms of the GNU General Public License as published by
the Free Software Foundation, either version 2 of the License, or
(at your option) any later version.

This program is distributed in the hope that it will be useful,
but WITHOUT ANY WARRANTY; without even the implied warranty of
MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
GNU General Public License for more details.

== Resources ==

Fraunces
* Copyright 2020 The Fraunces Project Authors (https://github.com/undercasetype/Fraunces)
* License: SIL Open Font License, Version 1.1
* License URI: https://openfontlicense.org
* Source: https://fontsource.org/fonts/fraunces

Inter
* Copyright 2016 The Inter Project Authors (https://github.com/rsms/inter)
* License: SIL Open Font License, Version 1.1
* License URI: https://openfontlicense.org
* Source: https://fontsource.org/fonts/inter

Icons (in assets/css/theme.css)
* Interface icons (home, work, mail, sun, moon and the other shaili-icon-* shapes): created for Shaili, (C) 2026 mkrndmane
* License: GPLv2 or later

Social icons (in assets/css/theme.css)
* The X, Facebook, Instagram, LinkedIn, GitHub, YouTube, Bluesky, Mastodon, Threads, TikTok, Dribbble, Behance, Medium and WordPress shapes are copied from the WordPress Social Icons block, (C) WordPress contributors
* License: GPLv2 or later
* Source: https://github.com/WordPress/gutenberg/tree/trunk/packages/block-library/src/social-link
* The brand names and logos are trademarks of their owners; they are used only to link to those services.

Screenshot
* Created for Shaili from the theme's own patterns and placeholder text, (C) 2026 mkrndmane
* License: GPLv2 or later
