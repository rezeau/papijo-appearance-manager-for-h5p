# Installation and updates — 0.3.6 release candidate

Use single-site WordPress 6.5+, PHP 7.4+, standard MySQL/MariaDB wpdb with mysqli and nonpersistent connections. The owned State and Profile tables require InnoDB. Database drop-ins/routing, SQLite and multisite remain unsupported. The official supported H5P integration requires Core API exactly 1.28. Storage setup can be performed without H5P, but H5P-specific functionality remains unavailable until its dependency checks pass.

## Upgrade from 0.3.4 or 0.3.5

1. Back up files and database; record Theme defaults/publication, role permissions, authenticated preferences and anonymous settings.
2. After separate approval, install the candidate as an ordinary update of `papijo-appearance-manager-for-h5p` using WordPress's existing-plugin replacement flow. Keep the same directory and entry point. Do not uninstall or delete the plugin first.
3. No migration, reset or reinitialization is needed. Activation is inert. Verify retained settings and supported playback, including Dark/DragText and anonymous preferences in the same browser and origin.
4. Open Appearance Manager to confirm all three components Ready. Do not initialize already-ready data. Keep backups for separately reviewed rollback.

## Fresh or partial installation

Open the plugin-row **Appearance Manager — Setup & settings** link, or its existing H5P Content menu entry (Settings fallback when H5P is absent). Fresh installations use **Initialize Appearance Manager**. Partial setup uses **Complete initialization** when safe; components marked Ready are kept. Retry only when offered after inspecting current status. Incompatible, invalid or unverifiable storage receives guidance instead of automatic repair. The Plugins page does not probe storage.

## Uninstallation

There is no cleanup preference or plugin-specific confirmation. Deactivation, reactivation and ordinary updates preserve all data. H5P content, libraries, results, WordPress users and browser-local preferences are unaffected. Deleting Appearance Manager through WordPress automatically removes its database data on supported database configurations. On unsupported configurations, WordPress can delete the plugin files, but database cleanup is skipped and existing data may remain. If eligibility cannot be verified or cleanup fails on a supported configuration, deletion is stopped.

Browser-local preferences cannot be removed server-side. A failed cleanup may be partial; inspect the result and correct the cause before explicitly retrying deletion. Back up before deleting.

See [0.3.6 release notes](release-notes-0.3.6.md) and the historical [0.3.5 release notes](release-notes-0.3.5.md) for risks and qualification. Historical identity-transition details remain in the phase documents; no automatic legacy migration is provided.
