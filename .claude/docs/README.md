# Internal knowledge base

Engineer notes for `msstc4php/vo-organisations-doctrine`. Team-readable, not user-facing documentation.

## Layout and conventions

- 22 ORM and 22 ODM types, flat and country-prefixed (`Orm\AuAbnType`, `Odm\EuVatNumberType`); names
  `org_<cc>_<snake_name>`. Each ORM type returns the value object's `MAX_LENGTH` from `columnLength()`; ODM types name
  the class only. Both `TypeRegistrar`s list the same keys in the same order.
- `tests/Support/Samples.php` carries the literal length per type, so a changed `MAX_LENGTH` fails
  `ColumnLengthsFollowTheLibraryBoundsTest` and `StringTypesTest`.
- `EveryOrganisationClassHasATypeTest` scans `../vo-organisations/src` (everything but `Internal\`) and fails when a
  non-abstract `ValueObject` has no type in either branch. The two factories are not value objects and need none.

## Facts worth knowing

- `EU\VatNumber` and `GB\VatNumber` share a short name: the type classes carry the country prefix and the sources alias
  the import (`EuVatNumber`, `GbVatNumber`).
- `MX\LegalEntityRfc` has `Ñ` (2 bytes): `MAX_LENGTH` counts characters; SQLite and MySQL utf8mb4 hold it as VARCHAR(12),
  Oracle and non-UTF-8 SQL Server need character-length semantics (README).
- The registrar tests run `testRegistersEveryTypeAndIsIdempotent` in a separate process: `Type::addType` is global, and
  when an earlier test (for example a `CoversNothing` contract test) registers first, the registrar's `addType` line
  is never attributed to a covering test, which leaves coverage below 100%.
- ODM integration tests skip without MongoDB (`MONGODB_URI`); the ORM ones run on SQLite.
- The EU VAT sample at the column maximum is `NL123456789B01` (14 characters); other countries are shorter.

Related: `../vo-organisations/docs/sources/ORGANISATIONS.md`, `../vo-organisations/.claude/docs/`.
