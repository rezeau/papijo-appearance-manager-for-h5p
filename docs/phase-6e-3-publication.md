# Phase 6E-3 — approved 0.3.3 publication

All final acceptance checks are maintainer-approved. The complete manual Plugin Check
of the exact corrected 0.3.3 installer reports **0 errors and 0 warnings**.
Chrome Incognito WordPress Playground acceptance passed: the exact ZIP installed,
activation was practically instantaneous, expected missing-H5P and unsupported database
notices appeared, and no visible PHP diagnostics or inappropriate setup controls appeared.
These are maintainer-reported observations, not newly repeated automated tests.

Approved asset: papijo-appearance-manager-for-h5p-0.3.3.zip; 101 files; 186718 bytes;
SHA-256 PRIVATE_VERIFICATION_DIGEST_OMITTED.
The Phase 6E-2B-4 ZIP is used directly, without rebuilding.

PHPCS annotations are restricted to the approved read-only error_reporting mask capture,
exact-mask finally restoration and temporary constructor-warning handler. They document
security/restoration purposes and suppress only the specific five static findings.
Existing handlers, debug configuration, eligibility and non-reconnecting session behavior
are preserved. A clean Plugin Check is not proof of WordPress.org reviewer acceptance.

Native qualification remains MySQL 9.1.0 / PHP 8.3.18; no native MariaDB or broad hosting
matrix is claimed. SQLite and unsupported drop-ins/routing remain unsupported, with
explicit feedback. Initial connect waits and existing runtime/slow-network limits remain.
Environmental HTTPS connectivity limitations affecting WordPress.org/H5P.org remain
separate from plugin functionality. No new tests, functional edits, site deployment or
WordPress.org submission are authorized by this publication.

Publication follows the existing allowlisted sanitized source projection and separate
exact installer upload. Private configs, credentials, site/database snapshots, local
WordPress/H5P installations, logs and build evidence are excluded from public source.
Earlier release artifacts, tags and GitHub releases must remain unchanged. Actual remote
commit/tag/release and downloaded-asset verification are retained in the private
publication report and reported to the maintainer after completion.


> Public documentation projection: machine paths, private evidence references, local host/profile identifiers and verification fingerprints are replaced with placeholders. Technical findings and original checkpoint claims are retained; historical operator commands are records, not current deployment instructions. The private development original is preserved. Use CONTRIBUTING.md for current commands.
