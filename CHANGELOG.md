# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [1.0.4] - 2026-08-31

### Added

- Container-aware attribute resolution. Constructor parameters tagged with an attribute
  implementing `Cake\AttributeResolver\Container\ResolvableAttributeInterface` now resolve
  their dependency through the attribute's `resolve()` method when the container
  builds a service. This enables DI-driven attributes.
- `Cake\AttributeResolver\Container\AttributeResolvingContainer` — a
  `League\Container\ReflectionContainer` delegate that augments framework
  autowiring with attribute-driven parameter resolution.
  Register it via `Container::delegate()` so attribute
  resolution hooks into `Container::get()`/`make()` without modifying framework core.
- `Cake\AttributeResolver\Container\AttributeBuilder` — builds a class resolving constructor
  parameters through attributes first, then by type autowiring, default value, or name lookup.
- `Cake\AttributeResolver\Container\ResolvableAttributeInterface` — the contract attributes
  implement to resolve a constructor parameter into a dependency.

### Changed

- `league/container` is now a direct dependency (previously only available transitively via
  `cakephp/core`).

## [1.0.3] - 2026-08-16

### Added

- Console commands: `attributes list`, `attributes inspect`, `attributes warm` added.

### Fixed

- `Scanner` no longer traverses the full plugin tree. Each plugin base path is now scoped
  to its `src/` directory (`src/`-prefixed patterns are rewritten accordingly), so plugin
  `vendor`, `build`, `tests` and `tmp` directories are skipped. Scan time is reduced
  roughly 3x.
- `Scanner` de-duplicates files by real path in `scanAll()`, preventing duplicate
  attributes when the same physical files are reachable through multiple base paths
  (path-repository symlinks / junctions).
- `Scanner::resolveBasePaths()` de-duplicates base paths by real path, so a plugin
  whose vendor install path is a symlink to the local `plugins/` directory is traversed once instead of twice.

## [1.0.1] - 2026-08-16

### Fixed

- `Parser::getClassNamesFromTokens()` no longer misidentifies class declarations when
  attribute arguments contain `::class` references or `class:` named arguments. Both
  produce `T_CLASS` tokens that were mistaken for a class declaration, causing the
  parser to capture the following `T_STRING` (e.g. an imported class or an attribute
  name) as the class name and skip the whole file.

## [1.0.0] - 2026-08-01

### Added

- Initial release: PHP attribute discovery and resolution for CakePHP applications.
- `AttributeResolver` with static configuration and fluent `AttributeCollection` filters
  (`withAttribute`, `withClassName`, `withNamespace`, `withTargetType`, `withPlugin`).
- `Scanner` (glob-based source scanning across the app and loaded plugins) and `Parser`
  (token + reflection based attribute extraction).
- `AttributeCache` with optional file validation (`validateFiles`) and PhpEngine support.
