# Releasing Nager.Date SDK

**Status:** the root `VERSION` file records the release version.

- Package: https://packagist.org/packages/sdk-generator/nager-date-sdk
- Default branch: `master` (to be protected, with the required checks `test` and `validate`)
- PHP: `>=8.4`
- License: MIT for the SDK's own code, with third-party notices in `NOTICE.md`
- Source API contract: `contract/` (see `NOTICE.md` for where it comes from and what it leaves open)
- Automated tests do not call the live service.

## Requirements

- Generate `src/` from the API contract with `sdk-generator 3.0.0`. The SDK requires `sdk-generator/sdk-runtime ^2.1.0` (namespace `SDKGenerator\Runtime`).
- The live calls of the quick start are repeatable without credentials; record any new check in `CHANGELOG.md`.

## Publishing

A release is requested only when the owner confirms it, and only when its work is finished and proven; versions are not published piecemeal.
The workflow `.github/workflows/release.yml` publishes **only after** a pull request that changes `VERSION` merges to `master`: it validates the manifest, installs dependencies, runs the syntax check and PHPUnit, audits dependencies, creates the immutable tag `vX.Y.Z` on that commit and publishes the GitHub Release. An existing tag is never moved.
