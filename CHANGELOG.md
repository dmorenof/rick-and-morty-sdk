# Changelog

## [0.1.1] — 2026-12-03

New package name: `sdk-generator/rick-and-morty-sdk`. The repository moved to the [sdk-generator](https://github.com/sdk-generator) organization; install it with `composer require sdk-generator/rick-and-morty-sdk`. The package declares `replace: dmorenof/rick-and-morty-sdk`, and `dmorenof/rick-and-morty-sdk` is abandoned in favour of the new name. Requires `sdk-generator/sdk-runtime` `^1.15.0` (the new name of `dmorenof/sdk-runtime`). The namespace and the code are unchanged.

## [0.1.0] — 2026-12-03

First version, generated with sdk-generator (commit `b529879`, the work that adds Postman input for real APIs) on sdk-runtime ^1.14.1. Generated from the community Postman collection (unchanged). Checked by static analysis (PHPStan at the maximum level) and against the live service for every request of the collection.
