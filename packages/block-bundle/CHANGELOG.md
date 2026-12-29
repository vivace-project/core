# Changelog

The changes of `vivace-project/block-bundle` by release. The packages of Vivace Core are developed in
[vivace-project/core](https://github.com/vivace-project/core) and released together.

## 1.1.0

### Added

- Add the optional constructor arguments `maxFeedSize`, `maxFetchDuration` and `httpClient` to `RssBlockService` ([5206b68](https://github.com/vivace-project/core/commit/5206b680540411c6853bf295c55adf1528a69808))
- Add the optional constructor argument `maxNestingLevel` to `BlockRenderer` ([94b8444](https://github.com/vivace-project/core/commit/94b844438b8fc71a811c5fe05640ff9ba2564d84))
- Add `BlockHelper::reset()` to clear the collected traces ([cecff9f](https://github.com/vivace-project/core/commit/cecff9f0296c164a15affe33be6bfaabd50d7d0b))
- Add the optional constructor argument `debug` to `InlineRenderer` ([96b8bae](https://github.com/vivace-project/core/commit/96b8bae330248e9075776785f5b49e195f8b7b16))

### Changed

- Fetch only http and https URLs in the RSS block, ignore other URLs such as local paths and stream wrappers, and reject them in `validate()` ([e1155d8](https://github.com/vivace-project/core/commit/e1155d854620912771f32e7ea3582fb04079a688))
- Download RSS feeds with symfony/http-client ([5206b68](https://github.com/vivace-project/core/commit/5206b680540411c6853bf295c55adf1528a69808))
- Limit the download of an RSS feed to 2 MB, 5 seconds and 5 redirects ([5206b68](https://github.com/vivace-project/core/commit/5206b680540411c6853bf295c55adf1528a69808))
- Show the exception message of the `inline` exception renderer only in debug mode ([96b8bae](https://github.com/vivace-project/core/commit/96b8bae330248e9075776785f5b49e195f8b7b16))
- Require twig/twig 3.27 or newer ([33a1b41](https://github.com/vivace-project/core/commit/33a1b4146f2af38274104db09752d1881d0e707f))
- Exclude Twig versions with known security advisories, including CVE-2022-39261 ([33a1b41](https://github.com/vivace-project/core/commit/33a1b4146f2af38274104db09752d1881d0e707f))

### Fixed

- Stop rendering a block inside itself or nested more than 50 levels deep and pass the error to the exception strategy instead of crashing ([94b8444](https://github.com/vivace-project/core/commit/94b844438b8fc71a811c5fe05640ff9ba2564d84))
- Skip blocks that are their own ancestors in `RecursiveBlockIteratorIterator` instead of looping forever ([94b8444](https://github.com/vivace-project/core/commit/94b844438b8fc71a811c5fe05640ff9ba2564d84))
- Respect the templates configured in `vivace_block.blocks.{id}.templates` in the template block ([0cea4a4](https://github.com/vivace-project/core/commit/0cea4a48251e285da89e5cb2fc91c73074a066d3))
- Reset `BlockHelper` between requests, so that its memory does not grow in long-running processes ([cecff9f](https://github.com/vivace-project/core/commit/cecff9f0296c164a15affe33be6bfaabd50d7d0b))
- Fix the exception "has no stopwatch event to stop" when nested blocks have the same id or no id ([57f44de](https://github.com/vivace-project/core/commit/57f44deb123505b74f16b09ba79d708d09767a1e))
- Pass the errors of broken stored blocks, for example with a removed block service, to the exception strategy instead of failing the whole page ([c3a7f8c](https://github.com/vivace-project/core/commit/c3a7f8c091a44da975aeeb28cfd279955b11eee0))
- Keep validating blocks after a block service threw an `\Error` during validation ([63563de](https://github.com/vivace-project/core/commit/63563de68853cbcfb032d81663083900a50ed8eb))
- Register the block data collector only in debug mode when `profiler.enabled` is not configured ([340f318](https://github.com/vivace-project/core/commit/340f3180f75e0aed9ea135229939e36277f1a95e))
- Collect no traces of blocks in `BlockHelper` when the profiler is disabled ([340f318](https://github.com/vivace-project/core/commit/340f3180f75e0aed9ea135229939e36277f1a95e))
- Let the settings configured in `vivace_block.blocks` and `vivace_block.blocks_by_class` override the defaults of the block service ([fcd7215](https://github.com/vivace-project/core/commit/fcd7215174912a18b48f53569d2aebe40a408f36))
- Apply the contexts configured in `vivace_block.blocks.{id}.contexts` to tagged block services ([3e72006](https://github.com/vivace-project/core/commit/3e72006d574abb4c133f5b7558734b6e2f8aa13e))
- Fix the template of the `inline_debug` exception renderer, which failed because the exception template of TwigBundle no longer exists ([8842610](https://github.com/vivace-project/core/commit/8842610af09478f1d412f2c77ac70b147bbd9186))

### Security

- Render the description of RSS feed items as text and link their title only to http and https URLs ([b97016e](https://github.com/vivace-project/core/commit/b97016e9b7499e859c8a776d2b47c4afff2d9928))

### Documentation

- Bring the documentation in line with the fixed code ([58ec943](https://github.com/vivace-project/core/commit/58ec94389b962ad58f7aa2ad4a61f3d0405862e0))

<!-- release:changelog dbd472a45344979c2de4324d5592160b95316407 -->

## 1.0.0

First release.

<!-- release:changelog 39cc53f65d83186c31920505e77f532cfd70327a -->
