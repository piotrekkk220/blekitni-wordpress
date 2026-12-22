<?php
if (!defined('ABSPATH')) {
    exit();
} ?><div <?php echo get_block_wrapper_attributes(); ?>><?php echo ($attributes['kind'] ?? 'teams') ===
'trainers'
    ? wyswietl_liste_trenerow()
    : wyswietl_liste_druzyn(); ?></div>
