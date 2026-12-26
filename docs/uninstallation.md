# Automatic uninstall cleanup â€” 0.3.6

Deactivation, reactivation and updates do not erase or reset data. WordPress deletion automatically removes allowlisted plugin-owned database data. No preference or plugin-specific confirmation is required. The obsolete cleanup option is deleted by exact name regardless of its value; it is not an authorization flag. No normal plugin bootstrap, H5P dependency or storage initialization runs
from `uninstall.php`.

Cleanup is restricted to single-site standard MySQL/MariaDB environments admitted
by Database_Eligibility and uses the existing nonpersistent private connection.
Both owned table structures, shared WordPress options/usermeta structures,
triggers and incoming/outgoing foreign keys are preflighted. Unexpected structures,
engines, unavailable metadata and active recognized legacy copies block deletion.
Owned payloads need not deserialize. Normal Legacy_Guard behavior is unchanged.
Only exact case-sensitive allowlisted keys are deleted, including orphan usermeta.

Order: Profile table, State table, four legacy usermeta keys, three site options,
absence verification and cache invalidation, then the obsolete cleanup option last, without checking its value.
Missing owned tables require positive server error 1146 confirmation. Shared
tables must exist. No shared engine conversion or constraint disabling occurs.

DDL and shared-table deletions are not atomic. A failure or interrupted request
can leave partial cleanup. After correcting the cause, explicitly retry WordPress deletion. An uncertain result must be inspected before retrying; no preference is required for retry.
Cache deletion returning false can mean a cache miss, so is not proof of failure.
Thrown cache errors stop cleanup. No compensating database writes or automatic
retries are performed. Concurrent external DDL or writers are outside this
preflight guarantee; do not activate another copy or modify storage during removal.

Failures terminate WordPress execution before its filesystem deletion call.
The delete-plugin AJAX response supplies a structured errorMessage; other admin
requests receive a translated wp_die error page. Returning false from uninstall
would not work: WordPress ignores that return value. The focused fixture executes
the actual local core uninstall/delete functions and AJAX handler against doubles,
without booting a site or connecting to a database. An administrator manually
removing files or an external caller suppressing termination bypasses this path.

Anonymous visitor selections are browser localStorage, not database records.
Uninstall cannot erase them; they may reappear after reinstall until the visitor
clears the site's browser storage.

Focused checks:

    php tests/admin/uninstall-cleanup.php /path/to/wordpress html
    php tests/admin/uninstall-cleanup.php /path/to/wordpress ajax

The WordPress path is read only; database and filesystem actions are doubled.
Local MySQL manual acceptance verified successful cleanup, blocked deletion before destructive writes, exact restoration and successful explicit retry. The maintainer reports all nine minimal Playground SQLite lifecycle checks passed, including activation without timeout and successful standard WordPress deletion. Additional unsupported/uncertain configurations and failure/partial-cleanup paths retain fixture coverage. H5P content installation was unsuccessful in Playground; its cause was not investigated. Functional H5P appearance management under SQLite remains unsupported. These Playground results are maintainer-reported and limited to the tested lifecycle behavior.

## Unsupported environments

Deleting Appearance Manager through WordPress automatically removes its database data on supported database configurations. On unsupported configurations, WordPress can delete the plugin files, but database cleanup is skipped and existing data may remain. If eligibility cannot be verified or cleanup fails on a supported configuration, deletion is stopped.

No data-absence claim is made. Local configuration assessment returns supported, unsupported or uncertain with explicit reason codes. Missing context/settings, malformed markers and conflicting signals are uncertain; uncertainty takes precedence over unsupported indications. Positively identified unsupported configurations include SQLite indicators, multisite, database adapters/drop-ins/routing, missing mysqli and persistent connections. The skip happens before any private connection, metadata query or cleanup operation. An incomplete SQLite configuration may still be uncertain and block deletion. No compatibility adapter is introduced.

Existing reason() and require_supported() continue to admit only supported configurations, returning the same generic diagnostic otherwise. Supported connection, schema, permission, session and write failures remain failures and are never converted into skips.

This changes the deletion expectations of 0.3.4/0.3.5 users. Back up before deletion and use ordinary same-slug updates, not uninstall/reinstall. Version 0.3.6 replaces the previous optional cleanup behavior. Historical 0.3.5 release notes and artifacts remain unchanged.
