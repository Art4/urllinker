# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](http://keepachangelog.com/en/1.0.0/)
and this project adheres to [Semantic Versioning](http://semver.org/spec/v2.0.0.html).

## [Unreleased](https://github.com/Art4/urllinker/compare/2.4.0...main)

### Added

- New config option `defaultScheme` to link addresses without a scheme with `https` instead of `http`, default `http`

### Changed

- **BREAKING** `validTlds` and `ambiguousTlds` throw an `InvalidArgumentException` unless they map each TLD to a boolean
- The constructor's PHPDoc gives each config option its exact type

### Removed

- Drop support for PHP 8.2, which reached its end of life
- **BREAKING** Remove the legacy namespace `Youthweb\UrlLinker`, deprecated since 2.3.0. Use `Art4\UrlLinker`
- **BREAKING** Remove the config option `cutUrlsAtEntities`, deprecated since 2.3.0. It is now ignored: URLs are always linked across character references that stand for URL characters

## [2.4.0](https://github.com/Art4/urllinker/compare/2.3.0...2.4.0) - 2026-12-31

### Added

- Run the small tests without network access in CI
- Add Infection for mutation testing, run locally with `vendor/bin/infection`
- Fail CI when a test runs no line of the code it says it covers

### Changed

- Update the IANA TLD list to version `2026123100` (drop `XIHUAN`)

### Fixed

- Unicode spaces, such as the no-break space, now end URLs, domains and email addresses

## [2.3.0](https://github.com/Art4/urllinker/compare/2.2.1...2.3.0) - 2026-11-21

### Added

- Document the backward compatibility promise in `docs/bc-promise.md`
- Check code size, complexity, naming and unused code with PHPMD in CI and in `make qa` (`make phpmd`); the limits of the metric rules are set to the current peak and may only be lowered
- Run Rector in CI and in `make qa` (dry-run)
- Pin the static analysis tools in `require-dev` and the Roave backward compatibility check image to exact versions, so a new release of a dev tool cannot break unrelated pull requests; the monthly housekeeping raises them
- Test against PHP 8.6, now released
- Add PHP 8.7 to the CI matrix as a canary for breaking changes

### Changed

- Update the IANA TLD list to version `2026112000` (drop `HELSINKI` and `JUNIPER`)

### Deprecated

- The legacy namespace `Youthweb\UrlLinker` (`UrlLinker`, `UrlLinkerInterface` and `DomainStorage`) is deprecated and will be removed in the next major version. It stays silent: no notice is triggered. Use the namespace `Art4\UrlLinker` instead, see [UPGRADE.md](UPGRADE.md)
- The config option `cutUrlsAtEntities` is deprecated and triggers an `E_USER_DEPRECATED` notice when set to `true`; it will be removed in the next major version. Do not set it, the default already links URLs across character references that stand for URL characters

### Fixed

- `linkUrlsInTrustedHtml()` now processes very long tags (100,000 characters and more) instead of hitting a PCRE limit
- `linkUrlsInTrustedHtml()` leaves the rest of the HTML unchanged when PCRE cannot parse a tag, instead of linking URLs inside that tag

## [2.2.1](https://github.com/Art4/urllinker/compare/2.2.0...2.2.1) - 2026-08-19

### Added

- Extend `.gitattributes` to exclude dev-only files from the export archive, so the Composer package only contains the library code, `composer.json`, and the standard documentation (`LICENSE.md`, `README.md`, `CHANGELOG.md`)

## [2.2.0](https://github.com/Art4/urllinker/compare/2.1.0...2.2.0) - 2026-08-19

### Added

- Add the namespace `Art4\UrlLinker` for all public classes
- Add the config option `cutUrlsAtEntities` to opt back into the legacy behavior of splitting URLs at character references in `linkUrlsInTrustedHtml()` (kept as a migration aid)
- Add the option `skipAmbiguousTlds` to treat bare addresses ending in an ambiguous top-level domain (e.g. filenames like `foobar.zip`) as plain text; the ambiguous TLD list can be configured with `ambiguousTlds`
- Run the development environment inside Docker (`make qa`, see `docs/dev-environment.md`)
- Document the development environment for agents in `AGENTS.md`
- Add PHP 8.6 to the CI matrix as a canary for breaking changes

### Changed

- Enforce 100% code coverage: `make qa` and the CI `code-coverage` job now fail on any uncovered line (`composer coverage-check`); Codecov reports a `project` status check targeting 100%
- Update the IANA TLD list (add `MERCK` and `WEB`; drop `DUNLOP`, `GOO`, `REDSTONE`, and `WOLTERSKLUWER`)
- Update the GitHub Actions to their current majors (`actions/checkout` v7, `ramsey/composer-install` v4, `codecov/codecov-action` v7)
- Tighten the PHP-CS-Fixer rules (pin PER-CS 3.0, fully-qualify native function calls, enforce strict declarations and stricter code style)
- Rename the Composer script `test` to `qa`
- Move the canonical namespace from `Youthweb\UrlLinker` to `Art4\UrlLinker` (the legacy namespace keeps working via aliases; `get_class()`/`serialize()` on legacy-constructed instances now report the canonical `Art4\UrlLinker\...` names)
- Drop support for PHP 8.1

### Deprecated

- Using the legacy namespace `Youthweb\UrlLinker` is deprecated, use `Art4\UrlLinker` instead

### Fixed

- In `linkUrlsInTrustedHtml()`, character references to characters that may appear in a URL (e.g. `&amp;` for `&`) are now treated as part of the URL instead of splitting it, aligning with `linkUrlsAndEscapeHtml()`. Character references to characters that may not appear in a URL (e.g. `&lt;`, `&gt;`) still flank URLs as markup.
- In `linkUrlsAndEscapeHtml()` and `linkUrlsInTrustedHtml()`, a character reference at the very end of a URL (e.g. `&amp;`) is no longer split in half by its terminating `;` being treated as trailing punctuation; the URL now extends across the whole reference.

## [2.1.0](https://github.com/Art4/urllinker/compare/2.0.0...2.1.0) - 2025-07-22

### Added

- Add support and tests for PHP 8.4 and 8.5

### Changed

- Update the IANA TLD list with version `2025072000`
- Drop support for PHP 7.4 and 8.0
- Update to PHPStan v2 and PHPUnit v12
- Update code style to latest PER-CS
- Improve code coverage reporting

## [2.0.0](https://github.com/Art4/urllinker/compare/1.5.1...2.0.0) - 2022-12-14

### Changed

- UrlLinker is now fully typed.
- **BREAKING** Return type `string` was added to method `Youthweb\UrlLinker\UrlLinkerInterface::linkUrlsAndEscapeHtml()`.
- **BREAKING** Return type `string` was added to method `Youthweb\UrlLinker\UrlLinkerInterface::linkUrlsInTrustedHtml()`.

### Removed

- **BREAKING** The deprecated support for `callable` in the config option `htmlLinkCreator` was removed, provide `Closure` instead
- **BREAKING** The deprecated support for `callable` in the config option `emailLinkCreator` was removed, provide `Closure` instead
- **BREAKING** The deprecated support for non-boolean in the config option `allowFtpAddresses` was removed, provide `boolean` instead
- **BREAKING** The deprecated support for non-boolean in the config option `allowUpperCaseUrlSchemes` was removed, provide `boolean` instead
- **BREAKING** The deprecated method `Youthweb\UrlLinker\UrlLinker::getAllowFtpAddresses()` was removed
- **BREAKING** The deprecated method `Youthweb\UrlLinker\UrlLinker::setAllowFtpAddresses()` was removed
- **BREAKING** The deprecated method `Youthweb\UrlLinker\UrlLinker::getAllowUpperCaseUrlSchemes()` was removed
- **BREAKING** The deprecated method `Youthweb\UrlLinker\UrlLinker::setAllowUpperCaseUrlSchemes()` was removed
- **BREAKING** The deprecated method `Youthweb\UrlLinker\UrlLinker::getHtmlLinkCreator()` was removed
- **BREAKING** The deprecated method `Youthweb\UrlLinker\UrlLinker::setHtmlLinkCreator()` was removed
- **BREAKING** The deprecated method `Youthweb\UrlLinker\UrlLinker::getEmailLinkCreator()` was removed
- **BREAKING** The deprecated method `Youthweb\UrlLinker\UrlLinker::setEmailLinkCreator()` was removed
- **BREAKING** The deprecated method `Youthweb\UrlLinker\UrlLinker::getValidTlds()` was removed
- **BREAKING** The deprecated method `Youthweb\UrlLinker\UrlLinker::setValidTlds()` was removed

## [1.5.1](https://github.com/Art4/urllinker/compare/1.5.0...1.5.1) - 2022-12-09

### Added

- Add tests for PHP 8.3
- Add Codecov for better code coverage

### Deprecated

- Providing a `htmlLinkCreator` Closure, that does not return a `string` is deprecated, let your `Closure` always return a `string` instead.
- Providing a `emailLinkCreator` Closure, that does not return a `string` is deprecated, let your `Closure` always return a `string` instead.

## [1.5.0](https://github.com/Art4/urllinker/compare/1.4.0...1.5.0) - 2022-12-07

### Added

- Add type declarations for attributes, parameters and return values in nearly all classes
- Add tests for PHP 8.1 and 8.2

### Changed

- Update the IANA TLD list with version `2022120600`
- Change code style to follow PER
- Move CI tests from Travis-CI to Github Actions

### Deprecated

- Providing the config option `htmlLinkCreator` to `Youthweb\UrlLinker\UrlLinker::__construct()` as `callable` is deprecated, provide as `Closure` instead.
- Providing the config option `emailLinkCreator` to `Youthweb\UrlLinker\UrlLinker::__construct()` as `callable` is deprecated, provide as `Closure` instead.
- Providing the config option `allowFtpAddresses` to `Youthweb\UrlLinker\UrlLinker::__construct()` not as `boolean` is deprecated, provide as `boolean` instead.
- Providing the config option `allowUpperCaseUrlSchemes` to `Youthweb\UrlLinker\UrlLinker::__construct()` not as `boolean` is deprecated, provide as `boolean` instead.
- Implementing `Youthweb\UrlLinker\UrlLinkerInterface::linkUrlsAndEscapeHtml()` without return type `string` is deprecated, add `string` as return type in your implementation instead.
- Implementing `Youthweb\UrlLinker\UrlLinkerInterface::linkUrlsInTrustedHtml()` without return type `string` is deprecated, add `string` as return type in your implementation instead.

## [1.4.0](https://github.com/Art4/urllinker/compare/1.3.0...1.4.0) - 2021-03-05

### Added

- Add support for PHP 7.4 and PHP 8.0

### Changed

- Update the IANA TLD list with version `2021030400`
- Drop support for PHP 7.2 and 7.3

## [1.3.0](https://github.com/Art4/urllinker/compare/1.2.0...1.3.0) - 2019-10-10

### Added

- Update the IANA TLD list with 20 domains less
- Add support for PHP 7.3

### Changed

- Drop support for PHP 5.6, 7.0 and 7.1
- Change Code Style to PSR-2

## [1.2.0](https://github.com/Art4/urllinker/compare/1.1.0...1.2.0) - 2017-08-24

### Changed

- The provided config option `htmlLinkCreator` to `Youthweb\UrlLinker\UrlLinker::__construct()` can be a `callable`.
- The provided config option `emailLinkCreator` to `Youthweb\UrlLinker\UrlLinker::__construct()` can be a `callable`.
- Updated the IANA TLD list with ~50 more domains
- The test files following PSR-4

### Fixed

- Added a missing `use` for `InvalidArgumentException`
- Don't use deprecated methods internally

## [1.1.0](https://github.com/Art4/urllinker/compare/1.0.0...1.1.0) - 2017-04-10

### Added

- new constructor in `Youthweb\UrlLinker\UrlLinker` for configuration
- add `.gitattributes` file

### Deprecated

- Deprecated `Youthweb\UrlLinker\UrlLinker::setAllowFtpAddresses()`
- Deprecated `Youthweb\UrlLinker\UrlLinker::getAllowFtpAddresses()`
- Deprecated `Youthweb\UrlLinker\UrlLinker::setAllowUpperCaseUrlSchemes()`
- Deprecated `Youthweb\UrlLinker\UrlLinker::getAllowUpperCaseUrlSchemes()`
- Deprecated `Youthweb\UrlLinker\UrlLinker::setHtmlLinkCreator()`
- Deprecated `Youthweb\UrlLinker\UrlLinker::getHtmlLinkCreator()`
- Deprecated `Youthweb\UrlLinker\UrlLinker::setEmailLinkCreator()`
- Deprecated `Youthweb\UrlLinker\UrlLinker::getEmailLinkCreator()`
- Deprecated `Youthweb\UrlLinker\UrlLinker::setValidTlds()`
- Deprecated `Youthweb\UrlLinker\UrlLinker::getValidTlds()`

## [1.0.0](https://github.com/Art4/urllinker/compare/a173dfe2f6ff5a4423612b423323e94b5d2f58e2...1.0.0) - 2016-09-05

### Added

- Forked from https://bitbucket.org/kwi/urllinker
- This CHANGELOG.md
- Automated testing and code coverage with travis-ci.org and coveralls.io
- Updated the IANA TLD list
- Add your own supported TLDs
- Add a closure to modify the html link creation
- Add a closure to modify or disable the email link creation

### Changed

- Updated min. requirements to PHP 5.6
- Moved the config from the constructor to their own getter and setter methods
- Do not encode html characters twice
- Licensed under GPL3
