# Błękitni Wejherowo

A football academy theme that brings training times, staff and club news together on the team page and connects the site to a WooCommerce shop.

## Live demo

[Open the public demo](https://blekitniwejherowo.zevoristudio.pl/) · [Screenshots](#screenshots)

## Project preview

[Desktop](docs/desktop.jpg) · [Mobile](docs/mobile.jpg) · [Team page](docs/team.jpg) · [Block editor](docs/editor.jpg)

This repository contains an independent WordPress implementation. The screenshots show a populated installation.

## Technologies

WordPress · PHP · ACF · Gutenberg · WooCommerce · JavaScript · SCSS

## Features

- Team pages with coach assignments and a training schedule
- News, reusable section patterns and four dynamic blocks
- Product filters and pagination that retain the selected criteria
- Responsive layouts for families checking sessions on their phones

## Technical challenge

A coach can work with several groups. Editors assign staff on the team only. The [coach directory](inc/content/trainers.php) builds a reverse lookup from those assignments. The [schedule editor](inc/content/team-schedule.php) saves one session per line and checks the nonce, permissions and autosave state.

## Screenshots

| Desktop | Mobile |
| --- | --- |
| ![Błękitni Wejherowo desktop](docs/desktop.jpg) | <img src="docs/mobile.jpg" width="220" alt="Błękitni Wejherowo mobile"> |

[Team page header](docs/team.jpg) · [Gutenberg block editor](docs/editor.jpg) · [Editor guide in Polish](docs/EDYCJA.md)

### WordPress admin walkthrough

1. **Teams** — create a team, enter its age group and choose a featured image.
2. **Training** — enter one session per line in *Harmonogram treningów* and update the team.
3. **Coaches** — choose the coach in the team relationship field and check the reverse listing.
4. **News** — create a post with a featured image and check the news block.
5. **Products** — set a WooCommerce price, category and stock status, then check the shop filters.

## Technical SEO

Each team and product has a description based on its name. The theme generates Open Graph tags, canonical URLs and structured data for the academy and its archives. The WordPress sitemap excludes cart, checkout and account pages.

[Inspect the metadata hooks](inc/seo/metadata.php) · Check `/wp-sitemap.xml` and a team profile.

## Performance

[Demo homepage](https://blekitniwejherowo.zevoristudio.pl/) · 27 December 2026

### Google PageSpeed Insights

| Report | Performance | Accessibility | Best practices | SEO |
| --- | ---: | ---: | ---: | ---: |
| [Mobile](https://pagespeed.web.dev/analysis/https-blekitniwejherowo-zevoristudio-pl/hie29lgv0zb6bxcd8bwoci?form_factor=mobile) | 99 | 100 | 100 | 100 |
| [Desktop](https://pagespeed.web.dev/analysis/https-blekitniwejherowo-zevoristudio-pl/hie29lgv0zb6bxcd8bwoci?form_factor=desktop) | 100 | 100 | 100 | 100 |

### Lighthouse CLI 13.9.1

| Device | Performance | Accessibility | Best practices | SEO | LCP | CLS |
| --- | ---: | ---: | ---: | ---: | ---: | ---: |
| Mobile | 96 | 100 | 100 | 100 | 2.2 s | 0 |
| Desktop | 94 | 100 | 100 | 100 | 0.4 s | 0.021 |

Each tool measured the public homepage separately, one site at a time. These lab scores can vary with the test environment and network conditions.

## Installation

Start with a local WordPress installation. Place the theme files under `wp-content/themes` and activate the theme after setup. Use the folder `blekitni-premium`. Install Custom Post Type UI, Advanced Custom Fields and WooCommerce. Register `druzyny` and `trenerzy`, then add an ACF relationship field `trenerzy_druzyny` to teams returning coach posts. Add pages, menus and sample content. Compiled assets are included. For development run `npm ci`, `npm run build` and `npm run check` with PHP on PATH. The import test uses a text fixture to check file mapping. Live migrations and bulk imports are excluded.

The repository excludes the database, user uploads, credentials and site configuration. See [MEDIA.txt](MEDIA.txt) for media omitted from this source package. Supply licensed replacements at those paths to reproduce the populated demo.

Set a static homepage under **Settings → Reading** and insert the Błękitni hero block. An empty page also triggers the default hero.

## Manual check

Create two teams with one shared coach, edit one schedule and check both team pages and the coach directory.

## Author

[Piotr Okonek](https://github.com/piotrekkk220)
