# Release Notes for Currency Converter

All notable changes to this project will be documented in this file.

## 2.1.0 - 2026.10.31
### Added
- Compatibility with PHP ^8.2 || ^8.3 || ^8.4 || ^8.5 and Craft CMS ^5.0.0.
- PHPStan level 8 static analysis integration and `phpstan.neon` configuration.
- Strict typing, explicit method signatures, and docblock annotations across all classes.
- Model validation rules via `defineRules()` in `CurrencyModel`.
- PSR-12 code style enforcement via Laravel Pint.
- Safe PSR-7 response body stream casting.

### Changed
- Modernized `composer.json` schema (`authors` array, `extra` metadata, dev scripts, and platform constraints).
- Refactored `CurrencyService` to use strongly-typed settings, explicit casting, and fallback handling for both array and object response payloads.
- Updated settings template with plugin translation category and cleaned up form field layout.

### Fixed
- Fixed potential binary multiplication errors on cached file contents.
- Fixed stream pointer exhaustion by safely casting PSR-7 stream body before decoding.
- Fixed null pointer issues on `Currency::getInstance()` calls.

## 2.0.2 - 2024.03.26
### Craft 5, PHP 8.2

## 2.0.0 - 2024.03.26
### Craft 5, PHP 8.2

## 1.0.7 - 2023.03.24
### Cleanup, PHP 8.2

## 1.0.6 - 2022.08.25
### Parse Env

## 1.0.5 - 2022.08.24
### Few best practices and issues fixed

## 1.0.4 - 2022.05.09
### Craft 4

## 1.0.3 - 2021.03.31
### Bump guzzle version

## 1.0.2 - 2020.04.07
### Changed API provider to rapidapi.com

## 1.0.1 - 2020.03.11
### Added cache settings
- Select cache time in plugin settings

## 1.0.0 - 2020.03.07
### Initial release
- Craft plugin initial release
