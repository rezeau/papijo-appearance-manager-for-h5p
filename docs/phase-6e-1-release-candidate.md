# Phase 6E-1 — release candidate 0.3.3

Phase 6D-2 is fully approved including maintainer Firefox acceptance. Its preservation
report now records that approval and the corrected administration URL:
http://127.0.0.1:8816/wp-admin/admin.php?page=pjh5pwp-themes

Header/runtime version, readme Stable tag/newest changelog, current candidate/input
metadata and current release instructions now identify 0.3.3. Historical versioned
release records/artifacts remain intact. Previous current pointer/input/policy bytes
were preserved under build/phase6e-1-0.3.3/preserved-current-metadata before refresh.
Release tooling tests' current-version/file-count expectations were updated, but no
broad suite was run. No functional source change was introduced.

The independently pinned ZIP policy gains exactly one reviewed file:
includes/Storage/class-database-eligibility.php. No path was removed. The canonical
101-path policy pin is updated, with the exact delta in policy-review.json.

Established procedure: audit with --expect-version 0.3.3, freeze approved-inputs.json,
build independently into installer/ and repeat/, verify both through package_release,
compare complete bytes, extract to a non-WordPress build directory and lint PHP.
No network, WordPress bootstrap, database work or deployment was needed.

Installer: build/phase6e-1-0.3.3/installer/papijo-appearance-manager-for-h5p-0.3.3.zip
Files: 101. Size: 186454 bytes.
SHA-256: PRIVATE_VERIFICATION_DIGEST_OMITTED
Input digest: PRIVATE_VERIFICATION_DIGEST_OMITTED
Toolchain: Python 3.13.14; zlib 1.3.1.

Both archives passed exact membership/order/root, path safety, byte/hash/CRC, canonical
ZIP metadata, license and version checks and are byte-identical. Header, runtime
constant, Stable tag and first changelog agree. All 86 archived PHP files linted
successfully with PHP 8.3.18. Neither flagged mysqli call occurs in archived PHP.
No tests/tools/docs/development foundation, installed H5P, private config/logs,
credentials, snapshots or evidence are present in the ZIP. Only plugin entry version
metadata and readme differ from the 101-file Phase 6D-2 accepted installed snapshot.

All 62 prior ZIP hashes recorded before work match after packaging. Previous artifacts
were not overwritten. Checksum, approved input manifest and verification sidecars
are retained outside each ZIP. final-validation.json records the focused checks.
Public-source membership was updated for the current development records/files;
no public-source projection, commit, tag or publication was performed.

Limitations are recorded in release-notes-0.3.3.md: the exact ZIP has not been installed,
MariaDB/additional hosting versions remain unqualified, unsupported backend policy
and existing runtime/network limits remain. No broad regression suite was run under
the Phase 6E-1 instruction. A local candidate is not a published release.

Stopped pending approval. No deployment, commit, tag, push, GitHub publication or
WordPress.org submission.


> Public documentation projection: machine paths, private evidence references, local host/profile identifiers and verification fingerprints are replaced with placeholders. Technical findings and original checkpoint claims are retained; historical operator commands are records, not current deployment instructions. The private development original is preserved. Use CONTRIBUTING.md for current commands.
