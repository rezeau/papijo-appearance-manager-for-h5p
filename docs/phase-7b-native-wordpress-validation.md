# Phase 7B — focused native WordPress validation

Corrected development 0.3.3 deployed only to the existing disposable Phase 6C-2
WordPress site. Previous installed copy retained privately. No production source
change, version bump, packaging, commit, push or publication.

Native WordPress deactivation/reactivation and Plugins landing completed successfully.
Measured timings are recorded in PRIVATE_EVIDENCE_OMITTED HTTP responses
were clean; activation emitted no output. No private class loading/queries or owned
DDL occurred in activation/landing observations.

Native PHP execution bootstrapped this disposable WordPress site and used the actual
private Profile/Theme storage adapters against local MySQL. Theme revision 1 and
Profile revision 0 read successfully. PHP reporting mask was 32767 before and after
those operations. WP_DEBUG, WP_DEBUG_LOG and WP_DEBUG_DISPLAY stayed true.

Exact before/after snapshots match for State/Profile table definitions, all row bytes,
Theme library, plugin options and final active-plugin list. Global Lavender and enabled
anonymous visitor permission remain unchanged. No unexpected native stderr/HTTP
diagnostics or debug-log growth occurred. Historical debug entries were retained.

Environment: WordPress 7.2, WAMP PHP 8.3.18 and MySQL 9.1.0. This verifies normal supported
operations only; it does not restore the abandoned guarantee concerning external
callbacks changing the reporting mask. No nine-test functional rerun or broad suite.

The first command was automatically rejected for referencing acceptance.example.test as a credential
source and did not execute. The replacement uses only the disposable site's own
configuration and explicitly guarded database. Neither acceptance.example.test nor acceptance.example.test was
accessed or changed by validation. The loopback server had stopped since earlier
acceptance; it was restarted hidden on 127.0.0.1:8816 before HTTP checks. The initial
connection refusal was a client/server availability issue, not a PHP diagnostic.

Administration: http://127.0.0.1:8816/wp-admin/admin.php?page=pjh5pwp-themes
Private evidence: PRIVATE_EVIDENCE_OMITTED (snapshots, HTTP/native results, debug delta,
server PID/logs and prior installed plugin). Published ZIPs were not modified.
Stopped pending approval.


> Public documentation projection: machine paths, private evidence references, local host/profile identifiers and verification fingerprints are replaced with placeholders. Technical findings and original checkpoint claims are retained; historical operator commands are records, not current deployment instructions. The private development original is preserved. Use CONTRIBUTING.md for current commands.
