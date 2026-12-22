# Błękitni Wejherowo

A WordPress theme for a youth football academy. Parents can find a team, check when it trains and contact the coach. Editors can update training times from the team editor without changing a page template.

[Explore the demo](https://blekitniwejherowo.zevoristudio.pl/)

![Academy homepage with navigation, a team photo and training sign-up](docs/preview.jpg)

## How the site works

- **Team schedules.** The [schedule editor](inc/content/team-schedule.php) accepts one training session per line. Its save handler checks permissions and the nonce, skips autosaves and revisions, then sanitizes the schedule before storing it as post metadata.
- **Homepage.** The [block registry](inc/editor/blocks.php) connects four Gutenberg blocks to the theme. Editors can arrange a hero, sponsors, a project slider and news.
- **Club shop.** The [WooCommerce catalogue](inc/woocommerce/catalogue.php) combines category, intended use and price filters. Pagination preserves the active filters.
- **Frontend.** [JavaScript](src/js) and [SCSS](src/scss) are compiled with WordPress Scripts and Sass. The theme includes compiled assets so a reviewer can try it without a build.

## Run locally

1. Create a fresh WordPress site with PHP 8.2. Install WooCommerce, Advanced Custom Fields and Custom Post Type UI.
2. Clone this repository into the site's themes directory.

   ```sh
   git clone https://github.com/piotrekkk220/blekitni-wordpress.git wp-content/themes/blekitni-premium
   ```

3. Activate **Wejherowska Akademia Piłkarska - Błękitni Wejherowo** in Appearance → Themes. Configure the team and coach post types (`druzyny` and `trenerzy`) and their relationships using the [content modules](inc/content/) as a reference.
4. Create a team and enter a sample session under **Harmonogram treningów**. Save and reopen the editor to verify the schedule. Add sample products to try the shop filters.

The preview shows a populated site. A fresh install needs pages, menus, field groups, products and media. This portfolio copy excludes the live database, uploads, bulk product catalogue and site-specific migrations. One product image is included for the importer test.

## Build and check

Use Node.js 20.19+ and npm. Put PHP on your PATH or set `PHP_BINARY` to the PHP executable.

```sh
npm ci
npm run build
npm run check
```

The [check script](tools/check.mjs) lints PHP, parses JSON, checks built scripts and block references, then runs [module contracts](tests/contracts.php) without a database. The contracts cover filters, pagination, hook callbacks and local image imports.

## Credits

Portfolio project by **Piotr Okonek**, developed with AI assistance. [Image credits](assets/images/CREDITS.md) and [editor notes in Polish](docs/EDYCJA.md).
