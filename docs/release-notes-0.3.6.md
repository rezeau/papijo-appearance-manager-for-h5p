# Papijo Appearance Manager for H5P 0.3.6

Deleting the plugin through WordPress now automatically removes its database data on supported database configurations. The separate cleanup preference has been removed. Back up before deletion. Deactivation, reactivation and ordinary same-slug updates preserve data; no migration or reinitialization is required when upgrading from 0.3.4 or 0.3.5.

On positively identified unsupported database configurations, WordPress can delete the plugin files, but database cleanup is skipped and existing data may remain. Uncertain eligibility stops deletion. Cleanup failures on supported configurations also stop deletion and may leave partial cleanup; inspect the result, correct the cause and explicitly retry. No automatic repair or reset is performed.

H5P content, libraries, results, WordPress users and unrelated data are preserved. Browser-local anonymous preferences cannot be erased by server-side uninstallation and may reappear after reinstall.

For users upgrading directly from WordPress.org 0.3.4, this candidate also includes the 0.3.5 corrected Dark Theme, official DragText compatibility correction, single Initialize Appearance Manager action, safe partial initialization and improved administrator guidance. The historical [0.3.5 changelog](release-notes-0.3.5.md) remains unchanged; its optional cleanup behavior is superseded by 0.3.6.

Local MySQL U2E manual acceptance and independent integrity verification passed for upgrade/lifecycle preservation, automatic deletion, fresh initialization, blocked deletion without destructive writes, restoration and explicit retry.

The maintainer reports RC1 functional acceptance passed all seven checks, and WordPress Plugin Check reported: "Checks complete. No errors found." The maintainer also reports all nine minimal Playground SQLite lifecycle checks passed, including activation without timeout and successful standard WordPress deletion. These manual results are maintainer-reported, not independently repeated during public-source preparation.

H5P content installation was unsuccessful in Playground; the cause was not investigated. Functional H5P appearance management under SQLite remains unsupported. The Playground results establish only the tested lifecycle behavior; they do not establish SQLite storage or H5P runtime compatibility.

Other obsolete preference values, seeded legacy/orphan cleanup, additional unsupported/uncertain configurations and partial-cleanup failures retain focused fixture coverage. No functional tests are repeated during public-source preparation. The frozen installer is unchanged; publication requires separate approval.
