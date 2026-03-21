# CRUD Vendas API

[🇺🇸 English](./README.en.md) | [🇧🇷 Português](./README.pt-BR.md)

REST API for commercial management with token-based authentication, ability-based authorization, and full CRUD for companies, customers, suppliers, and products.

## Summary

- [Overview](#overview)
- [API Goal](#api-goal)
- [Architecture and Patterns](#architecture-and-patterns)
- [Technologies and Libraries](#technologies-and-libraries)
- [Folder Structure](#folder-structure)
- [Business Modules](#business-modules)
- [Request Flow](#request-flow)
- [Authentication and Permissions](#authentication-and-permissions)
- [Endpoints](#endpoints)
- [How to Run the Project](#how-to-run-the-project)
- [Useful Commands](#useful-commands)
- [Tests](#tests)
- [API Documentation](#api-documentation)
- [Code Quality Standards](#code-quality-standards)
- [Troubleshooting](#troubleshooting)

## Overview

This project implements a versioned API at `/api/v1` focused on:

- secure authentication with Laravel Sanctum;
- token ability-based authorization;
- domain-based modular architecture (`app/Modules`);
- layered responsibility separation;
- standardized input/output through FormRequests, DTOs, and Resources.

## API Goal

Provide a solid foundation for a sales system with initial operations:

- login, authenticated user context retrieval, and logout;
- companies CRUD;
- customers CRUD;
- suppliers CRUD;
- products CRUD;
- initial API status endpoint.

This base is structured to scale with new domains such as orders, sales, stock, and reports.

## Architecture and Patterns

### Layered architecture

- **Presentation (Controllers):** receives HTTP requests, delegates to Services, and returns responses.
- **Application (Services):** centralizes business rules and orchestrates flow.
- **Domain (Models/DTOs):** represents business entities and data contracts.
- **Infrastructure (Repositories):** encapsulates persistence and queries through Eloquent.

### Applied patterns

- **Service Layer:** business rules outside Controllers.
- **Repository Pattern:** Services depend on contracts, not concrete implementations.
- **DTO Pattern:** typed data transfer between layers.
- **Resource Pattern:** standardized API response serialization.
- **Middleware + Policies:** authentication and authorization security.
- **Modular DDD:** business context organization under `Modules`.

## Technologies and Libraries

### Backend

- PHP 8.2+
- Laravel 12
- Laravel Sanctum
- Mews Purifier
- DeDoc Scramble (OpenAPI/Docs)

### Quality and testing

- Pest
- PHPUnit
- Mockery
- Laravel Pint

## Folder Structure

```text
app/
├─ Http/
│  └─ Middleware/
├─ Modules/
│  ├─ Auth/
│  ├─ Home/
│  ├─ Companies/
│  ├─ Customers/
│  ├─ Suppliers/
│  └─ Products/
├─ Providers/
└─ Shared/
   ├─ Repositories/
   ├─ Resources/
   └─ Services/

routes/
├─ api.php
└─ modules/
   ├─ auth.php
   ├─ home.php
   ├─ companies.php
   ├─ customers.php
   ├─ suppliers.php
   └─ products.php

database/
├─ migrations/
├─ factories/
└─ seeders/

tests/
├─ Feature/
└─ Unit/
```

## Business Modules

### Auth

- Login with Sanctum token issuance.
- `/auth/me` endpoint for authenticated user context.
- Logout with current token revocation.

### Home

- Simple endpoint for API status and metadata.

### Companies

- Companies CRUD.
- Relationship base for customers, suppliers, and products.

### Customers

- Customers CRUD linked to a company.

### Suppliers

- Suppliers CRUD linked to a company.

### Products

- Products CRUD with company link and optional supplier.
- Payload sanitization applied in Service before persistence.

### Shared

- Reusable `CrudService` for list/create/show/update/delete.
- Shared repository abstractions.
- Cross-cutting services such as sanitization.

## Request Flow

Standard flow for a protected endpoint:

1. route receives request with `auth:sanctum` and `check.permission`.
2. FormRequest validates input.
3. Controller maps payload into DTO.
4. Service applies business rules.
5. Service uses Repository Interface.
6. Eloquent Repository performs persistence/query.
7. Controller returns Resource with standardized payload.

## Authentication and Permissions

### Authentication

- Bearer token via Sanctum.
- Login issues token with abilities.
- Authenticated endpoints require header:

```bash
Authorization: Bearer {your_token}
```

### Authorization

`check.permission` middleware validates token abilities, for example:

- `companies.read`
- `companies.write`
- `customers.read`
- `customers.write`
- `suppliers.read`
- `suppliers.write`
- `products.read`
- `products.write`
- `docs.read`

## Endpoints

Suggested local base URL: `http://127.0.0.1:8000/api/v1`

### Authentication

- `POST /auth/login`
- `GET /auth/me`
- `POST /auth/logout`

### Home

- `GET /home`

### Companies

- `GET /companies`
- `POST /companies`
- `GET /companies/{company}`
- `PUT /companies/{company}`
- `PATCH /companies/{company}`
- `DELETE /companies/{company}`

### Customers

- `GET /customers`
- `POST /customers`
- `GET /customers/{customer}`
- `PUT /customers/{customer}`
- `PATCH /customers/{customer}`
- `DELETE /customers/{customer}`

### Suppliers

- `GET /suppliers`
- `POST /suppliers`
- `GET /suppliers/{supplier}`
- `PUT /suppliers/{supplier}`
- `PATCH /suppliers/{supplier}`
- `DELETE /suppliers/{supplier}`

### Products

- `GET /products`
- `POST /products`
- `GET /products/{product}`
- `PUT /products/{product}`
- `PATCH /products/{product}`
- `DELETE /products/{product}`

## How to Run the Project

## Prerequisites

- PHP 8.2+
- Composer
- SQLite (default) or MySQL/PostgreSQL

## Installation

1) Install PHP dependencies:

```bash
composer install
```

2) Create environment file:

```bash
cp .env.example .env
```

On Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

3) Generate application key:

```bash
php artisan key:generate
```

4) Create local SQLite database file (optional when using SQLite):

```bash
php -r "file_exists('database/database.sqlite') || touch('database/database.sqlite');"
```

5) Run migrations:

```bash
php artisan migrate
```

## Development Run

Run local API:

```bash
php artisan serve
```

Process queue (when async jobs exist):

```bash
php artisan queue:listen --tries=1 --timeout=0
```

## Useful Commands

- List routes:

```bash
php artisan route:list
```

- Clear config cache:

```bash
php artisan config:clear
```

- Run PHP formatter:

```bash
./vendor/bin/pint
```

On Windows PowerShell:

```powershell
.\vendor\bin\pint
```

## Tests

Run full suite:

```bash
composer test
```

Or directly:

```bash
php artisan test
```

## API Documentation

This project uses DeDoc Scramble for OpenAPI documentation.

- Local UI: `/docs/api`
- OpenAPI JSON export: `/api.json`

In local environment, access is open. Outside local, docs are protected by middleware and `docs.read` ability.

## Code Quality Standards

- `declare(strict_types=1);` in PHP files.
- Controllers without business rules.
- Services with business logic.
- Repositories for persistence.
- DTOs for typed contracts.
- FormRequests for validation.
- Resources for output serialization.
- Test coverage in Feature and Unit.

## Troubleshooting

### 401 on protected routes

- verify if Bearer token was sent;
- verify if token was revoked;
- verify if route requires Sanctum authentication.

### 403 permission error

- verify required ability (`*.read` or `*.write`);
- validate route `check.permission` middleware.

### Database error

- validate `.env` configuration;
- run `php artisan migrate`;
- check if SQLite file exists when `DB_CONNECTION=sqlite`.

### `/docs/api` not available

- verify docs environment and middleware;
- validate `docs.read` ability when not in local environment.
