=== DesheeLabs Editor Switch ===
Contributors: desheelabs
Tags: classic editor, block editor, gutenberg, woocommerce, performance
Requires at least: 5.0
Tested up to: 7.2
Requires PHP: 7.0
Stable tag: 1.5.2
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Switch between Classic and Block Editor with advanced control options.

== Description ==

**Take control of your WordPress editing experience.**

DesheeLabs Editor Switch is a flexible editor management solution for bloggers, developers, agencies, WooCommerce stores and multi-author websites. Manage Classic Editor and Gutenberg Block Editor preferences from a modern, responsive settings workspace.

= Powerful editor controls =

* **Smart editor switching:** Set a global Classic preference or use WordPress editor defaults.
* **Post type controls:** Configure supported posts, pages and public custom post types individually.
* **Role-based rules:** Assign Classic, Block or inherited preferences to registered user roles, including custom roles.
* **Individual content rules:** Override editor preferences for individual posts using Inherit, Classic or Block.
* **Personal preferences:** Let users choose an editor or remember their last explicit switch when switching is allowed.
* **Editor lock and quick switching:** Control temporary switches from the toolbar and posts list, with nonce and permission checks.
* **WooCommerce smart mode:** Prefer Classic for posts and the default editor for products when enabled alongside Classic preference.
* **Widgets editor control:** Manage the widgets editor independently.

= A workspace designed for productive teams =

* Responsive navigation, overview, light and dark modes.
* Editor presets and a hypothetical rule simulator.
* Bulk rule assignment and saved rule column.
* Local diagnostics, potential conflict detection and optional bounded activity logs.
* JSON settings import, export and reset.
* Site-scoped settings and a multisite overview.
* Optional separate core block styles on supported classic themes.

= Compatibility by design =

The plugin respects WordPress and other plugins' block editor compatibility restrictions. It does not force unsupported content types to use the Block Editor. Protected administrative actions use WordPress permission and nonce checks.

The original editor-switch illustration bundled with the plugin is distributed under GPLv2 or later.

= Support and feedback =

* [Official website](https://desheelabs.xyz/)
* [WordPress.org support forum](https://wordpress.org/support/plugin/desheelabs-editor-switch/)
* Support email: desheelabs@gmail.com
* [Rate or review the plugin](https://wordpress.org/support/plugin/desheelabs-editor-switch/reviews/)

Developed by DesheeLabs.

== Installation ==

1. Upload the plugin ZIP via Plugins > Add New > Upload Plugin, or extract the folder into wp-content/plugins/.
2. Activate DesheeLabs Editor Switch.
3. Go to Settings > DesheeLabs Editor Switch.
4. Configure rules and save changes.

For upgrades, replace the existing plugin rather than deleting it. All existing option names and the per-post override meta key are retained.

== Frequently Asked Questions ==

= Where can I get support? =

Use the official [support forum](https://wordpress.org/support/plugin/desheelabs-editor-switch/) or contact desheelabs@gmail.com. Reviews are optional and are submitted directly on WordPress.org.

= Will deactivating the plugin delete my settings? =

No. Deactivation stops the plugin without deleting its saved settings. Deleting the plugin through WordPress removes its settings and overrides. The individual deactivation link on the Installed Plugins page provides a confirmation; rating is never required. Bulk deactivation retains the normal WordPress workflow.


= What is remembered? =

Users can opt in via their own profile when temporary switching is enabled. Remember mode records the last explicit nonce-protected toolbar or post-list choice for this site, not every editor visit. Per-post and role rules take precedence.

= Are logs and diagnostics sent anywhere? =

No. Optional activity logs store at most 50 local events with a timestamp, category and count. Site diagnostics only check common known active plugins and are not a complete compatibility test.

= Does a preset modify post or role rules? =

Presets stage global settings in the form. Classic first enables the current displayed post types. Saved role and individual post overrides remain intact. Changes take effect only after saving.

= How do I configure multisite? =

Each site has its own settings, user preferences and audit log. The network overview links to active sites. It does not automatically apply network-wide settings.


= Which rule takes priority? =

Compatibility restrictions come first, followed by the temporary editor choice, per-post override, user role, personal preference when switching is allowed, WooCommerce smart mode and post type preferences. If more than one user role has a rule, the first explicit rule in the user's assigned role order wins.

= Does disabling temporary switching remove per-post overrides? =

No. It disables the toolbar-based temporary choice; saved per-post rules still apply.

= Does Block force an unsupported editor? =

No. Block means use the block editor when supported by WordPress and other plugins. WooCommerce's product editor depends on the installed WooCommerce version and configuration.

= Does the CSS optimization work with block themes? =

It is skipped on detected block themes. The option requests separate core assets on supported WordPress versions and no longer removes global styles, which may be required for dynamic blocks or widgets.

= What is included in a settings backup? =

The global plugin options for the current site. Individual post overrides and content are not included. Reset restores global defaults without deleting post overrides. Deleting the plugin through WordPress removes its settings and overrides.

== Changelog ==

= 1.5.2 =
* Added support email, official website and optional WordPress.org review links.
* Added a responsive confirmation dialog for individual deactivation links on the Installed Plugins page, including network administration.
* Improved the plugin directory description and support information.
* Kept deactivation independent of reviews, with no feedback collection or external requests.


= 1.5.1 =
* Added a compact collapsible navigation menu that adapts to the actual available panel width.
* Improved narrow-screen card, form, and footer layouts.
* Preserved accessible keyboard controls and no-JavaScript navigation.

= 1.5.0 =
* Rebuilt the admin interface with feature navigation, focused panels, overview quick actions and unified light/dark styles.
* Kept all existing settings in one native WordPress form with a shared save control.
* Preserved no-JavaScript access, translations, local assets and existing plugin behavior.

= 1.4.4 =
* Added an in-panel branded DesheeLabs footer with official developer and plugin support links.
* Preserved the redesigned product header and all existing settings.

= 1.4.3 =
* Redesigned the dashboard header with an optimized local editor-switch illustration and quick navigation.
* Refined responsive layout while retaining native success notice styling.

= 1.4.2 =
* Styled the native settings success notification with a responsive light and dark design.
* Preserved WordPress core message, dismissal and validation notices.

= 1.4.1 =
* Fixed duplicate Settings saved notices by relying on WordPress Settings API output.
* Improved admin header notice placement on desktop and mobile.

= 1.4.0 =
* Added site-scoped personal editor preferences and opt-in memory of explicit editor choices.
* Added bulk assignment and saved rule column for supported public post types.
* Added editor presets, dark mode, local diagnostics and potential conflict detection.
* Added optional bounded local activity log with clear action.
* Added Hindi translation support and a multisite overview.
* Extended JSON backup to schema 3 with support for older backups.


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

= 1.5.2 =
Existing settings are retained. Export settings before upgrading and verify editor behavior on a staging site.
