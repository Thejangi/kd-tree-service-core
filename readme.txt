=== KD Tree Service Core ===
Contributors: Helani Thejangi
Tags: locations, routing, zip, mega menu, tree service
Requires at least: 6.4
Tested up to: 6.4
Requires PHP: 8.0
Stable tag: 0.1.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A core plugin for KD Tree Service that registers Locations content, supports the required URL routing, and provides utilities like ZIP detector and locations mega menu data.

== Description ==

KD Tree Service Core powers the KD Tree Service website functionality while keeping the Block Theme focused on presentation.

Main features:
* Registers content model:
  * CPT: service-location
  * CPT: service (recommended)
  * Taxonomy: state (for service-location)
* Registers custom fields as post meta (phone, email, address, hours, lat/lng, etc.)
* Provides a safe routing system for virtual pages:
  * Location CPT single: /service-location/{location-slug}/
  * Location-service virtual pages: /{location-slug}/{service-slug}/
* Template loader to render virtual routes using plugin templates
* ZIP code detector support for header + footer UI
* Locations mega menu data provider (State -> Cities)
* Performance-first approach (no sessions, minimal JS, conditional asset loading)

== Installation ==

1. Upload the plugin folder to:
   wp-content/plugins/kd-tree-service-core/
2. Activate the plugin through the 'Plugins' menu in WordPress.
3. Go to Settings -> Permalinks and click "Save Changes" to flush rewrite rules.

== Frequently Asked Questions ==

= Does this plugin require ACF? =
No. This plugin uses native WordPress post meta (register_post_meta) and custom editor panels (Gutenberg) instead of ACF.

= What URL structure does this plugin support? =
* Location page: /service-location/{location-slug}/
* Location-service virtual page: /{location-slug}/{service-slug}/

= Why is there a separate plugin instead of putting everything in the theme? =
This keeps functionality portable and follows best practice: theme = presentation, plugin = functionality.

= Does this plugin add heavy scripts? =
No. Scripts and styles should load only where needed. Map-related assets should load only on pages that use the map UI.

== Screenshots ==

1. Location editor meta panel (phone, address, coordinates, etc.)
2. Locations hub: Map View + State View (UI from theme)
3. Header mega menu: State -> Cities

== Changelog ==

= 0.1.0 =
* Initial release:
  * CPT + taxonomy registration
  * Post meta registration (no ACF)
  * Rewrite rules + template loader for /{location}/{service}/
  * ZIP detector foundation
  * Mega menu data provider foundation

== Upgrade Notice ==

= 0.1.0 =
Initial release.

== License ==

This plugin is licensed under the GPLv2 or later.