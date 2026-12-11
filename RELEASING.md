# Releasing Nager.Date SDK

**Status:** the root `VERSION` file records the release version.

- Package: https://packagist.org/packages/sdk-generator/nager-date-sdk
- Default branch: `master` (to be protected, with the required checks `test` and `validate`)
- PHP: `^8.4`
- License: MIT for the SDK's own code, with third-party notices in `NOTICE.md`
- Source API contract: `contract/` (see `NOTICE.md` for where it comes from and what it leaves open)
- Automated tests do not call the live service.

## Requirements

- Generate `src/` with `sdk-generator 4.0.0`. The SDK requires `sdk-generator/sdk-runtime ^3.0.0` (namespace `SDKGenerator\Runtime`) and `sdk-generator/typed-array ^1.5.0`. Confirm that these versions are available from Packagist before publishing the SDK.
- The live calls of the quick start are repeatable without credentials; record any new check in `CHANGELOG.md`.

## Regenerating

Run this from the SDK repository. The generated source replaces the previous source tree.

```bash
generator=$(mktemp -d)
output=$(mktemp -d)
git clone --branch v4.0.0 --depth 1 https://github.com/sdk-generator/sdk-generator "$generator"
composer --working-dir="$generator" install
php "$generator/bin/generate-sdk.php" contract/nager-date.json "$output" NagerDateSDK sdk-generator/nager-date-sdk
rsync -a --delete "$output/src/" src/
composer install
composer test
composer analyse
```

## Publishing

A release is requested only when the owner confirms it, and only when its work is finished and proven; versions are not published piecemeal.
The workflow `.github/workflows/release.yml` runs automatically when a change to `VERSION` reaches `master`. It can also be run manually from `master`. For a new tag, it validates the manifest, installs dependencies, checks syntax, runs PHPUnit and audits dependencies. It then creates the immutable tag `vX.Y.Z` and the GitHub Release. Check the release workflow, tag and Packagist entry, then install the exact SDK version in a clean Composer project.
