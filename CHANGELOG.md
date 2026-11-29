# Changelog
All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## Unreleased
### Changed
- Removed the CodeClimate coverage reporting: the `test-unit-coverage` CI job and, where present, the README badges.
- Dropped support for PHP 8.2 and older, PHP 8.3 is the new minimum version.
- Updated GitHub Actions: newer action versions, static analysis runs on PHP 8.5, `--ignore-platform-req=php` is no longer used.
- Added `#[\Override]` to implementing methods and fixed code style, as required by the updated Psalm and PHP-CS-Fixer.
- Added PHP 8.5 to the CI test matrix.
- Made library compatible with PHP 8.4, closes #8.
- Update dev dependencies, related to #8.
- Remove dev dependencies `roave/no-leaks` and `boesing/psalm-plugin-stringf` due to conflict with newer PHP versions,
  related to #8.
