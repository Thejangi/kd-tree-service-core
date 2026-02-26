<?php

/**
 * Taxonomies.
 *
 * @package kd-tree-service-core
 */

if (! defined('ABSPATH')) {
    exit;
}

final class KDTS_Taxonomies
{

    public const TAX_STATE = 'state';

    public function register(): void
    {
        add_action('init', array($this, 'register_state_taxonomy'));
    }

    public function register_state_taxonomy(): void
    {
        register_taxonomy(
            self::TAX_STATE,
            KDTS_CPT::CPT_LOCATION,
            array(
                'label'        => __('States', 'kd-tree-service-core'),
                'public'       => true,
                'show_in_rest' => true,
                'hierarchical' => false,
                'rewrite'      => array('slug' => 'state', 'with_front' => false),
            )
        );
    }
}
