# Phase 7A — remove production error_reporting calls

17 December 2026. WordPress.org's third review did not accept the reporting-pair
justification. Development remains 0.3.3; a future release will be 0.3.4, not assigned
here. Published 0.3.3 artifacts remain unchanged.

## Minimal correction

Owned_WPDB no longer captures or restores PHP's reporting mask. Both error_reporting
calls, their two exact-code annotations and the unused reporting variable are removed.
No ini access, @ operator, indirect call or other reporting manipulation replaces them.
The temporary set_error_handler call and its existing narrow security justification
are unchanged; restore_error_handler remains in finally. Sanitized failures,
warning/notice interception, cleanup, eligibility, session tokens, no-reconnect/replay
behavior, storage SQL and security checks are unchanged. The approved ABSPATH guard
in WordPress_Connections is untouched.

This implements the narrower contract identified in Phase 6E-2B-2. The stock supported
non-reconnecting wpdb constructor does not require the reporting pair. The plugin
itself leaves PHP's reporting configuration alone. If an external bootstrap callback
changes that configuration, its change now persists, including when it fails; the
plugin no longer promises to undo third-party reporting-mask changes. That additional
restoration guarantee is explicitly abandoned. It is separate from handler-stack
restoration and sensitive-diagnostic interception, which remain guaranteed within
the existing handled-warning/notice scope. Native database and runtime contracts
are not widened or changed.

## Focused test adjustment and results

Only the existing constructor test was adjusted. Its reporting-warning fault still
changes the mask to zero and emits a warning. It now expects that external change
to remain while confirming the same constant failure, zero output, no forwarding
to the original handler, attempted cleanup and restoration of the prior handler.
Other cases still assert reporting and display settings are unchanged. The test
harness resets its own mask afterward solely to isolate subsequent cases.

- Syntax checks PASS for both changed PHP files.
- Existing focused constructor test: 18 checks PASS with WP_DEBUG/display enabled.
- Targeted actual PluginCheck PHPErrorReporting + WPCS DevelopmentFunctions:
  0 errors, 0 warnings.
- Annotation-disabled control: only the already justified set_error_handler warning
  remains. No reporting-call findings exist, independently of annotation handling.
- Static check: Owned_WPDB contains neither error_reporting nor the reporting variable;
  the one temporary handler and its one finally restoration remain.
- Corrected 0.3.3 installer and downloaded published asset retain SHA-256
  PRIVATE_VERIFICATION_DIGEST_OMITTED.

No full Plugin Check, native database/browser test, unrelated resolved-finding check
or broad suite was repeated. Targeted results do not claim a new full manual Plugin
Check. Raw results and before-edit copies are retained in PRIVATE_EVIDENCE_OMITTED
Historical assessments remain historical; their stronger reporting-restoration
recommendation is superseded by this explicitly authorized narrower contract.

No packaging, deployment, commit, push or publication. Input manifests were not
regenerated. Stopped pending approval.


> Public documentation projection: machine paths, private evidence references, local host/profile identifiers and verification fingerprints are replaced with placeholders. Technical findings and original checkpoint claims are retained; historical operator commands are records, not current deployment instructions. The private development original is preserved. Use CONTRIBUTING.md for current commands.
