# Phase I1G: initialization guidance and feedback

Production changes are presentation/feedback only. Storage adapters, schemas, record formats, authorization gates and retry eligibility are unchanged. No deployment.

## Diagnostic mappings

- Ready, absent and pending retain Ready, Not initialized and Waiting for State storage.
- malformed_storage / role_state_invalid: Invalid stored data. malformed_storage uses the requested F3 Theme guidance; role_state_invalid names role permission data.
- Known State engine/schema/key/version/legacy codes, Profile engine/schema/version codes, and Theme newer/unsupported schema codes: Incompatible. Legacy gets separate older-installation guidance.
- storage_conflict: Temporarily unavailable (explicit concurrency evidence).
- Unknown outcomes take precedence over any other code: Unable to verify. Unrecognized codes and access/session/metadata/permission failures also use Unable to verify; no presumption of a temporary outage.
- Incompatible Profile storage does not gate independent Theme administration or Theme success feedback.

## Feedback mechanism

The coordinator attaches the failing component and first diagnostic before reinspection. The authorized POST boundary filters these through closed component/code pairs; redirect hints use pjh5pwp_setup, pjh5pwp_setup_component and pjh5pwp_setup_code. The GET renderer independently validates each pair; no raw errors, payloads, SQL or credentials are displayed. No persistent marker, transient or option is written. Hints never establish readiness, change status labels, or authorize/enable retries. Ready components suppress stale failure hints; duplicate guidance is suppressed. Request validation/nonce failures receive a separate request message. Display hints remain forgeable like existing saved feedback, but contain only fixed safe strings.

## Stale Theme success

The saved URL flag previously rendered a green notice before storage availability was checked. The view now requires ready Theme storage, no current submission errors, an applicable overview/edit view and an existing custom Theme for edit feedback. Profile readiness is deliberately independent. This prevents the F1 misleading notice; it does not authenticate old success URLs when Theme editing is still available.

## Exact panel strings

- Invalid stored data
- Incompatible
- Temporarily unavailable
- Unable to verify
- Existing settings belong to an older installation. This version cannot transfer them automatically. Please contact your site administrator or plugin support for assistance.
- Existing State storage cannot be used by this version of Appearance Manager. Please contact your site administrator or plugin support for assistance.
- Existing Profile storage cannot be used by this version of Appearance Manager. User appearance preferences are currently unavailable. Please contact your site administrator or plugin support for assistance.
- Existing Theme storage cannot be used by this version of Appearance Manager. Please contact your site administrator or plugin support for assistance.
- Existing role permission data cannot be read correctly. Please contact your site administrator or plugin support for assistance. No automatic repair or reset has been attempted.
- Existing Theme data cannot be read correctly. Please contact your site administrator or plugin support for assistance. No automatic repair or reset has been attempted.
- The Theme library changed during setup. Reload this page to check its current status before retrying.
- The setup result could not be confirmed. Reload this page before trying again. If the component is Ready, no retry is needed. If it remains unavailable, contact your hosting provider.
- State storage could not be checked or set up. Reload this page. Retry only when a setup button is available. If the problem continues, ask your hosting provider to check database access, permissions and storage requirements.
- Profile storage could not be checked or set up. User appearance preferences are currently unavailable. Reload this page. Retry only when a setup button is available. If the problem continues, ask your hosting provider to check database access, permissions and storage requirements.
- The Theme library could not be checked or set up. Reload this page. Retry only when a setup button is available. If the problem continues, ask your hosting provider to check database access and permissions.
- This setup request could not be verified. Reload the page and try again. If the problem continues, sign in again.
- Appearance Manager initialized.
- Setup is not complete. Review the component guidance below.
- Setup did not complete. Review the component guidance below.
- The initialization result could not be confirmed. Reload to check storage before retrying.
- Setup needs attention. Review the component guidance below.
- Storage status
- State storage: Ready
- Profile storage: Ready
- Theme library: Ready
- Appearance Manager setup
- State storage
- Profile storage
- Theme library
- Ready
- Not initialized
- Waiting for State storage
- Setup is partially complete. Components marked Ready will be kept.
- Retry initialization
- Complete initialization
- Initialize Appearance Manager

## Verification and limitations

130 existing initialization/request/lifecycle assertions and 30 focused guidance/feedback assertions passed. PHP syntax passed for all four changed production files and both test files. No live database, browser acceptance, deployment or installation was performed. The prior diagnostics dictionary remains available for other administration flows; the setup panel uses component-specific guidance instead of its generic fallback. Low-level diagnostic codes are retained as allowlisted feedback context but intentionally grouped into practical messages.
