<?php

/**
 * Mega menu data provider (starter stub).
 *
 * @package kd-tree-service-core
 */

if (! defined('ABSPATH')) {
    exit;
}

final class KDTS_Mega_Menu
{

    public function register(): void
    {
        add_shortcode('kdts_locations_menu', array($this, 'render'));
    }

    public function render(): string
    {
        return '<nav class="kdts-locations-menu">Locations menu placeholder (State → Cities)</nav>';
    }
}
