# vivace-project/block-bundle

> [!IMPORTANT]
> **Read-only repository.** This is an automatic split of `packages/block-bundle` from
> [vivace-project/core](https://github.com/vivace-project/core). Please open issues
> and pull requests there.

Block infrastructure for Symfony applications, used by the Vivace admin.

`vivace-project/block-bundle` is part of [Vivace](https://vivace-project.org/), a lean, independent open-source ecosystem for Symfony, built from selected Sonata components and maintained for the long term. It is developed in the monorepo [vivace-project/core](https://github.com/vivace-project/core), in the directory `packages/block-bundle`.

## Installation

```bash
composer require vivace-project/block-bundle
```

## Documentation

Read the documentation at [docs.vivace-project.org](https://docs.vivace-project.org/block-bundle/) or in
[`doc/`](doc/index.rst).

## Contributing and security

Issues and pull requests belong in [vivace-project/core](https://github.com/vivace-project/core), see [CONTRIBUTING.md](CONTRIBUTING.md). Please report security issues privately, see [.github/SECURITY.md](.github/SECURITY.md).

## Origin

`vivace-project/block-bundle` is derived from the Sonata Project package [`sonata-project/block-bundle`](https://github.com/sonata-project/SonataBlockBundle). The first commit of [vivace-project/core](https://github.com/vivace-project/core) contains it at the commit below byte for byte; every later change is a regular, reviewable commit. The complete history of the original repository is archived in [vivace-project/sonata-archive](https://github.com/vivace-project/sonata-archive) under the refs `SonataBlockBundle/*`.

| Original package | Version | Commit | Tree |
|---|---|---|---|
| [`sonata-project/block-bundle`](https://github.com/sonata-project/SonataBlockBundle) | `5.x` | `0db18d8dd0f1e0cdb44fd15ef13cc65d9b0b81db` | `86d36a9dd7ad4dfe5f34a5503097571885370db6` |

In a clone of vivace-project/core, `git rev-parse "$(git rev-list --max-parents=0 HEAD):packages/block-bundle"` prints the tree above.

## License

Released under the MIT License, see [LICENSE](LICENSE): Copyright (c) 2026 [Byteworks GmbH](https://byteworks.ch) for Vivace's own contributions and Copyright (c) 2010 Thomas Rabaix for the code that originates from the Sonata Project.
