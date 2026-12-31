# Tests

| Folder | For |
|---|---|
| `tests/Unit/` | One class per test class, following PSR-4 |
| `tests/Integration/` | Real collaborators together, no test doubles |

A folder only gets created once something needs it.

## Coverage metadata

PHPUnit runs with `requireCoverageMetadata` and `beStrictAboutCoverageMetadata`: a test that runs code it neither covers nor uses is risky, and risky tests fail the build.

- A unit test has exactly one `#[CoversClass]` and lists every other class it runs as `#[UsesClass]`.
- An integration test is `#[Medium]`. It runs real collaborators, so PHPUnit does not ask it to name everything it runs; it keeps its `#[CoversClass]` or `#[CoversMethod]`.
- A test has to run a line of what it says it covers: CI checks this with `--require-coverage-contribution`, which needs PHPUnit 13.2. A test that runs none, such as a check of the legacy aliases, is `#[CoversNothing]`.

## Sizes

Every test has a size: `#[Small]` uses no database, network, filesystem or `sleep`, `#[Medium]` stays on one machine, `#[Large]` is anything beyond. CI runs the small tests without network access, and they cover every class on their own.

## Order

PHPUnit runs the tests in a random order. A failed run prints its seed; `vendor/bin/phpunit --random-order-seed <seed>` (from PHPUnit 13.5 `--random-seed <seed>`) runs the same order again.
