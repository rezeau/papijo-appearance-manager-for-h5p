# Phase 6E-2B-2 — final assessment; no production changes

Version remains 0.3.3. Approved ABSPATH correction and existing constructor safeguards
are preserved. No suppressions, production changes, repeated tests, packaging,
deployment, commit, push or publication occurred.

## Call-by-call assessment

1. `$reporting = error_reporting();` reads the current effective mask. It does not
   change reporting, display_errors or any WordPress debug constant. Its sole role
   is to provide the baseline for the finally restoration. Plugin Check flags it
   regardless of the absence of an argument; the resulting message describing a
   production-time change is imprecise for this read-only call.
2. `error_reporting($reporting);` is a setter. It writes the captured mask in finally
   on success and failure. It can change the mask if bootstrap/hook code changed it;
   otherwise it writes the same value. It never substitutes E_ALL, zero, a production
   debug policy or another chosen mask. It preserves the pre-construction value.
3. `set_error_handler(...)` installs a temporary handler for warnings/notices during
   parent construction and cleanup. It throws a constant Storage_Exception without
   forwarding sensitive diagnostic text to the previously installed handler. The
   previous handler is restored in finally. This is interception, not debug logging.

## Eliminability and necessity

The reporting pair is not intrinsically required by set_error_handler. PHP reporting
levels and handler-stack restoration are independent mechanisms. Phase 6B-3 prevents
core check_connection from reaching the inherited reporting-changing reconnect code.
In the inspected stock wpdb constructor/bootstrap code, no other direct PHP
error_reporting change was identified.

Consequently both reporting calls could be removed if the contract were narrowed to
“our code and stock non-reconnecting wpdb do not change the reporting mask.” Removing
only the read leaves restoration without its baseline; removing only the write leaves
an unused read and abandons restoration. Neither is a useful equivalent refactor.

The current stronger contract also restores the original mask if bootstrap callbacks
change it before failure. This is not a fabricated core behavior claim: set_sql_mode
invokes incompatible_sql_modes, and wpdb query paths expose query-related filters.
The existing reporting-warning fixture already covers a bootstrap mask change and
failure. Removing the pair cannot preserve that stronger tested safeguard. No new
experiment is necessary to infer the lost restoration. Reading via ini_get or indirect
invocation would merely replace the mechanism to evade the detector and is rejected.

The temporary handler is indispensable within the existing parent-wpdb constructor
architecture to keep handled warning/notice diagnostics from reaching existing handlers.
wpdb suppress_errors affects wpdb output; ordinary PHP warnings are not Throwable.
The @ operator still calls a preexisting custom handler. Buffering does not prevent
that handler logging/forwarding the sensitive text, and does not provide equivalent
exception/cleanup control. No supported WordPress constructor-local alternative was
identified. Restoring the previous handler remains essential.

Recommendation under the explicitly unchanged “all safeguards” requirement: retain
all three calls. The reporting pair is conditionally necessary for the stronger
restoration guarantee; the handler is necessary for diagnostic interception. Do not
claim the current stock core itself changes the PHP mask during this constructor.

## Detector support and proposed exception scope (not implemented)

The installed PHPErrorReportingSniff identifies error_reporting without argument
analysis and emits through PHPCSUtils MessageHelper/addMessage, hence PHPCS's normal
warning/annotation processing. The inspected Plugin Check wrapper does not enable
ignore-annotations. WPCS DevelopmentFunctions emits through that same PHPCS mechanism.
PHPCS File processing explicitly applies ignoredCodes/ignoredLines to messages.
Thus exact-source-code line-local exceptions are technically supported by this
inspected detector stack, including the dedicated PHP error-reporting check.
No annotated production file or synthetic suppression test was created.

Proposed scopes if separately approved:

- Read line: PluginCheck.CodeAnalysis.PHPErrorReporting.DirectErrorReportingCall and
  WordPress.PHP.DevelopmentFunctions.prevent_path_disclosure_error_reporting. Reason:
  read-only capture of caller mask, needed for guaranteed finally restoration.
- Restore line: the same two exact codes. Reason: restore only the pre-construction
  mask after any bootstrap/cleanup outcome; no new reporting policy is selected.
- Handler line: WordPress.PHP.DevelopmentFunctions.error_log_set_error_handler only.
  Reason: bounded interception of sensitive constructor warnings/notices, sanitized
  constant failure and finally restoration of the previous handler.

A next-line ignore with the exact codes and an explicit reason is narrower than a
file/block disable. The restore call shares a line with restore_error_handler, so
any future annotation should unmistakably document the particular call it covers.
No broader sniff/category/file exclusion or ignorefile would be justified.
Tool acceptance of annotations does not establish WordPress.org reviewer approval.
Any externally configured ignore-annotations mode would also keep warnings visible.

## Reviewer draft — not sent

The no-argument error_reporting() call only reads the caller's current mask; it does
not change PHP reporting or WordPress debug settings. The finally call restores
exactly that captured mask, including after a bootstrap callback changes it and
fails. The constructor-local error handler converts database warnings/notices to a
constant sanitized failure without forwarding potentially sensitive diagnostics to
an existing handler; the previous handler is always restored. wpdb error suppression
and try/catch alone do not provide this warning boundary, and @ still invokes custom
handlers. We therefore propose retaining these narrowly scoped production safeguards
with explicit, line-specific PHPCS justifications. They do not log database details,
choose a different debug policy or re-enable connection retries. Please confirm that
these justified uses are acceptable.

## Evidence reused and references

Reused the Phase 6E-2B-1 results: direct-access correction recognized, 18 constructor
checks pass, and five warnings reproduced by explicitly selecting both relevant
sniffs. No previous test was rerun. Inspected constructor/bootstrap/reconnect source,
reporting sniff, WordPress check wrapper and PHPCS annotation processing only.

- PHP error_reporting: https://www.php.net/manual/en/function.error-reporting.php
- PHP handler stack: https://www.php.net/manual/en/function.set-error-handler.php
- PHP @ semantics: https://www.php.net/manual/en/language.operators.errorcontrol.php
- PHPCS annotations: https://github.com/PHPCSStandards/PHP_CodeSniffer/wiki/Advanced-Usage

Stopped pending approval. No exception has been implemented or reviewer message sent.
