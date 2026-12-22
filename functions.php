<?php
if (!defined("ABSPATH")) {
    exit();
}

/** Jawne ładowanie modułów: zależności przed kodem, który z nich korzysta. */
require_once get_template_directory() . "/inc/theme/setup.php";
require_once get_template_directory() . "/inc/theme/assets.php";
require_once get_template_directory() . "/inc/theme/navigation.php";
require_once get_template_directory() . "/inc/theme/redirects.php";
require_once get_template_directory() . "/inc/theme/media.php";
require_once get_template_directory() . "/inc/theme/banner.php";
require_once get_template_directory() . "/inc/theme/privacy.php";
require_once get_template_directory() . "/inc/theme/headers.php";
require_once get_template_directory() . "/inc/content/fields.php";
require_once get_template_directory() . "/inc/content/trainers.php";
require_once get_template_directory() . "/inc/content/teams.php";
require_once get_template_directory() . "/inc/content/news.php";
require_once get_template_directory() . "/inc/content/team-schedule.php";
require_once get_template_directory() . "/inc/seo/metadata.php";
require_once get_template_directory() . "/inc/editor/blocks.php";
require_once get_template_directory() . "/inc/woocommerce/import.php";
require_once get_template_directory() . "/inc/woocommerce/storefront.php";
require_once get_template_directory() . "/inc/woocommerce/assets.php";
require_once get_template_directory() . "/inc/woocommerce/taxonomy.php";
require_once get_template_directory() . "/inc/woocommerce/catalogue.php";
require_once get_template_directory() . "/inc/editor/library.php";
