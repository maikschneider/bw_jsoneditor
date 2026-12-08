# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

## [2.2.0] - 2026-12-08

### Changed

- **Editor updated to vanilla-jsoneditor 3.13.1** (from 1.1.2). Text mode gets buttons to expand and collapse all code folds ([#16](https://github.com/maikschneider/bw_jsoneditor/issues/16)).
- **Package metadata.** The extension declares its dependency on `typo3/cms-backend` in `composer.json` and `ext_emconf.php`, and `package.json` is marked private and no longer part of the Composer archive ([#14](https://github.com/maikschneider/bw_jsoneditor/issues/14)).

### Fixed

- **TCA `options` reach the editor.** Only `height` was used and the mode was always `text`; now every option except `height` is passed to the editor as a property, e.g. `'mode' => 'tree'`. Fields without options still open in text mode; fields that already set options get them applied after the update ([#17](https://github.com/maikschneider/bw_jsoneditor/issues/17)).
- **JSON editor in inline records.** On TYPO3 12.4 and 13.4 the editor stayed empty in inline child records that were loaded after the edit form, e.g. when expanding a child or creating a new one ([#3](https://github.com/maikschneider/bw_jsoneditor/issues/3)).

## [2.1.1] - 2026-04-14

### Fixed

- **No example field in installations.** The example `tt_content` field used by the acceptance tests is no longer part of the release archive ([#7](https://github.com/maikschneider/bw_jsoneditor/pull/7)).

## [2.1.0] - 2026-03-01

### Added

- **TYPO3 14 support** ([#6](https://github.com/maikschneider/bw_jsoneditor/pull/6)).

## [2.0.0] - 2024-10-28

### Added

- **TYPO3 13 support** ([#2](https://github.com/maikschneider/bw_jsoneditor/pull/2)).

### Changed

- **New editor.** The extension uses [svelte-jsoneditor](https://github.com/josdejong/svelte-jsoneditor) instead of the previous jsoneditor.

[Unreleased]: https://github.com/maikschneider/bw_jsoneditor/compare/2.2.0...HEAD
[2.2.0]: https://github.com/maikschneider/bw_jsoneditor/compare/2.1.1...2.2.0
[2.1.1]: https://github.com/maikschneider/bw_jsoneditor/compare/2.1.0...2.1.1
[2.1.0]: https://github.com/maikschneider/bw_jsoneditor/compare/2.0.0...2.1.0
[2.0.0]: https://github.com/maikschneider/bw_jsoneditor/compare/v1.1.0...2.0.0
