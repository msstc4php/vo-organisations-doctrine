# Changelog

## [0.1.0] - 2026-11-27

### Added

- 22 ORM and 22 ODM types, one per value object of `msstc4php/vo-organisations` ^0.1, named `org_<cc>_<snake_name>`.
  ORM columns are `VARCHAR(MAX_LENGTH)` of the value object; the canonical unformatted value is stored.
- `Orm\TypeRegistrar` and `Odm\TypeRegistrar` (`registerAll()`, `types()`).
- A contract test that fails when a public value object of vo-organisations has no type.
