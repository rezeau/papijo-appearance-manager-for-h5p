# Phase 6B-2 — database eligibility and constructor failures

Development remains 0.3.2. No deployment, packaging, commit, push, publication,
resubmission, database operation or browser acceptance was performed.

## Changes

- New `Storage/Database_Eligibility` provides local checks and a translated
  requirements message. `WordPress_Connections` enforces it before construction.
  Profile now uses that shared factory, preserving its diagnostic vocabulary.
  State, including its legacy guard, continues through the same factory.
- Eligible: single-site exact standard wpdb, mysqli, required string connection
  settings, nonempty host/database and nonpersistent hosts. Empty passwords and
  anonymous users are allowed. Standard MySQL/MariaDB markers, port/socket and IPv6
  forms are allowed without speculative server-version or options-engine checks.
- Unsupported: SQLite engine/legacy/driver/drop-in markers, substituted adapters,
  explicitly non-MySQL handles, database db.php drop-ins, db_servers routing,
  missing mysqli, multisite, case-insensitive p: hosts, absent/non-string connection
  settings, empty host/database or configuration-setup mode. Missing WordPress
  context fails closed. Drop-ins cannot be certified from their class name alone.
- `Owned_WPDB` suppresses wpdb output before parent construction. A scoped handler
  converts PHP warnings/notices into constant failures. Exceptions, fatal-bail
  requests, non-ready results and retained bootstrap SQL errors cause best-effort
  close and sanitized `storage_read_failed`. The previous handler/reporting level
  is restored in finally, including cleanup failures. WP_DEBUG/display are retained.
- `Diagnostic_Notices` owns one unsupported-storage explanation after H5P dependency
  notices. Profile/State notices skip unsupported environments. The administration
  controller also avoids operations and ineffective page controls there. Explicit
  setup POSTs retain capability/method/nonce checks, then refuse unsupported cases
  before the installation factory (409; existing multisite denial remains 403).
- Eligible environments retain the Phase 6B-1 setup workflow and Plugins link.
  Temporary failures are unavailable/retryable, distinct from unsupported environments
  and absent storage. Eligibility never claims tables are ready.

## Preservation and validation

Activation remains the unchanged inert Phase 6B-1 callback. Plugins uses only local
preflight and dependency reporting, without storage SQL/private sessions. Schemas,
CAS algorithms, dedicated-session ownership, transactions, locks and legacy refusal
are unchanged; Profile's connection opening alone uses the shared factory now.

The mysqli_errno/thread_id method bodies and db_connect/check_connection overrides
match the preserved 0.3.2 installer. Session-reconnection changes remain deferred to
Phase 6B-3. Historical release/evidence files were not edited.

- PHP syntax: all 14 new/changed PHP files PASS (8 production, 6 test/fixture files).
- Eligibility: 17 isolated configurations PASS. Both default production stores'
  status/setup return expected unsupported versus connection-failure codes.
  Unsupported cases record zero private constructions. Eligible fixtures reach
  construction four times and simulate failure; no real connection is opened.
- Constructor/bootstrap: 18 checks PASS for PHP/user warnings, exceptions, fatal
  bailout requests, non-ready state, retained SQL errors, cleanup warnings,
  success and reporting changes inside bootstrap. No unexpected output/raw text;
  previous handlers/reporting/display settings restored with WP_DEBUG enabled.
- Administration: 111 notice + 62 lightweight activation/setup security + 60 feedback
  assertions PASS. One unsupported-storage notice and appropriate missing-H5P notice;
  no ineffective setup/navigation/forms; actual controller avoids its factory;
  direct setup cannot reach its factory; eligible failures stay sanitized/retryable.

Fixtures simulate mysqli availability and use fake wpdb construction. No server
connectivity, engine behavior, native WordPress/browser acceptance or broad regression
matrix is claimed. No prior composition-harness investigation was run.

## Remaining limits

Every database drop-in/substituted adapter is conservatively unsupported; specialized
routing requires separate qualification. Eligibility cannot discover arbitrary hidden
monkey-patching or certify reachability. InnoDB/schema/legacy checks still occur on
explicit access. Initial connect and existing reconnect waits have no new plugin
bound. Only constructor/bootstrap receives the new PHP handler; later query semantics
are unchanged. Release preparation must add the new production file to approved
packaging inputs/manifests; none were regenerated here.

Stopped pending approval.
