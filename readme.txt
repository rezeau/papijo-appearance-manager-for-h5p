=== Papijo Appearance Manager for H5P ===
Contributors: papijo
Tags: h5p, accessibility, themes, customization
Requires at least: 6.5
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 0.3.6
License: GPL-3.0-or-later
License URI: https://www.gnu.org/licenses/gpl-3.0.html

Customize H5P appearance with Themes and independent Density settings for administrators, registered users and anonymous visitors.

== Description ==

Papijo Appearance Manager for H5P lets you customize the colors and spacing of supported H5P activities on your WordPress site.

**Features**

* Five built-in Themes: Daylight, Lavender, Mint, Sunset and Dark.
* Custom Theme creation and live previews.
* Includes an editable Colorblind Friendly custom Theme.
* Publication of custom Themes for user and visitor selection.
* Theme color export and import in JSON format.
* Site-wide default Theme.
* Role-based permissions for personal appearance preferences.
* Theme and Density selection through the WordPress user Profile.
* Optional appearance selector for anonymous visitors, with browser-local preferences.

Theme and Density settings are independent.

**Requirements**

* The official H5P plugin with H5P Core API 1.28.
* Single-site WordPress installation.
* MySQL with mysqli and InnoDB support.

Tested with WordPress 7.2, H5P 1.17.10 and Firefox.

External H5P embeds and unsupported playback contexts are excluded.

When SNORDIAN's H5P Themer is active, Papijo's runtime appearance and Profile controls are suspended. Theme administration remains available.

== Installation ==

1. Install and activate the official H5P plugin.
2. Install and activate Papijo Appearance Manager for H5P.
3. Open H5P Content > Papijo Appearance Manager for H5P (or Settings > Papijo Appearance Manager for H5P when the fallback menu is used).
4. On a fresh installation, click Initialize Appearance Manager. For partial setup, use Complete initialization when offered. Existing initialized installations need no setup. Activation and the Plugins page do not check or create storage.
5. Configure Themes, defaults and user permissions.

Unsupported database environments display storage requirements without setup buttons. Storage requires standard single-site MySQL/MariaDB wpdb, mysqli and nonpersistent connections, without database drop-ins or routing. Existing data is preserved.

Anonymous appearance selection is disabled by default and can be enabled by the administrator.

== Frequently Asked Questions ==

= Can visitors choose their own Theme and Density? =

Yes. Authorized registered users can select their preferences in their WordPress Profile. Anonymous visitors can use an appearance selector when enabled by the administrator.

= Does exporting a Theme include Density settings? =

No. Theme export and import concern Theme colors and inheritance only.

= Where are preferences stored? =

Registered user preferences are stored in the WordPress database. Anonymous preferences are stored in the visitor's browser using localStorage, without automatic expiry.

Anonymous visitors can remove their preferences using Restore defaults or their browser's site-storage controls.

= Does the plugin use external services? =

No external appearance service is used. Appearance requests are sent to the same WordPress site.

= Are settings deleted when the plugin is removed? =

Deleting Appearance Manager through WordPress automatically removes its database data on supported database configurations. On unsupported configurations, WordPress can delete the plugin files, but database cleanup is skipped and existing data may remain. If eligibility cannot be verified or cleanup fails on a supported configuration, deletion is stopped. There is no separate cleanup preference. Deactivation, reactivation and ordinary updates preserve data. H5P content, libraries, results and WordPress users are unaffected. Browser-local preferences cannot be removed by server-side uninstallation. Cleanup may be partial if it fails; have the cause checked before explicitly retrying deletion. Back up before deleting.

== Changelog ==

= 0.3.6 =
- Automatically remove Appearance Manager database data when deleting the plugin through WordPress on supported database configurations.
- Remove the separate uninstallation cleanup preference; deactivation, reactivation and ordinary updates preserve data.
- Permit file deletion on positively identified unsupported databases while skipping cleanup; stop deletion when eligibility is uncertain or supported cleanup fails.

= 0.3.5 =
- Improve built-in Dark colors and compatibility with official DragText activities.
- Set up fresh installations with one Initialize Appearance Manager button; safely complete partial setup.
- Provide clearer component status, failure guidance and a Setup & settings plugin link.
- Offer optional deletion of Appearance Manager database data on uninstall; preserve data by default.
- Simplify unsupported-database guidance and update the source repository link.

= 0.3.4 =
- Remove PHP error-reporting calls while retaining protection against sensitive database diagnostics.

= 0.3.3 =
- Keep activation lightweight without synchronous storage setup.
- Improve database compatibility checks and explicit storage initialization.
- Replace direct mysqli diagnostics with non-reconnecting owned sessions and wpdb server diagnostics.
- Improve first-installation notices and setup controls.

= 0.3.2 =
- Rename the plugin to Papijo Appearance Manager for H5P; preserve settings and preferences.

= 0.3.1 =
- Initial WordPress.org release.

== License ==

Licensed under GPL-3.0-or-later.

Third-party licenses and acknowledgments are included in the plugin distribution.

Source code and detailed documentation:
https://github.com/rezeau/papijo-appearance-manager-for-h5p
