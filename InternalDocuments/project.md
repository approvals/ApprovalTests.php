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
- `docs/`, `README.md`: docs; code snippets are kept in sync by MarkdownSnippets (`mdsnippets.json`)

## Build and test
- `composer install`, then `vendor/bin/phpunit` (config: `phpunit.xml`). `run_tests.sh` does both.
- `vendor/` is not committed.

## CI
- `.github/workflows/build.yml`: matrix of PHP 7.0–8.1 with PHPUnit 6–9 on `ubuntu-18.04`, using
  `shivammathur/setup-php`.
- `.github/workflows/md_snippets.yml`: runs MarkdownSnippets on push and commits doc changes.
- Note: `gh` defaults to the `upstream` remote (mattcan/approval-tests); pass `-R approvals/ApprovalTests.php`.
