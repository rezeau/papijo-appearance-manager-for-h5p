# Phase 7E — approved 0.3.4 publication

All final acceptance checks are maintainer-approved. The complete manual Plugin Check
of the exact 0.3.4 installer reports **0 errors and 0 warnings**. Successful Chrome
Incognito WordPress Playground acceptance included the expected dependency and
unsupported database notices. These are maintainer-reported results, not repeated tests.

Exact asset: papijo-appearance-manager-for-h5p-0.3.4.zip; 101 files; 186584 bytes;
SHA-256 PRIVATE_VERIFICATION_DIGEST_OMITTED.
The approved Phase 7C installer is uploaded directly without rebuilding.

Both rejected error_reporting calls, their unused variable and their annotations
were removed. Sensitive database warning/notice interception, sanitized failures,
cleanup and finally restoration of the previous handler remain. The only remaining
handler annotation documents that security purpose. The wrapper does not manipulate
the reporting mask directly or indirectly. Accepted limit: changes made to the mask
by external bootstrap callbacks persist; restoring those changes is no longer promised.
Normal supported native reads retained the original reporting mask during Phase 7B.

Schemas, CAS, isolation, eligibility, no-reconnect/replay behavior and explicit setup
are retained. Native qualification remains local MySQL/PHP; native MariaDB and broader
hosting coverage remain outstanding. Unsupported SQLite/adapters/drop-ins/routing,
connection-wait/runtime limits and environmental HTTPS limitations remain documented.
A clean Plugin Check and Playground acceptance do not imply WordPress.org approval.

Publication follows the existing allowlisted sanitized public-source projection and
separate exact ZIP asset upload. Private configs, credentials, snapshots, local sites,
logs and build evidence are excluded. Prior tags/releases/artifacts are preserved.
Actual commit/tag/release and public-download verification are retained in the private
publication evidence and reported after completion. No new tests, functional edits,
site deployment or WordPress.org submission are performed in this phase.


> Public documentation projection: machine paths, private evidence references, local host/profile identifiers and verification fingerprints are replaced with placeholders. Technical findings and original checkpoint claims are retained; historical operator commands are records, not current deployment instructions. The private development original is preserved. Use CONTRIBUTING.md for current commands.
