# Contributing

Thank you for helping to improve Vivace.

## Where to contribute

All core packages are developed in this repository. The package repositories (`vivace-project/admin-bundle` and the others) are read-only splits; pull requests opened there are closed automatically. Issues and pull requests belong here.

Packages outside the core (for example `adminlte-theme-bundle` or `messenger-insight-bundle`) live in their own repositories and accept contributions there.

## Branches and versions

`main` holds the next minor release. Maintenance branches (`1.4`, ...) exist only for supported release lines; bug fixes target the oldest supported branch they apply to and are merged upwards. Vivace follows Semantic Versioning: bug fixes in patch releases, compatible features in minor releases, breaking changes only in major releases. All core packages are released together with the same version.

## Pull requests

Keep a pull request focused on one change and include tests. Run the checks of the packages you touched; CI runs them on every pull request:

```bash
cd packages/<package>
composer install
vendor/bin/phpunit
vendor/bin/phpstan analyse
vendor/bin/php-cs-fixer fix --dry-run --diff
```

Commit messages follow the Symfony convention: the affected package in square brackets, then a capitalized, imperative sentence without a trailing period, for example `[AdminBundle] Keep the filter values after batch actions`. The package names are the namespaces: `[AdminBundle]`, `[AdminORMBundle]`, `[BlockBundle]`, `[Exporter]`, `[Form]` and `[Twig]`. A change to several packages names each of them (`[AdminBundle][AdminORMBundle]`), a change to the repository as a whole (CI, documentation, tooling) none. After a blank line, the body explains why, in plain text wrapped at 72 characters, without Markdown headings. The pull request title is the subject of the commit.

Breaking changes and new packages need an RFC first, see [GOVERNANCE.md](GOVERNANCE.md).

## Fixes from Sonata

The core packages started as a fork of six Sonata packages and still share much of their code. A fix made for Sonata can be taken over in a pull request here, like any other change: adapt it to the names of Vivace and to the code as it is now, add a test where one can reach the change, and follow the commit convention above. When the commit takes over code from a Sonata pull request, its body says so and names the author. In any case, a trailer at the end of the message names the pull request, together with the merged commit once there is one:

```text
[AdminBundle] Fix association modal links firing once per opening

<why the change is needed>

Taken from sonata-project/SonataAdminBundle#8442 by <author>.

Sonata-PR: https://github.com/sonata-project/SonataAdminBundle/pull/8442
Sonata-Commit: sonata-project/SonataAdminBundle@<sha>
```

## Trying a change in an application

To try a change in an application before it is released, link your checkout into the application with the [Vivace CLI](https://docs.vivace-project.org/cli/). The CLI expects this repository in a directory named `core` of your workspace, next to the other Vivace repositories you work on:

```bash
vivace dev:link admin-bundle --workspace=~/Projects/vivace
vivace dev:unlink
```

The application then uses `packages/admin-bundle` of your checkout in place of the release, without a change to its `composer.json` or `composer.lock`, and `dev:unlink` switches back. [The development mode](https://docs.vivace-project.org/cli/stable/development-mode.html) explains the details.

## File headers

New PHP files start with:

```php
/*
 * This file is part of the Vivace project.
 *
 * For the full copyright and license information, please view
 * the LICENSE file that was distributed with this source code.
 */
```

Files that originate from the Sonata Project keep their two-part header, including the original copyright line. Never remove or change it.

## Security

Report vulnerabilities privately, see [SECURITY.md](SECURITY.md).
