# Guia Inicial de Arquitetura e Desenvolvimento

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
composer require spatie/laravel-data
composer require dedoc/scramble --dev
composer require larastan/larastan --dev
composer require friendsofphp/php-cs-fixer --dev
composer require pestphp/pest --dev
php artisan pest:install
```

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
