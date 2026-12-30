# Housekeeping

Recurring maintenance for this project. Each run of the suite's Housekeeping checks every entry and works the
first one that has something to do, in one merge request. Ideas for a refactoring go on the open Housekeeping
ticket as comments. Every merge request adds its entry under `[Unreleased]` in `CHANGELOG.md` where a user could
notice the change, and `make qa` is green before it opens.

Limit: 3 open Housekeeping merge requests

## Entries

- Security: `composer audit --format=json`. Check: it reports an advisory. Cut: one merge request for all of
  them; brought up with `composer update <package> -W`, or with `composer require <package>:<constraint> -W`
  where the constraint allows no fixed version. An advisory exception goes into `config.audit.ignore` of
  `composer.json`, with its reason.
- Dev tool pins: `composer outdated --direct --format=json`, for the packages of `require-dev` that are pinned to
  an exact version (PHP CS Fixer, PHPMD, PHPStan and its extensions, Rector). Check: a newer release exists. Cut:
  one merge request for all of them, raised with `composer require --dev <package>:<version>`; PHPStan runs
  again afterwards and newly surfaced deprecation warnings are fixed in the same merge request.
- Major upgrades: `composer outdated --direct --format=json` for the other direct packages (PHPUnit keeps its
  range `^11.5 || ^12.5 || ^13.4`, because the PHP matrix needs different majors). Check: a package has a newer
  major version. Cut: one merge request per package and major version, which widens the constraint
  (`^6 || ^7`).
- IANA TLD list: fetch `https://data.iana.org/TLD/tlds-alpha-by-domain.txt` and compare its version line with the
  header of `src/DomainStorage.php`. Check: the IANA version is newer. Cut: one merge request that regenerates the
  file.
- PHP calendar: the release and end-of-life dates of PHP (php.net supported versions) against the matrix in
  `.github/workflows/ci.yml`. Check: a new PHP version is out and not in the matrix, a canary is released, or a
  matrix version reaches end of life. Cut: one merge request per version for adding or promoting; dropping a
  version is only proposed as a ticket, the decision is the human's. The canary on PHP 8.7 installs with
  `--ignore-platform-req=php+`: remove that option once the dev tools allow PHP 8.7 or 8.7 is stable.
- CI actions: used versions of the actions in `.github/workflows/` and the digest of the Roave image against their
  latest releases, and the deprecation warnings GitHub shows for the workflows. Check: one is behind or a warning
  exists. Cut: one merge request for all of them.
- Supported range: `composer.json` (`php`), the matrix in `ci.yml`, the PHP version of the dev container
  (`scripts/docker/php`) and the docs (`README.md`, `docs/dev-environment.md`). Check: they name different
  supported ranges. Cut: one merge request.
- Copyright year: the year range `2016-<year>` in the file headers. Check: the current year is later than the
  end of the range. Cut: one merge request.
- PHP CS Fixer: `vendor/bin/php-cs-fixer list-sets` after the update. Check: a newer PER-CS set exists than the
  one `.php-cs-fixer.dist.php` pins. Cut: one merge request that switches to it and sets each rule that now
  reports findings to `false` with `Not yet:` and its count; only the config changes, never the code.
- PHPMD: measure each metric rule again. Check: a metric rule's peak lies below its limit in `phpmd.xml`, or a
  new PHPMD version added a rule. Cut: one merge request that lowers each limit to its peak and updates the
  comment; a new metric rule gets today's peak as its limit, any other new finding is fixed or suppressed with a
  reason; only the config changes, never the code.
- Rector: run `make rector` after the update. Check: it reports changes. Cut: one merge request that applies the
  rules a new version of Rector or of the sets added.
- Roave backward compatibility check: after a release, remove each `<ignored-regex>` entry the release made
  obsolete, so the check compares against the new tag. Check: a release tag newer than the last such cleanup
  exists and the check still ignores a break. Cut: one merge request.
- Re-check the project's quality tooling: is every tool set up so far still in place and running, and is there a
  further one to set up? File a ticket for each gap. Check: none, on every run with nothing else to do.

## Left out

- PHPUnit stays on the range `^11.5 || ^12.5 || ^13.4`, because the PHP 8.2 to 8.7 matrix needs different majors.
- Dropping a PHP version needs the human's decision; it is only proposed as a ticket.
