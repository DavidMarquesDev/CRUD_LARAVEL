Project Rules (Reference Guide)

Purpose
- This document is a coding reference for this repository.
- It guides decisions for new implementations, fixes, refactors, and code reviews.
- These rules are a practical baseline, not a rigid blocker, unless explicitly required by task scope.

Stack and Runtime Source of Truth
- Framework: Laravel 12 (`laravel/framework ^12.0`).
- PHP: 8.2 (`php ^8.2`).
- API auth: Laravel Sanctum.
- API docs: Scramble (`dedoc/scramble`).
- Testing: Pest as primary style, running on PHPUnit.
- Formatter: Laravel Pint (PSR-12 aligned).

Architecture and Layering
- Keep module-first organization under `app/Modules/*`.
- Preserve thin controllers:
  - Receive request.
  - Delegate to service.
  - Return JSON/Resource response.
- Keep business rules in Services.
- Keep persistence and query details in Repositories.
- Keep data transfer between layers via DTOs.
- Keep response formatting via Resources.
- Keep authorization in middleware/policies/gates.
- Depend on interfaces in Services when contracts exist (DIP).

Current Structure Conventions
- Follow existing module paths:
  - `Controllers/<Context>`
  - `Services/<Context>`
  - `Repositories/Contracts/<Context>`
  - `Repositories/Eloquent/<Context>`
  - `DTOs/<Context>`
  - `Requests/<Context>`
  - `Resources/<Context>`
  - `Policies/<Context>`
- Keep one class per file.
- Keep `declare(strict_types=1);` immediately after `<?php`.
- Use imports at top; avoid inline FQCN.

API and HTTP Rules
- Validate input via FormRequest whenever endpoint already follows that pattern.
- For simple pagination/filter params, controller-level validation is acceptable if already used by module.
- Return consistent payload shape:
  - `success` (bool)
  - `data` (object|array|null)
  - `message` (string, optional)
  - `meta` (pagination/context, when applicable)
- Use proper status codes:
  - `200` success read/update/delete with body
  - `201` resource creation
  - `401` unauthenticated
  - `403` authenticated but forbidden
  - `404` resource not found
  - `409` conflict
  - `422` validation/business semantic errors
  - `500` unexpected server error
- Public endpoints should use rate limit middleware.

Language and Documentation Standard
- Use English for:
  - User-facing API messages.
  - Test descriptions.
  - New docblocks and endpoint descriptions.
- Keep documentation language consistent within the same file.
- For public controllers and complex methods, provide complete docblocks with:
  - Clear behavior description.
  - `@param`, `@return`, `@throws`.
  - `@example` when behavior/contract is non-trivial.
  - `@author`.

Data Access and Performance
- Prefer Eloquent models over raw query builder when possible.
- Select only needed columns.
- Use eager loading (`with`) to avoid N+1.
- Use pagination for list endpoints.
- Prefer `exists()` when only existence is needed.
- Avoid duplicated ordering logic between Service and Repository.

Security and Error Handling
- Never trust raw request data without validation.
- Keep sensitive logic protected by `auth:sanctum` and permission middleware.
- Use specific exceptions for business failures.
- Keep error responses predictable and client-friendly.
- Log critical failures with context (without leaking secrets).

Event-Driven Guidance
- For asynchronous or cross-cutting side effects, prefer Events/Listeners.
- Keep synchronous core transaction in Service; dispatch events for secondary actions.

Testing and Quality Gates
- Write/maintain tests for changed behavior:
  - Service/business flow tests.
  - Endpoint auth/permission tests for protected routes.
  - Success and failure paths.
- Prefer deterministic tests (no hardcoded FK assumptions).
- Run quality checks on changed scope:
  - `vendor/bin/pint --test <changed-files>`
  - `composer test`
- If static analysis is configured in the workspace, run it before merge.

Merge and Conflict Resolution
- During conflict resolution:
  - Keep both changes when complementary.
  - If mutually exclusive, keep the option that best preserves architecture and project patterns.
- After conflict resolution, re-run formatting and relevant tests.

PR and Review Checklist (Practical)
- Layer separation preserved (Controller vs Service vs Repository).
- Contracts/interfaces respected where available.
- Validation and authorization applied correctly.
- API response contract and HTTP status codes coherent.
- English messages/docblocks consistent.
- Tests updated for new/changed behavior.
- Formatting and checks passing.
