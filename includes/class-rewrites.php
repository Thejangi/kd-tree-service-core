<?php

/**
 * Rewrites for virtual location-service pages.
 *
 * @package kd-tree-service-core
 */

if (! defined('ABSPATH')) {
    exit;
}

final class KDTS_Rewrites
{

    public const QV_LOCATION = 'kdts_location';
    public const QV_SERVICE  = 'kdts_service';

    public function register(): void
    {
        add_action('init', array($this, 'add_rewrite_rules'));
        add_filter('query_vars', array($this, 'register_query_vars'));
    }

    public function register_query_vars(array $vars): array
    {
        $vars[] = self::QV_LOCATION;
        $vars[] = self::QV_SERVICE;
        return $vars;
    }

    public function add_rewrite_rules(): void
    {
        // /{location-slug}/{service-slug}/
        add_rewrite_rule(
            '^([^/]+)/([^/]+)/?$',
            'index.php?' . self::QV_LOCATION . '=$matches[1]&' . self::QV_SERVICE . '=$matches[2]',
            'top'
        );
    }
}
