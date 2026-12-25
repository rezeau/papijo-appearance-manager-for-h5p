# 0.3.5 local upgrade-test candidate

The retained published 0.3.4 ZIP is identified by SHA-256 PRIVATE_VERIFICATION_DIGEST_OMITTED. Source audit: 16 modified files, six accepted production additions, no removals. Exact path/hash evidence: build/rc-0.3.5/source-vs-0.3.4.json.

The 107-file closed policy now includes the initialization coordinator/panel, uninstall preference/cleanup, corrected Dark preset and uninstall.php. Its independent path digest/count pin was updated deliberately. The packager inventory check now recognizes allowlisted root PHP files such as uninstall.php. Tests, development tools, private evidence, backups and generated artifacts are excluded.

Two independent installer builds are byte-identical. All members match the reviewed development inputs. Existing artifacts and historical manifests remain retained; current development inputs and release candidate metadata describe 0.3.5. Metadata changes advance header/runtime version and Stable tag, while identity, text domain, schema/record versions and storage identifiers are retained.

Eight selected release-tooling checks passed. All 92 installer PHP files pass syntax validation under PHP 7.4.33 and 8.3.18. Packaging audits and final verification confirm reviewed source inputs unchanged. Extensive initialization/failure suites were not repeated; no database was accessed.

The existing schema, state/profile persistence, absent-only initialization and legacy guard implementations are byte-identical to published 0.3.4. The ordinary same-slug update requires no database migration or reinitialization. Existing data must be retained. Do not uninstall first; optional cleanup runs only on explicit deletion with consent. Built-in Dark corrections intentionally affect display without rewriting stored data; pinned custom bases remain exact. New Dark revision references can affect downgrade/export compatibility. Verify asset refresh, existing settings and all user/visitor preferences during manual upgrade.

No deployment, versioned-ZIP manual acceptance, new complete Plugin Check or publication is claimed. No Git/SVN operations. Public-source projection/publication manifests are outside this installer preparation. See release-notes-0.3.5.md, release-candidate.json and build/rc-0.3.5/release-report.json.


> Public documentation projection: machine paths, private evidence references, local host/profile identifiers and verification fingerprints are replaced with placeholders. Technical findings and original checkpoint claims are retained; historical operator commands are records, not current deployment instructions. The private development original is preserved. Use CONTRIBUTING.md for current commands.
