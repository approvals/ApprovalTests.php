# Project: ApprovalTests.php

ApprovalTests.php is the PHP port of ApprovalTests, an assertion/verification library: it compares a received
result against an approved file and launches a diff reporter when they differ. Published on Packagist as
`approvals/approval-tests`.

## Layout
- `src/Approvals.php`: public API (`verifyString`, `verifyList`, `verifyHtml`, `verifyAsJson`, ...)
- `src/CombinationApprovals.php`: `verifyAllCombinations1`..`9`
- `src/FileApprover.php`, `src/FileUtil.php`, `src/SortingUtil.php`, `src/SystemUtil.php`: helpers
- `src/Namers/`: naming of approved/received files (`PHPUnitNamer`)
- `src/Reporters/`: diff tool reporters, with `Mac/` and `Windows/` tool lists
- `src/Writers/`: `TextWriter`
- `src/autoload.php`: PHPUnit bootstrap; loads composer's autoloader and turns PHP errors into `ErrorException`
- `tests/`: PHPUnit tests, with `*.approved.*` files in `tests/approvals/`
- `docs/`, `README.md`: docs; code snippets are kept in sync by MarkdownSnippets (`mdsnippets.json`).
  Run `./run_markdown_templates.sh` after changing a `begin-snippet` in a test; it runs mise task `markdown_templates`
  (MarkdownSnippets.Tool pinned there as a task-only tool, needs the dotnet SDK; `./build_and_test` does not)

## Build and test
- Run `./build_and_test`. It only calls mise: `mise install` then `mise task run build_and_test`.
- `mise.toml` pins the tools and defines the tasks: `install_dependencies` (`composer install`),
  `build` (`composer validate`), `test` (PHPUnit), and `build_and_test`.
- PHP is not mise's registry `php` (that compiles from source and needs bison, re2c and dev libraries).
  It is static-php.dev's prebuilt static CLI, per platform, via the `http:` backend; Composer is `composer.phar`
  via `http:` too. Pick a PHP version that static-php.dev publishes for Windows (`windows/spc-max/`), which lags
  Linux and macOS (`common/`).
- PHPUnit is 13 (`composer.lock`); `phpunit.xml` uses its schema. `src/autoload.php` turns deprecations into
  exceptions, so new PHP deprecations fail tests.
- `vendor/` is not committed. `Dockerfile` (`php:8.5-cli`, composer from the `composer:2` image) is an alternative way to run the tests:
  `docker build -t approvaltests-php .` then `docker run --rm approvaltests-php`. CI and `./build_and_test` don't use it.

## CI
- `.github/workflows/build.yml`: `build_and_test` on `ubuntu-latest` and `windows-latest` (Git Bash), on push,
  pull request, manually and monthly.
- `.github/workflows/build-macos.yml`: the same on `macos-latest`, kept separate because macOS runners are often
  unavailable and a job that never gets a runner is cancelled, which would fail the main build.
- `.github/workflows/md_snippets.yml`: runs `./run_markdown_templates.sh` on push and commits doc changes.
- History: CI broke because `build.yml` ran on `ubuntu-18.04`, a retired runner image, so jobs never started.
- Note: `gh` defaults to the `upstream` remote (mattcan/approval-tests); pass `-R approvals/ApprovalTests.php`.

## Releasing
- Run the `release` workflow from the GitHub Actions tab, or
  `gh workflow run release.yml -R approvals/ApprovalTests.php -f version=X.Y.Z` (no leading `v`).
  It runs `./build_and_test`, then `gh release create vX.Y.Z`, which creates the tag.
- Packagist learns of the new tag through the repo's GitHub webhook. Every push to `Main` already updates
  Packagist's `dev-Main` the same way.
- `v0.1.0` is the last version without the PHP 8.0 requirement.
