# Changelog

All notable changes to `laravel-morph-map-generator` will be documented in this file

## 1.5.0 - 2026-12-16

### Added

Opt-in Composer PSR-4 model discovery for modular applications, including layouts such as `Modules/Blog/app/Models/Post.php` with the namespace `Modules\Blog\Models` (#28).

Applications can bind `DiscoverModels` to `ComposerDiscoverModels`, or to their own subclass. The binding applies to automatic discovery and `morph-map:cache`. Existing discovery behavior and configuration remain the defaults.

See the [README](https://github.com/spatie/laravel-morph-map-generator/tree/1.5.0#discovering-models-with-composer) for the binding and wildcard path example. Clear an existing morph map cache after opting in.

### Release scope

Based on 1.4.1, with #28 plus documentation and CI updates. The only additional source correction is a behavior-preserving private return type (`?array` to `array`) required by Psalm; the method already always returns an array or throws.

**Full changelog:** https://github.com/spatie/laravel-morph-map-generator/compare/1.4.1...1.5.0

## 1.4.1 - 2026-08-02

### What's Changed

* Fix tests by @erikn69 in https://github.com/spatie/laravel-morph-map-generator/pull/24
* fix: allow Laravel to handle class loading errors by @erikn69 in https://github.com/spatie/laravel-morph-map-generator/pull/25

**Full Changelog**: https://github.com/spatie/laravel-morph-map-generator/compare/1.4.0...1.4.1

## 1.4.0 - 2026-02-25

Add Laravel 13.x compatibility

## 1.3.1 - 2025-02-06

### What's Changed

* Test PHP 8.4, 8.3 by @erikn69 in https://github.com/spatie/laravel-morph-map-generator/pull/18
* Laravel 12 Support by @erikn69 in https://github.com/spatie/laravel-morph-map-generator/pull/19

**Full Changelog**: https://github.com/spatie/laravel-morph-map-generator/compare/1.3.0...1.3.1

## 1.3.0 - 2024-11-12

### What's Changed

* Register optimize commands by @Riley19280 in https://github.com/spatie/laravel-morph-map-generator/pull/17

### New Contributors

* @Riley19280 made their first contribution in https://github.com/spatie/laravel-morph-map-generator/pull/17

**Full Changelog**: https://github.com/spatie/laravel-morph-map-generator/compare/1.2.1...1.3.0

## 1.2.1 - 2024-02-29

### What's Changed

* Laravel 11 Support by @erikn69 in https://github.com/spatie/laravel-morph-map-generator/pull/15

**Full Changelog**: https://github.com/spatie/laravel-morph-map-generator/compare/1.2.0...1.2.1

## 1.2.0 - 2023-04-28

- Add support for custom morph class resolvers (#13)

## 1.1.0 - 2023-01-14

### What's Changed

- Update .gitattributes by @PaolaRuby in https://github.com/spatie/laravel-morph-map-generator/pull/7
- Update .gitattributes by @angeljqv in https://github.com/spatie/laravel-morph-map-generator/pull/8
- PHP 8.2 Build by @erikn69 in https://github.com/spatie/laravel-morph-map-generator/pull/10
- Refactor tests to Pest by @alexmanase in https://github.com/spatie/laravel-morph-map-generator/pull/11
- Laravel 10.x support by @erikn69 in https://github.com/spatie/laravel-morph-map-generator/pull/12

### New Contributors

- @PaolaRuby made their first contribution in https://github.com/spatie/laravel-morph-map-generator/pull/7
- @angeljqv made their first contribution in https://github.com/spatie/laravel-morph-map-generator/pull/8
- @alexmanase made their first contribution in https://github.com/spatie/laravel-morph-map-generator/pull/11

**Full Changelog**: https://github.com/spatie/laravel-morph-map-generator/compare/1.0.7...1.1.0

## 1.0.7 - 2022-02-01

- Add support for PHP 8.1
- Add support for Laravel 9

## 1.0.6 - 2021-08-19

- fix some issues with caching (#5)

## 1.0.5 - 2021-01-28

- fix a base path default
- fix base path typo (#4)

## 1.0.4 - 2020-11-26

- add support for a base path (#2)

## 1.0.3 - 2020-11-26

- add PHP8 support

## 1.0.2 - 2020-11-20

- update configuration styling

## 1.0.1 - 2020-11-02

- fix for event driven models

## 1.0.0 - 2020-10-30

- initial release
