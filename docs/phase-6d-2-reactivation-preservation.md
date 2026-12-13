# Phase 6D-2 — reactivation and preservation

Current corrected development 0.3.2 was deployed only to the existing disposable
Phase 6C-2 site. All 101 distribution paths were copied from current source and
hash-verified. Only the four Phase 6D-1 presentation files differed from the installed
copy. The previous installed plugin was preserved in private evidence before copying.
No production source correction or other site deployment was performed.

Administration: http://127.0.0.1:8816/wp-admin/admin.php?page=pjh5pwp-themes
Plugins: http://127.0.0.1:8816/wp-admin/plugins.php
Login details remain in `PRIVATE_EVIDENCE_OMITTED`.
The site/server/database remain available for brief manual Firefox acceptance.

## Preservation results

Read-only direct database snapshots were recorded before deployment and after native
WordPress deactivation/reactivation. Target was restricted to the existing disposable
database `pjh5pwp_accept_bba3edf2628bb4c7`; no existing acceptance.example.test/acceptance.example.test data was selected.

Full snapshots match exactly, including SHOW CREATE TABLE, every column of every
State/Profile row (binary values preserved as base64), all pjh5pwp_ options and the
final active-plugin list. Recorded state:

- State table: one row. Theme library revision 1; custom Theme colorblind_friendly.
- Global Theme: builtin Lavender, pinned version moodle-478fed30d2a4.
- Profile table: one row, all stored contents and revisions unchanged.
- Anonymous visitor permission: enabled (stored value 1), unchanged.
- Canonical storage/settings snapshot SHA-256:
  PRIVATE_VERIFICATION_DIGEST_OMITTED.

## Activation and diagnostics

Authenticated native WordPress Plugins deactivation/reactivation completed successfully.
Activation returned HTTP 302 with an empty body; landing returned HTTP 200 with
“Plugin activated.” and the appearance/storage workflow link.

Activation response: 0.681348 seconds. Plugins landing response: 0.656957 seconds.
The existing fixture observer recorded no loaded Owned_WPDB class, private queries
or owned-table DDL in either request. No storage initialization was invoked.
Both protected setup handlers remained registered. WP_DEBUG, WP_DEBUG_LOG and
WP_DEBUG_DISPLAY remained true; no last PHP error was recorded in the measured
requests, no unexpected diagnostics appeared in the HTML, and debug-log growth
from the phase baseline was zero bytes. Older preparation entries remain preserved.

Evidence is under `PRIVATE_EVIDENCE_OMITTED`: before.json, after.json,
preservation-result.json, deployed-inputs.json, changed-files.json, http-results.json,
response HTML, debug-baseline.json and empty debug-delta.log. Raw snapshots contain
fixture settings/preferences and remain private. Existing append-only request
observations remain in the Phase 6C-2 evidence directory.

This is a focused reactivation/preservation check on WordPress 7.2, WAMP PHP 8.3.18
and MySQL 9.1.0 using the existing loopback PHP server. Existing offline fixture
update/HTTP controls remain unchanged. No broad suite or manual Firefox test was
repeated. Manual Firefox acceptance of the updated presentation subsequently passed, as confirmed by the maintainer in Phase 6E-1. Phase 6D-2 is fully approved.

Version stays 0.3.2. No packaging, commit, push or publication.
Stopped pending approval.


> Public documentation projection: machine paths, private evidence references, local host/profile identifiers and verification fingerprints are replaced with placeholders. Technical findings and original checkpoint claims are retained; historical operator commands are records, not current deployment instructions. The private development original is preserved. Use CONTRIBUTING.md for current commands.
