<?php

/**
 * Virtual location-service template.
 *
 * @package kd-tree-service-core
 */

if (! defined('ABSPATH')) {
    exit;
}

$location_post = $GLOBALS['kdts_virtual_location_post'] ?? null;
$service_slug  = $GLOBALS['kdts_virtual_service_slug'] ?? '';

if (! ($location_post instanceof WP_Post)) {
    status_header(404);
    nocache_headers();
    include get_404_template();
    exit;
}

get_header();
?>
<main class="kdts-virtual">
    <div class="wp-block-group" style="padding:24px;">
        <h1><?php echo esc_html(get_the_title($location_post)); ?> — <?php echo esc_html(ucwords(str_replace('-', ' ', $service_slug))); ?></h1>
        <p>This is a virtual service page route: <code><?php echo esc_html('/' . $location_post->post_name . '/' . $service_slug . '/'); ?></code></p>

        <hr />

        <h2>Location Details</h2>
        <ul>
            <li><strong>Phone:</strong> <?php echo esc_html(get_post_meta($location_post->ID, 'kdts_phone', true)); ?></li>
            <li><strong>Email:</strong> <?php echo esc_html(get_post_meta($location_post->ID, 'kdts_email', true)); ?></li>
            <li><strong>Address:</strong> <?php echo esc_html(get_post_meta($location_post->ID, 'kdts_address', true)); ?></li>
        </ul>
    </div>
</main>
<?php
get_footer();
