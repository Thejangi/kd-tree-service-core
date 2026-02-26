<?php

/**
 * CPT registration.
 *
 * @package kd-tree-service-core
 */

if (! defined('ABSPATH')) {
    exit;
}

final class KDTS_CPT
{

    public const CPT_LOCATION = 'service-location';

    public function register(): void
    {
        add_action('init', array($this, 'register_location_cpt'));
    }

    public function register_location_cpt(): void
    {
        $labels = array(
            'name'          => __('Service Locations', 'kd-tree-service-core'),
            'singular_name' => __('Service Location', 'kd-tree-service-core'),
        );

        register_post_type(
            self::CPT_LOCATION,
            array(
                'labels'             => $labels,
                'public'             => true,
                'has_archive'        => true,
                'show_in_rest'       => true,
                'menu_icon'          => 'dashicons-location',
                'supports'           => array('title', 'editor', 'excerpt', 'thumbnail'),
                'rewrite'            => array(
                    'slug'       => 'service-location',
                    'with_front' => false,
                ),
            )
        );
    }
}
