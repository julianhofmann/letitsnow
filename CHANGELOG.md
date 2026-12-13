# Change log

All notable changes to this project will be documented in this file.
This project adheres to [Semantic Versioning](https://semver.org/).

## 2.0.2

### Changed

- Update the npm development dependencies

### Fixed

- Set the extension version in `ext_emconf.php` and the documentation to the
  released version

## 2.0.0: Support TYPO3 13.4 and 14.3, drop TYPO3 11 and PHP < 8.2

### Added

- Add an upgrade wizard that migrates the plugin to a content element
- Add a functional test for the plugin rendering
- Add Rector, PHPMD and composer-unused and tighten PHPStan to level 9

### Changed

- **Breaking:** Support TYPO3 13.4 and 14.3 only and require PHP 8.2 or newer
- **Breaking:** Register the plugin as its own content element type
  (`letitsnow_letitsnow`) instead of a `list_type`; run the new upgrade wizard
  to migrate existing content elements
- Move the tooling configuration into the `Build/` directory
- Run all checks and tests via `Build/Scripts/runTests.sh` from tea, locally and
  in the CI, and rename the Composer scripts to `check:*` and `fix:*`
- Require at least TYPO3 13.4.40 or 14.3.12
- Update the GitHub workflows and the DDEV configuration
- Set up a TYPO3 demo instance with the plugin on `ddev start`
- Require `typo3/cms-extbase`, `typo3/cms-fluid` and `typo3/cms-install`
  explicitly

### Removed

- Drop support for TYPO3 11 and 12 and for PHP 7.4 to 8.1
- Remove the GitLab CI pipeline, PHP_CodeSniffer and the copy-and-paste
  detector

### Fixed

- Load the stylesheet `letitsnow.css` of the plugin again
- Load the core extension `install` in the functional tests, which the plugin
  depends on

### Documentation

- Move the rendering configuration to `guides.xml`
- Restructure the manual and add an upgrade chapter

## 1.0.2

Last release for TYPO3 11.
