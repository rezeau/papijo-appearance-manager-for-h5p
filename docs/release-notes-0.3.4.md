# Papijo Appearance Manager for H5P 0.3.4 — release

Remove both production error_reporting calls and their PHPCS annotations. Retain the
temporary sensitive-diagnostic handler, its narrow justification, cleanup and guaranteed
restoration of the previous handler. The wrapper no longer captures or restores PHP's
reporting mask; changes made by external bootstrap callbacks are their responsibility.

Phase 7A focused constructor and targeted static checks passed. Phase 7B native
WordPress deactivation/reactivation, private reads and preservation checks passed;
the reporting mask stayed unchanged during supported operations. The exact candidate subsequently passed maintainer-reported complete Plugin Check (0 errors, 0 warnings) and Chrome Incognito WordPress Playground acceptance, including the expected dependency and unsupported database notices.

Schemas, CAS, isolation, eligibility, explicit setup and runtime behavior are retained.
Native MySQL/PHP qualification remains limited; native MariaDB/broader hosting coverage,
initial connection deadlines and existing runtime/network limitations are unchanged.
Phase 7E approves GitHub publication of the exact validated ZIP without rebuilding. No WordPress.org submission is authorized.
