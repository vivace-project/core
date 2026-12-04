# Vivace

**Built to evolve.** Vivace is a lean, independent open-source ecosystem for Symfony, built from selected components of the [Sonata Project](https://github.com/sonata-project) and maintained for the long term. Its core is an admin framework for complex, extensible administration interfaces.

This is the monorepo of the Vivace Core. All development happens here; every package is split automatically into its own read-only repository and published on Packagist from there.

## Packages

| Package | Directory | Origin |
|---|---|---|
| `vivace-project/admin-bundle` | [packages/admin-bundle](packages/admin-bundle) | [`sonata-project/admin-bundle`](https://github.com/sonata-project/SonataAdminBundle) 4.x |
| `vivace-project/admin-orm-bundle` | [packages/admin-orm-bundle](packages/admin-orm-bundle) | [`sonata-project/doctrine-orm-admin-bundle`](https://github.com/sonata-project/SonataDoctrineORMAdminBundle) 4.x |
| `vivace-project/block-bundle` | [packages/block-bundle](packages/block-bundle) | [`sonata-project/block-bundle`](https://github.com/sonata-project/SonataBlockBundle) 5.x |
| `vivace-project/exporter` | [packages/exporter](packages/exporter) | [`sonata-project/exporter`](https://github.com/sonata-project/exporter) 3.x |
| `vivace-project/form-extensions` | [packages/form-extensions](packages/form-extensions) | [`sonata-project/form-extensions`](https://github.com/sonata-project/form-extensions) 2.x |
| `vivace-project/twig-extensions` | [packages/twig-extensions](packages/twig-extensions) | [`sonata-project/twig-extensions`](https://github.com/sonata-project/twig-extensions) 2.x |

## Requirements

PHP 8.2 or newer, Symfony 7.4 LTS or 8.x.

## Documentation

Every package has its documentation in its directory (`packages/<package>/doc/`), published at
[docs.vivace-project.org](https://docs.vivace-project.org/).

## Origin

Vivace started from unmodified snapshots of the Sonata Project packages below, each a release or a commit of its maintained branch. The first commit of this repository contains them byte for byte; everything after that is a regular, reviewable commit. Each package tree in that commit is identical to the original tree: `git rev-parse "$(git rev-list --max-parents=0 HEAD):packages/<package>"` prints the tree listed here. The complete history of the original repositories is archived in [vivace-project/sonata-archive](https://github.com/vivace-project/sonata-archive) under refs prefixed with the original repository name.

| Vivace package | Original package | Version | Commit | Tree |
|---|---|---|---|---|
| `vivace-project/admin-bundle` | [`sonata-project/admin-bundle`](https://github.com/sonata-project/SonataAdminBundle) | `4.x` | `d06a15ee23345cee13706af44928ae14c09a61b0` | `756867a3e627543dc415265adc892c88b5aa5b1a` |
| `vivace-project/admin-orm-bundle` | [`sonata-project/doctrine-orm-admin-bundle`](https://github.com/sonata-project/SonataDoctrineORMAdminBundle) | `4.x` | `684ad311c1f5ef83b4722aaf0d25baaf3313c14a` | `577013556a161c5335c94cdd5e9d85df439cf176` |
| `vivace-project/block-bundle` | [`sonata-project/block-bundle`](https://github.com/sonata-project/SonataBlockBundle) | `5.x` | `0db18d8dd0f1e0cdb44fd15ef13cc65d9b0b81db` | `86d36a9dd7ad4dfe5f34a5503097571885370db6` |
| `vivace-project/exporter` | [`sonata-project/exporter`](https://github.com/sonata-project/exporter) | `3.x` | `da67903128aa600f90ea23df5530fe4f206d5243` | `29c3f257e0fb60f4cf3ff450ccc7fed7a5d3fefb` |
| `vivace-project/form-extensions` | [`sonata-project/form-extensions`](https://github.com/sonata-project/form-extensions) | `2.x` | `f306639dd4585b2f44e7a6df7f7c81dc58d09bbe` | `d2d5e21a9591afa40ff21010b6d6f9007b262e67` |
| `vivace-project/twig-extensions` | [`sonata-project/twig-extensions`](https://github.com/sonata-project/twig-extensions) | `2.x` | `b04858508828931d70e91db90fe4f082de5cbb23` | `cb09027e53ec4af1e496505deec67e128a624ad6` |

Vivace is not the official successor of Sonata. We are grateful to Thomas Rabaix and all Sonata contributors.

## Contributing and security

See [CONTRIBUTING.md](CONTRIBUTING.md), [GOVERNANCE.md](GOVERNANCE.md) and [SECURITY.md](SECURITY.md).

## License

The files of this repository are released under the MIT License, see [LICENSE](LICENSE): Copyright (c) 2026 [Byteworks GmbH](https://byteworks.ch). Every package has its own `LICENSE` file, also MIT: Copyright (c) 2026 [Byteworks GmbH](https://byteworks.ch) for Vivace's own contributions and Copyright (c) 2010 Thomas Rabaix for the code that originates from the Sonata Project.
