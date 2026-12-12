# "Let it snow" TYPO3 extension

This TYPO3 extension spreads a bit of wintry vibes for the visitors of the website sitting on the sofa.

It includes the "Let it snow" jQuery plugin written by Fincza András (http://drawain.hu/let-it-snow-jquery-plugin/)

## Requirements

- TYPO3 13.4 (13.4.40 or newer) or 14.3 (14.3.12 or newer)
- PHP 8.2 to 8.5

## Installation

```bash
composer require xitnelat/letitsnow
```

See the [documentation](https://docs.typo3.org/p/xitnelat/letitsnow/main/en-us/) for the configuration and for
the [upgrade to version 2.0](https://docs.typo3.org/p/xitnelat/letitsnow/main/en-us/Upgrade/Index.html).

## Development

### Demo instance

`ddev start` sets up TYPO3 14.3 with a demo page that shows the plugin at
https://letitsnow.ddev.site:4434/. The backend is available at
https://letitsnow.ddev.site:4434/typo3/ with the user `admin` and the password
`Password1!`. Run `ddev typo3-setup --force` to start over with a fresh
instance.

### Tests

All checks and tests run in containers via `Build/Scripts/runTests.sh`, the
same way as in the CI. You only need Docker or Podman:

```bash
# Install the dependencies for TYPO3 14.3 with PHP 8.2
Build/Scripts/runTests.sh -s composerUpdateMax

# Run all static checks, the unit and the functional tests
Build/Scripts/runTests.sh -s checkStatic
Build/Scripts/runTests.sh -s unit
Build/Scripts/runTests.sh -s functional -d mariadb

# Test TYPO3 13.4 with the lowest dependencies; another set of dependencies
# needs a fresh .Build directory
rm -rf .Build
Build/Scripts/runTests.sh -t 13.4 -s composerUpdateMin
Build/Scripts/runTests.sh -t 13.4 -s functional

# Show all options
Build/Scripts/runTests.sh -h
```

Before pushing, run the whole test matrix of the CI locally. It installs every
combination of TYPO3 version, PHP version and lowest or highest dependencies
one after the other and takes several minutes:

```bash
Build/Scripts/runTestMatrix.sh      # add -q to test on SQLite only
```

|                  | URL                                                      |
|------------------|----------------------------------------------------------|
| **Repository:**  | https://github.com/julianhofmann/letitsnow               |
| **Read online:** | https://docs.typo3.org/p/xitnelat/letitsnow/main/en-us/  |
| **TER:**         | https://extensions.typo3.org/extension/letitsnow/        |
