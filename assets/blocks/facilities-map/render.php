<?php
if (!defined('ABSPATH')) {
    exit();
}
$locations = array_values(
    array_filter($attributes['locations'] ?? [], static function ($item) {
        return is_array($item) &&
            isset($item['lat'], $item['lng']) &&
            is_numeric($item['lat']) &&
            is_numeric($item['lng']) &&
            abs((float) $item['lat']) <= 90 &&
            abs((float) $item['lng']) <= 180;
    }),
);
if (!$locations) {
    return;
}
?>
<section <?php echo get_block_wrapper_attributes(['class' => 'facilities-layout']); ?>>
<div class="facilities-copy"><ol class="facilities-list">
<?php foreach ($locations as $item): ?><li><strong><?php echo esc_html(
    $item['name'] ?? '',
); ?></strong> - <a href="<?php echo esc_url(
    $item['googleMapsUrl'] ?? '',
); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html(
    $item['address'] ?? '',
); ?></a></li><?php endforeach; ?>
</ol></div><div class="facilities-map-card"><div class="facilities-map" data-facilities-map data-locations="<?php echo esc_attr(
    wp_json_encode($locations),
); ?>" role="region" aria-label="Mapa obiektów piłkarskich Akademii Błękitni"></div></div></section>
