# CRUD Vendas API

[🇺🇸 English](./README.en.md) | 🇧🇷 Português

API REST para gestão comercial com autenticação por token, autorização por abilities e CRUD completo de empresas, clientes, fornecedores e produtos.

## Sumário

- [Visão Geral](#visão-geral)
- [Objetivo da API](#objetivo-da-api)
- [Arquitetura e Padrões](#arquitetura-e-padrões)
- [Tecnologias e Bibliotecas](#tecnologias-e-bibliotecas)
- [Estrutura de Pastas](#estrutura-de-pastas)
- [Módulos de Negócio](#módulos-de-negócio)
- [Fluxo de Requisição](#fluxo-de-requisição)
- [Autenticação e Permissões](#autenticação-e-permissões)
- [Endpoints](#endpoints)
- [Como Rodar o Projeto](#como-rodar-o-projeto)
- [Comandos Úteis](#comandos-úteis)
- [Testes](#testes)
- [Documentação da API](#documentação-da-api)
- [Padrões de Código e Qualidade](#padrões-de-código-e-qualidade)
- [Troubleshooting](#troubleshooting)

## Visão Geral

O projeto implementa uma API versionada em `/api/v1` com foco em:

- autenticação segura com Laravel Sanctum;
- autorização por abilities de token;
- arquitetura modular por domínio (`app/Modules`);
- separação de responsabilidades por camadas;
- padronização de entrada e saída de dados via FormRequests, DTOs e Resources.

## Objetivo da API

Fornecer base sólida para um sistema de vendas, com operações iniciais:

- login, leitura de usuário autenticado e logout;
- CRUD de empresas;
- CRUD de clientes;
- CRUD de fornecedores;
- CRUD de produtos;
- endpoint de status inicial da aplicação.

Essa base foi estruturada para escalar com novos domínios como pedidos, vendas, estoque e relatórios.

## Arquitetura e Padrões

### Arquitetura em camadas

- **Apresentação (Controllers):** recebe requisição HTTP, delega para Service e retorna resposta.
- **Aplicação (Services):** centraliza regras de negócio e orquestra o fluxo.
- **Domínio (Models/DTOs):** representa entidades de negócio e contratos de dados.
- **Infraestrutura (Repositories):** encapsula persistência e queries via Eloquent.

### Padrões aplicados

- **Service Layer:** regras de negócio fora dos Controllers.
- **Repository Pattern:** Services dependem de contratos e não de implementação concreta.
- **DTO Pattern:** transporte tipado de dados entre camadas.
- **Resource Pattern:** serialização padronizada de resposta da API.
- **Middleware + Policies:** segurança por autenticação e autorização.
- **DDD modular:** organização por contexto de negócio em `Modules`.

## Tecnologias e Bibliotecas

### Backend

- PHP 8.2+
- Laravel 12
- Laravel Sanctum
- Mews Purifier
- DeDoc Scramble (OpenAPI/Docs)

### Qualidade e testes

- Pest
- PHPUnit
- Mockery
- Laravel Pint

## Estrutura de Pastas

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

## Módulos de Negócio

### Auth

- Login com emissão de token Sanctum.
- Endpoint `/auth/me` para contexto do usuário autenticado.
- Logout com revogação do token atual.

### Home

- Endpoint simples para metadados e status da API.

### Companies

- CRUD de empresas.
- Base de relacionamento para clientes, fornecedores e produtos.

### Customers

- CRUD de clientes vinculados à empresa.

### Suppliers

- CRUD de fornecedores vinculados à empresa.

### Products

- CRUD de produtos com vínculo de empresa e fornecedor opcional.
- Sanitização de payload aplicada no Service antes de persistir.

### Shared

- `CrudService` reutilizável para list/create/show/update/delete.
- abstrações de repositório compartilhadas.
- serviços transversais como sanitização.

## Fluxo de Requisição

Fluxo padrão de um endpoint protegido:

1. rota recebe requisição com `auth:sanctum` e `check.permission`.
2. FormRequest valida entrada.
3. Controller converte payload em DTO.
4. Service aplica regras de negócio.
5. Service usa Repository Interface.
6. Repository Eloquent executa persistência/consulta.
7. Controller retorna Resource em payload padronizado.

## Autenticação e Permissões

### Autenticação

- Token Bearer via Sanctum.
- Login emite token com abilities.
- Endpoints autenticados exigem header:

```bash
Authorization: Bearer {seu_token}
```

### Autorização

Middleware `check.permission` valida abilities do token, por exemplo:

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

Base URL local sugerida: `http://127.0.0.1:8000/api/v1`

### Autenticação

- `POST /auth/login`
- `GET /auth/me`
- `POST /auth/logout`

### Home

- `GET /home`

### Empresas

- `GET /companies`
- `POST /companies`
- `GET /companies/{company}`
- `PUT /companies/{company}`
- `PATCH /companies/{company}`
- `DELETE /companies/{company}`

### Clientes

- `GET /customers`
- `POST /customers`
- `GET /customers/{customer}`
- `PUT /customers/{customer}`
- `PATCH /customers/{customer}`
- `DELETE /customers/{customer}`

### Fornecedores

- `GET /suppliers`
- `POST /suppliers`
- `GET /suppliers/{supplier}`
- `PUT /suppliers/{supplier}`
- `PATCH /suppliers/{supplier}`
- `DELETE /suppliers/{supplier}`

### Produtos

- `GET /products`
- `POST /products`
- `GET /products/{product}`
- `PUT /products/{product}`
- `PATCH /products/{product}`
- `DELETE /products/{product}`

## Como Rodar o Projeto

## Pré-requisitos

- PHP 8.2+
- Composer
- SQLite (padrão) ou MySQL/PostgreSQL

## Instalação

1) Instalar dependências PHP:

```bash
composer install
```

2) Criar arquivo de ambiente:

```bash
cp .env.example .env
```

No Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

3) Gerar chave da aplicação:

```bash
php artisan key:generate
```

4) Criar banco SQLite local (opcional se usar SQLite):

```bash
php -r "file_exists('database/database.sqlite') || touch('database/database.sqlite');"
```

5) Rodar migrações:

```bash
php artisan migrate
```

## Execução em desenvolvimento

Rodar API local:

```bash
php artisan serve
```

Processar fila (quando houver jobs assíncronos):

```bash
php artisan queue:listen --tries=1 --timeout=0
```

## Comandos Úteis

- Listar rotas:

```bash
php artisan route:list
```

- Limpar cache de config:

```bash
php artisan config:clear
```

- Rodar formatter PHP:

```bash
./vendor/bin/pint
```

No Windows PowerShell:

```powershell
.\vendor\bin\pint
```

## Testes

Rodar suíte completa:

```bash
composer test
```

Ou diretamente:

```bash
php artisan test
```

## Documentação da API

Este projeto usa DeDoc Scramble para documentação OpenAPI.

- UI local: `/docs/api`
- Export OpenAPI JSON: `/api.json`

Em ambiente local, o acesso é liberado. Fora de local, há proteção por middleware e ability `docs.read`.

## Padrões de Código e Qualidade

- `declare(strict_types=1);` em arquivos PHP.
- Controllers sem regra de negócio.
- Services com lógica de negócio.
- Repositories para persistência.
- DTOs para contratos tipados.
- FormRequests para validação.
- Resources para serialização de saída.
- Cobertura de testes em Feature e Unit.

## Troubleshooting

### Erro 401 em rotas protegidas

- verificar se token Bearer foi enviado;
- verificar se token foi revogado;
- verificar se rota exige autenticação Sanctum.

### Erro 403 de permissão

- verificar ability necessária (`*.read` ou `*.write`);
- validar middleware `check.permission` da rota.

### Erro de banco

- validar configurações no `.env`;
- rodar `php artisan migrate`;
- conferir se arquivo SQLite existe quando `DB_CONNECTION=sqlite`.

### Não sobe documentação `/docs/api`

- conferir ambiente e middleware de docs;
- validar ability `docs.read` quando não estiver em ambiente local.
