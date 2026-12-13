# Phase 6E-2B-1 — direct-access correction and error-handler blocker

Version remains 0.3.3. Only class-wordpress-connections.php production source changed:
`defined( 'ABSPATH' ) || exit;` after the namespace, before the procedural require.

## Constructor investigation and stop condition

The three Owned_WPDB calls remain unchanged. The first error_reporting() reads the
caller mask; set_error_handler establishes a temporary sanitized warning boundary;
finally restores both the previous handler and captured mask. No suppressions,
indirect calls, ini-setting substitutes or debug configuration changes were added.

Core wpdb connects during construction and does not silence mysqli_real_connect
warnings when WP_DEBUG is true. suppress_errors controls wpdb output, not arbitrary
PHP warnings. try/catch does not intercept ordinary warnings. PHP's @ still invokes
existing custom handlers, which may display or log sensitive text. Buffering output
cannot contain handler side effects or restore caller configuration. No supported
WordPress API with equivalent constructor warning interception/restoration was found.

Phase 6B-3 disabled core's reconnect path that formerly changed reporting. This
reduces the ordinary need for the snapshot, but removing the pair would discard
restoration if bootstrap/hook code changes the mask before failing, as covered by
the existing fault test. It would not remove the need for the temporary handler.
Substituting ini_get/ini_set to avoid matching is not a compliant correction.

PHPErrorReportingSniff flags error_reporting without inspecting its arguments;
WPCS separately flags the read/restore and classifies set_error_handler as a
development function. These blanket findings do not establish information leakage.
Under the required safeguards, no equivalent warning-free replacement within the
parent-wpdb constructor architecture has been established. Work stops before an
unsafe workaround. A separately approved architectural/requirement change or reviewer
agreement on the justified mechanism is needed; no exception/suppression was added
and no reviewer message was sent.

References: WordPress wpdb::db_connect documentation, PHP set_error_handler manual,
and PHP Error Control Operators manual. The latter explicitly states that a custom
handler is invoked even when @ suppresses the diagnostic.

## Focused validation

- Modified PHP file syntax PASS; direct include exits 0 without output or executing
  the subsequent statement.
- Actual Plugin Check Direct_File_Access_Check protection detector: baseline false,
  corrected source true. The reported direct-access error is corrected.
- Existing focused constructor test: 18 checks PASS with WP_DEBUG/display enabled,
  covering warnings, exceptions, cleanup, sanitized failures and caller restoration.
- Explicitly selected actual PluginCheck PHPErrorReporting + WPCS DevelopmentFunctions
  sniffs: 0 errors, 5 warnings remain (two DirectErrorReportingCall, two path-disclosure
  error_reporting warnings, one set_error_handler warning). All six reported findings
  are accounted for. The initial plugin-review ruleset selection produced only the
  three WPCS findings; a dedicated ruleset explicitly included the other sniff to
  reproduce all five constructor warnings. Both outputs are preserved.
- This is targeted detector/sniff verification, not a full clean Plugin Check claim.
- Existing ZIP SHA-256 remains
  PRIVATE_VERIFICATION_DIGEST_OMITTED.

Evidence is in PRIVATE_EVIDENCE_OMITTED No database tests, broad regression,
packaging, deployment, commit, push or publication. Installed candidate and manifests
remain unchanged. Working source now contains the direct-access fix only.

Stopped pending approval under the explicit necessary-call stop condition.


## Phase 6E-2B-3 approved annotations and verification

Following explicit approval of the Phase 6E-2B-2 assessment, three line-local PHPCS
annotations were applied to Owned_WPDB. The capture line names only
PluginCheck.CodeAnalysis.PHPErrorReporting.DirectErrorReportingCall and
WordPress.PHP.DevelopmentFunctions.prevent_path_disclosure_error_reporting, explaining
read-only capture for finally restoration. The restore line names the same two codes,
explaining restoration of the captured mask rather than selection of a reporting policy.
The handler line names only
WordPress.PHP.DevelopmentFunctions.error_log_set_error_handler, explaining temporary
interception of sensitive warnings/notices and restoration of the previous handler.
No other sniff/category/file exception was added.

Syntax checks for Owned_WPDB and WordPress_Connections PASS. Targeted actual
PluginCheck PHPErrorReporting and WPCS DevelopmentFunctions checks over both files:
0 errors, 0 warnings. A control scan with ignore-annotations reports exactly the same
five intended warnings and zero errors, demonstrating that the approved annotations
resolve those findings without masking additional findings in these targeted sniffs.
The actual direct-access protection detector still recognizes the approved ABSPATH
guard. PHP executable-token comparison before/after annotations is identical when
comments/whitespace are excluded. No behavioral test rerun was necessary.

Version stays 0.3.3. Frozen ZIP checksum remains
 PRIVATE_VERIFICATION_DIGEST_OMITTED.
Evidence: PRIVATE_EVIDENCE_OMITTED This is targeted verification, not a full
Plugin Check or WordPress.org approval claim. Existing site/installed candidate and
release manifests were not updated. No deployment, packaging, commit, push or publication.
Stopped pending approval.


> Public documentation projection: machine paths, private evidence references, local host/profile identifiers and verification fingerprints are replaced with placeholders. Technical findings and original checkpoint claims are retained; historical operator commands are records, not current deployment instructions. The private development original is preserved. Use CONTRIBUTING.md for current commands.
