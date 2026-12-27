# Sanitized WordPress restore kit

This directory contains the reviewed package used to restore the public ChinaWorthSeeing demo to InfinityFree on 2026-09-16.

- `packages/cws-restore.zip`: temporary administrator-only restore plugin.
- `packages/cws-files-01.zip` through `cws-files-12.zip`: checksum-locked WordPress content packs.
- `SHA256SUMS.txt`: package hashes.
- `tool-source/`: source of the temporary restore plugin.
- `build_restore.py`: reproducibility record for how the sanitized payload was produced. It expects the original local source paths and is not a one-command installer on a fresh computer.

The payload contains 23 published pages, themes, required plugins, media, navigation, slider and the enquiry form definition. It excludes users, sessions, enquiries, comments, database credentials, SMTP/Turnstile credentials and host-specific configuration. Form email notification is disabled in this package.

After restoration, deactivate and delete the temporary plugin. Configure email and Turnstile separately and run an end-to-end enquiry test before treating the site as operational.

## Restore safety update (2026-11-04)

These safeguards describe [the current importer source](tool-source/restore.php). The historical ZIP on GitHub predates this change. Check that the packaged `cws-restore/restore.php` matches the reviewed source before use. If it differs, rebuild the package from reviewed inputs before running any import.

The content importer now refuses **any existing row** in its destination content tables or enquiry table, even on retries. This includes WordPress sample content/default taxonomy and Fluent Forms/Smart Slider demo data created by activation. The old activate-then-import sequence therefore requires an additional review step: use a disposable fresh installation, back it up, and have its sample/default records reviewed and removed before import. Do not empty tables on a working site. Users and options are not required to be empty. The importer uses INSERT rather than REPLACE and never drafts existing pages. A failed/partial import requires review; it is not automatically resumed.

The exporter excludes password-protected records and descendants of non-public records. File packs still require a separately reviewed public-media staging directory: database filtering does not prove every file under uploads is public. Existing archived payload is a historical public demo, not a new export from the current site.
