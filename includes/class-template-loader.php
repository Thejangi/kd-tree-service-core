<?php

/**
 * Template loader.
 *
 * @package kd-tree-service-core
 */

if (! defined('ABSPATH')) {
    exit;
}

final class KDTS_Template_Loader
{

    public function register(): void
    {
        add_filter('template_include', array($this, 'maybe_load_virtual_template'), 99);
    }

    public function maybe_load_virtual_template(string $template): string
    {
        $location = get_query_var(KDTS_Rewrites::QV_LOCATION);
        $service  = get_query_var(KDTS_Rewrites::QV_SERVICE);

        if (empty($location) || empty($service)) {
            return $template;
        }

        // Find matching location CPT by slug.
        $location_post = get_page_by_path(sanitize_title($location), OBJECT, KDTS_CPT::CPT_LOCATION);
        if (! $location_post instanceof WP_Post) {
            return $template;
        }

        $virtual = plugin_dir_path(KDTS_PLUGIN_FILE()) . 'templates/virtual-location-service.php';
        if (file_exists($virtual)) {
            // Make variables available to template.
            $GLOBALS['kdts_virtual_location_post'] = $location_post;
            $GLOBALS['kdts_virtual_service_slug']  = sanitize_title($service);
            return $virtual;
        }

        return $template;
    }
}
