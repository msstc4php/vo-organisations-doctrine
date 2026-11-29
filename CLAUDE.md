# CLAUDE.md

Guidance for Claude Code in this repository. Deep references live under `.claude/docs/`.

## What this is

`msstc4php/vo-organisations-doctrine`: Doctrine ORM and MongoDB ODM types for `msstc4php/vo-organisations` (company, tax
and business registration numbers). Built on the abstract types of `msstc4php/vo-base-doctrine`. PHP >= 8.4. No Symfony
dependency; `Orm` and `Odm` never see each other (`deptrac.yaml`). Not released yet (0.1.0, types done).

## Common commands

Local install against the sibling checkouts (`../vo-base`, `../vo-base-doctrine`, `../vo-organisations`):
`COMPOSER=composer-local.json composer update --ignore-platform-req=php`. In CI the install is `composer-ci.json`.

`composer-local.json` is gitignored. Create it from `composer-ci.json`: copy the file and add a `repositories` array with path
repositories (`{"type": "path", "url": "../vo-base", "options": {"symlink": true}}`, same for `../vo-base-doctrine` and
`../vo-organisations`) and require `msstc4php/vo-base-doctrine` as `dev-main as 1.3.0`, `msstc4php/vo-base` as
`dev-main as 1.4.0` and `msstc4php/vo-organisations` as `dev-main as 0.1.0`.

- `COMPOSER=composer-local.json make check`, `make test`, `make fix`.
- Infection: `XDEBUG_MODE=coverage vendor/bin/infection --threads=8 --no-interaction --min-msi=75 --min-covered-msi=75`.
- The ODM integration tests need MongoDB (`MONGODB_URI`, default `mongodb://127.0.0.1:27017`) and skip themselves
  otherwise.

## Release order

Push and tag `vo-organisations` `v0.1.0` first. This bridge requires `^0.1` at stable minimum-stability, so CI resolves
only after that tag exists; pushing the bridge earlier fails every job at `composer update`.

## Standard

Tool configuration is byte-identical to the `php84` templates of `msstc4symfony/bundle-standard`; CI's `templates` job
enforces it. Do not edit `.php-cs-fixer.dist.php`, `rector.php`, `phpstan*.neon`, `phpunit.xml.dist`,
`infection.json5`, `Makefile` or `.gitignore` here. The hex layout of that standard does not apply.

## Adding a class of `vo-organisations`

Every non-abstract value object that is a `ValueObject` needs one ORM and one ODM type, named `org_<cc>_<snake_name>`
(for example `org_au_abn`), with a flat country-prefixed class (`Orm\AuAbnType`, `Odm\EuVatNumberType`) because short
names collide. `columnLength()` returns the class's `MAX_LENGTH`; the test samples carry the length as a literal.
Register the type in both `TypeRegistrar`s. Type names and column lengths are frozen per major.
