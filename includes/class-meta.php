<?php

/**
 * Post meta registration.
 *
 * @package kd-tree-service-core
 */

if (! defined('ABSPATH')) {
    exit;
}

final class KDTS_Meta
{

    public function register(): void
    {
        add_action('init', array($this, 'register_location_meta'));
    }

    public function register_location_meta(): void
    {
        $common = array(
            'type'              => 'string',
            'single'            => true,
            'show_in_rest'      => true,
            'sanitize_callback' => 'sanitize_text_field',
            'auth_callback'     => static function (): bool {
                return current_user_can('edit_posts');
            },
        );

        register_post_meta(KDTS_CPT::CPT_LOCATION, 'kdts_phone', $common);
        register_post_meta(KDTS_CPT::CPT_LOCATION, 'kdts_email', $common);
        register_post_meta(KDTS_CPT::CPT_LOCATION, 'kdts_address', $common);

        // Example: coordinates for map (store as strings; validate later).
        register_post_meta(KDTS_CPT::CPT_LOCATION, 'kdts_lat', $common);
        register_post_meta(KDTS_CPT::CPT_LOCATION, 'kdts_lng', $common);
    }
}
