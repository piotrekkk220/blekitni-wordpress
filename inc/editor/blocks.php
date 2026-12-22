<?php
if (!defined("ABSPATH")) {
    exit();
}
/**
 * Rejestruje własne bloki Gutenberga motywu.
 */
function blekitni_register_blocks()
{
    register_block_type(get_template_directory() . "/assets/blocks/hero");
    register_block_type(get_template_directory() . "/assets/blocks/sponsors");
    register_block_type(
        get_template_directory() . "/assets/blocks/projects-slider",
    );
    register_block_type(get_template_directory() . "/assets/blocks/news");
}
add_action("init", "blekitni_register_blocks");
/**
 * Dodaje domyślny hero do pustego edytora strony ustawionej jako główna.
 */
function blekitni_enqueue_default_hero_in_editor()
{
    $asset_path =
        get_template_directory() .
        "/assets/blocks/hero/build/default.asset.php";
    $script_path =
        get_template_directory() . "/assets/blocks/hero/build/default.js";
    if (!file_exists($asset_path) || !file_exists($script_path)) {
        return;
    }
    $asset = include $asset_path;
    wp_enqueue_script(
        "blekitni-default-hero",
        get_template_directory_uri() . "/assets/blocks/hero/build/default.js",
        $asset["dependencies"],
        $asset["version"],
        true,
    );
    wp_add_inline_script(
        "blekitni-default-hero",
        "window.blekitniHeroSettings = " .
            wp_json_encode([
                "frontPageId" => (int) get_option("page_on_front"),
                "themeUrl" => get_template_directory_uri(),
            ]) .
            ";",
        "before",
    );
}
add_action(
    "enqueue_block_editor_assets",
    "blekitni_enqueue_default_hero_in_editor",
);
