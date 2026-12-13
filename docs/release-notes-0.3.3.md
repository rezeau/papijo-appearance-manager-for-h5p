# Papijo Appearance Manager for H5P 0.3.3 — release

- Lightweight activation without synchronous storage setup or landing-page storage probes.
- Shared database compatibility checks, sanitized connection failures and explicit storage initialization.
- Direct mysqli diagnostics replaced by non-reconnecting owned sessions and immediate wpdb server diagnostics.
- Clearer first-installation notices and setup controls, with Retry retained for failed setup.

Existing storage schemas, preferences, Themes, revisions, isolation and permission
locks are retained. The corrected 0.3.2 source passed focused native MySQL checks,
nine maintainer Firefox tests and subsequent reactivation/preservation acceptance.
Subsequent approved corrections add direct-access protection and justified, call-specific PHPCS annotations without changing constructor behavior. Header/runtime version, Stable tag and newest changelog are 0.3.3.

The exact corrected ZIP was installed and hash-verified on the disposable WordPress site. Complete manual Plugin Check: 0 errors, 0 warnings (maintainer-reported). Chrome Incognito Playground acceptance passed: successful installation, practically instantaneous activation, expected missing-H5P/unsupported-database notices, no visible PHP diagnostics or ineffective setup controls. Native qualification covers
MySQL 9.1.0 / PHP 8.3.18; MariaDB and a broader hosting/version matrix remain untested.
SQLite, substituted database adapters/routing/drop-ins, multisite and persistent
connections remain unsupported. No initial database connection deadline is promised.
The retained constructor security/restoration calls have exact-code, line-local PHPCS justifications: read-only mask capture, restoration of that mask, and temporary interception of sensitive constructor warnings with prior-handler restoration. An annotation is not itself WordPress.org reviewer approval. Existing runtime/slow-network limitations remain. Environmental HTTPS limitations
affecting WordPress.org and H5P.org remain distinct from plugin functionality.

Phase 6E-3 approves GitHub publication of the exact validated asset. No WordPress.org submission is authorized.
