# Internal knowledge base

Engineer notes for `msstc4php/vo-organisations-doctrine`. Team-readable, not user-facing documentation.

## Scaffold facts (Task 1)

- The `TypeRegistrar`s are empty until the types arrive; with no types `registerAll()` has a `foreach ([])` mutant that
  no test can kill, so the Infection MSI gate (75) is below target (66.67%) until the first types exist.
- Type names are `org_<cc>_<snake_name>`; the registrar test already pins the `org_` prefix.

Related: `../vo-organisations/docs/sources/ORGANISATIONS.md`, `../vo-organisations/.claude/docs/`.
