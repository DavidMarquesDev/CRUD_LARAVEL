# Guia Inicial de Arquitetura e Desenvolvimento

## Escopo deste documento

Este guia descreve a arquitetura e os padrões da **API backend em Laravel/PHP** do projeto `crud-vendas`.

Ele **não cobre a implementação do frontend em Vue** em profundidade.

Para visão full stack (backend + frontend), consultar:

- `docs/mapeamento-tecnico-crud-vendas.md`

## 1. Análise Inicial do Projeto

O projeto **crud-vendas** será uma API REST em Laravel para gerenciar dados essenciais de uma operação comercial.  
Neste estágio inicial, o foco é:

- Estabelecer uma base sólida de arquitetura e organização.
- Garantir separação clara de responsabilidades por camadas.
- Preparar o sistema para crescimento com baixo acoplamento.
- Definir padrões de qualidade para código, testes e manutenção.

Premissas adotadas:

- PHP 8.2+
- Laravel 12 (ou versão estável mais recente compatível com PHP 8.2)
- Banco relacional (MySQL ou PostgreSQL)
- API stateless com autenticação por token

## 2. Objetivo da API

Disponibilizar uma API para:

- Autenticar usuários.
- Expor endpoint inicial de status/apresentação.
- Gerenciar CRUD de **Clientes**, **Fornecedores**, **Empresas** e **Produtos**.
- Servir como base escalável para futuras rotinas de vendas, pedidos e relatórios.

## 3. Escopo Funcional Inicial

### Funcionalidades incluídas

- Autenticação de usuário (login).
- Endpoint Home/Inicial.
- CRUD completo para:
  - Clientes
  - Fornecedores
  - Empresas
  - Produtos

### Funcionalidades previstas para próximas fases

- Gestão de vendas e itens de venda.
- Estoque e movimentações.
- Perfis e permissões avançadas.
- Auditoria de eventos e trilha de alterações.

## 4. Entidades Principais

### Usuário (User)

- Responsável pela autenticação e uso da API.

### Empresa (Company)

- Entidade base para vínculo de clientes, fornecedores e produtos.

### Cliente (Customer)

- Pessoa física/jurídica que compra produtos.

### Fornecedor (Supplier)

- Pessoa física/jurídica que fornece produtos.

### Produto (Product)

- Item comercializado e vinculado à empresa e, opcionalmente, fornecedor principal.

## 5. Estrutura Geral do Sistema

Arquitetura em camadas:

- **Apresentação (Controllers):**
  - Recebem requests.
  - Delegam processamento para Services.
  - Retornam respostas com Resources.

- **Aplicação (Services):**
  - Implementam regras de negócio.
  - Orquestram repositórios, eventos e fluxos.
  - Trabalham com DTOs para entrada/saída.

- **Domínio (Models/Entities):**
  - Representam entidades e relações do negócio.
  - Mantêm regras invariantes de domínio quando aplicável.

- **Infraestrutura (Repositories):**
  - Encapsulam acesso a dados.
  - Implementam contratos (interfaces) definidos pela aplicação/domínio.

### 5.1 Arquitetura adotada no projeto atual

A arquitetura implementada hoje combina os seguintes padrões:

- **Service Layer** para centralizar regras de negócio e orquestração;
- **Repository Pattern** para desacoplar domínio/aplicação da persistência Eloquent;
- **DTO Pattern** para transporte de dados tipados entre Controller e Service;
- **API Resource Pattern** para padronizar payload de saída;
- **Policies + Middleware de Permissão** para autorização por ability do token Sanctum.

Em termos práticos, o fluxo padrão da API é:

1. Rota protegida por `auth:sanctum` e `check.permission`.
2. FormRequest valida entrada.
3. Controller transforma entrada em DTO.
4. Service aplica regra de negócio e sanitização.
5. Service delega persistência ao Repository.
6. Controller retorna Resource com resposta consistente.

### 5.2 Papel de cada artefato da arquitetura

#### Controller (camada de apresentação)

É o ponto de entrada HTTP. Deve apenas:

- receber a requisição;
- delegar para o Service;
- retornar resposta JSON/Resource.

Não deve conter regra de negócio, query complexa ou decisão de persistência.

#### Service (camada de aplicação)

É a camada de negócio da aplicação. Deve:

- aplicar regras de negócio;
- coordenar sanitização;
- orquestrar repositórios;
- definir o fluxo transacional da operação.

É aqui que o comportamento do domínio acontece no nível de caso de uso.

#### Repository (camada de infraestrutura)

É a camada de acesso a dados. Deve:

- executar consultas e comandos de persistência;
- encapsular detalhes do Eloquent;
- expor contratos estáveis para o Service.

Não deve conter regra de negócio de caso de uso.

#### DTO (camada de aplicação/domínio de entrada)

É o objeto de transporte tipado entre camadas. Serve para:

- tornar explícitos os dados necessários da operação;
- reduzir ambiguidade de arrays soltos;
- facilitar manutenção e testes.

No projeto atual, os DTOs não validam dados; a validação fica nos FormRequests.

#### Model (camada de domínio persistente)

Representa a entidade de negócio persistida no banco e seus relacionamentos.

Responsabilidades:

- mapear tabela/colunas;
- definir casts, relações e comportamentos de entidade;
- servir de base para repositories/resources.

#### FormRequest (validação de entrada)

Centraliza autorização básica e validação de entrada HTTP antes do Controller.

Benefícios:

- regras reutilizáveis;
- mensagens de erro consistentes;
- prevenção de entrada inválida no fluxo de negócio.

#### Policy (autorização por recurso)

Define regras de autorização por ação de domínio (`view`, `create`, `update`, `delete`).

No projeto, as Policies trabalham em conjunto com abilities do Sanctum (`tokenCan`).

#### Resource (contrato de saída da API)

Padroniza como entidades são serializadas para o cliente.

Benefícios:

- estabilidade de contrato com frontend;
- controle fino dos campos expostos;
- desacoplamento entre estrutura interna do Model e resposta externa.

### 5.3 O que cada camada não deve fazer

- **Controller:** não implementar regra de negócio.
- **Service:** não depender de request HTTP.
- **Repository:** não decidir política de autorização.
- **DTO:** não validar nem persistir.
- **Resource:** não executar query no banco.

## 6. Sugestão de Arquitetura do Projeto

### Padrões e princípios

- DDD tático por módulo de negócio.
- Repository Pattern com contratos.
- Service Layer para regras de negócio.
- DTOs para transporte de dados entre camadas.
- Event-Driven para ações assíncronas e desacopladas.
- SOLID:
  - SRP: classes com responsabilidade única.
  - OCP/DIP: extensível por interfaces e injeção de dependência.
  - ISP/LSP: contratos específicos e substituíveis.

### Fluxo recomendado de uma requisição

1. Request validada por **FormRequest**.
2. Controller converte dados em **DTO**.
3. Service executa regras de negócio.
4. Service usa interface de repositório para persistência/consulta.
5. Disparo de evento de domínio/aplicação quando necessário.
6. Controller retorna **Resource** com payload padronizado.

### 6.1 Módulos atuais e responsabilidade real

#### Auth

- Responsável por login, emissão de token Sanctum, endpoint `me` e logout.
- Define abilities do token usadas na autorização por módulo.

#### Home

- Responsável por endpoint simples de status/metadados da API.
- Serve como health-check funcional da aplicação.

#### Companies

- Responsável por CRUD de empresas.
- Base de relacionamento para clientes, fornecedores e produtos.

#### Customers

- Responsável por CRUD de clientes vinculados a uma empresa.
- Usa DTO + Service + Repository para manter fluxo padronizado.

#### Suppliers

- Responsável por CRUD de fornecedores vinculados à empresa.
- Suporta relacionamento com produtos.

#### Products

- Responsável por CRUD de produtos, incluindo vínculo com empresa e fornecedor opcional.
- Aplica sanitização de entrada no Service antes de persistir.

#### Shared

- Responsável por componentes transversais reutilizáveis (ex.: `CrudService`, sanitização, exceções comuns).
- Evita duplicação de lógica entre módulos.

### 6.2 Mapa real de arquivos por papel arquitetural

#### Exemplo em Products

- **Controller:** `app/Modules/Products/Controllers/Products/ProductController.php`
  - recebe Request;
  - usa `StoreProductRequest`/`UpdateProductRequest`;
  - converte para `ProductData`;
  - retorna `ProductResource`.
- **Service:** `app/Modules/Products/Services/Products/ProductService.php`
  - recebe `ProductData`;
  - sanitiza payload com `InputSanitizerService`;
  - usa fluxo compartilhado do `CrudService`.
- **DTO:** `app/Modules/Products/DTOs/Products/ProductData.php`
  - contrato tipado de entrada e atualização.
- **Repository Contract:** `app/Modules/Products/Repositories/Contracts/Products/ProductRepositoryInterface.php`
  - define operações esperadas para persistência.
- **Repository Eloquent:** `app/Modules/Products/Repositories/Eloquent/Products/ProductRepository.php`
  - implementa contrato com Eloquent.
- **Model:** `app/Modules/Products/Models/Product.php`
  - representa entidade persistida e relações.
- **Request:** `app/Modules/Products/Requests/Products/StoreProductRequest.php`
  - valida entrada de criação.
- **Resource:** `app/Modules/Products/Resources/Products/ProductResource.php`
  - define payload de saída.

#### Exemplo em Companies

- **Controller:** `app/Modules/Companies/Controllers/Companies/CompanyController.php`
- **Service:** `app/Modules/Companies/Services/Companies/CompanyService.php`
- **Policy:** `app/Modules/Companies/Policies/Companies/CompanyPolicy.php`
  - valida autorização por abilities (`companies.read`, `companies.write`).
- **Rotas protegidas:** `routes/modules/companies.php`
  - combina autenticação (`auth:sanctum`) e permissão (`check.permission:*`).

#### Exemplo transversal (Shared)

- `app/Shared/Services/CrudService.php`
  - padroniza list/create/show/update/delete;
  - reduz duplicação entre módulos Customers, Suppliers, Companies e Products.

## 7. Organização de Pastas

Estrutura sugerida:

```text
crud-vendas/
├─ app/
│  ├─ Shared/
│  │  ├─ DTOs/
│  │  ├─ Exceptions/
│  │  ├─ Helpers/
│  │  └─ Traits/
│  └─ Modules/
│     ├─ Auth/
│     │  ├─ Controllers/
│     │  │  └─ Auth/
│     │  │     └─ LoginController.php
│     │  ├─ Services/
│     │  │  └─ Auth/
│     │  │     └─ AuthService.php
│     │  ├─ DTOs/
│     │  │  └─ Auth/
│     │  │     └─ LoginData.php
│     │  ├─ Requests/
│     │  ├─ Resources/
│     │  ├─ Repositories/
│     │  │  ├─ Contracts/
│     │  │  │  └─ Auth/
│     │  │  │     └─ UserRepositoryInterface.php
│     │  │  └─ Eloquent/
│     │  │     └─ Auth/
│     │  │        └─ UserRepository.php
│     │  ├─ Models/
│     │  ├─ Events/
│     │  └─ Listeners/
│     ├─ Home/
│     │  ├─ Controllers/
│     │  │  └─ Home/
│     │  │     └─ HomeController.php
│     │  └─ Services/
│     ├─ Customers/
│     │  ├─ Controllers/
│     │  │  └─ Customers/
│     │  │     └─ CustomerController.php
│     │  ├─ Services/
│     │  │  └─ Customers/
│     │  │     └─ CustomerService.php
│     │  ├─ DTOs/
│     │  │  └─ Customers/
│     │  │     └─ CustomerData.php
│     │  ├─ Requests/
│     │  ├─ Resources/
│     │  ├─ Repositories/
│     │  │  ├─ Contracts/
│     │  │  │  └─ Customers/
│     │  │  │     └─ CustomerRepositoryInterface.php
│     │  │  └─ Eloquent/
│     │  │     └─ Customers/
│     │  │        └─ CustomerRepository.php
│     │  ├─ Models/
│     │  ├─ Events/
│     │  └─ Listeners/
│     ├─ Suppliers/
│     │  ├─ Controllers/
│     │  │  └─ Suppliers/
│     │  │     └─ SupplierController.php
│     │  ├─ Services/
│     │  │  └─ Suppliers/
│     │  │     └─ SupplierService.php
│     │  ├─ DTOs/
│     │  │  └─ Suppliers/
│     │  │     └─ SupplierData.php
│     │  ├─ Repositories/
│     │  │  ├─ Contracts/
│     │  │  │  └─ Suppliers/
│     │  │  │     └─ SupplierRepositoryInterface.php
│     │  │  └─ Eloquent/
│     │  │     └─ Suppliers/
│     │  │        └─ SupplierRepository.php
│     ├─ Companies/
│     │  ├─ Controllers/
│     │  │  └─ Companies/
│     │  │     └─ CompanyController.php
│     │  ├─ Services/
│     │  │  └─ Companies/
│     │  │     └─ CompanyService.php
│     │  ├─ DTOs/
│     │  │  └─ Companies/
│     │  │     └─ CompanyData.php
│     │  ├─ Repositories/
│     │  │  ├─ Contracts/
│     │  │  │  └─ Companies/
│     │  │  │     └─ CompanyRepositoryInterface.php
│     │  │  └─ Eloquent/
│     │  │     └─ Companies/
│     │  │        └─ CompanyRepository.php
│     └─ Products/
│        ├─ Controllers/
│        │  └─ Products/
│        │     └─ ProductController.php
│        ├─ Services/
│        │  └─ Products/
│        │     └─ ProductService.php
│        ├─ DTOs/
│        │  └─ Products/
│        │     └─ ProductData.php
│        ├─ Repositories/
│        │  ├─ Contracts/
│        │  │  └─ Products/
│        │  │     └─ ProductRepositoryInterface.php
│        │  └─ Eloquent/
│        │     └─ Products/
│        │        └─ ProductRepository.php
├─ routes/
│  ├─ api.php
│  └─ modules/
│     ├─ auth.php
│     ├─ home.php
│     ├─ customers.php
│     ├─ suppliers.php
│     ├─ companies.php
│     └─ products.php
├─ database/
│  ├─ migrations/
│  ├─ seeders/
│  └─ factories/
├─ tests/
│  ├─ Unit/
│  │  └─ Modules/
│  └─ Feature/
│     └─ API/
└─ docs/
```

### Convenção interna para Controllers

- Dentro de `Controllers`, criar subpastas por recurso/domínio.
- Exemplo para o módulo de produtos: `app/Modules/Products/Controllers/Products/ProductController.php`.
- Seguir PSR-12 na nomenclatura de classes (ex.: `ProductController`, `CustomerController`).
- Para crescer o módulo sem conflito, separar por contexto quando necessário:
  - `Controllers/Products/ProductController.php`
  - `Controllers/Products/ProductQueryController.php`
  - `Controllers/Products/ProductInventoryController.php`

### Convenção interna para Services, DTOs e Repositories

- Aplicar o mesmo padrão de subpastas por recurso/domínio em `Services`, `DTOs` e `Repositories`.
- Exemplo no módulo de produtos:
  - `Services/Products/ProductService.php`
  - `DTOs/Products/ProductData.php`
  - `Repositories/Contracts/Products/ProductRepositoryInterface.php`
  - `Repositories/Eloquent/Products/ProductRepository.php`
- Benefícios diretos:
  - redução de conflito em merge;
  - melhor rastreabilidade por domínio;
  - evolução segura com baixo acoplamento entre módulos.

## 8. Estrutura Baseada em DDD

Dividir por contexto de negócio (bounded contexts):

- **Auth Context**
  - Login, tokens, sessão stateless.
- **Cadastro Context**
  - Clientes, fornecedores, empresas e produtos.
- **Shared Context**
  - Exceções, contratos comuns, helpers e utilitários transversais.

Recomendação prática:

- Cada módulo deve encapsular seus Requests, DTOs, Services, Repositories, Models, Events e Resources.
- Evitar dependência direta entre módulos; preferir contratos e serviços explícitos.

## 9. Aplicação de Clean Code

- `declare(strict_types=1);` em todos os arquivos PHP.
- Uma classe por arquivo.
- Tipagem explícita em parâmetros e retornos.
- Métodos pequenos e coesos.
- Nomes claros e orientados ao domínio.
- Controllers sem regra de negócio.
- Services com regras e orquestração.
- Repositories apenas para acesso a dados.
- Mensagens de erro padronizadas em `resources/lang/pt_BR`.

## 10. Estratégia de TDD (Test-Driven Development)

Estratégia recomendada por ciclo:

1. Escrever teste que falha (red).
2. Implementar mínimo necessário (green).
3. Refatorar mantendo testes passando (refactor).

Camadas de teste:

- **Unit**: Services, DTOs, regras de domínio.
- **Integration**: Repositories e persistência.
- **Feature**: endpoints, autenticação, contratos da API.

Cobertura mínima inicial:

- Fluxo de sucesso, validação e exceções para todos os CRUDs.
- Login válido e inválido.
- Respostas padronizadas com Resource.

## 11. Definição das Funcionalidades Básicas da API

### Rotas iniciais

- `POST /api/v1/auth/login`
- `GET /api/v1/home`
- `GET /api/v1/customers`
- `POST /api/v1/customers`
- `GET /api/v1/customers/{id}`
- `PUT /api/v1/customers/{id}`
- `DELETE /api/v1/customers/{id}`
- `GET /api/v1/suppliers`
- `POST /api/v1/suppliers`
- `GET /api/v1/suppliers/{id}`
- `PUT /api/v1/suppliers/{id}`
- `DELETE /api/v1/suppliers/{id}`
- `GET /api/v1/companies`
- `POST /api/v1/companies`
- `GET /api/v1/companies/{id}`
- `PUT /api/v1/companies/{id}`
- `DELETE /api/v1/companies/{id}`
- `GET /api/v1/products`
- `POST /api/v1/products`
- `GET /api/v1/products/{id}`
- `PUT /api/v1/products/{id}`
- `DELETE /api/v1/products/{id}`

### Regras técnicas essenciais

- Validação com FormRequest em todas as entradas.
- Paginação nos endpoints de listagem.
- Eager loading (`with`) para evitar N+1.
- Seleção explícita de colunas em consultas.
- Exceções específicas mapeadas para status HTTP corretos.

## 12. Boas Práticas

### PHP 8.2 e Laravel

- Usar promoted properties quando apropriado.
- Usar enums para estados/categorias quando houver domínio claro.
- Injeção de dependência por interface em Services/Controllers.
- Evitar lógica em Models que pertença ao fluxo de aplicação.
- Usar Policies para autorização e middleware para proteção.
- Aplicar rate limit em endpoints públicos.

### Organização e padrões

- Padrão de resposta único via API Resources.
- Eventos e listeners para ações assíncronas (ex.: log de auditoria pós-criação).
- Contratos de repositório versionáveis.
- Documentação de endpoints via OpenAPI/Scribe.

## 13. Sugestão de Estrutura de Banco de Dados

### Principais tabelas

- `users`
- `companies`
- `customers`
- `suppliers`
- `products`
- `personal_access_tokens` (Sanctum)

### Colunas base sugeridas

#### companies

- `id`, `name`, `document`, `email`, `phone`, `status`, timestamps

#### customers

- `id`, `company_id`, `name`, `document`, `email`, `phone`, `status`, timestamps

#### suppliers

- `id`, `company_id`, `name`, `document`, `email`, `phone`, `status`, timestamps

#### products

- `id`, `company_id`, `supplier_id` (nullable), `name`, `sku`, `price`, `status`, timestamps

### Relacionamentos básicos

- Company 1:N Customers
- Company 1:N Suppliers
- Company 1:N Products
- Supplier 1:N Products (opcional)

### Índices recomendados

- Índices em `document`, `sku`, `company_id`, `supplier_id`, `status`.
- Unicidade para `companies.document`, `products.sku` (quando fizer sentido por empresa, usar índice composto).

## 14. Passo a Passo para Criar o Projeto do Zero

## 14.1 Pré-requisitos

- PHP 8.2+
- Composer
- Extensões PHP exigidas pelo Laravel
- Banco MySQL/PostgreSQL

## 14.2 Comandos de criação

```bash
composer create-project laravel/laravel crud-vendas
cd crud-vendas
php artisan --version
```

## 14.3 Configuração inicial

1. Copiar e ajustar ambiente:

```bash
cp .env.example .env
php artisan key:generate
```

2. Configurar banco no `.env`:

- `DB_CONNECTION`
- `DB_HOST`
- `DB_PORT`
- `DB_DATABASE`
- `DB_USERNAME`
- `DB_PASSWORD`

3. Executar migrações iniciais:

```bash
php artisan migrate
```

4. Instalar autenticação por token:

```bash
composer require laravel/sanctum
php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"
php artisan migrate
```

## 14.4 Dependências recomendadas

```bash
composer require laravel/sanctum
composer require mews/purifier
composer require dedoc/scramble
composer require --dev pestphp/pest pestphp/pest-plugin-laravel phpunit/phpunit mockery/mockery
composer require --dev laravel/pint
```

Dependências já utilizadas no repositório atual:

- `laravel/framework`
- `laravel/sanctum`
- `mews/purifier`
- `dedoc/scramble`
- `pestphp/pest`
- `mockery/mockery`
- `phpunit/phpunit`
- `laravel/pint`

## 14.5 Organização inicial de rotas

- Criar arquivos em `routes/modules`.
- Carregar os arquivos no `RouteServiceProvider` ou no `bootstrap/app.php` (conforme versão do Laravel).
- Prefixar com `/api/v1`.

## 14.6 Setup de qualidade

- Configurar PHPStan/Larastan.
- Configurar PHP CS Fixer ou PHPCS.
- Configurar pipeline de CI para:
  - análise estática
  - padrão de código
  - testes automatizados

## 15. Checklist Inicial de Implementação

- Criar módulo `Auth` com login e retorno de token.
- Criar endpoint `Home`.
- Criar módulo `Customers` com CRUD completo.
- Criar módulo `Suppliers` com CRUD completo.
- Criar módulo `Companies` com CRUD completo.
- Criar módulo `Products` com CRUD completo.
- Cobrir Services e Repositories com testes.
- Documentar endpoints no padrão escolhido.

## 16. Resultado Esperado desta Base

Com essa estrutura, o projeto começa simples, porém preparado para:

- Crescimento orientado a domínio.
- Evolução segura com testes.
- Manutenção facilitada por camadas e contratos.
- Consistência de API para integração com front-end e serviços externos.
