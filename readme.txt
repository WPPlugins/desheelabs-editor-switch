=== DesheeLabs Editor Switch ===
Contributors: desheelabs
Tags: classic editor, block editor, gutenberg, woocommerce, performance
Requires at least: 5.0
Tested up to: 7.2
Requires PHP: 7.0
Stable tag: 1.3.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Switch between Classic and Block Editor with advanced control options.

== Description ==

DesheeLabs Editor Switch helps you control which editor is used in WordPress.

* Classic Editor preference with post type controls for public editor-enabled content types.
* Editor preferences for registered user roles, including custom roles.
* Per-post override (Inherit / Classic / Block).
* Optional temporary editor switching in the admin toolbar with nonce and permission checks.
* WooCommerce smart mode: prefer Classic for posts and the default editor for products when enabled along with Classic preference.
* Optional separate core block styles on classic themes where WordPress supports the feature.
* Responsive settings workspace with navigation, overview, rule simulator and JSON import, export and reset.
* Independent widgets editor preference and nonce-protected shortcuts in the posts list.

The plugin respects WordPress and other plugins' block editor compatibility restrictions. It does not turn unsupported content types into block-editable content.

== Installation ==

1. Upload the plugin ZIP via Plugins > Add New > Upload Plugin, or extract the folder into wp-content/plugins/.
2. Activate DesheeLabs Editor Switch.
3. Go to Settings > DesheeLabs Editor Switch.
4. Configure rules and save changes.

For upgrades, replace the existing plugin rather than deleting it. All existing option names and the per-post override meta key are retained.

== Frequently Asked Questions ==

= Which rule takes priority? =

Compatibility restrictions come first, followed by the temporary editor choice, per-post override, user role, WooCommerce smart mode and post type preferences. If more than one user role has a rule, the first explicit rule in the user's assigned role order wins.

= Does disabling temporary switching remove per-post overrides? =

No. It disables the toolbar-based temporary choice; saved per-post rules still apply.

= Does Block force an unsupported editor? =

No. Block means use the block editor when supported by WordPress and other plugins. WooCommerce's product editor depends on the installed WooCommerce version and configuration.

= Does the CSS optimization work with block themes? =

It is skipped on detected block themes. The option requests separate core assets on supported WordPress versions and no longer removes global styles, which may be required for dynamic blocks or widgets.

= What is included in a settings backup? =

The global plugin options for the current site. Individual post overrides and content are not included. Reset restores global defaults without deleting post overrides. Deleting the plugin through WordPress removes its settings and overrides.

== Changelog ==

= 1.3.0 =
* New responsive workspace with navigation, saved-setting overview and sticky save controls.
* Added a hypothetical rule simulator for current form preferences.
* Added independent widgets editor preference; default preserves existing behavior.
* Added edit-list shortcuts when temporary switching is allowed.
* Backup format version 2 retains support for version 1 backups.


= 1.2.0 =
* Redesigned responsive settings interface.
* Added JSON settings export, validated import and confirmed reset.
* Expanded role settings to registered roles and all three preferences.
* Preserved WordPress block compatibility checks and improved temporary editor links.
* Hardened request validation and per-post metadata saving.
* Reused WordPress option caching and avoided unsafe global style removal.
* Added translation template.

= 1.1.0 =
* Initial release.

== Upgrade Notice ==

= 1.3.0 =
Existing settings are retained. Export settings before upgrading and verify editor behavior on a staging site.
