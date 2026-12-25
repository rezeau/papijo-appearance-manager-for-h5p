# Papijo Appearance Manager for H5P 0.3.5 — release preparation

- Improved built-in Dark Theme colors and official DragText compatibility.
- One Initialize Appearance Manager button for fresh installations, with safe completion of partial setup.
- Clearer component status and practical failure guidance; Ready components are retained. A plugin-row Setup & settings link replaces the repeated setup notice.
- Optional removal of Appearance Manager database data on uninstall. Data is retained by default; enabling cleanup is a deliberate administrator choice. H5P data and browser preferences are unaffected.
- Simpler unsupported-database guidance and the current GitHub repository link.

## Upgrade from 0.3.4

Use an ordinary WordPress update of the existing same-slug plugin. Do not uninstall first. No database migration or reinitialization is required. Existing State, Profile and Theme records, revisions, defaults, publication and permissions are retained; updates and activation do not reseed existing libraries. A deliberately removed bundled custom Theme is not re-created.

The corrected Dark revision is used when resolving built-in Dark; this intentionally changes its displayed colors. Existing custom definitions keep their stored data and pinned inheritance. The bundled Colorblind Friendly seed applies only to absent-library initialization. Optional cleanup introduces no activation/update data writes; a missing cleanup preference remains disabled.

## Qualification and remaining risks

The development implementation passed maintainer-reported initialization, failure/recovery and restoration acceptance on local single-site WordPress. The maintainer reports successful upgrade from published 0.3.4, all manual functional and failure-guidance acceptance stages, and final Plugin Check on installed RC2: “Checks complete. No errors found.” These are maintainer-reported results; no tests were repeated during public preparation.

Back up files and database before manual upgrade. Verify that same-slug replacement does not execute uninstall.php; do not use delete/reinstall as an upgrade. Legacy option storage, incompatible schemas and unsupported databases remain blocked rather than migrated. Existing single-site/MySQL/MariaDB/mysqli/InnoDB and supported official H5P integration restrictions remain. Native broader hosting/MariaDB qualification and existing runtime/network limitations are unchanged. Persisted/exported Dark revision identifiers introduced by 0.3.5 may not be understood by 0.3.4: rollback needs review, not a downgrade of saved records. WordPress persistent object cache and browser asset cache behavior should be checked during upgrade (served asset version advances to 0.3.5).

Final frozen installer: papijo-appearance-manager-for-h5p-0.3.5.zip; 107 files; 200,010 bytes; checksum recorded in [release metadata](release-candidate.json). Public preparation only; commit, tag, push, GitHub release and WordPress.org SVN publication remain pending approval.
