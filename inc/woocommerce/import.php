<?php
if (!defined("ABSPATH")) {
    exit();
}

/**
 * Podczas importu WooCommerce zamienia nazwy obrazów z pliku CSV na adresy
 * plików dostarczonych razem z motywem. WooCommerce pobiera je następnie do
 * biblioteki mediów i przypisuje do importowanego produktu.
 */
function blekitni_use_local_store_images_during_import($data)
{
    $images_directory = get_template_directory() . "/store-import/images/";
    $images_url = get_template_directory_uri() . "/store-import/images/";

    $map_image = function ($image) use ($images_directory, $images_url) {
        // Tylko nazwy plików z CSV są mapowane; pozostałe importy pozostają bez zmian.
        if (false !== strpos($image, "://")) {
            return $image;
        }

        $filename = sanitize_file_name(wp_basename($image));
        if ("" === $filename || !file_exists($images_directory . $filename)) {
            return $image;
        }

        return $images_url . rawurlencode($filename);
    };

    if (!empty($data["raw_image_id"])) {
        $data["raw_image_id"] = $map_image($data["raw_image_id"]);
    }

    if (!empty($data["raw_gallery_image_ids"]) && is_array($data["raw_gallery_image_ids"])) {
        $data["raw_gallery_image_ids"] = array_map($map_image, $data["raw_gallery_image_ids"]);
    }

    return $data;
}
add_filter("woocommerce_product_importer_parsed_data", "blekitni_use_local_store_images_during_import");
