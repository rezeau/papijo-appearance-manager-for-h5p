# Phase 6B-3 — non-reconnecting owned sessions and server diagnostics

Development remains 0.3.2. No deployment, packaging, database operation, commit,
push, publication, resubmission or browser acceptance was performed.

## Exact changes

`Owned_WPDB` permits exactly one db_connect invocation to reach core. All subsequent
connection requests invalidate the object and return false. check_connection always
invalidates and returns false, preventing core's retry/replay path on every query.
This covers bootstrap, reads, mode checks, DDL, CAS, transactions and diagnostics.
query_once is now an alias of the same lifetime-wide contract, not a scoped switch.
Phase 6B-2 constructor suppression, cleanup and restoration remain in place.

An opaque object token represents the original owned operation. session_token returns
that same object while usable, and null after connection loss/reconnect attempts,
close, query exceptions or unavailable/ambiguous diagnostics. No server ID, mysqli
property, error-text parsing or extra liveness query is used. Once invalidated, the
object refuses further SQL. A new operation needs a newly constructed connection.
Tokens do not claim continuous network liveness; they prohibit silently replacing
an owned session. Existing cooperative/live-session lock scope is preserved, not
expanded to atomicity across the independent Profile session.

The query override clears its cached numeric error before every statement. Following
a failed statement, it requires evidence of exactly one dispatched query and the
original last_query (client-side rejection/rewriting is not server evidence). It then
immediately executes SHOW ERRORS LIMIT 2 through wpdb get_results on the same session,
without returning control to callers. Exactly one Error row with a valid numeric
server code is accepted, with exactly one unmodified diagnostic statement executed.
No intervening SQL is permitted. Empty/multiple/malformed rows, diagnostic exceptions,
loss or client-side rejection invalidate the operation. Zero denotes unavailable
classification; transport codes remain uncertain. Public failed-statement observations
are restored after diagnostics; error_number is a pure cached accessor and issues
no SQL. Successful later statements clear the cache.

All production thread-ID comparisons were replaced: Profile installation/status/CAS,
State connection legacy checks, State installation/read/CAS/permission locks, and
retained older options-based Theme/Role adapters. The development disposable installer
uses the same token contract. Retained adapters and Profile explicitly classify
unavailable/transport write failures as unknown. The older Theme adapter now checks
continuity even after a one-row result. No uncertain write is replayed or classified
as a successful commit merely because it may have reached the server.

Confirmed absence still requires 1146; unknown diagnostics never authorize CREATE.
1062 still identifies initial-INSERT conflict. Other confirmed server rejections retain
known failure handling. Lost acknowledgement, exceptions or invalidated tokens produce
unknown write outcomes and require read-only reconciliation, never blind retry.

Schemas, SQL predicates, exact-byte CAS, revisions, autocommit/engine checks, explicit
setup actions, legacy refusal, transaction/locking SQL, Phase 6B-1 inert activation
and Phase 6B-2 eligibility are unchanged. No initial connection deadline was added.
Both direct mysqli diagnostic calls and their suppressions are removed from current
production source; historical archives are preserved.

## Focused validation

- Syntax PASS for all 17 new/changed PHP files: seven production files, development
  disposable installer, three memory fixtures, owned-storage entry point, new wrapper
  tests and four native fault-wrapper scripts.
- Owned wrapper: 39 assertions PASS for initial connection, rejected subsequent
  connection, no core replay, token invalidation, immediate server codes (1146/1062/
  1142/1205), restored observations, cache clearing, absent/multiple/malformed errors,
  diagnostic failure, transport loss and client-side filtering.
- Profile installation: 354 assertions PASS, including absence, denied/uncertain CREATE,
  lost replies, non-destructive schema refusal and session failures.
- Owned storage: 564 assertions PASS, including INSERT conflicts, stale/exact-byte CAS,
  uncertain writes, lock-start/read/session failures preventing callbacks, cleanup and
  installation. Its standalone entry now defines ABSPATH like the other storage tests.
- Retained options storage: 374 assertions PASS, including conflicts/unknown writes.
- Phase 6B-2 constructor/bootstrap faults: 18 checks PASS with WP_DEBUG enabled.
- Phase 6B-1/2 boundaries: 233 notice/activation/setup/security assertions PASS.
- Current distribution PHP source scan: no mysqli_errno, mysqli_thread_id or thread_id
  calls. Historical release/evidence copies were neither edited nor scanned as current.

The initial owned-storage invocation returned before assertions because its standalone
entry lacked ABSPATH. After adding that entry guard, it completed all 564 assertions.
A token-variable collision with the autocommit result was caught during focused
validation and corrected in both State installers before the successful run.
No unrelated harness investigation or broad regression suite was run.

## Native validation still required

The new wrapper tests simulate core dispatch/retry behavior; adapter suites use memory
fault fixtures. They do not prove native server diagnostics or locking. On disposable
MySQL and MariaDB installations, qualify immediate SHOW ERRORS after real missing-table,
duplicate-key, denied CREATE and lock failures; unavailable diagnostics; killed sessions
before DDL/writes/locks; lost acknowledgements without replay; exact CAS races and
cooperative revocation blocked by the shared permission lock across Profile save.
Recheck Phase 6B-2 eligibility/bootstrap with actual wpdb and WP_DEBUG. Native fault
wrappers now expose invalidatable tokens; disposable KILL targets use SELECT
CONNECTION_ID(), outside production. Their ordinary-read control now expects no
reconnection. They were syntax-checked only. No native results are claimed.

Initial connect and individual server/transport waits remain without a plugin-imposed
wall-clock bound. External/noncooperative SQL and undetectable lock loss during an
independent Profile commit remain outside the prior live-session guarantee. Release
preparation must refresh approved source manifests; no artifacts were regenerated.

Stopped pending approval.
