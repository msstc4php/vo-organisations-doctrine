# Architecture

Two independent branches, no shared code (`deptrac.yaml`: `Orm` and `Odm` have no rules, so neither may see the other;
`tools/check-autoload-isolation.php` and the CI jobs `orm-without-odm` / `odm-without-orm` prove it).

- `src/Orm/*Type.php`: 22 `final` types, flat and country-prefixed (`Orm\AuAbnType`). Each returns the value object's
  `MAX_LENGTH` from `columnLength()`.
- `src/Odm/*Type.php`: 22 types, same names; they name the class only, no length.
- `Orm\TypeRegistrar` / `Odm\TypeRegistrar`: `registerAll()` (idempotent) and `types()`; both list the same keys in the
  same order.
