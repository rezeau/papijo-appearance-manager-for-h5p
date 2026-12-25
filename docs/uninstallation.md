# Optional uninstall cleanup

Deactivation, reactivation and updates do not erase or reset data. Uninstall
preserves database data unless the saved cleanup preference is exactly string
`1`. The independent administrator preference remains unchanged by lifecycle
hooks. No normal plugin bootstrap, H5P dependency or storage initialization runs
from `uninstall.php`.

Cleanup is restricted to single-site standard MySQL/MariaDB environments admitted
by Database_Eligibility and uses the existing nonpersistent private connection.
Both owned table structures, shared WordPress options/usermeta structures,
triggers and incoming/outgoing foreign keys are preflighted. Unexpected structures,
engines, unavailable metadata and active recognized legacy copies block deletion.
Owned payloads need not deserialize. Normal Legacy_Guard behavior is unchanged.
Only exact case-sensitive allowlisted keys are deleted, including orphan usermeta.

Order: Profile table, State table, four legacy usermeta keys, three site options,
absence verification and cache invalidation, then the cleanup preference last.
Missing owned tables require positive server error 1146 confirmation. Shared
tables must exist. No shared engine conversion or constraint disabling occurs.

DDL and shared-table deletions are not atomic. A failure or interrupted request
can leave partial cleanup; the preference is retained until the last step wherever
possible. After correcting the cause, explicitly retry WordPress deletion. Lost
acknowledgment at the final preference deletion can leave it already absent.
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
No live-site deletion tests are authorized or performed.
