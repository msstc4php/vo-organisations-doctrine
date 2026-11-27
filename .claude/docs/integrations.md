# Integrations

- `msstc4php/vo-organisations ^0.1` (`dev-main as 0.1.0` in `composer-ci.json`) and `msstc4php/vo-base-doctrine ^1.3`
  (abstract types); `vo-base` comes in transitively. `doctrine/dbal` (ORM) or `doctrine/mongodb-odm` (ODM) is the
  application's.
- Types: one per non-abstract `ValueObject` of vo-organisations (table in the README). The two factories are not mapped.
- Release order: tag and push vo-organisations `v0.1.0` before pushing or tagging this bridge. `composer.json` and
  `composer-ci.json` require `^0.1` at stable minimum-stability, so every CI job (`check`, `phpunit`, `bc-check`,
  `infection`, `minimal`, `orm-without-odm`, `odm-without-orm`) fails at `composer update` until that tag exists.
- Symfony: map `TypeRegistrar::types()` under `doctrine.dbal.types` (ORM) or the top-level `doctrine_mongodb.types`
  (ODM); there is no `doctrine_mongodb.odm` node.
