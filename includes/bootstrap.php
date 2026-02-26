<?php

/**
 * Bootstrap.
 *
 * @package kd-tree-service-core
 */

if (! defined('ABSPATH')) {
    exit;
}

require_once __DIR__ . '/class-plugin.php';
require_once __DIR__ . '/class-cpt.php';
require_once __DIR__ . '/class-taxonomies.php';
require_once __DIR__ . '/class-meta.php';
require_once __DIR__ . '/class-rewrites.php';
require_once __DIR__ . '/class-template-loader.php';
require_once __DIR__ . '/class-zip-detector.php';
require_once __DIR__ . '/class-mega-menu.php';

add_action(
    'plugins_loaded',
    static function () {
        $plugin = new KDTS_Core_Plugin();
        $plugin->init();
    }
);
