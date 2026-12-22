<?php
/** Isolated module contracts: no WordPress bootstrap and no database writes. */
define('ABSPATH', __DIR__ . '/');
$hooks = [];
function get_template_directory() {
    return dirname(__DIR__);
}
function get_template_directory_uri() {
    return 'https://example.test/theme';
}
function add_action($name, $callback, $priority = 10, $arguments = 1) {
    $GLOBALS['hooks'][] = [$name, $callback];
}
function add_filter($name, $callback, $priority = 10, $arguments = 1) {
    add_action($name, $callback);
}
function add_shortcode($name, $callback) {
    add_action($name, $callback);
}
function __return_false() {
    return false;
}
function __return_empty_array() {
    return [];
}
function wp_unslash($value) {
    return stripslashes($value);
}
function sanitize_key($value) {
    return preg_replace('/[^a-z0-9_\-]/', '', strtolower($value));
}
function sanitize_title($value) {
    return sanitize_key($value);
}
function sanitize_file_name($value) {
    return basename($value);
}
function wp_basename($value) {
    return basename($value);
}
function absint($value) {
    return abs((int) $value);
}
function term_exists($name, $taxonomy) {
    return ['term_id' => 12];
}
function get_terms($arguments) {
    return [];
}
class WP_Query {
    public array $arguments;
    public function __construct($arguments) {
        $this->arguments = $arguments;
    }
}
function check($condition, $message) {
    if (!$condition) {
        throw new RuntimeException($message);
    }
}
require get_template_directory() . '/functions.php';
foreach ($hooks as [$name, $callback]) {
    check(is_callable($callback), "Invalid hook: $name");
}
$_GET = [];
$context = blekitni_get_catalogue_context();
check($context['products']->arguments['posts_per_page'] === 12, 'Catalogue page size');
check($context['current_page'] === 1, 'Default pagination');
check(!isset($context['products']->arguments['tax_query']), 'No default tax filter');
$_GET = [
    'kategoria' => 'koszulki',
    'rodzaj' => 'meczowe',
    'sortowanie' => 'cena-malejaco',
    'cena_od' => '20',
    'cena_do' => '90',
    'strona' => '2',
];
$context = blekitni_get_catalogue_context();
$query = $context['products']->arguments;
check($query['paged'] === 2 && $query['order'] === 'DESC', 'Pagination and sorting');
check(count($query['tax_query']) === 2, 'Combined taxonomy filters');
check($query['meta_query'][0]['compare'] === 'BETWEEN', 'Price range');
check($context['pagination_args']['rodzaj'] === 'meczowe', 'Filters persist in pagination');
$_GET = ['rodzaj' => 'invalid', 'cena_od' => '-20'];
$context = blekitni_get_catalogue_context();
check($context['selected_use'] === '' && $context['min_price'] === 0, 'Invalid filters');
$data = blekitni_use_local_store_images_during_import([
    'raw_image_id' => 'fixture.txt',
    'raw_gallery_image_ids' => ['https://example.test/external.webp', 'missing.webp'],
]);
check(
    $data['raw_image_id'] === 'https://example.test/theme/store-import/images/fixture.txt',
    'Local import path',
);
check(
    $data['raw_gallery_image_ids'] === ['https://example.test/external.webp', 'missing.webp'],
    'External images unchanged',
);
echo 'OK: bootstrap, hook callbacks, catalogue filters, pagination, importer.' . PHP_EOL;
