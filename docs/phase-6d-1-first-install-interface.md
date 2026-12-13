# Phase 6D-1 — first-installation interface refinements

Development remains 0.3.2. Four production presentation files changed only:
Profile/State storage notice renderers, Admin_View and Admin_Messages.

Fresh absent storage now offers “Set up Profile storage” and “Set up State storage”.
A failed/unknown previous setup result retains Retry wording and its actionable
failure message. Other unavailable/failed states retain Retry. The absent-storage
explanation says setup is available below. No persistent attempt-history storage
was added; previous-result wording uses the existing display-only allowlisted hint,
never as authorization or proof of readiness.

Admin_View suppresses only the duplicate owned_state_installation_required red
message, already covered by the dedicated State notice and setup control. Other
errors remain visible. The fallback message now points to the plugin administration
page rather than obsolete setup actions on Plugins. New/modified strings use the
existing text domain and translation/escaping functions.

Storage algorithms/schemas/security/activation/runtime are unchanged. No deployment,
packaging, commit, push or publication occurred; the disposable site's plugin copy
was not updated during this phase.

## Manual evidence

Maintainer reports all nine manual Firefox functional acceptance tests passed on
the separate Phase 6C-2 WordPress site. Test 2 identified these minor wording and
duplicate-message issues. Individual test names/results were not supplied in this
turn; no additional details are inferred and successful tests were not repeated.

Environmental HTTPS connectivity limitations affect WordPress.org and H5P.org.
These are recorded as environment limitations, not plugin activation/storage defects
or evidence of successful external connectivity. The earlier offline acceptance
fixture also disabled external requests and automatic update checks; its preparation
warnings remain preserved in the Phase 6C-2 evidence. No connectivity investigation
was undertaken here.

## Focused validation

PHP syntax PASS for all five changed/new PHP files (four presentation files and the
new focused message test). `php -n tests/admin/first-install-messages.php`: 111 reused
contextual-notice assertions and 11 fresh/failure/duplicate-message assertions PASS.
Fresh absent state uses Set up; failed/unknown attempts and unavailable state retain
Retry; duplicate red missing-State output is absent; unrelated error feedback remains;
the obsolete Plugins route is removed. No database or browser test was performed.

Stopped pending approval.
