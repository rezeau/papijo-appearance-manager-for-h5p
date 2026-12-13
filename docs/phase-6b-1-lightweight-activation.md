# Phase 6B-1 — lightweight activation and landing page

Development version remains 0.3.2. No deployment, packaging, commit, push,
publication or resubmission was performed. Database eligibility and replacement
of mysqli diagnostics remain deferred to Phases 6B-2 and 6B-3.

## Evidence and scope

Maintainer-reported manual evidence from the reviewer's original Playground
Blueprint in Chrome, using unchanged submitted 0.3.2: installation succeeded,
activation was immediate with “Plugin activated”, the expected missing-H5P and
Profile/State setup notices appeared, and no PHP errors were visible. The reported
90-second timeout was not reproduced. Firefox startup also failed without this
plugin and is unrelated. These observations do not establish the timeout cause
or validate this phase's changed source in a native installation.

## Exact implementation changes

- `Plugin::activate()` returns a constant not-checked/not-attempted result without
  constructing the singleton, evaluating compatibility, opening private sessions,
  inspecting storage, issuing DDL or making external requests. Network/multisite
  activation is equally inert. WordPress still owns activation records.
- `Diagnostic_Notices` retains contextual dependency notices. On the Plugins
  landing page it adds a dismissible informational link to the registered plugin
  administration page, then returns before any storage access. The message does
  not assert that storage is absent or ready. Deep Theme diagnostics now run only
  on that plugin page.
- Profile and State storage notices skip single-site Plugins landing screens.
  They retain read-only status, retry forms and verified feedback on the plugin
  page. Multisite informational notices still perform no storage access.
- Explicit setup handlers, action names, authorization, POST/nonce checks and
  allowlisted redirects are unchanged. Result parameters on Plugins cannot trigger
  inspection or imply verified success; administrators reopen the plugin page to
  inspect the authoritative status.

## Administrator workflow

1. Activate the plugin. No private connection, storage check or table creation runs.
2. Follow **Open appearance and storage setup** on Plugins, or use H5P Content →
   Papijo Appearance Manager for H5P (Settings fallback when H5P is absent).
3. Opening that page deliberately inspects storage. On first install use **Retry
   State storage setup** and **Retry Profile storage setup** when offered. Each
   existing protected action creates only its verified-compatible empty table.
4. Return to the plugin page if necessary; initialize the absent Theme library
   explicitly, then configure Themes and permissions.

Existing ready installations require no setup. Reactivation does not inspect,
reset or alter saved storage. Incompatible and legacy storage remains refused;
no migration or repair was added. Dedicated sessions and their isolation, CAS,
permission-locking, schema and preference code remain byte-identical to 0.3.2.
The plugin page and explicit setup may still open private connections; bounding
those operations and centralized eligibility are outside this phase.

## Focused validation

- `php -n tests/admin/lightweight-activation.php`: PASS, 115 contextual-notice
  assertions plus 62 lifecycle/setup assertions. WP_DEBUG and WP_DEBUG_DISPLAY are
  true; the fixture converts PHP errors to exceptions and traps private connection
  construction. Activation is tested across single-site/multisite and ordinary/
  network flags, with a compatibility evaluator that throws if called. Plugins and
  plugins-network result URLs perform zero storage reads or private construction.
- Setup navigation and nonce-bearing forms remain available. Capability, multisite,
  GET method, missing/array/changed/invalid nonce cases cannot reach the installer
  factory. Authorized POST reaches it once and redirects locally with 303. There
  is no unauthenticated setup action. Saved option snapshots are preserved.
- PHP syntax: all seven changed PHP files PASS (four production files,
  `tests/admin/notices.php`, `tests/admin/lightweight-activation.php`, and
  `tests/worker.php`). The worker now dispatches admin_menu before notices, matching
  WordPress ordering so registered setup URLs exist. Notice expectations follow
  the revised deliberate inspection boundary.
- Comparison against the preserved published installer: only the four intended
  production PHP files and readme.txt differ; the other 95 distribution files,
  including all database adapters, schemas, CAS and locking code, match exactly.
  Archive SHA-256 remains
  `PRIVATE_VERIFICATION_DIGEST_OMITTED`.

No native WordPress activation/browser acceptance or database test was run.
No broad regression suite or previously documented harness investigation was run.
Historical acceptance documents and release artifacts remain historical evidence;
current lifecycle pointers were added to superseded procedures. Release manifests
were not regenerated. A future release must refresh them through approved tooling.

Stopped pending approval.


> Public documentation projection: machine paths, private evidence references, local host/profile identifiers and verification fingerprints are replaced with placeholders. Technical findings and original checkpoint claims are retained; historical operator commands are records, not current deployment instructions. The private development original is preserved. Use CONTRIBUTING.md for current commands.
