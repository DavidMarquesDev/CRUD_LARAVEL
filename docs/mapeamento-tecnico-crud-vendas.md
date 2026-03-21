# Mapeamento Técnico do Projeto CRUD Vendas

## 1. Visão Geral

Este documento consolida a arquitetura atual do ecossistema **crud-vendas** (API Laravel) e **crud-vendas-front** (Vue 3), com foco em:

- separação por camadas;
- padrões implementados;
- fluxos principais de autenticação e CRUD;
- bibliotecas e responsabilidades de cada bloco.

## 2. Stack e Bibliotecas Principais

### Backend (Laravel)

- **Framework:** Laravel 12
- **Autenticação:** Laravel Sanctum
- **Sanitização de entrada:** mews/purifier
- **Testes:** Pest + PHPUnit + Mockery
- **Documentação de API:** dedoc/scramble

### Frontend (Vue)

- **Framework UI:** Vue 3 + TypeScript
- **Roteamento:** Vue Router 4
- **HTTP Client:** Axios
- **Estado global:** Pinia
- **Qualidade:** ESLint + vue-tsc
- **Build:** Vite

## 3. Arquitetura em Camadas (Backend)

O backend segue organização modular por domínio de negócio em `app/Modules`, respeitando separação por responsabilidades.

### 3.1 Apresentação (Controllers)

Responsável por receber request, acionar Service e retornar resposta JSON/Resource.

Exemplos:

- `Auth\Controllers\Auth\LoginController`
- `Customers\Controllers\Customers\CustomerController`
- `Products\Controllers\Products\ProductController`
- `Home\Controllers\Home\HomeController`

### 3.2 Aplicação (Services)

Centraliza regras de negócio, sanitização e orquestração de persistência.

Exemplos:

- `Products\Services\Products\ProductService`
- `Customers\Services\Customers\CustomerService`
- `Home\Services\Home\HomeService`

Padrão recorrente:

- Service recebe DTO;
- sanitiza payload quando necessário;
- delega operações ao `CrudService`.

### 3.3 Domínio (Models + DTOs + Resources)

- **Models:** entidades Eloquent (Product, Customer, Company, Supplier).
- **DTOs:** transporte tipado de dados entre controller e service.
- **Resources:** padronização de saída da API.

Exemplos:

- `Products\Models\Product`
- `Products\DTOs\Products\ProductData`
- `Products\Resources\Products\ProductResource`

### 3.4 Infraestrutura (Repositories)

Persistência desacoplada por contratos:

- `Repositories\Contracts\...\*RepositoryInterface`
- `Repositories\Eloquent\...\*Repository`

Integração por injeção de dependência via `AppServiceProvider`.

## 4. Fluxos Principais

### 4.1 Fluxo de Autenticação

1. Frontend chama `POST /v1/auth/login`.
2. `LoginController` valida com FormRequest e delega ao `AuthService`.
3. `AuthService` cria token Sanctum com abilities.
4. Frontend salva token no `localStorage`.
5. Interceptor Axios envia `Authorization: Bearer`.
6. Em `401`, interceptor remove token e redireciona para `/login`.

### 4.2 Fluxo CRUD (padrão comum)

1. Requisição entra em rota protegida por `auth:sanctum` e `check.permission:*`.
2. Controller valida entrada (FormRequest ou `$request->validate`).
3. Controller converte payload para DTO.
4. Service aplica regras/sanitização.
5. Service usa `CrudService` + Repository Interface.
6. Controller responde com `success`, `data` e `meta` (quando paginado).

## 5. Segurança e Acesso

- **Proteção global de rotas de domínio:** middleware `auth:sanctum`.
- **Autorização granular:** middleware `check.permission:{ability}`.
- **Políticas existentes:** exemplo em `CompanyPolicy` com `tokenCan`.
- **Sanitização:** `InputSanitizerService` com Purifier antes de persistir dados sensíveis.

## 6. Arquitetura Frontend

### 6.1 Navegação e proteção de rotas

- Rotas públicas e privadas definidas no Vue Router.
- Guard verifica token para liberar páginas internas.

### 6.2 Camada de serviços HTTP

- `api.ts` centraliza Axios com `baseURL`, timeout e interceptors.
- Serviços por domínio (`customers.service.ts`, `products.service.ts`, etc.) isolam chamadas da API.

### 6.3 Páginas e fluxo de UI

- `HomePage.vue`: dashboard com resumo e preview de produtos.
- `CrudProductsPage.vue`, `CrudCustomersPage.vue`, `CrudCompaniesPage.vue`: tela unificada de listagem + formulário.
- `CrudUsersPage.vue`: fallback quando endpoint de usuários não existe (tratamento de 404 com modo degradado).

## 7. Reutilização e Padrões

### 7.1 Reuso de CRUD

`App\Shared\Services\CrudService` padroniza:

- listagem paginada;
- criação;
- leitura por ID;
- atualização;
- exclusão.

Isso reduz duplicação entre Services de módulos distintos.

### 7.2 Contratos + implementação

Repository Pattern foi aplicado de forma consistente:

- Controllers e Services dependem de **abstrações**;
- implementação Eloquent fica encapsulada na infraestrutura.

## 8. Qualidade e Testes

### 8.1 Backend

- Testes de feature para autenticação e autorização por ability.
- Testes unitários para controllers com mock de service/DTO.
- Cobertura existente valida fluxo feliz e partes de controle de acesso.

### 8.2 Frontend

- Validação estática por `eslint` e `vue-tsc`.
- Ainda não há suíte de teste automatizado de componentes no repositório atual.

## 9. Pontos de Evolução Identificados

1. Padronizar mensagens de erro de todos os controllers para payload único.
2. Expandir logs de falha de sanitização com contexto de operação.
3. Uniformizar estados de loading/saving entre todas as telas CRUD.
4. Aumentar cobertura de testes unitários focada em Services e Repositories.
5. Evoluir eventos/listeners de domínio para cenários assíncronos críticos.

## 10. Conclusão

O projeto já possui base sólida para evolução:

- arquitetura modular por domínio;
- separação em camadas bem definida;
- autenticação/autorização consistente;
- padrão reutilizável de CRUD;
- frontend integrado por serviços e interceptores.

Os próximos ganhos de maturidade estão em padronização de erros, observabilidade e maior cobertura de testes nas camadas de aplicação e infraestrutura.
