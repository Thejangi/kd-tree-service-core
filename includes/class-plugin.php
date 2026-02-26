<?php

/**
 * Main plugin class.
 *
 * @package kd-tree-service-core
 */

if (! defined('ABSPATH')) {
    exit;
}

final class KDTS_Core_Plugin
{

    public const VERSION = '0.1.0';

    public function init(): void
    {
        (new KDTS_CPT())->register();
        (new KDTS_Taxonomies())->register();
        (new KDTS_Meta())->register();
        (new KDTS_Rewrites())->register();
        (new KDTS_Template_Loader())->register();
        (new KDTS_Zip_Detector())->register();
        (new KDTS_Mega_Menu())->register();

        register_activation_hook(KDTS_PLUGIN_FILE(), array($this, 'activate'));
        register_deactivation_hook(KDTS_PLUGIN_FILE(), array($this, 'deactivate'));
    }

    public function activate(): void
    {
        (new KDTS_CPT())->register();
        (new KDTS_Taxonomies())->register();
        (new KDTS_Rewrites())->register();
        flush_rewrite_rules();
    }

    public function deactivate(): void
    {
        flush_rewrite_rules();
    }
}

/**
 * Helper: absolute plugin main file.
 */
function KDTS_PLUGIN_FILE(): string
{
    return WP_PLUGIN_DIR . '/kd-tree-service-core/kd-tree-service-core.php';
}
