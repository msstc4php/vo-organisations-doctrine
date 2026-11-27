# Conventions

- Type names `org_<cc>_<snake_name>` (for example `org_au_abn`); classes are flat and country-prefixed
  (`Orm\AuAbnType`, `Odm\EuVatNumberType`) because short names collide.
- `tests/Support/Samples.php` carries the literal column length per type, so a changed `MAX_LENGTH` fails
  `StringTypesTest` (the literal length). `ColumnLengthsFollowTheLibraryBoundsTest` only pins `VARCHAR(MAX_LENGTH)`
  and passes on any change of the constant.
- `EveryOrganisationClassHasATypeTest` scans the installed vo-organisations source (the symlinked sibling locally,
  `vendor/` in CI), everything but `Internal\`, and fails when a non-abstract `ValueObject` has no type in either branch.
  The two factories are not value objects and need none.
- ODM types cannot be built directly: tests go through `Type::getType($name)` after `registerAll()`.
