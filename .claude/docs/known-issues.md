# Known issues

- Release order: vo-organisations `v0.1.0` must be pushed and tagged first; until then CI cannot resolve `^0.1`.
- `EU\VatNumber` and `GB\VatNumber` share a short name: the type classes carry the country prefix and the sources alias
  the import (`EuVatNumber`, `GbVatNumber`).
- `MX\LegalEntityRfc` has `Ñ` (2 bytes): `MAX_LENGTH` counts characters; SQLite and MySQL utf8mb4 hold it as
  VARCHAR(12), Oracle and non-UTF-8 SQL Server need character-length semantics (README).
- The registrar tests run `testRegistersEveryTypeAndIsIdempotent` in a separate process: `Type::addType` is global, and
  when an earlier test (for example a `CoversNothing` contract test) registers first, the registrar's `addType` line
  is never attributed to a covering test, which leaves coverage below 100%.
- ODM integration tests skip without MongoDB (`MONGODB_URI`); the ORM ones run on SQLite. Only CI runs the ODM ones.
- The EU VAT sample at the column maximum is `NL123456789B01` (14 characters); other countries are shorter.
- The GB company number has a letter-led sample (`SC123456`) beside the digit-only `00445790`, covering the
  alphanumeric canonical form.
- Nothing is masked: the value objects have no `masked()`. A US EIN is taxpayer information, not a public register entry.
