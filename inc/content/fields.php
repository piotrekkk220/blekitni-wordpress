<?php
if (!defined("ABSPATH")) {
    exit();
}
/**
 * Zwraca wartość pola ACF bez przerywania działania strony, gdy ACF jest nieaktywne.
 */
function blekitni_get_custom_field($field_name, $post_id = false)
{
    if (!function_exists("get_field")) {
        return null;
    }
    return get_field($field_name, $post_id);
}
