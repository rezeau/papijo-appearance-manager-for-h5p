# Phase 6C-2 — clean WordPress activation acceptance

13 December 2026. Development source remains 0.3.2. No production source changes,
release installer, packaging, version assignment, deployment to existing sites,
commit, push or publication.

## Available manual acceptance site

URL: http://127.0.0.1:8816/wp-admin/plugins.php

Separate site files: `PRIVATE_EVIDENCE_OMITTED`.
Separate database: `pjh5pwp_accept_bba3edf2628bb4c7`, table prefix `ac_`.
Login details: `PRIVATE_EVIDENCE_OMITTED` (outside web root).
Username: `acceptance_admin`; password is in that private local file.
Loopback server PID: 40940, recorded in `server-pid.txt`. It is left running hidden
for manual Firefox acceptance. The database and site are intentionally retained.

WordPress 7.2; PHP 8.3.18; MySQL 9.1.0. Uses the existing WAMP PHP binary and running
MySQL service, with a separate PHP built-in server bound only to 127.0.0.1:8816.
Existing acceptance.example.test and acceptance.example.test were not modified or bootstrapped. Core/default theme
were copied read-only from acceptance.example.test; credential literals supplied connection access
only. The existing site's DB_NAME was never selected.

WP_DEBUG=true, WP_DEBUG_LOG=true and WP_DEBUG_DISPLAY=true. Debug log is the site's
`wp-content/debug.log`. No official H5P plugin is installed. No plugin storage
setup or Theme initialization has been performed.

## Distribution and instrumentation

Copied 100 intended distribution paths from the preserved installer's path list,
using current corrected source bytes, plus the new database-eligibility production
file: 101 files total. No installer was built. Exact path-set/hash comparison against
current source passed after acceptance. No tests, tools, evidence or development
foundation were copied into the tested plugin directory.

A separate fixture-only MU observer records request URI, versions, debug flags,
registered setup handlers, owned-class loading, private queries and owned-table DDL.
It does not replace the tested plugin code or suppress PHP diagnostics. External
HTTP/mail and automatic core/plugin/theme update checks are disabled in this offline
fixture; these environmental controls remain for manual acceptance. Installing H5P
later may require a local ZIP or separately approved adjustment of those controls.

## Native HTTP acceptance

Authenticated through real wp-login.php. Activated using WordPress's native Plugins
activation link and nonce, then fetched its redirect destination separately.
These are HTTP response timings, not browser rendering/asset timings.

- Activation: 0.665970 seconds, HTTP 302, empty response body.
- Subsequent Plugins page: 0.712024 seconds, HTTP 200.
- Both satisfy the under-five-seconds local target.
- Native “Plugin activated.” message present.
- Expected missing/unreadable official H5P notice present.
- “Open appearance and storage setup” link present, using the Settings fallback.
- Both authenticated Profile/State setup handlers registered. No Retry forms are
  automatically displayed on the Plugins landing page.
- Neither measured request loaded Owned_WPDB. The observer saw zero owned-session
  queries and zero owned-table DDL. Because private construction requires loading
  that class, this also establishes no private Owned_WPDB construction in those
  requests.
- A final independent read-only database check confirmed the plugin active and
  both `ac_pjh5pwp_state` and `ac_pjh5pwp_profiles` absent.
- Both measured requests recorded no last PHP error. No unexpected response output,
  warnings/notices/fatals were found in the successful acceptance responses.
- Debug log delta after fixture preparation: zero bytes. Earlier entries are retained.

## Preparation findings, retained transparently

Initial installation emitted a duplicate ABSPATH warning from the generated disposable
config. The config was corrected to guard the definition before HTTP acceptance;
original install output and pre-correction config were preserved privately.

The first HTTP client preparation did not resolve WordPress's relative activation
link; no activation was attempted then. A subsequent activation request completed,
but the client expected `activated=true` rather than core's `activate=true`, and the
fixture's external HTTP blocker caused WordPress update-check warnings. The original
response/debug entries were retained. Fixture-only automatic update callbacks were
then disabled without changing production code or debug settings.

The next evidence match failed because WordPress sanitizes REQUEST_URI on Plugins
pages. The successful response had passed its HTML checks. The observer matching was
corrected; only this disposable plugin's activation state was reset through native
WordPress for the final recorded measurements. All request observations remain in
append-only evidence. These were acceptance-fixture/client corrections, not plugin
implementation changes; no native database regression tests were repeated.

## Evidence and limits

Local evidence in `PRIVATE_EVIDENCE_OMITTED` includes plugin-inputs.json,
http-results.json, http-timings.json, request-observations.jsonl, activation/Plugins
HTML, final-state.json, install/server logs, debug-baseline.json and the empty
acceptance-debug-delta.log. Credentials/config backups are outside the web root and
must not be distributed. Raw debug.log intentionally retains preparation warnings;
it is not claimed to have been empty throughout site preparation.

Manual Firefox rendering/interaction remains pending. The appearance/setup page was
not opened by the HTTP acceptance client and no setup action was submitted. Storage
setup and H5P installation remain subsequent manual acceptance steps. Performance
results apply to this local CLI-server environment, not Apache/shared hosting or
cold-cache/browser rendering guarantees.

Stopped pending approval; disposable site and database remain available.


> Public documentation projection: machine paths, private evidence references, local host/profile identifiers and verification fingerprints are replaced with placeholders. Technical findings and original checkpoint claims are retained; historical operator commands are records, not current deployment instructions. The private development original is preserved. Use CONTRIBUTING.md for current commands.
