# Phase 6C-1 — focused native database validation

13 December 2026. Development remains 0.3.2. No production corrections, site
bootstrap, deployment, packaging, commit, push, publication or resubmission.

## Environment and isolation

Actual server: MySQL 9.1.0, running wampmysqld64. PHP CLI: 8.3.18.
MariaDB 11.5.2 is installed but its service is stopped; it was not started or tested.
Real WordPress wpdb source was loaded from the local WordPress source root with
minimal host-function doubles. WP_DEBUG and WP_DEBUG_DISPLAY were true in parent
and worker processes. This is native SQL/adapter validation, not full WordPress
installation, activation or browser acceptance.

Reused the existing owned-storage native harness and helpers in preserved trimmed
copies under `PRIVATE_EVIDENCE_OMITTED`. Only essential setup, synchronized
INSERT/UPDATE races, connection-loss and permission-lock checks were retained
alongside their setup/preservation prerequisites. Two rounds per State key cover
concurrent initialization and subsequent revision update. Original harness files
and production source were not edited.

The literal credential parser reads server host/user/password only; it does not
execute wp-config or use its DB_NAME. Existing acceptance.example.test/acceptance.example.test databases were
never selected. All fixture schema/data writes targeted guarded random databases:

- `pjh5pwp_f1_05d710b2d9d71fa0`: main native run, 78 assertions PASS.
- `pjh5pwp_f1_24c4f2015a2a589f`: production State setup/diagnostic supplement PASS.

Both were dropped by guarded finally cleanup; their absence was verified through
information_schema. No existing site tables/configuration/plugins were modified.

## Actual native results

1. Profile_Store explicit installation created the supported InnoDB Profile table.
   The established disposable State installer with production connections created
   empty State storage. A separate supplemental run exercised the actual production
   State_Installation status and ensure_installed methods: confirmed absence, ready
   result and zero seeded rows. A real missing-table SELECT returned cached server
   diagnostic 1146 through SHOW ERRORS while retaining the original session token.
2. Synchronized competing initial INSERTs for Theme and Role records produced exactly
   one winner and one conflict, with each writer attempting once. This exercises the
   real duplicate-key/1062 classification path, not a supplied fake server code.
3. Concurrent conditional UPDATEs produced one winner, one monotonic revision advance,
   whole winning payload and stable record identity for each State key. Stale revision
   refusal and fresh-process reload also passed. The permission test saved an actual
   Profile through CAS exactly once, advancing revision 37 to 38.
4. Actual server KILL CONNECTION operations before and after the write boundary led to
   unknown outcomes without write replay. Before-write loss preserved old state;
   after-write loss retained the committed state, reconciled by subsequent reads.
   Real read-only SQL rejection retained old revision/payload with a known failure.
5. Actual lock contention returned error 1205 for a revocation UPDATE while the
   permission reader held LOCK IN SHARE MODE across a Profile_Service save. The
   separate Theme row remained writable. Profile save committed, then revocation
   committed after lock release. The next preference save was denied before Profile
   write SQL and preserved exact saved Profile data.

## Simulated boundaries and limits

The acknowledged-result masking (`ack`) mode is fault injection around a real
committed SQL write: it invalidates the wrapper token and verifies unknown-outcome
handling. The after-write KILL mode additionally closes the owned wrapper before
returning its original result. These are native database writes/connection kills
with instrumented acknowledgement boundaries, not real packet-loss experiments.
Minimal user/capability/nonce host functions are doubles; locking/CAS/statements,
workers, server errors and disconnections execute against MySQL.

The harness counts adapter write attempts and verifies resulting state. No server
packet trace or exhaustive network-fault qualification is claimed. Native MariaDB,
other PHP/core versions, full WordPress lifecycle/browser acceptance and bounded
initial connection timing remain unvalidated. No broad suite or mock-based tests
were run in this phase.

## Output and evidence

The initial sandboxed attempt timed out connecting to localhost before creating
any database or executing native assertions. It emitted mysqli_sql_exception fatal
output from the test administrator connection, not Owned_WPDB/plugin operations.
The service was verified running outside the network-restricted sandbox; the native
runs then succeeded outside that sandbox. No service/configuration change was made.

Both successful runs exited 0 with empty stderr and no unexpected PHP warnings,
notices or output. The main run reports 78 assertions; the supplement independently
reports actual 1146 diagnostics and production State setup. No native defect was
observed, so no corrective implementation was undertaken.

Preserved local evidence:

- `native-stdout.log`, `native-stderr.log`: initial sandbox connection failure.
- `native-unsandboxed-stdout.log`, `native-unsandboxed-stderr.log`: main native run.
- `production-state-stdout.log`, `production-state-stderr.log`: supplemental run.
- `mysql.php`, `native-support.php`, `production-state.php`: exact scoped runners.
- `evidence.json`: evidence file sizes and SHA-256 hashes.

Stopped pending approval.


> Public documentation projection: machine paths, private evidence references, local host/profile identifiers and verification fingerprints are replaced with placeholders. Technical findings and original checkpoint claims are retained; historical operator commands are records, not current deployment instructions. The private development original is preserved. Use CONTRIBUTING.md for current commands.
